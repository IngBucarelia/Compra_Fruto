@extends('layouts.app')

@section('content')

<style>
.container{
    background-color: rgba(129, 165, 114, 0.929);
    padding: 20px;
}

.title{
    text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 30px; 
    color: #fdffe5; 
    text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;
}

@media (max-width: 968px) {

         .container.offline-form-container {
        background-color: rgba(129, 165, 114, 0.929); /* Color de fondo específico para este formulario */
    }
        .button-group-top {
            flex-direction: row;
            justify-content: flex-start;
        }

         .container.offline-form-container {
        padding: 15px;
            margin-top: 15px;
            border-radius: 0;
            box-shadow: none;
            width: 123%;
            max-width: none;
            margin-left: -60px !important;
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

 .container {
        margin-left: -70px;
        width: 125%;
    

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

<div class="container">
    <h3 class="title">✏️ Editar Sanidad</h3><h3> - {{ $visita->proveedor->proveedor_nombre }}</h3>

    <form method="POST" action="{{ route('sanidades.update', $sanidad->id) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="visita_id" value="{{ $visita->id }}">
        <!-- Enfermedades dinámicas -->
        <div id="enfermedades-container" class="mb-4">
            <h5>Enfermedades</h5>
            <button type="button" class="btn btn-sm btn-primary mb-2" onclick="addEnfermedad()">➕ Agregar enfermedad</button>
        </div>

        <!-- Plagas dinámicas -->
        <div id="plagas-container" class="mb-4">
            <h5>Plagas</h5>
            <button type="button" class="btn btn-sm btn-primary mb-2" onclick="addPlaga()">➕ Agregar plaga</button>
        </div>

        <!-- Otros campos -->
        <div class="form-group mb-3">
            <label for="otros">Otros:</label>
            <input type="text" name="otros" class="form-control" value="{{ old('otros', $sanidad->otros) }}">
        </div>
        <div class="form-check mb-3">
          <input type="checkbox" name="censo_enfermedades" class="form-check-input"
                 {{ old('censo_enfermedades', $sanidad->censo_enfermedades) ? 'checked' : '' }}>
          <label class="form-check-label">Censo de enfermedades</label>
        </div>
        <div class="form-group mb-3">
          <label>Ciclos lectura enfermedades</label>
          <input type="text" name="ciclos_lectura_enfermedades" class="form-control"
                 value="{{ old('ciclos_lectura_enfermedades', $sanidad->ciclos_lectura_enfermedades) }}">
        </div>
        <div class="form-group mb-3">
          <label>Ciclos lectura plagas</label>
          <input type="text" name="ciclos_lectura_plagas" class="form-control"
                 value="{{ old('ciclos_lectura_plagas', $sanidad->ciclos_lectura_plagas) }}">
        </div>
        @foreach ($sanidad->trampas as $trampa)
	  addTrampa(
	    "{{ $trampa->ciclos }}",
	    "{{ $trampa->machos_capturados }}",
	    "{{ $trampa->hembras_capturadas }}"
	  );
	@endforeach

        <div id="trampas-container" class="mb-4">
          <h5>Trampas Palmarum</h5>
          <button type="button" class="btn btn-sm btn-primary mb-2" onclick="addTrampa()">➕ Agregar trampa</button>
        </div>




        <div class="form-group mb-3">
            <label for="observaciones">Observaciones:</label>
            <textarea name="observaciones" class="form-control">{{ old('observaciones', $sanidad->observaciones) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">💾 Actualizar</button>
        <a href="{{ route('sanidades.create', ['visita_id' => $visita->id]) }}" class="btn btn-secondary">↩️ Cancelar</a>
    </form>
</div>

<script>
  let currentEnfermedadIndex = 0;
  let currentPlagaIndex = 0;

  function addEnfermedad(nombre = '', estado = '') {
    const container = document.getElementById('enfermedades-container');
    const group = document.createElement('div');
    group.classList.add('row','gx-2','align-items-end','mb-2');
    const uniqueId = `enfermedad_${currentEnfermedadIndex}`;
    group.innerHTML = `
      <div class="col-md-5">
        <label for="${uniqueId}_nombre">Enfermedad:</label>
        <input type="text" name="enfermedades[${currentEnfermedadIndex}][nombre]" id="${uniqueId}_nombre" class="form-control" value="${nombre}">
      </div>
      <div class="col-md-5">
        <label for="${uniqueId}_estado">Estado:</label>
        <input type="text" name="enfermedades[${currentEnfermedadIndex}][estado]" id="${uniqueId}_estado" class="form-control" value="${estado}">
      </div>
      <div class="col-md-2 d-grid">
        <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">✖️</button>
      </div>`;
    container.appendChild(group);
    currentEnfermedadIndex++;
  }

  function addPlaga(nombre = '', estado = '') {
    const container = document.getElementById('plagas-container');
    const group = document.createElement('div');
    group.classList.add('row','gx-2','align-items-end','mb-2');
    const uniqueId = `plaga_${currentPlagaIndex}`;
    group.innerHTML = `
      <div class="col-md-5">
        <label for="${uniqueId}_nombre">Plaga:</label>
        <input type="text" name="plagas[${currentPlagaIndex}][nombre]" id="${uniqueId}_nombre" class="form-control" value="${nombre}">
      </div>
      <div class="col-md-5">
        <label for="${uniqueId}_estado">Estado:</label>
        <input type="text" name="plagas[${currentPlagaIndex}][estado]" id="${uniqueId}_estado" class="form-control" value="${estado}">
      </div>
      <div class="col-md-2 d-grid">
        <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">✖️</button>
      </div>`;
    container.appendChild(group);
    currentPlagaIndex++;
  }

  document.addEventListener('DOMContentLoaded', function() {
    // precargar enfermedades desde backend
    @foreach ($sanidad->enfermedades as $enf)
      addEnfermedad("{{ $enf->nombre_enfermedad }}", "{{ $enf->estado }}");
    @endforeach

    // precargar plagas desde backend
    @foreach ($sanidad->plagas as $plaga)
      addPlaga("{{ $plaga->nombre_plaga }}", "{{ $plaga->estado }}");
    @endforeach

    // Si no hay ninguna, al menos mostrar un input vacío
    @if ($sanidad->enfermedades->count() === 0)
      addEnfermedad();
    @endif
    @if ($sanidad->plagas->count() === 0)
      addPlaga();
    @endif
  });
  
  let currentTrampaIndex = 0;

function addTrampa(ciclos = '', machos = '', hembras = '') {
  const container = document.getElementById('trampas-container');
  const row = document.createElement('div');
  row.classList.add('row','mb-2');

  row.innerHTML = `
    <div class="col-md-4">
      <input type="text" name="trampas[${currentTrampaIndex}][ciclos]" class="form-control" value="${ciclos}" placeholder="Ciclos">
    </div>
    <div class="col-md-3">
      <input type="number" name="trampas[${currentTrampaIndex}][machos]" class="form-control" value="${machos}" placeholder="Machos">
    </div>
    <div class="col-md-3">
      <input type="number" name="trampas[${currentTrampaIndex}][hembras]" class="form-control" value="${hembras}" placeholder="Hembras">
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">✖️</button>
    </div>
  `;

  container.appendChild(row);
  currentTrampaIndex++;
}

</script>
@endsection
