<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visita;
use App\Models\Suelo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;


class SueloController extends Controller
{
     public function create(Request $request)
    {
        $visita_id = $request->query('visita_id');
        $lote_id = $request->query('lote_id'); 
    
        $lote = \App\Models\Lote::findOrFail($lote_id);
        // ✅ Cargar las relaciones necesarias, incluyendo 'areas' (plural)
        $visita = Visita::with([
            'proveedor',
            'plantacion',
            'areas', // ✅ Cargar la relación 'areas' (plural)
            'fertilizaciones.fertilizantes',
            'polinizaciones',
            'sanidades',
            'suelo' // Para mostrar si ya hay un registro de suelo
        ])->findOrFail($visita_id);

        return view('suelos.create', compact('visita', 'lote'));
    }

   public function store(Request $request)
{
    // 1. Validación directa sobre el request
    $request->validate([
        'visita_id'       => 'required|integer|exists:visitas,id',
        'lote_id'         => 'required|integer|exists:lotes,id', // Validado estrictamente
        'analisis_foliar' => 'required|string|in:si,no',
        'analisis_suelo'  => 'required|string|in:si,no',
        'tipo_suelo'      => 'required|string',
    ]);

    try {
        // 2. Mapeo explícito de datos para evitar conflictos de asignación masiva
        $attributes = [
            'visita_id' => $request->input('visita_id'),
        ];

        $values = [
            'lote_id'         => $request->input('lote_id'), // Asegurado al 100% directo del input hidden
            'analisis_foliar' => $request->input('analisis_foliar'),
            'analisis_suelo'  => $request->input('analisis_suelo'),
            'tipo_suelo'      => $request->input('tipo_suelo'),
        ];

        // 3. Ejecutamos el updateOrCreate con las estructuras limpias
        // Nota: Asegúrate de que 'lote_id' esté en el $fillable del modelo Suelo
        \App\Models\Suelo::updateOrCreate($attributes, $values);

        // 4. Actualizar el estado de la visita si es necesario
        $visita = \App\Models\Visita::find($request->input('visita_id'));
        if ($visita && $visita->estado === 'pendiente') {
            $visita->estado = 'en_ejecucion';
            $visita->save();
        }

        // 5. Redireccionamos arrastrando de forma estricta AMBOS parámetros por URL
        return redirect()->route('labores_cultivo.create', [
            'visita_id' => $request->input('visita_id'),
            'lote_id'   => $request->input('lote_id') // 🔥 Mantenemos la cadena del lote
        ])->with('success', '✅ Análisis de suelo registrado exitosamente. Continúa con las labores de cultivo.');

    } catch (\Exception $e) {
        \Log::error("Error al guardar análisis de suelo: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString(), 
            'request' => $request->all()
        ]);
        
        return redirect()->back()
            ->with('error', 'Ocurrió un error al guardar el análisis de suelo: ' . $e->getMessage())
            ->withInput();
    }
}

    public function edit(Suelo $suelo)
    {
        $visita = $suelo->visita()->with([
            'area',
            'fertilizaciones.fertilizantes',
            'polinizaciones',
            'sanidad'
        ])->first();

        return view('suelos.edit', compact('suelo', 'visita'));
    }

    public function update(Request $request, Suelo $suelo)
    {
        $data = $request->validate([
            'analisis_foliar' => 'required|in:si,no',
            'analisis_suelo' => 'required|in:si,no',
            'tipo_suelo' => 'required|string|max:100',
        ]);

        $suelo->update($data);

        return redirect()->route('visitas.show', $suelo->visita_id)
            ->with('success', '✅ Análisis de suelo actualizado correctamente.');
    }

    public function destroy($id)
    {
        $suelo = Suelo::findOrFail($id);
        $visitaId = $suelo->visita_id;
        $suelo->delete();

        return redirect()->route('suelos.create', ['visita_id' => $visitaId])
            ->with('success', '🗑️ Análisis de suelo eliminado correctamente.');
    }

    public function syncOffline(Request $request)
{
    $data = $request->json()->all();
    Log::info('📥 Datos recibidos para sincronizar Suelo:', $data);

    try {
        // 🔥 Agregar lote_id a la validación
        $validator = Validator::make($data, [
            'visita_id' => 'required|integer|exists:visitas,id',
            'lote_id' => 'nullable|integer|exists:lotes,id', // 🔥 Agregar
            'analisis_foliar' => 'required|string|in:si,no',
            'alanalisis_suelo' => 'required|string|in:si,no',
            'tipo_suelo' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            Log::warning('❌ Error validación Suelo:', $validator->errors()->toArray());
            return response()->json([
                'message' => 'Error de validación.',
                'errors' => $validator->errors()->toArray()
            ], 422);
        }

        $validated = $validator->validated();

        $suelo = Suelo::where('visita_id', $validated['visita_id'])->first();

        if (!$suelo) {
            $suelo = new Suelo();
            $suelo->visita_id = $validated['visita_id'];
            Log::info('✅ Nuevo suelo creado');
        } else {
            Log::info('🔄 Actualizando suelo existente');
        }

        // 🔥 Asignar lote_id si viene
        if (isset($validated['lote_id'])) {
            $suelo->lote_id = $validated['lote_id'];
        }

        $suelo->analisis_foliar = $validated['analisis_foliar'];
        $suelo->analisis_suelo = $validated['alanalisis_suelo'];
        $suelo->tipo_suelo = $validated['tipo_suelo'] ?? null;
        $suelo->save();

        Log::info('✅ Suelo sincronizado con éxito.', [
            'visita_id' => $validated['visita_id'],
            'lote_id' => $suelo->lote_id ?? null
        ]);

        return response()->json([
            'message' => 'Suelo sincronizado con éxito.',
            'id' => $suelo->id
        ]);

    } catch (\Exception $e) {
        Log::error("❌ Error al sincronizar Suelo: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'data' => $data
        ]);

        return response()->json([
            'message' => 'Error interno del servidor al sincronizar Suelo.',
            'error' => $e->getMessage()
        ], 500);
    }
}


}

