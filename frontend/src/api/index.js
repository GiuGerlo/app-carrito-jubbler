import axios from 'axios'

// Instancia axios apuntando al backend Laravel.
// La URL viene de la variable de entorno VITE_API_URL (ver frontend/.env).
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL,
  headers: {
    Accept: 'application/json',
  },
})

export default api
