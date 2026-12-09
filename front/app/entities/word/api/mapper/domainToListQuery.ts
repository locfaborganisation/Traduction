import type { HttpQuery } from '@/shared/api'
import type { ListWordsParams } from '../query/types'

export function domainToListQuery({ filters, page, perPage }: ListWordsParams): HttpQuery {
  return {
    category: filters.category ?? undefined,
    q: filters.query.trim() === '' ? undefined : filters.query.trim(),
    hasAudio: filters.hasAudio ?? undefined,
    page,
    perPage,
  }
}
