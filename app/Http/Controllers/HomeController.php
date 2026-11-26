<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Program;

class HomeController extends Controller
{
    public function index()
    {
        $programs = Program::withCollected()
            ->where('status', 'berjalan')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'collected' => (int) Donation::where('status', Donation::VERIFIED)->sum('amount'),
            'donors' => Donation::where('status', Donation::VERIFIED)->count(),
            'programs' => Program::count(),
        ];

        $recent = Donation::with('program')
            ->where('status', Donation::VERIFIED)
            ->latest('verified_at')
            ->take(5)
            ->get();

        return view('home', compact('programs', 'stats', 'recent'));
    }
}
