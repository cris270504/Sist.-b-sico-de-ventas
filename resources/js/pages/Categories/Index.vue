<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, Link, usePage, router } from '@inertiajs/vue3'
import { computed, watch } from 'vue'
import { Button } from '@/components/ui/button'
import { Table, TableBody, TableCaption, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { Eye, Pencil, Trash2, CirclePlus } from 'lucide-vue-next'
import type { Category } from '@/types'
import FlashNative from '@/components/FlashNative.vue'

const page = usePage()
const props = defineProps<{ categories: Category[] }>()

const breadcrumbs = [{ title: 'Categorías', href: '/categories' }]

// Captura de mensajes de Laravel
const errorMessage = computed(() => page.props.flash?.error ?? null)
const successMessage = computed(() => page.props.flash?.success ?? null)

// Mostrar alertas automáticamente cuando cambian
watch(errorMessage, (val) => {
  if (val) alert(val)
})
watch(successMessage, (val) => {
  if (val) alert(val)
})

// Función para borrar
const deleteCategory = (id: number) => {
  if (!window.confirm('¿Estás seguro de que deseas eliminar esta categoría?')) return
  router.delete(`/categories/${id}`, { preserveScroll: true })
}
</script>

<template>
  <Head title="Categorías" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <!-- Botón crear -->
    <div class="p-4">
      <Button as-child size="sm" class="bg-indigo-500 text-white hover:bg-indigo-700">
        <Link href="/categories/create"><CirclePlus /> Crear</Link>
      </Button>
    </div>

    <!-- Tabla -->
    <div class="p-4">
      <Table>
        <TableCaption>Lista de Categorías</TableCaption>
        <TableHeader>
          <TableRow>
            <TableHead>Nombre</TableHead>
            <TableHead>Descripción</TableHead>
            <TableHead>Activo</TableHead>
            <TableHead class="text-center">Acciones</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-for="category in categories" :key="category.id">
            <TableCell>{{ category.name }}</TableCell>
            <TableCell>{{ category.description || 'Sin descripción' }}</TableCell>
            <TableCell>{{ category.active ? 'Sí' : 'No' }}</TableCell>
            <TableCell class="flex justify-center gap-2">
              <Button as-child class="bg-blue-500 text-white hover:bg-blue-700">
                <Link :href="`/categories/${category.id}`"><Eye /></Link>
              </Button>
              <Button as-child class="bg-green-500 text-white hover:bg-green-700">
                <Link :href="`/categories/${category.id}/edit`"><Pencil /></Link>
              </Button>
              <Button class="bg-rose-500 text-white hover:bg-rose-700" @click="deleteCategory(category.id)">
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
