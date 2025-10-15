<template>
  <div class="offline-container offline-form-container" style="width:1000px !important;background-color: rgba(46, 125, 50, 0.05) !important;">
    <h2 class="offline-title">🌱 Evaluación Cosecha - Registros Previos</h2>
    <div class="row mb-4">
      <div class="col-md-6" v-if="lote && lote.formData">
        <div class="card border-primary mb-3">
          <div class="card-header bg-primary text-white">
            📍 Información del Lote
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><strong>Nombre:</strong> {{ lote.formData.nombre || 'N/A' }}</li>
              <li class="list-group-item"><strong>Área Total:</strong> {{ lote.formData.area_total || '0' }} ha</li>
              <li class="list-group-item"><strong>Ciclos de Cosecha:</strong> {{ lote.formData.ciclos_cosecha || '0' }}</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- 🧾 Módulos previos -->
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
                         <div class="row mb-4"  v-if="lote">
                            <div class="col-md-3">
                              <div class="kpi-card">
                                <small>Nombre Lote</small>
                                <h3>{{ lote.nombre }}</h3>
                                <small>Área Total</small>
                                <h3>{{ lote.area_total }}</h3>
                                <span>Hectáreas</span>
                              </div>
                            </div>

                            <div class="col-md-3">
                              <div class="kpi-card">
                                <small>Producción</small>
                                <h3>{{ lote.produccion_mensual }}</h3>
                                <span>Ton/Mes</span>
                                <small>Palmas Producción</small>
                                <h3>{{ lote.palmas_produccion_total }}</h3>
                                <span>Unidades</span>
                                <small>Palmas Desarrollo</small>
                                <h3>{{ lote.palmas_desarrollo_total }}</h3>
                                <span>Unidades</span>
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
                                <strong>Desarrollo:</strong> {{ calcularTotalDesarrollo() }}
                              </small>
                            </div>
                            <div class="col-md-4">
                              <small class="d-block">
                                <span class="badge bg-success me-2">🌳</span>
                                <strong>Producción:</strong> {{ calcularTotalProduccionPalmas() }}
                              </small>
                            </div>
                            <div class="col-md-4">
                              <small class="d-block">
                                <span class="badge bg-warning me-2">📋</span>
                                <strong>Orden Plantis:</strong> {{ calcularTotalOrdenPlantis() }}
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
          </div>


      <!-- Tarjeta: Fertilizaciones -->
      <div class="col-md-6">
        <div class="card border-primary">
          <div class="card-header bg-primary text-white">
            💧 Fertilizaciones Registradas
          </div>
          <div class="card-body">
            <div v-if="fertilizaciones.length > 0">
              <div v-for="(fert, index) in fertilizaciones" :key="index" class="mb-3">
                <h5>📅 {{ formatDate(fert.fecha_fertilizacion) }}</h5>
                <ul class="list-group">
                  <li v-for="(item, i) in fert.fertilizantes" :key="i" class="list-group-item">
                    <strong>{{ item.nombre }}</strong> - 
                    {{ item.cantidad }} {{ item.unidad_medida }} 
                    <span v-if="item.fecha_aplicacion">(Aplicado: {{ formatDate(item.fecha_aplicacion) }})</span>
                  </li>
                </ul>
              </div>
            </div>
            <p v-else class="text-muted">No hay fertilizaciones registradas</p>
          </div>
        </div>
      </div>

      <div v-if="polinizaciones.length > 0">
        <h4 class="mb-3">Polinizaciones Registradas</h4>
        <div v-for="(poli, index) in polinizaciones" :key="poli.local_id" class="card border-info form-group mb-3">
          <div class="card-header bg-info text-white">
            🌸 Polinización #{{ index + 1 }}
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><strong>Fecha:</strong> {{ poli.fecha }}</li>
              <li class="list-group-item"><strong>N° Pases:</strong> {{ poli.n_pases }}</li>
              <li class="list-group-item"><strong>Ciclos:</strong> {{ poli.ciclos_ronda }}</li>
              <li class="list-group-item"><strong>ANA:</strong> {{ poli.ana }} ({{ poli.tipo_ana }})</li>
              <li class="list-group-item"><strong>Talco:</strong> {{ poli.talco }} kg</li>
            </ul>
          </div>
        </div>
      </div>
      <p v-else class="text-muted">No hay polinizaciones registradas.</p>   

     <!-- Sanidad -->
