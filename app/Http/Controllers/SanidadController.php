<?php

namespace App\Http\Controllers;

use App\Models\Sanidad;
use App\Models\Visita;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\SanidadEnfermedad;
use App\Models\SanidadPlaga;
use App\Models\TrampaPalmarum;

class SanidadController extends Controller
{
    /**
     * Formulario para crear sanidad en una visita
     */
    public function create(Request $request)
{
    $visita_id = $request->query('visita_id');
    $lote_id = $request->query('lote_id'); 
    
    // 1. Buscamos el lote (ya lo haces bien aquí)
    $lote = \App\Models\Lote::findOrFail($lote_id);

    // 2. Quitamos 'lote' del bloque with para evitar que rompa
    $visita = Visita::with([
        'area',
        'fertilizaciones.fertilizantes',
        'polinizaciones',
        'sanidades.enfermedades',
        'sanidades.plagas',
        'sanidades.trampas'
    ])->findOrFail($visita_id);

    // 3. Pasamos tanto la $visita como el $lote a la vista sanidades.create
    return view('sanidades.create', compact('visita', 'lote'));
}

    /**
     * Guardar una nueva sanidad con enfermedades, plagas y trampas
     */
    public function store(Request $request)
{
    // 1. Validamos usando una sintaxis limpia y directa
    $request->validate([
        'visita_id' => 'required|exists:visitas,id',
        'lote_id' => 'required|exists:lotes,id',
        'otros' => 'nullable|string|max:255',
        'observaciones' => 'nullable|string|max:1000',
        'ciclos_lectura_enfermedades' => 'nullable|string|max:255',
        'ciclos_lectura_plagas' => 'nullable|string|max:255',

        'enfermedades' => 'nullable|array',
        'enfermedades.*.nombre' => 'required|string|max:255',
        'enfermedades.*.estado' => 'nullable|string|max:255',

        'plagas' => 'nullable|array',
        'plagas.*.nombre' => 'required|string|max:255',
        'plagas.*.estado' => 'nullable|string|max:255',
        'plagas.*.instar'  => 'nullable|string|max:255',

        'trampas' => 'nullable|array',
        'trampas.*.ciclos' => 'nullable|string|max:255',
        'trampas.*.machos' => 'nullable|integer|min:0',
        'trampas.*.hembras' => 'nullable|integer|min:0',
    ]);

    DB::beginTransaction();
    try {
        // 2. Construimos el registro extrayendo los datos directamente del request
        $sanidad = \App\Models\Sanidad::create([
            'visita_id'                   => $request->input('visita_id'),
            'lote_id'                     => $request->input('lote_id'), // Asegurado al 100%
            'otros'                       => $request->input('otros'),
            'observaciones'               => $request->input('observaciones'),
            'censo_enfermedades'          => $request->has('censo_enfermedades'), // Evalúa directo del formulario
            'ciclos_lectura_enfermedades' => $request->input('ciclos_lectura_enfermedades'),
            'ciclos_lectura_plagas'       => $request->input('ciclos_lectura_plagas'),
        ]);

        // 3. Procesamos Enfermedades
        if ($request->has('enfermedades') && is_array($request->input('enfermedades'))) {
            foreach ($request->input('enfermedades') as $enf) {
                $sanidad->enfermedades()->create([
                    'nombre_enfermedad' => $enf['nombre'],
                    'estado'            => $enf['estado'] ?? null,
                ]);
            }
        }

        // 4. Procesamos Plagas
        if ($request->has('plagas') && is_array($request->input('plagas'))) {
            foreach ($request->input('plagas') as $pla) {
                $sanidad->plagas()->create([
                    'nombre_plaga' => $pla['nombre'],
                    'estado'       => $pla['estado'] ?? null,
                    'instar'       => $pla['instar'] ?? null,
                ]);
            }
        }

        // 5. Procesamos Trampas
        if ($request->has('trampas') && is_array($request->input('trampas'))) {
            foreach ($request->input('trampas') as $trampaData) {
                $sanidad->trampas()->create([
                    'ciclos'             => $trampaData['ciclos'] ?? null,
                    'machos_capturados'  => $trampaData['machos'] ?? null,
                    'hembras_capturadas' => $trampaData['hembras'] ?? null,
                ]);
            }
        }

        // 6. Actualizar estado de la visita si está pendiente
        $visita = \App\Models\Visita::find($request->input('visita_id'));
        if ($visita && $visita->estado === 'pendiente') {
            $visita->estado = 'en_ejecucion';
            $visita->save();
        }

        DB::commit();

        // Redireccionamos enviando limpiamente ambos parámetros por URL
        return redirect()->route('suelos.create', [
            'visita_id' => $request->input('visita_id'),
            'lote_id'   => $request->input('lote_id')
        ])->with('success', '✅ Registro de sanidad guardado correctamente.');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("Error al guardar sanidad: " . $e->getMessage());
        
        return redirect()->back()
            ->with('error', 'Ocurrió un error al guardar la sanidad: ' . $e->getMessage())
            ->withInput();
    }
}
    /**
     * Eliminar sanidad
     */
    public function destroy($id)
    {
        $sanidad = Sanidad::findOrFail($id);
        $visita_id = $sanidad->visita_id;
        $sanidad->delete();

        return redirect()->route('sanidades.create', ['visita_id' => $visita_id])
            ->with('success', 'Sanidad eliminada correctamente.');
    }

