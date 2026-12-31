import { useEffect, useState } from 'react'
import { AuthScreen } from './components/AuthScreen'
import { ProfessionalProfileScreen } from './components/ProfessionalProfileScreen'
import { CompanyProfileScreen } from './components/CompanyProfileScreen'
import { fetchCurrentUser, logoutAccount } from './services/auth'
import type { AuthUser } from './types/auth'

export default function App() {
  const [user, setUser] = useState<AuthUser | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    void fetchCurrentUser()
      .then(setUser)
      .finally(() => setLoading(false))
  }, [])

  async function logout() {
    await logoutAccount()
    setUser(null)
  }

  if (loading) return <main className="mx-auto max-w-3xl p-6"><p>Carregando...</p></main>
  if (!user) return <AuthScreen onAuthenticated={setUser} />
  if (user.user_type === 'professional') return <ProfessionalProfileScreen onLogout={() => void logout()} />
  if (user.user_type === 'company') return <CompanyProfileScreen onLogout={() => void logout()} />

  return <main className="mx-auto max-w-3xl p-6"><h1 className="text-xl font-bold">Conta administrativa</h1><button onClick={() => void logout()}>Sair</button></main>
}
