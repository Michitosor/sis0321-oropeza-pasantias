<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroHora extends Model
{  use HasFactory;
   protected $table = 'registro_horas';
    protected $fillable = [
        'practicante_id',
        'fecha',
        'horas',
        'tipo',
    ];
    //Un registro de horas pertenece a un practicante
    public function practicante()
    {
        return $this->belongsTo(Practicante::class);
    }
}