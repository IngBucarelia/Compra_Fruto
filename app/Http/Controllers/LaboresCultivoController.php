<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use App\Models\LaboresCultivo;
use App\Models\LaborDetalle;
use App\Models\Visita;
use App\Models\Lote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator; 



class LaboresCultivoController extends Controller
{
     // 🔥 IMPORTANTE: Añadimos Request $request al inicio de los parámetros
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

    return view('labores_cultivo.create', compact('visita', 'lote'));
}

public function store(Request $request)
{
    // 1. Validar estrictamente los datos de control del formulario
    $request->validate([
        'visita_id' => 'required|exists:visitas,id',
        'lote_id'   => 'required|exists:lotes,id',
    ]);

    $visitaId = $request->input('visita_id');
    $loteId   = $request->input('lote_id');

    // 2. Validar el arreglo dinámico
    $laboresData = $request->validate([
        'labores' => 'required|array',
        'labores.*.tipo_planta' => 'required|string|in:guinense,hibrido',
        'labores.*.polinizacion' => 'nullable|numeric|min:0|max:100',
        'labores.*.limpieza_calle' => 'nullable|numeric|min:0|max:100',
        'labores.*.limpieza_plato' => 'nullable|numeric|min:0|max:100',
        'labores.*.poda' => 'nullable|numeric|min:0|max:100',
        'labores.*.fertilizacion' => 'nullable|numeric|min:0|max:100',
        'labores.*.enmiendas' => 'nullable|numeric|min:0|max:100',
        'labores.*.ubicacion_tusa_fibra' => 'nullable|numeric|min:0|max:100',
        'labores.*.ubicacion_hoja' => 'nullable|numeric|min:0|max:100',
        'labores.*.lugar_ubicacion_hoja' => 'nullable|string|max:255',
        'labores.*.plantas_nectariferas' => 'nullable|numeric|min:0|max:100',
        'labores.*.cobertura' => 'nullable|numeric|min:0|max:100',
        'labores.*.labor_cosecha' => 'nullable|numeric|min:0|max:100',
        'labores.*.calidad_fruta' => 'nullable|numeric|min:0|max:100',
        'labores.*.recoleccion_fruta' => 'nullable|numeric|min:0|max:100',
        'labores.*.drenajes' => 'nullable|numeric|min:0|max:100',
        'labores.*.observaciones' => 'nullable|string|max:1000',
        'labores.*.criterios' => 'nullable|array', 
    ]);

    DB::beginTransaction();
    try {
        // 3. Limpieza restrictiva evitando borrar datos de otros lotes de la misma visita
        LaboresCultivo::where('visita_id', $visitaId)->where('lote_id', $loteId)->delete();

        $camposPrincipales = [
            'tipo_planta', 'polinizacion', 'limpieza_calle', 'limpieza_plato', 'poda',
            'fertilizacion', 'enmiendas', 'ubicacion_tusa_fibra', 'ubicacion_hoja',
            'lugar_ubicacion_hoja', 'plantas_nectariferas', 'cobertura', 'labor_cosecha',
            'calidad_fruta', 'recoleccion_fruta', 'drenajes', 'observaciones'
        ];

        // 4. Procesar y guardar cada bloque
        foreach ($laboresData['labores'] as $laborEntry) {
            
            $datosLaborPrincipal = [];
            foreach ($camposPrincipales as $campo) {
                if (array_key_exists($campo, $laborEntry)) {
                    $datosLaborPrincipal[$campo] = $laborEntry[$campo];
                }
            }

            $datosLaborPrincipal['visita_id'] = $visitaId;
            $datosLaborPrincipal['lote_id']   = $loteId;

            // Guardamos el registro principal
            $nuevaLabor = LaboresCultivo::create($datosLaborPrincipal);

            // 5. Guardar Checkboxes en la tabla secundaria
            if (isset($laborEntry['criterios']) && is_array($laborEntry['criterios'])) {
                foreach ($laborEntry['criterios'] as $nombreBloque => $indicesCheckboxes) {
                    if (is_array($indicesCheckboxes)) {
                        foreach ($indicesCheckboxes as $criterioIndex => $value) {
                            if ($value == '1') {
                                LaborDetalle::create([
                                    'labor_cultivo_id' => $nuevaLabor->id,
                                    'bloque_labor'     => $nombreBloque,
                                    'criterio_index'   => intval($criterioIndex),
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // 6. Actualizar el estado de la visita principal
        $visita = Visita::find($visitaId);
        if ($visita && $visita->estado === 'pendiente') {
            $visita->estado = 'en_ejecucion';
            $visita->save();
        }

        DB::commit();

        return redirect()->route('evaluacion.create', [
            'visita_id' => $visitaId,
            'lote_id'   => $loteId
        ])->with('success', '✅ Registros de labores de cultivo guardados correctamente.');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Error crítico al guardar labores de cultivo: " . $e->getMessage(), [
            'request' => $request->all()
        ]);

        return redirect()->back()
            ->with('error', 'Ocurrió un error interno al guardar las labores: ' . $e->getMessage())
            ->withInput();
    }
}
    // El método edit ahora cargará un registro específico de LaboresCultivo por su ID
    public function edit($id)
    {
        $labor = LaboresCultivo::findOrFail($id);
        $visita = $labor->visita;
    
        return view('labores_cultivo.edit', compact('labor', 'visita'));
    }


    public function update(Request $request, $id)
    {
        $labor = LaboresCultivo::findOrFail($id);
    
        $labor->update($request->only([
            'polinizacion',
            'limpieza_calle',
            'limpieza_plato',
            'poda',
            'fertilizacion',
            'enmiendas',
            'ubicacion_tusa_fibra',
            'ubicacion_hoja',
            'lugar_ubicacion_hoja',
            'plantas_nectariferas',
            'cobertura',
            'labor_cosecha',
            'calidad_fruta',
            'recoleccion_fruta',
            'drenajes',
            'observaciones',
        ]));
    
        return redirect()
            ->route('visitas.show', $labor->visita_id)
            ->with('success', '✅ Labor de cultivo actualizada correctamente.');
    }


    public function destroy(int $id)
    {
        $laboresCultivo = LaboresCultivo::findOrFail($id);
        $visitaId = $laboresCultivo->visita_id;

        DB::beginTransaction();
        try {
            $laboresCultivo->delete();
            DB::commit();
            return redirect()->route('labores_cultivo.create', ['visita_id' => $visitaId])
                             ->with('success', '✅ Registro de labor de cultivo eliminado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error al eliminar labor de cultivo: " . $e->getMessage(), ['trace' => $e->getTraceAsString(), 'id' => $id]);
            return redirect()->back()->with('error', 'Ocurrió un error al eliminar el registro de labor de cultivo: ' . $e->getMessage());
        }
    }

                // controllador offline

                
    public function syncOffline(Request $request)
{
    $data = $request->json()->all();
    
    // 🔥 LOG EXTRA: Ver qué datos llegan
    Log::info('📥 Datos recibidos para sincronizar Labores de Cultivo:', [
        'total' => count($data),
        'primer_registro' => isset($data[0]) ? $data[0] : 'vacío'
    ]);

    if (!is_array($data)) {
        return response()->json([
            'message' => 'Formato inválido. Se esperaba un array de labores.'
        ], 422);
    }

    DB::beginTransaction();
    try {
        $sincronizados = 0;
        $errores = [];

        foreach ($data as $index => $labor) {
            if (!is_array($labor)) {
                $errores[] = ['index' => $index, 'error' => 'El registro no es un array válido'];
                continue;
            }

            // 🔥 LOG de cada labor
            Log::info("🔍 Procesando labor #{$index}", [
                'visita_id' => $labor['visita_id'] ?? 'N/A',
                'lote_id' => $labor['lote_id'] ?? 'N/A',
                'indexeddb_id' => $labor['indexeddb_id'] ?? 'N/A',
                'tipo_planta' => $labor['tipo_planta'] ?? 'N/A'
            ]);

            // 🔥 VALIDACIÓN SIMPLIFICADA (solo campos obligatorios)
            $validator = Validator::make($labor, [
                'visita_id' => 'required|integer|exists:visitas,id',
                'lote_id' => 'nullable|integer|exists:lotes,id',
                'indexeddb_id' => 'required|string',
                'tipo_planta' => 'required|string|in:guinense,hibrido',
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Error validación básica Labor:', $validator->errors()->toArray());
                $errores[] = [
                    'index' => $index,
                    'error' => 'Error de validación',
                    'errors' => $validator->errors()->all()
                ];
                continue;
            }

            $validated = $validator->validated();

            // 🔥 BUSCAR POR indexeddb_id
            $laborExistente = LaboresCultivo::where('indexeddb_id', $validated['indexeddb_id'])->first();

            if (!$laborExistente) {
                $laborExistente = new LaboresCultivo();
                $laborExistente->indexeddb_id = $validated['indexeddb_id'];
                Log::info('✅ Nueva labor creada', ['indexeddb_id' => $validated['indexeddb_id']]);
            } else {
                Log::info('🔄 Actualizando labor existente', ['id' => $laborExistente->id]);
            }

            // 🔥 ASIGNAR CAMPOS BÁSICOS
            $laborExistente->visita_id = $validated['visita_id'];
            $laborExistente->lote_id = $validated['lote_id'] ?? null;
            $laborExistente->tipo_planta = $validated['tipo_planta'];

            // 🔥 ASIGNAR CAMPOS ADICIONALES (con valores por defecto)
            $laborExistente->observaciones = $labor['observaciones'] ?? null;
            $laborExistente->lugar_ubicacion_hoja = $labor['lugar_ubicacion_hoja'] ?? null;
            $laborExistente->polinizacion = $labor['polinizacion'] ?? 0;
            $laborExistente->limpieza_calle = $labor['limpieza_calle'] ?? 0;
            $laborExistente->limpieza_plato = $labor['limpieza_plato'] ?? 0;
            $laborExistente->poda = $labor['poda'] ?? 0;
            $laborExistente->fertilizacion = $labor['fertilizacion'] ?? 0;
            $laborExistente->enmiendas = $labor['enmiendas'] ?? 0;
            $laborExistente->ubicacion_tusa_fibra = $labor['ubicacion_tusa_fibra'] ?? 0;
            $laborExistente->ubicacion_hoja = $labor['ubicacion_hoja'] ?? 0;
            $laborExistente->plantas_nectariferas = $labor['plantas_nectariferas'] ?? 0;
            $laborExistente->cobertura = $labor['cobertura'] ?? 0;
            $laborExistente->labor_cosecha = $labor['labor_cosecha'] ?? 0;
            $laborExistente->calidad_fruta = $labor['calidad_fruta'] ?? 0;
            $laborExistente->recoleccion_fruta = $labor['recoleccion_fruta'] ?? 0;
            $laborExistente->drenajes = $labor['drenajes'] ?? 0;

            // 🔥 GUARDAR PRINCIPAL
            try {
                $laborExistente->save();
                Log::info('💾 Labor guardada correctamente', ['id' => $laborExistente->id]);
            } catch (\Exception $e) {
                Log::error('❌ Error al guardar labor principal:', [
                    'error' => $e->getMessage(),
                    'data' => $labor
                ]);
                throw $e;
            }

            // 🔥 PROCESAR DETALLES
            $detalles = $labor['detalles'] ?? [];
            Log::info('📝 Detalles recibidos:', [
                'count' => count($detalles),
                'detalles' => $detalles
            ]);

            // Eliminar detalles antiguos
            LaborDetalle::where('labor_cultivo_id', $laborExistente->id)->delete();

            // Crear nuevos detalles
            $detallesCreados = 0;
            foreach ($detalles as $detalle) {
                try {
                    LaborDetalle::create([
                        'labor_cultivo_id' => $laborExistente->id,
                        'bloque_labor' => $detalle['bloque_labor'] ?? 'desconocido',
                        'criterio_index' => (int)($detalle['criterio_index'] ?? 0)
                    ]);
                    $detallesCreados++;
                } catch (\Exception $e) {
                    Log::error('❌ Error al crear detalle:', [
                        'error' => $e->getMessage(),
                        'detalle' => $detalle
                    ]);
                }
            }

            Log::info('📝 Detalles creados: ' . $detallesCreados);

            $sincronizados++;
        }

        DB::commit();

        return response()->json([
            'message' => 'Sincronización completada',
            'sincronizados' => $sincronizados,
            'errores' => $errores
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("❌ Error sincronizando labores: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'data' => $data
        ]);

        return response()->json([
            'message' => 'Error al sincronizar labores',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
