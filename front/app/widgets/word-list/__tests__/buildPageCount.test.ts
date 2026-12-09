import { describe, expect, it } from 'vitest'
import { buildPageCount } from '../lib/buildPageCount'

describe('buildPageCount', () => {
  it('rounds up and never goes below one page', () => {
    // Given / When / Then
    expect(buildPageCount(0, 20)).toBe(1)
    expect(buildPageCount(41, 20)).toBe(3)
  })
})
