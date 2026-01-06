<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'patient_id',
        'user_id',
        'total_harga',
        'tanggal_penjualan',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailSales()
    {
        return $this->hasMany(DetailSale::class);
    }

    // Relasi Many-to-Many dengan Medicine melalui detail_sales
    public function medicines()
    {
        return $this->belongsToMany(
            Medicine::class,
            'detail_sales',       // Nama tabel junction
            'sale_id',            // Foreign key di tabel junction untuk model ini
            'medicine_id',        // Foreign key di tabel junction untuk model lain
            'id',                 // Primary key di sales
            'id'                  // Primary key di medicines
        )->withPivot('jumlah', 'harga', 'subtotal')->withTimestamps();
    }
}
