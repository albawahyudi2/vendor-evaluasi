<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVendor = Vendor::count();
        $vendorAktif = Vendor::where('aktif', 1)->count();
        $totalProyek = Project::count();
        $totalNilai = Project::sum('nilai');

        return view('dashboard', compact(
            'totalVendor',
            'vendorAktif',
            'totalProyek',
            'totalNilai'
        ));
    }
}
