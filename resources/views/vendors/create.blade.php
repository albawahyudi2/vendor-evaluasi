@extends('layouts.app')

@section('content')
<div class="card shadow-sm col-md-6">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Vendor</h5>

        <form action="/vendors" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Vendor</label>
                <input type="text" name="nama_vendor" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="aktif" class="form-select">
                    <option value="1">Aktif</option>
                    <option value="0">Tidak Aktif</option>
                </select>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/vendors" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
