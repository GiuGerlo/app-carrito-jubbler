import api from './index'

// GET /api/sales -> { data: [ {id, fecha, status, cantidad_items, total} ] }
export async function getSales() {
  const res = await api.get('/sales')
  return res.data.data
}

// POST /api/sales  body: { items: [ {product_id, cantidad} ] }
// Devuelve la venta creada (con su id).
export async function createSale(items) {
  const res = await api.post('/sales', { items })
  return res.data.data
}

// GET /api/sales/{id} -> payload "nota de venta" listo para el ERP.
export async function getSale(id) {
  const res = await api.get(`/sales/${id}`)
  return res.data.data
}
