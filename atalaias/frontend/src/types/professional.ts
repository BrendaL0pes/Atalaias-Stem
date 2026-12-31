export type SkillCatalogItem = {
  id: number
  name: string
  category: string | null
}

export type ProfessionalSkill = {
  skill_id: number
  name?: string
  category?: string | null
  proficiency_level?: string | null
  evidence_url?: string | null
}

export type WorkLocation = {
  id?: number
  city: string
  state: string
}

export type ProfessionalArea = {
  id?: number
  name: string
  area_type: 'practice' | 'interest'
}

export type ProfessionalLink = {
  id?: number
  platform: string
  url: string
  is_public: boolean
}

export type EducationItem = {
  id?: number
  institution: string
  course: string
  degree_level?: string | null
  start_date?: string | null
  end_date?: string | null
  is_current?: boolean
}

export type ProjectItem = {
  id?: number
  title: string
  description?: string | null
  url?: string | null
}

export type CertificationItem = {
  id?: number
  title: string
  issuer?: string | null
  issued_at?: string | null
  credential_url?: string | null
}

export type ExperienceItem = {
  id?: number
  company_name: string
  role_title: string
  description?: string | null
  start_date?: string | null
  end_date?: string | null
  is_current?: boolean
}

export type ExtracurricularItem = {
  id?: number
  title: string
  organization?: string | null
  description?: string | null
  start_date?: string | null
  end_date?: string | null
}

export type LanguageItem = {
  id?: number
  language: string
  proficiency_level?: string | null
}

export type RecommendationReadiness = {
  ready: boolean
  missing: string[]
}

export type ProfessionalProfile = {
  id: number
  user_id: number
  name: string
  email: string
  phone: string | null
  avatar_url: string | null
  bio: string | null
  area: string | null
  experience_level: string | null
  accepts_remote: boolean
  accepts_hybrid: boolean
  accepts_onsite: boolean
  location: string | null
  portfolio_url: string | null
  visible_to_companies: boolean
  work_locations: WorkLocation[]
  areas: ProfessionalArea[]
  skills: ProfessionalSkill[]
  links: ProfessionalLink[]
  education: EducationItem[]
  projects: ProjectItem[]
  certifications: CertificationItem[]
  experiences: ExperienceItem[]
  extracurriculars: ExtracurricularItem[]
  languages: LanguageItem[]
  recommendation_readiness: RecommendationReadiness
  updated_at?: string
}

export type CompanyProfile = {
  id: number
  user_id: number
  name: string
  description: string | null
  website: string | null
}
