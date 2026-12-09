import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { useOperationState } from '@/shared/lib/async'
import { readStorage, writeStorage } from '@/shared/lib/storage'
import { listVoices } from '../api/query/listVoices'
import { SELECTED_VOICE_STORAGE_KEY } from './constants'
import type { Voice } from './types'

const LOAD_KEY = 'load'

export const useVoiceStore = defineStore('voice', () => {
  const operations = useOperationState()
  const voices = ref<Voice[]>([])
  const preferredCode = ref<string | null>(readStorage(SELECTED_VOICE_STORAGE_KEY, _isString))

  const selectedCode = computed(() => {
    const preferred = voices.value.find(voice => voice.code === preferredCode.value)
    return preferred?.code ?? voices.value[0]?.code ?? null
  })

  async function load(): Promise<void> {
    if (voices.value.length > 0 || operations.isPending(LOAD_KEY)) {
      return
    }
    const loaded = await operations.run(LOAD_KEY, listVoices)
    if (loaded) {
      voices.value = loaded
    }
  }

  function select(code: string): void {
    preferredCode.value = code
    writeStorage(SELECTED_VOICE_STORAGE_KEY, code)
  }

  return {
    voices,
    selectedCode,
    isPending: () => operations.isPending(LOAD_KEY),
    failure: () => operations.failureOf(LOAD_KEY),
    load,
    select,
  }
})

function _isString(value: unknown): value is string {
  return typeof value === 'string'
}
