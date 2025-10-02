@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 fw-bold text-secondary">Data Jadwal</h1>

    <div class="card border-0 shadow-sm rounded-3">
        <!-- Header -->
        <div class="card-header bg-white border-0">
            <div class="row g-2 align-items-center">
                <!-- Tombol Cetak PDF -->
                <div class="col-12 col-md-4 d-flex gap-2">
                    <a href="{{ route('guru.kelola_jadwal.cetakPdf', request()->all()) }}" 
                       class="btn btn-danger shadow-sm" target="_blank">
                        <i class="bi bi-printer"></i> Cetak PDF
                    </a>
                </div>

                <!-- Filter -->
                <div class="col-12 col-md-8">
                    <form action="{{ route('guru.kelola_jadwal.index') }}" method="GET">
                        <div class="row g-2">
                            <div class="col-md">
                                <select name="kelas_id" class="form-select rounded-pill border-primary">
                                    <option value="">Semua Kelas</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                            {{ $k->kelas }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md">
                                <select name="hari" class="form-select rounded-pill border-primary">
                                    <option value="">Semua Hari</option>
                                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
                                        <option value="{{ $h }}" {{ request('hari') == $h ? 'selected' : '' }}>
                                            {{ $h }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-auto d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary rounded-pill">
                                    <i class="bi bi-funnel"></i> Filter
                                </button>
                                <a href="{{ route('guru.kelola_jadwal.index') }}" class="btn btn-outline-secondary rounded-pill">
                                    <i class="bi bi-arrow-clockwise"></i> Refresh
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Hari</th>
                            <th>Kelas</th>
                            <th>Mapel</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $hari => $items)
                            @foreach($items as $index => $jadwal)
                                <tr>
                                    {{-- tampilkan hari hanya sekali --}}
                                    @if($index == 0)
                                        <td rowspan="{{ $items->count() }}" class="fw-bold align-middle">
                                            <span class="badge bg-info text-dark px-3 py-2 rounded-pill">
                                                {{ $hari }}
                                            </span>
                                        </td>
                                    @endif
                                    <td class="fw-semibold">{{ $jadwal->kelas->kelas ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-success px-3 py-2 rounded-pill">
                                            {{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger px-3 py-2 rounded-pill">
                                            {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H:i') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Data jadwal tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Hover effect -->
<style>
    .table-hover tbody tr:hover {
        background-color: #f1f5ff;
        transition: all 0.2s ease-in-out;
    }
</style>
@endsection
