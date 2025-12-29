<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // Halaman laporan utama
    public function index(Request $request)
    {
        $nilaiMinimal = $request->nilai ?? 1000000;
        $tahun = $request->tahun ?? date('Y');

        // LAPORAN 1:
        // Vendor aktif dengan total nilai proyek > X
        $laporan1 = DB::table('vendors')
            ->join('projects', 'vendors.id', '=', 'projects.vendor_id')
            ->where('vendors.aktif', 1)
            ->select(
                'vendors.nama_vendor',
                DB::raw('SUM(projects.nilai) as total_nilai')
            )
            ->groupBy('vendors.nama_vendor')
            ->having('total_nilai', '>', $nilaiMinimal)
            ->get();

        // LAPORAN 2:
        // Vendor dengan proyek terbanyak dalam 1 tahun
        $laporan2 = DB::table('vendors')
            ->join('projects', 'vendors.id', '=', 'projects.vendor_id')
            ->whereYear('projects.tanggal_selesai', $tahun)
            ->select(
                'vendors.nama_vendor',
                DB::raw('COUNT(projects.id) as total_proyek')
            )
            ->groupBy('vendors.nama_vendor')
            ->orderByDesc('total_proyek')
            ->get();

        return view('laporan.index', compact(
            'laporan1',
            'laporan2',
            'nilaiMinimal',
            'tahun'
        ));
    }
}
