// src/scripts/sincronizador.js
import { getAllDataFromStore, clearStore, saveFormData } from '../store/indexeddb'

/**
 * Función auxiliar para leer un objeto File/Blob como una cadena Base64.
 */
function readFileAsBase64(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = error => reject(error);
        reader.readAsDataURL(file);
    });
}

/**
 * Sincroniza los datos almacenados offline en IndexedDB con el servidor.
 */
export async function sincronizarDatosOffline() {
    let totalSincronizados = 0;
    let errores = [];

// ============================================================
// 1. SINCRONIZAR LOTES - CON CÁLCULO DE TOTALES Y GUARDADO DE ID REAL
// ============================================================
console.log("🔄 Iniciando sincronización de lotes...");

// 🔥 DECLARAR TODAS LAS VARIABLES AL INICIO

let huboErrorEnLotes = false;
let huboErrorEnAreas = false;
let huboErrorEnFertilizacion = false;
let huboErrorEnPolinizacion = false;
let huboErrorEnSanidad = false;
let huboErrorEnSuelo = false;
let huboErrorEnLabores = false;
let huboErrorEnEvaluaciones = false;
let huboErrorEnCierre = false;

const visitaId = localStorage.getItem('visita_id');
console.log('🔍 Visita ID:', visitaId);

// Obtener lote activo
let loteActivo = null;
let offlineData = {};

try {
    const loteActivoStr = localStorage.getItem('lote_activo');
    if (loteActivoStr) {
        loteActivo = JSON.parse(loteActivoStr);
        console.log('✅ Lote activo:', loteActivo);
    }
} catch (e) {
    console.warn('Error al leer lote_activo:', e);
}

// Obtener offline_data
try {
    const offlineDataStr = localStorage.getItem('offline_data');
    if (offlineDataStr) {
        offlineData = JSON.parse(offlineDataStr);
        console.log('✅ offline_data cargado:', offlineData);
    }
} catch (e) {
    console.warn('Error al leer offline_data:', e);
}

// Obtener áreas para calcular totales
const todasLasAreas = await getAllDataFromStore('area');
console.log('📦 Áreas para calcular totales:', todasLasAreas.length);

// 🔥 CALCULAR TOTALES DE HECTÁREAS Y PALMAS
// 🔥 CALCULAR TOTALES DE HECTÁREAS Y PALMAS - MEJORADO
function calcularTotalesLote(areas, loteId) {
    let totalHaProduccion = 0;
    let totalHaDesarrollo = 0;
    let totalPalmasProduccion = 0;
    let totalPalmasDesarrollo = 0;

    console.log(`🔍 Calculando totales para lote_id: ${loteId}`);

    const areasDelLote = areas.filter(area => {
        const data = area.formData || area;
        const areaLoteId = data.lote_id || area.lote_id;
        // Comparar como string para evitar problemas de tipo
        return String(areaLoteId) === String(loteId);
    });

    console.log(`📦 Áreas encontradas para lote ${loteId}:`, areasDelLote.length);

    areasDelLote.forEach(area => {
        const data = area.formData || area;
        console.log(`📊 Área:`, {
            estado: data.estado,
            haProduccion: data.area_palmas_produccion_hectareas,
            palmasProduccion: data.numero_palmas_produccion,
            haDesarrollo: data.area_palmas_desarrollo_hectareas,
            palmasDesarrollo: data.numero_palmas_desarrollo
        });
        
        if (data.estado === 'produccion') {
            totalHaProduccion += parseFloat(data.area_palmas_produccion_hectareas) || 0;
            totalPalmasProduccion += parseInt(data.numero_palmas_produccion) || 0;
        }
        if (data.estado === 'desarrollo') {
            totalHaDesarrollo += parseFloat(data.area_palmas_desarrollo_hectareas) || 0;
            totalPalmasDesarrollo += parseInt(data.numero_palmas_desarrollo) || 0;
        }
    });

    const resultado = {
        areaTotal: totalHaProduccion + totalHaDesarrollo,
        haProduccionTotal: totalHaProduccion,
        haDesarrolloTotal: totalHaDesarrollo,
        palmasProduccionTotal: totalPalmasProduccion,
        palmasDesarrolloTotal: totalPalmasDesarrollo,
        totalPalmas: totalPalmasProduccion + totalPalmasDesarrollo
    };
    
    console.log('📊 Totales calculados:', resultado);
    return resultado;
}

// Obtener TODOS los lotes de IndexedDB
const todosLosLotes = await getAllDataFromStore('lotes');
console.log('📦 Todos los lotes en IndexedDB:', todosLosLotes.length);

// 🔥 FILTRAR: Solo el lote activo Y que NO tenga id_real (no sincronizado)
const loteActivoId = loteActivo ? Number(loteActivo.id) : null;
const loteActivoNombre = loteActivo ? loteActivo.nombre : null;

const lotesOffline = todosLosLotes.filter(lote => {
    const loteData = lote.formData || lote;
    const loteId = Number(loteData.id || lote.id || lote.local_id);
    
    // 🔥 IMPORTANTE: Solo incluir si NO tiene id_real (ya sincronizado)
    const tieneIdReal = loteData.id_real || lote.id_real;
    
    // Coincide por ID o por nombre
    const coincide = (loteActivoId && loteId === loteActivoId) || 
                     (loteActivoNombre && loteData.nombre === loteActivoNombre);
    
    // Solo sincronizar si coincide y NO tiene id_real
    return coincide && !tieneIdReal;
});

console.log('📦 Lotes a sincronizar (activo y no sincronizado):', lotesOffline.length);

if (lotesOffline.length === 0) {
    console.log('✅ El lote activo ya está sincronizado o no existe en IndexedDB');
}

// 🔥 Variable para guardar el ID real del lote (para usarlo en otras secciones)
let loteIdRealGlobal = null;

for (const lote of lotesOffline) {
    try {
        const loteData = lote.formData || lote;
        
        // 🔥 OBTENER plantacion_id
        let plantacionId = loteData.plantacion_id || 
                          lote.plantacion_id || 
                          loteData.plantation_id || 
                          lote.plantation_id ||
                          offlineData.plantacion?.id ||
                          null;

        if (!plantacionId && offlineData.visita?.plantacion_id) {
            plantacionId = offlineData.visita.plantacion_id;
        }

        if (!plantacionId) {
            console.error('❌ Lote sin plantacion_id, omitiendo:', loteData.nombre);
            errores.push({ 
                storeName: 'lotes', 
                error: `Lote "${loteData.nombre || 'sin nombre'}" no tiene plantacion_id` 
            });
            continue;
        }

        // 🔥 CALCULAR TOTALES para este lote
        const loteIdParaCalcular = loteData.id || lote.id || lote.local_id;
        const totales = calcularTotalesLote(todasLasAreas, loteIdParaCalcular);
        
        console.log(`📊 Totales calculados para lote "${loteData.nombre}":`, totales);

        // 🔥 CONSTRUIR PAYLOAD
        const idExistente = loteData.id_real || lote.id_real || null;
        
        const payload = {
            ...(idExistente && { id: parseInt(idExistente) }),
            plantacion_id: parseInt(plantacionId),
            nombre: String(loteData.nombre || ''),
            area_total: parseFloat(loteData.area_total || 0),
            ciclos_cosecha: parseInt(loteData.ciclos_cosecha || 0),
            produccion_mensual: parseFloat(loteData.produccion_mensual || 0),
            palmas_produccion_total: parseInt(totales.palmasProduccionTotal || 0),
            ha_produccion_total: parseFloat(totales.haProduccionTotal || 0),
            ha_desarrollo_total: parseFloat(totales.haDesarrolloTotal || 0),
            palmas_desarrollo_total: parseInt(totales.palmasDesarrolloTotal || 0),
            indexeddb_id: String(lote.id || lote.local_id || null),
            is_new: lote.is_new || false
        };

        console.log('📤 Enviando lote:', payload);

        const response = await fetch('/api/offline-sync/lotes', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(payload)
        });

        if (response.ok) {
            const data = await response.json();
            console.log(`✅ Lote "${loteData.nombre}" sincronizado. ID real: ${data.id_real}`);
            
            if (data.id_real) {
                loteIdRealGlobal = data.id_real;
                
                // Actualizar el lote en IndexedDB con el ID real
                lote.id_real = data.id_real;
                lote.synced = true;
                await saveFormData('lotes', lote);
                
                // 🔥 Actualizar lote_activo en localStorage
                const loteActivoActual = JSON.parse(localStorage.getItem('lote_activo') || '{}');
                loteActivoActual.id_real = data.id_real;
                if (loteActivoActual.id && loteActivoActual.id > 2147483647) {
                    loteActivoActual.id = data.id_real;
                }
                localStorage.setItem('lote_activo', JSON.stringify(loteActivoActual));
                console.log(`✅ ID real ${data.id_real} guardado en lote_activo`);
            }
            
            totalSincronizados++;
        } else {
            const errorData = await response.json();
            console.error('❌ Error sincronizando lote:', errorData);
            errores.push({ storeName: 'lotes', error: errorData.message || 'Error desconocido' });
        }
    } catch (error) {
        console.error('❌ Error sincronizando lote:', error);
        errores.push({ storeName: 'lotes', error: error.message });
    }
}

