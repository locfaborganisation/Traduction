import { shuffle } from '@/shared/lib/array'
import type { StudyOrder } from '../model/types'

export function buildDeckOrder(ids: readonly string[], order: StudyOrder, random: () => number = Math.random): string[] {
  return order === 'random' ? shuffle(ids, random) : [...ids]
}
