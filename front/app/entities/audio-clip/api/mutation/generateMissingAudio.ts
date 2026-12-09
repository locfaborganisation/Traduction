import { useHttp } from '@/shared/api'
import type { GenerateMissingResult } from '../../model/types'
import { GENERATE_MISSING_URI } from '../constants'
import type { GenerateMissingResponse } from '../types'

export async function generateMissingAudio(voice: string, limit: number): Promise<GenerateMissingResult> {
  const response = await useHttp().post<GenerateMissingResponse>(GENERATE_MISSING_URI, { voice, limit })
  return {
    generated: response.generated,
    failed: response.failed,
    remaining: response.remaining,
  }
}
