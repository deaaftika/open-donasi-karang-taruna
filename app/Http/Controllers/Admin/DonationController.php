<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\DonationStatusMail;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $donations = Donation::with('program')
            ->when(
                in_array($status, [Donation::PENDING, Donation::VERIFIED, Donation::REJECTED], true),
                fn ($q) => $q->where('status', $status)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Donation::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.donasi.index', compact('donations', 'status', 'counts'));
    }

    public function show(Donation $donation)
    {
        $donation->load(['program', 'verifier']);

        return view('admin.donasi.show', compact('donation'));
    }

    public function proof(Donation $donation)
    {
        abort_unless($donation->proof_path && Storage::disk('local')->exists($donation->proof_path), 404);

        return Storage::disk('local')->response($donation->proof_path);
    }

    public function verify(Request $request, Donation $donation)
    {
        $updated = DB::transaction(function () use ($request, $donation) {
            $fresh = Donation::lockForUpdate()->find($donation->id);
            if ($fresh->status !== Donation::PENDING) {
                return false;
            }
            $fresh->update([
                'status' => Donation::VERIFIED,
                'rejection_reason' => null,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        $this->notify($donation->fresh('program'));

        return redirect()->route('admin.donasi.index', ['status' => Donation::PENDING])
            ->with('success', 'Donasi ' . $donation->code . ' diverifikasi.');
    }

    public function reject(Request $request, Donation $donation)
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:255'],
        ], ['rejection_reason.required' => 'Tulis alasan penolakan.']);

        $updated = DB::transaction(function () use ($request, $donation, $data) {
            $fresh = Donation::lockForUpdate()->find($donation->id);
            if ($fresh->status !== Donation::PENDING) {
                return false;
            }
            $fresh->update([
                'status' => Donation::REJECTED,
                'rejection_reason' => $data['rejection_reason'],
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        $this->notify($donation->fresh('program'));

        return redirect()->route('admin.donasi.index', ['status' => Donation::PENDING])
            ->with('success', 'Donasi ' . $donation->code . ' ditolak.');
    }

    /** Kirim email hanya jika donatur mengisi email. Gagal kirim tidak membatalkan verifikasi. */
    private function notify(Donation $donation): void
    {
        if (! $donation->contact_is_email) {
            return;
        }

        try {
            Mail::to($donation->contact)->send(new DonationStatusMail($donation));
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim email donasi ' . $donation->code . ': ' . $e->getMessage());
        }
    }
}
