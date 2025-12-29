@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Edit Proyek</h4>

        <form action="/projects/{{ $project->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Vendor</label>
                <select name="vendor_id" class="form-select">
                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}"
                            {{ $project->vendor_id == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->nama_vendor }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai Proyek</label>
                <input type="number" name="nilai" class="form-control"
                       value="{{ $project->nilai }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status Proyek</label>
                <select name="status" class="form-select">
                    <option value="aktif" {{ $project->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="selesai" {{ $project->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control"
                       value="{{ $project->tanggal_selesai }}">
            </div>

            <div class="d-flex justify-content-end">
                <a href="/projects" class="btn btn-secondary me-2">Batal</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
