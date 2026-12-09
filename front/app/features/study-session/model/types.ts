export type StudyDirection = 'french-to-darija' | 'darija-to-french'

export type StudyOrder = 'random' | 'sequential'

export interface StudyPreferences {
  direction: StudyDirection
  order: StudyOrder
  allVisible: boolean
  soundOnly: boolean
  showStats: boolean
}

export interface StudyStats {
  seen: number
  revealed: number
  hints: number
  rounds: number
}

export interface CardFace {
  text: string
  isArabic: boolean
}

export interface CardFaces {
  question: CardFace
  answer: CardFace
  phonetic: string
}
