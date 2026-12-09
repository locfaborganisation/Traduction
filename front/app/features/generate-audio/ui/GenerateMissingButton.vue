<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useAudioClipStore } from '@/entities/audio-clip'
import type { GenerateMissingResult } from '@/entities/audio-clip'
import { useVoiceStore } from '@/entities/voice'
import { useWordStore } from '@/entities/word'
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjAlert } from '@/shared/ui/DjAlert'
import { DjButton } from '@/shared/ui/DjButton'
import { DjSelect } from '@/shared/ui/DjSelect'
import { BATCH_LIMITS } from '../model/constants'

const emit = defineEmits<{ done: [] }>()

const { t } = useI18n()
const audioClipStore = useAudioClipStore()
const voiceStore = useVoiceStore()
const wordStore = useWordStore()

const limit = ref(String(BATCH_LIMITS[1]))
const result = ref<GenerateMissingResult | null>(null)

const isPending = computed(() => audioClipStore.isPending(audioClipStore.generateMissingKey))
const failure = computed(() => audioClipStore.failureOf(audioClipStore.generateMissingKey))
const limitOptions = BATCH_LIMITS.map(value => ({ value: String(value), label: String(value) }))

onMounted(() => voiceStore.load())

async function generateMissing(): Promise<void> {
  if (!voiceStore.selectedCode) {
    return
  }
  result.value = await audioClipStore.generateMissing(voiceStore.selectedCode, Number(limit.value))
  if (result.value) {
    wordStore.invalidateViews()
    await wordStore.loadStats()
    emit('done')
  }
}
</script>

<template>
  <div class="generate-missing">
    <div class="generate-missing__controls">
      <DjSelect v-model="limit" :label="t('audio.batchSize')" :options="limitOptions" />
      <DjButton
        variant="primary"
        icon="sparkles"
        :loading="isPending"
        :disabled="voiceStore.selectedCode === null"
        @click="generateMissing"
      >
        {{ isPending ? t('audio.generating') : t('audio.generateMissing') }}
      </DjButton>
    </div>
    <DjAlert v-if="result" tone="success">
      {{ t('audio.generateMissingResult', { generated: result.generated, failed: result.failed, remaining: result.remaining }) }}
    </DjAlert>
    <DjAlert v-if="failure" tone="error">
      {{ t(toErrorMessageKey(failure)) }}
    </DjAlert>
  </div>
</template>

<style lang="css" scoped>
.generate-missing {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-3);
}

.generate-missing__controls {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  gap: var(--dj-space-3);
}
</style>
