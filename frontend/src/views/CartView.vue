<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { Trash2 } from 'lucide-vue-next'
import { useCartStore } from '../stores/cart'
import { money } from '../utils/money'

const cart = useCartStore()
const router = useRouter()

const enviando = ref(false)
const error = ref('')

async function confirmar() {
  enviando.value = true
  error.value = ''
  try {
    const id = await cart.checkout()
    cart.clear()
    router.push({ name: 'sale', params: { id } })
  } catch (e) {
    // El backend devuelve 422 con un mensaje (ej: stock insuficiente).
    error.value = e?.response?.data?.message || 'No se pudo cerrar la compra.'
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
            <input
              class="input qty"
              type="number"
              min="1"
              :max="l.stock"
              :value="l.cantidad"
              @input="cart.setQty(l.id, Number($event.target.value))"
            />
          </td>
          <td class="num">{{ money(l.total) }}</td>
          <td class="num">
            <button class="icon-btn" title="Quitar" @click="cart.remove(l.id)">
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
.qty {
  width: 60px;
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
  justify-content: flex-end;
  margin-top: 1.25rem;
}
.error {
  color: var(--danger);
  text-align: right;
  margin-top: 1rem;
}
</style>
