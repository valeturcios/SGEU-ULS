<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;

    protected $table = 'eventos';

    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'ubicacion',
        'categoria',
        'facultad',
        'carrera', // ✅ AGREGADO
        'capacidad_maxima',
        'cupos_disponibles',
        'imagen_principal',
        'id_organizador',
        'estado'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'capacidad_maxima' => 'integer',
        'cupos_disponibles' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ✅ AGREGADO: Accessor para imagen URL
    protected $appends = ['imagen_url'];

    public function getImagenUrlAttribute()
    {
        if ($this->imagen_principal) {
            return url('storage/' . $this->imagen_principal);
        }
        return null;
    }

    /**
     * Relación: Un evento pertenece a un organizador (usuario)
     */
    public function organizador()
    {
        return $this->belongsTo(Usuario::class, 'id_organizador');
    }

    /**
     * Relación: Un evento puede tener múltiples registros
     */
    public function registros()
    {
        return $this->hasMany(RegistroEvento::class, 'id_evento');
    }

    /**
     * Relación: Un evento puede tener múltiples archivos multimedia
     */
    public function multimedia()
    {
        return $this->hasMany(Multimedia::class, 'id_evento');
    }

    /**
     * Relación: Un evento puede tener múltiples notificaciones
     */
    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class, 'id_evento');
    }

    /**
     * Scope: Obtener solo eventos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    /**
     * Scope: Filtrar por categoría
     */
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /**
     * Scope: Filtrar por facultad
     */
    public function scopePorFacultad($query, $facultad)
    {
        return $query->where('facultad', $facultad);
    }

    /**
     * Scope: Obtener eventos próximos
     */
    public function scopeProximos($query)
    {
        return $query->where('fecha_inicio', '>=', now())
                    ->orderBy('fecha_inicio', 'asc');
    }

    /**
     * Scope: Obtener eventos pasados
     */
    public function scopePasados($query)
    {
        return $query->where('fecha_fin', '<', now())
                    ->orderBy('fecha_inicio', 'desc');
    }
}
