import { useEffect, useState, type FormEvent } from 'react'
import { fetchProfessionalProfile, fetchSkills, updateProfessionalProfile, updateVisibility } from '../services/professional'
import type { ProfessionalProfile, SkillCatalogItem } from '../types/professional'
import { ApiError } from '../services/api'
import { Button } from './ui/button'
import { Input } from './ui/input'
import { Card } from './ui/card'

export function ProfessionalProfileScreen({ onLogout }: { onLogout: () => void }) {
  const [profile, setProfile] = useState<ProfessionalProfile | null>(null)
  const [skills, setSkills] = useState<SkillCatalogItem[]>([])
  const [busy, setBusy] = useState(true)
  const [saving, setSaving] = useState(false)
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')

  const [phone, setPhone] = useState('')
  const [avatarUrl, setAvatarUrl] = useState('')
  const [bio, setBio] = useState('')
  const [area, setArea] = useState('')
  const [experienceLevel, setExperienceLevel] = useState('')
  const [acceptsRemote, setAcceptsRemote] = useState(false)
  const [acceptsHybrid, setAcceptsHybrid] = useState(false)
  const [acceptsOnsite, setAcceptsOnsite] = useState(false)
  const [location, setLocation] = useState('')
  const [portfolioUrl, setPortfolioUrl] = useState('')
  const [workLocationCity, setWorkLocationCity] = useState('')
  const [workLocationState, setWorkLocationState] = useState('')
  const [selectedSkills, setSelectedSkills] = useState<number[]>([])

  useEffect(() => {
    void Promise.all([fetchProfessionalProfile(), fetchSkills()])
      .then(([current, catalog]) => {
        setProfile(current)
        setSkills(catalog)
        setPhone(current.phone ?? '')
        setAvatarUrl(current.avatar_url ?? '')
        setBio(current.bio ?? '')
        setArea(current.area ?? '')
        setExperienceLevel(current.experience_level ?? '')
        setAcceptsRemote(current.accepts_remote)
        setAcceptsHybrid(current.accepts_hybrid)
        setAcceptsOnsite(current.accepts_onsite)
        setLocation(current.location ?? '')
        setPortfolioUrl(current.portfolio_url ?? '')
        setWorkLocationCity(current.work_locations[0]?.city ?? '')
        setWorkLocationState(current.work_locations[0]?.state ?? '')
        setSelectedSkills(current.skills.map((skill) => skill.skill_id))
      })
      .catch((caught) => setError(caught instanceof ApiError ? caught.message : 'Não foi possível carregar o perfil.'))
      .finally(() => setBusy(false))
  }, [])

  async function save(event: FormEvent) {
    event.preventDefault()
    setSaving(true)
    setError('')
    setMessage('')
    try {
      const workLocations = acceptsHybrid || acceptsOnsite
        ? (workLocationCity.trim() && workLocationState.trim().length === 2
            ? [{ city: workLocationCity.trim(), state: workLocationState.trim().toUpperCase() }]
            : [])
        : []
      const updated = await updateProfessionalProfile({
        phone,
        avatar_url: avatarUrl || null,
        bio: bio || null,
        area: area || null,
        experience_level: experienceLevel || null,
        accepts_remote: acceptsRemote,
        accepts_hybrid: acceptsHybrid,
        accepts_onsite: acceptsOnsite,
        location: location || null,
        portfolio_url: portfolioUrl || null,
        work_locations: workLocations,
        skills: selectedSkills.map((skill_id) => ({ skill_id })),
      })
      setProfile(updated)
      setMessage('Perfil salvo com sucesso.')
    } catch (caught) {
      setError(caught instanceof ApiError ? caught.message : 'Não foi possível salvar o perfil.')
    } finally {
      setSaving(false)
    }
  }

  async function changeVisibility(visible: boolean) {
    setSaving(true)
    setError('')
    try {
      await updateVisibility(visible)
      setProfile((current) => current ? { ...current, visible_to_companies: visible } : current)
      setMessage(visible ? 'Seu perfil está visível para empresas.' : 'Seu perfil ficou privado.')
    } catch (caught) {
      setError(caught instanceof ApiError ? caught.message : 'Não foi possível alterar a visibilidade.')
    } finally {
      setSaving(false)
    }
  }

  if (busy) return <main className="mx-auto max-w-4xl p-6"><p>Carregando perfil...</p></main>

  return (
    <main className="mx-auto max-w-4xl px-5 py-8">
      <header className="mb-6 flex items-start justify-between gap-4">
        <div>
          <p className="text-sm font-bold text-[#863bff]">Perfil profissional</p>
          <h1 className="text-2xl font-bold text-[#2B193D]">{profile?.name}</h1>
        </div>
        <Button variant="outline" onClick={onLogout}>Sair</Button>
      </header>

      {profile && !profile.recommendation_readiness.ready && (
        <Card className="mb-6 border-[#B64FFB] p-4">
          <h2 className="font-bold">Complete seu perfil para receber recomendações</h2>
          <ul className="mt-2 list-disc pl-5 text-sm">
            {profile.recommendation_readiness.missing.map((item) => <li key={item}>{item}</li>)}
          </ul>
        </Card>
      )}

      {error && <p role="alert" className="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{error}</p>}
      {message && <p role="status" className="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-800">{message}</p>}

      <Card className="mb-6 p-5">
        <label className="flex items-start gap-3">
          <input
            type="checkbox"
            checked={profile?.visible_to_companies ?? false}
            onChange={(event) => void changeVisibility(event.target.checked)}
            disabled={saving}
          />
          <span>
            <strong>Visibilidade para empresas</strong>
            <span className="block text-sm text-gray-600">Permitir que empresas vejam este perfil entre talentos compatíveis. Isso não impede recomendações de oportunidades.</span>
          </span>
        </label>
      </Card>

      <form onSubmit={save} className="space-y-6">
        <Card className="grid gap-4 p-5 md:grid-cols-2">
          <div><label className="mb-1 block text-sm font-semibold" htmlFor="phone">Telefone</label><Input id="phone" value={phone} onChange={(event) => setPhone(event.target.value)} /></div>
          <div><label className="mb-1 block text-sm font-semibold" htmlFor="avatar">URL da foto</label><Input id="avatar" value={avatarUrl} onChange={(event) => setAvatarUrl(event.target.value)} /></div>
          <div className="md:col-span-2"><label className="mb-1 block text-sm font-semibold" htmlFor="bio">Biografia</label><textarea id="bio" className="min-h-24 w-full rounded-lg border px-3 py-2" value={bio} onChange={(event) => setBio(event.target.value)} /></div>
          <div><label className="mb-1 block text-sm font-semibold" htmlFor="area">Área de interesse</label><Input id="area" value={area} onChange={(event) => setArea(event.target.value)} /></div>
          <div>
            <label className="mb-1 block text-sm font-semibold" htmlFor="experience">Nível de experiência</label>
            <select id="experience" className="h-11 w-full rounded-lg border px-3" value={experienceLevel} onChange={(event) => setExperienceLevel(event.target.value)}>
              <option value="">Selecione</option>
              <option value="estagiaria">Estagiária</option>
              <option value="junior">Júnior</option>
              <option value="pleno">Pleno</option>
              <option value="senior">Sênior</option>
            </select>
          </div>
          <div><label className="mb-1 block text-sm font-semibold" htmlFor="location">Localização geral</label><Input id="location" value={location} onChange={(event) => setLocation(event.target.value)} /></div>
          <div><label className="mb-1 block text-sm font-semibold" htmlFor="portfolio">Portfólio</label><Input id="portfolio" value={portfolioUrl} onChange={(event) => setPortfolioUrl(event.target.value)} /></div>
        </Card>

        <Card className="p-5">
          <h2 className="mb-4 font-bold">Modalidade e competências</h2>
          <div className="mb-4 flex flex-wrap gap-5 text-sm">
            <label className="flex gap-2"><input type="checkbox" checked={acceptsRemote} onChange={(event) => setAcceptsRemote(event.target.checked)} />Remoto</label>
            <label className="flex gap-2"><input type="checkbox" checked={acceptsHybrid} onChange={(event) => setAcceptsHybrid(event.target.checked)} />Híbrido</label>
            <label className="flex gap-2"><input type="checkbox" checked={acceptsOnsite} onChange={(event) => setAcceptsOnsite(event.target.checked)} />Presencial</label>
          </div>
          {(acceptsHybrid || acceptsOnsite) && (
            <div className="mb-4 grid gap-3 md:grid-cols-[1fr_140px]">
              <div><label className="mb-1 block text-sm font-semibold" htmlFor="workCity">Município</label><Input id="workCity" value={workLocationCity} onChange={(event) => setWorkLocationCity(event.target.value)} /></div>
              <div><label className="mb-1 block text-sm font-semibold" htmlFor="workState">UF</label><Input id="workState" maxLength={2} value={workLocationState} onChange={(event) => setWorkLocationState(event.target.value)} /></div>
            </div>
          )}
          <fieldset>
            <legend className="mb-2 text-sm font-semibold">Competências</legend>
            <div className="grid gap-2 md:grid-cols-2">
              {skills.map((skill) => (
                <label key={skill.id} className="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm">
                  <input type="checkbox" checked={selectedSkills.includes(skill.id)} onChange={(event) => setSelectedSkills((current) => event.target.checked ? [...current, skill.id] : current.filter((id) => id !== skill.id))} />
                  {skill.name}
                </label>
              ))}
              {skills.length === 0 && <p className="text-sm text-gray-600">Nenhuma competência disponível no catálogo.</p>}
            </div>
          </fieldset>
        </Card>

        <Button type="submit" disabled={saving}>{saving ? 'Salvando...' : 'Salvar perfil'}</Button>
      </form>
    </main>
  )
}
