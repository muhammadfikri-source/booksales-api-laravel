<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    // 🔹 Menampilkan semua data author 
    public function index()
    {
        $authors = Author::all();

        return response()->json([
            'success' => true,
            'message' => 'Get all authors',
            'data' => $authors
        ]);
    }

    // 🔹 Menambahkan data author baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'nullable|email',
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // Simpan data author ke database
        $author = Author::create([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Response sukses
        return response()->json([
            'success' => true,
            'message' => 'Author created successfully',
            'data' => $author
        ], 201);
    }

    // 🔹 Menampilkan 1 data author berdasarkan ID
    public function show($id)
    {
        $author = Author::find($id);

        // Jika data tidak ditemukan
        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get author by ID',
            'data' => $author
        ]);
    }

    // 🔹 Memperbarui data author
    public function update(Request $request, $id)
    {
        $author = Author::find($id);

        // Jika data tidak ditemukan
        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'nullable|email',
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // Update data author
        $author->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author updated successfully',
            'data' => $author
        ]);
    }

    // 🔹 Menghapus data author
    public function destroy($id)
    {
        $author = Author::find($id);

        // Jika data tidak ditemukan
        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Author deleted successfully'
        ]);
    }
}
