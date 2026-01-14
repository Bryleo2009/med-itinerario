<?php
use App\Http\Controllers\MedicationController;
use Illuminate\Support\Facades\Route;

// Redirección inicial al listado
Route::get('/', function () {
    return redirect()->route('medications.index');
});

/**
 * Rutas para la gestión de Medicamentos (Itinerario)
 */
Route::controller(MedicationController::class)->prefix('medications')->group(function () {
    
    // 1. Listado principal (Soporta ?search=...)
    Route::get('/', 'index')->name('medications.index');

    // 2. Creación (Formulario)
    Route::get('/create', 'create')->name('medications.create');

    // 3. Guardado (Proceso)
    Route::post('/', 'store')->name('medications.store');

    // 4. Edición (Formulario - usa la misma vista form.blade.php)
    Route::get('/{medication}/edit', 'edit')->name('medications.edit');

    // 5. Actualización (Proceso)
    Route::put('/{medication}', 'update')->name('medications.update');

    // 6. Anexar nuevo lote a un medicamento existente
    Route::post('/{medication}/add-batch', 'addBatch')->name('medications.addBatch');
});

/**
 * Rutas para la gestión de Lotes (Inventario)
 */
Route::post('/batches/{batch}/consume', [MedicationController::class, 'consume'])
    ->name('batches.consume');