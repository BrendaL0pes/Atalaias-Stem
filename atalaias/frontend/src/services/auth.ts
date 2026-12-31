import { apiRequest, clearCsrfToken, fetchCsrfToken } from './api'
import type { AuthResponse, AuthUser, UserType } from '../types/auth'

export async function fetchCurrentUser(): Promise<AuthUser | null> {
  try {
    const data = await apiRequest<AuthResponse>('/api/auth/me')
    return data.user
  } catch (error) {
    if (error instanceof Error && 'status' in error && (error as { status: number }).status === 401) {
      return null
    }
    throw error
  }
}

export async function registerAccount(payload: {
  name: string
  email: string
  password: string
  phone?: string
  user_type: Exclude<UserType, 'admin'>
  company_name?: string
  terms_accepted: boolean
  privacy_accepted: boolean
}): Promise<AuthUser> {
  const data = await apiRequest<AuthResponse>('/api/auth/register', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
  clearCsrfToken()
  await fetchCsrfToken(true)
  return data.user
}

export async function loginAccount(payload: { email: string; password: string }): Promise<AuthUser> {
  const data = await apiRequest<AuthResponse>('/api/auth/login', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
  clearCsrfToken()
  await fetchCsrfToken(true)
  return data.user
}

export async function logoutAccount(): Promise<void> {
  await apiRequest('/api/auth/logout', { method: 'POST' })
  clearCsrfToken()
}

export async function requestRecovery(email: string): Promise<string> {
  const data = await apiRequest<{ status: string; message: string }>('/api/auth/recovery/request', {
    method: 'POST',
    body: JSON.stringify({ email }),
  })
  return data.message
}

export async function resetPassword(token: string, password: string): Promise<string> {
  const data = await apiRequest<{ status: string; message: string }>('/api/auth/recovery/reset', {
    method: 'POST',
    body: JSON.stringify({ token, password }),
  })
  return data.message
}
