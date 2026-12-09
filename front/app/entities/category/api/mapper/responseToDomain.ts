import type { Category } from '../../model/types'
import type { CategoryResponse } from '../types'

export function responseToDomain(response: CategoryResponse): Category {
  return { code: response.code, label: response.label, wordCount: response.wordCount }
}
