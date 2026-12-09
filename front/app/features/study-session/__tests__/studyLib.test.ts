import { describe, expect, it } from 'vitest'
import type { Word } from '@/entities/word'
import { buildCardFaces } from '../lib/buildCardFaces'
import { buildDeckOrder } from '../lib/buildDeckOrder'
import { buildHint, countHintSteps } from '../lib/buildHint'
import { isStudyPreferences } from '../lib/isStudyPreferences'

const word: Word = { id: '1', french: 'Merci', phonetic: 'Choukran', arabic: 'شُكْراً', category: 'expr2', audio: null }

describe('buildCardFaces', () => {
  it('asks french and answers darija in french-to-darija', () => {
    // Given / When
    const faces = buildCardFaces(word, 'french-to-darija')

    // Then
    expect(faces.question).toEqual({ text: 'Merci', isArabic: false })
    expect(faces.answer).toEqual({ text: 'شُكْراً', isArabic: true })
    expect(faces.phonetic).toBe('Choukran')
  })

  it('swaps faces in darija-to-french', () => {
    // Given / When
    const faces = buildCardFaces(word, 'darija-to-french')

    // Then
    expect(faces.question.isArabic).toBe(true)
    expect(faces.answer.text).toBe('Merci')
  })
})

describe('buildHint', () => {
  it('reveals one more letter per step', () => {
    // Given / When / Then
    expect(buildHint('Merci', 0)).toBe('')
    expect(buildHint('Merci', 3)).toBe('Mer')
    expect(buildHint('Merci', 99)).toBe('Merci')
    expect(countHintSteps('Merci')).toBe(5)
  })
})

describe('buildDeckOrder', () => {
  it('keeps the order when sequential', () => {
    // Given / When / Then
    expect(buildDeckOrder(['a', 'b', 'c'], 'sequential')).toEqual(['a', 'b', 'c'])
  })

  it('reorders with the injected random source when random', () => {
    // Given / When
    const order = buildDeckOrder(['a', 'b', 'c'], 'random', () => 0)

    // Then
    expect(order).toEqual(['b', 'c', 'a'])
  })
})

describe('isStudyPreferences', () => {
  it('rejects malformed storage content', () => {
    // Given / When / Then
    expect(isStudyPreferences({ direction: 'x' })).toBe(false)
    expect(isStudyPreferences(null)).toBe(false)
    expect(isStudyPreferences({ direction: 'french-to-darija', order: 'random', allVisible: false, soundOnly: false, showStats: true })).toBe(true)
  })
})
