<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CategoryProduct;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'categoryCount' => CategoryProduct::count(),
            'brandCount' => Brand::count(),
            'activeCategoryCount' => CategoryProduct::active()->count(),
            'activeBrandCount' => Brand::active()->count(),
        ]);
    }
}
