<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'status'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Một sản phẩm (ví dụ: BeeFast X1) có nhiều biến thể (cấu hình)
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
