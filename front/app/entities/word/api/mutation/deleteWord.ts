import { useHttp } from '@/shared/api'
import { buildUrl } from '@/shared/lib/url'
import { WORD_URI } from '../constants'

export async function deleteWord(id: string): Promise<void> {
  await useHttp().delete(buildUrl(WORD_URI, { id }))
}
