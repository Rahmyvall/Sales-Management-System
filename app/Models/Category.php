<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Nama tabel (optional jika sudah sesuai plural Laravel: categories)
     */
    protected $table = 'categories';

    /**
     * Primary key (optional karena default Laravel = id)
     */
    protected $primaryKey = 'id';

    /**
     * Field yang bisa diisi (mass assignment)
     */
    protected $fillable = [
        'category_name',
        'description',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'id' => 'integer',
        'category_name' => 'string',
        'description' => 'string',
    ];

    /**
     * Menyembunyikan field tertentu jika diperlukan (API)
     */
    protected $hidden = [
        // contoh: 'created_at', 'updated_at'
    ];

    /**
     * Scope: cari berdasarkan nama kategori
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where('category_name', 'LIKE', '%' . $keyword . '%');
    }

    /**
     * Accessor: format nama kategori (contoh kapital)
     */
    public function getCategoryNameAttribute($value)
    {
        return ucfirst($value);
    }

    /**
     * Mutator: simpan nama kategori dalam lowercase
     */
    public function setCategoryNameAttribute($value)
    {
        $this->attributes['category_name'] = strtolower($value);
    }
}