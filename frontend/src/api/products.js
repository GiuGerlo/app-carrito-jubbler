import api from './index'

// GET /api/products -> { data: [ {id, codigo, detalle, precio_unitario, iva, stock} ] }
export async function getProducts() {
  const res = await api.get('/products')
  return res.data.data
}

// POST /api/admin/reseed -> repone stock original, devuelve productos actualizados.
export async function reseedProducts() {
  const res = await api.post('/admin/reseed')
  return res.data.data
}
