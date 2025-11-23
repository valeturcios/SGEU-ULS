<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Multimedia extends Model
{
    use HasFactory;

    protected $table = 'multimedia';

    protected $fillable = [
        'id_evento',
        'tipo',
        'url',
        'titulo',
        'descripcion'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un archivo multimedia pertenece a un evento
     */
    public function evento()
    {
        return $this->belongsTo(Evento::class, 'id_evento');
    }

    /**
     * Scope: Obtener solo imágenes
     */
    public function scopeImagenes($query)
    {
        return $query->where('tipo', 'imagen');
    }

    /**
     * Scope: Obtener solo videos
     */
    public function scopeVideos($query)
    {
        return $query->where('tipo', 'video');
    }
}
