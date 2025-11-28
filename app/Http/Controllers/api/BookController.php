<?php

namespace App\Http\Controllers\api;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use finfo;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::orderBy('title', 'asc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data ditemukan',
            'data' => $books
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $book = new Book();

        $validate = [
            'title' => 'required',
            'author' => 'required',
            'published_year' => 'required',
            'category_id' => 'required',
            'location_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $validate);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal disimpan',
                'errors' => $validator->errors()
            ]);
        }

        $book->title = $request->title;
        $book->author = $request->author;
        $book->published_year = $request->published_year;
        $book->category_id = $request->category_id;
        $book->location_id = $request->location_id;
        $book->save();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $book
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::find($id);

        if ($book) {
            return response()->json([
                'status' => true,
                'message' => 'Data ditemukan',
                'data' => $book
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }

        $validate = [
            'title' => 'required',
            'author' => 'required',
            'published_year' => 'required',
            'category_id' => 'required',
            'location_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $validate);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal melakukan update',
                'errors' => $validator->errors()
            ]);
        }

        $book->title = $request->title;
        $book->author = $request->author;
        $book->published_year = $request->published_year;
        $book->category_id = $request->category_id;
        $book->location_id = $request->location_id;
        $book->save();

        return response()->json([
            'status' => true,
            'message' => 'Sukses melakukan update',
            'data' => $book
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }
        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus',
        ]);
    }
}
