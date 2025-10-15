<template>
  <div class="offline-container offline-form-container" style="width:1000px !important;background-color: rgba(46, 125, 50, 0.05) !important;">
    <h2 class="offline-title text-success">📋 Resumen de Visita - Firmas</h2>
    
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="card border-info shadow-sm">
          <div class="card-header bg-info text-white">
            🌴 Evaluación de Cosecha
          </div>
          <div class="card-body">
            <div v-if="evaluacionesCosecha && evaluacionesCosecha.length > 0">
              <div v-for="(evaluacion, index) in evaluacionesCosecha" :key="index" class="mb-3 border-bottom pb-2">
                <h5>Evaluación #{{ index + 1 }}</h5>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item"><strong>Variedad:</strong> {{ ucfirst(evaluacion.variedad_fruto) }}</li>
                  <li class="list-group-item"><strong>Racimos:</strong> {{ evaluacion.cantidad_racimos }}</li>
                  <li class="list-group-item"><strong>Verde:</strong> {{ evaluacion.verde }}%</li>
                  <li class="list-group-item"><strong>Maduro:</strong> {{ evaluacion.maduro }}%</li>
                  <li class="list-group-item"><strong>Sobremaduro:</strong> {{ evaluacion.sobremaduro }}%</li>
                  <li class="list-group-item"><strong>Pedúnculo:</strong> {{ evaluacion.pedunculo }}%</li>
                  <li v-if="evaluacion.conformacion" class="list-group-item">
                    <strong>Conformación:</strong> {{ evaluacion.conformacion }}
                  </li>
                </ul>
              </div>
            </div>
            <p v-else class="text-muted mb-0">No hay evaluaciones de cosecha</p>
          </div>
        </div>
      </div>
    </div>

    <h3 class="mt-4 mb-3 text-success">🖊️ Registro de Firmas y Cierre de Visita (Modo Offline)</h3>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="fechaCierre" class="form-label fw-bold">📅 Fecha de Cierre *</label>
        <input type="date" id="fechaCierre" class="form-control" v-model="cierreVisita.fecha_cierre" required />
      </div>

      <div class="col-md-6 mb-3">
        <label for="estadoVisita" class="form-label fw-bold">📊 Estado de la Visita *</label>
        <select id="estadoVisita" class="form-select" v-model="cierreVisita.estado_visita" required>
          <option value="">Seleccione</option>
          <option value="completado">Completado</option>
          <option value="pendiente">Pendiente</option>
          <option value="cancelado">Cancelado</option>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label for="observacionesFinales" class="form-label fw-bold">📝 Observaciones Finales (Opcional)</label>
      <textarea id="observacionesFinales" class="form-control" rows="3" v-model="cierreVisita.observaciones"></textarea>
    </div>

    <div class="mb-4">
      <label for="recomendaciones" class="form-label fw-bold">💡 Recomendaciones (Opcional)</label>
      <textarea id="recomendaciones" class="form-control" rows="3" v-model="cierreVisita.recomendaciones"></textarea>
    </div>

    <div class="firmas-section row mb-4">
      <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-light fw-bold">✍️ Firma de quien realiza la visita *</div>
          <div class="card-body text-center">
            <div class="canvas-container">
              <canvas ref="firmaRealiza" class="firma-canvas"></canvas>
            </div>
            <button class="btn btn-sm btn-secondary mt-2" @click="limpiarFirma('realiza')">🧹 Limpiar</button>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-light fw-bold">✍️ Firma de quien recibe la visita *</div>
          <div class="card-body text-center">
            <div class="canvas-container">
              <canvas ref="firmaRecibe" class="firma-canvas"></canvas>
            </div>
            <button class="btn btn-sm btn-secondary mt-2" @click="limpiarFirma('recibe')">🧹 Limpiar</button>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-light fw-bold">✍️ Firma del testigo (opcional)</div>
          <div class="card-body text-center">
            <div class="canvas-container">
              <canvas ref="firmaTestigo" class="firma-canvas"></canvas>
            </div>
            <button class="btn btn-sm btn-secondary mt-2" @click="limpiarFirma('testigo')">🧹 Limpiar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="imagenes-section mb-4 p-3 border rounded bg-white shadow-sm">
      <h5 class="fw-bold text-success mb-3">📸 Fotos de la visita (Opcional)</h5>
      
      <div class="mb-3">
        <input type="file" id="inputFotosOffline" class="form-control" accept="image/*" multiple @change="cargarImagenes" />
      </div>

      <div class="row mt-3" v-if="imagenes && imagenes.length > 0">
        <div class="col-md-4 mb-3" v-for="(img, i) in imagenes" :key="i">
          <div class="card p-2 border-secondary shadow-sm">
            <div class="position-relative text-center">
              <img :src="img.url" class="img-fluid rounded mb-2 image-preview" />
              <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle" @click="eliminarFoto(i)">
                <i class="fas fa-times">×</i>
              </button>
            </div>
            <input 
              type="text" 
              v-model="img.descripcion" 
              class="form-control form-control-sm mt-1" 
              placeholder="Escribe una descripción para esta foto..."
            />
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex gap-2 mt-4 button-group">
      <button @click="guardar" class="btn btn-success btn-lg flex-grow-1">💾 Guardar Cierre de Visita</button>
      <button type="button" class="btn btn-primary btn-lg" @click="verRevisionFinal">
        ➡️ Ver Revisión Final
      </button>
    </div>
  </div>
