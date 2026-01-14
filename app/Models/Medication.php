<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medication extends Model
{
    protected $table = 'medications';

    protected $fillable = ['name', 'purpose', 'frequency', 'duration', 'unit'];

    /**
     * Relación: Un medicamento tiene muchos lotes.
     */
    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    /**
     * Atributo para obtener el stock total (suma de todos los lotes).
     * Uso: $medication->total_stock
     */
    public function getTotalStockAttribute(): int
    {
        return $this->batches->sum('quantity');
    }

    // Relación para obtener solo lotes NO vencidos y CON stock
    public function activeBatches() {
        return $this->hasMany(Batch::class)->where('expiration_date', '>=', now())->where('quantity', '>', 0);
    }
}
