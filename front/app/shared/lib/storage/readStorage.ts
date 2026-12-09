export function readStorage<Value>(key: string, isValid: (value: unknown) => value is Value): Value | null {
  try {
    const raw = globalThis.localStorage?.getItem(key)
    if (raw === null || raw === undefined) {
      return null
    }
    const parsed: unknown = JSON.parse(raw)
    return isValid(parsed) ? parsed : null
  }
  catch {
    return null
  }
}
