<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use Illuminate\Database\QueryException;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request): View
{
    $query = Category::query()
        ->where('user_id', Auth::id());

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    if ($request->filled('search')) {

        $query->where(function ($q) use ($request) {

            $q->where(
                'name',
                'like',
                '%' . $request->search . '%'
            )
            ->orWhere(
                'description',
                'like',
                '%' . $request->search . '%'
            );

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Type Filter
    |--------------------------------------------------------------------------
    */

    if ($request->filled('type')) {

        $query->where(
            'type',
            $request->type
        );

    }

    $categories = $query
        ->latest()
        ->paginate(12)
        ->withQueryString();

    /*
    |--------------------------------------------------------------------------
    | Dashboard Statistics
    |--------------------------------------------------------------------------
    */

    $stats = Category::query()
        ->where('user_id', Auth::id());

    $totalCategories = (clone $stats)->count();

    $totalIncome = (clone $stats)
        ->where('type', 'income')
        ->count();

    $totalExpense = (clone $stats)
        ->where('type', 'expense')
        ->count();

    $totalSaving = (clone $stats)
        ->where('type', 'saving')
        ->count();

    $activeCategories = (clone $stats)
        ->where('is_active', true)
        ->count();

    return view(
        'categories.index',
        compact(
            'categories',
            'totalCategories',
            'totalIncome',
            'totalExpense',
            'totalSaving',
            'activeCategories'
        )
    );
}
    /**
     * Show create form.
     */
    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * Store category.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['user_id'] = Auth::id();
        $data['is_active'] = $request->boolean('is_active');

        Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Display category.
     */
public function show(Category $category): View
{
    abort_if(
        $category->user_id !== Auth::id(),
        403
    );

    return view(
        'categories.show',
        compact('category')
    );
}

    /**
     * Show edit form.
     */
public function edit(Category $category): View
{
    abort_if(
        $category->user_id !== Auth::id(),
        403
    );

    return view(
        'categories.edit',
        compact('category')
    );
}

    /**
     * Update category.
     */
    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): RedirectResponse {

        $this->authorizeOwner($category);

        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Delete category.
     */
public function destroy(Category $category): RedirectResponse
{
    $this->authorizeOwner($category);

    try {

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category moved to trash.');

    } catch (\Illuminate\Database\QueryException $e) {

        return redirect()
            ->route('categories.index')
            ->with(
                'error',
                'This category cannot be deleted because it is still used by transactions or budgets.'
            );
    }
}

    public function trash(): View
{
    $categories = Category::onlyTrashed()
        ->where('user_id', Auth::id())
        ->latest()
        ->paginate(10);

    return view('categories.trash', compact('categories'));
}

public function restore(int $id): RedirectResponse
{
    $category = Category::onlyTrashed()
        ->where('user_id', Auth::id())
        ->findOrFail($id);

    $category->restore();

    return redirect()
        ->route('categories.trash')
        ->with('success', 'Category restored successfully.');
}

public function forceDelete(int $id): RedirectResponse
{
    $category = Category::onlyTrashed()
        ->where('user_id', Auth::id())
        ->findOrFail($id);

    $category->forceDelete();

    return redirect()
        ->route('categories.trash')
        ->with('success', 'Category permanently deleted.');
}
    private function authorizeOwner(Category $category): void
    {
        abort_unless(
            $category->user_id === Auth::id(),
            403,
            'Unauthorized.'
        );
    }
}