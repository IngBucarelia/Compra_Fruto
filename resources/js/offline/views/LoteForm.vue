<template>

<div
    class="offline-container container-fluid py-4" style="width: 700px !important;">

    <!-- ENCABEZADO -->

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center">

            <div>
                <h2 class="mb-1 fw-bold text-success" style="margin-top: 50px;">
                    Gestión de Lotesfd
                </h2>

                <p class="text-muted mb-0">
                    Administración de lotes en modo offline
                </p>
            </div>

            <div class="mt-3 mt-md-0">
                <span class="badge bg-success p-2 px-3">
                    ● Modo Offline
                </span>
            </div>

        </div>
    </div>
    <!-- INFORMACIÓN DE LA VISITA -->

<div
    v-if="visitaInfo"
    class="card shadow-sm border-0 mb-4"
>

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
    <!-- CREAR LOTE -->

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-success text-white">
            <strong>Crear Nuevo Lote</strong>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">Nombre</label>
                    <input
                        v-model="nuevoLote.nombre"
                        class="form-control"
                    >
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">Área Total (Ha)</label>
                    <input
                        v-model="nuevoLote.area_total"
                        type="number"
                        class="form-control"
                    >
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">Ciclos de Cosecha</label>
                    <input
                        v-model="nuevoLote.ciclos_cosecha"
                        type="number"
                        class="form-control"
                    >
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">Producción Mensual</label>
                    <input
                        v-model="nuevoLote.produccion_mensual"
                        type="number"
                        class="form-control"
                    >
                </div>

            </div>

            <div class="mt-4">
                <button
                    class="btn btn-success px-4"
                    @click="agregarLote"
                >
                    ➕ Crear Lote
                </button>
            </div>

        </div>
    </div>

    <!-- LOTES -->

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            Lotes Disponibles
        </h4>

        <span class="badge bg-secondary">
            {{ lotes.length }} Lotes
        </span>
    </div>

    <div class="row">

        <div
            v-for="lote in lotes"
            :key="lote.id"
            class="col-12 col-md-6 col-lg-4 mb-4"
        >

            <div
                class="card h-100 shadow-sm border-0"
                :class="{
                    'border border-success border-3':
                    loteSeleccionado &&
                    loteSeleccionado.id == lote.id
                }"
            >

                <div class="card-body">

                    <h5 class="fw-bold text-success">
                        {{ lote.nombre }}
                    </h5>

                    <hr>

                    <div class="row">

                        <div class="col-6">
                            <small class="text-muted">
                                Área Total
                            </small>

                            <h6 class="fw-bold">
                                {{ lote.area_total }} Ha
                            </h6>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">
                                Producción
                            </small>

                            <h6 class="fw-bold">
                                {{ lote.produccion_mensual }}
                            </h6>
                        </div>

                    </div>

                    <button
                        class="btn btn-outline-success w-100 mt-3"
                        @click="seleccionarLote(lote)"
                    >
                        Seleccionar
                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- DETALLE -->

    <div
        v-if="loteSeleccionado"
        class="card shadow border-success mb-4"
    >

        <div class="card-header bg-success text-white">
            <strong>Lote Seleccionado</strong>
        </div>

        <div class="card-body">

            <h3 class="fw-bold text-success mb-4">
                {{ loteSeleccionado.nombre }}
            </h3>

            <div class="row g-3">

                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Área Total</small>
                        <h5>{{ loteSeleccionado.area_total }}</h5>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Ciclos</small>
                        <h5>{{ loteSeleccionado.ciclos_cosecha }}</h5>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Producción</small>
                        <h5>{{ loteSeleccionado.produccion_mensual }}</h5>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Ha Producción</small>
                        <h5>{{ loteSeleccionado.ha_produccion_total }}</h5>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Ha Desarrollo</small>
                        <h5>{{ loteSeleccionado.ha_desarrollo_total }}</h5>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Palmas Producción</small>
                        <h5>{{ loteSeleccionado.palmas_produccion_total }}</h5>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Palmas Desarrollo</small>
                        <h5>{{ loteSeleccionado.palmas_desarrollo_total }}</h5>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- ACCIÓN -->

    <div class="text-center text-md-end">

        <button
            class="btn btn-success btn-lg px-5 w-100 w-md-auto"
            @click="irAAreas"
        >
            Continuar a Áreas →
        </button>

    </div>

