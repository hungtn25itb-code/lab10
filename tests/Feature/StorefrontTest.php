<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\CategoryProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_lists_only_active_categories_and_brands(): void
    {
        CategoryProduct::create([
            'category_name' => 'Đồ gốm',
            'category_status' => true,
        ]);
        CategoryProduct::create([
            'category_name' => 'Danh mục ẩn',
            'category_status' => false,
        ]);
        Brand::create([
            'brand_name' => 'Thương hiệu xanh',
            'brand_status' => true,
        ]);
        Brand::create([
            'brand_name' => 'Thương hiệu ẩn',
            'brand_status' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Đồ gốm')
            ->assertSee('Thương hiệu xanh')
            ->assertDontSee('Danh mục ẩn')
            ->assertDontSee('Thương hiệu ẩn');
    }

    public function test_hidden_category_cannot_be_opened_from_a_direct_url(): void
    {
        $category = CategoryProduct::create([
            'category_name' => 'Danh mục ẩn',
            'category_status' => false,
        ]);

        $this->get(route('category.show', $category))->assertNotFound();
    }
}
