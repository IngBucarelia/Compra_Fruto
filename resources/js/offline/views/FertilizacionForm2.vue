<template>
  <div class="offline-container" style="width: 1400px !important;background-color: rgba(46, 125, 50, 0.05) !important;">
    <div class="page-header">

  <div>

      <h1>🌱 Fertilización</h1>

      <p>
        Registros previos almacenados localmente
      </p>

  </div>

</div>

    <!-- Sección para mostrar múltiples áreas guardadas localmente -->
    <!-- REEMPLAZA el contenido del accordion con esto: -->
<div class="accordion mb-4" id="accordionArea">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingArea">
      <button
        style="background-color: darkseagreen !important; color: aliceblue"
        class="accordion-button"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#collapseArea"
        aria-controls="collapseArea"
      >
        📍 Información del Área(s) guardada localmente
      </button>
    </h2>
    <div
      id="collapseArea"
      class="accordion-collapse collapse show"
      aria-labelledby="headingArea"
      data-bs-parent="#accordionArea"
    >
      <div
        class="accordion-body"
        style="background-color: rgb(209, 241, 209) !important; color: rgb(31, 32, 34)"
      >
        <!-- ⭐⭐ INFORMACIÓN GENERAL DE LA FINCA ⭐⭐ -->
          <div v-if="areasInfo.length > 0" class="mb-4">
            <div class="card shadow-sm border-success">
              <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                  <i class="fas fa-chart-bar me-2"></i>
                  Información General de la Finca
                </h5>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="info-box-general mb-3">
                      <label class="fw-bold">
                        <i class="fas fa-ruler-combined me-2"></i>
                        Área Total Finca:
                      </label>
                      <div class="info-value">
                        {{ lote.area_total }} Ha
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="info-box-general mb-3">
                      <label class="fw-bold">
                        <i class="fas fa-tree me-2"></i>
                        Total de Palmas:
                      </label>
                      <div class="info-value">
                        {{ getInformacionGeneral('numero_palmas_total_finca') }}
                        <small class="text-muted ms-2">(incluye Orden Plantis)</small>
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="row">

    <div class="col-md-3">
        <div class="info-box-general mb-3">
            <label class="fw-bold">
                <i class="fas fa-map me-2"></i>
                Lote
            </label>
            <div class="info-value">
                {{ lote?.nombre }}
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="info-box-general mb-3">
            <label class="fw-bold">
                <i class="fas fa-ruler-combined me-2"></i>
                Área
            </label>
            <div class="info-value">
                {{ lote?.area_total }} Ha
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="info-box-general mb-3">
            <label class="fw-bold">
                <i class="fas fa-seedling me-2"></i>
                Ciclos
            </label>
            <div class="info-value">
                {{ lote?.ciclos_cosecha }}
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="info-box-general mb-3">
            <label class="fw-bold">
                <i class="fas fa-weight-hanging me-2"></i>
                Producción
            </label>
            <div class="info-value">
                {{ lote?.produccion_mensual }} Ton/Mes
            </div>
        </div>
    </div>

