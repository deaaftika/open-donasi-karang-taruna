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
            'collected' => (int) Donation::where('status', Donation::VERIFIED)->sum('amount'),
            'incoming' => Donation::count(),
            'pending' => Donation::where('status', Donation::PENDING)->count(),
            'active_programs' => Program::where('status', 'berjalan')->count(),
        ];

        $pending = Donation::with('program')
            ->where('status', Donation::PENDING)
            ->oldest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'pending'));
    }
}