// 🔥 Si se obtuvo un ID real, actualizar loteActivo
if (loteIdRealGlobal) {
    loteActivo = JSON.parse(localStorage.getItem('lote_activo') || '{}');
    console.log('✅ lote_activo actualizado con ID real:', loteActivo);
}



// ============================================================
// 2. SINCRONIZAR ÁREAS - CORREGIDO
// ============================================================
console.log("🔄 Iniciando sincronización de áreas...");

// 🔥 Obtener lote activo con ID real
let loteActivoActual = null;
try {
    const loteActivoStr = localStorage.getItem('lote_activo');
    if (loteActivoStr) {
        loteActivoActual = JSON.parse(loteActivoStr);
        console.log('✅ Lote activo para áreas:', loteActivoActual);
    }
} catch (e) {
    console.warn('Error al leer lote_activo:', e);
}

// 🔥 Obtener ID real del lote (priorizar el que viene del backend)
const loteIdReal = loteActivoActual?.id_real || loteActivoActual?.id || null;
console.log('🔍 ID real del lote para áreas:', loteIdReal);

// 🔥 Filtrar áreas por visita_id
const areasOffline = await getAllDataFromStore('area');
console.log('📦 Áreas offline encontradas:', areasOffline.length);

// Filtrar solo las áreas de la visita actual
const areasFiltradas = areasOffline.filter(area => {
    const data = area.formData || area;
    const visitaIdArea = data.visita_id || area.visita_id;
    return visitaIdArea == visitaId;
});

console.log('📦 Áreas a sincronizar:', areasFiltradas.length);

