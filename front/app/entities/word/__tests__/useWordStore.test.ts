import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useWordStore } from '../index'
import { listWords } from '../api/query/listWords'
import { retrieveWord } from '../api/query/retrieveWord'
import { deleteWord } from '../api/mutation/deleteWord'
import type { Word, WordFilters } from '../index'

vi.mock('../api/query/listWords', () => ({ listWords: vi.fn() }))
vi.mock('../api/query/retrieveWord', () => ({ retrieveWord: vi.fn() }))
vi.mock('../api/query/retrieveStats', () => ({ retrieveStats: vi.fn() }))
vi.mock('../api/mutation/createWord', () => ({ createWord: vi.fn() }))
vi.mock('../api/mutation/updateWord', () => ({ updateWord: vi.fn() }))
vi.mock('../api/mutation/deleteWord', () => ({ deleteWord: vi.fn() }))

const filters: WordFilters = { category: 'mots1', query: '', hasAudio: null }

function makeWord(id: string): Word {
  return { id, french: id, phonetic: id, arabic: id, category: 'mots1', audio: null }
}

describe('useWordStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.resetAllMocks()
  })

  it('loads a page into a view and caches it', async () => {
    // Given
    vi.mocked(listWords).mockResolvedValue({ items: [makeWord('a'), makeWord('b')], total: 2 })
    const store = useWordStore()

    // When
    await store.loadPage(filters, 1, 20)
    await store.loadPage(filters, 1, 20)

    // Then
    expect(listWords).toHaveBeenCalledTimes(1)
    expect(store.wordsOf(store.getView(filters, 1)).map(word => word.id)).toEqual(['a', 'b'])
  })

  it('loads every page for the all view', async () => {
    // Given
    vi.mocked(listWords)
      .mockResolvedValueOnce({ items: [makeWord('a'), makeWord('b')], total: 3 })
      .mockResolvedValueOnce({ items: [makeWord('c')], total: 3 })
    const store = useWordStore()

    // When
    await store.loadAll(filters)

    // Then
    expect(store.getView(filters, 'all')?.ids).toEqual(['a', 'b', 'c'])
  })

  it('keeps the failure of a view and exposes it', async () => {
    // Given
    vi.mocked(listWords).mockRejectedValue(new Error('boom'))
    const store = useWordStore()

    // When
    await store.loadPage(filters, 1, 20)

    // Then
    expect(store.viewFailure(filters, 1)).toBeInstanceOf(Error)
    expect(store.getView(filters, 1)).toBeNull()
  })

  it('refreshes a single word in the cache', async () => {
    // Given
    vi.mocked(retrieveWord).mockResolvedValue({ ...makeWord('a'), french: 'Updated' })
    const store = useWordStore()

    // When
    await store.retrieve('a')

    // Then
    expect(store.getById('a')?.french).toBe('Updated')
  })

  it('drops the word and invalidates views after a delete', async () => {
    // Given
    vi.mocked(listWords).mockResolvedValue({ items: [makeWord('a')], total: 1 })
    vi.mocked(deleteWord).mockResolvedValue()
    const store = useWordStore()
    await store.loadPage(filters, 1, 20)

    // When
    const removed = await store.remove('a')

    // Then
    expect(removed).toBe(true)
    expect(store.getById('a')).toBeNull()
    expect(store.getView(filters, 1)).toBeNull()
  })
})
