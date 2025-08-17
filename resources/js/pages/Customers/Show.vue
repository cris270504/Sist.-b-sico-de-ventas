<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import type { Customer } from '@/types'
import FlashNative from '@/components/FlashNative.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

type BreadcrumbsItem = { title: string; href: string }

const page = usePage()
const customer = computed(() => (page.props.customer ?? {}) as Partial<Customer>)

const Breadcrumbs: BreadcrumbsItem[] = [
  { title: 'Clientes', href: '/customers' },
  { title: 'Ver', href: '#' },
]

const displayValue = (key: string): string => {
  const c = customer.value
  if (!c) return ''
  if (key === 'active') return typeof c.active === 'boolean' ? (c.active ? 'Sí' : 'No') : ''
  return String((c as any)[key] ?? '')
}
</script>

<template>
  <Head title="Ver Cliente" />
  <AppLayout :breadcrumbs="Breadcrumbs">
    <div class="flex flex-col gap-4 rounded-xl p-4">
      <h1 class="text-2xl font-bold">Detalle</h1>

      <div class="space-y-6 max-w-lg">
        <div
          v-for="(label, key) in {
            name: 'Nombre',
            phone: 'Número de celular',
            document_type: 'Tipo de documento',
            document_number: 'Número de documento',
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
            <a href="/customers">Volver</a>
          </Button>
        </div>
      </div>
    </div>
    <slot />
    <FlashNative />
  </AppLayout>
</template>
