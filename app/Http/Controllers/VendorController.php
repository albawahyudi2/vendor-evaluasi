<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    // Menampilkan daftar vendor
    public function index()
    {
        $vendors = Vendor::all();
        return view('vendors.index', compact('vendors'));
    }
    // Form tambah vendor
    public function create()
    {
        return view('vendors.create');
    }
    // Simpan vendor baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'aktif' => 'required|boolean',
        ]);

        Vendor::create([
            'nama_vendor' => $request->nama_vendor,
            'aktif' => $request->aktif,
        ]);

        return redirect('/vendors')->with('success', 'Vendor berhasil ditambahkan');
    }
    // Form edit vendor
    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('vendors.edit', compact('vendor'));
    }
    // Update vendor
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'aktif' => 'required|boolean',
        ]);

        $vendor = Vendor::findOrFail($id);
        $vendor->update([
            'nama_vendor' => $request->nama_vendor,
            'aktif' => $request->aktif,
        ]);

        return redirect('/vendors')->with('success', 'Vendor berhasil diperbarui');
    }
    // Hapus vendor
    public function destroy($id)
    {
        Vendor::findOrFail($id)->delete();
        return redirect('/vendors')->with('success', 'Vendor berhasil dihapus');
    }
}
