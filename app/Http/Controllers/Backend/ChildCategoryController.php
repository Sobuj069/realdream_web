<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChildCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('id', '!=', 1)->orderBy('name', 'asc')->get();
        $subCategories = $request->filled('category_id')
            ? SubCategory::where('category_id', $request->category_id)->orderBy('name', 'asc')->get()
            : SubCategory::orderBy('name', 'asc')->get();

        $query = ChildCategory::with(['category', 'subCategory'])->orderBy('id', 'desc');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('sub_category_id')) {
            $query->where('sub_category_id', $request->sub_category_id);
        }

        $childCategories = $query->paginate(20)->appends($request->all());

        return view('backend.pages.category.child-category', compact('childCategories', 'categories', 'subCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'name' => 'required|string|max:255',
        ]);

        $childCategory = new ChildCategory();
        $childCategory->category_id = $request->category_id;
        $childCategory->sub_category_id = $request->sub_category_id;
        $childCategory->name = trim($request->name);
        $childCategory->slug = Str::slug($request->name);
        $childCategory->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Child category created successfully'),
                'child_category' => $childCategory,
            ]);
        }

        session()->flash('success', __('Child category created successfully'));
        return back();
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'name' => 'required|string|max:255',
        ]);

        $childCategory = ChildCategory::findOrFail($id);
        $childCategory->category_id = $request->category_id;
        $childCategory->sub_category_id = $request->sub_category_id;
        $childCategory->name = trim($request->name);
        $childCategory->slug = Str::slug($request->name);
        $childCategory->save();

        session()->flash('success', __('Child category updated successfully'));
        return back();
    }

    public function destroy(string $id)
    {
        $childCategory = ChildCategory::findOrFail($id);
        $childCategory->delete();

        session()->flash('success', __('Child category deleted successfully'));
        return back();
    }

    public function getBySubCategory(Request $request)
    {
        $subCategoryId = $request->sub_category_id;
        if (!$subCategoryId) {
            return response()->json([]);
        }

        $childCategories = ChildCategory::where('sub_category_id', $subCategoryId)
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($childCategories);
    }
}
