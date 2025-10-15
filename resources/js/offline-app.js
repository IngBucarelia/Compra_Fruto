import { createApp } from 'vue'
import App from './offline/App.vue'
import router from './offline/router'
import 'bootstrap/dist/css/bootstrap.min.css'

console.log("Iniciando aplicación offline...");

try {
    const app = createApp(App)
    app.use(router)
    
    // IMPORTANTE: Verifica si el elemento existe antes de montar
    const mountPoint = document.querySelector('#offline-app');
    if (!mountPoint) {
        console.error("❌ ERROR: El elemento #offline-app no existe en el HTML.");
    } else {
        app.mount('#offline-app')
        console.log("✅ Vue se montó correctamente en #offline-app");
    }
} catch (error) {
    console.error("❌ ERROR CRÍTICO AL MONTAR VUE:", error);
    // Esto mostrará el error directamente en la pantalla si Vue falla al iniciar
    document.body.innerHTML = `
        <div style="background: red; color: white; padding: 20px; font-family: sans-serif;">
            <h1>Error al iniciar la aplicación</h1>
            <p>${error.message}</p>
        </div>
    `;
}