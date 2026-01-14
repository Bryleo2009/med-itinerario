<?php

namespace App\Http\Controllers;

use App\Models\Medication;
use App\Models\Batch;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MedicationController extends Controller
{
    /**
     * Listado principal con buscador y paginación.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $medications = Medication::with(['batches' => function ($query) {
            $query->where('quantity', '>', 0)
                ->orderBy('expiration_date', 'asc');
        }])
            // Calculamos la suma de la cantidad de sus lotes
            ->withSum('batches', 'quantity')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('purpose', 'LIKE', "%{$search}%");
            })
            /* Lógica de ordenamiento:
           1. Los que tienen suma de cantidad > 0 van primero (DESC)
           2. Luego los más nuevos (latest)
        */
            ->orderByRaw('batches_sum_quantity > 0 DESC')
            ->latest()
            ->paginate(10);

        return view('medications.index', compact('medications', 'search'));
    }

    /**
     * Muestra el formulario (Se usa el mismo para crear y editar).
     */
    public function create()
    {
        return view('medications.form');
    }

    /**
     * Guarda un nuevo medicamento y su lote inicial.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'purpose' => 'required|string',
            'frequency' => 'required|string',
            'duration' => 'required|string',
            'unit' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'expiration_date' => 'required|date',
        ]);

        // Crear el medicamento base
        $medication = Medication::create($request->only([
            'name',
            'purpose',
            'frequency',
            'duration',
            'unit'
        ]));

        // Crear el lote automático
        $medication->batches()->create([
            'batch_number' => 'L-' . now()->format('Ymd-His'),
            'quantity' => $request->quantity,
            'expiration_date' => $request->expiration_date,
        ]);

        return redirect()->route('medications.index')->with('success', 'Medicamento registrado con éxito.');
    }

    /**
     * Muestra el formulario cargado con los datos para editar.
     */
    public function edit(Medication $medication)
    {
        return view('medications.form', compact('medication'));
    }

    /**
     * Actualiza solo los datos del medicamento (el tratamiento).
     */
    public function update(Request $request, Medication $medication)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'purpose' => 'required|string',
            'frequency' => 'required|string',
            'duration' => 'required|string',
        ]);

        $medication->update($validated);

        return redirect()->route('medications.index')->with('success', 'Información actualizada.');
    }

    /**
     * Agrega un nuevo lote a un medicamento que ya existe.
     */
    public function addBatch(Request $request, Medication $medication)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'expiration_date' => 'required|date',
        ]);

        $medication->batches()->create([
            'batch_number' => 'L-' . now()->format('Ymd-His'),
            'quantity' => $request->quantity,
            'expiration_date' => $request->expiration_date,
        ]);

        return redirect()->back()->with('success', 'Stock actualizado con nuevo lote.');
    }

    /**
     * Resta una dosis de un lote específico.
     */
    public function consume(Batch $batch)
    {
        // Regla: No se puede consumir si está vencido o no hay stock
        if ($batch->quantity > 0 && !$batch->expiration_date->isPast()) {
            $batch->decrement('quantity');
            return redirect()->back()->with('success', 'Dosis consumida.');
        }

        return redirect()->back()->with('error', 'Acción no permitida: Lote vencido o vacío.');
    }
}
