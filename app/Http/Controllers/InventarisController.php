<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index()
    {
        return response()->json(Inventaris::orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'harga' => 'required|integer',
            'jumlah' => 'required|integer',
            'tanggal_masuk' => 'required|string',
        ]);

        $item = Inventaris::create($request->only(['nama', 'harga', 'jumlah', 'tanggal_masuk']));

        return response()->json($item, 201);
    }

    public function show($id)
    {
        $item = Inventaris::findOrFail($id);

        return response()->json($item);
    }

    public function update(Request $request, $id)
    {
        $item = Inventaris::findOrFail($id);

        $request->validate([
            'nama' => 'sometimes|required|string',
            'harga' => 'sometimes|required|integer',
            'jumlah' => 'sometimes|required|integer',
            'tanggal_masuk' => 'sometimes|required|string',
        ]);

        $item->update($request->only(['nama', 'harga', 'jumlah', 'tanggal_masuk']));

        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = Inventaris::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
