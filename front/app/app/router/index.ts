import type { AppRoute } from './types'
import { studyRoute } from './routes/study'
import { wordEditRoute } from './routes/word-edit'
import { wordNewRoute } from './routes/word-new'
import { wordsMissingAudioRoute } from './routes/words-missing-audio'
import { wordsRoute } from './routes/words'

export const allRoutes: AppRoute[] = [
  studyRoute,
  wordsRoute,
  wordsMissingAudioRoute,
  wordNewRoute,
  wordEditRoute,
]
