<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CierreVisita;
use App\Models\Visita;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Validator;


class CierreVisitaController extends Controller
{
     public function create(Request $request, int $visita_id) // ✅ Inyectamos Request para leer el lote_id
{
    // Capturamos el lote_id que viaja por la URL (?lote_id=X)
    $loteId = $request->query('lote_id');

    $visita = Visita::with([
        'proveedor',
        'plantacion',
        'areas', 
        'fertilizaciones.detalles', 
        'polinizaciones',
        'sanidad',
        'suelo',
        'laboresCultivo', 
        'evaluacionCosechaCampo', 
        'cierreVisita' 
    ])->findOrFail($visita_id);

    // Si ya existe un cierre para esta visita, redirigir
    $cierreVisitaExistente = CierreVisita::where('visita_id', $visita_id)->first();
    if ($cierreVisitaExistente) {
         return redirect()->route('visitas.show', $visita->id)
             ->with('info', '⚠️ Esta visita ya fue finalizada anteriormente.');
    }

    // Pasamos tanto la visita, el cierre existente, como el loteId que arrastramos
    return view('cierre_visitas.create', compact('visita', 'cierreVisitaExistente', 'loteId'));
}


   public function store(Request $request)
{
    try {
        $request->validate([
            'visita_id'     => 'required|exists:visitas,id',
            'estado_visita' => 'required|in:finalizada,pendiente,cancelado',
            'fecha_cierre'  => 'required|date',
        ]);

        /* ====================================================
           1. ACTUALIZAR ESTADO DE LA VISITA
        ==================================================== */
        $visita = Visita::find($request->visita_id);
        if ($visita) {
            $visita->estado = $request->estado_visita;
            $visita->save();
        }

        /* ====================================================
           2. CREAR INSTANCIA DE CIERRE DE VISITA
        ==================================================== */
        $cierre = new CierreVisita();
        
        $cierre->visita_id             = $request->visita_id;
        $cierre->lote_id               = $request->lote_id;
        $cierre->fecha_cierre          = $request->fecha_cierre;
        $cierre->estado_visita         = $request->estado_visita;
        $cierre->observaciones_finales = $request->observaciones_finales;
        $cierre->recomendaciones       = $request->recomendaciones;

        /* ====================================================
           3. GUARDAR FIRMAS DIRECTAS EN BASE64
        ==================================================== */
        // Se toma el string puro que envía el Canvas ("data:image/png;base64,...")
        $cierre->firma_responsable = $request->firma_responsable ?? null;
        $cierre->firma_recibe      = $request->firma_recibe ?? null;
        $cierre->firma_testigo     = $request->firma_testigo ?? null;

        /* ====================================================
           4. GALERÍA DE IMÁGENES (ARRAY DE BASE64)
        ==================================================== */
        $arregloEvidencias = [];

        if ($request->has('imagenes') && is_array($request->imagenes)) {
            foreach ($request->imagenes as $item) {
                
                $base64Data = $item['base64'] ?? null;
                $descripcionTexto = $item['descripcion'] ?? '';

                if ($base64Data) {
                    // Guardamos el string Base64 tal cual en el array
                    $arregloEvidencias[] = [
                        'base64'      => $base64Data, // 👈 Guarda el string data:image/...
                        'descripcion' => $descripcionTexto
                    ];
                }
            }
        }

        // Se asigna el arreglo directamente (se guarda como JSON en la BD)
        $cierre->imagenes = $arregloEvidencias;

        // 5. Guardar en Base de Datos
        $cierre->save();

        return response()->json([
            'success' => true,
            'message' => '¡Cierre de visita y firmas en Base64 guardados con éxito!',
            'data'    => $cierre
        ], 200);

    } catch (\Exception $e) {
        Log::error("Error al cerrar visita: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Ocurrió un error al procesar el cierre: ' . $e->getMessage()
        ], 500);
    }
}

private function guardarImagenBase64($base64String, $carpeta)
{
    if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $type)) {
        $data = substr($base64String, strpos($base64String, ',') + 1);
        $type = strtolower($type[1]); // jpg, png, etc.
        $data = base64_decode($data);

        if ($data === false) {
            return null;
        }

        $nombreArchivo = $carpeta . '_' . uniqid() . '.' . $type;
        
        // Guarda en storage/app/public/{carpeta}/
        Storage::disk('public')->put($carpeta . '/' . $nombreArchivo, $data);

        return 'storage/' . $carpeta . '/' . $nombreArchivo;
    }

    return null;
}

     public function syncOffline(Request $request)
    {
        Log::info('📥 Datos recibidos para sincronizar cierre de visita:', $request->all());

        try {
            $validator = Validator::make($request->all(), [
                'visita_id' => 'required|integer|exists:visitas,id',
                'fecha_cierre' => 'nullable|date',
                'estado_visita' => 'nullable|string|in:completado,pendiente,cancelado,finalizada',
                'observaciones_finales' => 'nullable|string',
                'recomendaciones' => 'nullable|string',
                'firma_responsable' => 'nullable|string',
                'firma_recibe' => 'nullable|string',
                'firma_testigo' => 'nullable|string',
                'imagenes' => 'nullable|array',
                'imagenes.*' => 'nullable|string',
                'finalizada_en' => 'nullable|date'
            ]);

            if ($validator->fails()) {
                Log::error('❌ Error validación cierre de visita:', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors()->toArray()
                ], 422);
            }

            $validated = $validator->validated();

            // 🔥 ASIGNAR VALORES POR DEFECTO
            $validated['fecha_cierre'] = $validated['fecha_cierre'] ?? now();
            $validated['estado_visita'] = $validated['estado_visita'] ?? 'finalizada';

            // 🔥 PROCESAR IMÁGENES - Convertir array a JSON
            if (!empty($validated['imagenes'])) {
                $validated['imagenes'] = json_encode($validated['imagenes']);
            } else {
                $validated['imagenes'] = null;
            }

            // Buscar si ya existe
            $cierre = CierreVisita::where('visita_id', $validated['visita_id'])->first();

            if (!$cierre) {
                $cierre = new CierreVisita();
                $cierre->visita_id = $validated['visita_id'];
                Log::info('✅ Nuevo cierre de visita creado');
            } else {
                Log::info('🔄 Actualizando cierre de visita existente');
            }

            // Asignar todos los campos
            $cierre->fecha_cierre = $validated['fecha_cierre'];
            $cierre->estado_visita = $validated['estado_visita'];
            $cierre->observaciones_finales = $validated['observaciones_finales'] ?? null;
            $cierre->recomendaciones = $validated['recomendaciones'] ?? null;
            $cierre->firma_responsable = $validated['firma_responsable'] ?? null;
            $cierre->firma_recibe = $validated['firma_recibe'] ?? null;
            $cierre->firma_testigo = $validated['firma_testigo'] ?? null;
            $cierre->imagenes = $validated['imagenes'] ?? null;
            $cierre->finalizada_en = $validated['finalizada_en'] ?? now();
            $cierre->save();

            // 🔥 ACTUALIZAR ESTADO DE LA VISITA
            $visita = Visita::find($validated['visita_id']);
            if ($visita) {
                $visita->estado = 'finalizada';
                $visita->save();
                Log::info('✅ Visita actualizada a finalizada', ['visita_id' => $visita->id]);
            }

            Log::info('✅ Cierre de visita sincronizado exitosamente', ['id' => $cierre->id]);

            return response()->json([
                'success' => true,
                'message' => 'Cierre de visita sincronizado correctamente',
                'data' => $cierre
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Error al sincronizar cierre de visita: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