</template>

<script>
import SignaturePad from 'signature_pad'
import { saveFormData, getFormDataByVisita, getAllDataFromStore } from '../store/indexeddb'

export default {
  data() {
    return {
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
      visitaId: null,
      loteId: null,
      areas: [],
      areasInfo: [],
      evaluacionesCosecha: [],
      fertilizaciones: [],
      polinizaciones: [],
      sanidad: null,
      suelo: null,
      laboresCultivo: [],
      firmaPadRealiza: null,
      firmaPadRecibe: null,
      firmaPadTestigo: null,
      imagenes: [], // Cambiado a almacenar objetos: { url: '...', descripcion: '...' }
      cierreVisita: {
        fecha_cierre: '',
        estado_visita: '',
        observaciones: '',
        recomendaciones: ''
      }
    }
  },
  async mounted() {
    this.visitaId = this.$route.params.visitaId;
    this.loteId = this.$route.params.loteId;

    await this.cargarDatosPrevios();

    // Siguiente tick asegura que los contenedores ya computaron su ancho real en pantalla
    this.$nextTick(() => {
      this.inicializarSignaturePads();
      window.addEventListener('resize', this.ajustarTamañoCanvas);
    });

    await this.loadAllData();
  },
  beforeUnmount() {
    window.removeEventListener('resize', this.ajustarTamañoCanvas);
  },
  methods: {
    inicializarSignaturePads() {
      const opciones = {
    backgroundColor: 'rgba(255, 255, 255, 0)',
    penColor: 'rgb(0, 0, 0)'
  };

  const listaCanvas = [
    { ref: this.$refs.firmaRealiza, padKey: 'firmaPadRealiza' },
    { ref: this.$refs.firmaRecibe, padKey: 'firmaPadRecibe' },
    { ref: this.$refs.firmaTestigo, padKey: 'firmaPadTestigo' }
  ];

  listaCanvas.forEach(item => {
    if (item.ref) {
      const contenedor = item.ref.parentElement;
      const nuevoAncho = contenedor.clientWidth || 300;
      
      // Asignar tamaños iniciales
      item.ref.width = nuevoAncho;
      item.ref.height = 150;
      
      // Instanciar el SignaturePad ÚNICAMENTE si no ha sido creado antes
      if (!this[item.padKey]) {
        this[item.padKey] = new SignaturePad(item.ref, opciones);
      }
    }
  });
    },
ajustarTamañoCanvas() {
  const listaCanvas = [
    { ref: this.$refs.firmaRealiza, padKey: 'firmaPadRealiza' },
    { ref: this.$refs.firmaRecibe, padKey: 'firmaPadRecibe' },
    { ref: this.$refs.firmaTestigo, padKey: 'firmaPadTestigo' }
  ];

  listaCanvas.forEach(item => {
    if (item.ref && this[item.padKey]) {
      const contenedor = item.ref.parentElement;
      const nuevoAncho = contenedor.clientWidth || 300;

      // 🛑 Solo redimensionar si el ancho cambió de verdad (evita bugs con teclados móviles)
      if (item.ref.width !== nuevoAncho) {
        // Guardar temporalmente la firma dibujada
        const datosFirma = this[item.padKey].toDataURL();
        const estaVacio = this[item.padKey].isEmpty();

        // Modificar el tamaño (limpia el canvas nativamente)
        item.ref.width = nuevoAncho;
        
        // Limpiar el estado interno del pad y volver a inyectar la firma
        this[item.padKey].clear();
        if (!estaVacio) {
          this[item.padKey].fromDataURL(datosFirma);
        }
      }
    }
  });
},
    async cargarDatosPrevios() {
      try {
        const allAreas = await getAllDataFromStore('area');
        this.areasInfo = allAreas.filter(area => area.visita_id == this.visitaId);
        
        this.tieneAreasHibridas = this.areasInfo.some(area => {
          if (!area.material) return false;
          const mat = area.material.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
          return mat.includes('hibrido');
        });

        const allFertilizaciones = await getAllDataFromStore('fertilizacion');
        this.fertilizaciones = allFertilizaciones.filter(fert => fert.visita_id == this.visitaId);
        
        const allPolinizaciones = await getAllDataFromStore('polinizacion');
        this.polinizacionesGuardadas = allPolinizaciones;

        const allSuelos = await getAllDataFromStore('suelo');
        this.suelo = allSuelos;

        const allSanidades = await getAllDataFromStore('sanidad');
        const vIdStr = String(this.visitaId);
        const sanidadEncontrada = allSanidades.find(s => String(s.visita_id) === vIdStr);
        
        if (sanidadEncontrada && sanidadEncontrada.formData) {
          this.sanidad = sanidadEncontrada.formData;
        } else {
          this.sanidad = sanidadEncontrada || null;
        }

        const allLabores = await getAllDataFromStore('labores_cultivo');
        this.laboresGuardadas = allLabores.map(labor => ({
          id: labor.id,
          data: labor.formData || labor
        }));

        const allEvaluaciones = await getAllDataFromStore('evaluacion_cosecha');
        this.evaluacionesCosecha = allEvaluaciones
          .filter(pol => pol.visita_id == this.visitaId)
          .sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
      } catch (error) {
        console.error('Error cargando datos previos:', error);
      }
    },

    async loadAllData() {
      try {
        const vId = Number(this.visitaId) || this.visitaId;
        
        const allAreas = await getAllDataFromStore('area') || [];
        this.areas = allAreas.filter(a => (Number(a.visita_id) || a.visita_id) == vId);
        
        const allLabores = await getAllDataFromStore('labores_cultivo') || [];
        this.laboresCultivo = allLabores.filter(l => (Number(l.visita_id) || l.visita_id) == vId);
        
        await this.loadExistingCierreVisitaData();
      } catch (error) {
        console.error('Error en loadAllData:', error);
      }
    },

    limpiarFirma(tipo) {
      if (tipo === 'realiza') this.firmaPadRealiza?.clear();
      if (tipo === 'recibe') this.firmaPadRecibe?.clear();
      if (tipo === 'testigo') this.firmaPadTestigo?.clear();
    },

    cargarImagenes(event) {
      const files = event.target.files;
      if (!files) return;

      for (let i = 0; i < files.length; i++) {
        const reader = new FileReader();
        reader.onload = e => {
          // Guardamos un objeto estructurado con url y campo de descripción vacío
          this.imagenes.push({
            url: e.target.result,
            descripcion: ''
          });
        };
        reader.readAsDataURL(files[i]);
      }
      event.target.value = ''; // Resetear input
    },

    eliminarFoto(index) {
      this.imagenes.splice(index, 1);
    },

    async guardar() {
      try {
        if (!this.firmaPadRealiza || !this.firmaPadRecibe || this.firmaPadRealiza.isEmpty() || this.firmaPadRecibe.isEmpty()) {
          alert('⚠️ Las dos firmas obligatorias deben estar diligenciadas');
          return;
        }
        if (!this.cierreVisita.fecha_cierre || !this.cierreVisita.estado_visita) {
          alert('⚠️ La Fecha de Cierre y el Estado de la Visita son obligatorios.');
          return;
        }

        const dataToSave = {
          visita_id: this.visitaId,
          fecha_cierre: this.cierreVisita.fecha_cierre,
          estado_visita: this.cierreVisita.estado_visita,
          observaciones_finales: this.cierreVisita.observaciones,
          recomendaciones: this.cierreVisita.recomendaciones,
          firma_responsable: this.firmaPadRealiza.toDataURL('image/png'),
          firma_recibe: this.firmaPadRecibe.toDataURL('image/png'),
          firma_testigo: this.firmaPadTestigo && !this.firmaPadTestigo.isEmpty() ? this.firmaPadTestigo.toDataURL('image/png') : null,
          // Mapeamos las imágenes preservando la estructura exacta de url y descripción para la api online
          imagenes: this.imagenes.map(img => ({
            url: img.url,
            descripcion: img.descripcion || ''
          })),
          finalizada_en: new Date().toISOString()
        };

        await saveFormData('cierre_visitas', dataToSave);
        this.resetForm();
        alert('✅ Cierre de Visita agronómica guardado localmente en IndexedDB.');
      } catch (error) {
        console.error('Error al guardar cierre:', error);
        alert('❌ Error al guardar: ' + error.message);
      }
    },

    resetForm() {
      this.cierreVisita = { fecha_cierre: '', estado_visita: '', observaciones: '', recomendaciones: '' };
      this.imagenes = [];
      this.firmaPadRealiza?.clear();
      this.firmaPadRecibe?.clear();
      this.firmaPadTestigo?.clear();
    },

    verRevisionFinal() {
      if (!this.visitaId || !this.loteId) {
        alert("Error: Faltan datos de visita o lote.");
        return;
      }
      this.$router.push({
        name: 'RevisionFinal',
        params: { visitaId: this.visitaId, loteId: this.loteId }
      });
    },

    async loadExistingCierreVisitaData() {
      try {
        const existingCierre = await getFormDataByVisita('cierre_visitas', this.visitaId);
        if (existingCierre) {
          this.cierreVisita = {
            fecha_cierre: existingCierre.fecha_cierre || '',
            estado_visita: existingCierre.estado_visita || '',
            observaciones: existingCierre.observaciones_finales || existingCierre.observaciones || '',
            recomendaciones: existingCierre.recomendaciones || '',
          };
          
          // Mapear de regreso convirtiendo strings viejos a objetos si es necesario por retrocompatibilidad
          if (existingCierre.imagenes) {
            this.imagenes = existingCierre.imagenes.map(img => {
              if (typeof img === 'string') return { url: img, descripcion: '' };
              return img;
            });
          }

          // Inyectar trazos guardados previamente si existen
          this.$nextTick(() => {
            if (existingCierre.firma_responsable && this.firmaPadRealiza) this.firmaPadRealiza.fromDataURL(existingCierre.firma_responsable);
            if (existingCierre.firma_recibe && this.firmaPadRecibe) this.firmaPadRecibe.fromDataURL(existingCierre.firma_recibe);
            if (existingCierre.firma_testigo && this.firmaPadTestigo) this.firmaPadTestigo.fromDataURL(existingCierre.firma_testigo);
          });
        }
      } catch (error) {
        console.error('Error cargando cierre existente:', error);
      }
    },

    ucfirst(str) {
      return str ? str.charAt(0).toUpperCase() + str.slice(1) : ''
    }
  }
}
</script>