    /**
     * Formulario de edición
     */
    public function edit($id)
    {
        $sanidad = Sanidad::with(['enfermedades', 'plagas', 'trampas'])->findOrFail($id);
        $visita = $sanidad->visita;

        return view('sanidades.edit', compact('sanidad', 'visita'));
    }

    /**
     * Actualizar sanidad con relaciones
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'visita_id' => 'required|exists:visitas,id',
            'otros' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string|max:1000',
            'censo_enfermedades' => 'nullable|boolean',
            'ciclos_lectura_enfermedades' => 'nullable|string|max:255',
            'ciclos_lectura_plagas' => 'nullable|string|max:255',

            'enfermedades' => 'nullable|array',
            'enfermedades.*.nombre' => 'required|string|max:255',
            'enfermedades.*.estado' => 'nullable|string|max:255',

            'plagas' => 'nullable|array',
            'plagas.*.nombre' => 'required|string|max:255',
            'plagas.*.estado' => 'nullable|string|max:255',

            'trampas' => 'nullable|array',
            'trampas.*.ciclos' => 'nullable|string|max:255',
            'trampas.*.machos' => 'nullable|integer|min:0',
            'trampas.*.hembras' => 'nullable|integer|min:0',
        ]);

        $data['censo_enfermedades'] = $request->has('censo_enfermedades');

        DB::transaction(function () use ($data, $id) {
            $sanidad = Sanidad::findOrFail($id);
            $sanidad->update($data);

            $sanidad->enfermedades()->delete();
            $sanidad->plagas()->delete();
            $sanidad->trampas()->delete();

            if (!empty($data['enfermedades'])) {
                foreach ($data['enfermedades'] as $enf) {
                    $sanidad->enfermedades()->create([
                        'nombre_enfermedad' => $enf['nombre'],
                        'estado' => $enf['estado'] ?? null,
                    ]);
                }
            }

            if (!empty($data['plagas'])) {
                foreach ($data['plagas'] as $pla) {
                    $sanidad->plagas()->create([
                        'nombre_plaga' => $pla['nombre'],
                        'estado' => $pla['estado'] ?? null,
                    ]);
                }
            }

            if (!empty($data['trampas'])) {
                foreach ($data['trampas'] as $trampa) {
                    $sanidad->trampas()->create([
                        'ciclos' => $trampa['ciclos'] ?? null,
                        'machos_capturados' => $trampa['machos'] ?? null,
                        'hembras_capturadas' => $trampa['hembras'] ?? null,
                    ]);
                }
            }
        });

        return redirect()->route('suelos.create', ['visita_id' => $data['visita_id']])
            ->with('success', '✅ Sanidad actualizada correctamente.');
}


    /**
     * Sincronización offline → online
     */
   public function syncOffline(Request $request)
{
    $data = $request->json()->all();
    Log::info('📥 Datos recibidos para sincronizar Sanidad:', $data);

    try {
        // 🔥 Agregar lote_id a la validación como nullable
        $validator = Validator::make($data, [
            'local_id' => 'required|string',
            'visita_id' => 'required|integer|exists:visitas,id',
            'lote_id' => 'nullable|integer|exists:lotes,id', // 🔥 Agregar esta línea
            'otros' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
            'censo_enfermedades' => 'nullable|boolean',
            'ciclos_lectura_enfermedades' => 'nullable|string|max:255',
            'ciclos_lectura_plagas' => 'nullable|string|max:255',
            'enfermedades' => 'nullable|array',
            'plagas' => 'nullable|array',
            'trampas' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            Log::warning('❌ Error validación Sanidad:', $validator->errors()->toArray());
            return response()->json([
                'message' => 'Error de validación.',
                'errors' => $validator->errors()->toArray()
            ], 422);
        }

        $validated = $validator->validated();

        DB::beginTransaction();

        // Buscar por local_id o visita_id
        $sanidad = Sanidad::where('local_id', $validated['local_id'])
                          ->orWhere('visita_id', $validated['visita_id'])
                          ->first();

        if (!$sanidad) {
            $sanidad = new Sanidad();
            $sanidad->local_id = $validated['local_id'];
            $sanidad->visita_id = $validated['visita_id'];
            Log::info('✅ Nueva sanidad creada');
        } else {
            Log::info('🔄 Actualizando sanidad existente');
        }

        // 🔥 Asignar lote_id si viene
        if (isset($validated['lote_id'])) {
            $sanidad->lote_id = $validated['lote_id'];
        }

        // Actualizar campos
        $sanidad->otros = $validated['otros'] ?? null;
        $sanidad->observaciones = $validated['observaciones'] ?? null;
        $sanidad->censo_enfermedades = $validated['censo_enfermedades'] ?? false;
        $sanidad->ciclos_lectura_enfermedades = $validated['ciclos_lectura_enfermedades'] ?? null;
        $sanidad->ciclos_lectura_plagas = $validated['ciclos_lectura_plagas'] ?? null;
        $sanidad->save();

        // Eliminar relaciones antiguas
        SanidadEnfermedad::where('sanidad_id', $sanidad->id)->delete();
        SanidadPlaga::where('sanidad_id', $sanidad->id)->delete();
        TrampaPalmarum::where('sanidad_id', $sanidad->id)->delete();

        // Crear enfermedades
        foreach ($validated['enfermedades'] ?? [] as $enf) {
            if (!empty($enf['nombre'])) {
                SanidadEnfermedad::create([
                    'sanidad_id' => $sanidad->id,
                    'nombre_enfermedad' => $enf['nombre'],
                    'estado' => $enf['estado'] ?? null
                ]);
            }
        }

        // Crear plagas
        foreach ($validated['plagas'] ?? [] as $pla) {
            if (!empty($pla['nombre'])) {
                SanidadPlaga::create([
                    'sanidad_id' => $sanidad->id,
                    'nombre_plaga' => $pla['nombre'],
                    'estado' => $pla['estado'] ?? null,
                    'instar' => $pla['instar'] ?? null
                ]);
            }
        }

        // Crear trampas
        foreach ($validated['trampas'] ?? [] as $trampa) {
            TrampaPalmarum::create([
                'sanidad_id' => $sanidad->id,
                'ciclos' => $trampa['ciclos'] ?? null,
                'machos_capturados' => $trampa['machos'] ?? 0,
                'hembras_capturadas' => $trampa['hembras'] ?? 0
            ]);
        }

        DB::commit();

        Log::info('✅ Sanidad sincronizada correctamente.', [
            'visita_id' => $validated['visita_id'],
            'local_id' => $validated['local_id'],
            'lote_id' => $sanidad->lote_id ?? null
        ]);

        return response()->json([
            'message' => 'Sanidad sincronizada con éxito',
            'local_id' => $validated['local_id'],
            'id' => $sanidad->id
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("❌ Error al sincronizar Sanidad: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'data' => $data
        ]);

        return response()->json([
            'message' => 'Error interno al sincronizar Sanidad',
            'error' => $e->getMessage()
        ], 500);
    }
}

}
