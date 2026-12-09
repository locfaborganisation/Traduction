export type VoiceGender = 'female' | 'male'

export interface Voice {
  code: string
  label: string
  gender: VoiceGender
}
