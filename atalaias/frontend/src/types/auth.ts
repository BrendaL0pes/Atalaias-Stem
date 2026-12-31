export type UserType = 'professional' | 'company' | 'admin'

export type AuthUser = {
  id: number
  name: string
  email: string
  user_type: UserType
  phone?: string | null
  created_at?: string
}

export type AuthResponse = {
  status: 'ok'
  user: AuthUser
  message?: string
}
