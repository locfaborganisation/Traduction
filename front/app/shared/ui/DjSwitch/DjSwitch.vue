<script setup lang="ts">
const model = defineModel<boolean>({ default: false })
</script>

<template>
  <label class="dj-switch">
    <input v-model="model" class="dj-switch__input" type="checkbox" role="switch">
    <span class="dj-switch__track" aria-hidden="true" />
    <span class="dj-switch__label"><slot /></span>
  </label>
</template>

<style lang="css" scoped>
.dj-switch {
  display: inline-flex;
  align-items: center;
  gap: var(--dj-space-2);
  min-height: var(--dj-size-touch);
  cursor: pointer;
  font-size: var(--dj-font-size-sm);
}

.dj-switch__input {
  position: absolute;
  opacity: 0;
}

.dj-switch__track {
  position: relative;
  flex: none;
  width: var(--dj-space-6);
  height: var(--dj-space-5);
  border-radius: var(--dj-radius-pill);
  background: var(--dj-color-border-strong);
  transition: background var(--dj-duration-base);
}

.dj-switch__track::after {
  content: "";
  position: absolute;
  inset-block-start: var(--dj-space-1);
  inset-inline-start: var(--dj-space-1);
  width: var(--dj-space-4);
  height: var(--dj-space-4);
  border-radius: var(--dj-radius-pill);
  background: var(--dj-color-surface);
  transition: transform var(--dj-duration-base);
}

.dj-switch__input:checked + .dj-switch__track {
  background: var(--dj-color-primary);
}

.dj-switch__input:checked + .dj-switch__track::after {
  transform: translateX(var(--dj-space-3));
}

.dj-switch__input:focus-visible + .dj-switch__track {
  outline: var(--dj-focus-ring-width) solid var(--dj-color-focus);
  outline-offset: var(--dj-focus-ring-offset);
}
</style>
