import type { Word, WordFilters } from '../../model/types'

export interface ListWordsParams {
  filters: WordFilters
  page: number
  perPage: number
}

export interface WordsPage {
  items: Word[]
  total: number
}
