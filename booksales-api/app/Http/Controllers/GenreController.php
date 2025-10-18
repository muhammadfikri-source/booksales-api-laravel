<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GenreController extends Controller
{
    // 🔹 Menampilkan semua data genre
    public function index()
    {
        $genres = Genre::all();

        return response()->json([
            'success' => true,
            'message' => 'Get all genres',
            'data' => $genres
        ]);
    }

    // 🔹 Menambahkan data genre baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'desciption' => 'nullable|string', // ← ikut typo yang sama
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // Simpan data ke database
        $genre = Genre::create([
            'name' => $request->name,
            'desciption' => $request->desciption, // ← sesuai nama kolom di DB
        ]);

        // Kembalikan response JSON
        return response()->json([
            'success' => true,
            'message' => 'Genre created successfully',
            'data' => $genre
        ], 201);
    }
}
