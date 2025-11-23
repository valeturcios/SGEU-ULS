<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroEvento extends Model
{
    use HasFactory;

    protected $table = 'registros_eventos';

    protected $fillable = [
        'id_evento',
        'id_usuario',
        'asistio',
        'confirmado'
    ];

    protected $casts = [
        'asistio' => 'boolean',
        'confirmado' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un registro pertenece a un evento
     */
    public function evento()
    {
        return $this->belongsTo(Evento::class, 'id_evento');
    }

    /**
     * Relación: Un registro pertenece a un usuario
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    /**
     * Scope: Obtener solo registros confirmados
     */
    public function scopeConfirmados($query)
    {
        return $query->where('confirmado', true);
    }

    /**
     * Scope: Obtener registros con asistencia
     */
    public function scopeConAsistencia($query)
    {
        return $query->where('asistio', true);
    }
}
