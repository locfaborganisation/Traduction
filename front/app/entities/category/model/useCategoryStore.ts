import { ref } from 'vue'
import { defineStore } from 'pinia'
import { useOperationState } from '@/shared/lib/async'
import { listCategories } from '../api/query/listCategories'
import type { Category } from './types'

const LOAD_KEY = 'load'

export const useCategoryStore = defineStore('category', () => {
  const operations = useOperationState()
  const categories = ref<Category[]>([])

  async function load(): Promise<void> {
    if (categories.value.length > 0 || operations.isPending(LOAD_KEY)) {
      return
    }
    const loaded = await operations.run(LOAD_KEY, listCategories)
    if (loaded) {
      categories.value = loaded
    }
  }

  function labelOf(code: string): string {
    return categories.value.find(category => category.code === code)?.label ?? code
  }

  return {
    categories,
    isPending: () => operations.isPending(LOAD_KEY),
    failure: () => operations.failureOf(LOAD_KEY),
    load,
    labelOf,
  }
})
