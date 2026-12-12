<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Program;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'collected' => (int) Donation::where('status_donasi', Donation::VERIFIED)->sum('nominal'),
            'incoming' => Donation::count(),
            'pending' => Donation::where('status_donasi', Donation::PENDING)->count(),
            'active_programs' => Program::where('status_program', Program::STATUS_ACTIVE)->count(),
        ];

        $pending = Donation::with(['program', 'donor'])
            ->where('status_donasi', Donation::PENDING)
            ->oldest('id_donasi')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'pending'));
    }
}
