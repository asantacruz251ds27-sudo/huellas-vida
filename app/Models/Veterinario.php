<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Veterinario extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'dni', 'nombres', 'apellidos',
        'especialidad', 'colegiatura', 'telefono', 'activo',
    ];

    public const ESPECIALIDADES = [
        'Medicina General Veterinaria',
        'Cirugía Veterinaria',
        'Dermatología Animal',
        'Vacunación y Prevención',
        'Odontología Veterinaria',
    ];

    public function scopeActivos(Builder $consulta): void
    {
        $consulta->where('activo', true);
    }

    public function scopeDeEspecialidad(Builder $consulta, ?string $especialidad): void
    {
        if ($especialidad) {
            $consulta->where('especialidad', $especialidad);
        }
    }


    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bloquesHorarios(): HasMany
    {
        return $this->hasMany(BloqueHorario::class);
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }
}