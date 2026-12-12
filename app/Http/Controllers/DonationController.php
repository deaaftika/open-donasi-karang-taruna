<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Donor;
use App\Models\PaymentProof;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DonationController extends Controller
{
    public function create(Program $program)
    {
        abort_unless($program->is_running, 404);

        return view('donasi.create', compact('program'));
    }

    public function store(Request $request, Program $program)
    {
        abort_unless($program->is_running, 404);

        // Nominal boleh diketik "50.000" atau "Rp 50000".
        $request->merge(['amount' => preg_replace('/\D/', '', (string) $request->input('amount'))]);

        $data = $request->validate([
            'donor_name' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:100', function ($attr, $value, $fail) {
                $phone = preg_replace('/[\s\-]/', '', $value);
                $isEmail = filter_var($value, FILTER_VALIDATE_EMAIL);
                $isPhone = preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $phone);
                if (! $isEmail && ! $isPhone) {
                    $fail('Isi dengan email atau nomor WhatsApp yang valid (contoh: 0812xxxxxxxx).');
                }
            }],
            'amount' => ['required', 'integer', 'min:' . config('donasi.min_amount')],
            'payment_method' => ['required', Rule::in(array_keys(config('donasi.methods')))],
            'is_anonymous' => ['nullable', 'boolean'],
            'message' => ['nullable', 'string', 'max:200'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'amount.min' => 'Nominal donasi minimal Rp ' . number_format(config('donasi.min_amount'), 0, ',', '.') . '.',
            'proof.required' => 'Unggah bukti pembayaran (JPG atau PNG).',
            'proof.max' => 'Ukuran bukti pembayaran maksimal 5 MB.',
            'proof.mimes' => 'Bukti pembayaran harus berformat JPG atau PNG.',
        ]);

        // Bukti disimpan di disk privat; hanya admin yang bisa membukanya.
        $path = $request->file('proof')->store('bukti-donasi', 'local');
        $isAnon = $request->boolean('is_anonymous');

        $donation = DB::transaction(function () use ($program, $data, $isAnon, $path) {
            $donor = Donor::firstOrCreate(
                [
                    'nama_donatur' => $data['donor_name'],
                    'kontak' => $data['contact'],
                ]
            );

            $donation = Donation::create([
                'id_donatur' => $donor->id_donatur,
                'id_program' => $program->id_program,
                'nama_donatur_tampil' => $isAnon ? 'Anonim' : $data['donor_name'],
                'is_anonim' => $isAnon,
                'nominal' => $data['amount'],
                'metode_pembayaran' => $data['payment_method'],
                'pesan' => $data['message'] ?? null,
                'status_donasi' => Donation::PENDING,
                'tanggal_donasi' => now(),
            ]);

            PaymentProof::create([
                'id_donasi' => $donation->id_donasi,
                'file_bukti' => $path,
                'tanggal_upload' => now(),
            ]);

            return $donation;
        });

        return redirect()->route('donasi.success', $donation->kode_donasi);
    }

    public function success(string $code)
    {
        $donation = Donation::with(['program', 'donor', 'paymentProof'])
            ->where('kode_donasi', $code)
            ->firstOrFail();

        return view('donasi.success', compact('donation'));
    }

    public function track(Request $request)
    {
        $donation = null;
        $code = strtoupper(trim((string) $request->query('code')));

        if ($code !== '') {
            $donation = Donation::with(['program', 'donor', 'paymentProof'])
                ->where('kode_donasi', $code)
                ->first();
        }

        return view('donasi.track', compact('donation', 'code'));
    }
}
