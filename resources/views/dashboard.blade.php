@extends('layouts.app')

@section('content')
<h4 class="mb-4 fw-bold">Dashboard</h4>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Vendor</small>
                <h3 class="fw-bold">{{ $totalVendor }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Vendor Aktif</small>
                <h3 class="fw-bold">{{ $vendorAktif }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Proyek</small>
                <h3 class="fw-bold">{{ $totalProyek }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Nilai Proyek</small>
                <h4 class="fw-bold">
                    Rp {{ number_format($totalNilai, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
</div>
@endsection
