<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useAudioClipStore } from '@/entities/audio-clip'
import { useVoiceStore } from '@/entities/voice'
import { useWordStore } from '@/entities/word'
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjButton } from '@/shared/ui/DjButton'

const { wordId, hasAudio = false } = defineProps<{ wordId: string, hasAudio?: boolean }>()
const emit = defineEmits<{ generated: [] }>()

const { t } = useI18n()
const audioClipStore = useAudioClipStore()
const voiceStore = useVoiceStore()
const wordStore = useWordStore()

const key = computed(() => audioClipStore.generateKey(wordId))
const isPending = computed(() => audioClipStore.isPending(key.value))
const failure = computed(() => audioClipStore.failureOf(key.value))

onMounted(() => voiceStore.load())

async function generate(): Promise<void> {
  if (!voiceStore.selectedCode) {
    return
  }
  const clip = await audioClipStore.generate(wordId, voiceStore.selectedCode)
  if (clip) {
    await wordStore.retrieve(wordId)
    emit('generated')
  }
}
</script>

<template>
  <div class="generate-audio">
    <DjButton
      icon="sparkles"
      :loading="isPending"
      :disabled="voiceStore.selectedCode === null"
      @click="generate"
    >
      {{ hasAudio ? t('audio.regenerate') : t('audio.generate') }}
    </DjButton>
    <p v-if="failure" class="generate-audio__error" role="alert">
      {{ t(toErrorMessageKey(failure)) }}
    </p>
  </div>
</template>

<style lang="css" scoped>
.generate-audio {
  display: inline-flex;
  flex-direction: column;
  gap: var(--dj-space-1);
}

.generate-audio__error {
  color: var(--dj-color-danger);
  font-size: var(--dj-font-size-xs);
}
</style>
