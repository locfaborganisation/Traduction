import { useHttp } from '@/shared/api'
import { buildUrl } from '@/shared/lib/url'
import type { Word } from '../../model/types'
import { WORD_URI } from '../constants'
import { responseToDomain } from '../mapper/responseToDomain'
import type { WordResponse } from '../types'

export async function retrieveWord(id: string): Promise<Word> {
  const response = await useHttp().get<WordResponse>(buildUrl(WORD_URI, { id }))
  return responseToDomain(response)
}
