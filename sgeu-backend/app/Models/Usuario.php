<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'password',
        'tipo_usuario',
        'carnet',
        'telefono',
        'activo'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un usuario puede organizar múltiples eventos
     */
    public function eventosOrganizados()
    {
        return $this->hasMany(Evento::class, 'id_organizador');
    }

    /**
     * Relación: Un usuario puede registrarse en múltiples eventos
     */
    public function registrosEventos()
    {
        return $this->hasMany(RegistroEvento::class, 'id_usuario');
    }

    /**
     * Relación: Un usuario puede tener múltiples notificaciones
     */
    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class, 'id_usuario');
    }

    /**
     * Relación: Un usuario puede hacer múltiples propuestas
     */
    public function propuestas()
    {
        return $this->hasMany(PropuestaEvento::class, 'id_proponente');
    }

    /**
     * Mutador: Hashear contraseña automáticamente
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}
