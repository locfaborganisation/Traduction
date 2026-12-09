import { readonly, ref } from 'vue'

const playingUrl = ref<string | null>(null)
const failedUrl = ref<string | null>(null)
let currentAudio: HTMLAudioElement | null = null

export function useAudioPlayer() {
  function play(url: string): void {
    stop()
    failedUrl.value = null
    const audio = new Audio(url)
    currentAudio = audio
    playingUrl.value = url
    audio.addEventListener('ended', () => _release(audio))
    audio.addEventListener('error', () => {
      failedUrl.value = url
      _release(audio)
    })
    audio.play().catch(() => {
      failedUrl.value = url
      _release(audio)
    })
  }

  function stop(): void {
    if (currentAudio) {
      currentAudio.pause()
      _release(currentAudio)
    }
  }

  function toggle(url: string): void {
    if (playingUrl.value === url) {
      stop()
      return
    }
    play(url)
  }

  return { playingUrl: readonly(playingUrl), failedUrl: readonly(failedUrl), play, stop, toggle }
}

function _release(audio: HTMLAudioElement): void {
  if (currentAudio === audio) {
    currentAudio = null
    playingUrl.value = null
  }
}
