import type { Word, WordDraft } from '../model/types'

export function wordToDraft(word: Word): WordDraft {
  return {
    french: word.french,
    phonetic: word.phonetic,
    arabic: word.arabic,
    category: word.category,
  }
}
