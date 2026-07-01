<script setup>
import { RouterLink, RouterView } from 'vue-router'
import { Store, Boxes, ShoppingCart, ReceiptText } from 'lucide-vue-next'
import { Toaster } from 'vue-sonner'
import 'vue-sonner/style.css'
import { useCartStore } from './stores/cart'

const cart = useCartStore()
</script>

<template>
  <Toaster position="top-center" :rich-colors="true" :duration="3000" />

  <header class="topbar">
    <RouterLink to="/" class="brand">
      <Store :size="20" :stroke-width="1.75" />
      <span>Carrito Jubbler</span>
    </RouterLink>

    <nav>
      <RouterLink to="/" class="nav-link">
        <Boxes :size="18" :stroke-width="1.75" />
        <span>Productos</span>
      </RouterLink>
      <RouterLink to="/sales" class="nav-link">
        <ReceiptText :size="18" :stroke-width="1.75" />
        <span>Ventas</span>
      </RouterLink>
      <RouterLink to="/cart" class="nav-link cart-link">
        <ShoppingCart :size="18" :stroke-width="1.75" />
        <span>Carrito</span>
        <span v-if="cart.count" class="badge">{{ cart.count }}</span>
      </RouterLink>
    </nav>
  </header>

  <main class="container">
    <RouterView />
  </main>
</template>

<style scoped>
.topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.9rem 1.5rem;
  background: var(--surface);
  border-bottom: 1px solid var(--border);
}
.brand {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-weight: 600;
  font-size: 1.05rem;
  color: var(--text);
}
nav {
  display: flex;
  gap: 0.5rem;
}
.nav-link {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.4rem 0.7rem;
  border-radius: 8px;
  color: var(--text-muted);
  font-weight: 500;
  font-size: 0.9rem;
}
.nav-link:hover {
  background: #f5f5f5;
  color: var(--text);
}
.nav-link.router-link-exact-active {
  color: var(--text);
  background: #f0f0f0;
}
.cart-link {
  position: relative;
}
.badge {
  background: var(--accent);
  color: #fff;
  border-radius: 999px;
  padding: 0.05rem 0.45rem;
  font-size: 0.72rem;
  font-weight: 600;
  line-height: 1.4;
}
.container {
  max-width: 960px;
  margin: 0 auto;
  padding: 2rem 1.5rem;
}

@media (max-width: 560px) {
  .topbar {
    padding: 0.75rem 1rem;
  }
  .brand span {
    display: none; /* en móvil dejamos solo el ícono de marca */
  }
  nav {
    gap: 0.25rem;
  }
  .nav-link {
    padding: 0.4rem 0.5rem;
  }
  .nav-link span:not(.badge) {
    display: none; /* labels ocultas: solo íconos + badge */
  }
  .container {
    padding: 1.25rem 1rem;
  }
}
</style>
