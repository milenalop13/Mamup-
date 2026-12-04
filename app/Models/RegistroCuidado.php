<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroCuidado extends Model
{
    //
    protected $table = 'registros_cuidado';
    protected $fillable = ['user_id', 'peso', 'estado_animo', 'vasos_agua', 'fecha'];
}
