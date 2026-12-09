<script setup lang="ts">
import { useId } from 'vue'

const model = defineModel<string>({ default: '' })

const {
  label,
  error,
  type = 'text',
  placeholder,
  dir,
  lang,
  required = false,
  multiline = false,
} = defineProps<{
  label: string
  error?: string
  type?: 'text' | 'search'
  placeholder?: string
  dir?: 'ltr' | 'rtl'
  lang?: string
  required?: boolean
  multiline?: boolean
}>()

const inputId = useId()
const errorId = useId()
</script>

<template>
  <div class="dj-field">
    <label class="dj-field__label" :for="inputId">{{ label }}</label>
    <textarea
      v-if="multiline"
      :id="inputId"
      v-model="model"
      class="dj-field__input"
      rows="3"
      :placeholder="placeholder"
      :dir="dir"
      :lang="lang"
      :required="required"
      :aria-invalid="Boolean(error)"
      :aria-describedby="error ? errorId : undefined"
    />
    <input
      v-else
      :id="inputId"
      v-model="model"
      class="dj-field__input"
      :type="type"
      :placeholder="placeholder"
      :dir="dir"
      :lang="lang"
      :required="required"
      :aria-invalid="Boolean(error)"
      :aria-describedby="error ? errorId : undefined"
    >
    <p v-if="error" :id="errorId" class="dj-field__error" role="alert">
      {{ error }}
    </p>
  </div>
</template>

<style lang="css" scoped>
.dj-field {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-1);
}

.dj-field__label {
  font-size: var(--dj-font-size-sm);
  font-weight: var(--dj-font-weight-medium);
}

.dj-field__input {
  min-height: var(--dj-size-touch);
  padding: var(--dj-space-2) var(--dj-space-3);
  border: var(--dj-border-width) solid var(--dj-color-border-strong);
  border-radius: var(--dj-radius-md);
  background: var(--dj-color-surface);
  font-size: var(--dj-font-size-md);
}

.dj-field__input[aria-invalid="true"] {
  border-color: var(--dj-color-danger);
}

.dj-field__error {
  color: var(--dj-color-danger);
  font-size: var(--dj-font-size-xs);
}
</style>