if (areasFiltradas.length > 0) {
    try {
        const areasParaEnviar = areasFiltradas.map(registro => {
            const data = registro.formData || registro;
            
            // 🔥 PRIORIDAD para obtener lote_id:
            // 1. ID real del lote_activo (después de sincronizar)
            // 2. lote_id guardado en el área
            // 3. lote_id de la visita
            // 4. ID del lote_activo sin sincronizar
            let loteIdFinal = loteIdReal;
            
            if (!loteIdFinal && data.lote_id) {
                loteIdFinal = data.lote_id;
            }
            
            if (!loteIdFinal && registro.lote_id) {
                loteIdFinal = registro.lote_id;
            }
            
            // Si aún no hay lote_id, usar el de visita_info
            if (!loteIdFinal && offlineData.visita?.lote_id) {
                loteIdFinal = offlineData.visita.lote_id;
            }
            
            // Último recurso: usar el ID del lote_activo (aunque no esté sincronizado)
            if (!loteIdFinal && loteActivoActual?.id) {
                loteIdFinal = loteActivoActual.id;
            }
            
            console.log(`🔍 Área ${registro.local_id} - lote_id asignado:`, loteIdFinal);
            
            return {
                local_id: registro.local_id || registro.id || `area_${Date.now()}_${Math.random()}`,
                visita_id: data.visita_id || registro.visita_id || visitaId,
                lote_id: loteIdFinal, // 🔥 AHORA SE ENVÍA CORRECTAMENTE
                variedad: data.variedad || registro.variedad || '',
                material: data.material || registro.material || '',
                estado: data.estado || registro.estado || 'produccion',
                anio_siembra: data.anio_siembra || registro.anio_siembra || '2020',
                area_total_finca_hectareas: data.area_total_finca_hectareas || registro.area_total_finca_hectareas || null,
                numero_palmas_total_finca: data.numero_palmas_total_finca || registro.numero_palmas_total_finca || null,
                area_palmas_produccion_hectareas: data.area_palmas_produccion_hectareas || registro.area_palmas_produccion_hectareas || null,
                numero_palmas_produccion: data.numero_palmas_produccion || registro.numero_palmas_produccion || null,
                area_palmas_desarrollo_hectareas: data.area_palmas_desarrollo_hectareas || registro.area_palmas_desarrollo_hectareas || null,
                numero_palmas_desarrollo: data.numero_palmas_desarrollo || registro.numero_palmas_desarrollo || null,
                ciclos_cosecha: data.ciclos_cosecha || registro.ciclos_cosecha || null,
                produccion_toneladas_por_mes: data.produccion_toneladas_por_mes || registro.produccion_toneladas_por_mes || null,
                aplica_orden_plantis: data.aplica_orden_plantis || registro.aplica_orden_plantis || false,
                orden_plantis_numero: data.orden_plantis_numero || registro.orden_plantis_numero || null,
                numero_plantas_orden_plantis: data.numero_plantas_orden_plantis || registro.numero_plantas_orden_plantis || null,
                estado_orden_plantis: data.estado_orden_plantis || registro.estado_orden_plantis || null
            };
        });

        console.log('📤 Enviando áreas con lote_id:', areasParaEnviar.map(a => ({
            local_id: a.local_id,
            lote_id: a.lote_id,
            estado: a.estado
        })));

        const response = await fetch('/api/offline-sync/areas', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ submissions: areasParaEnviar })
        });

        if (response.ok) {
            const result = await response.json();
            console.log('✅ Áreas sincronizadas:', result);
            
            // 🔥 Actualizar áreas en IndexedDB con el ID real
            if (result.results) {
                for (const res of result.results) {
                    if (res.success && res.area_id) {
                        const areaToUpdate = areasFiltradas.find(a => {
                            const data = a.formData || a;
                            return (data.local_id || a.local_id) === res.id;
                        });
                        if (areaToUpdate) {
                            areaToUpdate.id_real = res.area_id;
                            areaToUpdate.synced = true;
                            await saveFormData('area', areaToUpdate);
                        }
                    }
                }
            }
            
            await clearStore('area');
            totalSincronizados += areasParaEnviar.length;
        } else {
            const err = await response.json();
            throw new Error(err.message || 'Error al sincronizar áreas');
        }

    } catch (error) {
        console.error('❌ Error sincronizando áreas:', error);
        errores.push({ storeName: 'area', error: error.message });
        huboErrorEnAreas = true;
    }
}
// ============================================================
// 3. SINCRONIZAR FERTILIZACIÓN - CON ID REAL DEL LOTE
// ============================================================
console.log("🔄 Iniciando sincronización de fertilización...");
console.log('🔍 Visita ID para fertilización:', visitaId);
console.log(`📌 ID real del lote desde variable global: ${loteIdRealGlobal}`);

// 🔥 Obtener el ID real del lote
let loteIdRealFert = loteIdRealGlobal;

// Si no hay ID real, intentar obtenerlo de lote_activo
if (!loteIdRealFert || loteIdRealFert > 2147483647) {
    try {
        const loteActivoStr = localStorage.getItem('lote_activo');
        if (loteActivoStr) {
            const loteActivoFert = JSON.parse(loteActivoStr);
            loteIdRealFert = loteActivoFert.id_real || loteActivoFert.id;
            console.log(`📌 ID real desde lote_activo: ${loteIdRealFert}`);
        }
    } catch (e) {
        console.warn('Error al leer lote_activo:', e);
    }
}

// Si aún no hay ID, buscar en IndexedDB
if (!loteIdRealFert || loteIdRealFert > 2147483647) {
    console.warn('⚠️ ID del lote no válido, buscando en IndexedDB...');
    const todosLosLotesFert = await getAllDataFromStore('lotes');
    const loteEncontrado = todosLosLotesFert.find(lote => {
        const loteData = lote.formData || lote;
        return loteData.nombre === loteActivo?.nombre;
    });
    if (loteEncontrado) {
        const data = loteEncontrado.formData || loteEncontrado;
        loteIdRealFert = data.id_real || data.id || loteEncontrado.id;
        console.log(`✅ ID real encontrado en IndexedDB: ${loteIdRealFert}`);
    }
}

console.log(`🔍 ID real final para fertilización: ${loteIdRealFert}`);

