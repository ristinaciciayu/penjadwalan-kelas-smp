@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 fw-bold text-secondary">Data Jadwal</h1>
  
    <form method="GET" action="{{ url()->current() }}" class="mb-3 d-flex align-items-center gap-2">
        <!-- Filter Semester -->
        <select name="semester" class="form-select form-select-sm w-auto">
            <option value="">-- Pilih Semester --</option>
            @foreach($semesters as $semester)
                <option value="{{ $semester }}" {{ request('semester') == $semester ? 'selected' : '' }}>
                    {{ $semester }}
                </option>
            @endforeach
        </select>

        <!-- Filter Tahun Ajaran -->
        <select name="tahun_ajaran" class="form-select form-select-sm w-auto">
            <option value="">-- Pilih Tahun Ajaran --</option>
            @foreach($tahunAjarans as $tahun)
                <option value="{{ $tahun }}" {{ request('tahun_ajaran') == $tahun ? 'selected' : '' }}>
                    {{ $tahun }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
    </form>

    <!-- Tabel khusus jadwal guru login -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-success">Jadwal Saya</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="bg-success text-white">
                        <tr>
                            <th>Hari</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Mapel</th>
                            <th>Kelas</th>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalSaya as $hari => $items)
                            @foreach($items as $index => $jadwal)
                                <tr>
                                    @if($index == 0)
                                        <td rowspan="{{ $items->count() }}" class="fw-bold align-middle">
                                            {{ $hari }}
                                        </td>
                                    @endif
                                    <td><span class="badge bg-success">{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }}</span></td>
                                    <td><span class="badge bg-danger">{{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H:i') }}</span></td>
                                    <td>{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
                                    <td>{{ $jadwal->kelas->kelas ?? '-' }}</td>
                                    <td><span class="badge bg-info">{{ $jadwal->mapel->semester ?? '-' }}</span></td>
                                    <td><span class="badge bg-warning">{{ $jadwal->mapel->tahun_ajaran ?? '-' }}</span></td>
                                </tr>
                            @endforeach
                        @empty
                            <tr><td colspan="7" class="text-muted py-4">Tidak ada jadwal untuk Anda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Jadwal Keseluruhan -->
    <div class="card shadow-sm">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-primary">Jadwal Keseluruhan</span>
            <a href="{{ route('guru.kelola_jadwal.cetakPdf', request()->all()) }}" 
               class="btn btn-sm btn-danger shadow-sm" target="_blank">
                <i class="bi bi-printer"></i> Cetak PDF
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Hari</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Mapel</th>
                            <th>Kelas</th>
                            <th>Guru</th>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $hari => $items)
                            @foreach($items as $index => $jadwal)
                                <tr>
                                    @if($index == 0)
                                        <td rowspan="{{ $items->count() }}" class="fw-bold align-middle">
                                            {{ $hari }}
                                        </td>
                                    @endif
                                    <td><span class="badge bg-success">{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }}</span></td>
                                    <td><span class="badge bg-danger">{{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H:i') }}</span></td>
                                    <td>{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
                                    <td>{{ $jadwal->kelas->kelas ?? '-' }}</td>
                                    <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                                    <td><span class="badge bg-info">{{ $jadwal->mapel->semester ?? '-' }}</span></td>
                                    <td><span class="badge bg-warning">{{ $jadwal->mapel->tahun_ajaran ?? '-' }}</span></td>
                                </tr>
                            @endforeach
                        @empty
                            <tr><td colspan="8" class="text-muted py-4">Tidak ada jadwal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
