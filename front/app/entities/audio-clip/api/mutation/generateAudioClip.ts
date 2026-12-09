import { useHttp } from '@/shared/api'
import { buildUrl } from '@/shared/lib/url'
import type { AudioClip } from '../../model/types'
import { GENERATE_CLIP_URI } from '../constants'
import { responseToDomain } from '../mapper/responseToDomain'
import type { AudioClipResponse } from '../types'

export async function generateAudioClip(wordId: string, voice: string): Promise<AudioClip> {
  const response = await useHttp().post<AudioClipResponse>(buildUrl(GENERATE_CLIP_URI, { wordId }), { voice })
  return responseToDomain(response)
}
