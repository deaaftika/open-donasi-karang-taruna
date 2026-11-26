<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\FundReport;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FundReportController extends Controller
{
    public function index(Program $program)
    {
        $program->load('fundReports.recorder');

        $collected = $program->collected;
        $spent = (int) $program->fundReports->where('status', FundReport::ACTIVE)->sum('amount');

        return view('admin.laporan.index', [
            'program' => $program,
            'collected' => $collected,
            'spent' => $spent,
            'balance' => $collected - $spent,
        ]);
    }

    public function store(Request $request, Program $program)
    {
        $request->merge(['amount' => preg_replace('/\D/', '', (string) $request->input('amount'))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'recipient' => ['required', 'string', 'max:100'],
            'method' => ['required', Rule::in(['transfer', 'tunai'])],
            'amount' => ['required', 'integer', 'min:1'],
            'spent_at' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:500'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'recipient.required' => 'Isi nama penerima (lembaga atau inisial).',
            'proof.required' => 'Bukti wajib diunggah: bukti transfer, atau tanda terima untuk penyaluran tunai.',
            'proof.mimes' => 'Bukti harus berformat JPG atau PNG.',
        ]);

        // Batas penyaluran tunai (opsional, atur lewat DONASI_CASH_LIMIT di .env; 0 = tanpa batas).
        $cashLimit = (int) config('donasi.cash_limit', 0);
        if ($data['method'] === 'tunai' && $cashLimit > 0 && $data['amount'] > $cashLimit) {
            return back()->withInput()->withErrors([
                'amount' => 'Penyaluran tunai maksimal Rp ' . number_format($cashLimit, 0, ',', '.') . '. Gunakan transfer untuk nominal lebih besar.',
            ]);
        }

        // Bukti disimpan privat (bisa memuat nomor rekening); foto dokumentasi bersifat publik.
        $proofPath = $request->file('proof')->store('bukti-penyaluran', 'local');
        $photoPath = $request->hasFile('photo') ? $request->file('photo')->store('laporan-dana', 'public') : null;

        try {
            DB::transaction(function () use ($program, $data, $request, $proofPath, $photoPath) {
                // Kunci baris program supaya dua pencatatan bersamaan tidak sama-sama lolos.
                Program::whereKey($program->id)->lockForUpdate()->first();

                $collected = (int) Donation::where('program_id', $program->id)
                    ->where('status', Donation::VERIFIED)->sum('amount');
                $spent = (int) FundReport::where('program_id', $program->id)
                    ->where('status', FundReport::ACTIVE)->sum('amount');
                $balance = $collected - $spent;

                if ($data['amount'] > $balance) {
                    throw new \DomainException(
                        'Saldo tidak cukup. Saldo program saat ini Rp ' . number_format(max($balance, 0), 0, ',', '.') . '.'
                    );
                }

                FundReport::create([
                    'program_id' => $program->id,
                    'title' => $data['title'],
                    'recipient' => $data['recipient'],
                    'method' => $data['method'],
                    'description' => $data['description'] ?? null,
                    'amount' => $data['amount'],
                    'spent_at' => $data['spent_at'],
                    'photo_path' => $photoPath,
                    'proof_path' => $proofPath,
                    'recorded_by' => $request->user()->id,
                    'status' => FundReport::ACTIVE,
                ]);
            });
        } catch (\DomainException $e) {
            Storage::disk('local')->delete($proofPath);
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            return back()->withInput()->withErrors(['amount' => $e->getMessage()]);
        }

        return back()->with('success', 'Penyaluran dana dicatat.');
    }

    /** Catatan tidak dihapus; dibatalkan dengan alasan supaya jejaknya tetap ada. */
    public function cancel(Request $request, Program $program, FundReport $report)
    {
        abort_unless($report->program_id === $program->id, 404);

        $data = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:255'],
        ], ['cancel_reason.required' => 'Tulis alasan pembatalan.']);

        $changed = FundReport::whereKey($report->id)
            ->where('status', FundReport::ACTIVE)
            ->update([
                'status' => FundReport::CANCELLED,
                'cancel_reason' => $data['cancel_reason'],
                'cancelled_at' => now(),
                'cancelled_by' => $request->user()->id,
            ]);

        if (! $changed) {
            return back()->with('error', 'Catatan ini sudah dibatalkan sebelumnya.');
        }

        return back()->with('success', 'Penyaluran dibatalkan. Saldo program dikembalikan.');
    }

    public function proof(Program $program, FundReport $report)
    {
        abort_unless(
            $report->program_id === $program->id
            && $report->proof_path
            && Storage::disk('local')->exists($report->proof_path),
            404
        );

        return Storage::disk('local')->response($report->proof_path);
    }
}