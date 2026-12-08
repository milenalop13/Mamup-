<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function embarazo() { return $this->hasOne(Embarazo::class); }
    public function vacunas() { return $this->belongsToMany(Vacuna::class, 'user_vacunas')->withPivot('fecha_aplicacion')->withTimestamps(); }
    public function citasMedicas() { return $this->hasMany(CitaMedica::class); }
    public function notas() { return $this->hasMany(Nota::class); }
    public function notificaciones() { return $this->hasMany(Notificacion::class); }
    public function historias() { return $this->hasMany(Historia::class); }
    public function registrosCuidado() { return $this->hasMany(RegistroCuidado::class);}
    public function calificaciones() { return $this->hasMany(Calificacion::class); }
    }
