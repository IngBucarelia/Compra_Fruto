import 'bootstrap';

// Importa Bootstrap CSS (si no lo haces ya en un archivo Sass/CSS separado)
import 'bootstrap/dist/css/bootstrap.min.css';

import { createApp } from 'vue'
// resources/js/app.js
import { openDB } from './offline/store/indexeddb'; 
window.openDB = openDB; // Esto hace que esté disponible globalmente
const el = document.getElementById('offline-app')
if (el) {
  createApp(AreaForm).mount(el)
}
