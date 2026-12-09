<script setup lang="ts">
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjAlert } from '@/shared/ui/DjAlert'
import { DjButton } from '@/shared/ui/DjButton'
import { formatElapsed } from '../lib/formatElapsed'
import { useRecordAudio } from '../model/useRecordAudio'

const { wordId } = defineProps<{ wordId: string }>()
const emit = defineEmits<{ saved: [] }>()

const { t } = useI18n()
const recording = useRecordAudio(() => wordId, () => emit('saved'))
</script>

<template>
  <div class="record-audio">
    <DjButton
      v-if="recording.phase.value === 'idle' || recording.phase.value === 'requesting'"
      icon="mic"
      :loading="recording.phase.value === 'requesting'"
      @click="recording.start()"
    >
      {{ t('audio.record') }}
    </DjButton>

    <div v-else-if="recording.phase.value === 'recording'" class="record-audio__live">
      <DjButton variant="danger" icon="stop" @click="recording.stop()">
        {{ t('audio.stopRecording') }}
      </DjButton>
      <span class="record-audio__timer" role="timer" :aria-label="t('audio.recording')">
        <span class="record-audio__dot" aria-hidden="true" />
        {{ formatElapsed(recording.elapsedSeconds.value) }}
      </span>
    </div>

    <div v-else class="record-audio__review">
      <audio
        v-if="recording.previewUrl.value"
        class="record-audio__preview"
        controls
        :src="recording.previewUrl.value"
      />
      <div class="record-audio__actions">
        <DjButton
          variant="primary"
          icon="check"
          :loading="recording.phase.value === 'uploading'"
          @click="recording.save()"
        >
          {{ t('audio.saveRecording') }}
        </DjButton>
        <DjButton
          variant="ghost"
          :disabled="recording.phase.value === 'uploading'"
          @click="recording.discard()"
        >
          {{ t('audio.discardRecording') }}
        </DjButton>
      </div>
    </div>

    <DjAlert v-if="recording.problem.value" tone="error">
      {{ t(`audio.problem.${recording.problem.value}`) }}
    </DjAlert>
    <DjAlert v-if="recording.uploadFailure.value" tone="error">
      {{ t(toErrorMessageKey(recording.uploadFailure.value)) }}
    </DjAlert>
  </div>
</template>

<style lang="css" scoped>
.record-audio {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-2);
}

.record-audio__live,
.record-audio__actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: var(--dj-space-3);
}

.record-audio__review {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-2);
}

.record-audio__preview {
  width: 100%;
}

.record-audio__timer {
  display: inline-flex;
  align-items: center;
  gap: var(--dj-space-2);
  font-variant-numeric: tabular-nums;
}

.record-audio__dot {
  width: var(--dj-space-3);
  height: var(--dj-space-3);
  border-radius: var(--dj-radius-pill);
  background: var(--dj-color-danger);
  animation: record-pulse 1s ease-in-out infinite;
}

@keyframes record-pulse {
  50% {
    opacity: var(--dj-opacity-faint);
  }
}
</style>
