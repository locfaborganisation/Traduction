import type { WordFilters } from '@/entities/word'

export function buildStudyFilters(categoryCode: string | null, query: string, soundOnly: boolean): WordFilters {
  return {
    category: categoryCode,
    query,
    hasAudio: soundOnly ? true : null,
  }
}
