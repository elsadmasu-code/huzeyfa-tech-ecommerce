export function formatCurrency(amount) {
  return `ETB ${Number(amount).toLocaleString('en-ET', { minimumFractionDigits: 2 })}`
}
