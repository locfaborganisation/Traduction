import { computed, onScopeDispose, ref, watch } from 'vue'
import { useAudioClipStore } from '@/entities/audio-clip'
import { useWordStore } from '@/entities/word'
import { useMediaRecorder } from '@/shared/lib/media'
import { isRecordingTooLarge } from '../lib/isRecordingTooLarge'
import { MAX_RECORDING_SECONDS } from './constants'

export type RecordingPhase = 'idle' | 'requesting' | 'recording' | 'review' | 'uploading'

export function useRecordAudio(wordId: () => string, onSaved: () => void) {
  const audioClipStore = useAudioClipStore()
  const wordStore = useWordStore()
  const recorder = useMediaRecorder(MAX_RECORDING_SECONDS)

  const previewUrl = ref<string | null>(null)
  const isTooLarge = ref(false)

  const uploadKey = computed(() => audioClipStore.uploadKey(wordId()))
  const phase = computed<RecordingPhase>(() => {
    if (audioClipStore.isPending(uploadKey.value)) {
      return 'uploading'
    }
    if (recorder.status.value === 'requesting') {
      return 'requesting'
    }
    if (recorder.status.value === 'recording') {
      return 'recording'
    }
    return previewUrl.value ? 'review' : 'idle'
  })
  const problem = computed(() => {
    if (isTooLarge.value) {
      return 'tooLarge'
    }
    const { value: status } = recorder.status
    return status === 'denied' || status === 'unsupported' || status === 'failed' ? status : null
  })
  const uploadFailure = computed(() => audioClipStore.failureOf(uploadKey.value))

  watch(recorder.recordedBlob, (blob) => {
    _releasePreview()
    if (!blob) {
      return
    }
    isTooLarge.value = isRecordingTooLarge(blob)
    if (isTooLarge.value) {
      recorder.reset()
      return
    }
    previewUrl.value = URL.createObjectURL(blob)
  })

  watch(wordId, discard)

  async function start(): Promise<void> {
    isTooLarge.value = false
    audioClipStore.clearFailure(uploadKey.value)
    await recorder.start()
  }

  function discard(): void {
    _releasePreview()
    isTooLarge.value = false
    recorder.reset()
  }

  async function save(): Promise<void> {
    const blob = recorder.recordedBlob.value
    if (!blob) {
      return
    }
    const clip = await audioClipStore.upload(wordId(), blob)
    if (clip) {
      await wordStore.retrieve(wordId())
      discard()
      onSaved()
    }
  }

  function _releasePreview(): void {
    if (previewUrl.value) {
      URL.revokeObjectURL(previewUrl.value)
      previewUrl.value = null
    }
  }

  onScopeDispose(_releasePreview)

  return {
    phase,
    problem,
    uploadFailure,
    previewUrl,
    elapsedSeconds: recorder.elapsedSeconds,
    start,
    stop: recorder.stop,
    discard,
    save,
  }
}
