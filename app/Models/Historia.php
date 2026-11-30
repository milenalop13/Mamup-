<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historia extends Model
{
    //
    protected $fillable = ['user_id', 'titulo', 'contenido', 'semana', 'me_gusta'];
    public function user() { return $this->belongsTo(User::class); }
}
