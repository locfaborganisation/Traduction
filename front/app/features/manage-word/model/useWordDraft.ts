import { computed, reactive, ref, watch } from 'vue'
import { useWordStore, wordToDraft } from '@/entities/word'
import type { Word, WordDraft } from '@/entities/word'
import { HttpError } from '@/shared/api'
import type { FieldErrors } from '@/shared/types'
import { validateWordDraft } from '../lib/validateWordDraft'

const CREATE_KEY = 'save:new'

export function useWordDraft(wordId: () => string | undefined, onSaved: (word: Word) => void) {
  const wordStore = useWordStore()
  const draft = reactive<WordDraft>({ french: '', phonetic: '', arabic: '', category: '' })
  const fieldErrors = ref<FieldErrors>({})
  const isSubmitted = ref(false)

  const saveKey = computed(() => {
    const id = wordId()
    return id ? `save:${id}` : CREATE_KEY
  })
  const isSaving = computed(() => wordStore.isPending(saveKey.value))
  const failure = computed(() => wordStore.failureOf(saveKey.value))
  const loadedWord = computed(() => {
    const id = wordId()
    return id ? wordStore.getById(id) : null
  })
  const serverFieldErrors = computed(() => failure.value instanceof HttpError ? failure.value.fieldErrors : {})

  watch(
    wordId,
    async (id) => {
      if (id) {
        await wordStore.retrieve(id)
      }
    },
    { immediate: true },
  )

  watch(
    loadedWord,
    (word, previous) => {
      if (word && word.id !== previous?.id) {
        Object.assign(draft, wordToDraft(word))
      }
    },
    { immediate: true },
  )

  async function submit(): Promise<void> {
    isSubmitted.value = true
    fieldErrors.value = validateWordDraft(draft)
    if (Object.keys(fieldErrors.value).length > 0) {
      return
    }
    const id = wordId()
    const saved = id
      ? await wordStore.update(id, { ...draft }, saveKey.value)
      : await wordStore.create({ ...draft }, saveKey.value)
    if (saved) {
      onSaved(saved)
    }
  }

  return { draft, fieldErrors, serverFieldErrors, isSubmitted, isSaving, failure, submit }
}
