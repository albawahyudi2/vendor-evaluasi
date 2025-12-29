@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">
            Vendor dengan Proyek Terbanyak Tahun 
            <span class="text-primary">{{ $tahun }}</span>
        </h4>

        @if ($data)
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">
                                {{ $data->nama_vendor }}
                            </h5>
                            <p class="display-6 text-primary fw-bold">
                                {{ $data->jumlah_proyek }}
                            </p>
                            <p class="text-muted mb-0">Total Proyek</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-warning">
                Tidak ada data proyek pada tahun {{ $tahun }}.
            </div>
        @endif
    </div>
</div>
@endsection
