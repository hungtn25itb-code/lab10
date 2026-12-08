<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        return view('admin.brands.index', [
            'brands' => Brand::orderByDesc('brand_id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.brands.form', [
            'brand' => new Brand(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Brand::create($this->validatedData($request));

        return redirect()->route('admin.brands.index')->with('status', 'Đã thêm thương hiệu.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.form', compact('brand'));
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->validatedData($request, $brand));

        return redirect()->route('admin.brands.index')->with('status', 'Đã cập nhật thương hiệu.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return redirect()->route('admin.brands.index')->with('status', 'Đã xóa thương hiệu.');
    }

    public function toggleStatus(Brand $brand): RedirectResponse
    {
        $brand->update(['brand_status' => !$brand->brand_status]);

        return back()->with('status', 'Đã cập nhật trạng thái thương hiệu.');
    }

    private function validatedData(Request $request, ?Brand $brand = null): array
    {
        $uniqueName = Rule::unique('tbl_brand', 'brand_name');

        if ($brand) {
            $uniqueName->ignore($brand->brand_id, 'brand_id');
        }

        $data = $request->validate([
            'brand_name' => ['required', 'string', 'max:100', $uniqueName],
            'brand_desc' => ['nullable', 'string', 'max:2000'],
            'brand_status' => ['required', 'boolean'],
        ]);

        $data['brand_status'] = (bool) $data['brand_status'];

        return $data;
    }
}
