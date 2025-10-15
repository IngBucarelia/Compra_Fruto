// src/scripts/sincronizadorSocial.js
import { getAllDataFromStore, clearStore } from '../store/indexeddb';

/* =========================================================
   ENDPOINTS
========================================================= */
const endpoints = {
    agua_captacion_legal: '/api/offline-sync/agua-captacion',
    agua_uso_eficiente: '/api/offline-sync/agua-uso',
    suelo_conservacion: '/api/offline-sync/suelo-conservacion',
    energia_uso_eficiente: '/api/offline-sync/energia',
    gobernanza_hidrica: '/api/offline-sync/gobernanza',
    emisiones_gei: '/api/offline-sync/emisiones',
    residuos_manejo: '/api/offline-sync/residuos',
    sustancias_manejo: '/api/offline-sync/sustancias',
    vertimientos_manejo: '/api/offline-sync/vertimientos',
    hmp_manejo: '/api/offline-sync/hmp',
    avc_control: '/api/offline-sync/avc',
    ecosistema_proteccion: '/api/offline-sync/ecosistema',
    no_deforestacion_ambiental: '/api/offline-sync/no-deforestacion',
    cierre_visita_ambiental: '/api/offline-sync/cierre-ambiental',
};

/* =========================================================
   UTILIDADES
========================================================= */

/**
 * Leer File o Blob como Base64
 */
function readFileAsBase64(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = reject;
        reader.readAsDataURL(file);
    });
}

/**
 * Obtener CSRF token
 */
function getCSRFToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.content : '';
}

/**
 * Fetch seguro con manejo de errores
 */
async function safeFetch(url, options = {}) {
    const csrfToken = getCSRFToken();

    const finalOptions = {
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            ...(options.headers || {})
        },
        ...options
    };

    const response = await fetch(url, finalOptions);

    if (!response.ok) {
        let msg = response.statusText;
        try {
            const json = await response.json();
            msg = json.message || msg;
        } catch (_) {}
        throw new Error(`HTTP ${response.status}: ${msg}`);
    }

    return response.json();
}

/**
 * Mapear visita_id -> visita_ambiental_id
 */
function mapearCamposVisita(registro) {
    const r = { ...registro };

    if (r.visita_id !== undefined && r.visita_ambiental_id === undefined) {
        r.visita_ambiental_id = r.visita_id;
    }

    return r;
}

/**
 * Elimina del store SOLO los registros de una visita específica
 */
async function eliminarRegistrosVisitaDelStore(storeName, visitaId) {
    const todos = await getAllDataFromStore(storeName);
    const restantes = todos.filter(r => {
        const id = Number(r.visita_id) || r.visita_id;
        return id != visitaId;
    });

    await clearStore(storeName);

    for (const r of restantes) {
        await indexedDBGuardar(storeName, r);
    }
}

/**
 * Guardar registro directo en IndexedDB (helper interno)
 */
function indexedDBGuardar(storeName, data) {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open('offlineDB');
        request.onerror = reject;

        request.onsuccess = () => {
            const db = request.result;
            const tx = db.transaction(storeName, 'readwrite');
            tx.objectStore(storeName).put(data);
            tx.oncomplete = resolve;
            tx.onerror = reject;
        };
    });
}

