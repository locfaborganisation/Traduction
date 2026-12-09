import { useHttp } from '@/shared/api'
import { buildUrl } from '@/shared/lib/url'
import type { AudioClip } from '../../model/types'
import { UPLOAD_RECORDING_URI } from '../constants'
import { domainToRecordingForm } from '../mapper/domainToRecordingForm'
import { responseToDomain } from '../mapper/responseToDomain'
import type { AudioClipResponse } from '../types'

export async function uploadRecording(wordId: string, recording: Blob): Promise<AudioClip> {
  const response = await useHttp().post<AudioClipResponse>(
    buildUrl(UPLOAD_RECORDING_URI, { wordId }),
    domainToRecordingForm(recording),
  )
  return responseToDomain(response)
}