if (!loteIdRealFert || loteIdRealFert > 2147483647) {
    console.error('❌ No se pudo obtener un ID real válido para el lote');
    errores.push({ 
        storeName: 'fertilizacion', 
        error: 'No se pudo obtener ID real del lote para fertilización' 
    });
    huboErrorEnFertilizacion = true;
} else {
    const allFertilizaciones = await getAllDataFromStore('fertilizacion');
    console.log('📦 Todas las fertilizaciones en IndexedDB:', allFertilizaciones.length);

    // Filtrar por visita_id
    const fertilizacionesOffline = allFertilizaciones.filter(fert => {
        const data = fert.formData || fert;
        const fertVisitaId = data.visita_id || fert.visita_id;
        return fertVisitaId == visitaId;
    });

    console.log('📦 Fertilizaciones a sincronizar:', fertilizacionesOffline.length);

    for (const registro of fertilizacionesOffline) {
        try {
            const data = registro.formData || registro;
            
            let fertilizantes = data.fertilizantes || registro.fertilizantes || [];
            if (!Array.isArray(fertilizantes)) {
                fertilizantes = [];
            }

            const payload = {
                visita_id: parseInt(data.visita_id || registro.visita_id || visitaId),
                lote_id: parseInt(loteIdRealFert),
                fecha_fertilizacion: data.fecha_fertilizacion || registro.fecha_fertilizacion || new Date().toISOString().split('T')[0],
                fertilizantes: fertilizantes.map(f => ({
                    nombre: f.nombre || '',
                    cantidad: parseFloat(f.cantidad) || 0,
                    unidad_medida: f.unidad_medida || '',
                    fecha_aplicacion: f.fecha_aplicacion || null
                }))
            };

            console.log('📤 Enviando fertilización con lote_id real:', payload);

            const response = await fetch('/api/offline-sync/fertilizaciones', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify(payload)
            });

            if (response.ok) {
                totalSincronizados++;
                console.log('✅ Fertilización sincronizada');
                await clearStore('fertilizacion');
                console.log('🗑️ Fertilización: store limpiado.');
            } else {
                const err = await response.json();
                console.error('❌ Error en fertilización:', err);
                throw new Error(err.message || 'Error en fertilización');
            }
        } catch (error) {
            console.error('❌ Error sincronizando fertilización:', error);
            errores.push({ storeName: 'fertilizacion', error: error.message });
            huboErrorEnFertilizacion = true;
        }
    }
}

   // ============================================================
// 4. SINCRONIZAR POLINIZACIÓN
// ============================================================
console.log("🔄 Iniciando sincronización de polinización...");

try {
    const loteActivoStr = localStorage.getItem('lote_activo');
    if (loteActivoStr) {
        loteActivo = JSON.parse(loteActivoStr);
        console.log('✅ Lote activo para polinización:', loteActivo);
    }
} catch (e) {
    console.warn('Error al leer lote_activo:', e);
}

// 🔥 Si no hay loteActivo, intentar obtenerlo de los datos de la visita
if (!loteActivo) {
    try {
        const offlineData = JSON.parse(localStorage.getItem('offline_data') || '{}');
        if (offlineData.lote) {
            loteActivo = offlineData.lote;
        }
    } catch (e) {
        console.warn('Error al leer lote de offline_data:', e);
    }
}

const allPolinizaciones = await getAllDataFromStore('polinizacion');
console.log('📦 Polinizaciones offline encontradas:', allPolinizaciones.length);

// Filtrar por visita_id
const polinizacionesOffline = allPolinizaciones.filter(poli => {
    const data = poli.formData || poli;
    const poliVisitaId = data.visita_id || poli.visita_id;
    return poliVisitaId == visitaId;
});

console.log('📦 Polinizaciones a sincronizar:', polinizacionesOffline.length);

for (const registro of polinizacionesOffline) {
    try {
        const data = registro.formData || registro;
        
        // 🔥 Asegurar que lote_id tenga un valor
        let loteId = parseInt(loteActivo?.id || data.lote_id || registro.lote_id || null);
        
        // 🔥 Si sigue siendo null, intentar obtener de offline_data
        if (!loteId) {
            try {
                const offlineData = JSON.parse(localStorage.getItem('offline_data') || '{}');
                if (offlineData.lote && offlineData.lote.id) {
                    loteId = parseInt(offlineData.lote.id);
                }
            } catch (e) {}
        }
        
        // 🔥 Si aún es null, usar un valor por defecto (1) o enviar error
        if (!loteId) {
            console.error('❌ No se pudo obtener lote_id para la polinización');
            errores.push({ 
                storeName: 'polinizacion', 
                error: 'No se encontró lote_id para la polinización' 
            });
            huboErrorEnPolinizacion = true;
            continue;
        }

        const payload = {
            visita_id: parseInt(data.visita_id || registro.visita_id || visitaId),
            lote_id: loteId, // ✅ Ahora siempre tiene un valor
            fecha: data.fecha || registro.fecha || new Date().toISOString().split('T')[0],
            n_pases: parseInt(data.n_pases || registro.n_pases || 0),
            ciclos_ronda: parseInt(data.ciclos_ronda || registro.ciclos_ronda || 0),
            ana: parseFloat(data.ana || registro.ana || 0),
            tipo_ana: data.tipo_ana || registro.tipo_ana || 'solido',
            nombre_ana: data.nombre_ana || registro.nombre_ana || 'Sin especificar',
            talco: parseFloat(data.talco || registro.talco || 0)
        };

        console.log('📤 Enviando polinización con lote_id:', payload);

        const response = await fetch('/api/offline-sync/polinizaciones', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(payload)
        });

        if (response.ok) {
            totalSincronizados++;
            console.log('✅ Polinización sincronizada');
            await clearStore('polinizacion');
            console.log('🗑️ Polinización: store limpiado.');
        } else {
            const err = await response.json();
            console.error('❌ Error en polinización:', err);
            throw new Error(err.message || 'Error en polinización');
        }
    } catch (error) {
        console.error('❌ Error sincronizando polinización:', error);
        errores.push({ storeName: 'polinizacion', error: error.message });
        huboErrorEnPolinizacion = true;
    }
}

    // ============================================================
