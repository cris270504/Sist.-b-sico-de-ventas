<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import type { Category } from '@/types'

// UI
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import FlashNative from '@/components/FlashNative.vue'

type BreadcrumbsItem = { title: string; href: string }

const page = usePage()
const category = computed(() => (page.props.category ?? {}) as Partial<Category>)

const Breadcrumbs: BreadcrumbsItem[] = [
  { title: 'Productos', href: '/products' },
  { title: 'Ver', href: '#' },
]

// Devuelve SIEMPRE string
const displayValue = (key: string): string => {
  const c = category.value
  if (!c) return ''
  if (key === 'description') return c.description ?? 'Sin descripción'
  if (key === 'active') return typeof c.active === 'boolean' ? (c.active ? 'Sí' : 'No') : ''
  return String((c as any)[key] ?? '')
}
</script>

<template>
  <Head title="Ver Categoría" />
  <AppLayout :breadcrumbs="Breadcrumbs">
    <div class="flex flex-col gap-4 rounded-xl p-4">
      <h1 class="text-2xl font-bold">Detalle</h1>

      <div class="space-y-6 max-w-lg">
        <div
          v-for="(label, key) in {
            name: 'Nombre',
            description: 'Descripción',
            active: 'Activo'
          }"
          :key="key"
          class="space-y-2"
        >
          <Label :for="key">{{ label }}</Label>
          <Input
            :id="key"
            :model-value="displayValue(key as string)"
            type="text"
            readonly
          />
        </div>

        <div class="flex gap-4">
          <Button as-child variant="outline">
            <a href="/categories">Volver</a>
          </Button>
        </div>
      </div>
    </div>
  </AppLayout>
  <slot />
    <FlashNative />
</template>
