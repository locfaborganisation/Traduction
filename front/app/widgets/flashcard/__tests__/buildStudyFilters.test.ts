import { describe, expect, it } from 'vitest'
import { buildStudyFilters } from '../lib/buildStudyFilters'

describe('buildStudyFilters', () => {
  it('requires audio only in sound-only mode', () => {
    // Given / When / Then
    expect(buildStudyFilters('mots1', 'eau', true)).toEqual({ category: 'mots1', query: 'eau', hasAudio: true })
    expect(buildStudyFilters(null, '', false).hasAudio).toBeNull()
  })
})
