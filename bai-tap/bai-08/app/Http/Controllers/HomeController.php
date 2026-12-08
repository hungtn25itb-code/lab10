<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CategoryProduct;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', $this->navigationData());
    }

    public function category(CategoryProduct $category): View
    {
        abort_unless($category->category_status, 404);

        return view('pages.category', array_merge($this->navigationData(), [
            'category' => $category,
        ]));
    }

    public function brand(Brand $brand): View
    {
        abort_unless($brand->brand_status, 404);

        return view('pages.brand', array_merge($this->navigationData(), [
            'brand' => $brand,
        ]));
    }

    private function navigationData(): array
    {
        return [
            'categories' => CategoryProduct::active()->orderBy('category_name')->get(),
            'brands' => Brand::active()->orderBy('brand_name')->get(),
        ];
    }
}
