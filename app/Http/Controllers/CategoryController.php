<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ActivityLogger;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index()
    {
        $categories = Auth::user()->categories()->get();

        foreach ($categories as $category) {
            $category->tasks_count = $category->tasks()
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count();
        }

        return view('categories.index', compact('categories'));
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'required|string|max:7',
            'icon' => 'required|string|max:50',
        ]);

        $category = Category::create([
            'user_id' => Auth::id(),
            'name' => $request->input('name'),
            'color' => $request->input('color'),
            'icon' => $request->input('icon'),
        ]);

        ActivityLogger::log(
            Auth::id(),
            null,
            'category_created',
            "Category '{$category->name}' was created.",
            ['color' => $category->color, 'icon' => $category->icon]
        );

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category)
    {
        abort_if((string) $category->user_id !== (string) Auth::id(), 403);

        $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'required|string|max:7',
            'icon' => 'required|string|max:50',
        ]);

        $category->update([
            'name' => $request->input('name'),
            'color' => $request->input('color'),
            'icon' => $request->input('icon'),
        ]);

        ActivityLogger::log(
            Auth::id(),
            null,
            'category_updated',
            "Category '{$category->name}' was updated.",
            ['color' => $category->color, 'icon' => $category->icon]
        );

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Category $category)
    {
        abort_if((string) $category->user_id !== (string) Auth::id(), 403);

        $name = $category->name;
        $category->delete();

        ActivityLogger::log(
            Auth::id(),
            null,
            'category_deleted',
            "Category '{$name}' was deleted.",
            []
        );

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
