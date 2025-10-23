<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tshirt;

class TShirtController extends Controller
{
    /**
     * Display all available T-shirts.
     */
    public function index()
    {
        // Fetch all T-shirts from the database
        $tshirts = Tshirt::all();

        // Return to the user view (resources/views/user/tshirts.blade.php)
        return view('user.tshirts', compact('tshirts'));
    }

    /**
     * Display the details of a single T-shirt.
     */
    public function show($id)
    {
        // Find a T-shirt by ID or show 404 error if not found
        $tshirt = Tshirt::findOrFail($id);

        // Return the details view (resources/views/user/tshirt-details.blade.php)
        return view('user.tshirt-details', compact('tshirt'));
    }

    /**
     * Store a new T-shirt (Admin only).
     */
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'size' => 'required|string|max:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tshirts', 'public');
        }

        // Create new T-shirt
        Tshirt::create([
            'name' => $request->name,
            'price' => $request->price,
            'size' => $request->size,
            'image' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'T-shirt added successfully!');
    }

    /**
     * Update a T-shirt (Admin only).
     */
    public function update(Request $request, $id)
    {
        $tshirt = Tshirt::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'size' => 'required|string|max:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $tshirt->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tshirts', 'public');
        }

        $tshirt->update([
            'name' => $request->name,
            'price' => $request->price,
            'size' => $request->size,
            'image' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'T-shirt updated successfully!');
    }

    /**
     * Delete a T-shirt (Admin only).
     */
    public function destroy($id)
    {
        $tshirt = Tshirt::findOrFail($id);
        $tshirt->delete();

        return redirect()->back()->with('success', 'T-shirt deleted successfully!');
    }
}