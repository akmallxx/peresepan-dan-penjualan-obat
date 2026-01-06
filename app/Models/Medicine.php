<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'nama_obat',
        'stok',
        'harga',
    ];

    public function detailRecipes()
    {
        return $this->hasMany(DetailRecipe::class);
    }

    public function detailSales()
    {
        return $this->hasMany(DetailSale::class);
    }

    // Relasi Many-to-Many dengan Prescription melalui detail_recipes
    public function prescriptions()
    {
        return $this->belongsToMany(
            Prescription::class,
            'detail_recipes',     // Nama tabel junction
            'medicine_id',        // Foreign key di tabel junction untuk model ini
            'prescription_id',    // Foreign key di tabel junction untuk model lain
            'id',                 // Primary key di medicines
            'id'                  // Primary key di prescriptions
        )->withPivot('jumlah', 'aturan_pakai')->withTimestamps();
    }

    // Relasi Many-to-Many dengan Sale melalui detail_sales
    public function sales()
    {
        return $this->belongsToMany(
            Sale::class,
            'detail_sales',       // Nama tabel junction
            'medicine_id',        // Foreign key di tabel junction untuk model ini
            'sale_id',            // Foreign key di tabel junction untuk model lain
            'id',                 // Primary key di medicines
            'id'                  // Primary key di sales
        )->withPivot('jumlah', 'harga', 'subtotal')->withTimestamps();
    }
}
