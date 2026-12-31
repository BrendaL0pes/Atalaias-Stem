import { apiRequest } from './api'
import type { ProfessionalProfile, SkillCatalogItem } from '../types/professional'

type ProfileResponse = { status: 'ok'; profile: ProfessionalProfile }

export async function fetchSkills(): Promise<SkillCatalogItem[]> {
  const data = await apiRequest<{ status: 'ok'; skills: SkillCatalogItem[] }>('/api/skills')
  return data.skills
}

export async function fetchProfessionalProfile(): Promise<ProfessionalProfile> {
  const data = await apiRequest<ProfileResponse>('/api/professional/profile')
  return data.profile
}

export async function updateProfessionalProfile(payload: Record<string, unknown>): Promise<ProfessionalProfile> {
  const data = await apiRequest<ProfileResponse>('/api/professional/profile', {
    method: 'PUT',
    body: JSON.stringify(payload),
  })
  return data.profile
}

export async function updateVisibility(visible_to_companies: boolean): Promise<{
  visible_to_companies: boolean
  message: string
}> {
  return apiRequest('/api/professional/visibility', {
    method: 'PATCH',
    body: JSON.stringify({ visible_to_companies }),
  })
}

export async function updateProfessionalSection(
  section: 'education' | 'projects' | 'certifications' | 'experiences' | 'extracurriculars' | 'languages',
  payload: Record<string, unknown>,
): Promise<ProfessionalProfile> {
  const data = await apiRequest<ProfileResponse>(`/api/professional/${section}`, {
    method: 'PUT',
    body: JSON.stringify(payload),
  })
  return data.profile
}
