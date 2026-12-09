import type { AudioSource } from '../model/types'

export interface AudioClipResponse {
  id: string
  url: string
  voice: string
  source: AudioSource
}

export interface GenerateMissingResponse {
  generated: number
  failed: number
  remaining: number
}
