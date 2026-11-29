<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Mascota extends Model
{
    use HasFactory;

    protected $fillable = [
        'propietario_id', 'nombre', 'especie', 'raza',
        'sexo', 'fecha_nacimiento', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'activo'           => 'boolean',
        ];
    }

    public function propietario(): BelongsTo
    {
        return $this->belongsTo(Propietario::class);
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    // Historial clínico: atenciones de la mascota a través de sus citas
    public function atenciones(): HasManyThrough
    {
        return $this->hasManyThrough(Atencion::class, Cita::class);
    }
}