import axios from 'axios'

// Instancia axios apuntando al backend Laravel.
// La URL viene de VITE_API_URL (inyectada por docker-compose o frontend/.env).
// Fallback a localhost para que el modo manual (sin Docker ni .env) funcione igual.
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: {
    Accept: 'application/json',
  },
})

export default api
