import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useWordStore } from '@/entities/word'
import type { Word } from '@/entities/word'
import { listWords } from '@/entities/word/api/query/listWords'
import { useStudySessionStore } from '../index'

vi.mock('@/entities/word/api/query/listWords', () => ({ listWords: vi.fn() }))

function makeWord(id: string, arabic: string): Word {
  return { id, french: `fr-${id}`, phonetic: `ph-${id}`, arabic, category: 'mots1', audio: null }
}

async function startSession(ids: string[]) {
  const words = ids.map(id => makeWord(id, 'كتاب'))
  vi.mocked(listWords).mockResolvedValue({ items: words, total: words.length })
  const filters = { category: null, query: '', hasAudio: null }
  await useWordStore().loadAll(filters)
  const study = useStudySessionStore()
  study.setOrder('sequential')
  study.start(ids)
  return study
}

describe('useStudySessionStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.resetAllMocks()
  })

  it('starts on the first card with one seen card', async () => {
    // Given / When
    const study = await startSession(['a', 'b', 'c'])

    // Then
    expect(study.currentWord?.id).toBe('a')
    expect(study.stats.seen).toBe(1)
    expect(study.isRevealed).toBe(false)
  })

  it('counts a reveal once and moves to the next card', async () => {
    // Given
    const study = await startSession(['a', 'b'])

    // When
    study.reveal()
    study.reveal()
    study.next()

    // Then
    expect(study.stats.revealed).toBe(1)
    expect(study.currentWord?.id).toBe('b')
    expect(study.isRevealed).toBe(false)
  })

  it('reveals the answer progressively with hints until it is complete', async () => {
    // Given
    const study = await startSession(['a'])

    // When
    study.hint()
    study.hint()

    // Then
    expect(study.hintText).toBe('كت')
    expect(study.stats.hints).toBe(2)
    study.hint()
    study.hint()
    expect(study.canHint).toBe(false)
  })

  it('counts a round when the deck wraps around', async () => {
    // Given
    const study = await startSession(['a', 'b'])

    // When
    study.next()
    study.next()

    // Then
    expect(study.stats.rounds).toBe(1)
    expect(study.currentWord?.id).toBe('a')
  })

  it('swaps the question when the direction changes', async () => {
    // Given
    const study = await startSession(['a'])

    // When
    study.setDirection('darija-to-french')

    // Then
    expect(study.faces?.question.isArabic).toBe(true)
  })
})
