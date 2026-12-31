export type Requirement = {
  name: string
  required: boolean
  met: boolean
}

export type Job = {
  id: number
  title: string
  company: string
  workMode: string
  requirements: Requirement[]
}
