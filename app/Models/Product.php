<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Category;
use App\Models\SaleDetail;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'category_id',
        'product_code',
        'product_name',
        'price',
        'stock',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTING
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    // Product -> Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Product -> SaleDetails
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class, 'product_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('product_name', 'like', "%{$keyword}%")
              ->orWhere('product_code', 'like', "%{$keyword}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return 'Habis';
        }

        if ($this->stock <= 10) {
            return 'Menipis';
        }

        return 'Tersedia';
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER METHODS
    |--------------------------------------------------------------------------
    */

    public function hasStock($qty)
    {
        return $this->stock >= $qty;
    }

    public function reduceStock($qty)
    {
        if ($this->hasStock($qty)) {
            $this->stock -= $qty;
            return $this->save();
        }

        return false;
    }

    public function addStock($qty)
    {
        $this->stock += $qty;
        return $this->save();
    }
}