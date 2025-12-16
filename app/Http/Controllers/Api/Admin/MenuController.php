<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    // GET /api/admin/menus
    public function index()
    {
        $menus = Menu::orderBy('created_at', 'desc')->get();
        return response()->json(['data' => $menus], 200);
    }

    // POST /api/admin/menus
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu_images', 'public');
        }

        $menu = Menu::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $imagePath,
        ]);

        return response()->json(['message' => 'Menu created', 'data' => $menu], 201);
    }

    // PUT /api/admin/menus/{menu}
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle image replacement
        if ($request->hasFile('image')) {
            // delete old if exists
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $menu->image = $request->file('image')->store('menu_images', 'public');
        }

        // Update allowed fields
        if (isset($validated['name'])) $menu->name = $validated['name'];
        if (array_key_exists('description', $validated)) $menu->description = $validated['description'];
        if (isset($validated['price'])) $menu->price = $validated['price'];

        $menu->save();

        return response()->json(['message' => 'Menu updated', 'data' => $menu], 200);
    }

    // DELETE /api/admin/menus/{menu}
    public function destroy(Menu $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->delete();

        return response()->json(['message' => 'Menu deleted'], 200);
    }
}