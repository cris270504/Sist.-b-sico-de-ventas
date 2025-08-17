<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import FlashNative from '@/components/FlashNative.vue'

type BreadcrumbsItem = { title: string; href: string }
const breadcrumbs: BreadcrumbsItem[] = [
  { title: 'Clientes', href: '/customers' },
  { title: 'Crear', href: '#' },
]

const form = ref<{
  name: string
  phone: string
  document_type: string
  document_number: string
  active: boolean
}>({
  name: '',
  phone: '',
  document_type: '',
  document_number: '',
  active: true,
})

const resetForm = () => {
  form.value = {
    name: '',
    phone: '',
    document_type: '',
    document_number: '',
    active: true,
  }
}

const submit = () => {
  router.post(
    '/customers',
    {
      name: form.value.name,
      phone: form.value.phone,
      document_type: form.value.document_type,
      document_number: form.value.document_number,
      active: form.value.active,
    },
    { onSuccess: resetForm }
  )
}
</script>

<template>
    <Head title="Crear categoría" />
    <AppLayout :breadcrumbs="breadcrumbs">
      <div class="flex flex-l flex-col gap-4 rounded-xl p-4">
        <h1 class="text-2xl font-bold">Nuevo cliente</h1>
        <form @submit.prevent="submit" class="space-y-6 max-w-lg">
          <div
            v-for="(label,key) in {
              name: 'Nombre',
              phone:'Número de celular',
              document_type: 'Tipo de documento',
              document_number: 'Número de documento',
              active: 'Activo'
            }" 
            :key="key" class="space-y-2"
            >
            <Label :for="key">{{ label }}</Label>

            <template v-if="key === 'active'">
              <select
                id="active"
                v-model="form.active"
                class="border rounded px-2 py-1 w-full"
                required
              >
                <option :value="true" class="text-black">Sí</option>
                <option :value="false" class="text-black">No</option>
              </select>
            </template>

            <template v-else-if="key === 'document_type'">
                <select
                    id="document_type"  
                    v-model="form.document_type"
                    class="border rounded px-2 py-1 w-full"
                    required
                >
                    <option value="DNI" class="text-black">DNI</option>
                    <option value="RUC" class="text-black">RUC</option>
                </select>
            </template>

            <template v-else>
              <Input
                :id="key"
                v-model="form[key]"
                :required="true"
              />
            </template>
          </div>
          <div class="flex gap-4">
            <Button type="submit" class="bg-indigo-500 hover:bg-indigo-600">Guardar</Button>
            <Button as="a" href="/customers" variant="outline">Cancelar</Button>
          </div>
        </form>
          
      </div>
      <slot />
    <FlashNative />
    </AppLayout>
</template>