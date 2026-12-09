import { ref } from 'vue'

export function useOperationState() {
  const pendingKeys = ref<string[]>([])
  const failures = ref<Record<string, unknown>>({})

  function isPending(key: string): boolean {
    return pendingKeys.value.includes(key)
  }

  function failureOf(key: string): unknown {
    return failures.value[key] ?? null
  }

  function clearFailure(key: string): void {
    const { [key]: _removed, ...rest } = failures.value
    failures.value = rest
  }

  async function run<Result>(key: string, operation: () => Promise<Result>): Promise<Result | null> {
    clearFailure(key)
    pendingKeys.value = [...pendingKeys.value, key]
    try {
      return await operation()
    }
    catch (error) {
      failures.value = { ...failures.value, [key]: error }
      return null
    }
    finally {
      const index = pendingKeys.value.indexOf(key)
      pendingKeys.value = pendingKeys.value.filter((_pendingKey, position) => position !== index)
    }
  }

  return { isPending, failureOf, clearFailure, run }
}
