import type { Job, Requirement } from '../types/job'

// Obrigatório vale 3 pontos; desejável vale 1.
const points = (r: Requirement) => (r.required ? 3 : 1)

export function score(job: Job) {
  const total = job.requirements.reduce((sum, r) => sum + points(r), 0)
  const got = job.requirements.filter((r) => r.met).reduce((sum, r) => sum + points(r), 0)
  return total ? Math.round((got / total) * 100) : 0
}

function Group({ title, items }: { title: string; items: Requirement[] }) {
  if (items.length === 0) return null
  return (
    <section className="mt-6">
      <h3 className="text-sm font-bold uppercase tracking-wide text-vinho">
        {title}: {items.filter((r) => r.met).length} de {items.length}
      </h3>
      <ul className="mt-3 space-y-2">
        {items.map((r) => (
          <li
            key={r.name}
            className={`flex justify-between rounded-2xl border p-4 ${
              r.met ? 'border-azul/20 bg-gelo' : 'border-vinho/40 bg-white'
            }`}
          >
            <span className="font-semibold">
              <span aria-hidden="true">{r.met ? '✓ ' : '✕ '}</span>
              {r.name}
              <span className="sr-only">{r.met ? ' (atendido)' : ' (não atendido)'}</span>
            </span>
            <span className="text-sm">{points(r)} {r.required ? 'pts' : 'pt'}</span>
          </li>
        ))}
      </ul>
    </section>
  )
}

export function JobDetail({ job }: { job: Job }) {
  const required = job.requirements.filter((r) => r.required)
  const desired = job.requirements.filter((r) => !r.required)
  const missing = job.requirements.filter((r) => !r.met).map((r) => r.name)

  return (
    <div className="grid gap-6 lg:grid-cols-[2fr_1fr]">
      <article className="rounded-3xl bg-white p-6">
        <h2 className="text-2xl font-bold">{job.title}</h2>
        <p className="text-vinho">{job.company} · {job.workMode}</p>
        <Group title="Obrigatórios" items={required} />
        <Group title="Desejáveis" items={desired} />
      </article>

      <aside className="h-fit rounded-3xl bg-noite p-6 text-papel">
        <p className="text-sm uppercase tracking-wide">Sua compatibilidade</p>
        <p className="mt-2 text-6xl font-bold text-gelo">{score(job)}%</p>
        <p className="mt-4">
          Você atende {required.filter((r) => r.met).length} de {required.length} requisitos
          obrigatórios e {desired.filter((r) => r.met).length} de {desired.length} desejáveis.
        </p>
        {missing.length > 0 && <p className="mt-2">A desenvolver: {missing.join(', ')}.</p>}
        <button className="mt-6 w-full rounded-2xl bg-azul py-3 font-bold text-papel">
          Tenho interesse
        </button>
      </aside>
    </div>
  )
}
