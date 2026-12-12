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
    private function statusToDb(?string $status): ?string
    {
        return match ($status) {
            'menunggu', Donation::PENDING => Donation::PENDING,
            'terverifikasi', Donation::VERIFIED => Donation::VERIFIED,
            'ditolak', Donation::REJECTED => Donation::REJECTED,
            default => null,
        };
    }

    public function index(Request $request)
    {
        $status = $request->query('status');
        $dbStatus = $this->statusToDb($status);

        $donations = Donation::with(['program', 'donor', 'paymentProof'])
            ->when($dbStatus !== null, fn ($q) => $q->where('status_donasi', $dbStatus))
            ->latest('id_donasi')
            ->paginate(15)
            ->withQueryString();

        $rawCounts = Donation::selectRaw('status_donasi, count(*) as total')
            ->groupBy('status_donasi')
            ->pluck('total', 'status_donasi');

        $counts = collect([
            'menunggu' => (int) ($rawCounts[Donation::PENDING] ?? 0),
            'terverifikasi' => (int) ($rawCounts[Donation::VERIFIED] ?? 0),
            'ditolak' => (int) ($rawCounts[Donation::REJECTED] ?? 0),
        ]);

        return view('admin.donasi.index', compact('donations', 'status', 'counts'));
    }

    public function show(Donation $donation)
    {
        $donation->load(['program', 'donor', 'paymentProof', 'verifier']);

        return view('admin.donasi.show', compact('donation'));
    }

    public function proof(Donation $donation)
    {
        $donation->loadMissing('paymentProof');
        abort_unless($donation->proof_path && Storage::disk('local')->exists($donation->proof_path), 404);

        return Storage::disk('local')->response($donation->proof_path);
    }

    public function verify(Request $request, Donation $donation)
    {
        $updated = DB::transaction(function () use ($request, $donation) {
            $fresh = Donation::lockForUpdate()->find($donation->id_donasi);
            if ($fresh->status_donasi !== Donation::PENDING) {
                return false;
            }
            $fresh->update([
                'status_donasi' => Donation::VERIFIED,
                'alasan_tolak' => null,
                'verified_by' => $request->user()->id_admin,
                'verified_at' => now(),
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        $this->notify($donation->fresh(['program', 'donor']));

        return redirect()->route('admin.donasi.index', ['status' => 'menunggu'])
            ->with('success', 'Donasi ' . $donation->kode_donasi . ' diverifikasi.');
    }

    public function reject(Request $request, Donation $donation)
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:255'],
        ], ['rejection_reason.required' => 'Tulis alasan penolakan.']);

        $updated = DB::transaction(function () use ($request, $donation, $data) {
            $fresh = Donation::lockForUpdate()->find($donation->id_donasi);
            if ($fresh->status_donasi !== Donation::PENDING) {
                return false;
            }
            $fresh->update([
                'status_donasi' => Donation::REJECTED,
                'alasan_tolak' => $data['rejection_reason'],
                'verified_by' => $request->user()->id_admin,
                'verified_at' => now(),
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        $this->notify($donation->fresh(['program', 'donor']));

        return redirect()->route('admin.donasi.index', ['status' => 'menunggu'])
            ->with('success', 'Donasi ' . $donation->kode_donasi . ' ditolak.');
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
            Log::warning('Gagal kirim email donasi ' . $donation->kode_donasi . ': ' . $e->getMessage());
        }
    }
}
