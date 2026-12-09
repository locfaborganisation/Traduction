import type { AudioClip } from '../../audio-clip/@x/word'

export interface WordResponse {
  id: string
  french: string
  phonetic: string
  arabic: string
  category: string
  audio: AudioClip | null
}

export interface WordsPageResponse {
  items: WordResponse[]
  total: number
  page: number
  perPage: number
}

export interface StatsResponse {
  words: number
  withAudio: number
  byCategory: { code: string, words: number, withAudio: number }[]
}