// 5. SINCRONIZAR SANIDAD
// ============================================================
console.log("🔄 Iniciando sincronización de sanidad...");

// 🔥 Obtener el ID real del lote desde la variable global
console.log(`📌 ID real del lote para sanidad: ${loteIdRealGlobal}`);

let loteIdRealSanidad = loteIdRealGlobal;

// Si no hay ID real, intentar obtenerlo de lote_activo
if (!loteIdRealSanidad || loteIdRealSanidad > 2147483647) {
    try {
        const loteActivoStr = localStorage.getItem('lote_activo');
        if (loteActivoStr) {
            const loteActivoSanidad = JSON.parse(loteActivoStr);
            loteIdRealSanidad = loteActivoSanidad.id_real || loteActivoSanidad.id;
            console.log(`📌 ID real desde lote_activo para sanidad: ${loteIdRealSanidad}`);
        }
    } catch (e) {
        console.warn('Error al leer lote_activo:', e);
    }
}

// Si aún no hay ID, buscar en IndexedDB
if (!loteIdRealSanidad || loteIdRealSanidad > 2147483647) {
    console.warn('⚠️ ID del lote no válido para sanidad, buscando en IndexedDB...');
    const todosLosLotesSanidad = await getAllDataFromStore('lotes');
    const loteEncontrado = todosLosLotesSanidad.find(lote => {
        const loteData = lote.formData || lote;
        return loteData.nombre === loteActivo?.nombre;
    });
    if (loteEncontrado) {
        const data = loteEncontrado.formData || loteEncontrado;
        loteIdRealSanidad = data.id_real || data.id || loteEncontrado.id;
        console.log(`✅ ID real encontrado en IndexedDB para sanidad: ${loteIdRealSanidad}`);
    }
}

console.log(`🔍 ID real final para sanidad: ${loteIdRealSanidad}`);

const sanidadesOffline = await getAllDataFromStore('sanidad');
console.log('📦 Sanidades offline encontradas:', sanidadesOffline.length);

// Filtrar por visita_id
const sanidadesFiltradas = sanidadesOffline.filter(san => {
    const data = san.formData || san;
    return data.visita_id == visitaId;
});

console.log('📦 Sanidades a sincronizar:', sanidadesFiltradas.length);

for (const registro of sanidadesFiltradas) {
    try {
        const data = registro.formData || registro;
        
        const enfermedades = (data.enfermedades || registro.enfermedades || []).map(e => ({
            nombre: e.nombre || e.nombre_enfermedad || '',
            estado: e.estado != null ? String(e.estado) : null
        }));

        const plagas = (data.plagas || registro.plagas || []).map(p => ({
            nombre: p.nombre || p.nombre_plaga || '',
            estado: p.estado != null ? String(p.estado) : null,
            instar: p.instar != null ? String(p.instar) : null
        }));

        const trampas = (data.trampas || registro.trampas || []).map(t => ({
            ciclos: t.ciclos || null,
            machos: parseInt(t.machos || t.machos_capturados || 0),
            hembras: parseInt(t.hembras || t.hembras_capturadas || 0)
        }));

        // 🔥 AGREGAR lote_id al payload
        const payload = {
            local_id: registro.local_id || registro.id || `sanidad_${Date.now()}`,
            visita_id: parseInt(data.visita_id || registro.visita_id || visitaId),
            lote_id: loteIdRealSanidad ? parseInt(loteIdRealSanidad) : null, // 🔥 Agregar lote_id
            otros: data.otros || registro.otros || '',
            observaciones: data.observaciones || registro.observaciones || '',
            censo_enfermedades: data.censo_enfermedades || registro.censo_enfermedades || false,
            ciclos_lectura_enfermedades: data.ciclos_lectura_enfermedades || registro.ciclos_lectura_enfermedades || '',
            ciclos_lectura_plagas: data.ciclos_lectura_plagas || registro.ciclos_lectura_plagas || '',
            enfermedades: enfermedades,
            plagas: plagas,
            trampas: trampas
        };

        console.log('📤 Enviando sanidad con lote_id:', { 
            local_id: payload.local_id, 
            lote_id: payload.lote_id 
        });

        const response = await fetch('/api/offline-sync/sanidades', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(payload)
        });

        if (response.ok) {
            totalSincronizados++;
            console.log('✅ Sanidad sincronizada');
            await clearStore('sanidad');
            console.log('🗑️ Sanidad: store limpiado.');
        } else {
            const err = await response.json();
            console.error('❌ Error en sanidad:', err);
            throw new Error(err.message || 'Error en sanidad');
        }
    } catch (error) {
        console.error('❌ Error sincronizando sanidad:', error);
        errores.push({ storeName: 'sanidad', error: error.message });
        huboErrorEnSanidad = true;
    }
}
    


// ============================================================
// 6. SINCRONIZAR SUELO
// ============================================================
console.log("🔄 Iniciando sincronización de suelo...");

// 🔥 Obtener el ID real del lote
console.log(`📌 ID real del lote para suelo: ${loteIdRealGlobal}`);

let loteIdRealSuelo = loteIdRealGlobal;

// Si no hay ID real, intentar obtenerlo de lote_activo
if (!loteIdRealSuelo || loteIdRealSuelo > 2147483647) {
    try {
        const loteActivoStr = localStorage.getItem('lote_activo');
        if (loteActivoStr) {
            const loteActivoSuelo = JSON.parse(loteActivoStr);
            loteIdRealSuelo = loteActivoSuelo.id_real || loteActivoSuelo.id;
            console.log(`📌 ID real desde lote_activo para suelo: ${loteIdRealSuelo}`);
        }
    } catch (e) {
        console.warn('Error al leer lote_activo:', e);
    }
}

