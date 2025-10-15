<template>
  <div class="offline-container offline-form-container" style="background-color: aliceblue;margin-top: 60px;border-radius: 35px;">

    <h3 class="title" style="color: darkolivegreen;margin-top: 20px;">
      🗑️ Residuos — Manejo — Visita #{{ visitaId }}
    </h3>

    <!-- ================= SELECTOR ================= -->
    <div class="selector-seccion mb-4">
      <div class="input-group input-group-lg">
       <select v-model="componenteSeleccionado" class="form-select">
          <option value="datos-personales">🏠 Inicio de Visita</option>
          <option value="agua-captacion-legal">💧 Agua - Captación Legal</option>
          <option value="agua-uso-eficiente">🚰 Agua - Uso Eficiente</option>
          <option value="SueloConservacion">🌱 Suelo - Conservación</option>
          <option value="energia-uso-eficiente">⚡ Energía</option>
          <option value="gobernanza-hidrica">🤝 Gobernanza Hídrica</option>
          <option value="emisiones-gei">🏭 Emisiones GEI</option>
          <option value="residuos-manejo">🗑️ Residuos - Manejo</option>
          <option value="sustancias-manejo">🧪 Sustancias - Manejo</option>
          <option value="vertiminetos-manejo">💦 Vertimientos - Manejo</option>
          <option value="hmp-manejo">☣️ HMP - Manejo</option>
          <option value="avc-control">🛡️ AVC - Control</option>
          <option value="ecosistema-proteccion">🌳 Ecosistema - Protección</option>
          <option value="noremplazo-nodeforestacion">🚫 No Deforestación</option>
          <option value="cierre-visita">✅ Cierre de Visita</option>
        </select>
        <button class="btn btn-success" @click="irAComponente">Ir</button>
      </div>
    </div>

    <!-- ================= ACORDEÓN INFORMACIÓN PREVIA ================= -->
    <div
      v-if="aguaCaptacion || aguaUso || suelo || energia || gobernanza || emisiones"
      class="accordion mb-4"
    >

      <!-- Agua Captación Legal -->
    <div v-if="aguaCaptacion" class="accordion mb-3">
      <div class="accordion-item shadow-sm">
        <h2 class="accordion-header">
          <button class="accordion-button fw-bold">
            💧 Agua - Captación Legal
          </button>
        </h2>
        <div class="accordion-body">
          <p><strong>Permiso concesión:</strong> {{ siNo(aguaCaptacion.permiso_concesion) }}</p>
          <p><strong>Permiso ocupación cauce:</strong> {{ siNo(aguaCaptacion.permiso_ocupacion_cauce) }}</p>
          <p><strong>Permisos captación:</strong> {{ siNo(aguaCaptacion.permisos_captacion) }}</p>
          <p><strong>Registro agua:</strong> {{ siNo(aguaCaptacion.registro_agua) }}</p>
        </div>
      </div>
    </div>

    <!-- Agua Uso Eficiente -->
    <div v-if="aguaUso" class="accordion mb-3">
      <div class="accordion-item shadow-sm">
        <h2 class="accordion-header">
          <button class="accordion-button fw-bold">
            🚰 Agua - Uso Eficiente
          </button>
        </h2>
        <div class="accordion-body">
          <p><strong>Plan ahorro:</strong> {{ siNo(aguaUso.plan_ahorro) }}</p>
          <p><strong>Mantenimiento:</strong> {{ siNo(aguaUso.mantenimiento_sistemas) }}</p>
          <p><strong>Consumo:</strong> {{ aguaUso.consumo_agua ?? 'N/A' }}</p>
        </div>
      </div>
    </div>

    <!-- Suelo Conservación -->
    <div v-if="suelo" class="accordion mb-4">
      <div class="accordion-item shadow-sm">
        <h2 class="accordion-header">
          <button class="accordion-button fw-bold">
            🌱 Suelo – Conservación
          </button>
        </h2>

        <div class="accordion-body">
          <p>
            <strong>Prácticas de conservación:</strong>
            {{ siNo(suelo.practicas_conservacion) }}
          </p>

          <p>
            <strong>Control de erosión:</strong>
            {{ siNo(suelo.control_erosion) }}
          </p>

          <p>
            <strong>Cobertura vegetal:</strong>
            {{ siNo(suelo.cobertura_vegetal) }}
          </p>

          <p>
            <strong>Área intervenida:</strong>
            {{ suelo.area_intervenida }} ha
          </p>

          <p v-if="suelo.area_total_usada">
            <strong>Área total del predio:</strong>
            {{ suelo.area_total_usada }} ha
          </p>

          <p v-if="suelo.porcentaje">
            <strong>Porcentaje intervenido:</strong>
            {{ suelo.porcentaje }} %
          </p>

          <p v-if="suelo.observaciones">
            <strong>Observaciones:</strong>
            {{ suelo.observaciones }}
          </p>
        </div>
      </div>
    </div>

      <!-- Energía -->
      <div v-if="energia" class="accordion mb-4">
      <div class="accordion-item shadow-sm">
        <h2 class="accordion-header">
          <button class="accordion-button fw-bold">
            ⚡ Energía - Uso Eficiente
          </button>
        </h2>
        <div class="accordion-body">
          <p><strong>Registro combustible:</strong> {{ siNo(energia.registro_consumo_combustible) }}</p>
          <p><strong>Plan uso eficiente:</strong> {{ siNo(energia.plan_uso_eficiente) }}</p>
          <p><strong>Consumo kWh:</strong> {{ energia.consumo_energia_kwh }}</p>
          <p><strong>Seguimiento:</strong> {{ siNo(energia.seguimiento_indicadores) }}</p>

          <div v-if="energia.observaciones" class="obs-box">
            {{ energia.observaciones }}
          </div>
        </div>
      </div>

    </div>

      <!-- Gobernanza -->
      <div v-if="gobernanza" class="accordion mb-4">
      <div class="accordion-item shadow-sm">
        <h2 class="accordion-header">
          <button class="accordion-button fw-bold">🤝 Gobernanza Hídrica</button>
        </h2>
        <div class="accordion-body">
          <p><strong>Canales comunicación:</strong> {{ siNo(gobernanza.canales_comunicacion) }}</p>
          <p><strong>Identifica actores:</strong> {{ siNo(gobernanza.identifica_actores_afectados) }}</p>
          <p><strong>Participa en gestión:</strong> {{ siNo(gobernanza.participa_actividades_gestion) }}</p>
        </div>
      </div>

    </div>


      <!-- Emisiones -->
  <div v-if="emisiones"  class="accordion mb-4">
    <div class="accordion-item shadow-sm"></div>
    <h2 class="accordion-header">
      <button class="accordion-button fw-bold">
        🏭 Emisiones GEI
      </button>
    </h2>

    <div class="accordion-body">
      <p>
        <strong>Cuantifica emisiones:</strong>
        {{ emisiones.cuantifica_emisiones == 1 ? 'Sí' : 'No' }}
      </p>

      <div v-if="emisiones.cuantifica_emisiones == 1">
        <p><strong>Combustible:</strong> {{ emisiones.combustible }}</p>
        <p><strong>Distancia:</strong> {{ emisiones.distancia }}</p>
        <p><strong>Huella de carbono:</strong> {{ emisiones.huella_carbono }}</p>
      </div>

      <p>
        <strong>Implementa reducción:</strong>
        {{ emisiones.implementa_acciones_reduccion == 1 ? 'Sí' : 'No' }}
      </p>

      <p v-if="emisiones.acciones_reduccion">
        <strong>Acciones:</strong> {{ emisiones.acciones_reduccion }}
      </p>

      <p v-if="emisiones.observaciones">
        <strong>Observaciones:</strong> {{ emisiones.observaciones }}
      </p>
    </div>
    
  </div>

    </div>

    <!-- ================= FORMULARIO RESIDUOS ================= -->
    <div class="card-component">
    <div class="card-header-green">Evaluación de Manejo de Residuos</div>

    <!-- PERSONAS MANIPULAN -->
    <div class="mb-3">
      <label>¿Cuántas personas manipulan los residuos?</label>
      <input
        type="number"
        min="1"
        v-model.number="form.personas_manipulan"
        class="form-control"
        required
      />
    </div>

    <!-- CAPACITA PERSONAL -->
    <div class="mb-3">
      <label>¿Capacita al personal para el manejo integral de residuos según su naturaleza?</label>
      <select v-model="form.capacita_personal" class="form-control" required>
        <option value="">Seleccione…</option>
        <option :value="1">Sí</option>
        <option :value="0">No</option>
      </select>
    </div>

    <!-- PERSONAS CAPACITADAS -->
    <div v-if="form.capacita_personal == 1" class="mb-3">
      <label>¿Cuántas personas capacitadas?</label>
      <input
        type="number"
        min="0"
        v-model.number="form.personas_capacitadas"
        class="form-control"
      />

      <small class="text-muted">
        Porcentaje de personal capacitado:
        <strong>{{ form.porcentaje_capacitadas }}%</strong>
      </small>
    </div>

    <!-- CERTIFICADO RESPEL -->
    <div class="mb-3">
      <label>¿Cuenta con certificados de disposición final RESPEL?</label>
      <select v-model="form.certificado_final_respel" class="form-control" required>
        <option value="">Seleccione…</option>
        <option :value="1">Sí</option>
        <option :value="0">No</option>
      </select>
    </div>

    <div v-if="form.certificado_final_respel == 1">
      <div class="mb-3">
        <label>Peso del residuo (kg)</label>
        <input
          type="number"
          step="0.01"
          v-model.number="form.peso_respel"
          class="form-control"
        />
      </div>

      <div class="mb-3">
        <label>Imagen del certificado RESPEL</label>
        <input
          type="file"
          accept="image/*"
          class="form-control"
          @change="onImage($event, 'imagen_certificado_respel')"
        />
        <img
          v-if="form.imagen_certificado_respel"
          :src="form.imagen_certificado_respel"
          class="img-preview"
        />
      </div>
    </div>

    <!-- MANIFIESTO -->
    <div class="mb-3">
      <label>¿Cuenta con el manifiesto de transporte de RESPEL?</label>
      <select v-model="form.manifiesto_transporte_respel" class="form-control" required>
        <option value="">Seleccione…</option>
        <option :value="1">Sí</option>
        <option :value="0">No</option>
      </select>
    </div>

    <div v-if="form.manifiesto_transporte_respel == 1" class="mb-3">
      <label>Imagen del manifiesto de transporte</label>
      <input
        type="file"
        accept="image/*"
        class="form-control"
        @change="onImage($event, 'imagen_manifiesto_respel')"
      />

      <img
          v-if="form.imagen_manifiesto_respel"
          :src="form.imagen_manifiesto_respel"
          class="img-preview"
        />

    </div>

    <!-- RESTO DE PREGUNTAS -->
    <div v-for="(label, key) in restoPreguntas" :key="key" class="mb-3">
      <label>{{ label }}</label>
      <select v-model="form[key]" class="form-control" required>
        <option value="">Seleccione…</option>
        <option :value="1">Sí</option>
        <option :value="0">No</option>
      </select>
    </div>

    <!-- OBSERVACIONES -->
    <div class="mb-3">
      <label>Observaciones</label>
      <textarea v-model="form.observaciones" class="form-control"></textarea>
    </div>

    <div class="acciones">
      <button class="btn btn-secondary" @click="volver">Volver</button>
      <button class="btn btn-success" @click="guardar">Guardar Offline</button>
    </div>
  </div>


  </div>
