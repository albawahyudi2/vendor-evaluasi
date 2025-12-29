<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Daftar proyek
    public function index()
    {
        $projects = Project::with('vendor')->get();
        return view('projects.index', compact('projects'));
    }

    // Form tambah proyek
    public function create()
    {
        $vendors = Vendor::where('aktif', true)->get();
        return view('projects.create', compact('vendors'));
    }

    // Simpan proyek
    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'nilai' => 'required|integer|min:1',
            'status' => 'required|string',
            'tanggal_selesai' => 'required|date',
        ]);

        Project::create([
            'vendor_id' => $request->vendor_id,
            'nilai' => $request->nilai,
            'status' => $request->status,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect('/projects')->with('success', 'Proyek berhasil ditambahkan');
    }

    // Form edit proyek
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $vendors = Vendor::where('aktif', true)->get();

        return view('projects.edit', compact('project', 'vendors'));
    }

    // Update proyek
    public function update(Request $request, $id)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'nilai' => 'required|integer|min:1',
            'status' => 'required|string',
            'tanggal_selesai' => 'required|date',
        ]);

        $project = Project::findOrFail($id);
        $project->update([
            'vendor_id' => $request->vendor_id,
            'nilai' => $request->nilai,
            'status' => $request->status,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect('/projects')->with('success', 'Proyek berhasil diperbarui');
    }

    // Hapus proyek
    public function destroy($id)
    {
        Project::findOrFail($id)->delete();
        return redirect('/projects')->with('success', 'Proyek berhasil dihapus');
    }
}
