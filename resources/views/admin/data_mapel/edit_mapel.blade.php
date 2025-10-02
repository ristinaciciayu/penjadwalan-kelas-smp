@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Judul -->
    <h1 class="mb-4 fw-bold text-start text-secondary">Edit Data Mapel</h1>

    <!-- Card Form -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header text-white fw-semibold rounded-top" style="background-color: #465C88;">
            <i class="bi bi-pencil-square"></i> Form Edit Mapel
        </div>
        <div class="card-body">
            <form action="{{ route('admin.data_mapel.update', $mapel->id) }}" method="POST">
                @csrf
                @method('PUT')

                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <tr>
                            <th class="bg-light text-center fw-semibold" style="width: 220px;">Kode Mapel</th>
                            <td>
                                <input type="text" class="form-control rounded-pill bg-white" id="kode_mapel" 
                                       name="kode_mapel" value="{{ old('kode_mapel', $mapel->kode_mapel) }}" required>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light text-center fw-semibold">Nama Mapel</th>
                            <td>
                                <input type="text" class="form-control rounded-pill bg-white" id="nama_mapel" 
                                       name="nama_mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light text-center fw-semibold">Keterangan</th>
                            <td>
                                <input type="text" class="form-control rounded-pill bg-white" id="keterangan" 
                                       name="keterangan" value="{{ old('keterangan', $mapel->keterangan) }}">
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light text-center fw-semibold">Semester</th>
                            <td>
                                <select class="form-select rounded-pill bg-white" id="semester" name="semester" required>
                                    <option value="">-- Pilih Semester --</option>
                                    <option value="Ganjil" {{ old('semester', $mapel->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                    <option value="Genap" {{ old('semester', $mapel->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                                </select>
                            </td>
                        </tr>
                        <!-- Tambahan Tahun Ajaran -->
                       <tr>
    <th class="bg-light text-center fw-semibold">Tahun Ajaran</th>
    <td>
        <select class="form-select rounded-pill bg-white" id="tahun_ajaran" name="tahun_ajaran" required>
            <option value="">-- Pilih Tahun Ajaran --</option>
            <option value="2023/2024" {{ old('tahun_ajaran', $mapel->tahun_ajaran ?? '')=='2023/2024' ? 'selected' : '' }}>2023/2024</option>
            <option value="2024/2025" {{ old('tahun_ajaran', $mapel->tahun_ajaran ?? '')=='2024/2025' ? 'selected' : '' }}>2024/2025</option>
            <option value="2025/2026" {{ old('tahun_ajaran', $mapel->tahun_ajaran ?? '')=='2025/2026' ? 'selected' : '' }}>2025/2026</option>
            <option value="2026/2027" {{ old('tahun_ajaran', $mapel->tahun_ajaran ?? '')=='2026/2027' ? 'selected' : '' }}>2026/2027</option>
        </select>
    </td>
</tr>

                    </tbody>
                </table>

                <!-- Tombol -->
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-warning rounded-pill shadow-sm px-4 me-2">
                        <i class="bi bi-pencil-square"></i> Update
                    </button>
                    <a href="{{ route('admin.data_mapel.index') }}" class="btn btn-secondary rounded-pill shadow-sm px-4">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
