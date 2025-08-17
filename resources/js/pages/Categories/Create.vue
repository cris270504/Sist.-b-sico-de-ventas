<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, router, usePage} from '@inertiajs/vue3'
import { ref, computed  } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import FlashNative from '@/components/FlashNative.vue'

type BreadcrumbsItem = { title: string; href: string };

const breadcrumbs: BreadcrumbsItem[] = [
  { title: 'Productos', href: '/products' },
  { title: 'Crear', href: '#' },
];

const form = ref<Partial<{
  name: string;
  description: string;
  active: boolean;
}>>({
  name: '',
  description: '',
  active: true,
});

const resetForm = () => {
  form.value = {
    name: '',
    description: '',
    active: true,
  };
};

const submit = () => {
  router.post('/categories', {
    name: form.value.name,
    description: form.value.description,
    active: form.value.active,
  }, {
    onSuccess: resetForm
  })
};
</script>

<template>
    <Head title="Crear categoría" />
    <AppLayout :breadcrumbs="breadcrumbs">
      <div class="flex flex-l flex-col gap-4 rounded-xl p-4">
        <h1 class="text-2xl font-bold">Nueva categoría</h1>
        <form @submit.prevent="submit" class="space-y-6 max-w-lg">
          <div
            v-for="(label,key) in {
              name: 'Nombre',
              description:'Descripción',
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

            <template v-else>
              <Input
                :id="key"
                v-model="form[key]"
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