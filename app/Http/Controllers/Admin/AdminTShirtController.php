<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tshirt;
use Illuminate\Support\Facades\Storage;

class AdminTShirtController extends Controller
{
    /**
     * Display a listing of all T-shirts.
     */
    public function index()
    {
        $tshirts = Tshirt::latest()->paginate(10);
        return view('admin.tshirt.index', compact('tshirts'));
    }

    /**
     * Show the form for creating a new T-shirt.
     */
    public function create()
    {
        return view('admin.tshirt.create');
    }

    /**
     * Store a newly created T-shirt in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
          'size' => 'required|string|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('tshirts', 'public');
            $validated['image'] = $path;
        }

        Tshirt::create($validated);

        return redirect()->route('admin.tshirt.index')
            ->with('success', 'T-shirt added successfully!');
    }

    /**
     * Show the form for editing the specified T-shirt.
     */
    public function edit($id)
    {
        $tshirt = Tshirt::findOrFail($id);
        return view('admin.tshirt.edit', compact('tshirt'));
    }

    /**
     * Update the specified T-shirt in storage.
     */
    public function update(Request $request, $id)
    {
        $tshirt = Tshirt::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($tshirt->image && Storage::disk('public')->exists($tshirt->image)) {
                Storage::disk('public')->delete($tshirt->image);
            }

            $path = $request->file('image')->store('tshirts', 'public');
            $validated['image'] = $path;
        }

        $tshirt->update($validated);

        return redirect()->route('admin.tshirt.index')
            ->with('success', 'T-shirt updated successfully!');
    }

    /**
     * Remove the specified T-shirt from storage.
     */
    public function destroy($id)
    {
        $tshirt = Tshirt::findOrFail($id);

        if ($tshirt->image && Storage::disk('public')->exists($tshirt->image)) {
            Storage::disk('public')->delete($tshirt->image);
        }

        $tshirt->delete();

        return redirect()->route('admin.tshirt.index')
            ->with('success', 'T-shirt deleted successfully!');
    }
}
