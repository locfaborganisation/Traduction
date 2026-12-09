import { useHttp } from '@/shared/api'
import { buildUrl } from '@/shared/lib/url'
import type { Word, WordDraft } from '../../model/types'
import { WORD_URI } from '../constants'
import { domainToWordRequest } from '../mapper/domainToWordRequest'
import { responseToDomain } from '../mapper/responseToDomain'
import type { WordResponse } from '../types'

export async function updateWord(id: string, draft: WordDraft): Promise<Word> {
  const response = await useHttp().put<WordResponse>(buildUrl(WORD_URI, { id }), domainToWordRequest(draft))
  return responseToDomain(response)
}
