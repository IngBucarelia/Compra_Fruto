<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use App\Models\EvaluacionCosechaCampo;
use App\Models\Lote;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator; 



class EvaluacionCosechaCampoController extends Controller
{
   public function create(Request $request, int $visita_id)
    {
         $visita = Visita::with([
        'proveedor',
        'plantacion',
        'areas',
        'fertilizaciones.detalles',
        'polinizaciones',
        'sanidades',
        'suelo',
        'laboresCultivo.detalles' // 🔥 CORRECCIÓN: Cargar los detalles de los checkboxes
    ])->findOrFail($visita_id);
    
    $lote_id = $request->query('lote_id'); 
    $lote = Lote::findOrFail($lote_id);
        return view('evaluacion_cosecha.create', compact('visita','lote'));
    }

   public function store(Request $request)
{
    // 1. Validar las variables estructurales del flujo
    $request->validate([
        'visita_id' => 'required|exists:visitas,id',
        'lote_id'   => 'required|exists:lotes,id',
    ]);

    $visitaId = $request->input('visita_id');
    $loteId   = $request->input('lote_id');

    // 2. Validar los campos del arreglo dinámico
    $data = $request->validate([
        'evaluaciones'                      => 'required|array|min:1',
        'evaluaciones.*.variedad_fruto'     => 'required|string|in:guinense,hibrido',
        'evaluaciones.*.cantidad_racimos'   => 'required|integer|min:0',
        'evaluaciones.*.verde'              => 'required|numeric|min:0|max:100',
        'evaluaciones.*.maduro'             => 'required|numeric|min:0|max:100',
        'evaluaciones.*.sobremaduro'        => 'required|numeric|min:0|max:100',
        'evaluaciones.*.pedunculo'          => 'required|numeric|min:0|max:100', // Independiente (0-100)
        'evaluaciones.*.conformacion'       => 'nullable|string|max:255', 
        'evaluaciones.*.observaciones'      => 'nullable|string|max:1000',
    ]);

    // 3. Validación de Negocio: Solo Verde + Maduro + Sobremaduro deben sumar 100%
    foreach ($request->input('evaluaciones', []) as $index => $eval) {
        $sumaMadurez = (float)($eval['verde'] ?? 0) + 
                       (float)($eval['maduro'] ?? 0) + 
                       (float)($eval['sobremaduro'] ?? 0);
                
        // Tolerancia por decimales en JS (ej: 99.9% o 100.1%)
        if (abs($sumaMadurez - 100) > 0.1) {
            return redirect()->back()
                ->withErrors([
                    "evaluaciones.{$index}.verde" => "En el bloque " . ($index + 1) . ", la suma de Verde + Maduro + Sobremaduro debe ser exactamente 100%. (Suma actual: {$sumaMadurez}%). El pedúnculo no se incluye en esta suma."
                ])
                ->withInput();
        }
    }

    DB::beginTransaction();
    try {
        // Limpiar registros viejos de este lote en esta visita para evitar duplicados
        \App\Models\EvaluacionCosechaCampo::where('visita_id', $visitaId)
            ->where('lote_id', $loteId)
            ->delete();

        // 4. Guardar los bloques en la base de datos
        foreach ($data['evaluaciones'] as $item) {
            
            // Si es guinense, ignoramos la conformación
            $conformacionFinal = ($item['variedad_fruto'] === 'hibrido') ? $item['conformacion'] : null;

            \App\Models\EvaluacionCosechaCampo::create([
                'visita_id'        => $visitaId,
                'lote_id'          => $loteId,
                'variedad_fruto'   => $item['variedad_fruto'],
                'cantidad_racimos' => $item['cantidad_racimos'],
                'verde'            => $item['verde'],
                'maduro'           => $item['maduro'],
                'sobremaduro'      => $item['sobremaduro'],
                'pedunculo'        => $item['pedunculo'], // Se guarda su valor independiente
                'conformacion'     => $conformacionFinal,
                'observaciones'    => $item['observaciones'] ?? null,
            ]);
        }

        // 5. Actualizar estado de la visita si aplica
        $visita = \App\Models\Visita::find($visitaId);
        if ($visita && $visita->estado === 'pendiente') {
            $visita->estado = 'en_ejecucion';
            $visita->save();
        }

        DB::commit();

       return redirect()->route('cierre-visitas.create', [
            'visita_id' => $visitaId, // 👈 Usamos la variable limpia que declaraste al inicio del método
            'lote_id'   => $loteId    // 👈 Usamos la variable limpia que declaraste al inicio del método
        ])->with('success', '✅ Evaluación registrada exitosamente. Continúa con el Cierre de La Visita.');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("Error crítico guardando Evaluación de Cosecha: " . $e->getMessage());
        return redirect()->back()
            ->with('error', 'Error interno al procesar el formulario: ' . $e->getMessage())
            ->withInput();
    }
}
    // El método edit ahora cargará un registro específico de EvaluacionCosechaCampo por su ID
   public function edit(int $evaluacion)
{
    $evaluacionCosecha = EvaluacionCosechaCampo::with('visita')->findOrFail($evaluacion);

    $visita = Visita::with([
        'areas',
        'fertilizaciones.detalles',
        'polinizaciones',
        'sanidades',
        'suelo',
        'laboresCultivo',
        'evaluacionCosechaCampo'
    ])->findOrFail($evaluacionCosecha->visita_id);

    return view('evaluacion_cosecha.edit', [
        'visita'     => $visita,
        'evaluacion' => $evaluacionCosecha, // ✅ OBJETO, no int
    ]);
}


