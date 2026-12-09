import type { AudioClip } from '../../model/types'
import type { AudioClipResponse } from '../types'

export function responseToDomain(response: AudioClipResponse): AudioClip {
  return {
    id: response.id,
    url: response.url,
    voice: response.voice,
    source: response.source,
  }
}
