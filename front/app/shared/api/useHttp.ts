import { createHttpClient } from './createHttpClient'
import type { Fetcher, HttpClient } from './createHttpClient'

export function useHttp(): HttpClient {
  const { public: publicConfig } = useRuntimeConfig()
  const fetcher: Fetcher = (url, options) => $fetch(url, options)
  return createHttpClient(String(publicConfig.apiBaseUrl), fetcher)
}
