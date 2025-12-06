<?php

namespace App\Http\Controllers;

use App\Models\Bluray;
use App\Http\Resources\BlurayResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BlurayController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data bluray
     */
    
    public function index()
    {
        // ambil semua data bluray
        // $blurays = ....
        $blurays = Bluray::all();
        return BlurayResource::collection($blurays);
        // return koleksi bluray
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data bluray baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'director' => 'nullable|string',
            'year' => 'required|integer|min:0',
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                // 'errors' => ....
                'errors' => $validator->errors()
            ], 422);
        }

        // Buat data bluray
        // $bluray = ....
        $bluray = Bluray::create($validator->validated());
        // return bluray yang dibuat sebagai resource
        // return ....
        return (new BlurayResource($bluray))
                ->additional(['message' => 'Bluray created successfully'])
                ->response()
                ->setStatusCode(201);
    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data bluray berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data bluray berdasarkan ID
        // $bluray = ....
        $bluray = Bluray::find($id);
        if (!$bluray) {
            return response()->json([
                'success' => false,
                'message' => 'bluray not found'
                // 'message' => ....
            ], 404);
        }

        // return bluray sebagai resource
        // return ....
        return new BlurayResource($bluray);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data bluray yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'director' => 'sometimes|nullable|string',
            'quantity' => 'sometimes|required|integer|min:0',
        ]);

        // Cari data bluray berdasarkan ID
        // $bluray = ....
        $bluray = Bluray::find($id);


        if (!$bluray) {
            return response()->json([ 
                'success' => false,
                'message' => 'bluray not found'
                // 'message' => ....
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data bluray
        $bluray->update($validator->validated());


        // return bluray yang diupdate sebagai resource
        // return ....
        return (new BlurayResource($bluray))
                ->additional(['message' => 'Bluray created successfully'])
                ->response()
                ->setStatusCode(201);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data bluray
     */
    public function destroy(string $id)
    {
        // Cari data bluray berdasarkan ID
        $bluray = Bluray::find($id);

        if (!$bluray) {
            return response()->json([
                'success' => false,
                'message' => 'item Not Found'
            ], 404);
        }

        // Hapus data bluray
        $bluray->delete();

        // return message sukses
        return response()->json(['message' => 'Item deleted successfully'], 200);
    }
}
