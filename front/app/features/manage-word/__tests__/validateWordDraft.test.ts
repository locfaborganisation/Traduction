import { describe, expect, it } from 'vitest'
import { validateWordDraft } from '../lib/validateWordDraft'

describe('validateWordDraft', () => {
  it('flags every empty field', () => {
    // Given
    const draft = { french: ' ', phonetic: '', arabic: 'ماء', category: '' }

    // When
    const errors = validateWordDraft(draft)

    // Then
    expect(Object.keys(errors).sort()).toEqual(['category', 'french', 'phonetic'])
  })

  it('accepts a complete draft', () => {
    // Given / When / Then
    expect(validateWordDraft({ french: 'Eau', phonetic: 'Ma', arabic: 'ماء', category: 'mots1' })).toEqual({})
  })
})
