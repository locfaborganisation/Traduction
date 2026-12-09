import { describe, expect, it } from 'vitest'
import { formatElapsed } from '../lib/formatElapsed'
import { isRecordingTooLarge } from '../lib/isRecordingTooLarge'

describe('formatElapsed', () => {
  it('formats seconds as m:ss', () => {
    // Given / When / Then
    expect(formatElapsed(7)).toBe('0:07')
    expect(formatElapsed(75)).toBe('1:15')
  })
})

describe('isRecordingTooLarge', () => {
  it('rejects recordings above 2 MB', () => {
    // Given
    const small = new Blob([new Uint8Array(1024)])
    const large = new Blob([new Uint8Array(2 * 1024 * 1024 + 1)])

    // When / Then
    expect(isRecordingTooLarge(small)).toBe(false)
    expect(isRecordingTooLarge(large)).toBe(true)
  })
})
