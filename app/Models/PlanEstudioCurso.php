<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEstudioCurso extends Model
{
    use HasFactory;

    protected $table = 'tb_plan_estudio_curso';

    protected $fillable = [
        'n_codplan',
        'c_codfac',
        'c_codesp',
        'c_codcur',
        'c_nomcur',
        'n_ciclo',
        'estado',
        'facultad_id',
        'especialidad_id'
    ];

    protected $casts = [
        'estado' => 'boolean',
        'n_codplan' => 'integer',
        'n_ciclo' => 'integer'
    ];

    // Relación con Facultad
    public function facultad()
    {
        return $this->belongsTo(Facultad::class, 'facultad_id');
    }

    // Relación con Especialidad
    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'especialidad_id');
    }

    // Scope para cursos activos
    public function scopeActivos($query)
    {
        return $query->where('estado', 1);
    }

    // Scope para cursos inactivos
    public function scopeInactivos($query)
    {
        return $query->where('estado', 0);
    }

    // Scope para filtrar por plan
    public function scopePorPlan($query, $plan)
    {
        return $query->where('n_codplan', $plan);
    }

    // Scope para filtrar por facultad
    public function scopePorFacultad($query, $facultadId)
    {
        return $query->where('facultad_id', $facultadId);
    }

    // Scope para filtrar por especialidad
    public function scopePorEspecialidad($query, $especialidadId)
    {
        return $query->where('especialidad_id', $especialidadId);
    }

    // Accessor para obtener el texto del estado
    public function getEstadoTextoAttribute()
    {
        return $this->estado ? 'Activo' : 'Inactivo';
    }
}
