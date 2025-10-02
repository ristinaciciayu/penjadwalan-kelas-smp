<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalController extends Controller
{
    // CETAK PDF (semua / dengan filter)
    public function cetakPdf(Request $request)
    {
        $query = Jadwal::with(['kelas','mapel','guru']);

        // filter kelas
        if ($request->kelas_id) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // filter guru
        if ($request->guru_id) {
            $query->where('guru_id', $request->guru_id);
        }

        // filter hari
        if ($request->hari) {
            $query->where('hari', $request->hari);
        }

        // filter semester
        if ($request->semester) {
            $query->whereHas('mapel', function($q) use ($request) {
                $q->where('semester', $request->semester);
            });
        }

        // filter tahun ajaran
        if ($request->tahun_ajaran) {
            $query->whereHas('mapel', function($q) use ($request) {
                $q->where('tahun_ajaran', $request->tahun_ajaran);
            });
        }

        // filter jadwal saya
        if ($request->type === 'saya') {
            $guruId = auth()->user()->guru->id ?? null;
            if ($guruId) {
                $query->where('guru_id', $guruId);
            } else {
                $query->where('guru_id', auth()->id()); // fallback
            }
        }

        // ✅ urutan hari dengan CASE WHEN (bisa jalan di SQLite)
        $orderHari = "CASE hari
            WHEN 'Senin' THEN 1
            WHEN 'Selasa' THEN 2
            WHEN 'Rabu' THEN 3
            WHEN 'Kamis' THEN 4
            WHEN 'Jumat' THEN 5
            WHEN 'Sabtu' THEN 6
            WHEN 'Minggu' THEN 7
        END";

        $jadwals = $query->orderByRaw($orderHari)
                         ->orderBy('waktu_mulai')
                         ->get();

        $pdf = Pdf::loadView('admin.kelola_jadwal.cetakpdf', compact('jadwals'));
        return $pdf->stream('jadwal.pdf');
    }

    // INDEX (dinamis sesuai role)
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        $gurus = Guru::all();

        $semesters = Mapel::select('semester')->distinct()->pluck('semester');
        $tahunAjarans = Mapel::select('tahun_ajaran')->distinct()->pluck('tahun_ajaran');

        $urutanHari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];

        // --- query jadwal pribadi guru ---
        $jadwalSaya = null;
        if ($request->is('guru/*')) {
            $orderHari = "CASE hari
                WHEN 'Senin' THEN 1
                WHEN 'Selasa' THEN 2
                WHEN 'Rabu' THEN 3
                WHEN 'Kamis' THEN 4
                WHEN 'Jumat' THEN 5
                WHEN 'Sabtu' THEN 6
                WHEN 'Minggu' THEN 7
            END";

            $jadwalSaya = Jadwal::with(['kelas','mapel','guru'])
                ->whereHas('guru', function($q) {
                    $q->where('nama', auth()->user()->name);
                })
                ->when($request->kelas_id, fn($q) => $q->where('kelas_id', $request->kelas_id))
                ->when($request->hari, fn($q) => $q->where('hari', $request->hari))
                ->when($request->semester, function($q) use ($request) {
                    $q->whereHas('mapel', function($q2) use ($request) {
                        $q2->where('semester', $request->semester);
                    });
                })
                ->when($request->tahun_ajaran, function($q) use ($request) {
                    $q->whereHas('mapel', function($q2) use ($request) {
                        $q2->where('tahun_ajaran', $request->tahun_ajaran);
                    });
                })
                ->orderByRaw($orderHari)
                ->orderBy('waktu_mulai')
                ->get()
                ->groupBy('hari');
        }

        // --- query jadwal global ---
        $query = Jadwal::with(['kelas','mapel','guru']);

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('kelas', fn($q2) => $q2->where('kelas', 'like', "%{$search}%"))
                  ->orWhereHas('mapel', fn($q2) => $q2->where('nama_mapel', 'like', "%{$search}%"))
                  ->orWhereHas('guru', fn($q2) => $q2->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($request->kelas_id) $query->where('kelas_id', $request->kelas_id);
        if ($request->guru_id) $query->where('guru_id', $request->guru_id);
        if ($request->hari) $query->where('hari', $request->hari);

        if ($request->semester) {
            $query->whereHas('mapel', fn($q) => $q->where('semester', $request->semester));
        }
        if ($request->tahun_ajaran) {
            $query->whereHas('mapel', fn($q) => $q->where('tahun_ajaran', $request->tahun_ajaran));
        }

        $jadwals = $query->orderBy('waktu_mulai')->get()->groupBy('hari');
        $jadwals = $jadwals->sortBy(fn($value, $key) => array_search($key, $urutanHari));

        if ($request->is('admin/*')) {
            return view('admin.kelola_jadwal.index', compact('jadwals','kelas','gurus','semesters','tahunAjarans'));
        } elseif ($request->is('kepsek/*')) {
            return view('kepsek.kelola_jadwal.index', compact('jadwals','kelas','gurus','semesters','tahunAjarans'));
        } elseif ($request->is('guru/*')) {
            return view('guru.kelola_jadwal.index', compact('jadwals','jadwalSaya','kelas','gurus','semesters','tahunAjarans'));
        }
    }

    // ================== HANYA ADMIN YANG BISA CRUD ==================
    public function create()
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        $guru  = Guru::all();

        return view('admin.kelola_jadwal.tambah_jadwal', compact('kelas','mapel','guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'       => 'required',
            'mapel_id'       => 'required',
            'guru_id'        => 'required',
            'hari'           => 'required',
            'waktu_mulai'    => 'required|date_format:H:i',
            'waktu_selesai'  => 'required|date_format:H:i|after:waktu_mulai',
        ]);

        // ✅ Cek bentrok jadwal
        $bentrok = Jadwal::where('hari', $request->hari)
            ->where('guru_id', $request->guru_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('waktu_mulai', [$request->waktu_mulai, $request->waktu_selesai])
                      ->orWhereBetween('waktu_selesai', [$request->waktu_mulai, $request->waktu_selesai]);
            })
            ->exists();

        if ($bentrok) {
            return redirect()->back()
                ->withErrors(['jadwal' => 'Jadwal bentrok dengan guru lain pada jam yang sama.'])
                ->withInput();
        }

        Jadwal::create($request->all());

        return redirect()->route('admin.kelola_jadwal.index')
                         ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $kelola_jadwal)
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        $guru  = Guru::all();

        return view('admin.kelola_jadwal.edit_jadwal', compact('kelola_jadwal','kelas','mapel','guru'));
    }

    public function update(Request $request, Jadwal $kelola_jadwal)
    {
        $request->validate([
            'kelas_id'       => 'required',
            'mapel_id'       => 'required',
            'guru_id'        => 'required',
            'hari'           => 'required',
            'waktu_mulai'    => 'required|date_format:H:i',
            'waktu_selesai'  => 'required|date_format:H:i|after:waktu_mulai',
        ]);

        // ✅ Cek bentrok jadwal (kecuali dirinya sendiri)
        $bentrok = Jadwal::where('hari', $request->hari)
            ->where('guru_id', $request->guru_id)
            ->where('id','!=',$kelola_jadwal->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('waktu_mulai', [$request->waktu_mulai, $request->waktu_selesai])
                      ->orWhereBetween('waktu_selesai', [$request->waktu_mulai, $request->waktu_selesai]);
            })
            ->exists();

        if ($bentrok) {
            return redirect()->back()
                ->withErrors(['jadwal' => 'Jadwal bentrok dengan guru lain pada jam yang sama.'])
                ->withInput();
        }

        $kelola_jadwal->update($request->all());

        return redirect()->route('admin.kelola_jadwal.index')
                         ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $kelola_jadwal)
    {
        $kelola_jadwal->delete();

        return redirect()->route('admin.kelola_jadwal.index')
                         ->with('success', 'Jadwal berhasil dihapus.');
    }
}
