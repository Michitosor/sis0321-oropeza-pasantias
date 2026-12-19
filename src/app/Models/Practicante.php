<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Practicante extends Model
{
    use HasFactory;

    protected $table = 'practicantes';

    // Campos que permitimos llenar desde formularios (mass assignment)
    protected $fillable = [
        'nombre',
        'meta_horas',
    ];

    // relacion: un practicante tiene muchos registros de horas
    public function registros()
    {
        return $this->hasMany(RegistroHora::class);
    }
}