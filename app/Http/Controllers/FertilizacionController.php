<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log; // Para registrar errores

use App\Models\Fertilizacion;
use App\Models\FertilizanteFertilizacion; 
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator; 


class FertilizacionController extends Controller
{
    public function create(Request $request)
        {
            $visita_id = $request->query('visita_id');
            $lote_id = $request->query('lote_id'); 
            
            // Asegúrate de cargar las relaciones anidadas correctamente para la vista
            $visita = Visita::with([
                'proveedor',
                'plantacion',
                'areas', // Para mostrar la información del área
                'fertilizaciones.fertilizantes' // Para mostrar los fertilizantes registrados
            ])->findOrFail($visita_id);

            $lote = \App\Models\Lote::findOrFail($lote_id);

            return view('fertilizaciones.create', compact('visita','lote'));
        }

        public function store(Request $request)
{
    // 1. Agregamos 'lote_id' a las reglas para que Laravel lo procese en $data
    $data = $request->validate([
        'visita_id' => 'required|exists:visitas,id',
        'lote_id' => 'required|exists:lotes,id', // 👈 ¡CLAVE! Ahora sí se mantendrá en $data
        'fecha_fertilizacion' => 'required|date',
        'fertilizantes' => 'required|array|min:1',
        'fertilizantes.*.nombre' => 'required|string|max:255',
        'fertilizantes.*.otro_fertilizante' => 'nullable|string|max:255|required_if:fertilizantes.*.nombre,otro',
        'fertilizantes.*.cantidad' => 'required|numeric|min:0',
        'fertilizantes.*.fecha_aplicacion' => 'required|date',
        'fertilizantes.*.unidad_medida' => 'required|string',
    ], [
        'fertilizantes.*.nombre.required' => 'El nombre del fertilizante es obligatorio para cada entrada.',
        'fertilizantes.*.otro_fertilizante.required_if' => 'Debe especificar el nombre del fertilizante cuando selecciona "Otro".',
        'fertilizantes.*.cantidad.required' => 'La cantidad del fertilizante es obligatoria para cada entrada.',
        'fertilizantes.*.cantidad.numeric' => 'La cantidad debe ser un número.',
        'fertilizantes.*.cantidad.min' => 'La cantidad debe ser al menos :min.',
        'fertilizantes.*.fecha_aplicacion.required' => 'La fecha de aplicación es obligatoria para cada fertilizante.',
        'fertilizantes.*.fecha_aplicacion.date' => 'La fecha de aplicación debe ser una fecha válida.',
        'fertilizantes.*.unidad_medida.required' => 'La unidad de medida es obligatoria para cada fertilizante.',
    ]);

    DB::beginTransaction();
    try {
        // Ahora $data['lote_id'] funciona perfectamente porque fue validado
        $fertilizacion = Fertilizacion::create([
            'visita_id' => $data['visita_id'],
            'lote_id' => $data['lote_id'],
            'fecha_fertilizacion' => $data['fecha_fertilizacion'],
        ]);

        foreach ($data['fertilizantes'] as $fertil) {
            $nombreFertilizante = ($fertil['nombre'] === 'otro' && !empty($fertil['otro_fertilizante'])) 
                ? $fertil['otro_fertilizante'] 
                : $fertil['nombre'];

            $fertilizacion->fertilizantes()->create([
                'fertilizante' => $nombreFertilizante,
                'cantidad' => $fertil['cantidad'],
                'fecha_aplicacion' => $fertil['fecha_aplicacion'],
                'unidad_medida' => $fertil['unidad_medida'],
            ]);
        }

        // Actualizar estado de la visita si es necesario
        $visita = Visita::find($data['visita_id']);
        if ($visita && $visita->estado === 'pendiente') {
            $visita->estado = 'en_ejecucion';
            $visita->save();
        }

        DB::commit();

        // 2. Pasamos también el 'lote_id' al siguiente paso (Polinizaciones)
        return redirect()->route('polinizaciones.create', [
            'visita_id' => $data['visita_id'],
            'lote_id'   => $data['lote_id'] // 👈 ¡CLAVE! Para que no se pierda el hilo en la siguiente vista
        ])->with('success', '✅ Fertilización registrada exitosamente. Continúa con la polinización.');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("Error al guardar fertilización: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString(), 
            'request' => $request->all()
        ]);
        
        return redirect()->back()
            ->with('error', 'Ocurrió un error al guardar la fertilización: ' . $e->getMessage())
            ->withInput();
    }
}

        public function edit($id)
        {
            $fertilizacion = Fertilizacion::with('fertilizantes')->findOrFail($id);
            $visita = $fertilizacion->visita;

            return view('fertilizaciones.edit', compact('fertilizacion', 'visita'));
        }

        public function update(Request $request, $id)
        {
            $data = $request->validate([
                'fecha_fertilizacion' => 'required|date',
                'fertilizantes' => 'required|array',
                'fertilizantes.*.nombre' => 'required|string',
                'fertilizantes.*.cantidad' => 'required|numeric|min:0',
            ]);
            foreach ($request->fertilizantes as $fert) {
                $nombre = $fert['nombre'] === 'otro'
                    ? $fert['otro_nombre']
                    : $fert['nombre'];
            
                $fertilizacion->fertilizantes()->updateOrCreate(
                    ['id' => $fert['id'] ?? null],
                    [
                        'fertilizante' => $nombre,
                        'cantidad' => $fert['cantidad']
                    ]
                );
            }

            $fertilizacion = Fertilizacion::findOrFail($id);
            $fertilizacion->update([
                'fecha_fertilizacion' => $data['fecha_fertilizacion']
            ]);

            // Eliminar anteriores
            $fertilizacion->fertilizantes()->delete();

            // Insertar nuevos
            foreach ($data['fertilizantes'] as $fertilizante) {
                $fertilizacion->fertilizantes()->create([
                    'fertilizante' => $fertilizante['nombre'],
                    'cantidad' => $fertilizante['cantidad'],
                ]);
            }

            return redirect()->route('fertilizaciones.create', ['visita_id' => $fertilizacion->visita_id])
                ->with('success', 'Fertilización actualizada correctamente.');
        }

        public function destroy($id)
    {
        $fertilizacion = Fertilizacion::findOrFail($id);
        $visitaId = $fertilizacion->visita_id;

        $fertilizacion->fertilizantes()->delete();
        $fertilizacion->delete();

        return redirect()->route('fertilizaciones.create', ['visita_id' => $visitaId])
            ->with('success', 'Fertilización eliminada.');
    }

        // controllador offline 


     public function syncOffline(Request $request)
    {
        $data = $request->json()->all();
        Log::info('📥 Datos recibidos para sincronizar Fertilización:', $data);

        try {
            // 🔥 Validación - SIN lote_id porque es opcional en tu modelo
            $validator = Validator::make($data, [
                'visita_id' => 'required|integer|exists:visitas,id',
                'fecha_fertilizacion' => 'required|date',
                'fertilizantes' => 'required|array',
                'fertilizantes.*.nombre' => 'required|string',
                'fertilizantes.*.cantidad' => 'required|numeric|min:0',
                'fertilizantes.*.unidad_medida' => 'nullable|string',
                'fertilizantes.*.fecha_aplicacion' => 'nullable|date'
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Error validación Fertilización:', $validator->errors()->toArray());
                return response()->json([
                    'message' => 'Error de validación.',
                    'errors' => $validator->errors()->toArray()
                ], 422);
            }

            $validated = $validator->validated();

            // Extraer fertilizantes
            $fertilizantesDetalles = $validated['fertilizantes'];
            unset($validated['fertilizantes']);

            // 🔥 Buscar o crear fertilización
            $fertilizacion = Fertilizacion::where('visita_id', $validated['visita_id'])
                                          ->where('fecha_fertilizacion', $validated['fecha_fertilizacion'])
                                          ->first();

            if (!$fertilizacion) {
                $fertilizacion = new Fertilizacion();
                $fertilizacion->visita_id = $validated['visita_id'];
                $fertilizacion->fecha_fertilizacion = $validated['fecha_fertilizacion'];
                // 🔥 Si hay lote_id en los datos, asignarlo
                if (isset($data['lote_id'])) {
                    $fertilizacion->lote_id = $data['lote_id'];
                }
                $fertilizacion->save();
                Log::info('✅ Nueva fertilización creada:', ['id' => $fertilizacion->id]);
            } else {
                Log::info('🔄 Actualizando fertilización existente:', ['id' => $fertilizacion->id]);
            }

            // 🔥 Eliminar detalles antiguos
            FertilizanteFertilizacion::where('fertilizacion_id', $fertilizacion->id)->delete();

            // 🔥 Crear nuevos detalles
            foreach ($fertilizantesDetalles as $detalle) {
                FertilizanteFertilizacion::create([
                    'fertilizacion_id' => $fertilizacion->id,
                    'fertilizante' => $detalle['nombre'],
                    'cantidad' => $detalle['cantidad'],
                    'unidad_medida' => $detalle['unidad_medida'] ?? null,
                    'fecha_aplicacion' => $detalle['fecha_aplicacion'] ?? null
                ]);
            }

            Log::info('✅ Fertilización sincronizada con éxito.', [
                'visita_id' => $validated['visita_id'],
                'detalles' => count($fertilizantesDetalles)
            ]);

            return response()->json([
                'message' => 'Fertilización y detalles sincronizados con éxito.',
                'id' => $fertilizacion->id
            ]);

        } catch (\Exception $e) {
            Log::error("❌ Error al sincronizar Fertilización: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $data
            ]);

            return response()->json([
                'message' => 'Error interno del servidor al sincronizar Fertilización.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
