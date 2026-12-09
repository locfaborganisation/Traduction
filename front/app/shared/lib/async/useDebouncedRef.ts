import { onScopeDispose, ref, watch } from 'vue'
import type { Ref } from 'vue'

export function useDebouncedRef<Value>(source: Ref<Value>, delayMs: number): Ref<Value> {
  const debounced = ref(source.value) as Ref<Value>
  let timer: ReturnType<typeof setTimeout> | undefined

  watch(source, (value) => {
    clearTimeout(timer)
    timer = setTimeout(() => {
      debounced.value = value
    }, delayMs)
  })

  onScopeDispose(() => clearTimeout(timer))

  return debounced
}
