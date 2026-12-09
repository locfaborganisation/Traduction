<script setup lang="ts">
defineProps<{ label: string }>()
</script>

<template>
  <div class="dj-spinner" role="status">
    <span class="dj-spinner__ring" aria-hidden="true" />
    <span>{{ label }}</span>
  </div>
</template>

<style lang="css" scoped>
.dj-spinner {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: var(--dj-space-3);
  padding: var(--dj-space-5);
  color: var(--dj-color-text-muted);
}

.dj-spinner__ring {
  width: var(--dj-size-icon);
  height: var(--dj-size-icon);
  border: var(--dj-border-width-strong) solid var(--dj-color-border);
  border-top-color: var(--dj-color-primary);
  border-radius: var(--dj-radius-pill);
  animation: dj-spin 0.8s linear infinite;
}

@keyframes dj-spin {
  to {
    transform: rotate(360deg);
  }
}
</style>
