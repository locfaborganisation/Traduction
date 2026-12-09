import type { Word } from '../../model/types'
import type { WordResponse } from '../types'

export function responseToDomain(response: WordResponse): Word {
  return {
    id: response.id,
    french: response.french,
    phonetic: response.phonetic,
    arabic: response.arabic,
    category: response.category,
    audio: response.audio
      ? {
          id: response.audio.id,
          url: response.audio.url,
          voice: response.audio.voice,
          source: response.audio.source,
        }
      : null,
  }
}
