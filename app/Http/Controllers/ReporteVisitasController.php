<?php

namespace App\Http\Controllers;

use App\Models\Visita;
use App\Models\Proveedor;
use App\Models\Plantacion;
use App\Models\Lote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ReporteVisitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Visita::with([
                'proveedor:id,proveedor_nombre,nit',
                'plantacion:id,nombre',
                'tecnico:id,name'
            ])
            ->where('estado', '!=', 'eliminado');
            
            // Filtros
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('fecha', 'like', "%{$search}%")
                      ->orWhere('ubicacion', 'like', "%{$search}%")
                      ->orWhere('tipo_visita', 'like', "%{$search}%")
                      ->orWhere('recibio_visita', 'like', "%{$search}%")
                      ->orWhereHas('proveedor', function($q2) use ($search) {
                          $q2->where('proveedor_nombre', 'like', "%{$search}%")
                             ->orWhere('nit', 'like', "%{$search}%");
                      })
                      ->orWhereHas('plantacion', function($q2) use ($search) {
                          $q2->where('nombre', 'like', "%{$search}%");
                      })
                      ->orWhereHas('tecnico', function($q2) use ($search) {
                          $q2->where('name', 'like', "%{$search}%");
                      });
                });
            }
            
            if ($request->filled('estado')) {
                $query->where('estado', $request->estado);
            }
            
            if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
                $query->whereBetween('fecha', [$request->fecha_inicio, $request->fecha_fin]);
            }
            
            $visitas = $query->orderBy('fecha', 'desc')->paginate(15);
            $visitas->appends($request->all());
            
            return view('reportes.visitas', compact('visitas'));
            
        } catch (\Exception $e) {
            Log::error('Error en reporte visitas: ' . $e->getMessage());
            return back()->with('error', 'Error al cargar el reporte: ' . $e->getMessage());
        }
    }

    /**
     * Generar reporte en Excel
     */
    public function generarExcel(Request $request)
    {
        try {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', 300);
            
            $request->validate([
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            ]);

            $fechaInicio = $request->fecha_inicio;
            $fechaFin = $request->fecha_fin;

            // Obtener SOLO los IDs de las visitas
            $visitaIds = Visita::whereBetween('fecha', [$fechaInicio, $fechaFin])
                ->where('estado', '!=', 'eliminado')
                ->orderBy('fecha', 'desc')
                ->pluck('id')
                ->toArray();
            
            $totalVisitas = count($visitaIds);
            
            if ($totalVisitas === 0) {
                return back()->with('error', 'No se encontraron visitas en el rango de fechas seleccionado.');
            }

            // Crear Excel
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // ============================================================
            // ENCABEZADOS
            // ============================================================
            $headers = [
                'A1' => 'FECHA',
                'B1' => 'PROVEEDOR',
                'C1' => 'NIT',
                'D1' => 'PLANTACIÓN',
                'E1' => 'UBICACIÓN',
                'F1' => 'TÉCNICO',
                'G1' => 'TIPO VISITA',
                'H1' => 'RECIBIÓ',
                'I1' => 'ESTADO',
                'J1' => 'LOTE',
                'K1' => 'ÁREA TOTAL (Ha)',
                'L1' => 'PALMAS PROD.',
                'M1' => 'PALMAS DES.',
                'N1' => 'FERTILIZACIÓN',
                'O1' => 'POLINIZACIÓN',
                'P1' => 'SANIDAD - ENFERMEDADES',
                'Q1' => 'SANIDAD - PLAGAS',
                'R1' => 'SUELO',
                'S1' => 'LABORES (%)',
                'T1' => 'EVALUACIÓN COSECHA',
                'U1' => 'OBSERVACIONES',
                'V1' => 'RECOMENDACIONES',
                'W1' => 'CIERRE FECHA',
                'X1' => 'CIERRE ESTADO'
            ];

            foreach ($headers as $cell => $value) {
                $sheet->setCellValue($cell, $value);
            }

            // Estilo encabezados
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A4A2A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '2E7D32']]]
            ];
            $sheet->getStyle('A1:X1')->applyFromArray($headerStyle);
            $sheet->getRowDimension('1')->setRowHeight(25);

            // ============================================================
            // DATOS
            // ============================================================
            $row = 2;
            $chunkSize = 20;
            $chunks = array_chunk($visitaIds, $chunkSize);
            
            foreach ($chunks as $chunkIds) {
                $visitas = Visita::with([
                    'proveedor:id,proveedor_nombre,nit',
                    'plantacion:id,nombre',
                    'tecnico:id,name'
                ])
                ->whereIn('id', $chunkIds)
                ->get();
                
                foreach ($visitas as $visita) {
                    // Obtener datos con consultas específicas
                    $areasData = $this->getAreasData($visita->id);
                    $fertilizacionText = $this->getFertilizacionText($visita->id);
                    $polinizacionText = $this->getPolinizacionText($visita->id);
                    $sanidadData = $this->getSanidadData($visita->id);
                    $sueloData = $this->getSueloData($visita->id);
                    $laboresPromedio = $this->getLaboresPromedio($visita->id);
                    $cosechaText = $this->getCosechaText($visita->id);
                    $cierreData = $this->getCierreData($visita->id);
                    $loteNombre = $this->getLoteNombre($visita->id, $visita->plantacion_id);
                    
                    // Llenar fila
                    $dataRow = [
                        $visita->fecha,
                        $visita->proveedor->proveedor_nombre ?? 'N/A',
                        $visita->proveedor->nit ?? 'N/A',
                        $visita->plantacion->nombre ?? 'N/A',
                        $visita->ubicacion ?? 'N/A',
                        $visita->tecnico->name ?? 'N/A',
                        $visita->tipo_visita ?? 'N/A',
                        $visita->recibio_visita ?? 'N/A',
                        $visita->estado ?? 'N/A',
                        $loteNombre,
                        number_format($areasData['totalHa'], 2),
                        $areasData['palmasProd'],
                        $areasData['palmasDes'],
                        $fertilizacionText,
                        $polinizacionText,
                        $sanidadData['enfermedades'],
                        $sanidadData['plagas'],
                        $sueloData,
                        $laboresPromedio,
                        $cosechaText,
                        $cierreData['observaciones'],
                        $cierreData['recomendaciones'],
                        $cierreData['fecha_cierre'],
                        $cierreData['estado_visita']
                    ];

                    $col = 'A';
                    foreach ($dataRow as $value) {
                        $sheet->setCellValue($col . $row, $value);
                        $col++;
                    }

                    $row++;
                    unset($visita);
                }
                
                unset($visitas);
                gc_collect_cycles();
            }

            // Estilos
            $lastRow = $row - 1;
            if ($lastRow >= 2) {
                $range = 'A2:X' . $lastRow;
                $borderStyle = ['borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]]];
                $sheet->getStyle($range)->applyFromArray($borderStyle);

                for ($i = 2; $i <= $lastRow; $i++) {
                    if ($i % 2 == 0) {
                        $sheet->getStyle('A' . $i . ':X' . $i)->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('F5F9F5');
                    }
                }

                foreach (range('A', 'X') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $sheet->setAutoFilter('A1:X' . $lastRow);
                $sheet->freezePane('A2');
            }

            // Descargar
            if (ob_get_length()) {
                ob_clean();
            }
            
            $writer = new Xlsx($spreadsheet);
            $filename = 'Reporte_Visitas_' . date('Y-m-d') . '.xlsx';
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
            
        } catch (\Exception $e) {
            Log::error('❌ Error en generarExcel: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return back()->with('error', 'Error al generar el Excel: ' . $e->getMessage());
        }
    }

    // ============================================================
    // MÉTODOS AUXILIARES - CORREGIDOS
    // ============================================================

    /**
     * Obtener datos de áreas para una visita
     */
    private function getAreasData($visitaId)
    {
        $totalHa = 0;
        $palmasProd = 0;
        $palmasDes = 0;
        
        $areas = DB::table('areas')
            ->where('visita_id', $visitaId)
            ->select('estado', 'area_palmas_produccion_hectareas', 'numero_palmas_produccion', 
                    'area_palmas_desarrollo_hectareas', 'numero_palmas_desarrollo')
            ->get();
        
        foreach ($areas as $area) {
            if ($area->estado === 'produccion') {
                $totalHa += floatval($area->area_palmas_produccion_hectareas ?? 0);
                $palmasProd += intval($area->numero_palmas_produccion ?? 0);
            } else {
                $totalHa += floatval($area->area_palmas_desarrollo_hectareas ?? 0);
                $palmasDes += intval($area->numero_palmas_desarrollo ?? 0);
            }
        }
        
        return [
            'totalHa' => $totalHa,
            'palmasProd' => $palmasProd,
            'palmasDes' => $palmasDes
        ];
    }

    /**
     * Obtener texto de fertilización para una visita
     */
    /**
 * Obtener texto de fertilización para una visita
 * 🔥 CORREGIDO: Usar el nombre correcto de la tabla
 */
private function getFertilizacionText($visitaId)
{
    $text = '';
    $fertilizaciones = DB::table('fertilizaciones')
        ->where('visita_id', $visitaId)
        ->get();
    
    foreach ($fertilizaciones as $fert) {
        // 🔥 CORREGIDO: Usar 'fertilizante_fertilizacion' en lugar de 'fertilizacion_detalles'
        $detalles = DB::table('fertilizante_fertilizacion')
            ->where('fertilizacion_id', $fert->id)
            ->get();
        
        foreach ($detalles as $detalle) {
            // Ajustar los nombres de los campos según tu tabla
            $nombre = $detalle->fertilizante ?? $detalle->nombre ?? 'N/A';
            $cantidad = $detalle->cantidad ?? 0;
            $unidad = $detalle->unidad_medida ?? $detalle->unidad ?? '';
            $text .= $nombre . ' (' . $cantidad . ' ' . $unidad . ') ';
        }
    }
    
    return trim($text) ?: 'N/A';
}

    /**
     * Obtener texto de polinización para una visita
     */
    private function getPolinizacionText($visitaId)
    {
        $polinizacion = DB::table('polinizaciones')
            ->where('visita_id', $visitaId)
            ->first();
        
        if ($polinizacion) {
            return "Pases: {$polinizacion->n_pases}, ANA: {$polinizacion->ana}";
        }
        
        return 'N/A';
    }

    /**
     * Obtener datos de sanidad para una visita
     */
    private function getSanidadData($visitaId)
    {
        // 🔥 CORREGIDO: Usar el nombre correcto de la tabla
        $sanidad = DB::table('sanidades')
            ->where('visita_id', $visitaId)
            ->first();
        
        $enfermedades = 'N/A';
        $plagas = 'N/A';
        
        if ($sanidad) {
            // 🔥 CORREGIDO: Usar el nombre correcto de la tabla de enfermedades
            $enfList = DB::table('sanidad_enfermedad')
                ->where('sanidad_id', $sanidad->id)
                ->pluck('nombre_enfermedad')
                ->toArray();
            
            if (!empty($enfList)) {
                $enfermedades = implode(', ', $enfList);
            }
            
            // 🔥 CORREGIDO: Usar el nombre correcto de la tabla de plagas
            $plagList = DB::table('sanidad_plaga')
                ->where('sanidad_id', $sanidad->id)
                ->pluck('nombre_plaga')
                ->toArray();
            
            if (!empty($plagList)) {
                $plagas = implode(', ', $plagList);
            }
        }
        
        return [
            'enfermedades' => $enfermedades,
            'plagas' => $plagas
        ];
    }

    /**
     * Obtener datos de suelo para una visita
     */
    private function getSueloData($visitaId)
    {
        // 🔥 CORREGIDO: Usar el nombre correcto de la tabla
        $suelo = DB::table('suelos')
            ->where('visita_id', $visitaId)
            ->first();
        
        if ($suelo) {
            $foliar = $suelo->analisis_foliar ?? 'N/A';
            $sueloText = $suelo->analisis_suelo ?? 'N/A';
            $tipo = $suelo->tipo_suelo ?? 'N/A';
            return "Foliar: {$foliar}, Suelo: {$sueloText}, Tipo: {$tipo}";
        }
        
        return 'N/A';
    }

    /**
     * Obtener promedio de labores para una visita
     * 🔥 CORREGIDO: Manejar diferentes nombres de campo
     */
    private function getLaboresPromedio($visitaId)
    {
        // 🔥 CORREGIDO: Verificar primero si la tabla existe
        try {
            $labores = DB::table('labores_cultivos')
                ->where('visita_id', $visitaId)
                ->get();
            
            if ($labores->isEmpty()) {
                return 'N/A';
            }
            
            $porcentajes = [];
            
            foreach ($labores as $labor) {
                // 🔥 CORREGIDO: Verificar varios nombres posibles para el campo de porcentajes
                $porcentajeData = null;
                
                // Intentar con diferentes nombres de campo
                if (isset($labor->porcentajes)) {
                    $porcentajeData = $labor->porcentajes;
                } elseif (isset($labor->porcentaje)) {
                    $porcentajeData = $labor->porcentaje;
                } elseif (isset($labor->porcentaje_total)) {
                    $porcentajeData = $labor->porcentaje_total;
                } elseif (isset($labor->data) && is_string($labor->data)) {
                    // Si el dato está en un campo JSON
                    $data = json_decode($labor->data, true);
                    if (isset($data['porcentajes'])) {
                        $porcentajeData = $data['porcentajes'];
                    } elseif (isset($data['porcentaje'])) {
                        $porcentajeData = $data['porcentaje'];
                    }
                }
                
                // Si encontramos datos, procesarlos
                if ($porcentajeData) {
                    if (is_string($porcentajeData)) {
                        // Intentar decodificar JSON
                        $decoded = json_decode($porcentajeData, true);
                        if (is_array($decoded)) {
                            $porcentajes = array_merge($porcentajes, array_values($decoded));
                        } else {
                            // Si no es JSON, intentar extraer números
                            preg_match_all('/\d+\.?\d*/', $porcentajeData, $matches);
                            if (!empty($matches[0])) {
                                $porcentajes = array_merge($porcentajes, array_map('floatval', $matches[0]));
                            }
                        }
                    } elseif (is_array($porcentajeData)) {
                        $porcentajes = array_merge($porcentajes, array_values($porcentajeData));
                    } elseif (is_numeric($porcentajeData)) {
                        $porcentajes[] = floatval($porcentajeData);
                    }
                }
            }
            
            if (!empty($porcentajes)) {
                $promedio = array_sum($porcentajes) / count($porcentajes);
                return round($promedio, 1) . '%';
            }
            
            return 'N/A';
            
        } catch (\Exception $e) {
            Log::warning('Error al obtener labores: ' . $e->getMessage());
            return 'N/A';
        }
    }

    /**
     * Obtener texto de evaluación de cosecha para una visita
     */
    private function getCosechaText($visitaId)
    {
        // 🔥 CORREGIDO: Usar el nombre correcto de la tabla
        $evaluacion = DB::table('evaluacion_cosecha_campo')
            ->where('visita_id', $visitaId)
            ->first();
        
        if ($evaluacion) {
            $maduro = $evaluacion->maduro ?? 0;
            $verde = $evaluacion->verde ?? 0;
            return "Maduros: {$maduro}%, Verdes: {$verde}%";
        }
        
        return 'N/A';
    }

    /**
     * Obtener datos de cierre para una visita
     */
    private function getCierreData($visitaId)
    {
        // 🔥 CORREGIDO: Usar el nombre correcto de la tabla
        $cierre = DB::table('cierre_visitas')
            ->where('visita_id', $visitaId)
            ->first();
        
        return [
            'observaciones' => $cierre->observaciones_finales ?? 'N/A',
            'recomendaciones' => $cierre->recomendaciones ?? 'N/A',
            'fecha_cierre' => $cierre->fecha_cierre ?? 'N/A',
            'estado_visita' => $cierre->estado_visita ?? 'N/A'
        ];
    }

    /**
     * Obtener nombre del lote para una visita
     */
    /**
 * 🔥 CORREGIDO: Obtener nombre del lote directamente de la plantación
 */
private function getLoteNombre($visitaId, $plantacionId)
{
    try {
        // 🔥 Buscar el lote asociado a la plantación
        $lote = DB::table('lotes')
            ->where('plantacion_id', $plantacionId)
            ->first();
        
        if ($lote && $lote->nombre) {
            return $lote->nombre;
        }
        
        // Si no hay lote, mostrar mensaje
        return 'Sin lote asignado';
        
    } catch (\Exception $e) {
        Log::warning('Error al obtener lote para visita ' . $visitaId . ': ' . $e->getMessage());
        return 'Sin lote';
    }
}
}