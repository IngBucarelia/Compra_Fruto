<template>
  <div class="offline-container offline-form-container">
    <h2 class="offline-title">📋 Revisión Final de Formulario (Modo Offline)</h2>
   <div class="row mb-4">
    <!-- Contenedor principal para las secciones, para que se apilen correctamente -->
    <div class="all-sections-container">
      <!-- INFORMACIÓN DE LA VISITA -->

<div
    v-if="visitaInfo"
    class="card shadow-sm border-0 mb-4"
>

    
<!-- ====== SECCIÓN: INFORMACIÓN GENERAL DE LA FINCA ====== -->
<div class="card shadow-sm border-success mb-4" v-if="lotesData && lotesData.length > 0">
  <div class="card-header bg-success text-white">
    <h5 class="mb-0">
      <i class="fas fa-chart-bar me-2"></i>
      Información General de la Finca (Totales)
    </h5>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-12">
        <h6 class="mb-3 text-primary">
          <i class="fas fa-tag me-2"></i>
          Lote Base: {{ calcularTotalesFinca().nombreLote }}
        </h6>
        <div class="row">
          <div class="col-md-4">
            <div class="info-box-general mb-3">
              <label class="fw-bold">
                <i class="fas fa-ruler-combined me-2"></i>
                Área Total:
              </label>
              <div class="info-value">
                {{ calcularTotalesFinca().areaTotal }} Ha
              </div>
              <small class="text-muted">
                (Prod: {{ calcularTotalesFinca().haProduccionTotal }} Ha + Des: {{ calcularTotalesFinca().haDesarrolloTotal }} Ha)
              </small>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-box-general mb-3">
              <label class="fw-bold">
                <i class="fas fa-tree me-2"></i>
                Total Palmas:
              </label>
              <div class="info-value">
                {{ calcularTotalesFinca().palmasProduccionTotal + calcularTotalesFinca().palmasDesarrolloTotal }}
              </div>
              <small class="text-muted">
                (Prod: {{ calcularTotalesFinca().palmasProduccionTotal }} + Des: {{ calcularTotalesFinca().palmasDesarrolloTotal }})
              </small>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-box-general mb-3">
              <label class="fw-bold">
                <i class="fas fa-sync-alt me-2"></i>
                Ciclos Cosecha:
              </label>
              <div class="info-value">
                {{ calcularTotalesFinca().ciclosCosecha }}
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-box-general mb-3">
              <label class="fw-bold">
                <i class="fas fa-weight-hanging me-2"></i>
                Prod. Mensual:
              </label>
              <div class="info-value">
                {{ calcularTotalesFinca().produccionMensual }} Ton
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card-header bg-primary text-white">

        <h5 class="mb-0">
            📋 Información de la Visita
        </h5>

    </div>
    <div class="card-body">

        <div class="row g-4">

            <div class="col-12 col-md-6 col-lg-3">

                <div class="info-card">

                    <small>📅 Fecha</small>

                    <h6>{{ visitaInfo.fecha }}</h6>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-3">

                <div class="info-card">

                    <small>👨 Técnico</small>

                    <h6>{{ tecnicoInfo?.name }}</h6>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-3">

                <div class="info-card">

                    <small>🏢 Proveedor</small>

                    <h6>{{ proveedorInfo?.proveedor_nombre }}</h6>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-3">

                <div class="info-card">

                    <small>🌴 Plantación</small>

                    <h6>{{ plantacionInfo?.nombre }}</h6>

                </div>

            </div>

            <div class="col-12 col-md-4">

                <div class="info-card">

                    <small>📍 Ubicación</small>

                    <h6>{{ visitaInfo.ubicacion }}</h6>

                </div>

            </div>

            <div class="col-12 col-md-4">

                <div class="info-card">

                    <small>📋 Tipo de visita</small>

                    <h6>{{ visitaInfo.tipo_visita }}</h6>

                </div>

            </div>

            <div class="col-12 col-md-4">

                <div class="info-card">

                    <small>👤 Recibió la visita</small>

                    <h6>{{ visitaInfo.recibio_visita }}</h6>

                </div>

            </div>

            <div class="col-12">

                <div class="info-card estado-card">

                    <small>Estado</small>

                    <span
                        class="badge bg-success fs-6 px-3 py-2"
                    >
                        {{ visitaInfo.estado }}
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>
      <!-- Áreas -->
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
              <div v-if="areas.length > 0" class="mb-4">
                <div class="card shadow-sm border-success">
                  <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                      <i class="fas fa-chart-bar me-2"></i>
                      Información General de la Finca
                    </h5>
                  </div>
                  <div class="card-body">
                    
                    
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
              <div v-if="areas.length > 0">
                <h5 class="mb-3 mt-4">
                  <i class="fas fa-map-marked-alt me-2"></i>
                  Áreas Individuales ({{ areas.length }})
                </h5>
                
                <div class="row">
                  <div
                    v-for="(area, index) in areas"
                    :key="area.local_id || index"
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

      <!-- Polinizaciones -->
      <div class="card border-info mb-4">
        <div class="card-header bg-info text-white">
          🌸 Polinizaciones Registradas
        </div>
        <div class="card-body">
          <div v-if="polinizaciones && polinizaciones.length > 0">
            <div v-for="(poli, index) in polinizaciones" :key="poli.local_id || index" class="mb-3">
              <h5>Polinización #{{ index + 1 }}</h5>
              <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Fecha:</strong> {{ formatDate(poli.fecha) }}</li>
                <li class="list-group-item"><strong>N° Pases:</strong> {{ poli.n_pases || 'N/A' }}</li>
                <li class="list-group-item"><strong>Ciclos:</strong> {{ poli.ciclos_ronda || 'N/A' }}</li>
                <li class="list-group-item"><strong>ANA:</strong> {{ poli.ana || 'N/A' }} ({{ poli.tipo_ana || 'N/A' }})</li>
                <li class="list-group-item"><strong>Talco:</strong> {{ poli.talco || 'N/A' }} kg</li>
              </ul>
            </div>
          </div>
          <p v-else class="text-muted">No hay polinizaciones registradas.</p>
        </div>
      </div>

      <!-- Sanidad -->
      <div class="col-md-6">
        <div class="card border-danger mb-3">
          <div class="card-header bg-danger text-white">🦠 Sanidad</div>
          <div class="card-body" v-if="sanidad">
            <ul class="list-group list-group-flush">
              <!-- Enfermedades -->
              <li v-if="sanidad.enfermedades && sanidad.enfermedades.length > 0" class="list-group-item">
                <h6>Enfermedades:</h6>
                <ul class="list-group list-group-flush">
                  <li v-for="(enf, eIndex) in sanidad.enfermedades" :key="eIndex" class="list-group-item">
                    <strong>Nombre:</strong> {{ enf.nombre || '-' }},
                    <strong>Estado (%):</strong> {{ enf.estado || '-' }}
                  </li>
                </ul>
              </li>
              <li v-else class="list-group-item text-muted">No hay enfermedades registradas.</li>

              <!-- Plagas -->
              <li v-if="sanidad.plagas && sanidad.plagas.length > 0" class="list-group-item">
                <h6>Plagas:</h6>
                <ul class="list-group list-group-flush">
                  <li v-for="(pla, pIndex) in sanidad.plagas" :key="pIndex" class="list-group-item">
                    <strong>Nombre:</strong> {{ pla.nombre || '-' }},
                    <strong>Estado:</strong> {{ pla.estado || '-' }}
                  </li>
                </ul>
              </li>
              <li v-else class="list-group-item text-muted">No hay plagas registradas.</li>

              <!-- Censo y ciclos -->
              <li v-if="sanidad.censo_enfermedades !== undefined" class="list-group-item">
                <strong>Censo de enfermedades:</strong> {{ sanidad.censo_enfermedades ? 'Sí' : 'No' }}
              </li>
              <li v-if="sanidad.ciclos_lectura_enfermedades" class="list-group-item">
                <strong>Ciclos lectura enfermedades:</strong> {{ sanidad.ciclos_lectura_enfermedades }}
              </li>
              <li v-if="sanidad.ciclos_lectura_plagas" class="list-group-item">
                <strong>Ciclos lectura plagas:</strong> {{ sanidad.ciclos_lectura_plagas }}
              </li>

              <!-- Otros y observaciones -->
              <li v-if="sanidad.otros" class="list-group-item">
                <strong>Otros:</strong> {{ sanidad.otros }}
              </li>
              <li v-if="sanidad.observaciones" class="list-group-item">
                <strong>Observaciones:</strong> {{ sanidad.observaciones }}
              </li>

              <!-- Trampas -->
              <li v-if="sanidad.trampas && sanidad.trampas.length > 0" class="list-group-item">
                <h6 class="mt-2">Trampas de Palmarum:</h6>
                <ul class="list-group list-group-flush">
                  <li v-for="(trampa, index) in sanidad.trampas" :key="index" class="list-group-item">
                    Ciclos: {{ trampa.ciclos || '-' }}, Machos: {{ trampa.machos }}, Hembras: {{ trampa.hembras }}
                  </li>
                </ul>
              </li>
              <li v-else class="list-group-item text-muted">
                No hay trampas registradas.
              </li>
            </ul>
          </div>
          <p v-else class="text-muted card-body">Sin sanidad registrada.</p>
        </div>
      </div>
      

      <!-- Suelo -->
      <div class="card border-warning mb-4" v-if="suelo">
        <div class="card-header bg-warning text-white">
          🧪 Suelo
        </div>
        <div class="card-body">
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Análisis Foliar:</strong> {{ formatSiNo(suelo.analisis_foliar) }}</li>
            <li class="list-group-item"><strong>Análisis Suelo:</strong> {{ formatSiNo(suelo.alanalisis_suelo) }}</li>
            <li class="list-group-item"><strong>Tipo Suelo:</strong> {{ suelo.tipo_suelo || 'N/A' }}</li>
          </ul>
        </div>
      </div>
      <p v-else class="text-muted text-center mb-4">No hay datos de suelo registrados.</p>

