import { ref } from 'vue'
import { defineStore } from 'pinia'
import { useOperationState } from '@/shared/lib/async'
import { createWord } from '../api/mutation/createWord'
import { deleteWord } from '../api/mutation/deleteWord'
import { updateWord } from '../api/mutation/updateWord'
import { listWords } from '../api/query/listWords'
import { retrieveStats } from '../api/query/retrieveStats'
import { retrieveWord } from '../api/query/retrieveWord'
import { buildWordsViewKey } from '../lib/buildWordsViewKey'
import { ALL_WORDS_PAGE_SIZE } from './constants'
import type { Word, WordDraft, WordFilters, WordStats, WordsPageNumber, WordsView } from './types'

const STATS_KEY = 'stats'

export const useWordStore = defineStore('word', () => {
  const operations = useOperationState()
  const wordsById = ref<Record<string, Word>>({})
  const views = ref<Record<string, WordsView>>({})
  const stats = ref<WordStats | null>(null)

  function getById(id: string): Word | null {
    return wordsById.value[id] ?? null
  }

  function getView(filters: WordFilters, page: WordsPageNumber): WordsView | null {
    return views.value[buildWordsViewKey(filters, page)] ?? null
  }

  function wordsOf(view: WordsView | null): Word[] {
    if (!view) {
      return []
    }
    return view.ids.flatMap((id) => {
      const word = wordsById.value[id]
      return word ? [word] : []
    })
  }

  function viewKeyOf(filters: WordFilters, page: WordsPageNumber): string {
    return `view:${buildWordsViewKey(filters, page)}`
  }

  function isViewPending(filters: WordFilters, page: WordsPageNumber): boolean {
    return operations.isPending(viewKeyOf(filters, page))
  }

  function viewFailure(filters: WordFilters, page: WordsPageNumber): unknown {
    return operations.failureOf(viewKeyOf(filters, page))
  }

  async function loadPage(filters: WordFilters, page: number, perPage: number, force = false): Promise<void> {
    const key = buildWordsViewKey(filters, page)
    if ((!force && views.value[key]) || operations.isPending(viewKeyOf(filters, page))) {
      return
    }
    const loaded = await operations.run(viewKeyOf(filters, page), () => listWords({ filters, page, perPage }))
    if (loaded) {
      _remember(loaded.items)
      views.value = { ...views.value, [key]: { ids: loaded.items.map(word => word.id), total: loaded.total } }
    }
  }

  async function loadAll(filters: WordFilters, force = false): Promise<void> {
    const key = buildWordsViewKey(filters, 'all')
    if ((!force && views.value[key]) || operations.isPending(viewKeyOf(filters, 'all'))) {
      return
    }
    const loaded = await operations.run(viewKeyOf(filters, 'all'), async () => {
      const first = await listWords({ filters, page: 1, perPage: ALL_WORDS_PAGE_SIZE })
      const collected = [...first.items]
      let page = 2
      while (collected.length < first.total) {
        const current = await listWords({ filters, page, perPage: ALL_WORDS_PAGE_SIZE })
        if (current.items.length === 0) {
          break
        }
        collected.push(...current.items)
        page += 1
      }
      return { items: collected, total: first.total }
    })
    if (loaded) {
      _remember(loaded.items)
      views.value = { ...views.value, [key]: { ids: loaded.items.map(word => word.id), total: loaded.total } }
    }
  }

  async function retrieve(id: string): Promise<Word | null> {
    const loaded = await operations.run(`word:${id}`, () => retrieveWord(id))
    if (loaded) {
      _remember([loaded])
    }
    return loaded
  }

  function isWordPending(id: string): boolean {
    return operations.isPending(`word:${id}`)
  }

  function wordFailure(id: string): unknown {
    return operations.failureOf(`word:${id}`)
  }

  async function create(draft: WordDraft, saveKey: string): Promise<Word | null> {
    const created = await operations.run(saveKey, () => createWord(draft))
    if (created) {
      _remember([created])
      views.value = {}
    }
    return created
  }

  async function update(id: string, draft: WordDraft, saveKey: string): Promise<Word | null> {
    const updated = await operations.run(saveKey, () => updateWord(id, draft))
    if (updated) {
      _remember([updated])
      views.value = {}
    }
    return updated
  }

  async function remove(id: string): Promise<boolean> {
    const done = await operations.run(`delete:${id}`, async () => {
      await deleteWord(id)
      return true
    })
    if (done) {
      const { [id]: _removed, ...rest } = wordsById.value
      wordsById.value = rest
      views.value = {}
    }
    return done === true
  }

  async function loadStats(): Promise<void> {
    const loaded = await operations.run(STATS_KEY, retrieveStats)
    if (loaded) {
      stats.value = loaded
    }
  }

  function invalidateViews(): void {
    views.value = {}
  }

  function _remember(words: Word[]): void {
    const next = { ...wordsById.value }
    for (const word of words) {
      next[word.id] = word
    }
    wordsById.value = next
  }

  return {
    stats,
    isPending: operations.isPending,
    failureOf: operations.failureOf,
    clearFailure: operations.clearFailure,
    getById,
    getView,
    wordsOf,
    isViewPending,
    viewFailure,
    isWordPending,
    wordFailure,
    loadPage,
    loadAll,
    retrieve,
    create,
    update,
    remove,
    loadStats,
    invalidateViews,
  }
})
