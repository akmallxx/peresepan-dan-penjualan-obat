<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailRecipe extends Model
{
    protected $table = 'detail_recipes';
    
    protected $fillable = [
        'prescription_id',
        'medicine_id',
        'jumlah',
        'aturan_pakai',
    ];

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
