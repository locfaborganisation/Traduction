import type { WordStats } from '../../model/types'
import type { StatsResponse } from '../types'

export function responseToStats(response: StatsResponse): WordStats {
  return {
    words: response.words,
    withAudio: response.withAudio,
    byCategory: response.byCategory.map(entry => ({
      code: entry.code,
      words: entry.words,
      withAudio: entry.withAudio,
    })),
  }
}
