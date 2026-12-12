<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $programs = Program::withCollected()
            ->when($request->filled('q'), fn ($q) => $q->where('judul_program', 'like', '%' . $request->q . '%'))
            ->when(
                $request->filled('kategori') && in_array($request->kategori, config('donasi.categories')),
                fn ($q) => $q->where('kategori', $request->kategori)
            )
            ->orderByRaw("status_program = 'Aktif' desc")
            ->latest('id_program')
            ->paginate(9)
            ->withQueryString();

        return view('program.index', compact('programs'));
    }

    public function show(Program $program)
    {
        $program->load('activeFundReports');

        $donors = $program->donations()
            ->with('donor')
            ->where('status_donasi', Donation::VERIFIED)
            ->latest('verified_at')
            ->take(10)
            ->get();

        return view('program.show', [
            'program' => $program,
            'donors' => $donors,
            'donorCount' => $program->donations()->where('status_donasi', Donation::VERIFIED)->count(),
            'spent' => (int) $program->activeFundReports->sum('jumlah_dana'),
        ]);
    }
}
