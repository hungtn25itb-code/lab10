<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoryProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => CategoryProduct::orderByDesc('category_id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new CategoryProduct(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        CategoryProduct::create($this->validatedData($request));

        return redirect()->route('admin.categories.index')->with('status', 'Đã thêm danh mục.');
    }

    public function edit(CategoryProduct $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, CategoryProduct $category): RedirectResponse
    {
        $category->update($this->validatedData($request, $category));

        return redirect()->route('admin.categories.index')->with('status', 'Đã cập nhật danh mục.');
    }

    public function destroy(CategoryProduct $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Đã xóa danh mục.');
    }

    public function toggleStatus(CategoryProduct $category): RedirectResponse
    {
        $category->update(['category_status' => !$category->category_status]);

        return back()->with('status', 'Đã cập nhật trạng thái danh mục.');
    }

    private function validatedData(Request $request, ?CategoryProduct $category = null): array
    {
        $uniqueName = Rule::unique('tbl_category_product', 'category_name');

        if ($category) {
            $uniqueName->ignore($category->category_id, 'category_id');
        }

        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:100', $uniqueName],
            'category_desc' => ['nullable', 'string', 'max:2000'],
            'category_status' => ['required', 'boolean'],
        ]);

        $data['category_status'] = (bool) $data['category_status'];

        return $data;
    }
}
