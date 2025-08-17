<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Table, TableBody, TableCaption, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import FlashNative from '@/components/FlashNative.vue'

type Customer = { id: number; name: string }
type Product  = { id: number; name: string; price: number; stock: number }
type SaleItem = {
  id?: number | null
  product_id: number | null
  description: string
  quantity: number
  unit_price: number
}
type SaleHeader = {
  id: number
  customer_id: number | null
  notes: string | null
  items: Array<{
    id?: number
    product_id?: number
    description?: string | null
    quantity: number
    unit_price: number
    product?: { id: number; name: string }
  }>
}

const props = defineProps<{
  sale: SaleHeader
  customers: Customer[]
  products: Product[]
}>()

const breadcrumbs = [
  { title: 'Ventas', href: '/sales' },
  { title: 'Editar', href: '#' },
]

const form = ref<{
  customer_id: number | null
  notes: string | null
  items: SaleItem[]
}>({
  customer_id: props.sale.customer_id,
  notes: props.sale.notes,
  items: (props.sale.items ?? []).map(it => ({
    id: it.id ?? null,
    product_id: (it.product_id ?? it.product?.id) ?? null,
    description: it.description ?? (it.product?.name ?? ''),
    quantity: Number(it.quantity ?? 1),
    unit_price: Number(it.unit_price ?? 0),
  })),
})

const lineTotal = (it: SaleItem) =>
  it.quantity > 0 && it.unit_price != null ? Number((it.quantity * it.unit_price).toFixed(2)) : 0

const subtotal = computed(() =>
  form.value.items.reduce((acc, it) => acc + lineTotal(it), 0)
)

const addRow = () => {
  form.value.items.push({ id: null, product_id: null, description: '', quantity: 1, unit_price: 0 })
}

const removeRow = (idx: number) => {
  form.value.items.splice(idx, 1)
}

const onSelectProduct = (row: SaleItem) => {
  const p = props.products.find(x => x.id === row.product_id!)
  if (p) {
    row.unit_price = p.price
    if (!row.description) row.description = p.name
  } else {
    row.unit_price = 0
  }
}

const submit = () => {
  router.put(`/sales/${props.sale.id}`, {
    customer_id: form.value.customer_id,
    notes: form.value.notes,
    items: form.value.items.map(it => ({
      id: it.id ?? null,                
      product_id: it.product_id,
      description: it.description,
      quantity: it.quantity,
      unit_price: it.unit_price,
    })),
  })
}
</script>

<template>
  <Head title="Editar Venta" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex flex-col gap-4 rounded-xl p-4">
      <h1 class="text-2xl font-bold">Editar Venta</h1>

      <form @submit.prevent="submit" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-3xl">
          <div class="space-y-2 md:col-span-2">
            <Label for="customer_id">Cliente</Label>
            <select
              id="customer_id"
              v-model.number="form.customer_id"
              class="border rounded px-2 py-1 w-full text-white"
              required
            >
              <option :value="null" disabled class="text-black">Seleccione un cliente</option>
              <option v-for="c in props.customers" :key="c.id" :value="c.id" class="text-black">
                {{ c.name }}
              </option>
            </select>
          </div>

          <div class="space-y-2 md:col-span-2">
            <Label for="notes">Observaciones</Label>
            <textarea id="notes" v-model="form.notes" class="border rounded px-2 py-1 w-full text-black" rows="3" />
          </div>
        </div>

        <div class="space-y-2">
          <Table>
            <TableCaption>Items de la venta</TableCaption>

            <TableHeader>
              <TableRow>
                <TableHead>Producto</TableHead>
                <TableHead>Descripción</TableHead>
                <TableHead class="text-right">Cantidad</TableHead>
                <TableHead class="text-right">Precio Unit.</TableHead>
                <TableHead class="text-right">Total</TableHead>
                <TableHead />
              </TableRow>
            </TableHeader>

            <TableBody>
              <TableRow v-for="(it, idx) in form.items" :key="idx">
                <TableCell>
                  <select
                    v-model.number="it.product_id"
                    @change="onSelectProduct(it)"
                    class="border rounded px-2 py-1 w-full text-white"
                    required
                  >
                    <option :value="null" disabled class="text-black">Seleccione</option>
                    <option
                      v-for="p in props.products"
                      :key="p.id"
                      :value="p.id"
                      :disabled="p.stock <= 0 && p.id !== it.product_id"
                      class="text-black"
                    >
                      {{ p.name }} (S/ {{ p.price }} | stock: {{ p.stock }})
                    </option>
                  </select>
                </TableCell>

                <TableCell>
                  <Input v-model="it.description" placeholder="Descripción (opcional)" />
                </TableCell>

                <TableCell class="text-right">
                  <Input type="number" min="1" step="1" v-model.number="it.quantity" required />
                </TableCell>

                <TableCell class="text-right">
                  <Input
                    type="number"
                    min="0"
                    step="0.01"
                    v-model.number="it.unit_price"
                    @input="it.unit_price = $event.target.value === '' ? 0 : Number($event.target.value)"
                    required
                  />
                </TableCell>

                <TableCell class="text-right">
                  {{ lineTotal(it).toFixed(2) }}
                </TableCell>

                <TableCell class="text-center">
                  <Button
                    type="button"
                    class="bg-rose-500 hover:bg-rose-600"
                    @click="removeRow(idx)"
                    v-if="form.items.length > 1"
                  >
                    Quitar
                  </Button>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>

          <Button type="button" class="bg-slate-600 hover:bg-slate-700" @click="addRow">
            + Agregar ítem
          </Button>
        </div>

        <div class="flex justify-end items-center max-w-3xl">
          <div class="text-lg">
            <span class="font-semibold">Subtotal: </span>
            <span>S/ {{ subtotal.toFixed(2) }}</span>
          </div>
        </div>

        <div class="flex gap-4">
          <Button type="submit" class="bg-indigo-500 hover:bg-indigo-600">Actualizar</Button>
          <Button as="a" href="/sales" variant="outline">Cancelar</Button>
        </div>
      </form>
    </div>
    <slot />
    <FlashNative />
  </AppLayout>
</template>
