@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">
            Vendor Aktif dengan Proyek Selesai
        </h4>

        @if ($vendors->isEmpty())
            <div class="alert alert-warning">
                Tidak ada vendor aktif dengan proyek selesai.
            </div>
        @else
            <div class="accordion" id="vendorAccordion">
                @foreach ($vendors as $vendor)
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#vendor{{ $vendor->id }}">
                            {{ $vendor->nama_vendor }}
                        </button>
                    </h2>

                    <div id="vendor{{ $vendor->id }}" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nilai Proyek</th>
                                            <th>Status</th>
                                            <th>Tanggal Selesai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($vendor->projects as $project)
                                            @if ($project->status === 'selesai')
                                            <tr>
                                                <td>
                                                    Rp {{ number_format($project->nilai, 0, ',', '.') }}
                                                </td>
                                                <td>
                                                    <span class="badge bg-success">
                                                        Selesai
                                                    </span>
                                                </td>
                                                <td>{{ $project->tanggal_selesai }}</td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
