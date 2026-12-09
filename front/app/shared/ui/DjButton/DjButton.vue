<script setup lang="ts">
import { computed } from 'vue'
import { DjIcon } from '../DjIcon'
import type { IconName } from '../DjIcon'

type ButtonVariant = 'primary' | 'secondary' | 'ghost' | 'danger'

const {
  variant = 'secondary',
  icon,
  iconOnly = false,
  loading = false,
  disabled = false,
  type = 'button',
  routeName,
  routeParams,
  label,
} = defineProps<{
  variant?: ButtonVariant
  icon?: IconName
  iconOnly?: boolean
  loading?: boolean
  disabled?: boolean
  type?: 'button' | 'submit'
  routeName?: string
  routeParams?: Record<string, string>
  label?: string
}>()

const classes = computed(() => ({
  'dj-button': true,
  [`dj-button--${variant}`]: true,
  'dj-button--icon-only': iconOnly,
  'dj-button--loading': loading,
}))
const isBlocked = computed(() => disabled || loading)
const target = computed(() => ({ name: routeName, params: routeParams }))
</script>

<template>
  <NuxtLink
    v-if="routeName"
    :to="target"
    :class="classes"
    :aria-label="label"
  >
    <DjIcon v-if="icon" :name="icon" />
    <span v-if="!iconOnly" class="dj-button__label"><slot /></span>
  </NuxtLink>
  <button
    v-else
    :type="type"
    :class="classes"
    :disabled="isBlocked"
    :aria-busy="loading"
    :aria-label="label"
  >
    <DjIcon v-if="icon" :name="icon" />
    <span v-if="!iconOnly" class="dj-button__label"><slot /></span>
  </button>
</template>

<style lang="css" scoped>
.dj-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: var(--dj-space-2);
  min-height: var(--dj-size-touch);
  padding: var(--dj-space-2) var(--dj-space-4);
  border: var(--dj-border-width) solid var(--dj-color-border-strong);
  border-radius: var(--dj-radius-md);
  background: var(--dj-color-surface);
  color: var(--dj-color-text);
  font-size: var(--dj-font-size-sm);
  font-weight: var(--dj-font-weight-medium);
  text-decoration: none;
  cursor: pointer;
  transition: background var(--dj-duration-fast), border-color var(--dj-duration-fast);
}

.dj-button:disabled {
  opacity: var(--dj-opacity-disabled);
  cursor: not-allowed;
}

.dj-button:hover:not(:disabled) {
  background: var(--dj-color-surface-muted);
}

.dj-button--primary {
  border-color: var(--dj-color-primary);
  background: var(--dj-color-primary);
  color: var(--dj-color-on-primary);
}

.dj-button--primary:hover:not(:disabled) {
  background: var(--dj-color-primary-hover);
}

.dj-button--ghost {
  border-color: transparent;
  background: transparent;
}

.dj-button--danger {
  border-color: var(--dj-color-danger);
  color: var(--dj-color-danger);
}

.dj-button--danger:hover:not(:disabled) {
  background: var(--dj-color-danger-soft);
}

.dj-button--icon-only {
  min-width: var(--dj-size-touch);
  padding-inline: var(--dj-space-2);
}

.dj-button--loading {
  cursor: progress;
}
</style>
