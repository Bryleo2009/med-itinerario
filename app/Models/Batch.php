<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Batch extends Model
{
    protected $table = 'batches';

    protected $fillable = ['medication_id', 'batch_number', 'quantity', 'expiration_date'];

    protected $casts = [
        'expiration_date' => 'date',
    ];

    /**
     * Relación: El lote pertenece a un medicamento.
     */
    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class);
    }

    /**
     * Comprobar si el lote está vencido.
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->expiration_date->isPast();
    }

    /**
     * Comprobar si está por vencer (próximos 30 días).
     */
    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->expiration_date->between(now(), now()->addDays(30));
    }

    public function getQuantityAttribute($value)
    {
        // Si la fecha de vencimiento ya pasó, el sistema reporta 0 stock
        if ($this->expiration_date->isPast()) {
            return 0;
        }
        return $value;
    }
}
