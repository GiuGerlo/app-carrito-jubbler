<script setup>
// Placeholder animado para estados de carga (equivalente al <Skeleton> de shadcn).
defineProps({
  width: { type: String, default: '100%' },
  height: { type: String, default: '1rem' },
  radius: { type: String, default: '6px' },
})
</script>

<template>
  <span
    class="skeleton"
    :style="{ width, height, borderRadius: radius }"
  />
</template>

<style scoped>
.skeleton {
  display: block;
  background: linear-gradient(90deg, #ededed 25%, #f5f5f5 50%, #ededed 75%);
  background-size: 200% 100%;
  animation: pulse 1.3s ease-in-out infinite;
}
@keyframes pulse {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}
</style>
