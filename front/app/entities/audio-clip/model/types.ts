export type AudioSource = 'generated' | 'recorded' | 'legacy'

export interface AudioClip {
  id: string
  url: string
  voice: string
  source: AudioSource
}

export interface GenerateMissingResult {
  generated: number
  failed: number
  remaining: number
}
