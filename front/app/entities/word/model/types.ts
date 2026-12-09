import type { AudioClip } from '../../audio-clip/@x/word'

export interface Word {
  id: string
  french: string
  phonetic: string
  arabic: string
  category: string
  audio: AudioClip | null
}

export interface WordDraft {
  french: string
  phonetic: string
  arabic: string
  category: string
}

export interface WordFilters {
  category: string | null
  query: string
  hasAudio: boolean | null
}

export interface WordsView {
  ids: string[]
  total: number
}

export interface CategoryCoverage {
  code: string
  words: number
  withAudio: number
}

export interface WordStats {
  words: number
  withAudio: number
  byCategory: CategoryCoverage[]
}

export type WordsPageNumber = number | 'all'