<div class="col-md-6">
  <div class="card border-danger mb-3">
    <div class="card-header bg-danger text-white">🦠 Sanidad</div>
    <div class="card-body" v-if="sanidad">
      <ul class="list-group list-group-flush">
        <li v-if="(sanidad.formData?.enfermedades || sanidad.enfermedades)?.length > 0" class="list-group-item">
          <h6>Enfermedades:</h6>
          <ul>
            <li v-for="(enf, eIndex) in (sanidad.formData?.enfermedades || sanidad.enfermedades)" :key="eIndex">
              <strong>Nombre:</strong> {{ enf.nombre }}, <strong>Estado:</strong> {{ enf.estado }}%
            </li>
          </ul>
        </li>
        <li v-if="(sanidad.formData?.trampas || sanidad.trampas)?.length > 0" class="list-group-item">
          <h6>Trampas:</h6>
          <ul>
            <li v-for="(trampa, i) in (sanidad.formData?.trampas || sanidad.trampas)" :key="i">
              Ciclos: {{ trampa.ciclos }}, Machos: {{ trampa.machos }}, Hembras: {{ trampa.hembras }}
            </li>
          </ul>
        </li>
      </ul>
    </div>
    <div v-else class="card-body text-muted">Sin sanidad registrada.</div>
  </div>
</div>
 <!-- Tarjeta: Suelo -->
      <div class="col-md-6" v-if="suelo">
        <div class="card border-warning">
          <div class="card-header bg-warning text-white">
            🧪 Suelo
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><strong>Análisis Foliar:</strong> {{ suelo.analisis_foliar || 'N/A' }}</li>
              <li class="list-group-item"><strong>Análisis Suelo:</strong> {{ suelo.alanalisis_suelo || 'N/A' }}</li>
              <li class="list-group-item"><strong>Tipo Suelo:</strong> {{ suelo.tipo_suelo || 'N/A' }}</li>
            </ul>
          </div>
        </div>
   </div>

<div class="container mt-4">
  <h2 class="mb-4">📋 Resumen de Labores Registradas</h2>
  
  <div v-for="(labor, index) in laboresGuardadas" :key="labor.id" class="card mb-4 p-3 shadow-sm border-success">
    <div class="card-header bg-success text-white">
      <h5>Labor #{{ index + 1 }} - Planta: {{ labor.data.tipo_planta || 'No especificado' }}</h5>
    </div>

    <div class="card-body">
      <div class="row mb-3">
        <div class="col-6">
          <strong>Ubicación Hoja:</strong> {{ labor.data.lugar_ubicacion_hoja || '-' }}
        </div>
      </div>

      <div v-for="(config, key) in criteriosConfig" :key="key" class="mt-3 p-2 border rounded">
        <div class="d-flex justify-content-between">
          <strong>{{ config.titulo }}</strong>
          <span class="badge bg-info">
            Cumplimiento: {{ (labor.data.porcentajes && labor.data.porcentajes[key] !== undefined) ? labor.data.porcentajes[key] : 0 }}%
          </span>
        </div>
        
        </div>
    </div>
  </div>
