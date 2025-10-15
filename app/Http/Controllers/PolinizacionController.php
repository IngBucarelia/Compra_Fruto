<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use App\Models\Polinizacion;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PolinizacionController extends Controller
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
         $lote_id = $request->query('lote_id'); 
         $lote = \App\Models\Lote::findOrFail($lote_id);
        $visita = \App\Models\Visita::with(['proveedor', 'area', 'fertilizaciones.fertilizantes'])->findOrFail($visita_id);
        return view('polinizaciones.create', compact('visita','lote'));
    }



   public function store(Request $request)
    {
        $data = $request->validate([
            'visita_id' => 'required|exists:visitas,id',
            'lote_id' => 'required|exists:lotes,id',
            'fecha' => 'required|date',
            'n_pases' => 'required|integer',
            'ciclos_ronda' => 'required|integer',
            'ana' => 'required|string',
            'tipo_ana' => 'required|in:solido,liquido',
            'nombre_ana' =>'nullable|string',
            'talco' => 'required|string',
        ]);

        Polinizacion::create($data);

        // Redirigir a Sanidad
        return redirect()->route('sanidades.create', ['visita_id' => $data['visita_id'],
            'lote_id'   => $data['lote_id']])
            ->with('success', '✅ Polinización registrada. Continúa con el registro de sanidad.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Polinizacion $polinizacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
        public function edit($id)
        {
            $polinizacion = Polinizacion::findOrFail($id);
            $visita = Visita::with(['area', 'fertilizaciones.fertilizantes'])->findOrFail($polinizacion->visita_id);

            return view('polinizaciones.edit', compact('polinizacion', 'visita'));
        }

        public function update(Request $request, $id)
        {
            $polinizacion = Polinizacion::findOrFail($id);

            $data = $request->validate([
                'fecha'         => 'required|date',
                'n_pases'       => 'required|integer',
                'ciclos_ronda'  => 'required|integer',
                'ana'           => 'required|numeric',
                'tipo_ana'      => 'required|in:solido,liquido',
                'talco'         => 'required|numeric',
            ]);

            $polinizacion->update($data);

            return redirect()->route('visitas.show', $polinizacion->visita_id)
                ->with('success', '✅ Polinización actualizada correctamente.');
        }

        public function destroy($id)
        {
            $polinizacion = Polinizacion::findOrFail($id);
            $visita_id = $polinizacion->visita_id;
            $polinizacion->delete();

            return redirect()->route('polinizaciones.create', ['visita_id' => $visita_id])
                ->with('success', '❌ Polinización eliminada correctamente.');
        }
        // controllador offline
         


    public function syncOffline(Request $request)
    {
        $data = $request->json()->all();
        Log::info('📥 Datos recibidos para sincronizar Polinización:', $data);

        try {
            // ✅ Validación completa
            $validator = Validator::make($data, [
                'visita_id' => 'required|integer|exists:visitas,id',
                'lote_id' => 'nullable|integer|exists:lotes,id',
                'fecha' => 'required|date',
                'n_pases' => 'required|integer|min:0',
                'ciclos_ronda' => 'required|integer|min:0',
                'ana' => 'required|numeric|min:0',
                'tipo_ana' => 'nullable|string',
                'nombre_ana' => 'nullable|string', // ✅ Nullable para evitar error
                'talco' => 'required|numeric|min:0'
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Error validación Polinización:', $validator->errors()->toArray());
                return response()->json([
                    'message' => 'Error de validación.',
                    'errors' => $validator->errors()->toArray()
                ], 422);
            }

            $validated = $validator->validated();

            // ✅ Asignar valores por defecto
            $validated['tipo_ana'] = $validated['tipo_ana'] ?? 'solido';
            $validated['nombre_ana'] = $validated['nombre_ana'] ?? 'Sin especificar';

            // ✅ Buscar o crear
            $polinizacion = Polinizacion::where('visita_id', $validated['visita_id'])->first();

            if (!$polinizacion) {
                $polinizacion = new Polinizacion();
                $polinizacion->visita_id = $validated['visita_id'];
                Log::info('✅ Nueva polinización creada');
            } else {
                Log::info('🔄 Actualizando polinización existente');
            }

            // ✅ Asignar todos los campos
            $polinizacion->lote_id = $validated['lote_id'] ?? null;
            $polinizacion->fecha = $validated['fecha'];
            $polinizacion->n_pases = $validated['n_pases'];
            $polinizacion->ciclos_ronda = $validated['ciclos_ronda'];
            $polinizacion->ana = $validated['ana'];
            $polinizacion->tipo_ana = $validated['tipo_ana'];
            $polinizacion->nombre_ana = $validated['nombre_ana'];
            $polinizacion->talco = $validated['talco'];
            $polinizacion->save();

            Log::info('✅ Polinización sincronizada con éxito.', [
                'visita_id' => $validated['visita_id'],
                'lote_id' => $polinizacion->lote_id
            ]);

            return response()->json([
                'message' => 'Polinización sincronizada con éxito.',
                'id' => $polinizacion->id
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error("❌ Error de validación al sincronizar Polinización: " . $e->getMessage(), [
                'errors' => $e->errors(),
                'data' => $data
            ]);
            return response()->json([
                'message' => 'Error de validación.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error("❌ Error al sincronizar Polinización: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $data
            ]);

            return response()->json([
                'message' => 'Error interno del servidor al sincronizar Polinización.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
