<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Vendor;

class ReportController extends Controller
{

    public function vendorAktif($nilai)
    {
        $data = DB::table('vendors')
            ->join('projects', 'vendors.id', '=', 'projects.vendor_id')
            ->select(
                'vendors.nama_vendor',
                DB::raw('SUM(projects.nilai) as total_nilai')
            )
            ->where('vendors.aktif', true)
            ->groupBy('vendors.nama_vendor')
            ->having('total_nilai', '>', $nilai)
            ->get();

        return view('vendor_aktif', compact('data', 'nilai'));
    }

    public function vendorTerbanyak($tahun)
    {
        $data = DB::table('vendors')
            ->join('projects', 'vendors.id', '=', 'projects.vendor_id')
            ->select(
                'vendors.nama_vendor',
                DB::raw('COUNT(projects.id) as jumlah_proyek')
            )
            ->whereYear('projects.tanggal_selesai', $tahun)
            ->groupBy('vendors.nama_vendor')
            ->orderByDesc('jumlah_proyek')
            ->first();

        return view('vendor_terbanyak', compact('data', 'tahun'));
    }

    public function vendorAktifProyekSelesai()
    {
        $vendors = Vendor::with('projects')
            ->where('aktif', true)
            ->whereHas('projects', function ($q) {
                $q->where('status', 'selesai');
            })
            ->get();

        return view('vendor_filter', compact('vendors'));
    }
}
