import { createApp } from 'vue'
import { createPinia } from 'pinia'
import './style.css'
import App from './App.vue'
import router from './router'
import { useCartStore, CART_STORAGE_KEY } from './stores/cart'

const pinia = createPinia()
const app = createApp(App)
app.use(pinia).use(router)

// Persistir el carrito: se guarda en cada cambio y se rehidrata al recargar.
useCartStore(pinia).$subscribe((_mutation, state) => {
  localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(state.items))
})

app.mount('#app')
