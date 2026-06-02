<script setup>
import { ref, onMounted, reactive } from 'vue'
import { Plus, RotateCcw } from 'lucide-vue-next'
import { getProducts, reseedProducts } from '../api/products'
import { useCartStore } from '../stores/cart'
import { money } from '../utils/money'
import SkeletonBlock from '../components/SkeletonBlock.vue'

const cart = useCartStore()
const products = ref([])
const loading = ref(true)
const reponiendo = ref(false)
const error = ref('')
// cantidad elegida por producto (id -> qty)
const qty = reactive({})

function initQty() {
  for (const p of products.value) qty[p.id] = 1
}

onMounted(async () => {
  try {
    products.value = await getProducts()
    initQty()
  } catch (e) {
    error.value = 'No se pudieron cargar los productos. ¿Está levantado el backend?'
  } finally {
    loading.value = false
  }
})

async function reponer() {
  reponiendo.value = true
  try {
    products.value = await reseedProducts()
    initQty()
    cart.clear() // el stock cambió, el carrito ya no es válido
  } catch (e) {
    error.value = 'No se pudo reponer el stock.'
  } finally {
    reponiendo.value = false
  }
}

// Precio final mostrado (neto + IVA) por unidad, solo informativo.
function precioConIva(p) {
  return Number(p.precio_unitario) * (1 + Number(p.iva) / 100)
}

function agregar(p) {
  cart.add(p, qty[p.id])
}
</script>

<template>
  <div class="head">
    <h1>Productos</h1>
    <button class="btn btn-outline" :disabled="reponiendo || loading" @click="reponer">
      <RotateCcw :size="16" :stroke-width="1.75" />
      {{ reponiendo ? 'Reponiendo…' : 'Reponer stock' }}
    </button>
  </div>

  <p v-if="error" class="error">{{ error }}</p>

  <!-- Skeletons mientras carga -->
  <div v-if="loading" class="grid">
    <article v-for="n in 3" :key="n" class="card">
      <SkeletonBlock height="1.1rem" width="60%" />
      <SkeletonBlock height="1.6rem" width="50%" radius="8px" />
      <SkeletonBlock height="0.8rem" width="70%" />
      <SkeletonBlock height="2.2rem" radius="8px" />
    </article>
  </div>

  <div v-else class="grid">
    <article v-for="p in products" :key="p.id" class="card">
      <div class="card-head">
        <h2>{{ p.detalle }}</h2>
        <span class="codigo muted">#{{ p.codigo }}</span>
      </div>

      <p class="precio">{{ money(p.precio_unitario) }}</p>
      <p class="precio-iva muted">
        {{ money(precioConIva(p)) }} con IVA {{ Number(p.iva) }}%
      </p>

      <p class="stock" :class="{ agotado: p.stock === 0 }">
        {{ p.stock === 0 ? 'Sin stock' : `${p.stock} en stock` }}
      </p>

      <div class="acciones">
        <input
          class="input qty"
          type="number"
          min="1"
          :max="p.stock"
          v-model.number="qty[p.id]"
          :disabled="p.stock === 0"
        />
        <button class="btn" :disabled="p.stock === 0" @click="agregar(p)">
          <Plus :size="16" :stroke-width="2" />
          Agregar
        </button>
      </div>
    </article>
  </div>
</template>

<style scoped>
.head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
}
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 1rem;
  margin-top: 1rem;
}
.card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1.25rem;
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}
.card-head {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 0.5rem;
}
.card h2 {
  margin: 0;
  font-size: 1.05rem;
}
.codigo {
  font-size: 0.8rem;
}
.precio {
  font-size: 1.4rem;
  font-weight: 600;
  margin: 0.5rem 0 0;
  letter-spacing: -0.01em;
}
.precio-iva {
  font-size: 0.82rem;
  margin: 0;
}
.stock {
  font-size: 0.85rem;
  margin: 0.4rem 0 0.6rem;
  color: var(--text-muted);
}
.stock.agotado {
  color: var(--danger);
}
.acciones {
  display: flex;
  gap: 0.5rem;
}
.qty {
  width: 64px;
}
.acciones .btn {
  flex: 1;
}
.error {
  color: var(--danger);
}
</style>
