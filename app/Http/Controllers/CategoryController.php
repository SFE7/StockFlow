<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $categories = Category::query()
            ->withCount('products')
            ->withSum('products as total_units', 'quantity')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        $category = Category::create($validated);

        return redirect()->route('categories.index')->with('success', "Category \"{$category->name}\" was created.");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,'.$category->id],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', "Category \"{$category->name}\" was updated.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors([
                'category' => 'Categories that contain products cannot be deleted.',
            ]);
        }

        try {
            $category->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors([
                'category' => 'This category could not be deleted because it is referenced by products.',
            ]);
        }

        return redirect()->route('categories.index')->with('success', "Category \"{$category->name}\" was deleted.");
    }
}