/* =========================================================
   SINCRONIZADOR PRINCIPAL
========================================================= */
export async function sincronizadorAmbiental(visitaId, callbackProgreso = null) {
    let totalSincronizados = 0;
    let errores = [];

    const storesAmbientales = Object.keys(endpoints);
    const totalStores = storesAmbientales.length;

    for (let i = 0; i < totalStores; i++) {
        const storeName = storesAmbientales[i];

        if (callbackProgreso) {
            callbackProgreso({
                porcentaje: Math.round((i / totalStores) * 100),
                mensaje: `Sincronizando ${storeName}...`,
                storeActual: storeName
            });
        }

        const todos = await getAllDataFromStore(storeName);
        const registros = todos.filter(r => {
            const id = Number(r.visita_id) || r.visita_id;
            return id == visitaId;
        });

        if (registros.length === 0) continue;

        try {
            let registrosParaEnviar = [];
            

            if (storeName === 'cierre_visita_ambiental') {
                for (const r of registros) {
                    let reg = mapearCamposVisita(r);

                    if (reg.firma_responsable instanceof File || reg.firma_responsable instanceof Blob) {
                        reg.firma_responsable = await readFileAsBase64(reg.firma_responsable);
                    }

                    if (Array.isArray(reg.imagenes)) {
                        const imgs = [];
                        for (const img of reg.imagenes) {
                            if (img instanceof File || img instanceof Blob) {
                                imgs.push(await readFileAsBase64(img));
                            } else {
                                imgs.push(img);
                            }
                        }
                        reg.imagenes = imgs;
                    }

                    registrosParaEnviar.push({
                        ...reg,
                        local_id: reg.local_id || reg.id
                    });
                }
            } 
            
            else if (storeName === 'sustancias_manejo') {

                for (const r of registros) {
                    let reg = mapearCamposVisita(r);

                    // 🔥 POES (imagen)
                    if (reg.poes instanceof File || reg.poes instanceof Blob) {
                        reg.poes = await readFileAsBase64(reg.poes);
                    }

                    // 🛟 respaldo si solo guardaste el preview
                    if (!reg.poes && reg.poes_preview) {
                        reg.poes = reg.poes_preview;
                    }

                    registrosParaEnviar.push({
                        ...reg,
                        local_id: reg.local_id || reg.id
                    });
                }

            }
            if (storeName === 'vertimientos_manejo') {
                registrosParaEnviar = registros.map(r => {
                    let reg = mapearCamposVisita(r);

                    reg.visita_ambiental_id =
                        reg.visita_ambiental_id ??
                        reg.visita_id ??
                        visitaId;

                    // 🔥 NORMALIZAR BOOLEANS
                    const boolFields = [
                        'permiso_vertimientos',
                        'sistema_agua_domestica',
                        'sistema_agroquimicos',
                        'cumple_permiso',
                        'gestion_permiso',
                        'triple_lavado'
                    ];

                    boolFields.forEach(f => {
                        if (reg[f] !== undefined && reg[f] !== null) {
                            reg[f] = Number(reg[f]);
                        }
                    });

                    // 🔥 NORMALIZAR NUMÉRICOS
                    reg.numero_vertimientos_permitidos =
                        reg.numero_vertimientos_permitidos !== undefined
                            ? Number(reg.numero_vertimientos_permitidos)
                            : null;

                    reg.numero_vertimientos_totales =
                        reg.numero_vertimientos_totales !== undefined
                            ? Number(reg.numero_vertimientos_totales)
                            : null;

                    return {
                        ...reg,
                        local_id: reg.local_id || reg.id
                    };
                });
            }

            else {

                registrosParaEnviar = registros.map(r => {
                    const registro = mapearCamposVisita(r);

                    // 🔥 GARANTÍA TOTAL DEL ID
                    registro.visita_ambiental_id =
                        registro.visita_ambiental_id ??
                        registro.visita_id ??
                        visitaId;

                    return {
                        ...registro,
                        porcentaje:
                            registro.porcentaje !== undefined
                                ? Number(registro.porcentaje)
                                : null,
                        local_id: registro.local_id || registro.id
                    };
                });

            }

            console.log(`📤 Enviando ${storeName}:`, registrosParaEnviar);
            const response = await safeFetch(endpoints[storeName], {
                method: 'POST',
                body: JSON.stringify({ submissions: registrosParaEnviar })
            });

            if (!response.success) {
                throw new Error(response.message || 'Respuesta inválida del servidor');
            }

            totalSincronizados += response.sincronizados || registrosParaEnviar.length;

        } catch (error) {
            console.error(`❌ Error en ${storeName}`, error);
            errores.push({ store: storeName, error: error.message });
        }
    }

    if (errores.length) {
        throw new Error(`Sincronización incompleta: ${errores.length} errores`);
    }

    return totalSincronizados;
}
