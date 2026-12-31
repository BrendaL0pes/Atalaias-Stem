export type HealthResponse = {
  status: 'ok' | 'degraded'
  service: string
  environment: string
  timestamp: string
  database: {
    configured: boolean
    connected: boolean
  }
}

export type CsrfResponse = {
  status: 'ok'
  csrf_token: string
}

export type ApiErrorResponse = {
  status: 'error'
  message: string
  errors?: Record<string, string>
}

export class ApiError extends Error {
  status: number
  errors?: Record<string, string>

  constructor(message: string, status: number, errors?: Record<string, string>) {
    super(message)
    this.name = 'ApiError'
    this.status = status
    this.errors = errors
  }
}

const MUTATING_METHODS = new Set(['POST', 'PUT', 'PATCH', 'DELETE'])

let cachedCsrfToken: string | null = null

export async function fetchCsrfToken(forceRefresh = false): Promise<string> {
  if (cachedCsrfToken && !forceRefresh) {
    return cachedCsrfToken
  }

  const response = await fetch('/api/csrf', {
    credentials: 'include',
    headers: {
      Accept: 'application/json',
    },
  })

  if (!response.ok) {
    throw new ApiError('Não foi possível obter o token de segurança.', response.status)
  }

  const data = (await response.json()) as CsrfResponse
  cachedCsrfToken = data.csrf_token
  return cachedCsrfToken
}

export function clearCsrfToken(): void {
  cachedCsrfToken = null
}

export async function apiRequest<T>(
  path: string,
  options: RequestInit = {},
  retried = false,
): Promise<T> {
  const method = (options.method ?? 'GET').toUpperCase()
  const headers = new Headers(options.headers)
  headers.set('Accept', 'application/json')

  if (options.body && !headers.has('Content-Type')) {
    headers.set('Content-Type', 'application/json')
  }

  if (MUTATING_METHODS.has(method)) {
    const token = await fetchCsrfToken()
    headers.set('X-CSRF-Token', token)
  }

  const response = await fetch(path, {
    ...options,
    method,
    headers,
    credentials: 'include',
  })

  if (response.status === 204) {
    return undefined as T
  }

  const data = (await response.json().catch(() => null)) as T | ApiErrorResponse | null

  if (!response.ok) {
    if (response.status === 403 && MUTATING_METHODS.has(method) && !retried) {
      clearCsrfToken()
      return apiRequest<T>(path, options, true)
    }

    const errData = data as ApiErrorResponse | null
    throw new ApiError(
      errData?.message ?? `Erro na requisição (${response.status}).`,
      response.status,
      errData?.errors,
    )
  }

  return data as T
}

export async function fetchHealth(): Promise<HealthResponse> {
  return apiRequest<HealthResponse>('/api/health')
}
