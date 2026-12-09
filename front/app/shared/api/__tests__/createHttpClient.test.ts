import { describe, expect, it, vi } from 'vitest'
import { HttpError } from '../HttpError'
import { createHttpClient, toHttpError } from '../createHttpClient'
import type { Fetcher } from '../createHttpClient'

describe('createHttpClient', () => {
  it('prefixes paths with the base url without double slash', async () => {
    // Given
    const fetcher = vi.fn().mockResolvedValue({ status: 'ok' })
    const client = createHttpClient('http://api.test/', fetcher as Fetcher)

    // When
    await client.get('/api/health', { page: 2 })

    // Then
    expect(fetcher).toHaveBeenCalledWith('http://api.test/api/health', { method: 'GET', query: { page: 2 } })
  })

  it('sends a body on post and put', async () => {
    // Given
    const fetcher = vi.fn().mockResolvedValue({})
    const client = createHttpClient('http://api.test', fetcher as Fetcher)

    // When
    await client.post('/a', { voice: 'x' })
    await client.put('/b', { french: 'Eau' })

    // Then
    expect(fetcher).toHaveBeenNthCalledWith(1, 'http://api.test/a', { method: 'POST', body: { voice: 'x' } })
    expect(fetcher).toHaveBeenNthCalledWith(2, 'http://api.test/b', { method: 'PUT', body: { french: 'Eau' } })
  })

  it('wraps failures in an HttpError carrying status and field errors', async () => {
    // Given
    const failure = { status: 422, data: { errors: { french: 'required', ignored: 3 } } }
    const client = createHttpClient('http://api.test', (() => Promise.reject(failure)) as Fetcher)

    // When
    const error = await client.post('/api/words', {}).catch((caught: unknown) => caught)

    // Then
    expect(error).toBeInstanceOf(HttpError)
    expect(error).toMatchObject({ status: 422, fieldErrors: { french: 'required' } })
  })
})

describe('toHttpError', () => {
  it('reports status 0 for a network failure', () => {
    // Given / When
    const error = toHttpError(new TypeError('Failed to fetch'))

    // Then
    expect(error.isNetworkError).toBe(true)
  })

  it('reads the api error message', () => {
    // Given / When
    const error = toHttpError({ statusCode: 404, data: { error: 'Mot introuvable' } })

    // Then
    expect(error.message).toBe('Mot introuvable')
    expect(error.status).toBe(404)
  })
})
