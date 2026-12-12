<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = $request->string('search')->trim()->toString();

        $categories = $user->categories()
            ->withCount(['products' => fn ($query) => $query->where('user_id', $user->id)])
            ->withSum(['products as total_units' => fn ($query) => $query->where('user_id', $user->id)], 'quantity')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->where(fn ($query) => $query->where('user_id', $user->id)),
            ],
        ]);

        $category = $user->categories()->create($validated);

        return redirect()->route('categories.index')->with('success', __('app.categories.created', ['name' => $category->name]));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->can('update', $category), 404);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->where(fn ($query) => $query->where('user_id', $user->id))
                    ->ignore($category->id),
            ],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', __('app.categories.updated', ['name' => $category->name]));
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        abort_unless($request->user()->can('delete', $category), 404);

        if ($category->products()->exists()) {
            return back()->withErrors([
                'category' => __('app.categories.cannot_delete_in_use'),
            ]);
        }

        try {
            $category->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors([
                'category' => __('app.categories.cannot_delete_ref'),
            ]);
        }

        return redirect()->route('categories.index')->with('success', __('app.categories.deleted', ['name' => $category->name]));
    }
}
