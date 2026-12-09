import type { StudyPreferences, StudyStats } from './types'

export const DEFAULT_STUDY_PREFERENCES: StudyPreferences = {
  direction: 'french-to-darija',
  order: 'random',
  allVisible: false,
  soundOnly: false,
  showStats: true,
}

export const EMPTY_STUDY_STATS: StudyStats = { seen: 0, revealed: 0, hints: 0, rounds: 0 }

export const STUDY_PREFERENCES_STORAGE_KEY = 'darija.studySettings'
