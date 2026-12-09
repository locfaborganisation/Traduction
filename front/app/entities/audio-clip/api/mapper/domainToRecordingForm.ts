export function domainToRecordingForm(recording: Blob): FormData {
  const form = new FormData()
  form.append('file', recording, `recording.${_extensionOf(recording.type)}`)
  return form
}

function _extensionOf(mimeType: string): string {
  if (mimeType.includes('ogg')) {
    return 'ogg'
  }
  if (mimeType.includes('mp4')) {
    return 'mp4'
  }
  if (mimeType.includes('mpeg')) {
    return 'mp3'
  }
  if (mimeType.includes('wav')) {
    return 'wav'
  }
  return 'webm'
}