<!-- Labores de Cultivo -->
<div class="container mt-4">
    <h2 class="mb-4">📋 Resumen de Labores Registradas</h2>

    <div
        v-for="(labor, index) in laboresGuardadas"
        :key="labor.id"
        class="card mb-4 shadow border-success"
    >
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                Labor #{{ index + 1 }} -
                Planta: {{ labor.data.tipo_planta || 'No especificado' }}
            </h5>
        </div>

        <div class="card-body">

            <!-- Información general -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Ubicación Hoja:</strong>
                    {{ labor.data.lugar_ubicacion_hoja || '-' }}
                </div>

                <div class="col-md-6">
                    <strong>Fecha:</strong>
                    {{ labor.created_at || '-' }}
                </div>
            </div>

            <!-- Mostrar cada criterio -->
            <div
    v-for="(config,key) in criteriosConfig"
    :key="key"
    class="mt-3 border rounded p-3">

    <div class="d-flex justify-content-between align-items-center">

        <strong>

            {{ config.titulo }}

        </strong>

        <span class="badge bg-success">

            {{
                labor.data.porcentajes &&
                labor.data.porcentajes[key] != null
                ? labor.data.porcentajes[key]
                : 0
            }}%

        </span>

    </div>

    <ul
        v-if="getLaborDetallesSeleccionadas(labor,key).length"
        class="mt-2">

        <li
            v-for="item in getLaborDetallesSeleccionadas(labor,key)"
            :key="item.index">

            {{ item.texto }}

        </li>

    </ul>

</div>

        </div>
    </div>
