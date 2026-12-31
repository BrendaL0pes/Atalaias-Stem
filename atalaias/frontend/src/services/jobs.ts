import type { Job } from '../types/job'

// Dados fictícios. Depois, trocar pela chamada à API.
export const jobs: Job[] = [
  {
    id: 1,
    title: 'Desenvolvedora Júnior Full Stack',
    company: 'Empresa Exemplo A',
    workMode: 'Remoto',
    requirements: [
      { name: 'React', required: true, met: true },
      { name: 'TypeScript', required: true, met: true },
      { name: 'PHP', required: true, met: true },
      { name: 'MySQL', required: false, met: true },
      { name: 'Docker', required: false, met: false },
    ],
  },
  {
    id: 2,
    title: 'Estágio em Dados',
    company: 'Empresa Exemplo B',
    workMode: 'Híbrido',
    requirements: [
      { name: 'Python', required: true, met: true },
      { name: 'SQL', required: true, met: false },
      { name: 'Git', required: false, met: true },
    ],
  },
]
