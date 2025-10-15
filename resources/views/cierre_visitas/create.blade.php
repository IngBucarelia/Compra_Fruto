@extends('layouts.app')



@section('content')



<style>

    /* Puedes pegar el contenido del bloque 'Estilos CSS para Formularios Responsivos (Reutilizable)' aquí

       si no lo tienes en un archivo CSS global enlazado en layouts/app.blade.php. */

    .container {

        background-color: rgba(129, 165, 114, 0.929);

        padding: 20px;

        border-radius: 8px; /* Añadido para consistencia */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Añadido para consistencia */
        margin-top: 25px; /* Margen superior para separación */
        margin-right: -100px !important; 

    }

    /* Estilos específicos para este formulario si los necesitas */
.form-container { /* Nueva clase para el contenedor principal */

        background-color: rgba(129, 165, 114, 0.929);

        padding: 20px;

        border-radius: 8px;

        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);

        max-width: 800px; /* Limita el ancho en pantallas muy grandes */

        

        margin-top: 25px;

    }



    .title {

        text-align: center;

        font-family: Arial Black;

        font-weight: bold;

        font-size: 30px;

        color: #fdffe5;

        text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;

        margin-bottom: 25px;

    }

     .context-banner {

        background: rgb(253, 255, 229);

        border-left: 5px solid var(--dark-green);

        color: #2c3e50;

        border-radius: 6px;

    }



    .info-visita span {

        color: wheat;

    }



    /* Estilos para los acordeones de área */

    .accordion-item .accordion-button {

        background-color: darkseagreen !important;

        color: aliceblue !important;

        font-weight: bold;

    }

    .accordion-item .accordion-body {

        background-color: rgb(209, 241, 209) !important;

        color: rgb(31, 32, 34);

    }

    .area-info-card {

        background-color: #f0fdf0;

        border: 1px solid #d4edda;

        border-radius: 5px;

        padding: 15px;

        margin-bottom: 15px;

        box-shadow: 0 1px 3px rgba(0,0,0,0.05);

    }

    .area-info-card ul {

        list-style: none;

        padding: 0;

        margin: 0;

    }

    .area-info-card li {

        padding: 5px 0;

        border-bottom: 1px dashed #e2e6ea;

    }

    .area-info-card li:last-child {

        border-bottom: none;

    }



    /* Estilos para el formulario de fertilización */

    .fertilizante-group {

        border: 1px solid #c3e6cb;

        padding: 15px;

        border-radius: 8px;

        margin-bottom: 15px;

        background-color: #f8fdf8;

        position: relative;

    }

    .fertilizante-group .remove-fertilizante-btn {

        background-color: #dc3545;

        color: white;

        border: none;

        border-radius: 50%;

        width: 25px;

        height: 25px;

        font-size: 0.9em;

        display: flex;

        justify-content: center;

        align-items: center;

        cursor: pointer;

        position: absolute;

        top: 10px;

        right: 10px;

    }

    .fertilizante-group .remove-fertilizante-btn:hover {

        background-color: #c82333;

    }



    /* Estilos para botones al final del formulario */

    .button-group {

        display: flex;

        flex-direction: column; /* Apila los botones en móvil */

        gap: 15px; /* Espacio entre botones */

        margin-top: 30px;

    }



    /* Media Queries para Responsividad (móviles) */

    @media (max-width: 968px) {



        .container {

        background-color: rgba(129, 165, 114, 0.929); 
        margin-right: 80px !important;

    }

        .button-group-top {

            flex-direction: row;

            justify-content: flex-start;

        }



         


    .title{

    text-align: center;

    font-family: Arial Black;

    font-weight: bold;

    font-size: 30px;

    color: #fdffe5;

    text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;

    margin-bottom: 25px;

}


       .dashboard-content {

            max-width: 100%;

        }

        .dashboard-card {

            margin-bottom: 15px;

        }



        .card{

        width: 100%;

    }

    

    }

</style>