// Si aún no hay ID, buscar en IndexedDB
if (!loteIdRealSuelo || loteIdRealSuelo > 2147483647) {
    console.warn('⚠️ ID del lote no válido para suelo, buscando en IndexedDB...');
    const todosLosLotesSuelo = await getAllDataFromStore('lotes');
    const loteEncontrado = todosLosLotesSuelo.find(lote => {
        const loteData = lote.formData || lote;
        return loteData.nombre === loteActivo?.nombre;
    });
    if (loteEncontrado) {
        const data = loteEncontrado.formData || loteEncontrado;
        loteIdRealSuelo = data.id_real || data.id || loteEncontrado.id;
        console.log(`✅ ID real encontrado en IndexedDB para suelo: ${loteIdRealSuelo}`);
    }
}

console.log(`🔍 ID real final para suelo: ${loteIdRealSuelo}`);

const suelosOffline = await getAllDataFromStore('suelo');
console.log('📦 Suelos offline encontrados:', suelosOffline.length);

// Filtrar por visita_id
const suelosFiltrados = suelosOffline.filter(suelo => {
    const data = suelo.formData || suelo;
    return data.visita_id == visitaId;
});

console.log('📦 Suelos a sincronizar:', suelosFiltrados.length);

for (const registro of suelosFiltrados) {
    try {
        const data = registro.formData || registro;
        const payload = {
            visita_id: parseInt(data.visita_id || registro.visita_id || visitaId),
            lote_id: loteIdRealSuelo ? parseInt(loteIdRealSuelo) : null, // 🔥 Agregar lote_id
            analisis_foliar: data.analisis_foliar || registro.analisis_foliar || 'no',
            alanalisis_suelo: data.alanalisis_suelo || registro.alanalisis_suelo || 'no',
            tipo_suelo: data.tipo_suelo || registro.tipo_suelo || ''
        };

        console.log('📤 Enviando suelo con lote_id:', payload);

        const response = await fetch('/api/offline-sync/suelos', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(payload)
        });

        if (response.ok) {
            totalSincronizados++;
            console.log('✅ Suelo sincronizado');
            await clearStore('suelo');
            console.log('🗑️ Suelo: store limpiado.');
        } else {
            const err = await response.json();
            console.error('❌ Error en suelo:', err);
            throw new Error(err.message || 'Error en suelo');
        }
    } catch (error) {
        console.error('❌ Error sincronizando suelo:', error);
        errores.push({ storeName: 'suelo', error: error.message });
        huboErrorEnSuelo = true;
    }
}



    
// ============================================================
// 7. SINCRONIZAR LABORES DE CULTIVO
// ============================================================
console.log("🔄 Iniciando sincronización de labores de cultivo...");

// 🔥 LOG DE DEBUG
console.log('🔍 loteIdRealGlobal:', loteIdRealGlobal);
console.log('🔍 visitaId:', visitaId);

let loteIdRealLabores = loteIdRealGlobal;

if (!loteIdRealLabores || loteIdRealLabores > 2147483647) {
    try {
        const loteActivoStr = localStorage.getItem('lote_activo');
        if (loteActivoStr) {
            const loteActivoLabores = JSON.parse(loteActivoStr);
            loteIdRealLabores = loteActivoLabores.id_real || loteActivoLabores.id;
            console.log('📌 loteId desde lote_activo:', loteIdRealLabores);
        }
    } catch (e) {
        console.warn('Error al leer lote_activo:', e);
    }
}

if (!loteIdRealLabores || loteIdRealLabores > 2147483647) {
    const todosLosLotesLabores = await getAllDataFromStore('lotes');
    const loteEncontrado = todosLosLotesLabores.find(lote => {
        const loteData = lote.formData || lote;
        return loteData.nombre === loteActivo?.nombre;
    });
    if (loteEncontrado) {
        const data = loteEncontrado.formData || loteEncontrado;
        loteIdRealLabores = data.id_real || data.id || loteEncontrado.id;
        console.log('📌 loteId desde IndexedDB:', loteIdRealLabores);
    }
}

console.log(`🔍 ID real final para labores: ${loteIdRealLabores}`);

// 🔥 OBTENER LABORES DE INDEXEDDB
const laboresOffline = await getAllDataFromStore('labores_cultivo');
console.log('📦 Labores offline encontradas:', laboresOffline.length);

// 🔥 MOSTRAR LAS LABORES PARA DEBUG
laboresOffline.forEach((labor, index) => {
    const data = labor.formData || labor;
    console.log(`📦 Labor ${index + 1}:`, {
        visita_id: data.visita_id || labor.visita_id,
        lote_id: data.lote_id || labor.lote_id,
        indexeddb_id: labor.id || labor.local_id
    });
});

// Filtrar por visita_id
const laboresFiltradas = laboresOffline.filter(labor => {
    const data = labor.formData || labor;
    const laborVisitaId = data.visita_id || labor.visita_id;
    return laborVisitaId == visitaId;
});

console.log('📦 Labores a sincronizar (filtradas por visita):', laboresFiltradas.length);

