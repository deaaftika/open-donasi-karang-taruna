<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Support\Facades\DB;

class RecapController extends Controller
{
    public function index()
    {
        // FR-18: jumlah donasi per status dan dana terkumpul per kategori.
        $byStatus = Donation::selectRaw('status, count(*) as total, sum(amount) as nominal')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $byCategory = DB::table('programs')
            ->leftJoin('donations', function ($join) {
                $join->on('donations.program_id', '=', 'programs.id')
                    ->where('donations.status', Donation::VERIFIED);
            })
            ->selectRaw('programs.category, count(donations.id) as donations_count, coalesce(sum(donations.amount),0) as collected')
            ->groupBy('programs.category')
            ->get();

        return view('admin.laporan.rekap', compact('byStatus', 'byCategory'));
    }
}