    public function update(Request $request, int $evaluacion) // ✅ CAMBIO: Recibe el ID del registro
    {
        $evaluacionCosecha = EvaluacionCosechaCampo::findOrFail($evaluacion);

        $data = $request->validate([
            'visita_id' => 'required|exists:visitas,id', // Asegurarse de que este campo se envíe desde el formulario de edición
            'variedad_fruto' => 'required|in:guinense,hibrido',
            'cantidad_racimos' => 'required|integer|min:0',
            'verde' => 'nullable|integer|min:0|max:100',
            'maduro' => 'nullable|integer|min:0|max:100',
            'sobremaduro' => 'nullable|integer|min:0|max:100',
            'pedunculo' => 'nullable|integer|min:0|max:100',
            'conformacion' => 'nullable|string|max:255', // ✅ NUEVO CAMPO: Conformación
            'observaciones' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            // Si 'conformacion' no se envió (porque no era 'hibrido'), asegúrate de que sea null
            if (!isset($data['conformacion'])) {
                $data['conformacion'] = null;
            }
            $evaluacionCosecha->update($data);

            DB::commit();

            // Redirigir de vuelta al formulario de creación/listado para la misma visita
            return redirect()->route('evaluacion.create', $evaluacionCosecha->visita_id)
                ->with('success', '✅ Registro de evaluación de cosecha actualizado correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error("Error de validación al actualizar evaluación de cosecha: " . $e->getMessage(), ['errors' => $e->errors(), 'request' => $request->all()]);
            return redirect()->back()->with('error', 'Ocurrió un error de validación al actualizar la evaluación de cosecha: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error inesperado al actualizar evaluación de cosecha: " . $e->getMessage(), ['trace' => $e->getTraceAsString(), 'request' => $request->all()]);
            return redirect()->back()->with('error', 'Ocurrió un error interno del servidor al actualizar la evaluación de cosecha: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        $evaluacion = EvaluacionCosechaCampo::findOrFail($id);
        $visitaId = $evaluacion->visita_id;

        DB::beginTransaction();
        try {
            $evaluacion->delete();
            DB::commit();
            return redirect()->route('evaluacion.create', ['visita_id' => $visitaId])
                             ->with('success', '🗑️ Evaluación de Cosecha de Campo eliminada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error al eliminar evaluación de cosecha: " . $e->getMessage(), ['trace' => $e->getTraceAsString(), 'id' => $id]);
            return redirect()->back()->with('error', 'Ocurrió un error al eliminar el registro de evaluación de cosecha: ' . $e->getMessage());
        }
    }

     public function syncOffline(Request $request)
{
    $data = $request->json()->all();
    Log::info('📥 Datos recibidos para sincronizar evaluaciones:', $data);

    if (!is_array($data)) {
        return response()->json([
            'success' => false,
            'message' => 'Formato inválido. Se esperaba un array de evaluaciones.'
        ], 422);
    }

    DB::beginTransaction();
    try {
        $sincronizados = 0;
        $errores = [];

        foreach ($data as $index => $evaluacionData) {
            if (!is_array($evaluacionData)) {
                $errores[] = ['index' => $index, 'error' => 'El registro no es un array válido'];
                continue;
            }

            $validator = Validator::make($evaluacionData, [
                'visita_id' => 'required|integer|exists:visitas,id',
                'lote_id' => 'nullable|integer|exists:lotes,id', // 🔥 Agregar lote_id
                'indexeddb_id' => 'required|string',
                'variedad_fruto' => 'required|string|in:guinense,hibrido',
                'cantidad_racimos' => 'required|integer|min:0',
                'verde' => 'nullable|integer|min:0|max:100',
                'maduro' => 'nullable|integer|min:0|max:100',
                'sobremaduro' => 'nullable|integer|min:0|max:100',
                'pedunculo' => 'nullable|integer|min:0|max:100',
                'conformacion' => 'nullable|string|max:255',
                'observaciones' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                $errores[] = [
                    'index' => $index,
                    'error' => 'Error de validación',
                    'errors' => $validator->errors()->all()
                ];
                continue;
            }

            $validated = $validator->validated();

            // 🔥 Cambiar $eval por $evaluacion
            $evaluacion = EvaluacionCosechaCampo::where('indexeddb_id', $validated['indexeddb_id'])
                                                ->orWhere('visita_id', $validated['visita_id'])
                                                ->first();

            if (!$evaluacion) {
                $evaluacion = new EvaluacionCosechaCampo();
                $evaluacion->indexeddb_id = $validated['indexeddb_id'];
                $evaluacion->visita_id = $validated['visita_id'];
                $evaluacion->lote_id = $validated['lote_id'] ?? null;
                Log::info('✅ Nueva evaluación creada', ['indexeddb_id' => $validated['indexeddb_id']]);
            } else {
                Log::info('🔄 Actualizando evaluación existente', ['id' => $evaluacion->id]);
            }

            $evaluacion->variedad_fruto = $validated['variedad_fruto'];
            $evaluacion->cantidad_racimos = $validated['cantidad_racimos'];
            $evaluacion->verde = $validated['verde'] ?? null;
            $evaluacion->maduro = $validated['maduro'] ?? null;
            $evaluacion->sobremaduro = $validated['sobremaduro'] ?? null;
            $evaluacion->pedunculo = $validated['pedunculo'] ?? null;
            $evaluacion->conformacion = ($validated['variedad_fruto'] === 'hibrido') ? ($validated['conformacion'] ?? null) : null;
            $evaluacion->observaciones = $validated['observaciones'] ?? null;
            $evaluacion->save();

            $sincronizados++;
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Sincronización completada',
            'sincronizados' => $sincronizados,
            'errores' => $errores
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("❌ Error sincronizando evaluaciones: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'data' => $data
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Error al sincronizar evaluaciones',
            'error' => $e->getMessage()
        ], 500);
    }
}
}

