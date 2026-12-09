import { useHttp } from '@/shared/api'
import type { Word, WordDraft } from '../../model/types'
import { WORDS_URI } from '../constants'
import { domainToWordRequest } from '../mapper/domainToWordRequest'
import { responseToDomain } from '../mapper/responseToDomain'
import type { WordResponse } from '../types'

export async function createWord(draft: WordDraft): Promise<Word> {
  const response = await useHttp().post<WordResponse>(WORDS_URI, domainToWordRequest(draft))
  return responseToDomain(response)
}
