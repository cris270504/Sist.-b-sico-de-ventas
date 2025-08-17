<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, router, usePage} from '@inertiajs/vue3'
import { ref, computed  } from 'vue'
import FlashNative from '@/components/FlashNative.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Category } from '@/types'

type BreadcrumbsItem = { title: string; href: string };

const breadcrumbs: BreadcrumbsItem[] = [
  { title: 'Productos', href: '/products' },
  { title: 'Crear', href: '#' },
];

const page = usePage()
const categories = computed(() => (page.props.categories as Category[]) ?? [])

const form = ref<Partial<{
  name: string;
  description: string;
  price: number;
  stock: number;
  category_id: number | null;
  active: boolean;
}>>({
  name: '',
  description: '',
  price: 0,
  stock: 0,
  category_id: null,
  active: true,
});

const resetForm = () => {
  form.value = {
    name: '',
    description: '',
    price: 0,
    stock: 0,
    category_id: null,
    active: true,
  };
};

const submit = () => {
  router.post('/products', {
    name: form.value.name,
    description: form.value.description,
    price: form.value.price,
    stock: form.value.stock,
    category_id: form.value.category_id,
    active: form.value.active,
  }, {
    onSuccess: resetForm
  })
};
</script>

<template>
    <Head title="Crear producto" />
    <AppLayout :breadcrumbs="breadcrumbs">
      <div class="flex flex-l flex-col gap-4 rounded-xl p-4">
        <h1 class="text-2xl font-bold">Nuevo producto</h1>
        <form @submit.prevent="submit" class="space-y-6 max-w-lg">
          <div
            v-for="(label,key) in {
              name: 'Nombre',
              description:'Descripción',
              price: 'Precio',
              stock: 'Stock',
              category_id: 'Categoría',
              active: 'Activo'
            }" 
            :key="key" class="space-y-2"
            >
            <Label :for="key">{{ label }}</Label>

            <template v-if="key === 'category_id'">
              <select
                id="category_id"
                v-model.number="form.category_id"
                class="border rounded px-2 py-1 w-full"
                :required="false"
              >
                <option :value="null" class="text-black">-- Sin categoría --</option>
                <option v-for="c in categories" :key="c.id" :value="c.id" class="text-black">
                  {{ c.name }}
                </option>
              </select>
            </template>
            
            <template v-else-if="key === 'active'">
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
                :type="key === 'price' ? 'number' : key === 'stock' ? 'number' : 'text'"
                :step="key === 'price' ? '0.01' : key === 'stock' ? '1' : undefined"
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