</template>
<script setup>
import { ref, watch, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { saveFormData, getFormDataByVisita } from '../store/indexeddb'

const route = useRoute()
const router = useRouter()
const visitaId = Number(route.query.visita_id)

const componenteSeleccionado = ref('sustancias-manejo')
const aguaCaptacion = ref(null)
const aguaUso = ref(null)
const suelo = ref(null)
const energia = ref(null)
const gobernanza = ref(null)
const emisiones = ref(null)


const restoPreguntas = {
  conoce_diferencias: '¿Conoce la diferencia entre un residuo peligroso/no peligroso?',
  puntos_ecologicos: '¿Cuenta con puntos ecológicos para almacenamiento según su naturaleza?',
  entrega_transportador_aut: '¿Entrega residuos peligrosos a transportador autorizado?',
  disposicion_empresa_aut: '¿Gestiona disposición final con empresa autorizada?',
  acciones_minimizar_impacto: '¿Implementa acciones para minimizar impactos?',
  certificado_relleno_sanitario: '¿Cuenta con certificado de disposición final en relleno sanitario?',
  residuos_aprovechables_gestion: '¿Gestiona adecuadamente residuos aprovechables?',
  pesa_y_registra: '¿Pesa y registra las cantidades de residuos generados?'
}

const form = ref({
  visita_id: visitaId,

  personas_manipulan: null,
  capacita_personal: null,
  personas_capacitadas: null,
  porcentaje_capacitadas: null,

  certificado_final_respel: null,
  peso_respel: null,
  imagen_certificado_respel: null,

  manifiesto_transporte_respel: null,
  imagen_manifiesto_respel: null,

  ...Object.fromEntries(Object.keys(restoPreguntas).map(k => [k, ''])),

  observaciones: null
})

/* CALCULO PORCENTAJE */
watch(
  () => [form.value.personas_manipulan, form.value.personas_capacitadas],
  () => {
    if (form.value.personas_manipulan > 0 && form.value.personas_capacitadas >= 0) {
      form.value.porcentaje_capacitadas = (
        (form.value.personas_capacitadas / form.value.personas_manipulan) * 100
      ).toFixed(2)
    }
  }
)

/* IMÁGENES */
function onImage(e, campo) {
  const file = e.target.files[0]
  if (!file) return

  const reader = new FileReader()
  reader.onload = () => {
    form.value[campo] = reader.result   // ✅ Base64
  }
  reader.readAsDataURL(file)
}



/* CARGA OFFLINE */
onMounted(async () => {
  aguaCaptacion.value = await getFormDataByVisita('agua_captacion_legal', visitaId)
  aguaUso.value = await getFormDataByVisita('agua_uso_eficiente', visitaId)
  suelo.value = await getFormDataByVisita('suelo_conservacion', visitaId)
  energia.value = await getFormDataByVisita('energia_uso_eficiente', visitaId)
  gobernanza.value = await getFormDataByVisita('gobernanza_hidrica', visitaId)
  emisiones.value = await getFormDataByVisita('emisiones_gei', visitaId)
  const saved = await getFormDataByVisita('residuos_manejo', visitaId)
  if (saved) Object.assign(form.value, saved)
})

async function guardar() {
  await saveFormData('residuos_manejo', form.value)
  alert('Residuos guardado offline')
  router.push({
      path: '/sustancias-manejo',
      query: { visita_id: visitaId }
    })
}

function volver() {
  router.back()
}

function irAComponente() {
  router.push({ path: `/${componenteSeleccionado.value}`, query: { visita_id: visitaId } })
}

function siNo(v) {
  if (v === null || v === undefined) return '—'
  return v === 1 || v === '1' || v === true ? 'Sí' : 'No'
}
</script>

<style scoped>
.container {
  background: rgba(129,165,114,.93);
  padding: 20px;
  border-radius: 12px;
}
.title { color:#fff; text-align:center; margin-bottom:20px; }
.card-component { background:#f1f6f1; padding:18px; border-radius:10px; }
.card-header-green { background:#28a745; color:#fff; padding:10px; font-weight:bold; }
.obs-box { background:#eef3ee; padding:8px; border-radius:6px; margin-top:6px; }
.acciones { display:flex; justify-content:space-between; margin-top:12px; }

/* RESPONSIVE */

@media (max-width: 768px) {
  .offline-container{
    margin-left: -240px;
    margin-top: 65PX;
  }

  .button-group {
    flex-direction: column;
  }
  
  .button-group .btn {
    width: 100%;
    margin-bottom: 5px;
  }
}

</style>