<style scoped>
@import '../styles/offline.css';

.offline-form-container {
    max-width: 100%;
    width: auto !important;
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

/* ESTILOS PARA FIRMA Y FOTOS EN FIRMASFORM */
.firmas-section .card {
  border: 1px solid #cfe5cf;
  border-radius: 18px;
  background: linear-gradient(180deg, #f9fff5 0%, #eef8ec 100%);
  box-shadow: 0 12px 30px rgba(46, 125, 50, 0.12);
}

.firmas-section .card-header {
  background: linear-gradient(135deg, #2d7b3a 0%, #78ba7d 100%);
  color: #ffffff;
  border-bottom: none;
  font-weight: 700;
  letter-spacing: 0.02em;
}

.firmas-section .canvas-container {
  padding: 14px;
  background: #ffffff;
  border-radius: 16px;
  border: 1px solid #d8e8d1;
}

.firmas-section .firma-canvas {
  width: 100%;
  min-height: 180px;
  border-radius: 14px;
  background: #fafdf8;
}

.firmas-section .btn-secondary {
  background-color: #5a7d52;
  color: #ffffff;
  border: 1px solid transparent;
}

.firmas-section .btn-secondary:hover {
  background-color: #466840;
  color: #ffffff;
}

.imagenes-section {
  background: #f4fff4;
  border: 1px solid #d8e8d1;
  border-radius: 18px;
}

.imagenes-section h5 {
  color: #2f582f;
}

.imagenes-section .card {
  border: 1px solid #d7e6d6;
  border-radius: 16px;
  background: #ffffff;
}

.image-preview {
  border-radius: 14px;
  border: 1px solid #d8e8d1;
}

.btn-danger {
  background-color: #9e423f;
  border: none;
}

.btn-danger:hover {
  background-color: #7a332f;
}

/* RESPONSIVE - LARGE SCREENS (1200px+) */
@media (min-width: 1200px) {
  .offline-form-container {
    width: auto;
    max-width: 100%;
    padding: 35px 45px;
  }

  .firmas-section {
    margin-bottom: 25px;
  }

  .firmas-section .card {
    border-radius: 20px;
  }

  .firmas-section .firma-canvas {
    min-height: 250px;
  }

  .firmas-section .card {
    border-radius: 20px;
    box-shadow: 0 16px 40px rgba(46, 125, 50, 0.15);
  }

  .firmas-section .canvas-container {
    padding: 20px;
  }

  .imagenes-section {
    border-radius: 20px;
    padding: 30px;
  }

  .info-value {
    font-size: 1.1rem;
  }

  .btn-palma {
    padding: 16px 35px;
    font-size: 1.05rem;
  }

  .area-form-group {
    padding: 30px;
    border-radius: 12px;
  }
}

/* RESPONSIVE - MEDIUM SCREENS (768px - 1199px) */
@media (min-width: 768px) and (max-width: 1199px) {
  .offline-form-container {
    max-width: 100%;
    padding: 30px;
  }

  .firmas-section .firma-canvas {
    min-height: 220px;
  }

  .firmas-section .card {
    border-radius: 18px;
  }

  .imagenes-section {
    border-radius: 18px;
    padding: 20px;
  }
}

/* RESPONSIVE - SMALL SCREENS (< 768px) */
@media (max-width: 767px) {
  .offline-form-container {
    max-width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #ffffff 0%, #f5faf2 100%);
    border-radius: 16px;
    border: 2px solid #d8e8d1;
    box-shadow: inset 0 2px 8px rgba(76, 175, 80, 0.08);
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
    padding: 12px;
    margin-bottom: 20px;
  }

  /* CARD DE EVALUACIÓN DE COSECHA */
  .card.border-info {
    border: 2px solid #4caf50 !important;
    border-radius: 16px;
    background: linear-gradient(180deg, #f9fff5 0%, #eef8ec 100%);
    box-shadow: 0 8px 20px rgba(76, 175, 80, 0.1);
  }

  .card.border-info .card-header {
    background: linear-gradient(135deg, #2d7b3a 0%, #4caf50 100%);
    color: #ffffff;
    border-bottom: none;
    font-weight: 700;
    font-size: 1.1rem;
  }

  .card.border-info .card-body {
    background: rgba(255, 255, 255, 0.95);
  }

  .card.border-info .list-group-item {
    background: transparent;
    border-bottom: 1px solid #d7e6d6;
    border-left: 3px solid #4caf50;
    padding: 12px 15px;
    font-size: 1rem;
  }

  .card.border-info .list-group-item strong {
    color: #2f582f;
  }

  .visita-info-card .card-header {
    font-weight: bold;
    background:#f8fafc;
      border-bottom:1px solid #e5e7eb;
  }
 
  .info-content label {
    font-size: 0.75rem;
  }

  .info-value {
    font-size: 0.9rem;
  }
  
  .visita-footer {
    text-align: center;
    padding: 12px 15px;
    font-size: 0.75rem;
  }
  
  .visita-footer .d-flex {
    flex-direction: column;
    gap: 10px;
  }

  .firmas-section .firma-canvas {
    min-height: 150px;
  }

  .firmas-section .card {
    border-radius: 14px;
    margin-bottom: 15px;
  }

  .firmas-section .card-header {
    font-size: 0.95rem;
    padding: 12px;
  }

  .firmas-section .canvas-container {
    padding: 10px;
  }

  .imagenes-section {
    border-radius: 14px;
    padding: 15px;
  }

  .imagenes-section h5 {
    font-size: 1rem;
    margin-bottom: 12px;
  }

  .image-preview {
    max-height: 150px;
  }

  .btn-palma {
    padding: 10px 18px;
    font-size: 0.9rem;
  }

  .button-group {
    gap: 8px;
    margin-top: 15px;
  }

  .area-form-group {
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 8px;
  }

  .form-header {
    flex-direction: column;
    align-items: flex-start;
    margin-bottom: 12px;
    padding-bottom: 8px;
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
    width: 100%;
    min-height: 200px;
    border-radius: 12px;
    background: linear-gradient(135deg, #ffffff 0%, #fafdf8 100%);
    cursor: crosshair;
    border: 1px solid #e8ede4;
    background:linear-gradient(180deg,#edf8ee 0%,#f8fcf8 100%);
    border-radius:24px;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
    margin-left: -250px;
}

@media (max-width:768px){
 .offline-container{
    width:35%;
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