</div>
                
                <!-- Desglose del total de palmas -->
                <div class="row mt-3 bg-light p-3 rounded">
                  <div class="col-12">
                    <h6 class="mb-2">
                      <i class="fas fa-list-ol me-2"></i>
                      Desglose del Total de Palmas
                    </h6>
                    <div class="row">
                      <div class="col-md-4">
                        <small class="d-block">
                          <span class="badge bg-info me-2">🌱</span>
                          <strong>Desarrollo:</strong> {{ calcularTotalDesarrollo }}
                        </small>
                      </div>
                      <div class="col-md-4">
                        <small class="d-block">
                          <span class="badge bg-success me-2">🌳</span>
                          <strong>Producción:</strong> {{ calcularTotalProduccionPalmas }}
                        </small>
                      </div>
                      <div class="col-md-4">
                        <small class="d-block">
                          <span class="badge bg-warning me-2">📋</span>
                          <strong>Orden Plantis:</strong> {{ calcularTotalOrdenPlantis }}
                        </small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- ⭐⭐ ÁREAS INDIVIDUALES ⭐⭐ -->
          <div v-if="areasInfo.length > 0">
            <h5 class="mb-3 mt-4">
              <i class="fas fa-map-marked-alt me-2"></i>
              Áreas Individuales ({{ areasInfo.length }})
            </h5>
            
            <div class="row">
              <div
                v-for="(area, index) in areasInfo"
                :key="area.local_id"
                class="col-md-6 mb-3"
              >
                <div class="card h-100 shadow-sm border-primary">
                  <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="mb-0">
                        <i class="fas fa-seedling me-2"></i>
                        Área #{{ index + 1 }}
                      </h6>
                      <small class="opacity-75">
                        ID: {{ area.local_id?.substring(0, 8) || 'N/A' }}
                      </small>
                    </div>
                    <span class="badge" :class="getEstadoBadgeClass(area.estado)">
                      {{ area.estado === 'produccion' ? 'Producción' : 'Desarrollo' }}
                    </span>
                  </div>
                  
                  <div class="card-body">
                    <!-- Información básica -->
                    <div class="row mb-2">
                      <div class="col-6">
                        <small class="text-muted d-block">Variedad</small>
                        <strong>{{ area.variedad || 'N/A' }}</strong>
                      </div>
                      <div class="col-6">
                        <small class="text-muted d-block">Material</small>
                        <strong>{{ area.material || 'N/A' }}</strong>
                      </div>
                    </div>
                    
                    <div class="row mb-3">
                      <div class="col-12">
                        <small class="text-muted d-block">Año de Siembra</small>
                        <strong>{{ area.anio_siembra || 'N/A' }}</strong>
                      </div>
                    </div>
                    
                    <!-- Información específica según estado -->
                    <div v-if="area.estado === 'desarrollo'" class="bg-info bg-opacity-10 p-2 rounded mb-2">
                      <h6 class="text-info mb-2">
                        <i class="fas fa-seedling me-2"></i>
                        Información de Desarrollo
                      </h6>
                      <div class="row">
                        <div class="col-6">
                          <small class="text-muted d-block">Área (Ha)</small>
                          <strong>{{ area.area_palmas_desarrollo_hectareas || '0.00' }}</strong>
                        </div>
                        <div class="col-6">
                          <small class="text-muted d-block">N° Palmas</small>
                          <strong>{{ area.numero_palmas_desarrollo || '0' }}</strong>
                        </div>
                      </div>
                    </div>
                    
                    <div v-if="area.estado === 'produccion'" class="bg-success bg-opacity-10 p-2 rounded mb-2">
                      <h6 class="text-success mb-2">
                        <i class="fas fa-tree me-2"></i>
                        Información de Producción
                      </h6>
                      <div class="row">
                        <div class="col-6">
                          <small class="text-muted d-block">Área (Ha)</small>
                          <strong>{{ area.area_palmas_produccion_hectareas || '0.00' }}</strong>
                        </div>
                        <div class="col-6">
                          <small class="text-muted d-block">N° Palmas</small>
                          <strong>{{ area.numero_palmas_produccion || '0' }}</strong>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Información de Orden Plantis -->
                    <div v-if="area.aplica_orden_plantis" class="bg-warning bg-opacity-10 p-2 rounded">
                      <h6 class="text-warning mb-2">
                        <i class="fas fa-clipboard-check me-2"></i>
                        Orden Plantis
                      </h6>
                      <div class="row">
                        <div class="col-6">
                          <small class="text-muted d-block">N° Orden</small>
                          <strong>{{ area.orden_plantis_numero || 'N/A' }}</strong>
                        </div>
                        <div class="col-6">
                          <small class="text-muted d-block">N° Plantas</small>
                          <strong>{{ area.numero_plantas_orden_plantis || '0' }}</strong>
                        </div>
                      </div>
                      <div class="row mt-1">
                        <div class="col-12">
                          <small class="text-muted d-block">Estado</small>
                          <span class="badge" :class="getOrdenPlantisBadgeClass(area.estado_oren_plantis)">
                            {{ area.estado_oren_plantis === 'produccion' ? 'Producción' : 'Desarrollo' }}
                          </span>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Estado si no aplica Orden Plantis -->
                    <div v-else class="text-center mt-2">
                      <small class="text-muted">
                        <i class="fas fa-times-circle me-1"></i>
                        No aplica Orden Plantis
                      </small>
                    </div>
                  </div>
                  
                  <div class="card-footer bg-transparent">
                    <small class="text-muted">
                      <i class="fas fa-calendar me-1"></i>
                      {{ formatDate(area.fecha_guardado) }}
                    </small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <p v-else class="text-muted">No se ha registrado área para esta visita.</p>
        </div>
      </div>
    </div>


    <h2>🌱 Registro de Fertilización (Modo Offline)</h2>
    <form @submit.prevent="guardar">
      <div class="form-group mb-3">
        <label>Fecha General de la Fertilización:</label>
        <input type="date" v-model="fertilizacion.fecha_fertilizacion" class="form-control" required />
      </div>

      <h5>Fertilizantes aplicados</h5>
      <div
        v-for="(item, index) in fertilizacion.fertilizantes"
        :key="item.local_id"
        class="fertilizante-group mb-3"
      >
        <button
          v-if="fertilizacion.fertilizantes.length > 1"
          type="button"
          class="remove-fertilizante-btn"
          @click="removeFertilizante(index)"
        >
          ✖️
        </button>
        <div class="form-group mb-2">
          <label>Fecha de aplicación:</label>
          <input type="date" v-model="item.fecha_aplicacion" class="form-control" required />
        </div>
          <div class="form-group mb-2">
            <label>Fertilizante:</label>
           <select v-model="item.nombre" class="form-control" @change="toggleOtroFertilizante(index)" required>
              <option value="">Seleccione fertilizante</option>
              <option value="compost">Compost</option>
              <option value="npk">NPK</option>
              <option value="Grado Palmero (Yara)">Grado Palmero (Yara)</option>
              <option value="Kieserita">Kieserita</option>
              <option value="Mezcla Fisica">Mezcla Física</option>
              <option value="Borato 48">Borato 48</option>
              <option value="DAP">DAP</option>
              <option value="KCl">KCl</option>
              <option value="Nitrax">Nitrax</option>
              <option value="Mezcla por el Productor">Mezcla por el Productor</option>
              <option value="KMAG">KMAG</option>
              <option value="Caldolomita">Caldolomita</option>
              <option value="Enmienda Paz del Rio">Enmienda Paz del Rio</option>
              <option value="Mezcla 14-4-29-4 (Acepalma)">Mezcla 14-4-29-4 (Acepalma)</option>
              <option value="UREA">UREA</option>
              <option value="Nitrabor">Nitrabor</option>
              <option value="Grado 13-6-23-6 (Monomeros)">Grado 13-6-23-6 (Monomeros)</option>
              <option value="otro">Otro</option>
          </select>
            <div v-if="item.nombre === 'otro'" class="mt-2">
              <label>Especifique el fertilizante:</label>
              <input 
                type="text" 
                v-model="item.otro_fertilizante" 
                class="form-control" 
                placeholder="Nombre del fertilizante"
                required
              >
            </div>
            
          </div>
        <div class="form-group mb-2">
          <label>Cantidad:</label>
          <input
            type="number"
            v-model="item.cantidad"
            class="form-control"
            placeholder="Cantidad"
            required
            min="0"
            step="0.01"
          />
        </div>
        <div class="form-group mb-0">
            <label>Unidad de Medida:</label>
            <select v-model="item.unidad_medida" class="form-control" required>
              <option value="">Seleccione unidad</option>
              <option value="kg">Kilogramos (kg)</option>
              <option value="g">Gramos (g)</option>
              <option value="ton">Toneladas (ton)</option>
              <option value="lb">Libras (lb)</option>
              <option value="litros">Litros (L)</option>
              <option value="ml">Mililitros (ml)</option>
              <option value="unidades">Unidades</option>
              <option value="sacos">Sacos</option>
              <option value="bul">Bultos</option>
              <option value="hecl">Hectolitro (hl)</option>
              <option value="gal">Galones</option>
              <option value="bols">Bolsas</option>
              <option value="dos">Dosis</option>
              <option value="ha">Por hectárea (ha)</option>
              <option value="mz">Por manzana (mz)</option>
            </select>
          </div>
      </div>

      <button type="button" @click="agregarFertilizante" class="btn btn-info mt-3 mb-3">
        ➕ Añadir otro fertilizante
      </button>
      <br />
      <button type="submit" class="btn btn-primary">💾 Guardar Local</button>
    </form>


    <div class="mt-3">
      <button type="button" class="btn btn-success" @click="irAPolinizacion">
        ➡️ Ir a Polinizacion
      </button>
      <br />
      <button @click="redirectToOnlineDashboard" class="btn btn-primary fixed bottom-4 right-4" v-if="isOnline">
        Ir al Dashboard Online
      </button>
      <button class="btn btn-secondary mt-3 ms-2" @click="volver">⬅️ Volver</button>
    </div>

    <!-- Sección para mostrar fertilizaciones guardadas localmente -->
    <div class="mt-5 p-4 bg-light rounded shadow-sm">
      <h4 class="mb-3">Fertilizaciones Guardadas Localmente (Pendientes de Sincronizar)</h4>
      <div v-if="localFertilizaciones.length > 0">
        <div v-for="lFert in localFertilizaciones" :key="lFert.local_id" class="card mb-3">
          <div class="card-header">
            <strong>🗓 Fecha General:</strong> {{ lFert.fecha_fertilizacion }}
            (ID Local: {{ lFert.local_id.substring(0, 8) }})
          </div>
          <div class="card-body">
            <h6>Detalles de Fertilizantes:</h6>
            <ul class="list-group">
              <li
                v-for="(detail, dIndex) in lFert.fertilizantes"
                :key="detail.local_id || dIndex"
                class="list-group-item d-flex justify-content-between flex-wrap"
              >
                <div>
                  <strong>{{ detail.nombre }}</strong> ({{ detail.fecha_aplicacion ?? 'N/A' }})
                </div>
                <span>{{ detail.cantidad }} {{ detail.unidad_medida ?? 'N/A' }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <p v-else class="text-muted">No hay fertilizaciones guardadas localmente para esta visita.</p>
    </div>
  </div></div>
</template>

<script>
// ✅ Importar las funciones que tienes en tu indexeddb.js
import { saveFormData, getAllDataFromStore, clearStore } from '../store/indexeddb';
import { v4 as uuidv4 } from 'uuid'; // Importar uuid para generar IDs únicos

export default {
  props: ['visitaId','loteId'],
  data() {
    
    return {
      isOnline: navigator.onLine,
      areasInfo: [], // Ahora es un array para múltiples áreas
      canSync: navigator.onLine,
      fertilizacion: {
        local_id: uuidv4(), // ID único para el registro principal de fertilización
        fecha_fertilizacion: '',
        fertilizantes: [
          {
            local_id: uuidv4(), // ID único para cada fertilizante individual
            fecha_aplicacion: '',
            nombre: '',
            otro_fertilizante: '', // Nuevo campo para el nombre personalizado
            cantidad: '',
            unidad_medida: '',
          },
        ],
      },
      localFertilizaciones: [], // Para mostrar las fertilizaciones ya guardadas localmente
      listaAreas: [],
      lote: null,
    };
  },
  async mounted() {

    console.log("VISITA PROP:", this.visitaId);
    console.log("LOTE PROP:", this.loteId);

    this.lote = JSON.parse(
        localStorage.getItem('lote_activo')
    );

    console.log("LOTE:", this.lote);
    // Escuchar cambios en el estado de la red
    window.addEventListener('online', this.updateOnlineStatus);
    window.addEventListener('offline', this.updateOnlineStatus);

    if (this.visitaId) {
                await this.cargarAreasDeDB(this.visitaId);
            }    localStorage.setItem('visita_id', this.visitaId);

    await this.loadAreasInfo(); // Cargar todas las áreas
    await this.loadLocalFertilizaciones(); // Cargar fertilizaciones existentes

    // Si no hay fertilizaciones cargadas, asegurar que haya al menos un formulario de fertilizante
    if (this.localFertilizaciones.length === 0 && this.fertilizacion.fertilizantes.length === 0) {
      this.agregarFertilizante(); // Añade el primer formulario si no hay ninguno
    }
    console.log("ID recibido:", this.visitaId);
    console.log("Fertilizando en visita:", this.visitaId, "Lote:", this.loteId);
        await this.cargarDatos();
  },
  beforeUnmount() {
    // Limpiar los listeners al destruir el componente
    window.removeEventListener('online', this.updateOnlineStatus);
    window.removeEventListener('offline', this.updateOnlineStatus);
  },
  methods: {

    getInformacionGeneral(campo) {
    if (this.areasInfo.length > 0) {
      return this.areasInfo[0][campo] || 'N/A';
    }
    return 'N/A';
  },

  async cargarDatos() {
            // Ejemplo: Filtrar fertilizaciones previas de este lote específico
            const db = await window.openDB();
            const tx = db.transaction('fertilizacion', 'readonly');
            const store = tx.objectStore('fertilizacion');
            
            // Aquí puedes hacer consultas más específicas
            // store.getAll() te trae todo, luego filtras:
            const todos = await new Promise(resolve => {
                const req = store.getAll();
                req.onsuccess = () => resolve(req.result);
            });

            this.registros = todos.filter(r => 
                r.visita_id == this.visitaId && r.lote_id == this.loteId
            );
        },
  
  // ⭐⭐ CALCULAR TOTALES ⭐⭐
  calcularTotalDesarrollo() {
    return this.areasInfo.reduce((total, area) => {
      return total + (parseInt(area.numero_palmas_desarrollo) || 0);
    }, 0);
  },
  
  calcularTotalProduccionPalmas() {
    return this.areasInfo.reduce((total, area) => {
      return total + (parseInt(area.numero_palmas_produccion) || 0);
    }, 0);
  },
  
  calcularTotalOrdenPlantis() {
    return this.areasInfo.reduce((total, area) => {
      if (area.aplica_orden_plantis) {
        return total + (parseInt(area.numero_plantas_orden_plantis) || 0);
      }
      return total;
    }, 0);
  },
  
  // ⭐⭐ CLASES PARA BADGES ⭐⭐
  getEstadoBadgeClass(estado) {
    return estado === 'produccion' ? 'bg-success' : 'bg-info';
  },
  
  getOrdenPlantisBadgeClass(estado) {
    return estado === 'produccion' ? 'bg-success' : 'bg-info';
  },
  
  // ⭐⭐ FORMATEAR FECHA ⭐⭐
  formatDate(dateString) {
    if (!dateString) return 'Fecha no disponible';
    try {
      const date = new Date(dateString);
      return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    } catch (error) {
      return dateString;
    }
  },
    updateOnlineStatus() {
      this.isOnline = navigator.onLine;
      this.canSync = navigator.onLine;
    },
    redirectToOnlineDashboard() {
      window.location.href = '/dashboard';
    },
    async loadAreasInfo() {
      // Cargar todas las áreas de IndexedDB y filtrar por visita_id
      const allAreaSubmissions = await getAllDataFromStore('area');
        this.areasInfo = allAreaSubmissions.filter(
            item =>
                item.visita_id == this.visitaId &&
                item.lote_id == this.loteId
        );    },
    async loadLocalFertilizaciones() {
      // Cargar todas las fertilizaciones de IndexedDB y filtrar por visita_id
      const allFertilizacionSubmissions = await getAllDataFromStore('fertilizacion');
      this.localFertilizaciones = allFertilizacionSubmissions.filter(item => item.visita_id == this.visitaId);
    },
    agregarFertilizante() {
      this.fertilizacion.fertilizantes.push({
        local_id: uuidv4(), // ID único para cada nuevo fertilizante
        fecha_aplicacion: '',
        nombre: '',
        cantidad: '',
        unidad_medida: '',
      });
    },
    
    toggleOtroFertilizante(index) {
        // Resetear el campo "otro_fertilizante" si cambian de selección
        if (this.fertilizacion.fertilizantes[index].nombre !== 'otro') {
          this.fertilizacion.fertilizantes[index].otro_fertilizante = '';
        }
      },
    removeFertilizante(index) {
      this.fertilizacion.fertilizantes.splice(index, 1);
      // Opcional: Si eliminas el último, añade uno nuevo para que el formulario no quede vacío
      if (this.fertilizacion.fertilizantes.length === 0) {
        this.agregarFertilizante();
      }
    },
    async guardar() {
        for (const item of this.fertilizacion.fertilizantes) {
          if (item.nombre === 'otro' && !item.otro_fertilizante) {
            alert('Por favor, especifique el nombre del fertilizante cuando selecciona "Otro"');
            return;
          }
          
      if (item.nombre === 'otro') {
            item.nombre_final = item.otro_fertilizante;
          } else {
            item.nombre_final = item.nombre;
          }
        }
      
      if (!this.visitaId) {
        alert('Error: No se ha encontrado el ID de la visita.');
        return;
      }

      // Validar campos de la fertilización principal
      if (!this.fertilizacion.fecha_fertilizacion) {
        alert('Por favor, ingrese la Fecha General de la Fertilización.');
        return;
      }

      // Validar cada fertilizante individual
      if (this.fertilizacion.fertilizantes.length === 0) {
        alert('Debe añadir al menos un fertilizante.');
        return;
      }

      for (const item of this.fertilizacion.fertilizantes) {
        if (!item.fecha_aplicacion || !item.nombre || !item.cantidad || !item.unidad_medida) {
          alert('Por favor, complete todos los campos (Fecha de aplicación, Fertilizante, Cantidad, Unidad de Medida) para cada fertilizante.');
          return;
        }
      }

      // Asignar visita_id y local_id si no están ya asignados (para el caso de carga inicial)
      this.fertilizacion.visita_id = this.visitaId;
      this.fertilizacion.lote_id = this.loteId;
      if (!this.fertilizacion.local_id) {
          this.fertilizacion.local_id = uuidv4();
      }
      
      // ✅ Guardar el objeto completo de fertilización en IndexedDB
      await saveFormData('fertilizacion', JSON.parse(JSON.stringify(this.fertilizacion)));
      alert('✅ Fertilización guardada localmente');
      
      // Reiniciar el formulario después de guardar
      this.fertilizacion = {
        local_id: uuidv4(), // Generar nuevo ID para el próximo registro
        fecha_fertilizacion: '',
        fertilizantes: [{
          local_id: uuidv4(),
          fecha_aplicacion: '',
          nombre: '',
          otro_fertilizante: '',
          cantidad: '',
          unidad_medida: '',
        }],
      };
      await this.loadLocalFertilizaciones(); // Recargar la lista de fertilizaciones locales
    },
    async sincronizar() {
      if (!this.isOnline) {
        alert('No hay conexión a internet para sincronizar.');
        return;
      }

      if (this.localFertilizaciones.length === 0) {
        alert('No hay datos de fertilización guardados localmente para sincronizar.');
        return;
      }

      console.log('Iniciando sincronización de fertilizaciones...');
      const submissionsToSend = this.localFertilizaciones.map(fert => ({
        formName: 'fertilizacion',
        formData: fert, // Envía el objeto completo de fertilización
        local_id: fert.local_id // Para identificar el registro en el backend
      }));

      try {
        const response = await fetch('/sync-offline-data', { // Ajusta esta ruta si es diferente
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          },
          body: JSON.stringify({ submissions: submissionsToSend }), // Envía el array de submissions
        });

        const result = await response.json();
        console.log('Resultado de sincronización:', result);

        if (response.ok) {
          let allSuccess = true;
          let syncedLocalIds = [];
          for (const res of result.results) {
            if (res.success) {
              syncedLocalIds.push(res.id); // Recopila los local_id exitosos
            } else {
              allSuccess = false;
              console.error(`Error al sincronizar fertilización ${res.id}:`, res.message, res.errors);
              alert(`Error al sincronizar fertilización ${res.id}: ${res.message}\nErrores: ${res.errors ? res.errors.join(', ') : 'N/A'}`);
            }
          }

          if (allSuccess) {
            await clearStore('fertilizacion'); // Limpia todos los registros de 'fertilizacion' en 'submissions'
            alert('✅ Todas las fertilizaciones locales sincronizadas con éxito y eliminadas localmente.');
          } else {
            alert('⚠️ Algunas fertilizaciones no pudieron sincronizarse. Revisa la consola y el log del servidor para más detalles. Los datos fallidos permanecen localmente.');
          }
          await this.loadLocalFertilizaciones(); // Recargar la lista de fertilizaciones locales después de la sincronización
        } else {
          console.error('Error en la respuesta del servidor durante la sincronización:', result);
          alert('Error en la sincronización: ' + (result.message || 'Error desconocido del servidor.'));
        }
      } catch (error) {
        console.error('Error de red o inesperado durante la sincronización:', error);
        alert('Error de red o inesperado durante la sincronización. Revisa la consola.');
      }
    },
    irAPolinizacion() {
      this.$router.push(`/polinizacion?visita_id=${this.visitaId}`);
    },
    volver() {
      this.$router.push('/area'); // Volver al formulario de área offline
    },
async cargarAreasDeDB(idVisita) {

    const todasLasAreas = await getAllDataFromStore('area');

    this.listaAreas = todasLasAreas.filter(area =>
        String(area.visita_id) === String(idVisita)
    );

    console.log("ÁREAS ENCONTRADAS:", this.listaAreas);

}
    
    
  },
};
</script>

