<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, Link, usePage, router } from '@inertiajs/vue3'
import { computed, watch } from 'vue'
import { Button } from '@/components/ui/button'
import { Table, TableBody, TableCaption, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { Eye, Pencil, Trash2, CirclePlus } from 'lucide-vue-next'
import type { Customer } from '@/types'
import FlashNative from '@/components/FlashNative.vue'

const page = usePage()
const props = defineProps<{ customers: Customer[] }>()
const breadcrumbs = [{ title: 'Clientes', href: '/customers' }]
const errorMessage = computed(() => page.props.flash?.error ?? null)
const successMessage = computed(() => page.props.flash?.success ?? null)

const deleteCategory = (id: number) => {
  if (!window.confirm('¿Estás seguro de que deseas eliminar este cliente?')) return
  router.delete(`/customers/${id}`, { preserveScroll: true })
}
</script>

<template>
  <Head title="Clientes" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <Button as-child size="sm" class="bg-indigo-500 text-white hover:bg-indigo-700">
        <Link href="/customers/create"><CirclePlus /> Crear</Link>
      </Button>
    </div>

    <div class="p-4">
      <Table>
        <TableCaption>Lista de Clientes</TableCaption>
        <TableHeader>
          <TableRow>
            <TableHead>Nombre</TableHead>
            <TableHead>Teléfono</TableHead>
            <TableHead>Tipo de Documento</TableHead>
            <TableHead>Número de Documento</TableHead>
            <TableHead>Activo</TableHead>
            <TableHead class="text-center">Acciones</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-for="customer in customers" :key="customer.id">
            <TableCell>{{ customer.name }}</TableCell>
            <TableCell>{{ customer.phone }}</TableCell>
            <TableCell>{{ customer.document_type }}</TableCell>
            <TableCell>{{ customer.document_number }}</TableCell>
            <TableCell>{{ customer.active ? 'Sí' : 'No' }}</TableCell>
            <TableCell class="flex justify-center gap-2">
              <Button as-child class="bg-blue-500 text-white hover:bg-blue-700">
                <Link :href="`/customers/${customer.id}`"><Eye /></Link>
              </Button>
              <Button as-child class="bg-green-500 text-white hover:bg-green-700">
                <Link :href="`/customers/${customer.id}/edit`"><Pencil /></Link>
              </Button>
              <Button class="bg-rose-500 text-white hover:bg-rose-700" @click="deleteCategory(customer.id)">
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
