<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitaMedica extends Model
{
    //
    protected $fillable = ['user_id', 'titulo', 'fecha_cita', 'nombre_doctor', 'notas'];
    public function user() { return $this->belongsTo(User::class); }
}