<style scoped>
@import '../styles/offline.css';

.offline-form-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 25px;
}

.visita-info-card {
  margin-bottom: 20px;
}

.visita-info-card .card-header {
  font-weight: bold;
  background:#f8fafc;
    border-bottom:1px solid #e5e7eb;
}

.area-form-group {
  border: 1px solid #dee2e6;
  border-radius: 8px;
  padding: 20px;
  background-color: #f8f9fa;
  margin-bottom: 25px;
}

.form-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
  padding-bottom: 10px;
  border-bottom: 1px solid #dee2e6;
}

.button-group {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  margin-top: 25px;
}
.offline-container{
    width:100%;
    max-width:1400px;

    margin:20px auto;

    padding:30px;

    background:linear-gradient(
        180deg,
        #edf8ee 0%,
        #f8fcf8 100%
    );

    border-radius:24px;

    box-shadow:
        0 10px 35px rgba(0,0,0,.08);

    min-height:100vh;
}
@media (max-width: 768px) {
   .offline-container{

      width:100%;

      margin:0;

      padding:15px;

      border-radius:0;

  }

  .button-group {
    flex-direction: column;
  }
  
  .button-group .btn {
    width: 100%;
    margin-bottom: 5px;
  }
}

.card {
  margin-bottom: 20px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.list-group-item {
  padding: 10px 15px;
  border-left: 0;
  border-right: 0;
}

.form-group {
  margin-bottom: 15px;
}

.form-label {
  font-weight: 500;
  margin-bottom: 5px;
  display: block;
}

.badge {
  font-size: 0.875em;
}

/* ESTILOS MEJORADOS PARA LA TARJETA DE VISITA */

.visita-card-theme {
  border: none;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(139, 195, 74, 0.15);
  overflow: hidden;
  background: linear-gradient(135deg, #ffffff 0%, #f8fff8 100%);
}

.visita-header {
  background:#0f172a;
  color:white;
  padding: 20px 25px;
  border-bottom: 3px solid #ffd54f;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.visita-icon {
  font-size: 2rem;
  margin-right: 15px;
  background: rgba(255, 255, 255, 0.2);
  padding: 12px;
  border-radius: 12px;
  backdrop-filter: blur(10px);
}

.visita-title h4 {
  font-weight: 700;
  font-size: 1.4rem;
  margin-bottom: 5px;
}
.lote-resumen-card{
    border:none;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.lote-resumen-card .card-header{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    font-weight:600;
    font-size:16px;
    padding:15px 20px;
}

.lote-resumen-card table{
    background:white;
}

.lote-resumen-card th{
    background:#f8f9fa;
    color:#495057;
    font-weight:600;
    white-space:nowrap;
}

.lote-resumen-card td{
    font-weight:500;
    color:#212529;
}

.lote-resumen-card .table td,
.lote-resumen-card .table th{
    padding:14px;
}

.visita-subtitle {
  opacity: 0.9;
  font-size: 0.85rem;
}

.visita-status {
  padding: 8px 16px;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.85rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.status-completed {
  background: rgba(76, 175, 80, 0.9);
  color: white;
}

.status-in-progress {
  background: rgba(255, 193, 7, 0.9);
  color: #5d4037;
}

.status-pending {
  background: rgba(158, 158, 158, 0.9);
  color: white;
}

.visita-body {
  padding: 25px;
}

.info-item {
  display: flex;
  align-items: flex-start;
  margin-bottom: 20px;
  padding: 15px;
  background: rgba(139, 195, 74, 0.05);
  border-radius: 10px;
  border-left: 4px solid #4caf50;
  transition: all 0.3s ease;
}

.info-item:hover {
  background: rgba(139, 195, 74, 0.1);
  transform: translateX(5px);
}

.info-item.full-width {
  border-left-color: #ff9800;
}

.info-icon {
  font-size: 1.3rem;
  color: #4caf50;
  margin-right: 15px;
  padding: 8px;
  background: rgba(76, 175, 80, 0.1);
  border-radius: 8px;
  min-width: 45px;
  text-align: center;
}

.info-item.full-width .info-icon {
  color: #ff9800;
  background: rgba(255, 152, 0, 0.1);
}

.info-content label {
  font-weight: 600;
  color: #2e7d32;
  font-size: 0.85rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 5px;
  display: block;
}

.info-value {
  font-weight: 500;
  color: #37474f;
  margin: 0;
  font-size: 1rem;
}

.visita-footer {
  background: rgba(139, 195, 74, 0.08);
  border-top: 1px solid rgba(139, 195, 74, 0.2);
  padding: 15px 25px;
  font-size: 0.85rem;
}

.visita-id {
  background: rgba(76, 175, 80, 0.1);
  padding: 4px 12px;
  border-radius: 12px;
  color: #2e7d32;
  font-weight: 600;
  font-size: 0.8rem;
}

/* ESTILOS MEJORADOS PARA EL BOTÓN */
.btn-palma {
  background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
  color: white;
  border: none;
  border-radius: 10px;
  padding: 12px 25px;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
}

.btn-palma:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
  background: linear-gradient(135deg, #43a047 0%, #1b5e20 100%);
  color: white;
}

.page-header{

    background:white;

    padding:25px;

    border-radius:20px;

    margin-bottom:25px;

    box-shadow:
      0 4px 20px rgba(0,0,0,.06);
}

.page-header h1{

    margin:0;

    font-size:32px;

    font-weight:700;

    color:#14532d;
}

.page-header p{

    margin-top:5px;

    color:#64748b;
}


.info-box-general{

    background:white;

    border-radius:16px;

    padding:18px;

    border:1px solid #dbe7db;

    height:100%;

    transition:.3s;

    box-shadow:
      0 2px 10px rgba(0,0,0,.04);
}

.info-box-general:hover{

    transform:translateY(-4px);
}

.info-box-general label{

    display:block;

    color:#64748b;

    font-size:13px;

    text-transform:uppercase;

    margin-bottom:10px;
}

.info-value{

    font-size:22px;

    font-weight:700;

    color:#14532d;
}

.card{

    border:none !important;

    border-radius:18px !important;

    overflow:hidden;

    box-shadow:
      0 8px 25px rgba(0,0,0,.06);
}
.form-control,
.form-select{

    min-height:50px;

    border-radius:12px;

    border:1px solid #d8e3d8;
}

.form-control:focus,
.form-select:focus{

    border-color:#22c55e;

    box-shadow:
      0 0 0 .2rem rgba(34,197,94,.15);
}
.btn{

    border-radius:12px;

    min-height:48px;

    font-weight:600;
}
/* RESPONSIVE */
@media (max-width: 768px) {
  .visita-header {
    flex-direction: column;
    text-align: center;
    gap: 15px;
  }
  
  .visita-status {
    align-self: center;
  }
  
  .info-item {
    flex-direction: column;
    text-align: center;
  }
  
  .info-icon {
    margin-right: 0;
    margin-bottom: 10px;
  }
  
  .visita-footer {
    text-align: center;
  }
  
  .visita-footer .d-flex {
    flex-direction: column;
    gap: 10px;
  }
}

/* ANIMACIONES */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.visita-info-card {
  animation: fadeInUp 0.6s ease-out;
}

/* MEJORAS PARA EL TÍTULO PRINCIPAL */
.offline-title {
  background: linear-gradient(135deg, #2e7d32, #4caf50);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-weight: 700;
  font-size: 2rem;
  text-align: center;
  margin-bottom: 2rem;
  position: relative;
}

.offline-title::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 4px;
  background: linear-gradient(135deg, #4caf50, #2e7d32);
  border-radius: 2px;}

  .kpi-card{
   background:white;
    border:none;
    border-radius:16px;
    padding:24px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}
.kpi-card:hover{
    transform:translateY(-3px);
    transition:.3s;
}

.kpi-card small{
  color:#6c757d;
  font-weight:600;
}

.kpi-card h3{
  margin:10px 0;
  font-size:28px;
  font-weight:700;
  color:#2e7d32;
}

.kpi-card span{
  color:#999;
}

.offline-title{
    text-align:center;
    color:#145214;
    font-size:38px;
    font-weight:800;
    letter-spacing:1px;

    margin-bottom:30px;
    padding-bottom:15px;

    position:relative;
}

.offline-title::after{
    content:'';
    position:absolute;
    left:50%;
    transform:translateX(-50%);
    bottom:0;

    width:120px;
    height:4px;

    background:linear-gradient(
        90deg,
        #145214,
        #2ca52c
    );

    border-radius:20px;
}

.offline-title::before{
    content:'📍';
    margin-right:12px;
}
</style>