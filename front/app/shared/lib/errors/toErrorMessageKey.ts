import { HttpError } from '../../api'

export type ErrorMessageKey
  = | 'errors.network'
    | 'errors.notFound'
    | 'errors.validation'
    | 'errors.server'
    | 'errors.unknown'

export function toErrorMessageKey(error: unknown): ErrorMessageKey {
  if (!(error instanceof HttpError)) {
    return 'errors.unknown'
  }
  if (error.isNetworkError) {
    return 'errors.network'
  }
  if (error.status === 404) {
    return 'errors.notFound'
  }
  if (error.status === 422) {
    return 'errors.validation'
  }
  return error.status >= 500 ? 'errors.server' : 'errors.unknown'
}
