<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    protected $table = 'tbl_category_product';

    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_name',
        'category_desc',
        'category_status',
    ];

    protected $casts = [
        'category_status' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'category_id';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('category_status', true);
    }
}
