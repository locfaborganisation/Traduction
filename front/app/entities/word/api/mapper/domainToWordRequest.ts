import type { WordDraft } from '../../model/types'

export function domainToWordRequest(draft: WordDraft): Record<string, unknown> {
  return {
    french: draft.french.trim(),
    phonetic: draft.phonetic.trim(),
    arabic: draft.arabic.trim(),
    category: draft.category,
  }
}
