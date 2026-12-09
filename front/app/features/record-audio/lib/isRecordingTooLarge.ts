import { MAX_UPLOAD_BYTES } from '@/entities/audio-clip'

export function isRecordingTooLarge(recording: Blob): boolean {
  return recording.size > MAX_UPLOAD_BYTES
}