<div class="container" style="width: 80%; margin-top: 40px;">

    <h3 class="title">✍️ Información de plantación - Cierre de Visita ✍️</h3>

    <h3><br><br>

        Fecha Visita: <span style="color: wheat">{{ $visita->fecha}}</span> <br> 

        Proveedor:<span style="color: wheat"> {{ $visita->proveedor->proveedor_nombre }} </span><br> 

        Plantación: <span style="color: wheat">{{ $visita->plantacion->nombre ?? 'Sin nombre de plantación' }}</span>

    </h3>



    {{-- Selector de Zona Dinámico manteniendo visita_id y lote_id --}}

    <form id="formRedireccion" class="mt-4">

        <p><strong>Seleccione la Zona a Dirigirse</strong></p>

        <div class="input-group">

            <select id="seccion" class="form-select" required>

                <option value="">Seleccione una sección</option>

                @if ($visita->estado === 'pendiente' || $visita->estado === 'en_ejecucion')

                    @php 

                        // Mapeo unificado de parámetros que necesitan tus formularios intermedios

                        $params = ['visita_id' => $visita->id, 'lote_id' => $loteId ?? '']; 

                    @endphp

                    <option value="{{ route('areas.create', $params) }}">📍 Área</option>

                    <option value="{{ route('fertilizaciones.create', $params) }}">💧 Fertilización</option>

                    <option value="{{ route('polinizaciones.create', $params) }}">🌸 Polinización</option>

                    <option value="{{ route('sanidades.create', $params) }}">🦠 Sanidad</option>

                    <option value="{{ route('suelos.create', $params) }}">🧪 Análisis de Suelo</option>

                    <option value="{{ route('labores_cultivo.create', $params) }}">🚜 Labores de Cultivo</option>

                    <option value="{{ route('evaluacion.create', $params) }}">🌴 Evaluación de Cosecha</option>

                @endif

            </select>

            <button type="submit" class="btn btn-primary">Ir</button>

        </div>

    </form>



    <script>

        document.getElementById('formRedireccion').addEventListener('submit', function (e) {

            e.preventDefault();

            const url = document.getElementById('seccion').value;

            if (url) window.location.href = url;

        });

    </script>



    <br><br>



    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif



    {{-- Formulario de Cierre de Visita --}}

    <form id="cierreVisitaForm" class="mt-4">

        @csrf 

        {{-- Inputs Ocultos de Control Estructural --}}

        <input type="hidden" name="visita_id" value="{{ $visita->id }}">

        <input type="hidden" name="lote_id" id="loteIdHidden" value="{{ $loteId ?? '' }}">



        <div class="mb-3">

            <label for="fechaCierre" class="form-label">📅 Fecha de Cierre *</label>

            <input 

                type="date" 

                id="fechaCierre" 

                class="form-control" 

                name="fecha_cierre" 

                value="{{ date('Y-m-d') }}" 

                readonly

            />

        </div>



        <div class="mb-3">

            <label for="estadoVisita" class="form-label">📊 Estado de la Visita *</label>

            <select id="estadoVisita" class="form-control" name="estado_visita" required>

                <option value="">Seleccione</option>

                <option value="finalizada">Completado</option>

                <option value="pendiente">Pendiente</option>

                <option value="cancelado">Cancelado</option>

            </select>

        </div>



        <div class="mb-3">

            <label for="observacionesFinales" class="form-label">📝 Observaciones Finales (Opcional)</label>

            <textarea id="observacionesFinales" class="form-control" rows="3" name="observaciones_finales"></textarea>

        </div>



        <div class="mb-3">

            <label for="recomendaciones" class="form-label">💡 Recomendaciones (Opcional)</label>

            <textarea id="recomendaciones" class="form-control" rows="3" name="recomendaciones"></textarea>

        </div>



        {{-- Firmas --}}

        <div class="mb-4">

            <h5>✍️ Firma del responsable *</h5>

            <canvas id="firmaResponsableCanvas" class="firma-canvas border" width="300" height="150" style="background-color: #f8f9fa;"></canvas>

            <div class="mt-2">

                <button type="button" class="btn btn-sm btn-secondary" onclick="clearSignature('responsable')">🧹 Limpiar</button>

            </div>

        </div>



        <div class="mb-4">

            <h5>✍️ Firma de quien recibe la visita *</h5>

            <canvas id="firmaRecibeCanvas" class="firma-canvas border" width="300" height="150" style="background-color: #f8f9fa;"></canvas>

            <div class="mt-2">

                <button type="button" class="btn btn-sm btn-secondary" onclick="clearSignature('recibe')">🧹 Limpiar</button>

            </div>

        </div>



        <div class="mb-4">

            <h5>✍️ Firma del testigo (opcional)</h5>

            <canvas id="firmaTestigoCanvas" class="firma-canvas border" width="300" height="150" style="background-color: #f8f9fa;"></canvas>

            <div class="mt-2">

                <button type="button" class="btn btn-sm btn-secondary" onclick="clearSignature('testigo')">🧹 Limpiar</button>

            </div>

        </div>



        {{-- Galería Multimedia con Descripción Unitaria --}}

        <div class="mb-3">

            <h5>📸 Fotos de la visita (opcional - una a una)</h5>

            <div class="d-flex gap-2 mb-3">

                <button type="button" class="btn btn-sm btn-primary" onclick="document.getElementById('imagenesInput').click()">

                    <i class="fas fa-camera"></i> 📷 Tomar Foto

                </button>

                <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('galeriaInput').click()">

                    <i class="fas fa-images"></i> 🖼️ Seleccionar de Galería

                </button>

            </div>

            

            {{-- Inputs ocultos listos para añadir de forma incremental uno a uno --}}

            <input type="file" id="imagenesInput" class="d-none" accept="image/*" capture="environment" />

            <input type="file" id="galeriaInput" class="d-none" accept="image/*" />

            

            {{-- Contenedor dinámico de previsualización y descripción por foto --}}

            <div id="imagenesPreview" class="row"></div>

        </div>



        <button type="submit" class="btn btn-success mt-4">✅ Finalizar visita</button>

    </form>



    <button type="button" class="btn btn-secondary mt-3" onclick="history.back()">Cancelar</button>