</div></div>
    <h2 class="offline-title">🌴 Evaluación de Cosecha (Modo Offline)</h2>

    <!-- Contenedor para formularios de evaluación -->
    <div class="evaluacion-container">
      <div 
        v-for="(evaluacion, index) in evaluacionesForms" 
        :key="evaluacion.local_id" 
        class="evaluacion-form-card"
        :data-index="index"
      >
        <div class="form-header">
          <h4>Evaluación #{{ index + 1 }}</h4>
          <button 
            v-if="evaluacionesForms.length > 1"
            type="button" 
            class="remove-evaluacion-btn"
            @click="removeEvaluacionForm(index)"
          >
            ✖️
          </button>
        </div>

        <div class="mb-3">
          <label :for="`evaluaciones_${index}_variedad_fruto`" class="form-label">Variedad del fruto:</label>
          <select 
            :id="`evaluaciones_${index}_variedad_fruto`" 
            v-model="evaluacion.variedad_fruto" 
            class="form-select" 
            required
            @change="toggleConformacion(index)"
          >
            <option value="">Seleccione</option>
            <option value="guinense">Guinense</option>
            <option value="hibrido">Híbrido</option>
          </select>
        </div>

        <div class="mb-3">
          <label :for="`evaluaciones_${index}_cantidad_racimos`" class="form-label">Cantidad de racimos:</label>
          <input 
            type="number" 
            :id="`evaluaciones_${index}_cantidad_racimos`"
            v-model.number="evaluacion.cantidad_racimos" 
            class="form-control" 
            min="0" 
            required
          >
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label :for="`evaluaciones_${index}_verde`" class="form-label">Verde (%):</label>
            <input 
              type="number" 
              :id="`evaluaciones_${index}_verde`"
              v-model.number="evaluacion.verde" 
              class="form-control" 
              min="0" 
              max="100" 
              required
            >
          </div>
          <div class="col-md-6 mb-3">
            <label :for="`evaluaciones_${index}_maduro`" class="form-label">Maduro (%):</label>
            <input 
              type="number" 
              :id="`evaluaciones_${index}_maduro`"
              v-model.number="evaluacion.maduro" 
              class="form-control" 
              min="0" 
              max="100" 
              required
            >
          </div>
          <div class="col-md-6 mb-3">
            <label :for="`evaluaciones_${index}_sobremaduro`" class="form-label">Sobremaduro (%):</label>
            <input 
              type="number" 
              :id="`evaluaciones_${index}_sobremaduro`"
              v-model.number="evaluacion.sobremaduro" 
              class="form-control" 
              min="0" 
              max="100" 
              required
            >
          </div>
          <div class="col-md-6 mb-3">
            <label :for="`evaluaciones_${index}_pedunculo`" class="form-label">Pedúnculo (%):</label>
            <input 
              type="number" 
              :id="`evaluaciones_${index}_pedunculo`"
              v-model.number="evaluacion.pedunculo" 
              class="form-control" 
              min="0" 
              max="100" 
              required
            >
          </div>
        </div>

        <!-- CONFORMACIÓN: visible solo si variedad === 'hibrido' -->
        <div 
          class="mb-3 conformacion-group" 
          :id="`conformacion_group_${index}`"
          :style="{ display: evaluacion.variedad_fruto === 'hibrido' ? 'block' : 'none' }"
        >
          <label class="form-label">Conformación (múltiple):</label>
          <div class="conformacion-multiple" :id="`conformacion_multiple_${index}`">
            <div 
              v-for="clase in CONFORMACION_CLASSES" 
              :key="clase" 
              class="d-flex mb-2 align-items-center"
            >
              <input 
                type="checkbox" 
                class="form-check-input me-2 conformacion-checkbox"
                :data-index="index"
                :id="`conformacion_${index}_${escapeForId(clase)}`"
                :value="clase"
                :checked="evaluacion.conformacion_seleccionadas.includes(clase)"
                @change="updateConformacionCheckbox(index, clase, $event)"
              >
              <label :for="`conformacion_${index}_${escapeForId(clase)}`" class="me-2 mb-0">{{ clase }}</label>
              <input 
                v-if="evaluacion.conformacion_seleccionadas.includes(clase)"
                type="number" 
                min="0" 
                max="100" 
                class="form-control conformacion-percent"
                style="width: 100px;"
                placeholder="%"
                :data-clase="clase"
                :data-index="index"
                :value="evaluacion.conformacion_porcentajes[clase] || ''"
                @input="updateConformacionPercent(index, clase, $event.target.value)"
              >
            </div>
          </div>

          <!-- hidden input que recibe el string final -->
          <input type="hidden" :id="`evaluaciones_${index}_conformacion`" v-model="evaluacion.conformacion_string">
          
          <div class="conformacion-preview mt-2" v-if="evaluacion.conformacion_string">
            <small><strong>Cadena generada:</strong> {{ evaluacion.conformacion_string }}</small>
          </div>
        </div>

        <div class="mb-3">
          <label :for="`evaluaciones_${index}_observaciones`" class="form-label">Observaciones (Opcional):</label>
          <textarea 
            :id="`evaluaciones_${index}_observaciones`"
            v-model="evaluacion.observaciones" 
            class="form-control" 
            rows="2"
          ></textarea>
        </div>
      </div>
    </div>

    <button 
      type="button" 
      class="btn btn-info mb-3" 
      @click="addEvaluacionForm"
    >
      + Añadir Otra Evaluación
    </button>

    <div class="button-group">
      <button type="button" class="btn btn-primary" @click="guardarEvaluaciones">
        💾 Guardar evaluación
      </button>
      <button type="button" class="btn btn-success" @click="irAFirmas">
        📌 Finalizar Visita
      </button>
      
      <button type="button" class="btn btn-secondary" @click="$router.go(-1)">
        Cancelar
      </button>
    </div>

    <!-- Mostrar evaluaciones guardadas localmente -->
    <div v-if="evaluacionesGuardadas.length > 0" class="mt-4">
      <hr>
      <h4 class="offline-subtitle">📋 Evaluaciones registradas</h4>

      <div 
        v-for="(evaluacionEntry, index) in evaluacionesGuardadas" 
        :key="index" 
        class="list-group mb-4 evaluacion-info-card"
      >
        <li class="list-group-item d-flex justify-content-between">
          <span>Variedad del fruto</span>
          <strong>{{ ucfirst(evaluacionEntry.variedad_fruto) }}</strong>
        </li>
        <li class="list-group-item">
          <span><strong>Cantidad de racimos:</strong></span>
          <p>{{ evaluacionEntry.cantidad_racimos || '0' }}</p>
        </li>
        <li v-for="campo in ['verde', 'maduro', 'sobremaduro', 'pedunculo']" :key="campo" class="list-group-item d-flex justify-content-between">
          <span>{{ evaluacionLabels[campo] }}</span>
          <strong>{{ evaluacionEntry[campo] || '0' }}%</strong>
        </li>
        <li v-if="evaluacionEntry.variedad_fruto === 'hibrido'" class="list-group-item">
          <span><strong>Conformación:</strong></span>
          <div class="mt-2">
            <strong>{{ evaluacionEntry.conformacion || 'No especificada' }}</strong>
          </div>
        </li>
        <li class="list-group-item">
          <span><strong>Observaciones:</strong></span>
          <p>{{ evaluacionEntry.observaciones || 'No registradas' }}</p>
        </li>
        <div class="button-group mt-2 d-flex justify-content-end">
          <button 
            type="button" 
            class="btn btn-warning btn-sm me-2"
            @click="editarEvaluacion(index)"
          >
            ✏️ Editar este registro
          </button>
          <button 
            type="button" 
            class="btn btn-danger btn-sm"
            @click="eliminarEvaluacion(index)"
          >
            🗑️ Eliminar
          </button>
        </div>
      </div>
      <div class="button-group">
        <button type="button" class="btn btn-secondary" @click="$router.go(-1)">
          ⬅️ Volver
        </button>
      </div>
    </div>
    <div v-else>
      <p class="text-muted text-center mt-4">No se han registrado evaluaciones de cosecha aún.</p>
    </div>
  </div>
