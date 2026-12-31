import { useEffect, useState, type FormEvent } from 'react'
import { fetchCompanyProfile, updateCompanyProfile } from '../services/company'
import type { CompanyProfile } from '../types/professional'
import { ApiError } from '../services/api'
import { Button } from './ui/button'
import { Input } from './ui/input'
import { Card } from './ui/card'

export function CompanyProfileScreen({ onLogout }: { onLogout: () => void }) {
  const [profile, setProfile] = useState<CompanyProfile | null>(null)
  const [name, setName] = useState('')
  const [description, setDescription] = useState('')
  const [website, setWebsite] = useState('')
  const [busy, setBusy] = useState(true)
  const [saving, setSaving] = useState(false)
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')

  useEffect(() => {
    void fetchCompanyProfile()
      .then((current) => {
        setProfile(current)
        setName(current.name)
        setDescription(current.description ?? '')
        setWebsite(current.website ?? '')
      })
      .catch((caught) => setError(caught instanceof ApiError ? caught.message : 'Não foi possível carregar o perfil da empresa.'))
      .finally(() => setBusy(false))
  }, [])

  async function save(event: FormEvent) {
    event.preventDefault()
    setSaving(true)
    setError('')
    setMessage('')
    try {
      const updated = await updateCompanyProfile({
        name,
        description: description || null,
        website: website || null,
      })
      setProfile(updated)
      setMessage('Perfil empresarial salvo com sucesso.')
    } catch (caught) {
      setError(caught instanceof ApiError ? caught.message : 'Não foi possível salvar o perfil.')
    } finally {
      setSaving(false)
    }
  }

  if (busy) return <main className="mx-auto max-w-3xl p-6"><p>Carregando perfil...</p></main>

  return (
    <main className="mx-auto max-w-3xl px-5 py-8">
      <header className="mb-6 flex items-start justify-between gap-4">
        <div>
          <p className="text-sm font-bold text-[#863bff]">Perfil empresarial</p>
          <h1 className="text-2xl font-bold text-[#2B193D]">{profile?.name}</h1>
        </div>
        <Button variant="outline" onClick={onLogout}>Sair</Button>
      </header>

      {error && <p role="alert" className="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{error}</p>}
      {message && <p role="status" className="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-800">{message}</p>}

      <Card className="p-5">
        <form onSubmit={save} className="space-y-4">
          <div>
            <label className="mb-1 block text-sm font-semibold" htmlFor="companyName">Nome da empresa</label>
            <Input id="companyName" value={name} onChange={(event) => setName(event.target.value)} required />
          </div>
          <div>
            <label className="mb-1 block text-sm font-semibold" htmlFor="description">Descrição</label>
            <textarea id="description" className="min-h-32 w-full rounded-lg border px-3 py-2" value={description} onChange={(event) => setDescription(event.target.value)} />
          </div>
          <div>
            <label className="mb-1 block text-sm font-semibold" htmlFor="website">Site</label>
            <Input id="website" type="url" value={website} onChange={(event) => setWebsite(event.target.value)} />
          </div>
          <Button type="submit" disabled={saving}>{saving ? 'Salvando...' : 'Salvar perfil'}</Button>
        </form>
      </Card>
    </main>
  )
}
