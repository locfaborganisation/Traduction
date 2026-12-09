import { ref } from 'vue'
import { useDebouncedRef } from '@/shared/lib/async'

const SEARCH_DEBOUNCE_MS = 350

export function useWordSearch() {
  const input = ref('')
  const query = useDebouncedRef(input, SEARCH_DEBOUNCE_MS)
  return { input, query }
}
