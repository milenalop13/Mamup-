<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Embarazo extends Model
{
    //
    protected $fillable = ['user_id', 'nombre_bebe', 'fecha_ultima_menstruacion', 'fecha_probable_parto', 'genero_bebe', 'codigo_companero'];
    public function user() { return $this->belongsTo(User::class); }
}
