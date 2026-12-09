<script setup lang="ts">
type AlertTone = 'error' | 'success' | 'info'

const { tone = 'info' } = defineProps<{ tone?: AlertTone }>()
</script>

<template>
  <div class="dj-alert" :class="`dj-alert--${tone}`" :role="tone === 'error' ? 'alert' : 'status'">
    <slot />
  </div>
</template>

<style lang="css" scoped>
.dj-alert {
  padding: var(--dj-space-3) var(--dj-space-4);
  border-radius: var(--dj-radius-md);
  background: var(--dj-color-primary-soft);
  font-size: var(--dj-font-size-sm);
}

.dj-alert--error {
  background: var(--dj-color-danger-soft);
  color: var(--dj-color-danger);
}

.dj-alert--success {
  background: var(--dj-color-success-soft);
  color: var(--dj-color-success);
}
</style>