</div>



<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>

   let pads = {};

// Estructura clave para guardar objetos { id: "...", base64: "...", descripcion: "..." }

let coleccionImagenes = []; 



document.addEventListener('DOMContentLoaded', function() {

    // Inicialización de pads

    pads['responsable'] = new SignaturePad(document.getElementById('firmaResponsableCanvas'));

    pads['recibe'] = new SignaturePad(document.getElementById('firmaRecibeCanvas'));

    pads['testigo'] = new SignaturePad(document.getElementById('firmaTestigoCanvas'));



    // Procesador incremental de imágenes (Una a una)

    const procesarImagenUnitaria = function(event) {

        const files = event.target.files;

        if (!files || files.length === 0) return;



        const file = files[0]; 

        const reader = new FileReader();



        reader.onload = function(e) {

            const base64Data = e.target.result;

            const uniqueId = 'foto_' + Date.now(); // ID único para rastrear esta foto y su textarea



            // 1. Inyectamos el objeto base con la descripción vacía inicialmente

            coleccionImagenes.push({

                id: uniqueId,

                base64: base64Data,

                descripcion: '' // 👈 Se llenará dinámicamente con el evento oninput

            });



            // 2. Construir la interfaz de la tarjeta con su Textarea amarrado al ID único

            const previewContainer = document.getElementById('imagenesPreview');

            const colDiv = document.createElement('div');

            colDiv.className = 'col-md-6 mb-3 image-block';

            colDiv.id = 'container_' + uniqueId;

            

            colDiv.innerHTML = `

                <div class="card p-2 border position-relative">

                    <button type="button" class="btn btn-danger btn-sm position-absolute" 

                            style="top:5px; right:5px; z-index:10;" 

                            onclick="eliminarImagenUnitaria('${uniqueId}')">✖</button>

                    <div class="row align-items-center">

                        <div class="col-4">

                            <img src="${base64Data}" class="img-fluid rounded border" alt="Evidencia">

                        </div>

                        <div class="col-8">

                            <label class="form-label small mb-1">Descripción de la foto:</label>

                            <textarea class="form-control form-control-sm" rows="2" 

                                      placeholder="¿Qué se observa en esta imagen?"

                                      oninput="actualizarDescripcionImagen('${uniqueId}', this.value)"></textarea>

                        </div>

                    </div>

                </div>

            `;

            

            previewContainer.appendChild(colDiv);

            event.target.value = ''; // Limpiar input para permitir repetir captura

        };

        

        reader.readAsDataURL(file);

    };



    document.getElementById('imagenesInput').addEventListener('change', procesarImagenUnitaria);

    document.getElementById('galeriaInput').addEventListener('change', procesarImagenUnitaria);



    // Manejar el envío del formulario

    document.getElementById('cierreVisitaForm').addEventListener('submit', async function(e) {

        e.preventDefault();



        if (pads['responsable'].isEmpty() || pads['recibe'].isEmpty()) {

            Swal.fire('Error', 'Las firmas del responsable y de quien recibe son obligatorias.', 'error');

            return;

        }



        Swal.fire({

            title: 'Guardando Cierre de Visita...',

            text: 'Procesando datos, por favor espere.',

            showConfirmButton: false,

            allowOutsideClick: false,

            didOpen: () => { Swal.showLoading(); }

        });



        const formData = new FormData(this);

        const payload = {};

        for (let [key, value] of formData.entries()) {

            payload[key] = value;

        }



        // Firmas

        payload.firma_responsable = pads['responsable'].toDataURL();

        payload.firma_recibe = pads['recibe'].toDataURL();

        payload.firma_testigo = pads['testigo'].isEmpty() ? null : pads['testigo'].toDataURL();



        // 🌟 AQUÍ ESTÁ EL MAPEO CORREGIDO: Enviamos el sub-objeto completo con base64 y descripción limpia

        payload.imagenes = coleccionImagenes.map(item => ({

            base64: item.base64,

            descripcion: item.descripcion.trim() // 👈 Ahora sí viaja el texto anexado a esta imagen específica

        }));



        payload.finalizada_en = new Date().toISOString().slice(0, 10);



        try {

            const response = await fetch('{{ route('cierre-visitas.store') }}', {

                method: 'POST',

                headers: {

                    'Content-Type': 'application/json',

                    'Accept': 'application/json',

                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value

                },

                body: JSON.stringify(payload)

            });



            const result = await response.json();



            if (response.ok) {

                Swal.fire('Éxito', result.message || 'Visita finalizada con éxito.', 'success').then(() => {

                    window.location.href = '{{ route('visitas.show', $visita->id) }}';

                });

            } else {

                Swal.fire('Error', result.message || 'Error al procesar el cierre.', 'error');

            }

        } catch (error) {

            console.error(error);

            Swal.fire('Error', 'Hubo un problema de red o el tamaño de las fotos superó el límite del servidor.', 'error');

        }

    });

});



// 💡 FUNCIÓN REACTIVA: Busca la foto por su ID único y le clava el texto que escribe el usuario

function actualizarDescripcionImagen(id, texto) {

    const fotoObj = coleccionImagenes.find(x => x.id === id);

    if (fotoObj) {

        fotoObj.descripcion = texto; // Sincronización en tiempo real

    }

}



// Remover foto de la vista y del arreglo de datos antes de enviar

function eliminarImagenUnitaria(id) {

    coleccionImagenes = coleccionImagenes.filter(x => x.id !== id);

    const elemento = document.getElementById('container_' + id);

    if (elemento) elemento.remove();

}



function clearSignature(padKey) {

    if (pads[padKey]) pads[padKey].clear();

}

</script>