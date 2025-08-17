<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import { onMounted, reactive } from 'vue'
import { Category } from '@/types'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import FlashNative from '@/components/FlashNative.vue'

type BreadcrumbsItem = { title: string; href: string }

const Breadcrumbs: BreadcrumbsItem[] = [
  { title: 'Categories', href: '/categories' },
  { title: 'Editar', href: '#' },
]

const { props } = usePage()
const category = props.category as Category

const form = reactive<{
  name: string
  description?: string
  active: boolean
}>({
  name: '',
  description: undefined,
  active: true,
})

onMounted(() => {
  form.name = category.name
  form.description = category.description ?? undefined
  form.active = category.active ?? true
})

const resetForm = () => {
  form.name = ''
  form.description = undefined
  form.active = true
}

const submit = () => {
  router.put(`/categories/${category.id}`, form, { onSuccess: resetForm })
}
</script>

<template>
  <Head title="Editar categoría" />
  <AppLayout :breadcrumbs="Breadcrumbs">
    <div class="flex flex-l flex-col gap-4 rounded-xl p-4">
      <h1 class="text-2xl font-bold">Editar</h1>

      <form @submit.prevent="submit" class="space-y-6 max-w-lg">
        <div
          v-for="(label, key) in {
            name: 'Nombre',
            description: 'Descripción',
            active: 'Activo'
          }"
          :key="key"
          class="space-y-2"
        >
          <label :for="key">{{ label }}</label>

          <template v-if="key === 'active'">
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
              :placeholder="label"
              :required="key !== 'description'"
            />
          </template>
        </div>

        <div class="flex gap-4">
          <Button type="submit" class="bg-indigo-500 hover:bg-indigo-600">Guardar</Button>
          <Button as="a" href="/categories" variant="outline">Cancelar</Button>
        </div>
      </form>
    </div>
    <slot />
    <FlashNative />
  </AppLayout>
</template>
