<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Panel kepsek: daftar mapel read-only (tanpa CRUD).
     */
    public function indexKepsek(Request $request)
    {
        $search = $request->input('search');

        $mapels = Mapel::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_mapel', 'like', "%{$search}%");
            })
            ->orderBy('nama_mapel', 'asc')
            ->paginate(10);

        $mapels->appends(['search' => $search]);

        return view('kepsek.data_mapel.index', compact('mapels', 'search'));
    }

    /**
     * Panel Guru: daftar mapel read-only (tanpa CRUD).
     */
    public function indexMapel(Request $request)
    {
        $search = $request->input('search');

        $mapels = Mapel::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_mapel', 'like', "%{$search}%");
            })
            ->orderBy('nama_mapel', 'asc')
            ->paginate(10);

        $mapels->appends(['search' => $search]);

        return view('guru.data_mapel.index', compact('mapels', 'search'));
    }

    /**
     * Tampilkan daftar mapel dengan pagination dan search.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Mapel::query();

        if ($search) {
            $query->where('nama_mapel', 'like', "%{$search}%");
        }

        $mapels = $query->orderBy('nama_mapel')->paginate(10);
        $mapels->appends(['search' => $search]);

        return view('admin.data_mapel.index', compact('mapels'));
    }

    public function create()
    {
        return view('admin.data_mapel.tambah_mapel');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel'   => 'required|string|unique:mapels,kode_mapel',
            'nama_mapel'   => 'required|string',
            'keterangan'   => 'nullable|string',
            'semester'     => 'required|string',
            'kkm'          => 'nullable|integer',
            'tahun_ajaran' => 'required|string', // ✅ validasi tahun ajaran
        ]);

        Mapel::create([
            'kode_mapel'   => $request->kode_mapel,
            'nama_mapel'   => $request->nama_mapel,
            'keterangan'   => $request->keterangan,
            'semester'     => $request->semester,
            'kkm'          => $request->kkm,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('admin.data_mapel.index')
                         ->with('success', 'Data Mapel berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mapel = Mapel::findOrFail($id);
        return view('admin.data_mapel.edit_mapel', compact('mapel'));
    }

    public function update(Request $request, $id)
    {
        $mapel = Mapel::findOrFail($id);

        $request->validate([
            'kode_mapel'   => 'required|string|unique:mapels,kode_mapel,' . $id,
            'nama_mapel'   => 'required|string',
            'keterangan'   => 'nullable|string',
            'semester'     => 'required|string',
            'kkm'          => 'nullable|integer',
            'tahun_ajaran' => 'required|string', // ✅ validasi tahun ajaran
        ]);

        $mapel->update([
            'kode_mapel'   => $request->kode_mapel,
            'nama_mapel'   => $request->nama_mapel,
            'keterangan'   => $request->keterangan,
            'semester'     => $request->semester,
            'kkm'          => $request->kkm,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('admin.data_mapel.index')
                         ->with('success', 'Data Mapel berhasil diupdate.');
    }

    public function destroy($id)
    {
        $mapel = Mapel::findOrFail($id);
        $mapel->delete();

        return redirect()->route('admin.data_mapel.index')
                         ->with('success', 'Data Mapel berhasil dihapus.');
    }
}
