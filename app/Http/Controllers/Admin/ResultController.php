<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\Result;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResultController extends Controller
{
    use TriggersPublicCacheRefresh;

    public function index(): View
    {
        $user = Auth::user();
        $today = now()->toDateString();

        $categories = Category::query()
            ->when($user->role !== 'superAdmin', function ($query) use ($user) {
                $query->where('user', $user->id);
            })
            ->orderBy('order', 'ASC')
            ->get();

        $todayResults = Result::query()
            ->whereIn('category_id', $categories->pluck('id'))
            ->whereDate('created_at', $today)
            ->pluck('result', 'category_id');

        $categories->each(function ($category) use ($todayResults) {
            $category->today_result_value = $todayResults[$category->id] ?? '';
        });

        return view('admin.result.index', compact('categories'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'result' => ['required', 'string', 'max:100'],
        ]);

        $category = Category::findOrFail($validated['category_id']);

        $result = Result::query()
            ->where('category_id', $category->id)
            ->whereDate('created_at', now()->toDateString())
            ->first();

        if ($result) {
            $result->update([
                'result' => $validated['result'],
            ]);
        } else {
            Result::create([
                'category_id' => $category->id,
                'result' => $validated['result'],
            ]);
        }

        $this->refreshPublicCacheForCategory((int) $category->id);

        return redirect()
            ->route('admin.result.index')
            ->with('success', ucwords($category->title) . ' Result Updated');
    }
}