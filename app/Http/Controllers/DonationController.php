<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\Request;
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

        $donation = Donation::create([
            'program_id' => $program->id,
            'donor_name' => $data['donor_name'],
            'contact' => $data['contact'],
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'is_anonymous' => $request->boolean('is_anonymous'),
            'message' => $data['message'] ?? null,
            'proof_path' => $path,
            'status' => Donation::PENDING,
        ]);

        return redirect()->route('donasi.success', $donation->code);
    }

    public function success(string $code)
    {
        $donation = Donation::with('program')->where('code', $code)->firstOrFail();

        return view('donasi.success', compact('donation'));
    }

    public function track(Request $request)
    {
        $donation = null;
        $code = strtoupper(trim((string) $request->query('code')));

        if ($code !== '') {
            $donation = Donation::with('program')->where('code', $code)->first();
        }

        return view('donasi.track', compact('donation', 'code'));
    }
}
