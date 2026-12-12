<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::withCollected()->withCount('fundReports')->latest('id_program')->paginate(15);

        return view('admin.program.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.program.form', ['program' => new Program(['status_program' => Program::STATUS_ACTIVE])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $payload = [
            'id_admin' => $request->user()->id_admin,
            'judul_program' => $data['title'],
            'kategori' => $data['category'],
            'deskripsi' => $data['description'],
            'target_dana' => $data['target_amount'],
            'tanggal_mulai' => now()->toDateString(),
            'status_program' => $data['status'] === 'berjalan' ? Program::STATUS_ACTIVE : Program::STATUS_FINISHED,
        ];

        if ($request->hasFile('image')) {
            $payload['gambar'] = $request->file('image')->store('program', 'public');
        }

        Program::create($payload);

        return redirect()->route('admin.program.index')->with('success', 'Program ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.program.form', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $data = $this->validated($request);

        $payload = [
            'judul_program' => $data['title'],
            'kategori' => $data['category'],
            'deskripsi' => $data['description'],
            'target_dana' => $data['target_amount'],
            'status_program' => $data['status'] === 'berjalan' ? Program::STATUS_ACTIVE : Program::STATUS_FINISHED,
        ];

        if ($request->hasFile('image')) {
            $payload['gambar'] = $request->file('image')->store('program', 'public');
        }

        $program->update($payload);

        return redirect()->route('admin.program.index')->with('success', 'Program diperbarui.');
    }

    public function destroy(Program $program)
    {
        if ($program->is_running) {
            return back()->with('error', 'Program yang masih berjalan tidak dapat dihapus. Ubah status menjadi selesai terlebih dahulu.');
        }

        if ($program->gambar) {
            Storage::disk('public')->delete($program->gambar);
        }

        foreach ($program->donations()->with('paymentProof')->get() as $donation) {
            if ($donation->proof_path) {
                Storage::disk('local')->delete($donation->proof_path);
            }
        }

        foreach ($program->fundReports()->get(['file_bukti', 'dokumentasi']) as $report) {
            if ($report->file_bukti) {
                Storage::disk('local')->delete($report->file_bukti);
            }
            if ($report->dokumentasi) {
                Storage::disk('public')->delete($report->dokumentasi);
            }
        }

        $program->delete();

        return redirect()->route('admin.program.index')->with('success', 'Program dihapus.');
    }

    private function validated(Request $request): array
    {
        $request->merge(['target_amount' => preg_replace('/\D/', '', (string) $request->input('target_amount'))]);

        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(config('donasi.categories'))],
            'description' => ['required', 'string'],
            'target_amount' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['berjalan', 'selesai'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'image.max' => 'Ukuran gambar program maksimal 5 MB.',
            'image.uploaded' => 'Gambar gagal diunggah. Pastikan ukuran file maksimal 5 MB.',
        ]);
    }
}
