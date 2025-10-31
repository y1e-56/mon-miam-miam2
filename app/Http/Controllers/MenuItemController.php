<?php

namespace App\Http\Controllers;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    // 🔍 Afficher tous les plats disponibles (pour étudiants)
    public function index()
    {
        // Ne retourner que les plats disponibles (is_available = true)
        return MenuItem::where('is_available', true)->get();
    }

    // ➕ Ajouter un nouveau plat
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'is_available' => 'boolean',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
        ]);

        $menuItem = MenuItem::create($validated);

        return response()->json($menuItem, 201);
    }

    // ✏️ Modifier un plat existant
    public function update(Request $request, $id)
    {
        $menuItem = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'price' => 'sometimes|numeric',
            'category' => 'sometimes|string',
            'is_available' => 'sometimes|boolean',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
        ]);

        $menuItem->update($validated);

        return response()->json($menuItem);
    }

    // ❌ Supprimer un plat
    public function destroy($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $menuItem->delete();

        return response()->json(['message' => 'Plat supprimé avec succès']);
    }
}
