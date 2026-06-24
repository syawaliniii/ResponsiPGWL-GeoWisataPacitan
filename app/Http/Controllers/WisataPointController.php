<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WisataPoint;

class WisataPointController extends Controller
{
    /* ===================== INDEX ===================== */
    public function index()
    {
        $wisata = WisataPoint::orderBy('id', 'desc')->get();
        return view('wisata.index', compact('wisata'));
    }

    /* ===================== CREATE ===================== */
    public function create()
    {
        return view('wisata.create');
    }

    /* ===================== STORE ===================== */
    public function store(Request $request)
    {
        $request->validate([
            'nama_wisata' => 'required',
            'kategori' => 'required',
            'kecamatan' => 'required',
            'latitude' => 'required',
            'longitude' => 'required'
        ]);

        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $namaFoto = time() . '.' . $request->foto->extension();

            $request->foto->storeAs(
                'wisata',
                $namaFoto,
                'public'
            );
        }

        WisataPoint::create([
            'nama_wisata' => $request->nama_wisata,
            'kategori' => $request->kategori,
            'kecamatan' => $request->kecamatan,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi ?: '-',
            'harga_tiket' => $request->harga_tiket,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'foto' => $namaFoto
        ]);

        return redirect('/wisata');
    }

    /* ===================== EDIT ===================== */
    public function edit($id)
    {
        $wisata = WisataPoint::findOrFail($id);
        return view('wisata.edit', compact('wisata'));
    }

    /* ===================== UPDATE ===================== */
    public function update(Request $request, $id)
    {
        $wisata = WisataPoint::findOrFail($id);

        $wisata->update([
            'nama_wisata' => $request->nama_wisata,
            'kategori' => $request->kategori,
            'kecamatan' => $request->kecamatan,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi ?: '-',
            'harga_tiket' => $request->harga_tiket,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude
        ]);

        return redirect('/wisata');
    }

    /* ===================== DELETE ===================== */
    public function destroy($id)
    {
        WisataPoint::findOrFail($id)->delete();
        return redirect('/wisata');
    }

    /* ===================== PETA ===================== */
   public function peta()
{
    $wisata = \App\Models\WisataPoint::all();

    $jalur = DB::select("
        SELECT *,
        ST_AsGeoJSON(geom) AS geojson
        FROM wisata_polylines
    ");

    $kawasan = DB::select("
        SELECT
            id,
            nama_kawasan,
            deskripsi,
            foto,
            ST_AsGeoJSON(geom) AS geojson
        FROM wisata_polygons
    ");

    return view('peta', compact('wisata', 'jalur', 'kawasan'));
}
}
