<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import type { Sale, SaleItem } from '@/types'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import FlashNative from '@/components/FlashNative.vue'

type BreadcrumbsItem = { title: string; href: string }

const page = usePage()
const sale = computed(() => (page.props.sale ?? {}) as Partial<Sale>)

const Breadcrumbs: BreadcrumbsItem[] = [
  { title: 'Ventas', href: '/sales' },
  { title: 'Ver', href: '#' },
]

const headerLabels: Record<string, string> = {
  series:  'Serie/N°',
  date:    'Fecha',
  customer:'Cliente',
  notes:   'Notas',
}

const fmtMoney = (n: number) =>
  new Intl.NumberFormat('es-PE', { style: 'currency', currency: 'PEN' }).format(Number(n ?? 0))

const fmtDate = (val: unknown) =>
  val ? new Date(val as any).toLocaleString('es-PE', { dateStyle: 'short', timeStyle: 'short' }) : ''

const displayValue = (key: string): string => {
  const s = sale.value
  if (!s) return ''
  if (key === 'series')   return String((s as any).series ?? s.id ?? '')
  if (key === 'date')     return fmtDate(s.date as any)
  if (key === 'customer') return s.customer?.name ?? '—'
  if (key === 'notes')    return (s.notes ?? '—') as string
  return ''
}

const items = computed<SaleItem[]>(() =>
  Array.isArray(sale.value?.items) ? (sale.value!.items as SaleItem[]) : []
)
</script>

<template>
  <Head title="Ver venta" />
  <AppLayout :breadcrumbs="Breadcrumbs">
    <div class="flex flex-col gap-4 rounded-xl p-4">
      <h1 class="text-2xl font-bold">Detalle de la venta</h1>
      <div class="w-full overflow-x-auto">
        <div class="flex gap-6 whitespace-nowrap py-2">
          <div
            v-for="(label, key) in headerLabels"
            :key="key"
            class="flex items-baseline gap-2"
            :title="displayValue(key)"
          >
            <span class="text-sm font-semibold text-slate-600">{{ label }}:</span>
            <span class="text-sm font-medium">
              {{ displayValue(key) }}
            </span>
          </div>
        </div>
      </div>

      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>#</TableHead>
            <TableHead>Producto</TableHead>
            <TableHead class="text-right">P. Unit.</TableHead>
            <TableHead class="text-right">Cantidad</TableHead>
            <TableHead class="text-right">Subtotal</TableHead>
          </TableRow>
        </TableHeader>

        <TableBody>
          <TableRow v-for="(it, idx) in items" :key="it.id">
            <TableCell>{{ idx + 1 }}</TableCell>
            <TableCell>{{ it.product?.name ?? '—' }}</TableCell>
            <TableCell class="text-right">{{ fmtMoney(it.unit_price) }}</TableCell>
            <TableCell class="text-right">{{ it.quantity }}</TableCell>
            <TableCell class="text-right">{{ fmtMoney(it.total) }}</TableCell>
          </TableRow>

          <TableRow>
            <TableCell colspan="3"></TableCell>
            <TableCell class="text-right font-semibold">Total</TableCell>
            <TableCell class="text-right font-semibold">
              {{ sale?.total != null ? fmtMoney(sale.total as number) : fmtMoney(0) }}
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>
    <slot />
    <FlashNative />
  </AppLayout>
</template>
