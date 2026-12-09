import { HttpError } from './HttpError'

export type HttpQuery = Record<string, string | number | boolean | undefined>

export interface FetcherOptions {
  method: 'GET' | 'POST' | 'PUT' | 'DELETE'
  query?: HttpQuery
  body?: Record<string, unknown> | FormData
}

export type Fetcher = <Response>(url: string, options: FetcherOptions) => Promise<Response>

export interface HttpClient {
  get: <Response>(path: string, query?: HttpQuery) => Promise<Response>
  post: <Response>(path: string, body?: Record<string, unknown> | FormData) => Promise<Response>
  put: <Response>(path: string, body: Record<string, unknown>) => Promise<Response>
  delete: (path: string) => Promise<void>
}

export function createHttpClient(baseUrl: string, fetcher: Fetcher): HttpClient {
  const normalizedBase = baseUrl.replace(/\/+$/, '')

  async function send<Response>(path: string, options: FetcherOptions): Promise<Response> {
    try {
      return await fetcher<Response>(`${normalizedBase}${path}`, options)
    }
    catch (error) {
      throw toHttpError(error)
    }
  }

  return {
    get: (path, query) => send(path, { method: 'GET', query }),
    post: (path, body) => send(path, { method: 'POST', body }),
    put: (path, body) => send(path, { method: 'PUT', body }),
    delete: async (path) => {
      await send<unknown>(path, { method: 'DELETE' })
    },
  }
}

export function toHttpError(error: unknown): HttpError {
  if (error instanceof HttpError) {
    return error
  }
  if (typeof error !== 'object' || error === null) {
    return new HttpError(0, 'Unknown error')
  }
  const status = _readStatus(error)
  const data = 'data' in error ? error.data : null
  const message = _readMessage(data) ?? (error instanceof Error ? error.message : 'Request failed')
  return new HttpError(status, message, _readFieldErrors(data))
}

function _readStatus(error: object): number {
  if ('status' in error && typeof error.status === 'number') {
    return error.status
  }
  if ('statusCode' in error && typeof error.statusCode === 'number') {
    return error.statusCode
  }
  return 0
}

function _readMessage(data: unknown): string | null {
  if (typeof data === 'object' && data !== null && 'error' in data && typeof data.error === 'string') {
    return data.error
  }
  return null
}

function _readFieldErrors(data: unknown): Record<string, string> {
  if (typeof data !== 'object' || data === null || !('errors' in data)) {
    return {}
  }
  const { errors } = data
  if (typeof errors !== 'object' || errors === null) {
    return {}
  }
  return Object.fromEntries(
    Object.entries(errors).filter((entry): entry is [string, string] => typeof entry[1] === 'string'),
  )
}
