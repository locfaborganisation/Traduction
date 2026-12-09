import { describe, expect, it } from 'vitest'
import { HttpError } from '../../api'
import { shuffle } from '../array'
import { toErrorMessageKey } from '../errors'
import { normalizeText, splitGraphemes } from '../string'
import { buildUrl } from '../url'

describe('normalizeText', () => {
  it('strips accents, case and surrounding spaces', () => {
    // Given / When / Then
    expect(normalizeText('  Élève Été ')).toBe('eleve ete')
  })
})

describe('splitGraphemes', () => {
  it('keeps arabic diacritics attached to their letter', () => {
    // Given
    const word = 'شُكْراً'

    // When
    const graphemes = splitGraphemes(word)

    // Then
    expect(graphemes.join('')).toBe(word)
    expect(graphemes.length).toBeLessThan(word.length)
  })
})

describe('shuffle', () => {
  it('returns a permutation without mutating the input', () => {
    // Given
    const input = [1, 2, 3, 4, 5]

    // When
    const result = shuffle(input, () => 0.3)

    // Then
    expect([...result].sort()).toEqual(input)
    expect(input).toEqual([1, 2, 3, 4, 5])
  })
})

describe('buildUrl', () => {
  it('replaces and encodes placeholders', () => {
    // Given / When / Then
    expect(buildUrl('/api/words/{id}/audio', { id: 'a/b' })).toBe('/api/words/a%2Fb/audio')
  })
})

describe('toErrorMessageKey', () => {
  it.each([
    [new HttpError(0, 'x'), 'errors.network'],
    [new HttpError(404, 'x'), 'errors.notFound'],
    [new HttpError(422, 'x'), 'errors.validation'],
    [new HttpError(500, 'x'), 'errors.server'],
    [new Error('x'), 'errors.unknown'],
  ])('maps %o to %s', (error, expected) => {
    // Given / When / Then
    expect(toErrorMessageKey(error)).toBe(expected)
  })
})
