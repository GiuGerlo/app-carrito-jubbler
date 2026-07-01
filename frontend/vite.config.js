import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// https://vite.dev/config/
export default defineConfig({
  plugins: [vue()],
  server: {
    host: true,
    port: 5173,
    // El bind mount de Windows->contenedor Linux no propaga eventos de FS;
    // el polling permite que el hot-reload funcione igual.
    // interval alto = menos CPU (el polling constante hacía lento a Windows).
    watch: { usePolling: true, interval: 800 },
  },
})
