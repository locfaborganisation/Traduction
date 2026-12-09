<script setup lang="ts">
import type { AudioSource } from '../model/types'

const { source } = defineProps<{ source: AudioSource }>()
const { t } = useI18n()

const labelKeys = {
  recorded: 'audioClip.source.recorded',
  generated: 'audioClip.source.generated',
  legacy: 'audioClip.source.legacy',
} as const satisfies Record<AudioSource, string>
</script>

<template>
  <span class="audio-source-badge" :class="`audio-source-badge--${source}`">{{ t(labelKeys[source]) }}</span>
</template>

<style lang="css" scoped>
.audio-source-badge {
  padding: var(--dj-space-1) var(--dj-space-2);
  border-radius: var(--dj-radius-pill);
  background: var(--dj-color-surface-muted);
  font-size: var(--dj-font-size-xs);
  color: var(--dj-color-text-muted);
}

.audio-source-badge--recorded {
  background: var(--dj-color-success-soft);
  color: var(--dj-color-success);
}

.audio-source-badge--generated {
  background: var(--dj-color-primary-soft);
  color: var(--dj-color-primary);
}
</style>
