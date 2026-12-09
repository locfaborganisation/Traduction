<script setup lang="ts">
import type { AudioClip } from '@/entities/audio-clip'
import { DjButton } from '@/shared/ui/DjButton'
import { usePlayAudio } from '../model/usePlayAudio'

const { clip, large = false } = defineProps<{ clip: AudioClip | null, large?: boolean }>()

const { t } = useI18n()
const player = usePlayAudio()
</script>

<template>
  <div class="play-audio" :class="{ 'play-audio--large': large }">
    <DjButton
      :variant="large ? 'primary' : 'secondary'"
      :icon="player.isPlaying(clip) ? 'stop' : 'play'"
      :icon-only="!large"
      :disabled="clip === null"
      :label="player.isPlaying(clip) ? t('audio.stop') : t('audio.play')"
      @click="player.toggle(clip)"
    >
      {{ player.isPlaying(clip) ? t('audio.stop') : t('audio.play') }}
    </DjButton>
    <p v-if="player.hasFailed(clip)" class="play-audio__error" role="alert">
      {{ t('audio.playFailed') }}
    </p>
  </div>
</template>

<style lang="css" scoped>
.play-audio {
  display: inline-flex;
  flex-direction: column;
  align-items: center;
  gap: var(--dj-space-1);
}

.play-audio__error {
  color: var(--dj-color-danger);
  font-size: var(--dj-font-size-xs);
}
</style>
