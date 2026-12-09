import { splitGraphemes } from '@/shared/lib/string'

export function buildHint(answer: string, revealedCount: number): string {
  return splitGraphemes(answer).slice(0, revealedCount).join('')
}

export function countHintSteps(answer: string): number {
  return splitGraphemes(answer).length
}
