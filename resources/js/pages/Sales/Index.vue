<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, Link, usePage, router } from '@inertiajs/vue3'
import { computed, watch } from 'vue'
import { Button } from '@/components/ui/button'
import { Table, TableBody, TableCaption, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { Eye, Pencil, Trash2, CirclePlus } from 'lucide-vue-next'
import FlashNative from '@/components/FlashNative.vue'

type SaleIndexItem = {
  id: number
  series: string | null
  date: string
  subtotal: number
  customer?: { id: number; name: string } | null
  items_count?: number
}

const page = usePage()
defineProps<{ sales: SaleIndexItem[] }>()

const breadcrumbs = [{ title: 'Ventas', href: '/sales' }]
const errorMessage = computed(() => page.props.flash?.error ?? null)
const successMessage = computed(() => page.props.flash?.success ?? null)

watch(errorMessage, v => { if (v) alert(v) })
watch(successMessage, v => { if (v) alert(v) })

const fmtMoney = (n: number) =>
  new Intl.NumberFormat('es-PE', { style: 'currency', currency: 'PEN' }).format(Number(n ?? 0))

const fmtDate = (iso: string) =>
  new Date(iso).toLocaleString('es-PE', { dateStyle: 'short', timeStyle: 'short' })

const deleteSale = (id: number) => {
  if (!window.confirm('¿Estás seguro de que deseas eliminar esta venta?')) return
  router.delete(`/sales/${id}`, {
    preserveScroll: true,
  })
}
</script>

<template>
  <Head title="Ventas" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <Button as-child size="sm" class="bg-indigo-500 text-white hover:bg-indigo-700">
        <Link href="/sales/create"><CirclePlus class="mr-1" /> Crear</Link>
      </Button>
    </div>

    <div class="p-4">
      <Table>
        <TableCaption>Listado de Ventas</TableCaption>
        <TableHeader>
          <TableRow>
            <TableHead>Serie</TableHead>
            <TableHead>Fecha</TableHead>
            <TableHead>Cliente</TableHead>
            <TableHead>Ítems</TableHead>
            <TableHead>Subtotal</TableHead>
            <TableHead class="text-center">Acciones</TableHead>
          </TableRow>
        </TableHeader>

        <TableBody>
          <TableRow v-for="sale in sales" :key="sale.id">
            <TableCell>{{ sale.id ?? '-' }}</TableCell>
            <TableCell>{{ fmtDate(sale.date) }}</TableCell>
            <TableCell>{{ sale.customer?.name ?? '—' }}</TableCell>
            <TableCell>{{ sale.items_count ?? '—' }}</TableCell>
            <TableCell>{{ fmtMoney(sale.subtotal) }}</TableCell>

            <TableCell class="flex justify-center gap-2">
              <Button as-child class="bg-blue-500 text-white hover:bg-blue-700">
                <Link :href="`/sales/${sale.id}`"><Eye /></Link>
              </Button>
              <Button as-child class="bg-green-500 text-white hover:bg-green-700">
                <Link :href="`/sales/${sale.id}/edit`"><Pencil /></Link>
              </Button>
              <Button class="bg-rose-500 text-white hover:bg-rose-700" @click="deleteSale(sale.id)">
                <Trash2 />
              </Button>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>
    <slot />
    <FlashNative />
  </AppLayout>
</template>
