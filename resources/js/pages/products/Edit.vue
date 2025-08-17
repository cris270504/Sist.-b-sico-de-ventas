<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import { onMounted, reactive } from 'vue'
import { Product } from '@/types'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import FlashNative from '@/components/FlashNative.vue'

type BreadcrumbsItem = { title: string; href: string }
type Category = { id: number; name: string }

const { props } = usePage()
const product = props.product as Product
const categories = props.categories as Category[]

const Breadcrumbs: BreadcrumbsItem[] = [
  { title: 'Productos', href: '/products' },
  { title: 'Editar', href: '#' },
]

const form = reactive<{
  name: string
  description?: string
  price: number | undefined
  stock: number | undefined
  category_id: number | null
  active: boolean
}>({
  name: '',
  description: undefined,
  price: undefined,
  stock: undefined,
  category_id: null,
  active: true,
})

onMounted(() => {
  form.name = product.name
  form.description = product.description ?? undefined
  form.price = product.price ?? undefined
  form.stock = product.stock ?? undefined
  form.category_id = (product as any).category_id ?? product.category?.id ?? null
  form.active = product.active ?? true
})

const resetForm = () => {
  form.name = ''
  form.description = undefined
  form.price = undefined
  form.stock = undefined
  form.category_id = null
  form.active = true
}

const submit = () => {
  router.put(`/products/${product.id}`, form, { onSuccess: resetForm })
}
</script>

<template>
  <Head title="Editar producto" />
  <AppLayout :breadcrumbs="Breadcrumbs">
    <div class="flex flex-l flex-col gap-4 rounded-xl p-4">
      <h1 class="text-2xl font-bold">Editar</h1>

      <form @submit.prevent="submit" class="space-y-6 max-w-lg">
        <div
          v-for="(label, key) in {
            name: 'Nombre',
            description: 'Descripción',
            price: 'Precio',
            stock: 'Stock',
            category_id: 'Categoría',
            active: 'Activo'
          }"
          :key="key"
          class="space-y-2"
        >
          <label :for="key">{{ label }}</label>

          <template v-if="key === 'category_id'">
            <select
              :id="key"
              v-model.number="form.category_id"
              class="border rounded px-2 py-1 w-full"
            >
              <option :value="null" class="text-black">-- Sin categoría --</option>
              <option v-for="c in categories" :key="c.id" :value="c.id" class="text-black">
                {{ c.name }}
              </option>
            </select>
          </template>

          <template v-else-if="key === 'active'">
            <select
              :id="key"
              v-model="form.active"
              class="border rounded px-2 py-1 w-full"
              required="true"
            >
              <option :value="true" class="text-black">Sí</option>
              <option :value="false" class="text-black">No</option>
            </select>
          </template>

          <template v-else>
            <Input
              :id="key"
              v-model="(form as any)[key]"
              :type="key === 'price' || key === 'stock' ? 'number' : 'text'"
              :step="key === 'price' ? '0.01' : key === 'stock' ? '1' : undefined"
              :placeholder="label"
              :required="key !== 'description'"
            />
          </template>
        </div>
        <div class="flex gap-4">
          <Button type="submit" class="bg-indigo-500 hover:bg-indigo-600">Guardar</Button>
          <Button as="a" href="/products" variant="outline">Cancelar</Button>
        </div>
      </form>
    </div>
    <slot />
    <FlashNative />
  </AppLayout>
</template>
