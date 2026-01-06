<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'nama',
        'specialis',
        'no_hp',
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
