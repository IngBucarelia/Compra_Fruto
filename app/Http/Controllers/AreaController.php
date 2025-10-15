<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log; 

use App\Models\Area;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Validator; 


class AreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
public function create(Request $request)
{
    $visita_id = $request->query('visita_id');
    $lote_id = $request->query('lote_id'); // 1. Recuperamos el lote de la URL

    if (!$visita_id || !$lote_id) {
        return redirect()->route('visitas.index')->with('error', 'Faltan parámetros obligatorios (Visita o Lote).');
    }

    // 2. Cargar la visita actual con sus relaciones
    $visita = Visita::with(['proveedor', 'plantacion', 'areas'])
        ->findOrFail($visita_id);

    // 3. Cargar el lote específico que impactaremos
    $lote = \App\Models\Lote::findOrFail($lote_id);

    // 4. Buscar la visita inmediatamente anterior de la misma plantación
    $visitaAnterior = Visita::where('plantacion_id', $visita->plantacion_id)
        ->where('id', '<', $visita->id)
        ->orderBy('id', 'desc')
        ->first();

    $areasPenultima = collect();
    $tieneAreasActuales = $visita->areas->count() > 0;
    $tieneAreasPrevias = false;

    if ($visitaAnterior) {
        $areasPenultima = Area::where('visita_id', $visitaAnterior->id)->get();
        $tieneAreasPrevias = $areasPenultima->count() > 0;
    }

    // 5. Agregamos 'lote' al compact para que la vista lo reconozca
    return view('areas.create', compact(
        'visita', 
        'lote', 
        'areasPenultima', 
        'tieneAreasActuales', 
        'tieneAreasPrevias'
    ));
}



    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    // 1. Validaciones requeridas de la estructura general
    $request->validate([
        'visita_id' => 'required|exists:visitas,id',
        'lote_id' => 'required|exists:lotes,id',
        'areas' => 'required|array|min:1',
    ], [
        'areas.required' => 'Debe añadir al menos un formulario de área.',
        'areas.array' => 'Los datos de área deben tener un formato válido.',
        'areas.min' => 'Debe añadir al menos un formulario de área.',
    ]);

    $visitaId = $request->input('visita_id');
    $loteId = $request->input('lote_id');
    $submittedAreas = $request->input('areas');

    // Inicializamos acumuladores estrictos para las columnas de totales del Lote
    $totalHaProduccion = 0;
    $totalHaDesarrollo = 0;
    $totalPalmasProduccion = 0;
    $totalPalmasDesarrollo = 0;

    DB::beginTransaction();
    try {
        foreach ($submittedAreas as $index => $areaData) {
            
            // 2. Reglas de validación individuales por tarjeta de área
            $rules = [
                'variedad' => 'required|string|max:255',
                'material' => 'required|string|max:255',
                'estado' => 'required|in:desarrollo,produccion',
                'anio_siembra' => 'required|string|max:4|regex:/^\d{4}$/',
                
                'area_palmas_desarrollo_hectareas' => 'nullable|numeric|min:0',
                'numero_palmas_desarrollo' => 'nullable|integer|min:0',
                'area_palmas_produccion_hectareas' => 'nullable|numeric|min:0',
                'numero_palmas_produccion' => 'nullable|integer|min:0',
                
                'aplica_orden_plantis' => 'nullable|boolean',
                'orden_plantis_numero' => 'nullable|string|max:255',
                'numero_plantas_orden_plantis' => 'nullable|integer|min:0',
                'estado_oren_plantis' => 'nullable|in:desarrollo,produccion',
            ];

            // Validaciones condicionales según el Estado Técnico de la tarjeta
            if ($areaData['estado'] === 'desarrollo') {
                $rules['area_palmas_desarrollo_hectareas'] = 'required|numeric|min:0';
                $rules['numero_palmas_desarrollo'] = 'required|integer|min:0';
            } else if ($areaData['estado'] === 'produccion') {
                $rules['area_palmas_produccion_hectareas'] = 'required|numeric|min:0';
                $rules['numero_palmas_produccion'] = 'required|integer|min:0';
            }

            // Validaciones condicionales si el switch de Orden Plantis está activo
            $aplicaPlantis = isset($areaData['aplica_orden_plantis']) && ($areaData['aplica_orden_plantis'] == '1' || (bool)$areaData['aplica_orden_plantis']);
            if ($aplicaPlantis) {
                // Quitamos el required de 'orden_plantis_numero' temporalmente si viene vacío por el bug del HTML
                $rules['orden_plantis_numero'] = 'nullable|string|max:255'; 
                $rules['numero_plantas_orden_plantis'] = 'required|integer|min:0';
                $rules['estado_oren_plantis'] = 'required|in:desarrollo,produccion';
            }

            $validator = \Validator::make($areaData, $rules);
            if ($validator->fails()) {
                DB::rollBack();
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $validatedData = $validator->validated();
            
            // 3. Estructuración limpia para el modelo Area
            $areaToSave = [
                'visita_id'                        => $visitaId,
                'lote_id'                          => $loteId,
                'variedad'                         => $validatedData['variedad'],
                'material'                         => $validatedData['material'],
                'estado'                           => $validatedData['estado'],
                'anio_siembra'                     => $validatedData['anio_siembra'],
                'area_palmas_desarrollo_hectareas' => $validatedData['area_palmas_desarrollo_hectareas'] ?? null,
                'numero_palmas_desarrollo'         => $validatedData['numero_palmas_desarrollo'] ?? null,
                'area_palmas_produccion_hectareas' => $validatedData['area_palmas_produccion_hectareas'] ?? null,
                'numero_palmas_produccion'         => $validatedData['numero_palmas_produccion'] ?? null,
                'aplica_orden_plantis'             => $aplicaPlantis,
                'orden_plantis_numero'             => $aplicaPlantis ? ($validatedData['orden_plantis_numero'] ?? '1') : null,
                'numero_plantas_orden_plantis'     => $aplicaPlantis ? $validatedData['numero_plantas_orden_plantis'] : null,
                'estado_oren_plantis'              => $aplicaPlantis ? $validatedData['estado_oren_plantis'] : null,
                'estado_orden_plantis'             => $aplicaPlantis ? $validatedData['estado_oren_plantis'] : null,
            ];

            // 4. 🔥 ACUMULACIÓN MATEMÁTICA CORREGIDA Y EXPLICITA 🔥
            
            // Suma de palmas principales según el estado del área
            if ($areaToSave['estado'] === 'produccion') {
                $totalHaProduccion += (float)($areaToSave['area_palmas_produccion_hectareas'] ?? 0);
                $totalPalmasProduccion += (int)($areaToSave['numero_palmas_produccion'] ?? 0);
            } else if ($areaToSave['estado'] === 'desarrollo') {
                $totalHaDesarrollo += (float)($areaToSave['area_palmas_desarrollo_hectareas'] ?? 0);
                $totalPalmasDesarrollo += (int)($areaToSave['numero_palmas_desarrollo'] ?? 0);
            }

            // Suma de palmas de Reclasificación / Underplanting (Ordin Plantis)
            if ($areaToSave['aplica_orden_plantis']) {
                $plantasPlantis = (int)($areaToSave['numero_plantas_orden_plantis'] ?? 0);
                
                // Evaluamos directamente la variable limpia para evitar errores de typos
                if ($areaToSave['estado_oren_plantis'] === 'produccion') {
                    $totalPalmasProduccion += $plantasPlantis;
                } else if ($areaToSave['estado_oren_plantis'] === 'desarrollo') {
                    $totalPalmasDesarrollo += $plantasPlantis;
                }
            }

            // Guardar registro individual de área vinculado al lote
            \App\Models\Area::create($areaToSave);
        }

        // 5. 🎯 ACTUALIZACIÓN DE TOTALES EN LA TABLA LOTES
        $lote = \App\Models\Lote::findOrFail($loteId);
        $lote->update([
            'ha_produccion_total'     => $totalHaProduccion,
            'ha_desarrollo_total'     => $totalHaDesarrollo,
            'palmas_produccion_total' => $totalPalmasProduccion,
            'palmas_desarrollo_total' => $totalPalmasDesarrollo,
        ]);

        // 6. ACTUALIZACIÓN DE LA VISITA PARA TOTALES DE LA FINCA GLOBAL
        $visita = \App\Models\Visita::findOrFail($visitaId);
        
        // Suma total absoluta de palmas en el lote completo (Producción + Desarrollo + sus respectivas Órdenes Plantis)
        $granTotalPalmasFinca = $totalPalmasProduccion + $totalPalmasDesarrollo;

        $visita->update([
            'area_total_finca_hectareas' => $lote->area_total, 
            'numero_palmas_total_finca'  => $granTotalPalmasFinca, 
            'ciclos_cosecha_total'       => $request->input('ciclos_cosecha_total') ?? $lote->ciclos_cosecha, 
            'produccion_total'           => $request->input('produccion_total') ?? $lote->produccion_mensual, 
        ]);

        DB::commit();

        return redirect()->route('fertilizaciones.create', [
            'visita_id' => $visitaId,
            'lote_id'   => $loteId
        ])->with('success', '✅ Áreas procesadas con éxito y totales acumulados de forma estricta.');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("Error en AreaController@store: " . $e->getMessage());
        return redirect()->back()->with('error', 'Error al procesar las áreas: ' . $e->getMessage())->withInput();
    }
} /**
     * Muestra el formulario para editar un área específica.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $area = Area::findOrFail($id);
        $visita = $area->visita; // Obtener la visita relacionada

        return view('areas.edit', compact('area', 'visita'));
    }

    public function update(Request $request, Area $area)
    {
        $request->validate([
            'material' => 'required',
            'estado' => 'required',
            'anio_siembra' => 'nullable|numeric',
        ]);

        $area->update($request->all());

        return redirect()
            ->route('visitas.show', $area->visita_id)
            ->with('success', 'Área actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

public function syncOfflineData(Request $request)
{
    $submissions = $request->input('submissions', []);
    $results = [];

    Log::info('📥 Sincronización Áreas OFFLINE', [
        'total' => count($submissions)
    ]);

    foreach ($submissions as $index => $data) {
        try {
            // 🔒 Validación CON lote_id
            $validator = Validator::make($data, [
                'visita_id' => 'required|exists:visitas,id',
                'lote_id' => 'nullable|exists:lotes,id', // 🔥 AGREGADO
                'local_id'  => 'required|string|max:36',

                'variedad' => 'required|string',
                'material' => 'required|string',
                'estado'   => 'required|in:desarrollo,produccion',

                'anio_siembra' => ['required', 'regex:/^\d{4}$/'],

                'area' => 'nullable|numeric|min:0',
                'area_total_finca_hectareas' => 'nullable|numeric|min:0',
                'numero_palmas_total_finca' => 'nullable|integer|min:0',

                'area_palmas_desarrollo_hectareas' => 'nullable|numeric|min:0',
                'numero_palmas_desarrollo' => 'nullable|integer|min:0',

                'area_palmas_produccion_hectareas' => 'nullable|numeric|min:0',
                'numero_palmas_produccion' => 'nullable|integer|min:0',

                'ciclos_cosecha' => 'nullable|integer|min:0',
                'produccion_toneladas_por_mes' => 'nullable|numeric|min:0',

                'aplica_orden_plantis' => 'required|boolean',
                'orden_plantis_numero' => 'nullable|integer|min:0',
                'numero_plantas_orden_plantis' => 'nullable|integer|min:0',
                'estado_orden_plantis' => 'nullable|in:desarrollo,produccion',
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Error validación Área', [
                    'local_id' => $data['local_id'],
                    'errors' => $validator->errors()->toArray()
                ]);

                $results[] = [
                    'id' => $data['local_id'],
                    'success' => false,
                    'errors' => $validator->errors()->all()
                ];
                continue;
            }

            $validated = $validator->validated();

            // 🔥 Si no viene lote_id, intentar obtenerlo de la visita
            if (empty($validated['lote_id']) && !empty($validated['visita_id'])) {
                $visita = Visita::with('lote')->find($validated['visita_id']);
                if ($visita && $visita->lote) {
                    $validated['lote_id'] = $visita->lote->id;
                    Log::info('🔍 lote_id obtenido de la visita:', ['lote_id' => $validated['lote_id']]);
                }
            }

            // Limpieza si no aplica orden plantis
            if (!$validated['aplica_orden_plantis']) {
                $validated['orden_plantis_numero'] = null;
                $validated['numero_plantas_orden_plantis'] = null;
                $validated['estado_orden_plantis'] = null;
            }

            // 💾 GUARDADO REAL CON lote_id
            $area = Area::updateOrCreate(
                ['local_id' => $validated['local_id']],
                $validated
            );

            Log::info('✅ Área guardada', [
                'id' => $area->id,
                'local_id' => $area->local_id,
                'lote_id' => $area->lote_id // 🔥 VERIFICAR QUE SE GUARDA
            ]);

            // Actualizar visita
            $visita = Visita::find($validated['visita_id']);
            if ($visita && $visita->estado === 'pendiente') {
                $visita->update(['estado' => 'en_ejecucion']);
            }

            $results[] = [
                'id' => $validated['local_id'],
                'success' => true,
                'area_id' => $area->id,
                'lote_id' => $area->lote_id // 🔥 DEVOLVER PARA CONFIRMAR
            ];

        } catch (\Throwable $e) {
            Log::error('🔥 Error guardando Área', [
                'local_id' => $data['local_id'] ?? null,
                'error' => $e->getMessage()
            ]);

            $results[] = [
                'id' => $data['local_id'] ?? null,
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    return response()->json([
        'success' => true,
        'results' => $results
    ]);
}

    // controllador offline
     

    


}
