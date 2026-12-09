import { onScopeDispose, ref, shallowRef } from 'vue'

export type RecorderStatus = 'idle' | 'requesting' | 'recording' | 'denied' | 'unsupported' | 'failed'

const PREFERRED_MIME_TYPES = ['audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus', 'audio/mp4']

export function useMediaRecorder(maxSeconds: number) {
  const status = ref<RecorderStatus>('idle')
  const elapsedSeconds = ref(0)
  const recordedBlob = shallowRef<Blob | null>(null)
  let recorder: MediaRecorder | null = null
  let stream: MediaStream | null = null
  let chunks: Blob[] = []
  let timer: ReturnType<typeof setInterval> | undefined

  async function start(): Promise<void> {
    if (!globalThis.navigator?.mediaDevices?.getUserMedia || typeof MediaRecorder === 'undefined') {
      status.value = 'unsupported'
      return
    }
    status.value = 'requesting'
    recordedBlob.value = null
    try {
      stream = await navigator.mediaDevices.getUserMedia({ audio: true })
    }
    catch (error) {
      status.value = error instanceof DOMException && error.name === 'NotAllowedError' ? 'denied' : 'failed'
      return
    }
    const mimeType = PREFERRED_MIME_TYPES.find(candidate => MediaRecorder.isTypeSupported(candidate))
    const activeRecorder = new MediaRecorder(stream, mimeType ? { mimeType } : undefined)
    recorder = activeRecorder
    chunks = []
    activeRecorder.addEventListener('dataavailable', (event) => {
      if (event.data.size > 0) {
        chunks.push(event.data)
      }
    })
    activeRecorder.addEventListener('stop', () => {
      recordedBlob.value = chunks.length > 0 ? new Blob(chunks, { type: activeRecorder.mimeType || 'audio/webm' }) : null
      _releaseDevices()
      status.value = 'idle'
    })
    activeRecorder.start()
    elapsedSeconds.value = 0
    status.value = 'recording'
    timer = setInterval(() => {
      elapsedSeconds.value += 1
      if (elapsedSeconds.value >= maxSeconds) {
        stop()
      }
    }, 1000)
  }

  function stop(): void {
    clearInterval(timer)
    if (recorder && recorder.state !== 'inactive') {
      recorder.stop()
    }
  }

  function reset(): void {
    recordedBlob.value = null
    elapsedSeconds.value = 0
    status.value = 'idle'
  }

  function _releaseDevices(): void {
    clearInterval(timer)
    stream?.getTracks().forEach(track => track.stop())
    stream = null
    recorder = null
  }

  onScopeDispose(() => {
    stop()
    _releaseDevices()
  })

  return { status, elapsedSeconds, recordedBlob, start, stop, reset }
}
