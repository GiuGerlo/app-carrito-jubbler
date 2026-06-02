// Formatea un número como moneda argentina: $ 1.234,56
const fmt = new Intl.NumberFormat('es-AR', {
  style: 'currency',
  currency: 'ARS',
  minimumFractionDigits: 2,
})

export function money(n) {
  return fmt.format(Number(n))
}
