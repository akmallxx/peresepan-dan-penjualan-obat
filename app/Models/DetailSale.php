<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailSale extends Model
{
    protected $table = 'detail_sales';
    
    protected $fillable = [
        'sale_id',
        'medicine_id',
        'jumlah',
        'harga',
        'subtotal',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
