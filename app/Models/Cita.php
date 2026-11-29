<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'mascota_id', 'veterinario_id', 'fecha_hora', 'fecha_hora_fin',
        'motivo', 'estado', 'motivo_cancelacion', 'cancelado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora'     => 'datetime',
            'fecha_hora_fin' => 'datetime',
        ];
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(Veterinario::class);
    }

    public function canceladoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelado_por');
    }

    public function atencion(): HasOne
    {
        return $this->hasOne(Atencion::class);
    }
}