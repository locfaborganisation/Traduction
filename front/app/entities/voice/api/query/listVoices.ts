import { useHttp } from '@/shared/api'
import type { Voice } from '../../model/types'
import { LIST_VOICES_URI } from '../constants'
import { responseToDomain } from '../mapper/responseToDomain'
import type { VoiceResponse } from '../types'

export async function listVoices(): Promise<Voice[]> {
  const response = await useHttp().get<VoiceResponse[]>(LIST_VOICES_URI)
  return response.map(responseToDomain)
}
