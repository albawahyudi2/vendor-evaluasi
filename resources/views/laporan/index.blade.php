@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4">Laporan Evaluasi Vendor</h4>

<!-- FILTER -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Nilai Minimal Proyek</label>
                <input type="number" name="nilai"
                       value="{{ $nilaiMinimal }}"
                       class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun"
                       value="{{ $tahun }}"
                       class="form-control">
            </div>
            <div class="col-md-4 align-self-end">
                <button class="btn btn-primary">
                    Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- LAPORAN 1 -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">
            Vendor Aktif dengan Total Nilai Proyek > Rp {{ number_format($nilaiMinimal, 0, ',', '.') }}
        </h5>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Vendor</th>
                    <th>Total Nilai Proyek</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan1 as $row)
                <tr>
                    <td>{{ $row->nama_vendor }}</td>
                    <td>Rp {{ number_format($row->total_nilai, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center text-muted">
                        Tidak ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- LAPORAN 2 -->
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-3">
            Vendor dengan Proyek Terbanyak Tahun {{ $tahun }}
        </h5>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Vendor</th>
                    <th>Total Proyek</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan2 as $row)
                <tr>
                    <td>{{ $row->nama_vendor }}</td>
                    <td>{{ $row->total_proyek }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center text-muted">
                        Tidak ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
