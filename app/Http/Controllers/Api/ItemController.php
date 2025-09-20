<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::included()->filter()->sort()->getOrPaginate();
        return response()->json($items);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);
        $item = Item::create($data);
        return response()->json($item, 201);
    }

    public function show(string $id)
    {
        $item = Item::included()->findOrFail($id);
        return response()->json($item);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'title' => 'nullable|string',
            'price' => 'nullable|numeric',
            'category_id' => 'nullable|exists:categories,id',
        ]);
        $item = Item::findOrFail($id);
        $item->update($data);
        return response()->json($item);
    }

    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return response()->json(null, 204);
    }
}
