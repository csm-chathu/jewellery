import { fmtDate } from './date.js'

const WARRANTY_MONTHS = 6

export function warrantyText(sale) {
  const label = `${WARRANTY_MONTHS} Month Warranty`
  // An uncollected booking has no start date yet
  if (sale.sale_type === 'booking' && !sale.delivered_at) return `${label} from collection`

  const end = new Date(sale.delivered_at || sale.sold_at)
  const day = end.getDate()
  end.setMonth(end.getMonth() + WARRANTY_MONTHS)
  if (end.getDate() !== day) end.setDate(0)
  return `${label} (until ${fmtDate(end)})`
}
