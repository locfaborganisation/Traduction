import type { Word } from '@/entities/word'
import type { CardFaces, StudyDirection } from '../model/types'

export function buildCardFaces(word: Word, direction: StudyDirection): CardFaces {
  const french = { text: word.french, isArabic: false }
  const darija = { text: word.arabic, isArabic: true }
  return direction === 'french-to-darija'
    ? { question: french, answer: darija, phonetic: word.phonetic }
    : { question: darija, answer: french, phonetic: word.phonetic }
}
