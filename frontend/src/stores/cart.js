import { defineStore } from 'pinia'
import { createSale } from '../api/sales'

// Redondeo a 2 decimales (los importes vienen como string neto del backend).
function round2(n) {
  return Math.round((n + Number.EPSILON) * 100) / 100
}

export const useCartStore = defineStore('cart', {
  state: () => ({
    // items: [ { product, cantidad } ]  -> product es el objeto completo de la API
    items: [],
  }),

  getters: {
    // Cantidad total de unidades (para el badge del header).
    count: (state) => state.items.reduce((acc, it) => acc + it.cantidad, 0),

    // Por línea: neto = precio_unitario * cantidad
    lineas: (state) =>
      state.items.map((it) => {
        const neto = round2(Number(it.product.precio_unitario) * it.cantidad)
        const ivaPct = Number(it.product.iva)
        const ivaMonto = round2(neto * (ivaPct / 100))
        return {
          id: it.product.id,
          detalle: it.product.detalle,
          cantidad: it.cantidad,
          precioUnitario: Number(it.product.precio_unitario),
          ivaPct,
          neto,
          ivaMonto,
          total: round2(neto + ivaMonto),
          stock: it.product.stock,
        }
      }),

    subtotalNeto() {
      return round2(this.lineas.reduce((acc, l) => acc + l.neto, 0))
    },

    totalIva() {
      return round2(this.lineas.reduce((acc, l) => acc + l.ivaMonto, 0))
    },

    total() {
      return round2(this.subtotalNeto + this.totalIva)
    },

    // IVA discriminado por alícuota: { "21": 376.93, "13": ... } (solo display, espejo del backend).
    ivaPorAlicuota() {
      const map = {}
      for (const l of this.lineas) {
        map[l.ivaPct] = round2((map[l.ivaPct] || 0) + l.ivaMonto)
      }
      return map
    },

    isEmpty() {
      return this.items.length === 0
    },
  },

  actions: {
    add(product, qty = 1) {
      const existing = this.items.find((it) => it.product.id === product.id)
      if (existing) {
        existing.cantidad = Math.min(existing.cantidad + qty, product.stock)
      } else {
        this.items.push({ product, cantidad: Math.min(qty, product.stock) })
      }
    },

    setQty(productId, qty) {
      const it = this.items.find((i) => i.product.id === productId)
      if (!it) return
      const n = Math.max(1, Math.min(qty, it.product.stock))
      it.cantidad = n
    },

    remove(productId) {
      this.items = this.items.filter((it) => it.product.id !== productId)
    },

    clear() {
      this.items = []
    },

    // Cierra la compra: POST /api/sales. Devuelve el id de la venta creada.
    async checkout() {
      const payload = this.items.map((it) => ({
        product_id: it.product.id,
        cantidad: it.cantidad,
      }))
      const sale = await createSale(payload)
      return sale.id
    },
  },
})
