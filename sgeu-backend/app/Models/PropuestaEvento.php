<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropuestaEvento extends Model
{
    use HasFactory;

    protected $table = 'propuestas_eventos';

    protected $fillable = [
        'titulo',
        'descripcion',
        'id_proponente',
        'categoria',
        'estado',
        'comentarios_admin'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Una propuesta pertenece a un usuario (proponente)
     */
    public function proponente()
    {
        return $this->belongsTo(Usuario::class, 'id_proponente');
    }

    /**
     * Scope: Obtener propuestas pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    /**
     * Scope: Obtener propuestas aprobadas
     */
    public function scopeAprobadas($query)
    {
        return $query->where('estado', 'aprobada');
    }

    /**
     * Scope: Obtener propuestas rechazadas
     */
    public function scopeRechazadas($query)
    {
        return $query->where('estado', 'rechazada');
    }
}
