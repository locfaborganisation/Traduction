<script setup lang="ts">
defineProps<{ title: string, hint?: string }>()
</script>

<template>
  <div class="dj-empty">
    <p class="dj-empty__title">
      {{ title }}
    </p>
    <p v-if="hint" class="dj-empty__hint">
      {{ hint }}
    </p>
    <slot />
  </div>
</template>

<style lang="css" scoped>
.dj-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: var(--dj-space-2);
  padding: var(--dj-space-6) var(--dj-space-4);
  border: var(--dj-border-width) dashed var(--dj-color-border-strong);
  border-radius: var(--dj-radius-lg);
  text-align: center;
}

.dj-empty__title {
  font-weight: var(--dj-font-weight-medium);
}

.dj-empty__hint {
  color: var(--dj-color-text-muted);
  font-size: var(--dj-font-size-sm);
}
</style>
