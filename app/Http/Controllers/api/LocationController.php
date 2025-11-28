<?php

namespace App\Http\Controllers\api;

use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = Location::all();

        return response()->json([
            'status' => true,
            'message' => 'Data ditemukan',
            'data' => $locations
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $location = new Location();
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

       if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal disimpan',
                'errors' => $validator->errors()
            ]);
        }

        $location->name = $request->name;
        $location->save();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil disimpan',
        ]);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $location = Location::find($id);

        if ($location) {
            return response()->json([
                'status' => true,
                'message' => 'Data ditemukan',
                'data' => $location
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $location = Location::find($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

       if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal Melakukan Update',
                'errors' => $validator->errors()
            ]);
        }

        if (!$location) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }

        $location->name = $request->name;
        $location->save();

        if ($location) {
            return response()->json([
                'status' => true,
                'message' => 'Data berhasil diupdate',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $location = Location::find($id);

        if (!$location) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }

        $location->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus',
        ]);
    }
}
