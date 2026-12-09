<script setup lang="ts">
import { AudioSourceBadge } from '@/entities/audio-clip'
import type { Word } from '@/entities/word'
import { VoiceSelect } from '@/features/choose-voice'
import { GenerateAudioButton } from '@/features/generate-audio'
import { PlayAudioButton } from '@/features/play-audio'
import { RecordAudioButton } from '@/features/record-audio'

const { word } = defineProps<{ word: Word }>()

const { t } = useI18n()
</script>

<template>
  <section class="audio-toolbar" :aria-label="t('audio.toolbarTitle')">
    <div class="audio-toolbar__current">
      <PlayAudioButton :clip="word.audio" />
      <p v-if="word.audio" class="audio-toolbar__meta">
        <AudioSourceBadge :source="word.audio.source" />
        <span>{{ word.audio.voice }}</span>
      </p>
      <p v-else class="audio-toolbar__meta">
        {{ t('audio.none') }}
      </p>
    </div>
    <div class="audio-toolbar__tools">
      <VoiceSelect />
      <GenerateAudioButton :word-id="word.id" :has-audio="word.audio !== null" />
      <RecordAudioButton :word-id="word.id" />
    </div>
  </section>
</template>

<style lang="css" scoped>
.audio-toolbar {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-4);
  padding: var(--dj-space-4);
  border: var(--dj-border-width) solid var(--dj-color-border);
  border-radius: var(--dj-radius-lg);
  background: var(--dj-color-surface);
}

.audio-toolbar__current {
  display: flex;
  align-items: center;
  gap: var(--dj-space-3);
}

.audio-toolbar__meta {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: var(--dj-space-2);
  color: var(--dj-color-text-muted);
  font-size: var(--dj-font-size-xs);
}

.audio-toolbar__tools {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(var(--dj-size-field-min), 1fr));
  gap: var(--dj-space-4);
  align-items: end;
}
</style>
