<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TShirt;
use Illuminate\Support\Facades\Storage;

class TShirtController extends Controller
{
    /**
     * 🧩 Display all t-shirts (GET /api/tshirts)
     */
    public function index()
    {
        $tshirts = TShirt::all();
        return response()->json($tshirts);
    }

    /**
     * 🧩 Show a specific t-shirt (GET /api/tshirts/{id})
     */
    public function show($id)
    {
        $tshirt = TShirt::find($id);

        if (!$tshirt) {
            return response()->json(['message' => 'T-Shirt not found'], 404);
        }

        return response()->json($tshirt);
    }

    /**
     * 🧩 Add a new t-shirt (POST /api/tshirts)
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'size' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tshirts', 'public');
        }

        // Create the t-shirt
        $tshirt = TShirt::create([
            'name' => $request->name,
            'description' => $request->description,
            'size' => $request->size,
            'price' => $request->price,
            'stock' => $request->stock,
            'image_url' => $imagePath,
        ]);

        return response()->json([
            'message' => 'T-Shirt created successfully',
            'tshirt' => $tshirt
        ], 201);
    }

    /**
     * 🧩 Update an existing t-shirt (PUT /api/tshirts/{id})
     */
    public function update(Request $request, $id)
    {
        $tshirt = TShirt::find($id);

        if (!$tshirt) {
            return response()->json(['message' => 'T-Shirt not found'], 404);
        }

        // Validation
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'size' => 'sometimes|string',
            'price' => 'sometimes|numeric',
            'stock' => 'sometimes|integer',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        // Update image if uploaded
        if ($request->hasFile('image')) {
            if ($tshirt->image_url && Storage::disk('public')->exists($tshirt->image_url)) {
                Storage::disk('public')->delete($tshirt->image_url);
            }

            $tshirt->image_url = $request->file('image')->store('tshirts', 'public');
        }

        // Update the other fields
        $tshirt->update($request->except('image'));

        return response()->json([
            'message' => 'T-Shirt updated successfully',
            'tshirt' => $tshirt
        ]);
    }

    /**
     * 🧩 Delete a t-shirt (DELETE /api/tshirts/{id})
     */
    public function destroy($id)
    {
        $tshirt = TShirt::find($id);

        if (!$tshirt) {
            return response()->json(['message' => 'T-Shirt not found'], 404);
        }

        // Delete the image if exists
        if ($tshirt->image_url && Storage::disk('public')->exists($tshirt->image_url)) {
            Storage::disk('public')->delete($tshirt->image_url);
        }

        $tshirt->delete();

        return response()->json(['message' => 'T-Shirt deleted successfully']);
    }
}
