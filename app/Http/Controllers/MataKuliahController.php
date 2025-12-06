<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;
use App\Http\Resources\MatakuliahResource;
use Illuminate\Support\Facades\Validator;

class MatakuliahController extends Controller
{
    //TODO ( Praktikan Nomor Urut 5 )
    // Tambahkan fungsi index yang akan menampilkan List Data Matakuliah
    // dan fungsi show yang akan menampilkan Detail Data Mahasiswa yang dipilih
        public function index()
    {
        $data = MataKuliah::all();
        return MatakuliahResource::collection($data);
    }

    // SHOW → Menampilkan detail mata kuliah berdasarkan id
    public function show($id)
    {
        $mk = MataKuliah::find($id);

        if (!$mk) {
            return response()->json([
                'message' => 'Data mata kuliah tidak ditemukan'
            ], 404);
        }

        return new MatakuliahResource(true, 'Detail Data Matakuliah', $mk);
    }
    //TODO ( Praktikan Nomor Urut 6 )
    // Tambahkan fungsi store yang akan menyimpan data MataKuliah baruurn new MatakuliahResource(true, 'Data Matakuliah Berhasil Ditambahkan!', $matakuliah)
        public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string',
            'kode' => 'required|string|unique:mata_kuliahs,kode',
            'sks'  => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $mk = MataKuliah::create($request->all());

        return new MatakuliahResource(true, 'Data Matakuliah Berhasil Ditambahkan', $mk);
    }
    //TODO ( Praktikan Nomor Urut 7 )
    // Tambahkan fungsi update yang mengubah data MataKuliah yang dipilih
        public function update(Request $request, $id)
    {
        $mk = MataKuliah::find($id);

        if (!$mk) {
            return response()->json([
                'message' => 'Data mata kuliah tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'string',
            'kode' => 'string|unique:mata_kuliahs,kode,' . $id,
            'sks'  => 'integer'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $mk->update($request->all());

        return new MatakuliahResource(true, 'Data Matakuliah Berhasil Diupdate', $mk);
    }
    //TODO ( Praktikan Nomor Urut 8 )
    // Tambahkan fungsi destroy yang akan menghapus data MataKuliah yang dipilih
        public function destroy($id)
    {
        $mk = MataKuliah::find($id);

        if (!$mk) {
            return response()->json([
                'message' => 'Data mata kuliah tidak ditemukan'
            ], 404);
        }

        $mk->delete();

        return response()->json([
            'message' => 'Data mata kuliah berhasil dihapus'
        ]);
    }
}

