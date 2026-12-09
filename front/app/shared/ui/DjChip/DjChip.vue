<script setup lang="ts">
const selected = defineModel<boolean>({ default: false })

defineProps<{ badge?: string | number }>()
</script>

<template>
  <button
    type="button"
    class="dj-chip"
    :class="{ 'dj-chip--selected': selected }"
    :aria-pressed="selected"
    @click="selected = !selected"
  >
    <span><slot /></span>
    <span v-if="badge !== undefined" class="dj-chip__badge">{{ badge }}</span>
  </button>
</template>

<style lang="css" scoped>
.dj-chip {
  display: inline-flex;
  flex: none;
  align-items: center;
  gap: var(--dj-space-2);
  min-height: var(--dj-size-touch);
  padding: var(--dj-space-1) var(--dj-space-4);
  border: var(--dj-border-width) solid var(--dj-color-border-strong);
  border-radius: var(--dj-radius-pill);
  background: var(--dj-color-surface);
  font-size: var(--dj-font-size-sm);
  cursor: pointer;
  transition: background var(--dj-duration-fast);
}

.dj-chip--selected {
  border-color: var(--dj-color-primary);
  background: var(--dj-color-primary);
  color: var(--dj-color-on-primary);
}

.dj-chip__badge {
  font-size: var(--dj-font-size-xs);
  opacity: var(--dj-opacity-muted);
}
</style>
