<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    // Show all materials with search, balance, and soft-deleted support
    public function showAllMaterials(Request $request)
    {
        $query = Material::with('category')
            ->withSum('transactions as tx_sum', 'quantity')
            ->withTrashed(); // MUST include trashed
    
        if ($search = $request->get('search')) {
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhereHas('category', fn($cq) => $cq->where('name', 'like', "%{$search}%")));
        }
    
        $materials = $query
            ->orderByRaw('deleted_at IS NULL DESC') // Active first
            ->orderBy('id')
            ->paginate(10);
    
        return view('materials.index', compact('materials'));
    }

    // Show form to add new material
    public function showAddMaterialForm()
    {
        $categories = Category::orderBy('name')->get();
        return view('materials.create', compact('categories'));
    }

    // Show edit form for a material
    public function showEditMaterialForm($id)
    {
        $material = Material::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('materials.edit', compact('material', 'categories'));
    }

    // Save new material with unique name per category
    public function saveNewMaterial(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'opening_balance' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ]);

        $exists = Material::where('category_id', $validated['category_id'])
            ->where('name', $validated['name'])->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'Material already exists in this category'])->withInput();
        }

        $last = Material::latest('id')->first();
        $validated['internal_material_id'] = 'MAT-' . str_pad(($last->id ?? 0) + 1, 3, '0', STR_PAD_LEFT);

        Material::create($validated);

        return redirect()->route('materials.list')->with('success', 'Material added.');
    }

    // Update material (skip duplicate check for same record)
    public function updateMaterialDetails(Request $request, $id)
    {
        $material = Material::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'opening_balance' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ]);

        $exists = Material::where('category_id', $validated['category_id'])
            ->where('name', $validated['name'])
            ->where('id', '!=', $id)->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'Material already exists in this category'])->withInput();
        }

        $material->update($validated);

        return redirect()->route('materials.list')->with('success', 'Material updated.');
    }

    // ONE FUNCTION: Delete if active, Restore if trashed
    public function removeMaterial($id)
    {
        $material = Material::withTrashed()->findOrFail($id);

        if ($material->trashed()) {
            $material->restore();
            return back()->with('success', "Material '{$material->name}' restored.");
        }

        $material->delete();
        return back()->with('success', "Material '{$material->name}' moved to trash.");
    }

    // AJAX: Get materials by category ID
    public function getMaterialsByCategory($categoryId)
    {
        $materials = Category::findOrFail($categoryId)
            ->materials()
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($materials);
    }

    // AJAX: Get current balance of a material
    public function getBalance($id)
    {
        $material = Material::findOrFail($id);
        return response()->json(['current_balance' => $material->current_balance]);
    }
}