</template>

<script>
import InfoCard from '../../components/InfoCard.vue';
import { getFormDataByVisita, saveFormData, getAllDataFromStore, deleteDataFromStore } from '../store/indexeddb';

export default {
  components: { InfoCard },
  data() {
    return {
      visitaId: null,
      loteId: null,
      areas: [],
      areasInfo: [],
      fertilizaciones: [],
      polinizaciones: [],
      sanidad: null,
      suelo: null,
      laboresCultivo: [],
      laboresGuardadas: [],
      evaluacionesForms: [],
      evaluacionesGuardadas: [],
      canSync: navigator.onLine,
      
      // Clases disponibles para conformación (igual que online)
      CONFORMACION_CLASSES: ['clase 1', 'clase 2', 'clase 3', 'clase 4'],
      
      // Etiquetas para mostrar
      evaluacionLabels: {
        'variedad_fruto': 'Variedad del fruto',
        'cantidad_racimos': 'Cantidad de racimos',
        'verde': 'Verde',
        'maduro': 'Maduro',
        'sobremaduro': 'Sobremaduro',
        'pedunculo': 'Pedúnculo',
        'conformacion': 'Conformación',
      },
      
      camposLabores: {
        polinizacion: 'Polinización',
        limpieza_calle: 'Limpieza Calle',
        limpieza_plato: 'Limpieza Plato',
        poda: 'Poda',
        fertilizacion: 'Fertilización',
        enmiendas: 'Enmiendas',
        ubicacion_tusa_fibra: 'Ubicación Tusa/Fibra',
        ubicacion_hoja: 'Hoja en Barrera',
        lugar_ubicacion_hoja: 'Hoja en Plato',
        plantas_nectariferas: 'Plantas Nectaríferas',
        cobertura: 'Cobertura',
        labor_cosecha: 'Labor Cosecha',
        calidad_fruta: 'Calidad Fruta',
        recoleccion_fruta: 'Recolección Fruta',
        drenajes: 'Drenajes'
      },
      diseaseFieldMapInvertido: {
        'opsophanes': 'Opsophanes',
        'pudricion_cogollo': 'Pudrición del cogollo',
        'raspador': 'Raspador',
        'palmarum': 'Palmarum',
        'strategus': 'Strategus',
        'leptopharsa': 'Leptopharsa',
        'pestalotiopsis': 'Pestalotiopsis',
        'pudricion_basal': 'Pudrición basal',
        'pudricion_estipe': 'Pudrición estipe',
        'vaso_de_escoba': 'Vaso de escoba',
        'lignina': 'Lignina',
        'hojas_rojas': 'Hojas rojas',
        'anillos': 'Anillos',
        'corte_en_v': 'Corte en V'
      },
      criteriosConfig: {
        labor_polinizacion: { titulo: '1. Polinización', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Realiza apertura de bráctea mayor al 80% de la flor' },
            { index: 2, texto: 'Se evidencian racimos con conformación mayor al 70%' },
            { index: 3, texto: 'Lleva registro de campo de la labor' }
        ]},
        limpieza_calle: { titulo: '2. Limpieza de calles', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Realiza corte de malezas en el área de la calle' },
            { index: 2, texto: 'El ancho de la calle permite la ejecución' },
            { index: 3, texto: 'El alto de la cobertura no supera los 20 cm' }
        ]},
        limpieza_plato: { titulo: '3. Limpieza de plato', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Ancho adecuado (1,5 a 2 m)' },
            { index: 2, texto: 'Libre de hojas y residuos' },
            { index: 3, texto: 'Se realiza recolección de pepa' }
        ]},
        poda: { titulo: '4. Poda', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Corte a no más de 4 cm del estípite' },
            { index: 2, texto: 'Cantidad adecuada de hojas' },
            { index: 3, texto: 'No menos de 36 hojas funcionales' }
        ]},
        fertilizacion: { titulo: '5. Fertilización y enmiendas', tipo: 'checkbox', ponderacion: 25.0, opciones: [
            { index: 1, texto: 'Plan según análisis' },
            { index: 2, texto: 'Realiza aplicación de enmiendas' },
            { index: 3, texto: 'Aplicación en forma y lugar correcto' },
            { index: 4, texto: 'Lleva registros' }
        ]},
        ubicacion_tusa_fibra: { titulo: '6. Ubicación de biomasa', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Lleva registros' },
            { index: 2, texto: 'Aplicación alrededor del plato' },
            { index: 3, texto: 'Distribución uniforme' }
        ]},
        ubicacion_hoja: { titulo: '7. Ubicación de la hoja', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Aprovechamiento materia orgánica' },
            { index: 2, texto: 'Ubicación en palera' },
            { index: 3, texto: 'Cortes y disposición adecuada' }
        ]},
        plantas_nectariferas: { titulo: '8. Plantas nectaríferas', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Área de producción' },
            { index: 2, texto: 'Plantas establecidas' },
            { index: 3, texto: 'Mantenimiento realizado' }
        ]},
        cobertura: { titulo: '9. Cobertura', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Cobertura establecida' },
            { index: 2, texto: 'Ubicación calle palera' },
            { index: 3, texto: 'No cuenta con cobertura' }
        ]},
        labor_cosecha: { titulo: '10. Labor de cosecha', tipo: 'checkbox', ponderacion: 20.0, opciones: [
            { index: 1, texto: 'Diligencia registros' },
            { index: 2, texto: 'Corte adecuado de hojas' },
            { index: 3, texto: 'Dispone hojas cortadas' },
            { index: 4, texto: 'Recolección de pepa' },
            { index: 5, texto: 'Recolección de todos los racimos' }
        ]},
        labor_recoleccion_fruta: { titulo: '11. Recolección de la fruta', tipo: 'select', opciones: [
            { index: 1, texto: 'Mismo día (100%)', valorPorcentaje: 100 },
            { index: 2, texto: '1 a 2 días después (50%)', valorPorcentaje: 50 },
            { index: 3, texto: '3 o más días (0%)', valorPorcentaje: 0 }
        ]},
        drenajes: { titulo: '12. Drenajes', tipo: 'checkbox', ponderacion: 33.3333, opciones: [
            { index: 1, texto: 'Cuenta con sistema de drenajes' },
            { index: 2, texto: 'Mantenimiento realizado' },
            { index: 3, texto: 'Cuenta con paso mular' }
        ]}
      },
    };
  },
  watch: {
    '$route.params.visitaId': {
      handler(newVal, oldVal) {
        if (newVal) {
          this.visitaId = newVal;
          this.cargarDatosPrevios(); // Recarga los datos cuando cambia la ID
        }
      },
      immediate: true // Ejecuta la lógica apenas se crea el componente
    }
  },
  async mounted() {
    this.visitaId = this.$route.params.visitaId;
    this.loteId = this.$route.params.loteId;
    const all = await getAllDataFromStore('labores_cultivo');
    // Filtramos para que solo muestre las de esta visita
    this.laboresGuardadas = all.filter(l => l.visita_id == this.visitaId);
    console.log("VISITA:", this.visitaId);
    console.log("LOTE:", this.loteId);
    this.sanidad = await getFormDataByVisita('sanidad', this.visitaId);

    await this.cargarDatosPrevios();
    // Cargar datos previos
    // Cargar evaluaciones existentes
    await this.loadEvaluacionesExistentes();    
    // Si no hay evaluaciones, añadir una por defecto
    if (this.evaluacionesForms.length === 0) {
      this.addEvaluacionForm();
    }

    window.addEventListener('online', this.updateOnlineStatus);
    window.addEventListener('offline', this.updateOnlineStatus);
  },
  beforeUnmount() {
    window.removeEventListener('online', this.updateOnlineStatus);
    window.removeEventListener('offline', this.updateOnlineStatus);
  },
  methods: {
     async cargarDatosPrevios() {
      try {
        const visitaId = this.visitaId;
        const vId = String(this.visitaId);
        // Cargar áreas
        const allAreas = await getAllDataFromStore('area');
        this.areasInfo = allAreas.filter(a => a.visita_id == visitaId);

        //fertilizaciones 
        const allFertilizaciones = await getAllDataFromStore('fertilizacion');
        this.fertilizaciones = allFertilizaciones.filter(fert => fert.visita_id == this.visitaId);

        // Cargar polinizaciones (¡Asegúrate de usar la variable correcta!)
        const allPoli = await getAllDataFromStore('polinizacion');
        this.polinizaciones = allPoli.filter(p => p.visita_id == visitaId);


        const allLotes = await getAllDataFromStore('lotes');
    // Si necesitas filtrar por algun ID relacionado al lote en la visita:
        this.lote = allLotes.find(l => l.id == this.loteId) || null;
        console.log("Lote cargado:", this.lote);
  
        // Cargar Suelo (Objeto único)
        const allSuelos = await getAllDataFromStore('suelo');
        const sueloEncontrado = allSuelos.find(s => s.visita_id == visitaId);
        
       console.log("DEBUG: Iniciando carga de labores con ID:", vId);

    const allSanidades = await getAllDataFromStore('sanidad');
    const sanidadEncontrada = allSanidades.find(s => String(s.visita_id) === vId);
    
    // AQUÍ LA CLAVE: Si tiene formData, lo extraemos para que sea más fácil de usar
    if (sanidadEncontrada && sanidadEncontrada.formData) {
        this.sanidad = sanidadEncontrada.formData;
        // Si necesitas el objeto completo original, usa otra variable: this.sanidadCompleta = sanidadEncontrada;
    } else {
        this.sanidad = sanidadEncontrada || null;
    }

    const allLabores = await getAllDataFromStore('labores_cultivo');
    console.log("DEBUG: TOTAL DE LABORES EN LA BASE DE DATOS:", allLabores);

    // ASIGNACIÓN DIRECTA (Solo para probar)
    this.laboresGuardadas = allLabores.map(labor => ({
        id: labor.id,
        data: labor.formData || labor
    }));
    console.log("DEBUG: Labores asignadas a la vista:", this.laboresGuardadas);




        this.suelo = sueloEncontrado || null;

        
      } catch (error) {
        console.error('Error cargando datos:', error);
      }
    },
    getOrdenPlantisBadgeClass(estado) {
      return estado === 'produccion' ? 'bg-success' : 'bg-info';
    },
    
    getEstadoBadgeClass(estado) {
      return estado === 'produccion' ? 'bg-success' : 'bg-info';
    },
    
    getInformacionGeneral(campo) {
      if (this.areas && this.areas.length > 0) {
        return this.areas[0][campo] || 'N/A';
      }
      return 'N/A';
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

    updateOnlineStatus() {
      this.canSync = navigator.onLine;
    },
    
    async loadDatosPrevios() {
      try {
        // Cargar todas las áreas
        const allAreas = await getAllDataFromStore('area') || [];
        this.areas = allAreas.filter(area => area.visita_id == this.visitaId);
        
        // Cargar fertilizaciones
        const allFertilizaciones = await getAllDataFromStore('fertilizacion') || [];
        this.fertilizaciones = allFertilizaciones.filter(f => f.visita_id == this.visitaId);
        
        // Cargar polinizaciones
        const allPolinizaciones = await getAllDataFromStore('polinizacion') || [];
        this.polinizaciones = allPolinizaciones.filter(p => p.visita_id == this.visitaId);
        
        // Cargar sanidad
        const allSanidad = await getAllDataFromStore('sanidad') || [];
        this.sanidad = allSanidad.find(s => s.visita_id == this.visitaId) || null;
        
        // Cargar suelo
        const allSuelos = await getAllDataFromStore('suelo') || [];
        this.suelo = allSuelos.find(s => s.visita_id == this.visitaId) || null;
        
        // Cargar labores de cultivo
        const allLabores = await getAllDataFromStore('labores_cultivo') || [];
        this.laboresCultivo = allLabores.filter(l => l.visita_id == this.visitaId);
        
      } catch (error) {
        console.error('Error cargando datos previos:', error);
        this.areas = [];
        this.fertilizaciones = [];
        this.polinizaciones = [];
        this.laboresCultivo = [];
      }
    },
    
    formatDate(dateString) {
      if (!dateString) return 'N/A';
      try {
        const date = new Date(dateString);
        return isNaN(date.getTime()) ? 'Fecha inválida' : 
          date.toLocaleDateString('es-ES', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
          });
      } catch {
        return 'N/A';
      }
    },
    
    async loadEvaluacionesExistentes() {
      try {
        const evaluaciones = await getAllDataFromStore('evaluacion_cosecha') || [];
        if (evaluaciones.length > 0) {
          this.evaluacionesGuardadas = evaluaciones
            .filter(e => e.visita_id == this.visitaId)
            .sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0));
        }
      } catch (error) {
        console.error('Error cargando evaluaciones existentes:', error);
      }
    },
    
    addEvaluacionForm(data = {}) {
      const newEvaluacion = {
        local_id: Date.now().toString(),
        visita_id: this.visitaId,
        variedad_fruto: data.variedad_fruto || '',
        cantidad_racimos: data.cantidad_racimos || '',
        verde: data.verde || '',
        maduro: data.maduro || '',
        sobremaduro: data.sobremaduro || '',
        pedunculo: data.pedunculo || '',
        // Nuevas propiedades para conformación múltiple
        conformacion_string: data.conformacion || '', // String final que se guardará
        conformacion_seleccionadas: [], // Array de clases seleccionadas
        conformacion_porcentajes: {}, // Objeto con porcentajes por clase
        observaciones: data.observaciones || '',
        created_at: new Date().toISOString()
      };

      // Inicializar el objeto de porcentajes
      this.CONFORMACION_CLASSES.forEach(clase => {
        newEvaluacion.conformacion_porcentajes[clase] = '';
      });

      // Si hay datos de conformación, parsearlos
      if (data.conformacion && data.conformacion.trim() !== '') {
        this.preloadConformacionData(newEvaluacion, data.conformacion);
      }

      this.evaluacionesForms.push(newEvaluacion);
    },
    
    removeEvaluacionForm(index) {
      if (!confirm('¿Estás seguro de que quieres eliminar este bloque de formulario de evaluación?')) return;
      this.evaluacionesForms.splice(index, 1);
      if (this.evaluacionesForms.length === 0) {
        this.addEvaluacionForm();
      }
    },
    
    toggleConformacion(index) {
      const evaluacion = this.evaluacionesForms[index];
      if (evaluacion.variedad_fruto !== 'hibrido') {
        // Limpiar datos de conformación
        evaluacion.conformacion_seleccionadas = [];
        this.CONFORMACION_CLASSES.forEach(clase => {
          evaluacion.conformacion_porcentajes[clase] = '';
        });
        evaluacion.conformacion_string = '';
      }
    },
    
    updateConformacionCheckbox(index, clase, event) {
      const evaluacion = this.evaluacionesForms[index];
      const isChecked = event.target.checked;
      
      if (isChecked) {
        if (!evaluacion.conformacion_seleccionadas.includes(clase)) {
          evaluacion.conformacion_seleccionadas.push(clase);
        }
      } else {
        evaluacion.conformacion_seleccionadas = evaluacion.conformacion_seleccionadas.filter(c => c !== clase);
        evaluacion.conformacion_porcentajes[clase] = '';
      }
      this.updateConformacionString(index);
    },
    
    updateConformacionPercent(index, clase, value) {
      const evaluacion = this.evaluacionesForms[index];
      evaluacion.conformacion_porcentajes[clase] = value;
      this.updateConformacionString(index);
    },
    
    updateConformacionString(index) {
      const evaluacion = this.evaluacionesForms[index];
      if (evaluacion.variedad_fruto !== 'hibrido') {
        evaluacion.conformacion_string = '';
        return;
      }
      
      const parts = [];
      evaluacion.conformacion_seleccionadas.forEach(clase => {
        let porcentaje = evaluacion.conformacion_porcentajes[clase];
        if (porcentaje === '' || porcentaje === null || porcentaje === undefined) {
          porcentaje = '0';
        }
        
        // normalizar y evitar valores incorrectos
        let n = parseFloat(porcentaje);
        if (isNaN(n)) n = 0;
        if (n < 0) n = 0;
        if (n > 100) n = 100;
        
        parts.push(`${clase}:${n}%`);
      });
      
      evaluacion.conformacion_string = parts.join(', ');
    },
    
    preloadConformacionData(evaluacion, conformacionString) {
      // Parsea un string como "clase 1:20%, clase 3:50%"
      const pairs = conformacionString.split(',').map(s => s.trim()).filter(s => s.length > 0);
      const map = {};
      
      pairs.forEach(pair => {
        const [rawClase, rawPercent] = pair.split(':').map(x => x && x.trim());
        if (!rawClase) return;
        
        let percent = '';
        if (rawPercent) {
          percent = rawPercent.replace('%', '').trim();
        }
        map[rawClase] = percent;
      });

      // Setear checkboxes y percent inputs
      this.CONFORMACION_CLASSES.forEach(clase => {
        if (map.hasOwnProperty(clase)) {
          evaluacion.conformacion_seleccionadas.push(clase);
          evaluacion.conformacion_porcentajes[clase] = map[clase] || '';
        }
      });
      
      // Actualizar el string
      this.updateConformacionStringForEvaluacion(evaluacion);
    },
    
    updateConformacionStringForEvaluacion(evaluacion) {
      if (evaluacion.variedad_fruto !== 'hibrido') {
        evaluacion.conformacion_string = '';
        return;
      }
      
      const parts = [];
      evaluacion.conformacion_seleccionadas.forEach(clase => {
        let porcentaje = evaluacion.conformacion_porcentajes[clase];
        if (porcentaje === '' || porcentaje === null || porcentaje === undefined) {
          porcentaje = '0';
        }
        
        let n = parseFloat(porcentaje);
        if (isNaN(n)) n = 0;
        if (n < 0) n = 0;
        if (n > 100) n = 100;
        
        parts.push(`${clase}:${n}%`);
      });
      
      evaluacion.conformacion_string = parts.join(', ');
    },
    
    escapeForId(str) {
      return str.replace(/\s+/g, '_').replace(/[^A-Za-z0-9_]/g, '');
    },
    
    ucfirst(str) {
      return str ? str.charAt(0).toUpperCase() + str.slice(1) : '';
    },
    
    async guardarEvaluaciones() {
      try {
        // Validar al menos una variedad de fruto seleccionada
        const hasValidForm = this.evaluacionesForms.some(e => e.variedad_fruto);
        if (!hasValidForm) {
          alert('Seleccione al menos una variedad de fruto');
          return;
        }

        // Validar porcentajes de conformación si es híbrido
        for (const evaluacion of this.evaluacionesForms) {
          if (evaluacion.variedad_fruto === 'hibrido' && 
              evaluacion.conformacion_seleccionadas.length > 0) {
            
            // Verificar que todas las clases seleccionadas tengan porcentaje
            const faltanPorcentajes = evaluacion.conformacion_seleccionadas.some(
              clase => !evaluacion.conformacion_porcentajes[clase] && 
                      evaluacion.conformacion_porcentajes[clase] !== 0
            );
            
            if (faltanPorcentajes) {
              alert(`Para la evaluación con híbrido, debe especificar porcentaje para todas las clases seleccionadas`);
              return;
            }
          }
        }

        // Guardar cada evaluación
        for (const evaluacion of this.evaluacionesForms) {
          if (evaluacion.variedad_fruto) {
            const evaluacionToSave = {
              ...evaluacion,
              // Convertir campos numéricos
              cantidad_racimos: parseInt(evaluacion.cantidad_racimos) || 0,
              verde: parseInt(evaluacion.verde) || null,
              maduro: parseInt(evaluacion.maduro) || null,
              sobremaduro: parseInt(evaluacion.sobremaduro) || null,
              pedunculo: parseInt(evaluacion.pedunculo) || null,
              // Usar el string generado para conformacion
              conformacion: evaluacion.variedad_fruto === 'hibrido' ? evaluacion.conformacion_string : null,
              // No guardar las propiedades temporales en IndexedDB
              created_at: evaluacion.created_at || new Date().toISOString(),
              updated_at: new Date().toISOString()
            };
            
            // Eliminar propiedades temporales antes de guardar
            delete evaluacionToSave.conformacion_string;
            delete evaluacionToSave.conformacion_seleccionadas;
            delete evaluacionToSave.conformacion_porcentajes;
            
            await saveFormData('evaluacion_cosecha', evaluacionToSave);
          }
        }
        
        alert('Evaluaciones guardadas correctamente');
        await this.loadEvaluacionesExistentes();
        
        // Limpiar el formulario después de guardar
        this.evaluacionesForms = [];
        this.addEvaluacionForm();
        
      } catch (error) {
        console.error('Error al guardar evaluaciones:', error);
        alert('Error al guardar: ' + error.message);
      }
    },
    
    editarEvaluacion(index) {
      const evaluacion = this.evaluacionesGuardadas[index];
      
      // Cargar la evaluación en el formulario
      this.addEvaluacionForm({
        ...evaluacion,
        conformacion: evaluacion.conformacion || ''
      });
      
      // Opcional: Eliminar la evaluación de la lista después de cargarla
      // this.evaluacionesGuardadas.splice(index, 1);
    },
    
    async eliminarEvaluacion(index) {
      if (!confirm('¿Deseas eliminar este registro de Evaluación?')) return;
      
      try {
        const evaluacion = this.evaluacionesGuardadas[index];
        if (evaluacion.local_id) {
          await deleteDataFromStore('evaluacion_cosecha', evaluacion.local_id);
          this.evaluacionesGuardadas.splice(index, 1);
          alert('Registro eliminado correctamente');
        }
      } catch (error) {
        console.error('Error eliminando evaluación:', error);
        alert('Error al eliminar el registro');
      }
    },
    
    irAFirmas() {
      const vId = this.$route.params.visitaId;
      const lId = this.$route.params.loteId;

      if (!vId || !lId) {
          alert("Error: Faltan datos de visita o lote.");
          return;
      }

      console.log("VISITA:", vId);
      console.log("LOTE:", lId);

      this.$router.push({
          name: 'FirmasForm',
          params: {
              visitaId: vId,
              loteId: lId
          }
      });
    },
    
    async sincronizar() {
      if (!this.canSync) {
        alert('No hay conexión a internet');
        return;
      }
      alert('Sincronización iniciada...');
      // Aquí iría tu lógica de sincronización
    }
  }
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

/* ===== REDISEÑO EMPRESARIAL RESPONSIVE ===== */
.offline-container{
    width:100%;
    max-width:500px;
    margin:20px auto;
    padding:30px;
    background:linear-gradient(180deg,#edf8ee 0%,#f8fcf8 100%);
    border-radius:24px;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
    margin-left: -250px;
}

@media (max-width:768px){
 .offline-container{
    width:25%;
    margin:0;
    padding:15px;
    border-radius:0;
    margin-left:-250px;
 }
}

.info-box-general{
    background:#fff;
    border-radius:16px;
    padding:18px;
    border:1px solid #dbe7db;
    height:100%;
    box-shadow:0 2px 10px rgba(0,0,0,.04);
}

.card{
    border:none !important;
    border-radius:18px !important;
    overflow:hidden;
}

.form-control,.form-select{
    min-height:48px;
    border-radius:12px;
}

.btn{
    border-radius:12px;
}

</style>