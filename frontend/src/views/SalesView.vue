<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { ChevronRight, ReceiptText } from 'lucide-vue-next'
import { getSales } from '../api/sales'
import { money } from '../utils/money'
import SkeletonBlock from '../components/SkeletonBlock.vue'

const router = useRouter()
const sales = ref([])
const loading = ref(true)
const conectando = ref(false)
const error = ref('')

const MAX_INTENTOS = 45
let intentos = 0
let timer = null

// Mismo patrón que ProductsView: reintenta si el backend aún no responde.
async function cargar() {
  try {
    sales.value = await getSales()
    conectando.value = false
    loading.value = false
    error.value = ''
  } catch (e) {
    if (!e.response) {
      intentos++
      if (intentos >= MAX_INTENTOS) {
        loading.value = false
        conectando.value = false
        error.value = 'No se pudo conectar con el servidor.'
        return
      }
      conectando.value = true
      timer = setTimeout(cargar, 2000)
    } else {
      loading.value = false
      conectando.value = false
      error.value = 'No se pudieron cargar las ventas.'
    }
  }
}

function reintentar() {
  intentos = 0
  error.value = ''
  loading.value = true
  cargar()
}

onMounted(cargar)
onUnmounted(() => {
  if (timer) clearTimeout(timer)
})

function fecha(iso) {
  return new Date(iso).toLocaleString('es-AR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

function abrir(id) {
  router.push({ name: 'sale', params: { id } })
}
</script>

<template>
  <h1>Ventas</h1>

  <p v-if="conectando" class="aviso">
    Levantando el servidor… el primer arranque puede tardar hasta ~1 minuto.
  </p>

  <div v-if="error" class="error">
    <p>{{ error }}</p>
    <button class="btn btn-outline" @click="reintentar">Reintentar</button>
  </div>

  <div v-else-if="loading || conectando" class="skel-list">
    <SkeletonBlock v-for="n in 5" :key="n" height="2.4rem" radius="8px" />
  </div>

  <div v-else-if="sales.length === 0" class="vacio">
    <ReceiptText :size="32" :stroke-width="1.25" />
    <p class="muted">Todavía no hay ventas registradas.</p>
    <RouterLink to="/" class="btn btn-outline">Ir a productos</RouterLink>
  </div>

  <div v-else class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Fecha</th>
        <th class="num">Items</th>
        <th class="num">Total</th>
        <th>Estado</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="s in sales" :key="s.id" class="fila" @click="abrir(s.id)">
        <td>{{ s.id }}</td>
        <td>{{ fecha(s.fecha) }}</td>
        <td class="num">{{ s.cantidad_items }}</td>
        <td class="num">{{ money(s.total) }}</td>
        <td><span class="chip">{{ s.status }}</span></td>
        <td class="num"><ChevronRight :size="16" :stroke-width="1.75" class="muted" /></td>
      </tr>
    </tbody>
  </table>
  </div>
</template>

<style scoped>
.vacio {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.75rem;
  padding: 3rem 1rem;
  color: var(--text-muted);
}
.skel-list {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  margin-top: 1rem;
}
.table-wrap {
  margin-top: 1rem;
  overflow-x: auto;
}
table {
  width: 100%;
  border-collapse: collapse;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
}
th,
td {
  padding: 0.7rem 0.9rem;
  text-align: left;
  border-bottom: 1px solid var(--border);
}
tbody tr:last-child td {
  border-bottom: none;
}
th {
  font-size: 0.78rem;
  font-weight: 500;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.03em;
}
.num {
  text-align: right;
}
.fila {
  cursor: pointer;
}
.fila:hover {
  background: #f5f5f5;
}
.chip {
  font-size: 0.78rem;
  padding: 0.1rem 0.55rem;
  border: 1px solid var(--border-strong);
  border-radius: 999px;
  color: var(--text-muted);
}
.aviso {
  color: var(--text-muted);
  margin: 0.5rem 0 1rem;
  font-size: 0.95rem;
}
.error {
  color: var(--danger);
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 0.75rem;
  margin: 0.5rem 0 1rem;
}
</style>
