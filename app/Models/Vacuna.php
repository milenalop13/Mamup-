<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacuna extends Model
{
    //
    protected $fillable = ['nombre', 'dirigido_a', 'edad_recomendada', 'descripcion'];
    public function usuarios() { return $this->belongsToMany(User::class, 'user_vacunas')->withPivot('fecha_aplicacion')->withTimestamps(); }
}
