<?php

namespace App\Http\Controllers;
use App\Models\WisataPolygon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WisataPolygonController extends Controller
{
    /* ===================== INDEX ===================== */
    public function index()
{
    $kawasan = WisataPolygon::all();
    return view('kawasan.index', compact('kawasan'));
}

    /* ===================== CREATE ===================== */
    public function create()
    {
        return view('kawasan.create');
    }

    /* ===================== STORE ===================== */
    public function store(Request $request)
    {
        $fotoName = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/kawasan'), $fotoName);
        }

        DB::insert("
            INSERT INTO wisata_polygons
            (nama_kawasan, deskripsi, geom, foto, created_at, updated_at)
            VALUES (?, ?, ST_GeomFromText(?, 4326), ?, NOW(), NOW())
        ", [
            $request->nama_kawasan,
            $request->deskripsi,
            $request->wkt,
            $fotoName
        ]);

        return redirect('/kawasan');
    }

    /* ===================== EDIT ===================== */
    public function edit($id)
    {
        $kawasan = DB::selectOne("
            SELECT
                id,
                nama_kawasan,
                deskripsi,
                foto,
                ST_AsText(geom) as wkt,
                ST_AsGeoJSON(geom) as geojson
            FROM wisata_polygons
            WHERE id = ?
        ", [$id]);

        return view('kawasan.edit', compact('kawasan'));
    }

    /* ===================== UPDATE ===================== */
    public function update(Request $request, $id)
    {
        if ($request->hasFile('foto')) {

            $file = $request->file('foto');
            $fotoName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/kawasan'), $fotoName);

            DB::update("
                UPDATE wisata_polygons
                SET
                    nama_kawasan = ?,
                    deskripsi = ?,
                    geom = ST_GeomFromText(?, 4326),
                    foto = ?,
                    updated_at = NOW()
                WHERE id = ?
            ", [
                $request->nama_kawasan,
                $request->deskripsi,
                $request->wkt,
                $fotoName,
                $id
            ]);

        } else {

            DB::update("
                UPDATE wisata_polygons
                SET
                    nama_kawasan = ?,
                    deskripsi = ?,
                    geom = ST_GeomFromText(?, 4326),
                    updated_at = NOW()
                WHERE id = ?
            ", [
                $request->nama_kawasan,
                $request->deskripsi,
                $request->wkt,
                $id
            ]);
        }

        return redirect('/kawasan');
    }

    /* ===================== DELETE ===================== */
    public function destroy($id)
    {
        DB::delete("
            DELETE FROM wisata_polygons
            WHERE id = ?
        ", [$id]);

        return redirect('/kawasan');
    }
}
