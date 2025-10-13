<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TShirt;

class TShirtController extends Controller
{
    /**
     * ✅ Display all T-Shirts (for users and admin)
     * Optional filters: size, category, price range
     */
    public function index(Request $request)
    {
        $query = TShirt::query();

        // Filtering by size (S, M, L, XL)
        if ($request->has('size')) {
            $query->where('size', $request->size);
        }

        // Filtering by price range
        if ($request->has('min_price') && $request->has('max_price')) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        // Sorting by price or name
        if ($request->has('sort')) {
            if ($request->sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            } elseif ($request->sort === 'name') {
                $query->orderBy('name', 'asc');
            }
        }

        $tshirts = $query->get();
        return response()->json($tshirts);
    }

    /**
     * ✅ Show a single T-Shirt by ID
     */
    public function show($id)
    {
        $tshirt = TShirt::find($id);

        if (!$tshirt) {
            return response()->json(['message' => 'T-shirt not found'], 404);
        }

        return response()->json($tshirt);
    }

    /**
     * ✅ Create a new T-Shirt (Admin Only)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'size' => 'required|string|max:10',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|string',
        ]);

        $tshirt = TShirt::create($request->all());

        return response()->json([
            'message' => 'T-shirt created successfully!',
            'tshirt' => $tshirt
        ], 201);
    }

    /**
     * ✅ Update an existing T-Shirt (Admin Only)
     */
    public function update(Request $request, $id)
    {
        $tshirt = TShirt::find($id);

        if (!$tshirt) {
            return response()->json(['message' => 'T-shirt not found'], 404);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'size' => 'sometimes|string|max:10',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'image_url' => 'nullable|string',
        ]);

        $tshirt->update($request->all());

        return response()->json([
            'message' => 'T-shirt updated successfully!',
            'tshirt' => $tshirt
        ]);
    }

    /**
     * ✅ Delete a T-Shirt (Admin Only)
     */
    public function destroy($id)
    {
        $tshirt = TShirt::find($id);

        if (!$tshirt) {
            return response()->json(['message' => 'T-shirt not found'], 404);
        }

        $tshirt->delete();

        return response()->json(['message' => 'T-shirt deleted successfully.']);
    }
}
