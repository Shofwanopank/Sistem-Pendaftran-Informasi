<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PelatihanController extends Controller
{
    public function index()
    {
        return Pelatihan::all();
    }

    public function store(Request $request)
    {
        return Pelatihan::create($request->all());
    }

    public function update(Request $request, $id)
    {
        $pelatihan = Pelatihan::findOrFail($id);
        $pelatihan->update($request->all());
        return $pelatihan;
    }

    public function destroy($id)
    {
        Pelatihan::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}

