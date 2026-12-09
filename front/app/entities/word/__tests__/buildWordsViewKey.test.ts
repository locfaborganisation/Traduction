import { describe, expect, it } from 'vitest'
import { buildWordsViewKey } from '../index'

describe('buildWordsViewKey', () => {
  it('differs by filter, page and trims the query', () => {
    // Given
    const base = { category: null, query: ' eau ', hasAudio: null }

    // When / Then
    expect(buildWordsViewKey(base, 1)).toBe(buildWordsViewKey({ ...base, query: 'eau' }, 1))
    expect(buildWordsViewKey(base, 1)).not.toBe(buildWordsViewKey(base, 2))
    expect(buildWordsViewKey(base, 'all')).not.toBe(buildWordsViewKey({ ...base, hasAudio: true }, 'all'))
  })
})
