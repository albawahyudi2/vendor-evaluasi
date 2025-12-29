@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Data Proyek Vendor</h5>
            <a href="/projects/create" class="btn btn-primary btn-sm">
                + Tambah Proyek
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Vendor</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Tanggal Selesai</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $project->vendor->nama_vendor }}</td>
                        <td>Rp {{ number_format($project->nilai, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge
                                {{ $project->status == 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td>{{ $project->tanggal_selesai }}</td>
                        <td class="text-center">
                            <a href="/projects/{{ $project->id }}/edit"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="/projects/{{ $project->id }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                  onclick="return confirm('Yakin ingin menghapus proyek ini?')">
                                  Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
