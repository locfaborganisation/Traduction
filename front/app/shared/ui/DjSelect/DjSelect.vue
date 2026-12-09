<script setup lang="ts">
import { useId } from 'vue'
import type { SelectOption } from './selectOption'

const model = defineModel<string>({ default: '' })

const { label, options, error, hideLabel = false, placeholder } = defineProps<{
  label: string
  options: SelectOption[]
  error?: string
  hideLabel?: boolean
  placeholder?: string
}>()

const selectId = useId()
</script>

<template>
  <div class="dj-select">
    <label class="dj-select__label" :class="{ 'dj-select__label--hidden': hideLabel }" :for="selectId">{{ label }}</label>
    <select :id="selectId" v-model="model" class="dj-select__control" :aria-invalid="Boolean(error)">
      <option v-if="placeholder !== undefined" value="">
        {{ placeholder }}
      </option>
      <option v-for="option in options" :key="option.value" :value="option.value">
        {{ option.label }}
      </option>
    </select>
    <p v-if="error" class="dj-select__error" role="alert">
      {{ error }}
    </p>
  </div>
</template>

<style lang="css" scoped>
.dj-select {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-1);
}

.dj-select__label {
  font-size: var(--dj-font-size-sm);
  font-weight: var(--dj-font-weight-medium);
}

.dj-select__label--hidden {
  position: absolute;
  width: 1px;
  height: 1px;
  overflow: hidden;
  clip-path: inset(50%);
}

.dj-select__control {
  min-height: var(--dj-size-touch);
  padding: var(--dj-space-2) var(--dj-space-3);
  border: var(--dj-border-width) solid var(--dj-color-border-strong);
  border-radius: var(--dj-radius-md);
  background: var(--dj-color-surface);
}

.dj-select__error {
  color: var(--dj-color-danger);
  font-size: var(--dj-font-size-xs);
}
</style>
