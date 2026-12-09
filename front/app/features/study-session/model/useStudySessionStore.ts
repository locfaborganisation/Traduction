import { computed, ref, watch } from 'vue'
import { defineStore } from 'pinia'
import { useWordStore } from '@/entities/word'
import { readStorage, writeStorage } from '@/shared/lib/storage'
import { buildCardFaces } from '../lib/buildCardFaces'
import { buildDeckOrder } from '../lib/buildDeckOrder'
import { buildHint, countHintSteps } from '../lib/buildHint'
import { isStudyPreferences } from '../lib/isStudyPreferences'
import { DEFAULT_STUDY_PREFERENCES, EMPTY_STUDY_STATS, STUDY_PREFERENCES_STORAGE_KEY } from './constants'
import type { CardFaces, StudyDirection, StudyOrder, StudyPreferences, StudyStats } from './types'

export const useStudySessionStore = defineStore('study-session', () => {
  const wordStore = useWordStore()

  const settings = ref<StudyPreferences>(readStorage(STUDY_PREFERENCES_STORAGE_KEY, isStudyPreferences) ?? { ...DEFAULT_STUDY_PREFERENCES })
  const sourceIds = ref<string[]>([])
  const deckIds = ref<string[]>([])
  const position = ref(0)
  const isRevealed = ref(false)
  const hintLength = ref(0)
  const stats = ref<StudyStats>({ ...EMPTY_STUDY_STATS })

  const currentWord = computed(() => {
    const id = deckIds.value[position.value]
    return id === undefined ? null : wordStore.getById(id)
  })
  const faces = computed<CardFaces | null>(() => currentWord.value ? buildCardFaces(currentWord.value, settings.value.direction) : null)
  const hintText = computed(() => faces.value ? buildHint(faces.value.answer.text, hintLength.value) : '')
  const canHint = computed(() => faces.value !== null && !isRevealed.value && hintLength.value < countHintSteps(faces.value.answer.text))
  const deckSize = computed(() => deckIds.value.length)

  watch(settings, value => writeStorage(STUDY_PREFERENCES_STORAGE_KEY, value), { deep: true })

  function start(ids: readonly string[]): void {
    sourceIds.value = [...ids]
    deckIds.value = buildDeckOrder(ids, settings.value.order)
    position.value = 0
    stats.value = { ...EMPTY_STUDY_STATS, seen: deckIds.value.length > 0 ? 1 : 0 }
    _resetCard()
  }

  function reveal(): void {
    if (isRevealed.value || !currentWord.value) {
      return
    }
    isRevealed.value = true
    stats.value = { ...stats.value, revealed: stats.value.revealed + 1 }
  }

  function hint(): void {
    if (!canHint.value) {
      return
    }
    hintLength.value += 1
    stats.value = { ...stats.value, hints: stats.value.hints + 1 }
  }

  function next(): void {
    if (deckIds.value.length === 0) {
      return
    }
    const isLastCard = position.value >= deckIds.value.length - 1
    if (isLastCard) {
      deckIds.value = buildDeckOrder(sourceIds.value, settings.value.order)
      position.value = 0
      stats.value = { ...stats.value, rounds: stats.value.rounds + 1, seen: stats.value.seen + 1 }
    }
    else {
      position.value += 1
      stats.value = { ...stats.value, seen: stats.value.seen + 1 }
    }
    _resetCard()
  }

  function setDirection(direction: StudyDirection): void {
    settings.value = { ...settings.value, direction }
    _resetCard()
  }

  function setOrder(order: StudyOrder): void {
    settings.value = { ...settings.value, order }
    start(sourceIds.value)
  }

  function setFlag(flag: 'allVisible' | 'soundOnly' | 'showStats', value: boolean): void {
    settings.value = { ...settings.value, [flag]: value }
  }

  function _resetCard(): void {
    isRevealed.value = false
    hintLength.value = 0
  }

  return {
    settings,
    position,
    deckSize,
    isRevealed,
    stats,
    currentWord,
    faces,
    hintText,
    canHint,
    start,
    reveal,
    hint,
    next,
    setDirection,
    setOrder,
    setFlag,
  }
})
