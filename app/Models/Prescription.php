<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'user_id',
        'jumlah',
        'tanggal_resep',
        'catatan',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailRecipes()
    {
        return $this->hasMany(DetailRecipe::class);
    }

    // Relasi Many-to-Many dengan Medicine melalui detail_recipes
    public function medicines()
    {
        return $this->belongsToMany(
            Medicine::class,
            'detail_recipes',     // Nama tabel junction
            'prescription_id',    // Foreign key di tabel junction untuk model ini
            'medicine_id',        // Foreign key di tabel junction untuk model lain
            'id',                 // Primary key di prescriptions
            'id'                  // Primary key di medicines
        )->withPivot('jumlah', 'aturan_pakai')->withTimestamps();
    }
}
