@extends('layouts.app')

@section('content')
<div class="card shadow-sm col-md-8">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Proyek</h5>

        <form action="/projects" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Vendor</label>
                <select name="vendor_id" class="form-select">
                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}">
                            {{ $vendor->nama_vendor }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai Proyek</label>
                <input type="number" name="nilai" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="selesai">Selesai</option>
                    <option value="proses">Proses</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/projects" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
