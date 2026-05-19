<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use TriggersPublicCacheRefresh;

    public function index(): View
    {
        $categories = Category::query()
            ->orderBy('order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get();

        return view('admin.category.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.category.category');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'time' => ['required'],
            'section' => ['nullable', 'integer'],
            'status' => ['nullable'],
        ]);

        $validated['order'] = ((int) Category::max('order')) + 1;

        Category::create($validated);

        $this->refreshPublicCacheFull();

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Game Created Successfully');
    }

    public function edit(Category $category): View
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'time' => ['required'],
            'section' => ['nullable', 'integer'],
            'status' => ['nullable'],
        ]);

        $category->update($validated);

        $this->refreshPublicCacheFull();

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Game Updated Successfully');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        $this->refreshPublicCacheFull();

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Game Deleted Successfully');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'string'],
        ]);

        $ids = collect(explode(',', $request->ids))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        foreach ($ids as $sortOrder => $id) {
            Category::where('id', $id)->update([
                'order' => $sortOrder + 1,
            ]);
        }

        $this->refreshPublicCacheFull();

        return response()->json([
            'success' => true,
            'message' => 'Order Updated Successfully',
        ]);
    }
}