</div>
</template>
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
    max-width:800px;
    margin:20px auto;
    padding:30px;
    background:linear-gradient(180deg,#edf8ee 0%,#f8fcf8 100%);
    border-radius:24px;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
    margin-left: -250px;
}

@media (max-width:768px){
  .offline-container{
    width:40%;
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


</style>
<script>
import { saveFormData, getAllDataFromStore } from '../store/indexeddb';

export default {
  props: {
    visita_id: [String, Number]
  },
  data() {
    return {
      visitaInfo: null,
      proveedorInfo: null,
      plantacionInfo: null,
      tecnicoInfo: null,
      lotes: [],
      loteSeleccionado: null,
      nuevoLote: { 
        nombre: '', 
        area_total: '', 
        ciclos_cosecha: '', 
        produccion_mensual: '' 
      },
      stats: {
        'area_total': 'Ha',
        'ciclos_cosecha': 'Ciclos',
        'produccion_mensual': 'Prod.',
        'ha_produccion_total': 'Ha Prod.'
      }
    };
  },
  
  async mounted() {
    const offline = JSON.parse(localStorage.getItem('offline_data'));

      if (offline) {

          this.visitaInfo = offline.visita;
          this.plantacionInfo = offline.plantacion;
          this.proveedorInfo = offline.proveedor;
          this.tecnicoInfo = offline.tecnico;

      }
    setTimeout(async () => {

        await this.cargarLotes();

    }, 1000);
  },

  methods: {
  async cargarLotes() {
  try {

    let todos = await getAllDataFromStore('lotes');

    console.log("TODOS INDEXEDDB:", todos);

    console.log(
      "LOCALSTORAGE LOTES:",
      localStorage.getItem('lotes_active')
    );

    console.log(
      "PRUEBA LOTES:",
      localStorage.getItem('prueba_lotes')
    );

    const oldData = JSON.parse(
      localStorage.getItem('lotes_active')
    );

    console.log("OLD DATA:", oldData);

    // Si IndexedDB está vacío intenta migrar desde localStorage
    if (!todos || todos.length === 0) {

      if (oldData && oldData.length > 0) {

        console.log(
          "Migrando datos de localStorage a IndexedDB..."
        );

        for (const lote of oldData) {
          await saveFormData('lotes', lote);
        }

        todos = oldData;

        // opcional
        // localStorage.removeItem('lotes_active');
      }
    }

    console.log("VISITA ACTUAL:", this.visita_id);

    this.lotes = todos;

    console.log("LOTES FILTRADOS:", this.lotes);

  } catch (e) {

    console.error(
      "Error al cargar lotes:",
      e
    );

  }
},

    async agregarLote() {
      if (!this.nuevoLote.nombre) {
        alert("Ingrese un nombre");
        return;
      }

      const nuevo = {
        id: Date.now(),
        visita_id: this.visita_id,
        nombre: this.nuevoLote.nombre,
        area_total: this.nuevoLote.area_total,
        ciclos_cosecha: this.nuevoLote.ciclos_cosecha,
        produccion_mensual: this.nuevoLote.produccion_mensual,
        ha_produccion_total: 0,
        ha_desarrollo_total: 0,
        palmas_produccion_total: 0,
        palmas_desarrollo_total: 0
      };

      try {
        // Guardamos directamente en IndexedDB
        await saveFormData('lotes', nuevo);
        
        // Limpiamos y recargamos
        this.nuevoLote = { nombre: '', area_total: '', ciclos_cosecha: '', produccion_mensual: '' };
        await this.cargarLotes();
      } catch (e) {
        console.error("Error al guardar:", e);
        alert("Error al guardar el lote.");
      }
    },

    seleccionarLote(lote) {
      this.loteSeleccionado = lote;
    },

    irAAreas() {

  if (!this.loteSeleccionado) {
    alert('Seleccione un lote');
    return;
  }

  localStorage.setItem(
    'lote_activo',
    JSON.stringify(this.loteSeleccionado)
  );

  this.$router.push({
    path: '/area',
    query: {
      visita_id: this.visita_id,
      lote_id: this.loteSeleccionado.id
    }
  });

}
  }
};
</script>