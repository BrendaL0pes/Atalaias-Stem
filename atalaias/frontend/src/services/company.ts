import { apiRequest } from './api'
import type { CompanyProfile } from '../types/professional'

type CompanyResponse = { status: 'ok'; company: CompanyProfile }

export async function fetchCompanyProfile(): Promise<CompanyProfile> {
  const data = await apiRequest<CompanyResponse>('/api/company/profile')
  return data.company
}

export async function updateCompanyProfile(payload: {
  name: string
  description?: string | null
  website?: string | null
}): Promise<CompanyProfile> {
  const data = await apiRequest<CompanyResponse>('/api/company/profile', {
    method: 'PUT',
    body: JSON.stringify(payload),
  })
  return data.company
}
