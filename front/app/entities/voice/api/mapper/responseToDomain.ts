import type { Voice } from '../../model/types'
import type { VoiceResponse } from '../types'

export function responseToDomain(response: VoiceResponse): Voice {
  return { code: response.code, label: response.label, gender: response.gender }
}
