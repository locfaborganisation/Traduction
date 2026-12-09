<script setup lang="ts">
import type { SelectOption } from '../DjSelect'

const model = defineModel<string>({ required: true })

defineProps<{ legend: string, options: SelectOption[] }>()
</script>

<template>
  <fieldset class="dj-segmented">
    <legend class="dj-segmented__legend">
      {{ legend }}
    </legend>
    <div class="dj-segmented__group">
      <button
        v-for="option in options"
        :key="option.value"
        type="button"
        class="dj-segmented__option"
        :class="{ 'dj-segmented__option--selected': option.value === model }"
        :aria-pressed="option.value === model"
        @click="model = option.value"
      >
        {{ option.label }}
      </button>
    </div>
  </fieldset>
</template>

<style lang="css" scoped>
.dj-segmented {
  min-width: 0;
  margin: var(--dj-space-0);
  padding: var(--dj-space-0);
  border: none;
}

.dj-segmented__legend {
  padding: var(--dj-space-0);
  margin-block-end: var(--dj-space-1);
  font-size: var(--dj-font-size-xs);
  font-weight: var(--dj-font-weight-medium);
  color: var(--dj-color-text-muted);
}

.dj-segmented__group {
  display: flex;
  border: var(--dj-border-width) solid var(--dj-color-border-strong);
  border-radius: var(--dj-radius-md);
  overflow: hidden;
}

.dj-segmented__option {
  flex: 1;
  min-height: var(--dj-size-touch);
  padding: var(--dj-space-1) var(--dj-space-3);
  border: none;
  background: var(--dj-color-surface);
  font-size: var(--dj-font-size-sm);
  cursor: pointer;
}

.dj-segmented__option + .dj-segmented__option {
  border-inline-start: var(--dj-border-width) solid var(--dj-color-border-strong);
}

.dj-segmented__option--selected {
  background: var(--dj-color-primary);
  color: var(--dj-color-on-primary);
  font-weight: var(--dj-font-weight-medium);
}
</style>
