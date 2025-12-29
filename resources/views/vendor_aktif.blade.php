@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-3">
            Vendor Aktif dengan Total Nilai Proyek > 
            <span class="text-primary">Rp {{ number_format($nilai, 0, ',', '.') }}</span>
        </h4>

        @if ($data->isEmpty())
            <div class="alert alert-warning">
                Tidak ada vendor yang memenuhi kriteria.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Vendor</th>
                            <th>Total Nilai Proyek</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $row->nama_vendor }}</td>
                            <td class="text-success fw-bold">
                                Rp {{ number_format($row->total_nilai, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
