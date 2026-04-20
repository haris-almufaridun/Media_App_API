<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    // GET semua data

    public function index()
    {
        $prodi = Prodi::all();
        return response()->json($prodi);
    }

    // GET by ID
    public function show($id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($prodi);
    }

    // POST (tambah data)
    public function store(Request $request)
{
        // validasi form
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required',
            'singkatan' => 'required'
        ]);

        // cek error validasi form
        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $prodi = new Prodi;
        $prodi->fill($request->all());

        $simpan = $prodi->save();

        if($simpan) {
            return response()->json([
                'status' => 'success'
            ], 201);
        } else {
             return response()->json([
                'status' => 'error',
                'error' => 'Gagal menyimpan data'
            ], 422);
        }
    }


    // PUT (update data)
public function update(Request $request, $id)
{
    $prodi = Prodi::find($id);

    if (!$prodi) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    // validasi
    $validator = Validator::make($request->all(), [
        'nama_prodi' => 'required',
        'singkatan' => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    $update = $prodi->update([
        'nama_prodi' => $request->nama_prodi,
        'singkatan' => $request->singkatan
    ]);

    if ($update) {
        return response()->json([
            'status' => 'success',
            'data' => $prodi
        ]);
    } else {
        return response()->json([
            'status' => 'error',
            'message' => 'Gagal update data'
        ], 422);
    }
}

    // DELETE (hapus data)
   public function destroy($id)
{
    $prodi = Prodi::find($id);

    if (!$prodi) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    $hapus = $prodi->delete();

    if ($hapus) {
        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    } else {
        return response()->json([
            'status' => 'error',
            'message' => 'Gagal menghapus data'
        ], 422);
    }
}
}