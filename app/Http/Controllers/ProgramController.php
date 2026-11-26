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
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->when(
                $request->filled('kategori') && in_array($request->kategori, config('donasi.categories')),
                fn ($q) => $q->where('category', $request->kategori)
            )
            ->orderByRaw("status = 'berjalan' desc")
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('program.index', compact('programs'));
    }

    public function show(Program $program)
    {
        $program->load('activeFundReports');

        $donors = $program->donations()
            ->where('status', Donation::VERIFIED)
            ->latest('verified_at')
            ->take(10)
            ->get();

        return view('program.show', [
            'program' => $program,
            'donors' => $donors,
            'donorCount' => $program->donations()->where('status', Donation::VERIFIED)->count(),
            'spent' => (int) $program->activeFundReports->sum('amount'),
        ]);
    }
}