if (laboresFiltradas.length === 0) {
    console.warn('⚠️ No hay labores para sincronizar. Verifica que se hayan guardado correctamente en IndexedDB.');
    // ✅ SALIR DE LA SECCIÓN SIN ERROR
    // (No poner errores, simplemente continuar)
} else {
    try {
        const laboresParaEnviar = laboresFiltradas.map(registro => {
            const data = registro.formData || registro;
            
            let porcentajes = data.porcentajes || registro.porcentajes || {};
            let detalles = data.detalles || registro.detalles || {};
            
            if (typeof porcentajes === 'string') {
                try {
                    porcentajes = JSON.parse(porcentajes);
                } catch (e) {
                    porcentajes = {};
                }
            }
            if (typeof detalles === 'string') {
                try {
                    detalles = JSON.parse(detalles);
                } catch (e) {
                    detalles = {};
                }
            }

            const detallesArray = [];
            Object.keys(detalles).forEach(bloqueLabor => {
                const criterios = detalles[bloqueLabor];
                if (typeof criterios === 'object') {
                    Object.keys(criterios).forEach(index => {
                        if (criterios[index] === true) {
                            detallesArray.push({
                                bloque_labor: bloqueLabor,
                                criterio_index: parseInt(index)
                            });
                        }
                    });
                }
            });

            const laborParaEnviar = {
                visita_id: parseInt(data.visita_id || registro.visita_id || visitaId),
                lote_id: loteIdRealLabores ? parseInt(loteIdRealLabores) : null,
                indexeddb_id: registro.local_id || registro.id || `labor_${Date.now()}_${Math.random()}`,
                tipo_planta: data.tipo_planta || registro.tipo_planta || 'hibrido',
                observaciones: data.observaciones || registro.observaciones || '',
                lugar_ubicacion_hoja: data.lugar_ubicacion_hoja || '',
                polinizacion: parseInt(porcentajes.labor_polinizacion || 0),
                limpieza_calle: parseInt(porcentajes.limpieza_calle || 0),
                limpieza_plato: parseInt(porcentajes.limpieza_plato || 0),
                poda: parseInt(porcentajes.poda || 0),
                fertilizacion: parseInt(porcentajes.fertilizacion || 0),
                enmiendas: parseInt(porcentajes.enmiendas || 0),
                ubicacion_tusa_fibra: parseInt(porcentajes.ubicacion_tusa_fibra || 0),
                ubicacion_hoja: parseInt(porcentajes.ubicacion_hoja || 0),
                plantas_nectariferas: parseInt(porcentajes.plantas_nectariferas || 0),
                cobertura: parseInt(porcentajes.cobertura || 0),
                labor_cosecha: parseInt(porcentajes.labor_cosecha || 0),
                calidad_fruta: parseInt(porcentajes.calidad_fruta || 0),
                recoleccion_fruta: parseInt(porcentajes.labor_recoleccion_fruta || 0),
                drenajes: parseInt(porcentajes.drenajes || 0),
                detalles: detallesArray
            };

            console.log('🔍 Labor preparada:', laborParaEnviar);
            return laborParaEnviar;
        });

        console.log('📤 Enviando labores con detalles:', laboresParaEnviar.length);

        const response = await fetch('/api/offline-sync/labores', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(laboresParaEnviar)
        });

        console.log('📥 Status de respuesta:', response.status);

        if (!response.ok) {
            const text = await response.text();
            console.error('❌ Error en labores - Respuesta:', text);
            throw new Error(`Error ${response.status}: ${text}`);
        }

        const result = await response.json();
        console.log('✅ Labores sincronizadas:', result);
        
        if (result.sincronizados === laboresParaEnviar.length) {
            await clearStore('labores_cultivo');
            console.log('🗑️ Labores: store limpiado.');
            totalSincronizados += laboresParaEnviar.length;
        } else {
            console.warn('⚠️ Algunas labores no se sincronizaron:', result.errores);
        }

    } catch (error) {
        console.error('❌ Error sincronizando labores:', error);
        errores.push({ storeName: 'labores_cultivo', error: error.message });
        huboErrorEnLabores = true;
    }
}

    

// ============================================================
// 8. SINCRONIZAR EVALUACIÓN DE COSECHA
// ============================================================
console.log("🔄 Iniciando sincronización de evaluaciones de cosecha...");

// 🔥 Obtener el ID real del lote
console.log(`📌 ID real del lote para evaluación: ${loteIdRealGlobal}`);

let loteIdRealEvaluacion = loteIdRealGlobal;

if (!loteIdRealEvaluacion || loteIdRealEvaluacion > 2147483647) {
    try {
        const loteActivoStr = localStorage.getItem('lote_activo');
        if (loteActivoStr) {
            const loteActivoEvaluacion = JSON.parse(loteActivoStr);
            loteIdRealEvaluacion = loteActivoEvaluacion.id_real || loteActivoEvaluacion.id;
        }
    } catch (e) {
        console.warn('Error al leer lote_activo:', e);
    }
}

if (!loteIdRealEvaluacion || loteIdRealEvaluacion > 2147483647) {
    const todosLosLotesEvaluacion = await getAllDataFromStore('lotes');
    const loteEncontrado = todosLosLotesEvaluacion.find(lote => {
        const loteData = lote.formData || lote;
        return loteData.nombre === loteActivo?.nombre;
    });
    if (loteEncontrado) {
        const data = loteEncontrado.formData || loteEncontrado;
        loteIdRealEvaluacion = data.id_real || data.id || loteEncontrado.id;
    }
}

console.log(`🔍 ID real final para evaluación: ${loteIdRealEvaluacion}`);

const evaluacionesOffline = await getAllDataFromStore('evaluacion_cosecha');
console.log('📦 Evaluaciones offline encontradas:', evaluacionesOffline.length);

// ✅ CORREGIDO: Cambiar 'eval' por 'evaluacionItem'
const evaluacionesFiltradas = evaluacionesOffline.filter(evaluacionItem => {
    const data = evaluacionItem.formData || evaluacionItem;
    return data.visita_id == visitaId;
});

console.log('📦 Evaluaciones a sincronizar:', evaluacionesFiltradas.length);

