import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useAudioClipStore } from '../index'
import { generateAudioClip } from '../api/mutation/generateAudioClip'
import { domainToRecordingForm } from '../api/mapper/domainToRecordingForm'

vi.mock('../api/mutation/generateAudioClip', () => ({ generateAudioClip: vi.fn() }))
vi.mock('../api/mutation/uploadRecording', () => ({ uploadRecording: vi.fn() }))
vi.mock('../api/mutation/generateMissingAudio', () => ({ generateMissingAudio: vi.fn() }))

describe('domainToRecordingForm', () => {
  it('puts the blob in the file field with an extension matching its type', () => {
    // Given
    const recording = new Blob(['x'], { type: 'audio/ogg;codecs=opus' })

    // When
    const file = domainToRecordingForm(recording).get('file')

    // Then
    expect(file).toBeInstanceOf(File)
    expect((file as File).name).toBe('recording.ogg')
  })
})

describe('useAudioClipStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.resetAllMocks()
  })

  it('returns the generated clip', async () => {
    // Given
    const clip = { id: '1', url: 'u', voice: 'v', source: 'generated' as const }
    vi.mocked(generateAudioClip).mockResolvedValue(clip)
    const store = useAudioClipStore()

    // When
    const result = await store.generate('word-1', 'v')

    // Then
    expect(result).toEqual(clip)
    expect(store.isPending(store.generateKey('word-1'))).toBe(false)
  })

  it('stores the failure and returns null', async () => {
    // Given
    vi.mocked(generateAudioClip).mockRejectedValue(new Error('tts down'))
    const store = useAudioClipStore()

    // When
    const result = await store.generate('word-1', 'v')

    // Then
    expect(result).toBeNull()
    expect(store.failureOf(store.generateKey('word-1'))).toBeInstanceOf(Error)
  })
})
