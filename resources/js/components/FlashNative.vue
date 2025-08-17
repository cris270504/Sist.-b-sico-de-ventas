<script setup lang="ts">
import { usePage } from '@inertiajs/vue3'
import { computed, onMounted, watch } from 'vue'

type Flash = { success?: string|null; error?: string|null; warning?: string|null; info?: string|null }

const page = usePage()
const flash = computed(() => (page.props.flash ?? {}) as Flash)

const showAlerts = (f?: Flash) => {
  if (!f) return
  if (f.error)   alert(f.error)
  if (f.success) alert(f.success)
  if (f.warning) alert(f.warning)
  if (f.info)    alert(f.info)
}

onMounted(() => showAlerts(flash.value))
// Si cambian los props (navegaciones de Inertia), vuelve a mostrar
watch(flash, (f, old) => {
  // evita repetir si es exactamente igual
  if (JSON.stringify(f) !== JSON.stringify(old)) showAlerts(f)
})
</script>

<template></template>
