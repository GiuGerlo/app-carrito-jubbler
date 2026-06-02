<script setup>
import { ref, onMounted } from 'vue'
import { CheckCircle2, ArrowLeft } from 'lucide-vue-next'
import { getSale } from '../api/sales'
import { money } from '../utils/money'
import SkeletonBlock from '../components/SkeletonBlock.vue'

const props = defineProps({ id: { type: [String, Number], required: true } })

const sale = ref(null)
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    sale.value = await getSale(props.id)
  } catch (e) {
    // Toma el mensaje claro del backend (ej: "Venta no encontrada.").
    error.value = e?.response?.data?.message || 'No se pudo cargar la venta.'
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <h1>Venta #{{ id }}</h1>

  <div v-if="loading" class="skel">
    <SkeletonBlock height="1.2rem" width="40%" />
    <SkeletonBlock height="9rem" radius="10px" />
    <SkeletonBlock height="7rem" width="340px" radius="10px" />
  </div>
  <p v-else-if="error" class="error">{{ error }}</p>

  <template v-else-if="sale">
    <div class="ok">
      <CheckCircle2 :size="18" :stroke-width="2" />
      <span>Compra registrada. Estos son los datos que recibiría el ERP.</span>
    </div>

    <div class="meta muted">
      <span>Estado: {{ sale.status }}</span>
      <span>Fecha: {{ new Date(sale.fecha).toLocaleString('es-AR') }}</span>
    </div>

    <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Cód.</th>
          <th>Detalle</th>
          <th class="num">Cant.</th>
          <th class="num">P. neto</th>
          <th class="num">IVA %</th>
          <th class="num">Subt. neto</th>
          <th class="num">IVA $</th>
          <th class="num">Subt. total</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(it, i) in sale.items" :key="i">
          <td>{{ it.codigo }}</td>
          <td>{{ it.detalle }}</td>
          <td class="num">{{ it.cantidad }}</td>
          <td class="num">{{ money(it.precio_unitario_neto) }}</td>
          <td class="num">{{ Number(it.iva_porcentaje) }}%</td>
          <td class="num">{{ money(it.subtotal_neto) }}</td>
          <td class="num">{{ money(it.iva_monto) }}</td>
          <td class="num">{{ money(it.subtotal_total) }}</td>
        </tr>
      </tbody>
    </table>
    </div>

    <div class="totales">
      <div><span class="muted">Neto</span><span>{{ money(sale.totales.neto) }}</span></div>
      <div class="iva-detalle">
        <span class="muted">IVA por alícuota</span>
        <ul>
          <li v-for="(monto, pct) in sale.totales.iva_por_alicuota" :key="pct">
            <span class="muted">{{ Number(pct) }}%</span><span>{{ money(monto) }}</span>
          </li>
        </ul>
      </div>
      <div><span class="muted">IVA total</span><span>{{ money(sale.totales.iva) }}</span></div>
      <div class="total"><span>Total</span><span>{{ money(sale.totales.total) }}</span></div>
    </div>

    <div class="acciones">
      <RouterLink to="/sales" class="btn btn-outline">
        <ArrowLeft :size="16" :stroke-width="1.75" />
        Ver todas las ventas
      </RouterLink>
      <RouterLink to="/" class="btn">Volver a productos</RouterLink>
    </div>
  </template>
</template>

<style scoped>
.ok {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  color: var(--text);
  font-weight: 500;
  margin-bottom: 0.5rem;
}
.ok :deep(svg) {
  color: #16a34a;
}
.meta {
  display: flex;
  gap: 1.5rem;
  font-size: 0.9rem;
  margin-bottom: 1.25rem;
}
.skel {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}
.table-wrap {
  overflow-x: auto;
  margin-bottom: 1.5rem;
}
table {
  width: 100%;
  border-collapse: collapse;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  font-size: 0.88rem;
}
th,
td {
  padding: 0.6rem 0.7rem;
  white-space: nowrap;
  text-align: left;
  border-bottom: 1px solid var(--border);
}
tbody tr:last-child td {
  border-bottom: none;
}
th {
  font-size: 0.74rem;
  font-weight: 500;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.02em;
}
.num {
  text-align: right;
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
  gap: 0.75rem;
  justify-content: flex-end;
  margin-top: 1.5rem;
}
.error {
  color: var(--danger);
}
</style>
