<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WisataPolyline;

class WisataPolylineController extends Controller
{
    /* ===================== INDEX ===================== */
    public function index()
{
    $jalur = WisataPolyline::all();
    return view('jalur.index', compact('jalur'));
}

    /* ===================== CREATE ===================== */
    public function create()
    {
        return view('jalur.create');
    }

    /* ===================== STORE ===================== */
    public function store(Request $request)
{
    $fotoName = null;

    if ($request->hasFile('foto')) {

        $file = $request->file('foto');

        $fotoName = time() . '.' . $file->getClientOriginalExtension();

        // pastikan folder ada
        $destinationPath = public_path('storage/jalur');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $file->move($destinationPath, $fotoName);
    }

    DB::insert("
        INSERT INTO wisata_polylines
        (nama_jalur, deskripsi, geom, foto, created_at, updated_at)
        VALUES (?, ?, ST_GeomFromText(?, 4326), ?, NOW(), NOW())
    ", [
        $request->nama_jalur,
        $request->deskripsi,
        $request->wkt,
        $fotoName
    ]);

    return redirect('/jalur');
}

    /* ===================== EDIT ===================== */
    public function edit($id)
    {
        $jalur = DB::selectOne("
            SELECT
                id,
                nama_jalur,
                deskripsi,
                foto,
                ST_AsText(geom) as wkt,
                ST_AsGeoJSON(geom) as geojson
            FROM wisata_polylines
            WHERE id = ?
        ", [$id]);

        return view('jalur.edit', compact('jalur'));
    }

    /* ===================== UPDATE ===================== */
    public function update(Request $request, $id)
    {
        if ($request->hasFile('foto')) {

            $file = $request->file('foto');
            $fotoName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/jalur'), $fotoName);

            DB::update("
                UPDATE wisata_polylines
                SET
                    nama_jalur = ?,
                    deskripsi = ?,
                    geom = ST_GeomFromText(?, 4326),
                    foto = ?,
                    updated_at = NOW()
                WHERE id = ?
            ", [
                $request->nama_jalur,
                $request->deskripsi,
                $request->wkt,
                $fotoName,
                $id
            ]);

        } else {

            DB::update("
                UPDATE wisata_polylines
                SET
                    nama_jalur = ?,
                    deskripsi = ?,
                    geom = ST_GeomFromText(?, 4326),
                    updated_at = NOW()
                WHERE id = ?
            ", [
                $request->nama_jalur,
                $request->deskripsi,
                $request->wkt,
                $id
            ]);
        }

        return redirect('/jalur');
    }

    /* ===================== DELETE ===================== */
    public function destroy($id)
    {
        WisataPolyline::findOrFail($id)->delete();
        return redirect('/jalur');
    }
}
