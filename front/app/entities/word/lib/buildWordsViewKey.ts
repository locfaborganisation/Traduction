import type { WordFilters, WordsPageNumber } from '../model/types'

export function buildWordsViewKey(filters: WordFilters, page: WordsPageNumber): string {
  return JSON.stringify([filters.category, filters.query.trim(), filters.hasAudio, page])
}
