<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Program;

class HomeController extends Controller
{
    public function index()
    {
        $programs = Program::withCollected()
            ->where('status_program', Program::STATUS_ACTIVE)
            ->latest('id_program')
            ->take(6)
            ->get();

        $stats = [
            'collected' => (int) Donation::where('status_donasi', Donation::VERIFIED)->sum('nominal'),
            'donors' => Donation::where('status_donasi', Donation::VERIFIED)->count(),
            'programs' => Program::count(),
        ];

        $recent = Donation::with(['program', 'donor'])
            ->where('status_donasi', Donation::VERIFIED)
            ->latest('verified_at')
            ->take(5)
            ->get();

        return view('home', compact('programs', 'stats', 'recent'));
    }
}
