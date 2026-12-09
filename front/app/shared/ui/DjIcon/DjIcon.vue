<script setup lang="ts">
import { computed } from 'vue'
import { ICON_PATHS } from './iconPaths'
import type { IconName } from './iconPaths'

const { name } = defineProps<{ name: IconName }>()

const path = computed(() => ICON_PATHS[name])
</script>

<template>
  <svg
    class="dj-icon"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    focusable="false"
  >
    <path :d="path" />
  </svg>
</template>

<style lang="css" scoped>
.dj-icon {
  flex: none;
  width: var(--dj-size-icon);
  height: var(--dj-size-icon);
  stroke-width: var(--dj-border-width-strong);
}
</style>
