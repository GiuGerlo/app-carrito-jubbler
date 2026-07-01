<script setup>
import { ref, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { Trash2 } from 'lucide-vue-next'
import { toast } from 'vue-sonner'
import { useCartStore } from '../stores/cart'
import { money } from '../utils/money'
import QtyStepper from '../components/QtyStepper.vue'

const cart = useCartStore()
const router = useRouter()

const enviando = ref(false)
const error = ref('')

// Vaciar carrito con doble confirmación (evita borrados accidentales).
const confirmandoVaciar = ref(false)
let vaciarTimer = null

function pedirVaciar() {
  confirmandoVaciar.value = true
  // ponytail: auto-desarma a los 4s para que el botón destructivo no quede armado
  clearTimeout(vaciarTimer)
  vaciarTimer = setTimeout(() => (confirmandoVaciar.value = false), 4000)
}

function cancelarVaciar() {
  confirmandoVaciar.value = false
  clearTimeout(vaciarTimer)
}

function vaciar() {
  cart.clear()
  cancelarVaciar()
  toast.success('Carrito vaciado')
}

onUnmounted(() => clearTimeout(vaciarTimer))

function quitar(l) {
  cart.remove(l.id)
  toast.success(`${l.detalle} quitado del carrito`)
}

function cambiarQty(l, valor) {
  const r = cart.setQty(l.id, Number(valor))
  // id fijo por producto: cambios rápidos actualizan el mismo toast, no apilan.
  const opts = { id: `qty-${l.id}` }
  if (r.recortado) {
    toast.warning(`Solo hay ${l.stock} de ${l.detalle}. Se dejaron ${r.cantidad}.`, opts)
  } else {
    toast.success(`${l.detalle}: cantidad actualizada a ${r.cantidad}`, opts)
  }
}

async function confirmar() {
  enviando.value = true
  error.value = ''
  try {
    const id = await cart.checkout()
    cart.clear()
    toast.success(`Compra registrada (venta #${id})`)
    router.push({ name: 'sale', params: { id } })
  } catch (e) {
    // El backend devuelve 422 con un mensaje (ej: stock insuficiente).
    error.value = e?.response?.data?.message || 'No se pudo cerrar la compra.'
    toast.error(error.value)
  } finally {
    enviando.value = false
  }
}
</script>

<template>
  <h1>Carrito</h1>

  <p v-if="cart.isEmpty" class="muted vacio">
    El carrito está vacío. <RouterLink to="/">Ver productos</RouterLink>
  </p>

  <template v-else>
    <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Producto</th>
          <th>P. neto</th>
          <th>IVA</th>
          <th>Cantidad</th>
          <th class="num">Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="l in cart.lineas" :key="l.id">
          <td>{{ l.detalle }}</td>
          <td>{{ money(l.precioUnitario) }}</td>
          <td>{{ l.ivaPct }}%</td>
          <td>
            <QtyStepper
              :model-value="l.cantidad"
              :max="l.stock"
              @update:model-value="(v) => cambiarQty(l, v)"
            />
          </td>
          <td class="num">{{ money(l.total) }}</td>
          <td class="num">
            <button class="icon-btn" title="Quitar" @click="quitar(l)">
              <Trash2 :size="16" :stroke-width="1.75" />
            </button>
          </td>
        </tr>
      </tbody>
    </table>
    </div>

    <div class="totales">
      <div><span class="muted">Subtotal neto</span><span>{{ money(cart.subtotalNeto) }}</span></div>
      <div class="iva-detalle">
        <span class="muted">IVA discriminado</span>
        <ul>
          <li v-for="(monto, pct) in cart.ivaPorAlicuota" :key="pct">
            <span class="muted">IVA {{ pct }}%</span><span>{{ money(monto) }}</span>
          </li>
        </ul>
      </div>
      <div><span class="muted">Total IVA</span><span>{{ money(cart.totalIva) }}</span></div>
      <div class="total"><span>Total</span><span>{{ money(cart.total) }}</span></div>
    </div>

    <p v-if="error" class="error">{{ error }}</p>

    <div class="acciones">
      <div class="vaciar">
        <button v-if="!confirmandoVaciar" class="btn btn-outline" @click="pedirVaciar">
          <Trash2 :size="16" :stroke-width="1.75" />
          Vaciar carrito
        </button>
        <template v-else>
          <span class="confirm-txt">¿Vaciar todo?</span>
          <button class="btn btn-outline" @click="cancelarVaciar">Cancelar</button>
          <button class="btn btn-danger" @click="vaciar">Sí, vaciar</button>
        </template>
      </div>

      <button class="btn" :disabled="enviando" @click="confirmar">
        {{ enviando ? 'Procesando…' : 'Confirmar compra' }}
      </button>
    </div>
  </template>
</template>

<style scoped>
.vacio {
  margin-top: 1rem;
}
.table-wrap {
  overflow-x: auto;
  margin: 1rem 0 1.5rem;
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
.icon-btn {
  background: none;
  border: none;
  color: var(--text-muted);
  cursor: pointer;
  padding: 0.25rem;
  display: inline-flex;
}
.icon-btn:hover {
  color: var(--danger);
}
.totales {
  width: 340px;
  max-width: 100%;
  margin-left: auto;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1.1rem 1.25rem;
}
.totales > div {
  display: flex;
  justify-content: space-between;
  padding: 0.3rem 0;
}
.iva-detalle {
  flex-direction: column;
}
.iva-detalle ul {
  margin: 0.3rem 0 0;
  padding: 0;
  list-style: none;
  font-size: 0.88rem;
}
.iva-detalle li {
  display: flex;
  justify-content: space-between;
  padding: 0.1rem 0;
}
.total {
  font-weight: 600;
  font-size: 1.1rem;
  border-top: 1px solid var(--border);
  margin-top: 0.5rem;
  padding-top: 0.6rem;
}
.acciones {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
  flex-wrap: wrap;
  margin-top: 1.25rem;
}
.vaciar {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.confirm-txt {
  color: var(--danger);
  font-size: 0.9rem;
  font-weight: 500;
}
.btn-danger {
  background: var(--danger);
  border-color: var(--danger);
  color: #fff;
}
.btn-danger:hover:not(:disabled) {
  filter: brightness(0.92);
}
.error {
  color: var(--danger);
  text-align: right;
  margin-top: 1rem;
}
</style>