</div>

      <!-- Evaluación de Cosecha -->
      <div class="card border-info mb-4">
        <div class="card-header bg-info text-white">
          🌴 Evaluación de Cosecha
        </div>
        <div class="card-body">
          <div v-if="evaluacionesCosecha && evaluacionesCosecha.length > 0">
            <div v-for="(evaluacion, index) in evaluacionesCosecha" :key="evaluacion.local_id || index" class="mb-3">
              <h5>Evaluación #{{ index + 1 }}</h5>
              <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Variedad:</strong> {{ ucfirst(evaluacion.variedad_fruto) || 'N/A' }}</li>
                <li class="list-group-item"><strong>Racimos:</strong> {{ evaluacion.cantidad_racimos || 'N/A' }}</li>
                <li class="list-group-item"><strong>Verde:</strong> {{ formatPercentage(evaluacion.verde) }}</li>
                <li class="list-group-item"><strong>Maduro:</strong> {{ formatPercentage(evaluacion.maduro) }}</li>
                <li class="list-group-item"><strong>Sobremaduro:</strong> {{ formatPercentage(evaluacion.sobremaduro) }}</li>
                <li class="list-group-item"><strong>Pedúnculo:</strong> {{ formatPercentage(evaluacion.pedunculo) }}</li>
                <li v-if="evaluacion.conformacion" class="list-group-item">
                  <strong>Conformación:</strong> {{ evaluacion.conformacion }}
                </li>
                <li class="list-group-item"><strong>Observaciones:</strong> {{ evaluacion.observaciones || 'N/A' }}</li>
              </ul>
            </div>
          </div>
          <p v-else class="text-muted">No hay evaluaciones de cosecha</p>
        </div>
      </div>
    </div> <!-- Fin all-sections-container -->

    <!-- Cierre de Visita -->
    <div class="card border-secondary mb-4" v-if="cierreVisita && cierreVisita.fecha_cierre">
      <div class="card-header bg-secondary text-white">
        ✅ Cierre de Visita
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <strong>Fecha de Cierre:</strong> {{ formatDate(cierreVisita.fecha_cierre) }}
            </div>
            <div class="mb-3">
              <strong>Estado:</strong> {{ cierreVisita.estado_visita || 'N/A' }}
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <strong>Observaciones:</strong> {{ cierreVisita.observaciones_finales || 'Ninguna' }}
            </div>
            <div class="mb-3">
              <strong>Recomendaciones:</strong> {{ cierreVisita.recomendaciones || 'Ninguna' }}
            </div>
          </div>
        </div>
      </div>
    </div>
    <p v-else class="text-muted text-center mb-4">No hay datos de cierre de visita registrados.</p>

    <!-- Firmas -->
    <div class="card border-dark mb-4" v-if="cierreVisita && (cierreVisita.firma_responsable || cierreVisita.firma_recibe || cierreVisita.firma_testigo)">
      <div class="card-header bg-dark text-white">
        ✍️ Firmas
      </div>
      <div class="card-body">
        <div class="row">
          <!-- Firma Responsable -->
          <div class="col-md-4 mb-3" v-if="cierreVisita.firma_responsable">
            <h5>Realizó la visita</h5>
            <img :src="cierreVisita.firma_responsable" class="img-fluid border" style="max-height: 150px;" alt="Firma Responsable" />
          </div>
          
          <!-- Firma Recibe -->
          <div class="col-md-4 mb-3" v-if="cierreVisita.firma_recibe">
            <h5>Recibió la visita</h5>
            <img :src="cierreVisita.firma_recibe" class="img-fluid border" style="max-height: 150px;" alt="Firma Recibe" />
          </div>
          
          <!-- Firma Testigo -->
          <div class="col-md-4 mb-3" v-if="cierreVisita.firma_testigo">
            <h5>Testigo</h5>
            <img :src="cierreVisita.firma_testigo" class="img-fluid border" style="max-height: 150px;" alt="Firma Testigo" />
          </div>
        </div>
      </div>
    </div>

    <!-- Imágenes -->
    <div class="card border-info mb-4" v-if="cierreVisita && cierreVisita.imagenes && cierreVisita.imagenes.length > 0">
      <div class="card-header bg-info text-white">
        📸 Fotos de la Visita
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-6 col-md-3 mb-3" v-for="(img, idx) in cierreVisita.imagenes" :key="idx">
            <img :src="img?.url || img?.base64 || img" class="img-thumbnail w-100" style="height: 150px; object-fit: cover;" alt="Imagen de la visita" />
            <div v-if="img && img.descripcion" class="mt-2 small text-muted">{{ img.descripcion }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Acciones -->
    <div class="d-flex flex-wrap gap-2 mb-4 justify-content-center">
      <button class="btn btn-primary" @click="generarPDFPalmicultor">
        🖨️ Generar PDF Palmicultor
      </button>
      <button class="btn btn-primary" @click="generarPDF">
        🖨️ Generar PDF Técnico
      </button>
      <button class="btn btn-outline-success" @click="descargarExcel">
        📥 Exportar a Excel
      </button>
      <button 
      class="btn btn-success" 
      @click="sincronizarTodo" 
      :disabled="!isOnline"
      :title="isOnline ? 'Sincronizar datos con el servidor' : 'No hay conexión a internet para sincronizar'"
    >
    
      <span v-if="isOnline">🔄 Sincronizar Datos</span>
      <span v-else>🔴 Sin Conexión</span>
    </button>
    <button type="button" class="btn btn-info" @click="irAInicioLaravel">
        🏠 Ir al Inicio
      </button>

    <!-- Puedes agregar un indicador visual de estado de conexión -->
    <p class="mt-2 text-sm" :class="isOnline ? 'text-green-600' : 'text-red-600'">
      Estado: {{ isOnline ? 'Online' : 'Offline' }}
    </p>
    </div>
    </div>
    </div>

    <!-- Modal de Sincronización -->
<div>
  <!-- Botón para abrir modal -->


  <!-- Modal -->
  <div v-if="mostrar" class="modal-overlay">
    <div class="modal-contenido">
      <h3 v-if="!completo">⏳ Sincronizando...</h3>
      <h3 v-else>✅ ¡Sincronización Completa!</h3>

      <p v-if="!completo">Por favor espera mientras se sincronizan los datos.</p>
      <p v-else>Los datos se sincronizaron correctamente.</p>

      <button v-if="completo" @click="mostrar = false" class="btn btn-success">
        Cerrar
      </button>
    </div>
  </div>
</div>

<!-- ============================================ -->
<!-- MODAL DE CARGA PARA GENERACIÓN DE PDF       -->
<!-- ============================================ -->
<div v-if="mostrarModalCarga" class="modal-carga-overlay">
  <div class="modal-carga-content">
    <div class="modal-carga-icon">
      <i class="fas fa-file-pdf" style="font-size: 48px; color: #e53935;"></i>
    </div>
    <h3 class="modal-carga-title">Generando PDF...</h3>
    <p class="modal-carga-text">Por favor espera mientras se genera el informe de visita.</p>
    
    <!-- Barra de progreso -->
    <div class="progress-bar-container">
      <div class="progress-bar" :style="{ width: progresoPDF + '%' }"></div>
    </div>
    <p class="modal-carga-progreso">{{ progresoPDF }}%</p>
    
    <!-- Spinner -->
    <div class="spinner-container">
      <div class="spinner"></div>
    </div>
    
    <p class="modal-carga-subtext">
      <i class="fas fa-info-circle" style="color: #81c784;"></i>
      Modo offline activo
    </p>
  </div>
</div>
</template>

<script>
import { getFormDataByVisita, getAllDataFromStore } from '../store/indexeddb'
import { generarResumenPDF } from '../utils/pdfGenerator' 
import { generarResumenPDFPalmicultor } from '../utils/pdfGenerator2'
import { exportarResumenExcel } from '../utils/excelExporter'
import { sincronizarDatosOffline } from '../utils/sincronizador'

export default {
  data() {
    return {
      mostrarModalCarga: false,
      progresoPDF: 0,
      intervaloCarga: null,
      visitaInfo: {},
        plantacionInfo: {},
        proveedorInfo: {},
        tecnicoInfo: {},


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
      'corte_en_v': 'Corte en V',
        // indica si ya terminó
    },mostrar: false, 
    lotesData: [],  
      completo: false,
      visitaId: null,
      areas: [],
      fertilizaciones: [],
      polinizaciones: [],
      sanidad: null,
      suelo: null,
      laboresCultivo: [],
      laboresGuardadas: [],
      evaluacionesCosecha: [],
      isOnline: navigator.onLine,
      cierreVisita: {
        fecha_cierre: '',
        estado_visita: '',
        observaciones: '',
        recomendaciones: '',
        firma_responsable: null,
        firma_recibe: null,
        firma_testigo: null,
        imagenes: [],
       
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
      mostrar: false,
      completo: false,
      visitaId: null,

       loteId: null, 
      loteActivo: null 
    }
  },
 async mounted() {
  const offline = JSON.parse(localStorage.getItem('offline_data'));

  if (offline) {
    this.visitaInfo = offline.visita;
    this.plantacionInfo = offline.plantacion;
    this.proveedorInfo = offline.proveedor;
    this.tecnicoInfo = offline.tecnico;
  }

  // ===== CREAR urlParams UNA SOLA VEZ AQUÍ =====
  const urlParams = new URLSearchParams(window.location.search);

  // Obtener IDs de query params
  this.visitaId = urlParams.get('visita_id') || localStorage.getItem('visita_id');
  this.loteId = urlParams.get('lote_id');

  // Si no se encontraron en query params, intentar desde la URL path
  if (!this.visitaId || !this.loteId) {
    const pathSegments = window.location.pathname.split('/');
    const lastSegment = pathSegments[pathSegments.length - 1];
    const secondLastSegment = pathSegments[pathSegments.length - 2];
    
    if (!this.visitaId) this.visitaId = lastSegment;
    if (!this.loteId) this.loteId = secondLastSegment;
  }
  
  console.log('🔍 LOTE_ID obtenido:', this.loteId);
  console.log('🔍 VISITA_ID obtenido:', this.visitaId);
  
  localStorage.setItem('visita_id', this.visitaId);

  // Obtener lote activo desde localStorage
  try {
    const loteActivoStr = localStorage.getItem('lote_activo');
    if (loteActivoStr) {
      this.loteActivo = JSON.parse(loteActivoStr);
      console.log('✅ Lote activo desde localStorage:', this.loteActivo);
    }
  } catch (e) {
    console.warn('Error al leer lote_activo:', e);
  }

  console.log('🔍 LOTE_ACTIVO:', this.loteActivo);

  await this.loadAllData();
},
    methods: {
      iniciarProgresoPDF() {
    this.progresoPDF = 0
    this.mostrarModalCarga = true
    
    // Simular progreso cada 300ms
    this.intervaloCarga = setInterval(() => {
      if (this.progresoPDF < 90) {
        // Avanza más rápido al inicio, más lento al final
        const incremento = this.progresoPDF < 50 ? 5 : 2
        this.progresoPDF = Math.min(this.progresoPDF + incremento, 90)
      }
    }, 300)
  },

  // Método para completar el progreso
  completarProgresoPDF() {
    if (this.intervaloCarga) {
      clearInterval(this.intervaloCarga)
      this.intervaloCarga = null
    }
    this.progresoPDF = 100
    
    // Cerrar modal después de 1 segundo
    setTimeout(() => {
      this.mostrarModalCarga = false
      this.progresoPDF = 0
    }, 1000)
  },

  // Método para cerrar modal en caso de error
  cerrarModalCarga() {
    if (this.intervaloCarga) {
      clearInterval(this.intervaloCarga)
      this.intervaloCarga = null
    }
    this.mostrarModalCarga = false
    this.progresoPDF = 0
  },

      // Agrega este método en RevisionFinal.vue
    calcularTotalesFinca() {
      // Obtener datos del lote base
      let loteBase = {};
      if (this.lotesData && this.lotesData.length > 0) {
        const lote = this.lotesData[0];
        loteBase = lote.formData || lote;
      }

      // Sumar áreas registradas en la visita
      let totalHaProduccion = 0;
      let totalHaDesarrollo = 0;
      let totalPalmasProduccion = 0;
      let totalPalmasDesarrollo = 0;

      if (this.areas && this.areas.length > 0) {
        this.areas.forEach(area => {
          // Sumar áreas en producción
          if (area.estado === 'produccion') {
            totalHaProduccion += parseFloat(area.area_palmas_produccion_hectareas) || 0;
            totalPalmasProduccion += parseInt(area.numero_palmas_produccion) || 0;
          }
          // Sumar áreas en desarrollo
          if (area.estado === 'desarrollo') {
            totalHaDesarrollo += parseFloat(area.area_palmas_desarrollo_hectareas) || 0;
            totalPalmasDesarrollo += parseInt(area.numero_palmas_desarrollo) || 0;
          }
        });
      }

      // Sumar con los datos del lote base
      const haProduccionTotal = (parseFloat(loteBase.ha_produccion_total) || 0) + totalHaProduccion;
      const haDesarrolloTotal = (parseFloat(loteBase.ha_desarrollo_total) || 0) + totalHaDesarrollo;
      const palmasProduccionTotal = (parseInt(loteBase.palmas_produccion_total) || 0) + totalPalmasProduccion;
      const palmasDesarrolloTotal = (parseInt(loteBase.palmas_desarrollo_total) || 0) + totalPalmasDesarrollo;

      // Área total = ha producción + ha desarrollo
      const areaTotal = haProduccionTotal + haDesarrolloTotal;

      return {
        areaTotal: areaTotal.toFixed(2),
        haProduccionTotal: haProduccionTotal.toFixed(2),
        haDesarrolloTotal: haDesarrolloTotal.toFixed(2),
        palmasProduccionTotal: palmasProduccionTotal,
        palmasDesarrolloTotal: palmasDesarrolloTotal,
        ciclosCosecha: loteBase.ciclos_cosecha || 'N/A',
        produccionMensual: loteBase.produccion_mensual || 'N/A',
        plantacionId: loteBase.plantacion_id || 'N/A',
        nombreLote: loteBase.nombre || 'N/A'
      };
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
        if (!this.areas || this.areas.length === 0) return 0;
        return this.areas.reduce((total, area) => {
          return total + (parseInt(area.numero_palmas_desarrollo) || 0);
        }, 0);
      },
      
      calcularTotalProduccionPalmas() {
        if (!this.areas || this.areas.length === 0) return 0;
        return this.areas.reduce((total, area) => {
          return total + (parseInt(area.numero_palmas_produccion) || 0);
        }, 0);
      },
      
      calcularTotalOrdenPlantis() {
        if (!this.areas || this.areas.length === 0) return 0;
        return this.areas.reduce((total, area) => {
          if (area.aplica_orden_plantis) {
            return total + (parseInt(area.numero_plantas_orden_plantis) || 0);
          }
          return total;
        }, 0);
      },


      
      // Método para capitalizar la primera letra de una cadena
      ucfirst(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.slice(1);
      },

      
      // Método para formatear fechas
      formatDate(dateString) {
        if (!dateString) return 'N/A';
        try {
          const date = new Date(dateString);
          // Opciones de formato, puedes ajustarlas según tu preferencia
          const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
          return date.toLocaleDateString('es-ES', options);
        } catch (e) {
          console.error("Error al formatear fecha:", dateString, e);
          return dateString; // Devuelve la cadena original si hay error
        }
      },
      // Método para formatear porcentajes
      formatPercentage(value) {
        return (value !== null && value !== undefined) ? `${value}%` : 'N/A';
      },
      // Método para formatear "si"/"no" a "Sí"/"No"
      formatSiNo(value) {
        if (value === 'si') return 'Sí';
        if (value === 'no') return 'No';
        return 'N/A';
      },
      getLaborDetallesSeleccionadas(labor, key) {
        const detalles = labor?.data?.detalles?.[key];
        if (!detalles || !this.criteriosConfig[key] || !Array.isArray(this.criteriosConfig[key].opciones)) {
          return [];
        }

        return this.criteriosConfig[key].opciones.filter(opcion => opcion && detalles[opcion.index]);
      },
      irAInicioLaravel() {
          if (!confirm('¿Salir y borrar todos los datos?')) return;
          
          // Limpieza instantánea
          this.cierreVisita = { fecha_cierre: '', estado_visita: '', observaciones: '', recomendaciones: '' };
          this.imagenes = [];
          localStorage.clear();
          
          // Limpieza en segundo plano (no bloqueante)
          try {
            indexedDB.deleteDatabase('NombreDeTuBaseDeDatos');
          } catch (e) {
            console.warn('Error borrando DB:', e);
          }
          
          // Redirección inmediata
          window.location.href = '/dashboard';
        },

         mostrarModal() {
          const modalEl = document.getElementById('miModal');
          const modal = new Modal(modalEl);
          modal.show();
        },

async loadAllData() {
      try {
        console.log('📂 Cargando todos los datos...');
        
        //=========================
        // INFORMACIÓN DE LA VISITA
        //=========================
        const offlineData = JSON.parse(localStorage.getItem("offline_data") || "{}");
        console.log("OFFLINE DATA:", offlineData);

        this.visitaInfo = offlineData.visita || {};
        this.proveedorInfo = offlineData.proveedor || {};
        this.plantacionInfo = offlineData.plantacion || {};
        this.tecnicoInfo = offlineData.tecnico || {};
        this.lotesInfo = offlineData.lotes || [];

        // Unificar toda la información
        this.visitaInfo = {
          ...this.visitaInfo,
          proveedor: this.proveedorInfo,
          plantacion: this.plantacionInfo,
          tecnico: this.tecnicoInfo
        };

        const visitaId = Number(this.visitaId) || this.visitaId;
        console.log('🔍 VISITA_ID actual:', visitaId);

        //=========================
        // LOTES - CARGAR DESDE INDEXEDDB
        //=========================
        console.log('🔍 Buscando lotes en IndexedDB...');
        const allLotes = await getAllDataFromStore("lotes") || [];
        console.log('📦 Todos los lotes en IndexedDB:', allLotes);
        
        // FILTRAR POR LOTE ACTIVO O LOTE_ID DE LA URL
        let loteFiltrado = null;
        
        // Primero intentar con loteActivo desde localStorage
        if (this.loteActivo) {
          const loteActivoId = Number(this.loteActivo.id);
          loteFiltrado = allLotes.find(l => {
            const lId = Number(l.id) || Number(l.formData?.id) || Number(l.lote_id);
            return lId === loteActivoId;
          });
          console.log('🔍 Buscando por loteActivo.id:', loteActivoId, 'Encontrado:', !!loteFiltrado);
        }
        
        // Si no se encontró, intentar con loteId de la URL
        if (!loteFiltrado && this.loteId) {
          const loteIdNum = Number(this.loteId);
          loteFiltrado = allLotes.find(l => {
            const lId = Number(l.id) || Number(l.formData?.id) || Number(l.lote_id);
            return lId === loteIdNum;
          });
          console.log('🔍 Buscando por loteId URL:', loteIdNum, 'Encontrado:', !!loteFiltrado);
        }
        
        // Si no se encontró por ID, intentar buscar por nombre
        if (!loteFiltrado && this.loteActivo) {
          loteFiltrado = allLotes.find(l => {
            const lNombre = l.formData?.nombre || l.nombre;
            return lNombre === this.loteActivo.nombre;
          });
          console.log('🔍 Buscando por nombre:', this.loteActivo.nombre, 'Encontrado:', !!loteFiltrado);
        }
        
        // Si aún no se encontró, usar el primer lote como fallback
        if (!loteFiltrado && allLotes.length > 0) {
          console.warn('⚠️ No se encontró el lote específico, usando el primero');
          loteFiltrado = allLotes[0];
        }

        // Construir array con el lote filtrado
        if (loteFiltrado) {
          const formData = loteFiltrado.formData || loteFiltrado;
          this.lotesData = [{
            ...loteFiltrado,
            formData: formData
          }];
          console.log('✅ Lote filtrado cargado:', this.lotesData[0]);
          console.log('📊 formData del lote:', this.lotesData[0].formData);
        } else {
          this.lotesData = [];
          console.warn('⚠️ No se encontró ningún lote');
        }

        //=========================
        // ÁREAS
        //=========================
        const allAreas = await getAllDataFromStore("area") || [];
        this.areas = allAreas.filter(a => Number(a.visita_id) == Number(visitaId));
        console.log("Áreas:", this.areas.length);

        //=========================
        // EVALUACIÓN COSECHA
        //=========================
        const allEvaluaciones = await getAllDataFromStore("evaluacion_cosecha") || [];
        this.evaluacionesCosecha = allEvaluaciones.filter(e => Number(e.visita_id) == Number(visitaId));

        //=========================
        // FERTILIZACIÓN
        //=========================
        const allFertilizaciones = await getAllDataFromStore("fertilizacion") || [];
        this.fertilizaciones = allFertilizaciones.filter(f => Number(f.visita_id) == Number(visitaId));

        //=========================
        // POLINIZACIÓN
        //=========================
        const allPolinizaciones = await getAllDataFromStore("polinizacion") || [];
        this.polinizaciones = allPolinizaciones.filter(p => Number(p.visita_id) == Number(visitaId));

        //=========================
        // SANIDAD
        //=========================
        const allSanidad = await getAllDataFromStore("sanidad") || [];
        this.sanidad = allSanidad.find(s => Number(s.visita_id) == Number(visitaId)) || null;

        //=========================
        // SUELO
        //=========================
        const allSuelos = await getAllDataFromStore("suelo") || [];
        this.suelo = allSuelos.find(s => Number(s.visita_id) == Number(visitaId)) || null;

        //=========================
        // LABORES
        //=========================
        const allLabores = await getAllDataFromStore("labores_cultivo") || [];
        this.laboresGuardadas = allLabores.map(labor => {
          const data = labor.formData || labor;
          return {
            ...labor,
            id: labor.id || labor.local_id || 8,
            created_at: labor.created_at || data.created_at 
              ? new Date(labor.created_at || data.created_at).toLocaleDateString('es-CO') 
              : '-',
            data: {
              ...data,
              tipo_planta: data.tipo_planta || labor.tipo_planta || "No especificado",
              lugar_ubicacion_hoja: data.lugar_ubicacion_hoja || labor.lugar_ubicacion_hoja || "-",
              porcentajes: data.porcentajes || labor.porcentajes || {},
              detalles: data.detalles || labor.detalles || {}
            }
          };
        });

        //=========================
        // CIERRE VISITA
        //=========================
        const allCierres = await getAllDataFromStore("cierre_visitas") || [];
        const cierre = allCierres.find(c => Number(c.visita_id) == Number(visitaId));
        if (cierre) {
          this.cierreVisita = {
            ...this.cierreVisita,
            ...cierre
          };
        }

        console.log("=================================");
        console.log("📊 RESUMEN DE DATOS CARGADOS:");
        console.log("VISITA:", this.visitaInfo);
        console.log("PROVEEDOR:", this.proveedorInfo);
        console.log("PLANTACION:", this.plantacionInfo);
        console.log("TECNICO:", this.tecnicoInfo);
        console.log("LOTE SELECCIONADO:", this.lotesData.length > 0 ? this.lotesData[0].formData?.nombre : 'Ninguno');
        console.log("AREAS:", this.areas.length);
        console.log("FERTILIZACIONES:", this.fertilizaciones.length);
        console.log("POLINIZACIONES:", this.polinizaciones.length);
        console.log("LABORES:", this.laboresGuardadas.length);
        console.log("EVALUACIONES:", this.evaluacionesCosecha.length);
        console.log("=================================");

      } catch (error) {
        console.error('❌ Error al cargar datos:', error);
        console.error(error.stack);
        alert("Error al cargar los datos: " + error.message);
      }
    },

 


getLoteData() {
  console.log('🔍 getLoteData() - lotesData:', this.lotesData);
  if (this.lotesData && this.lotesData.length > 0) {
    const lote = this.lotesData[0];
    console.log('🔍 Lote encontrado:', lote);
    
    // Extraer formData correctamente
    const formData = lote.formData || lote;
    console.log('🔍 formData extraído:', formData);
    
    return formData;
  }
  console.warn('⚠️ No se encontraron lotes');
  return null;
},
    // En tu componente, actualiza el método generarPDF:
 async generarPDF() {
  try {
    console.log('--- 🛡️ INICIANDO FLUJO GENERAR PDF ---');
          this.iniciarProgresoPDF();

    // 1. Verificar datos mínimos antes de continuar
    if (!this.visitaInfo || !this.visitaInfo.proveedor || !this.visitaInfo.plantacion) {
      console.warn('⚠️ Información de visita incompleta, forzando carga...');
      await this.loadAllData();
    }
    
    // 2. Auditoría rigurosa de lo que se va a enviar
    console.log('📦 DATOS LISTOS PARA ENVIAR:', {
      lotesCount: this.lotesData?.length || 0, // <-- AGREGAR ESTO
      areasCount: this.areas?.length,
      fertilizacionesCount: this.fertilizaciones?.length,
      polinizacionesCount: this.polinizaciones?.length,
      laboresCount: this.laboresGuardadas?.length,
      tieneSanidad: !!this.sanidad,
      tieneSuelo: !!this.suelo,
      tieneCierre: !!this.cierreVisita,
      imagenesCierreCount: this.cierreVisita?.imagenes?.length || 0
    });

    // 3. Verificar datos de lotes
    console.log('🔍 Verificando lotesData:', this.lotesData);
    
    // Obtener datos del lote
    const loteData = this.getLoteData();
    console.log('📦 Datos del lote para PDF:', loteData);

    // 4. Ejecución protegida
    await generarResumenPDF({
      lotes: this.lotesData || [], // <-- Asegurar que siempre sea un array
      areas: this.areas || [],
      fertilizaciones: this.fertilizaciones || [],
      polinizaciones: this.polinizaciones || [],
      sanidad: this.sanidad,
      suelo: this.suelo,
      laboresCultivo: this.laboresGuardadas || [], 
      evaluacionesCosecha: this.evaluacionesCosecha || [],
      cierreVisita: this.cierreVisita || {},
      visitaInfo: this.visitaInfo,
      criteriosConfig: this.criteriosConfig,
      headerImagePath: '/images/header.png',
      footerImagePath: '/images/footer.png'
    });
     this.completarProgresoPDF();
    console.log('✅ ¡generarResumenPDF finalizó su ejecución con éxito!');

  } catch (error) {
    console.error('❌ SE DETECTÓ UN ERROR EN EL FLUJO DEL PDF:');
    console.error(error.message);
    console.error(error.stack);
    alert('Error crítico al generar el PDF: ' + error.message);
  }
},

 async generarPDFPalmicultor() {
  try {
    console.log('--- 🛡️ INICIANDO FLUJO GENERAR PDF Palmicultor  ---');
    this.iniciarProgresoPDF();

    // 1. Verificar datos mínimos antes de continuar
    if (!this.visitaInfo || !this.visitaInfo.proveedor || !this.visitaInfo.plantacion) {
      console.warn('⚠️ Información de visita incompleta, forzando carga...');
      await this.loadAllData();
    }
    
    // 2. Auditoría rigurosa de lo que se va a enviar
    console.log('📦 DATOS LISTOS PARA ENVIAR:', {
      lotesCount: this.lotesData?.length || 0, // <-- AGREGAR ESTO
      areasCount: this.areas?.length,
      fertilizacionesCount: this.fertilizaciones?.length,
      polinizacionesCount: this.polinizaciones?.length,
      laboresCount: this.laboresGuardadas?.length,
      tieneSanidad: !!this.sanidad,
      tieneSuelo: !!this.suelo,
      tieneCierre: !!this.cierreVisita,
      imagenesCierreCount: this.cierreVisita?.imagenes?.length || 0
    });

    // 3. Verificar datos de lotes
    console.log('🔍 Verificando lotesData:', this.lotesData);
    
    // Obtener datos del lote
    const loteData = this.getLoteData();
    console.log('📦 Datos del lote para PDF:', loteData);

    // 4. Ejecución protegida
    await generarResumenPDFPalmicultor({
      lotes: this.lotesData || [], // <-- Asegurar que siempre sea un array
      areas: this.areas || [],
      fertilizaciones: this.fertilizaciones || [],
      polinizaciones: this.polinizaciones || [],
      sanidad: this.sanidad,
      suelo: this.suelo,
      laboresCultivo: this.laboresGuardadas || [], 
      evaluacionesCosecha: this.evaluacionesCosecha || [],
      cierreVisita: this.cierreVisita || {},
      visitaInfo: this.visitaInfo,
      criteriosConfig: this.criteriosConfig,
      headerImagePath: '/images/header.png',
      footerImagePath: '/images/footer.png'
    });
     this.completarProgresoPDF();
    console.log('✅ ¡generarResumenPDF finalizó su ejecución con éxito!');

  } catch (error) {
    console.error('❌ SE DETECTÓ UN ERROR EN EL FLUJO DEL PDF:');
    console.error(error.message);
    console.error(error.stack);
    alert('Error crítico al generar el PDF: ' + error.message);
  }
},

    descargarExcel() {
      exportarResumenExcel({
        areas: this.areas,
        fertilizaciones: this.fertilizaciones,
        polinizaciones: this.polinizaciones,
        sanidad: this.sanidad,
        suelo: this.suelo,
        laboresCultivo: this.laboresCultivo,
        evaluacionesCosecha: this.evaluacionesCosecha,
        cierreVisita: this.cierreVisita,
      })
    },
async sincronizarTodo() {
    if (!this.isOnline) {
        alert('No hay conexión a internet. Por favor, conéctate para sincronizar los datos.');
        return;
    }

    this.mostrar = true;
    this.completo = false;

    try {
        const resultado = await sincronizarDatosOffline();
        
        console.log('📊 Resultado de sincronización:', resultado);

        if (resultado.errores && resultado.errores.length > 0) {
            console.warn('⚠️ Errores:', resultado.errores);
            
            // Mostrar errores detallados
            let mensajeErrores = `⚠️ Sincronización parcial.\n\n`;
            mensajeErrores += `✅ ${resultado.totalSincronizados} registros sincronizados.\n`;
            mensajeErrores += `❌ ${resultado.errores.length} errores:\n\n`;
            
            resultado.errores.forEach((err, i) => {
                mensajeErrores += `${i+1}. ${err.storeName}: ${err.error}\n`;
            });
            
            alert(mensajeErrores);
            this.completo = false;
            this.mostrar = false;
            // ❌ NO REDIRECCIONAR
            return;
        }

        this.completo = true;
        alert(`✅ ¡Sincronización completa! ${resultado.totalSincronizados} registros sincronizados.`);

        // ✅ REDIRECCIONAR SOLO SI TODO SALE BIEN - con botón de confirmación
        const confirmar = confirm('Sincronización exitosa. ¿Quieres ir al inicio?');
        if (confirmar) {
            window.location.href = '/dashboard';
        }

    } catch (error) {
        console.error('❌ Error:', error);
        this.mostrar = false;
        alert('❌ Error al sincronizar: ' + error.message);
        // ❌ NO REDIRECCIONAR
    }
},

    
    /**
     * Actualiza el estado 'isOnline' cuando el navegador se conecta.
     */
    handleOnline() {
      this.isOnline = true;
      console.log('Conexión reestablecida.');
    },

    /**
     * Actualiza el estado 'isOnline' cuando el navegador se desconecta.
     */
    handleOffline() {
      this.isOnline = false;
      console.warn('Conexión perdida. Operando en modo offline.');
    }
  }
}
</script>

<style scoped>
/* Importa tus estilos base de offline.css */
@import '../styles/offline.css';

/* Estilos Base para Contenedores de Formularios */
.offline-form-container {
    background-color: rgba(90, 104, 84, 0.968);
    padding: 20px;
    margin-top: 25px; /* Margen superior para desktop */
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    max-width: 900px; /* Ancho máximo para pantallas grandes */
   
    box-sizing: border-box; /* Asegura que padding y border se incluyan en el ancho total */
}

/* Contenedor para todas las secciones de datos previos */
.all-sections-container {
  display: flex;
  flex-direction: column; /* Apila las secciones por defecto (móvil) */
  gap: 20px; /* Espacio entre las tarjetas de sección */
}

/* Estilos para Títulos de Formularios */
.offline-title {
    text-align: center;
    color: #2F4F4F; /* Un color oscuro para el título */
    margin-bottom: 25px;
    font-size: 1.8em; /* Tamaño de fuente para el título */
}

/* Estilos para las tarjetas de información */
.card {
    background-color: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.card-header {
    font-weight: bold;
    padding: 10px 15px;
    border-bottom: 1px solid rgba(0,0,0,.125);
    border-top-left-radius: calc(0.25rem - 1px);
    border-top-right-radius: calc(0.25rem - 1px);
}

.card-body {
    padding: 15px;
}

.list-group-item {
    padding: 8px 15px;
    border-color: #f0f0f0;
}

.list-group-item:last-child {
    border-bottom: none;
}

/* Colores específicos para las tarjetas */
.card.border-success { border-color: #28a745 !important; }
.card-header.bg-success { background-color: #28a745 !important; }

.card.border-primary { border-color: #007bff !important; }
.card-header.bg-primary { background-color: #007bff !important; }

.card.border-info { border-color: #17a2b8 !important; }
.card-header.bg-info { background-color: #17a2b8 !important; }

.card.border-danger { border-color: #dc3545 !important; }
.card-header.bg-danger { background-color: #dc3545 !important; }

.card.border-warning { border-color: #ffc107 !important; }
.card-header.bg-warning { background-color: #ffc107 !important; }

.card.border-secondary { border-color: #6c757d !important; }
.card-header.bg-secondary { background-color: #6c757d !important; }

.card.border-dark { border-color: #343a40 !important; }
.card-header.bg-dark { background-color: #343a40 !important; }


/* Estilos para los botones de acción */
.btn {
  padding: 10px 20px;
  border-radius: 0.25rem;
  font-size: 1em;
  cursor: pointer;
  transition: background-color 0.2s ease, transform 0.2s ease;
  border: none;
}

.btn-primary { background-color: #007bff; color: white; }
.btn-primary:hover { background-color: #0056b3; transform: translateY(-1px); }

.btn-success { background-color: #28a745; color: white; }
.btn-success:hover { background-color: #1e7e34; transform: translateY(-1px); }

.btn-outline-success { border-color: #28a745; color: #28a745; background-color: transparent;}
.btn-outline-success:hover { background-color: #28a745; color: white; }


/* Estilos para imágenes */
.img-thumbnail {
  max-height: 150px;
  object-fit: contain;
}

/* Responsividad */
@media (max-width: 967.98px) { /* Para pantallas más pequeñas que md (768px) */
 
    .offline-form-container {
        padding: 15px;
        border-radius: 0;
        box-shadow: none;
        width: 300px !important; 
        margin-left: -210px !important;
        padding-top: 90px !important; 
        box-sizing: border-box; 
    }

    .offline-title {
        font-size: 1.5em;
        margin-bottom: 20px;
    }

    .card {
      margin-bottom: 15px; /* Menos espacio entre tarjetas en móvil */
    }

    .d-flex.flex-wrap.gap-2 {
      flex-direction: column; /* Apila los botones de acción en móvil */
      gap: 10px;
    }
    .d-flex.flex-wrap.gap-2 .btn {
      width: 100%; /* Botones de acción ocupan todo el ancho */
    }

    /* Ajustes para las imágenes de firmas */
    .card-body .row .col-md-4,
    .card-body .row .col-6 {
        flex: 0 0 100%; /* Cada imagen ocupa su propia fila en móvil */
        max-width: 100%;
    }
    .card-body img {
        max-height: 120px !important; /* Ajusta la altura máxima de las imágenes en móvil */
        object-fit: contain; /* Asegura que la imagen completa sea visible */
    }
}

.modal-overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}
.modal-contenido {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  width: 350px;
  text-align: center;
}
.info-card{

    background:#f8f9fa;

    border-left:5px solid #198754;

    padding:15px;

    border-radius:10px;

    height:100%;

    transition:.3s;

}

.info-card:hover{

    transform:translateY(-3px);

    box-shadow:0 4px 15px rgba(0,0,0,.1);

}

.info-card small{

    color:#6c757d;

    font-weight:600;

    display:block;

    margin-bottom:5px;

}

.info-card h6{

    margin:0;

    font-size:17px;

    font-weight:bold;

    color:#198754;

}

.estado-card{

    display:flex;

    justify-content:space-between;

    align-items:center;

}
.info-box-general {
  background: #f8f9fa;
  padding: 10px 15px;
  border-radius: 8px;
  border-left: 4px solid #28a745;
}

.info-box-general label {
  display: block;
  font-size: 12px;
  color: #6c757d;
  margin-bottom: 3px;
}

.info-box-general .info-value {
  font-size: 16px;
  font-weight: 600;
  color: #2d3748;
}
/* =============================================
   MODAL DE CARGA PARA PDF
============================================= */
.modal-carga-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(8px);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeInOverlay 0.3s ease;
}

@keyframes fadeInOverlay {
  from { opacity: 0; }
  to { opacity: 1; }
}

.modal-carga-content {
  background: linear-gradient(145deg, #ffffff, #f5f5f5);
  border-radius: 20px;
  padding: 40px 50px;
  max-width: 420px;
  width: 90%;
  text-align: center;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideUpModal 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  position: relative;
  overflow: hidden;
}

.modal-carga-content::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, #2e7d32, #4caf50, #81c784);
  animation: shimmerBar 1.5s ease-in-out infinite;
}

@keyframes shimmerBar {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}

@keyframes slideUpModal {
  from {
    opacity: 0;
    transform: translateY(40px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.modal-carga-icon {
  margin-bottom: 20px;
}

.modal-carga-title {
  color: #1a4a2a;
  font-size: 22px;
  font-weight: 700;
  margin-bottom: 8px;
}

.modal-carga-text {
  color: #666;
  font-size: 14px;
  margin-bottom: 25px;
}

/* Barra de progreso */
.progress-bar-container {
  width: 100%;
  height: 8px;
  background: #e8f5e9;
  border-radius: 10px;
  overflow: hidden;
  margin-bottom: 8px;
  box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
}

.progress-bar {
  height: 100%;
  background: linear-gradient(90deg, #2e7d32, #4caf50);
  border-radius: 10px;
  transition: width 0.3s ease;
  width: 0%;
}

.modal-carga-progreso {
  color: #2e7d32;
  font-size: 14px;
  font-weight: 600;
  margin-bottom: 20px;
}

/* Spinner */
.spinner-container {
  display: flex;
  justify-content: center;
  margin-bottom: 15px;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 4px solid #e8f5e9;
  border-top-color: #2e7d32;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.modal-carga-subtext {
  color: #81c784;
  font-size: 12px;
  margin-bottom: 0;
}

.modal-carga-subtext i {
  margin-right: 6px;
}

/* Responsive */
@media (max-width: 480px) {
  .modal-carga-content {
    padding: 30px 25px;
  }
  
  .modal-carga-title {
    font-size: 18px;
  }
  
  .modal-carga-text {
    font-size: 13px;
  }
}
</style>
