<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\scores;
use App\Http\Resources\ScoreResource;
use Illuminate\Support\Facades\Validator;

class ScoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = scores::all();
        // return ScoreResource::collection($data);
        // return Scores::all()->toResourceCollection(ScoreResource::class);
        return new ScoreResource(true, 'Menampilkan Semua Data', $data);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'tugas' => 'required|numeric',
            'uts' => 'required|numeric',
            'uas' => 'required|numeric'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());
        }

        $data = scores::create($request->all());
            return new ScoreResource(true, 'Data Siswa Berhasil Ditambahkan', $data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $siswa = scores::findOrfail($id);
        if(!$siswa){
            return response()->json(['message' => 'data siswa tidak ditemukan'], 404);
        }

        // return new ScoreResource($siswa);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = scores::findOrfail($id);
        if (!$siswa){
            return response()->json(['message' => 'data siswa tidak ditemukan'], 404);
        }
    

        $validator = Validator::make($request->all(), [
            'nama' => 'string',
            'tugas' => 'numeric',
            'uts' => 'numeric',
            'uas' => 'numeric'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());
        }

        $siswa->update($request->all());
        // return new ScoreResource($siswa);
        return new ScoreResource(true, 'Data Siswa Berhasil Diupdate', $siswa);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = scores::findOrfail($id);
        if(!$siswa){
            return response()->json(['message' => 'data siswa tidak ditemukan'], 404);
        }

        $siswa->delete();
        return new ScoreResource(true, 'Data Siswa Berhasil Dihapus', $siswa);
    }
}
