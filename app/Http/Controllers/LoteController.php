<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visita;
use App\Models\Lote;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator; // ✅ AGREGAR ESTA LÍNEA


class LoteController extends Controller
{
    /**
     * Muestra el formulario para seleccionar o crear un lote al iniciar la visita.
     */
    public function create(Request $request)
    {
        $visita_id = $request->query('visita_id');

        if (!$visita_id) {
            return redirect()->route('visitas.index')->with('error', 'ID de visita no especificado.');
        }

        // Cargar la visita junto con la plantación y sus lotes históricos
        $visita = Visita::with(['plantacion.lotes', 'proveedor'])->findOrFail($visita_id);

        // Obtener los lotes existentes de esta plantación
        $lotesExistentes = $visita->plantacion->lotes;

        return view('lotes.create', compact('visita', 'lotesExistentes'));
    }

    /**
     * Almacena o vincula el lote a la visita y redirige al paso de Áreas.
     */
    public function store(Request $request)
    {
        $request->validate([
            'visita_id' => 'required|exists:visitas,id',
            'lote_id' => 'nullable|exists:lotes,id',
            // Campos obligatorios solo si es un lote nuevo
            'nombre' => 'required_without:lote_id|nullable|string|max:255',
            'area_total' => 'required_without:lote_id|nullable|numeric|min:0',
            'ciclos_cosecha' => 'required_without:lote_id|nullable|integer|min:0',
            'produccion_mensual' => 'required_without:lote_id|nullable|numeric|min:0',
        ], [
            'nombre.required_without' => 'El nombre del lote es obligatorio para un nuevo registro.',
            'area_total.required_without' => 'El área total es obligatoria para un nuevo registro.',
            'ciclos_cosecha.required_without' => 'Los ciclos de cosecha son obligatorios.',
            'produccion_mensual.required_without' => 'La producción mensual es obligatoria.',
        ]);

        try {
            DB::beginTransaction();

            $visita = Visita::findOrFail($request->visita_id);
            $loteId = $request->lote_id;

            // Si no se seleccionó un lote existente, se crea uno nuevo
            if (!$loteId) {
                $lote = Lote::create([
                    'plantacion_id' => $visita->plantacion_id,
                    'nombre' => $request->nombre,
                    'area_total' => $request->area_total,
                    'ciclos_cosecha' => $request->ciclos_cosecha,
                    'produccion_mensual' => $request->produccion_mensual,
                    // Los campos de totales de palmas e hectáreas inician vacíos (0)
                    'ha_produccion_total' => 0,
                    'ha_desarrollo_total' => 0,
                    'palmas_produccion_total' => 0,
                    'palmas_desarrollo_total' => 0,
                ]);
                $loteId = $lote->id;
                Log::info("Nuevo lote creado para la plantación ID {$visita->plantacion_id}: Lote ID {$loteId}");
            } else {
                Log::info("Se seleccionó un lote existente (Lote ID: {$loteId}) para la visita ID {$visita->id}");
            }

            // Cambiar el estado de la visita a 'en_ejecucion' si estaba en 'pendiente'
            if ($visita->estado === 'pendiente') {
                $visita->update(['estado' => 'en_ejecucion']);
            }

            DB::commit();

            // Redirección lineal al paso 2 (Áreas) enviando ambos IDs por parámetro
            return redirect()->route('areas.create', [
                'visita_id' => $visita->id,
                'lote_id' => $loteId
            ])->with('success', 'Lote identificado correctamente. Proceda a registrar las áreas.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error en LoteController@store: " . $e->getMessage());
            return back()->withInput()->with('error', 'Error al procesar el lote: ' . $e->getMessage());
        }
    }


    public function getCatalogo($plantacion_id)
{
    $lotes = Lote::where('plantacion_id', $plantacion_id)
        ->select(
            'id',
            'plantacion_id',
            'nombre',
            'area_total',
            'ciclos_cosecha',
            'produccion_mensual',
            'ha_produccion_total',
            'ha_desarrollo_total',
            'palmas_produccion_total',
            'palmas_desarrollo_total',
            'created_at',
            'updated_at'
        )
        ->get();

    return response()->json($lotes);
}
public function syncOffline(Request $request)
    {
        $data = $request->json()->all();
        Log::info('📥 Datos recibidos para sincronizar Lote:', $data);

        try {
            // Convertir plantation_id a plantacion_id
            if (isset($data['plantation_id']) && !isset($data['plantacion_id'])) {
                $data['plantacion_id'] = $data['plantation_id'];
                unset($data['plantation_id']);
            }

            // Asignar plantacion_id desde visita si no viene
            if (empty($data['plantacion_id']) && !empty($data['visita_id'])) {
                $visita = Visita::with('plantacion')->find($data['visita_id']);
                if ($visita && $visita->plantacion) {
                    $data['plantacion_id'] = $visita->plantacion->id;
                }
            }

            // Validación
            $validator = Validator::make($data, [
                'id' => 'nullable|integer',
                'plantacion_id' => 'required|integer|exists:plantaciones,id',
                'nombre' => 'required|string|max:255',
                'area_total' => 'nullable|numeric|min:0',
                'ciclos_cosecha' => 'nullable|integer|min:0',
                'produccion_mensual' => 'nullable|numeric|min:0',
                'palmas_produccion_total' => 'nullable|integer|min:0',
                'ha_produccion_total' => 'nullable|numeric|min:0',
                'ha_desarrollo_total' => 'nullable|numeric|min:0',
                'palmas_desarrollo_total' => 'nullable|integer|min:0',
                'indexeddb_id' => 'nullable|string',
                'is_new' => 'nullable|boolean'
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Error validación Lote:', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors()->toArray()
                ], 422);
            }

            $validated = $validator->validated();

            // 🔥 Buscar el lote por ID real o indexeddb_id
            $lote = null;
            
            // 1. Buscar por ID real
            if (isset($data['id']) && $data['id'] > 0) {
                $lote = Lote::find($data['id']);
                if ($lote) {
                    Log::info('🔄 Actualizando lote por ID real:', ['id' => $lote->id]);
                }
            }

            // 2. Buscar por indexeddb_id (ID temporal del frontend)
            if (!$lote && isset($validated['indexeddb_id'])) {
                $lote = Lote::where('indexeddb_id', $validated['indexeddb_id'])->first();
                if ($lote) {
                    Log::info('🔄 Actualizando lote por indexeddb_id:', ['id' => $lote->id]);
                }
            }

            // 3. Buscar por plantacion_id + nombre (si no se encontró)
            if (!$lote) {
                $lote = Lote::where('plantacion_id', $validated['plantacion_id'])
                            ->where('nombre', $validated['nombre'])
                            ->first();
                if ($lote) {
                    Log::info('🔄 Actualizando lote por plantacion_id + nombre:', ['id' => $lote->id]);
                }
            }

            // 🔥 Si no existe, CREAR NUEVO
            if (!$lote) {
                $lote = new Lote();
                Log::info('✅ Creando nuevo lote:', ['nombre' => $validated['nombre']]);
            }

            // Asignar campos
            $lote->plantacion_id = $validated['plantacion_id'];
            $lote->nombre = $validated['nombre'];
            $lote->area_total = $validated['area_total'] ?? 0;
            $lote->ciclos_cosecha = $validated['ciclos_cosecha'] ?? 0;
            $lote->produccion_mensual = $validated['produccion_mensual'] ?? 0;
            $lote->palmas_produccion_total = $validated['palmas_produccion_total'] ?? 0;
            $lote->ha_produccion_total = $validated['ha_produccion_total'] ?? 0;
            $lote->ha_desarrollo_total = $validated['ha_desarrollo_total'] ?? 0;
            $lote->palmas_desarrollo_total = $validated['palmas_desarrollo_total'] ?? 0;
            
            // Guardar indexeddb_id para futura referencia
            if (isset($validated['indexeddb_id'])) {
                $lote->indexeddb_id = $validated['indexeddb_id'];
            }
            
            $lote->save();

            Log::info('✅ Lote sincronizado correctamente', [
                'id' => $lote->id,
                'nombre' => $lote->nombre,
                'plantacion_id' => $lote->plantacion_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Lote sincronizado correctamente',
                'id_real' => $lote->id,
                'id_temporal' => $validated['indexeddb_id'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Error al sincronizar Lote: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $data
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno al sincronizar Lote',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}