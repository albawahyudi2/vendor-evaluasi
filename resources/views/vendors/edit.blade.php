@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Edit Vendor</h4>

        <form action="/vendors/{{ $vendor->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Vendor</label>
                <input type="text" name="nama_vendor" class="form-control"
                       value="{{ $vendor->nama_vendor }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Vendor</label>
                <select name="aktif" class="form-select">
                    <option value="1" {{ $vendor->aktif ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$vendor->aktif ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="d-flex justify-content-end">
                <a href="/vendors" class="btn btn-secondary me-2">Batal</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