if (evaluacionesFiltradas.length > 0) {
    try {
        const evaluacionesParaEnviar = evaluacionesFiltradas.map(registro => {
            const data = registro.formData || registro;
            return {
                visita_id: parseInt(data.visita_id || registro.visita_id || visitaId),
                lote_id: loteIdRealEvaluacion ? parseInt(loteIdRealEvaluacion) : null,
                indexeddb_id: registro.local_id || registro.id || `eval_${Date.now()}_${Math.random()}`,
                variedad_fruto: data.variedad_fruto || registro.variedad_fruto || 'guinense',
                cantidad_racimos: parseInt(data.cantidad_racimos || registro.cantidad_racimos || 0),
                verde: parseInt(data.verde || registro.verde || 0),
                maduro: parseInt(data.maduro || registro.maduro || 0),
                sobremaduro: parseInt(data.sobremaduro || registro.sobremaduro || 0),
                pedunculo: parseInt(data.pedunculo || registro.pedunculo || 0),
                conformacion: data.variedad_fruto === 'hibrido' ? (data.conformacion || registro.conformacion || '') : null,
                observaciones: data.observaciones || registro.observaciones || ''
            };
        });

        console.log('📤 Enviando evaluaciones con lote_id:', evaluacionesParaEnviar.length);

        const response = await fetch('/api/offline-sync/evaluacion', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(evaluacionesParaEnviar)
        });

        if (response.ok) {
            const result = await response.json();
            console.log('✅ Evaluaciones sincronizadas:', result);
            if (result.sincronizados === evaluacionesParaEnviar.length) {
                await clearStore('evaluacion_cosecha');
                console.log('🗑️ Evaluaciones: store limpiado.');
                totalSincronizados += evaluacionesParaEnviar.length;
            } else {
                console.warn('⚠️ Algunas evaluaciones no se sincronizaron:', result.errores);
            }
        } else {
            const err = await response.json();
            console.error('❌ Error en evaluaciones:', err);
            throw new Error(err.message || 'Error en evaluaciones');
        }

    } catch (error) {
        console.error('❌ Error sincronizando evaluaciones:', error);
        errores.push({ storeName: 'evaluacion_cosecha', error: error.message });
        huboErrorEnEvaluaciones = true;
    }
}

    // ============================================================
    // 9. SINCRONIZAR CIERRE DE VISITA
    // ============================================================
    console.log("🔄 Iniciando sincronización de cierre de visita...");
    const cierresOffline = await getAllDataFromStore('cierre_visitas');
    console.log('📦 Cierres offline encontrados:', cierresOffline.length);

    for (const registro of cierresOffline) {
        try {
            let cierreData = { ...registro };
            
            // Convertir firmas a Base64 si son File/Blob
            if (cierreData.firma_responsable instanceof File || cierreData.firma_responsable instanceof Blob) {
                cierreData.firma_responsable = await readFileAsBase64(cierreData.firma_responsable);
            }
            if (cierreData.firma_recibe instanceof File || cierreData.firma_recibe instanceof Blob) {
                cierreData.firma_recibe = await readFileAsBase64(cierreData.firma_recibe);
            }
            if (cierreData.firma_testigo instanceof File || cierreData.firma_testigo instanceof Blob) {
                cierreData.firma_testigo = await readFileAsBase64(cierreData.firma_testigo);
            }

            // Convertir imágenes a Base64
            if (Array.isArray(cierreData.imagenes)) {
                const imagenesConvertidas = [];
                for (const img of cierreData.imagenes) {
                    if (img instanceof File || img instanceof Blob) {
                        imagenesConvertidas.push(await readFileAsBase64(img));
                    } else if (typeof img === 'string' && img.startsWith('data:image')) {
                        imagenesConvertidas.push(img);
                    } else if (typeof img === 'string' && img.startsWith('http')) {
                        imagenesConvertidas.push(img);
                    }
                }
                cierreData.imagenes = imagenesConvertidas;
            }

            const payload = {
                visita_id: cierreData.visita_id,
                fecha_cierre: cierreData.fecha_cierre || new Date().toISOString().split('T')[0],
                estado_visita: cierreData.estado_visita || 'completado',
                observaciones_finales: cierreData.observaciones_finales || cierreData.observaciones || '',
                recomendaciones: cierreData.recomendaciones || '',
                firma_responsable: cierreData.firma_responsable || '',
                firma_recibe: cierreData.firma_recibe || '',
                firma_testigo: cierreData.firma_testigo || '',
                imagenes: cierreData.imagenes || [],
                finalizada_en: cierreData.finalizada_en || new Date().toISOString()
            };

            console.log('📤 Enviando cierre de visita:', { visita_id: payload.visita_id });

            const response = await fetch('/api/offline-sync/cierre-visitas', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify(payload)
            });

            if (response.ok) {
                totalSincronizados++;
                console.log('✅ Cierre de visita sincronizado');
                //await clearStore('cierre_visitas');
            } else {
                const err = await response.json();
                throw new Error(err.message || 'Error en cierre de visita');
            }
        } catch (error) {
            console.error('❌ Error sincronizando cierre de visita:', error);
            errores.push({ storeName: 'cierre_visitas', error: error.message });
        }
    }

    // ============================================================
    // 10. ACTUALIZAR ESTADO DE LA VISITA
    // ============================================================
    try {
        const visitaId = localStorage.getItem('visita_id');
        if (visitaId) {
            console.log(`🔄 Actualizando estado de visita ${visitaId} a "finalizada"...`);
            const response = await fetch(`/visitas/${visitaId}/update-status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ estado: 'finalizada' })
            });

            if (response.ok) {
                console.log('✅ Estado de visita actualizado a finalizada');
            } else {
                const err = await response.json();
                console.warn('⚠️ No se pudo actualizar el estado:', err);
            }
        }
    } catch (error) {
        console.warn('⚠️ Error al actualizar estado de visita:', error);
    }

    // ============================================================
    // 11. MENSAJE FINAL
    // ============================================================
    if (errores.length === 0) {
        console.log(`✅ ¡Sincronización completa! ${totalSincronizados} registros sincronizados.`);
    } else {
        console.warn(`⚠️ Sincronización con errores. ${totalSincronizados} registros sincronizados.`);
        console.error('Resumen de errores:', errores);
    }

    return { totalSincronizados, errores };
}