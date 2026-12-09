import type { WordDraft } from '@/entities/word'
import type { FieldErrors } from '@/shared/types'

const REQUIRED_FIELDS = ['french', 'phonetic', 'arabic', 'category'] as const

export function validateWordDraft(draft: WordDraft): FieldErrors {
  const errors: FieldErrors = {}
  for (const field of REQUIRED_FIELDS) {
    if (draft[field].trim() === '') {
      errors[field] = 'wordForm.errors.required'
    }
  }
  return errors
}
