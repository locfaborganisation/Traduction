import { defineStore } from 'pinia'
import { useOperationState } from '@/shared/lib/async'
import { generateAudioClip } from '../api/mutation/generateAudioClip'
import { generateMissingAudio } from '../api/mutation/generateMissingAudio'
import { uploadRecording } from '../api/mutation/uploadRecording'
import type { AudioClip, GenerateMissingResult } from './types'

export const useAudioClipStore = defineStore('audio-clip', () => {
  const operations = useOperationState()

  function generateKey(wordId: string): string {
    return `generate:${wordId}`
  }

  function uploadKey(wordId: string): string {
    return `upload:${wordId}`
  }

  const GENERATE_MISSING_KEY = 'generate-missing'

  function generate(wordId: string, voice: string): Promise<AudioClip | null> {
    return operations.run(generateKey(wordId), () => generateAudioClip(wordId, voice))
  }

  function upload(wordId: string, recording: Blob): Promise<AudioClip | null> {
    return operations.run(uploadKey(wordId), () => uploadRecording(wordId, recording))
  }

  function generateMissing(voice: string, limit: number): Promise<GenerateMissingResult | null> {
    return operations.run(GENERATE_MISSING_KEY, () => generateMissingAudio(voice, limit))
  }

  return {
    generateKey,
    uploadKey,
    generateMissingKey: GENERATE_MISSING_KEY,
    isPending: operations.isPending,
    failureOf: operations.failureOf,
    clearFailure: operations.clearFailure,
    generate,
    upload,
    generateMissing,
  }
})
