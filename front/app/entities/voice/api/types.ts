import type { VoiceGender } from '../model/types'

export interface VoiceResponse {
  code: string
  label: string
  gender: VoiceGender
}
