import { useHttp } from '@/shared/api'
import { WORDS_URI } from '../constants'
import { domainToListQuery } from '../mapper/domainToListQuery'
import { responseToDomain } from '../mapper/responseToDomain'
import type { WordsPageResponse } from '../types'
import type { ListWordsParams, WordsPage } from './types'

export async function listWords(params: ListWordsParams): Promise<WordsPage> {
  const response = await useHttp().get<WordsPageResponse>(WORDS_URI, domainToListQuery(params))
  return { items: response.items.map(responseToDomain), total: response.total }
}
