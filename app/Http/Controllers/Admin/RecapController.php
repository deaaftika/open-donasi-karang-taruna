<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Support\Facades\DB;

class RecapController extends Controller
{
    public function index()
    {
        $rawByStatus = Donation::selectRaw('status_donasi, count(*) as total, sum(nominal) as nominal')
            ->groupBy('status_donasi')
            ->get()
            ->keyBy('status_donasi');

        $byStatus = collect([
            'menunggu' => $rawByStatus->get(Donation::PENDING),
            'terverifikasi' => $rawByStatus->get(Donation::VERIFIED),
            'ditolak' => $rawByStatus->get(Donation::REJECTED),
        ])->filter();

        $byCategory = DB::table('program_donasi')
            ->leftJoin('donasi', function ($join) {
                $join->on('donasi.id_program', '=', 'program_donasi.id_program')
                    ->where('donasi.status_donasi', Donation::VERIFIED);
            })
            ->selectRaw('program_donasi.kategori as category, count(donasi.id_donasi) as donations_count, coalesce(sum(donasi.nominal),0) as collected')
            ->groupBy('program_donasi.kategori')
            ->get();

        return view('admin.laporan.rekap', compact('byStatus', 'byCategory'));
    }
}
