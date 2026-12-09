import { useHttp } from '@/shared/api'
import type { Category } from '../../model/types'
import { LIST_CATEGORIES_URI } from '../constants'
import { responseToDomain } from '../mapper/responseToDomain'
import type { CategoryResponse } from '../types'

export async function listCategories(): Promise<Category[]> {
  const response = await useHttp().get<CategoryResponse[]>(LIST_CATEGORIES_URI)
  return response.map(responseToDomain)
}
