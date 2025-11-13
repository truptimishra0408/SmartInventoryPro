<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Show all categories (active + trashed) with material counts
    public function showAllCategories()
    {
        $categories = Category::withTrashed()
            ->withCount([
                'materials',
                'materials as trashed_materials_count' => fn($q) => $q->onlyTrashed()
            ])
            ->orderByRaw('deleted_at IS NULL DESC')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    // Show form to add new category
    public function showAddCategoryForm()
    {
        return view('categories.create');
    }

    // Save new category with unique name
    public function saveNewCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name'
        ]);

        Category::create($validated);

        return redirect()->route('categories.list')->with('success', 'Category added.');
    }

    // Show edit form for a category
    public function showEditCategoryForm($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', ['category' => $category]);
    }

    // Update category (skip duplicate name for same record)
    public function updateCategoryDetails(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $id
        ]);

        $category->update($validated);

        return redirect()->route('categories.list')->with('success', 'Category updated.');
    }

    // ONE FUNCTION: Delete if active, Restore if trashed
    public function removeCategory($id)
    {
        $category = Category::withTrashed()->findOrFail($id);

        if ($category->trashed()) {
            $category->materials()->onlyTrashed()->restore();
            $category->restore();
            return back()->with('success', "Category '{$category->name}' restored.");
        }

        $category->materials()->delete();
        $category->delete();
        return back()->with('success', "Category '{$category->name}' moved to trash.");
    }
}