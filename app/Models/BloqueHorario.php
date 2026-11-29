<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BloqueHorario extends Model
{
    use HasFactory;

    protected $table = 'bloques_horarios';

    protected $fillable = [
        'veterinario_id', 'dia_semana', 'hora_inicio', 'hora_fin', 'activo',
    ];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(Veterinario::class);
    }
}