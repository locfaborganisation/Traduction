import { useHttp } from '@/shared/api'
import type { WordStats } from '../../model/types'
import { STATS_URI } from '../constants'
import { responseToStats } from '../mapper/responseToStats'
import type { StatsResponse } from '../types'

export async function retrieveStats(): Promise<WordStats> {
  const response = await useHttp().get<StatsResponse>(STATS_URI)
  return responseToStats(response)
}
