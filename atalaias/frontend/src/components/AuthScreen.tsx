import { useState, type FormEvent } from 'react'
import { loginAccount, registerAccount, requestRecovery, resetPassword } from '../services/auth'
import type { AuthUser, UserType } from '../types/auth'
import { ApiError } from '../services/api'
import { Button } from './ui/button'
import { Input } from './ui/input'
import { Card } from './ui/card'

type AuthScreenProps = {
  onAuthenticated: (user: AuthUser) => void
}

type Mode = 'login' | 'register' | 'request-recovery' | 'reset-recovery'

export function AuthScreen({ onAuthenticated }: AuthScreenProps) {
  const hash = window.location.hash
  const initialMode: Mode = hash.startsWith('#/recuperar/redefinir')
    ? 'reset-recovery'
    : hash.startsWith('#/recuperar')
      ? 'request-recovery'
      : 'login'
  const [mode, setMode] = useState<Mode>(initialMode)
  const [busy, setBusy] = useState(false)
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')

  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [phone, setPhone] = useState('')
  const [password, setPassword] = useState('')
  const [userType, setUserType] = useState<Exclude<UserType, 'admin'>>('professional')
  const [companyName, setCompanyName] = useState('')
  const [termsAccepted, setTermsAccepted] = useState(false)
  const [privacyAccepted, setPrivacyAccepted] = useState(false)

  function switchMode(next: Mode) {
    setMode(next)
    setError('')
    setMessage('')
  }

  async function submit(event: FormEvent) {
    event.preventDefault()
    setBusy(true)
    setError('')
    setMessage('')

    try {
      if (mode === 'login') {
        onAuthenticated(await loginAccount({ email, password }))
      } else if (mode === 'register') {
        onAuthenticated(await registerAccount({
          name,
          email,
          password,
          phone: phone || undefined,
          user_type: userType,
          company_name: userType === 'company' ? companyName || undefined : undefined,
          terms_accepted: termsAccepted,
          privacy_accepted: privacyAccepted,
        }))
      } else if (mode === 'request-recovery') {
        setMessage(await requestRecovery(email))
      } else {
        const params = new URLSearchParams(window.location.hash.split('?')[1] ?? '')
        setMessage(await resetPassword(params.get('token') ?? '', password))
      }
    } catch (caught) {
      setError(caught instanceof ApiError ? caught.message : 'Não foi possível concluir a operação.')
    } finally {
      setBusy(false)
    }
  }

  const title = mode === 'login'
    ? 'Entre na Atalaia'
    : mode === 'register'
      ? 'Criar conta'
      : mode === 'request-recovery'
        ? 'Recuperar acesso'
        : 'Definir nova senha'

  return (
    <main className="mx-auto flex min-h-screen max-w-md items-center px-5 py-10">
      <Card className="w-full p-6">
        <div className="mb-6">
          <p className="text-sm font-bold text-[#863bff]">Atalaia STEM</p>
          <h1 className="mt-1 text-2xl font-bold text-[#2B193D]">{title}</h1>
        </div>

        <form className="space-y-4" onSubmit={submit}>
          {mode === 'register' && (
            <>
              <div>
                <label className="mb-1 block text-sm font-semibold" htmlFor="name">Nome</label>
                <Input id="name" value={name} onChange={(event) => setName(event.target.value)} required />
              </div>
              <fieldset>
                <legend className="mb-2 text-sm font-semibold">Tipo de conta</legend>
                <div className="grid grid-cols-2 gap-2">
                  {([['professional', 'Profissional'], ['company', 'Empresa']] as const).map(([value, label]) => (
                    <label key={value} className="flex min-h-11 items-center gap-2 rounded-lg border px-3 text-sm">
                      <input type="radio" name="userType" value={value} checked={userType === value} onChange={() => setUserType(value)} />
                      {label}
                    </label>
                  ))}
                </div>
              </fieldset>
              {userType === 'company' && (
                <div>
                  <label className="mb-1 block text-sm font-semibold" htmlFor="companyName">Nome da empresa</label>
                  <Input id="companyName" value={companyName} onChange={(event) => setCompanyName(event.target.value)} />
                </div>
              )}
              <div>
                <label className="mb-1 block text-sm font-semibold" htmlFor="phone">Telefone de recuperação (opcional)</label>
                <Input id="phone" value={phone} onChange={(event) => setPhone(event.target.value)} />
              </div>
            </>
          )}

          {mode !== 'reset-recovery' && (
            <div>
              <label className="mb-1 block text-sm font-semibold" htmlFor="email">E-mail</label>
              <Input id="email" type="email" value={email} onChange={(event) => setEmail(event.target.value)} required />
            </div>
          )}

          {(mode === 'login' || mode === 'register' || mode === 'reset-recovery') && (
            <div>
              <label className="mb-1 block text-sm font-semibold" htmlFor="password">
                {mode === 'reset-recovery' ? 'Nova senha' : 'Senha'}
              </label>
              <Input id="password" type="password" value={password} onChange={(event) => setPassword(event.target.value)} required minLength={8} />
            </div>
          )}

          {mode === 'register' && (
            <div className="space-y-2 text-sm">
              <label className="flex gap-2">
                <input type="checkbox" checked={termsAccepted} onChange={(event) => setTermsAccepted(event.target.checked)} />
                Aceito os termos de uso.
              </label>
              <label className="flex gap-2">
                <input type="checkbox" checked={privacyAccepted} onChange={(event) => setPrivacyAccepted(event.target.checked)} />
                Aceito a política de privacidade.
              </label>
            </div>
          )}

          {error && <p role="alert" className="rounded-lg bg-red-50 p-3 text-sm text-red-700">{error}</p>}
          {message && <p role="status" className="rounded-lg bg-green-50 p-3 text-sm text-green-800">{message}</p>}

          <Button className="w-full" disabled={busy}>
            {busy ? 'Aguarde...' : mode === 'login' ? 'Entrar' : mode === 'register' ? 'Criar conta' : mode === 'request-recovery' ? 'Enviar instruções' : 'Redefinir senha'}
          </Button>
        </form>

        <div className="mt-5 flex flex-wrap justify-between gap-2 text-sm">
          {mode === 'login' && (
            <>
              <button className="text-[#863bff]" onClick={() => switchMode('register')}>Criar conta</button>
              <button className="text-[#863bff]" onClick={() => switchMode('request-recovery')}>Esqueci minha senha</button>
            </>
          )}
          {mode !== 'login' && (
            <button className="text-[#863bff]" onClick={() => switchMode('login')}>Voltar para entrar</button>
          )}
        </div>
      </Card>
    </main>
  )
}
