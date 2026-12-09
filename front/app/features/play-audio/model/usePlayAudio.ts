import type { AudioClip } from '@/entities/audio-clip'
import { useAudioPlayer } from '@/shared/lib/media'

export function usePlayAudio() {
  const player = useAudioPlayer()

  function isPlaying(clip: AudioClip | null): boolean {
    return clip !== null && player.playingUrl.value === clip.url
  }

  function hasFailed(clip: AudioClip | null): boolean {
    return clip !== null && player.failedUrl.value === clip.url
  }

  function toggle(clip: AudioClip | null): void {
    if (clip) {
      player.toggle(clip.url)
    }
  }

  function play(clip: AudioClip | null): void {
    if (clip) {
      player.play(clip.url)
    }
  }

  return { isPlaying, hasFailed, toggle, play, stop: player.stop }
}
