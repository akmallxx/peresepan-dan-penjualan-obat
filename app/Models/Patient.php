<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
