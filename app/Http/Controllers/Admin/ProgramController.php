<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::withCollected()->withCount('fundReports')->latest()->paginate(15);

        return view('admin.program.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.program.form', ['program' => new Program(['status' => 'berjalan'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('program', 'public');
        }

        Program::create($data);

        return redirect()->route('admin.program.index')->with('success', 'Program ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.program.form', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('program', 'public');
        }

        $program->update($data);

        return redirect()->route('admin.program.index')->with('success', 'Program diperbarui.');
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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }
}
