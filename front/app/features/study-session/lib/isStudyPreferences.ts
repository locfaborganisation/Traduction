import type { StudyPreferences } from '../model/types'

export function isStudyPreferences(value: unknown): value is StudyPreferences {
  if (typeof value !== 'object' || value === null) {
    return false
  }
  return 'direction' in value
    && (value.direction === 'french-to-darija' || value.direction === 'darija-to-french')
    && 'order' in value
    && (value.order === 'random' || value.order === 'sequential')
    && 'allVisible' in value
    && typeof value.allVisible === 'boolean'
    && 'soundOnly' in value
    && typeof value.soundOnly === 'boolean'
    && 'showStats' in value
    && typeof value.showStats === 'boolean'
}
