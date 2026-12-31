# Modelagem do Banco de Dados — Atalaia STEM

> **ATL-003 implementada em arquivo**: `database/schema.sql` foi atualizado para novas instalações e `database/migrations/001_mvp_evolution.sql` foi criado para migração não destrutiva de bancos existentes. A execução real em MySQL permanece pendente por ausência de `pdo_mysql`/`mysql` no ambiente local.
> Legenda: **[Aprovado]** | **[Sugestão técnica]** | **[Pendente]**

## 1. Análise do schema atual (`database/schema.sql`)

O schema atual em MySQL (`InnoDB`, `utf8mb4`) contém **8 tabelas**:

| Tabela | Estrutura atual | Aderência às decisões aprovadas |
| --- | --- | --- |
| `users` | `id`, `name`, `email` (UNIQUE), `password_hash`, `user_type ENUM('professional','company')`, `created_at` | **Parcial**: falta telefone de recuperação, mecanismo de recuperação de acesso e suporte ao papel administrativo (`admin`) para verificação de oportunidades. |
| `professionals` | `id`, `user_id` (UNIQUE), `bio`, `area`, `experience_level`, `work_mode`, `location`, `portfolio_url`, `visible_to_companies` | **Parcial**: garante 1:1 com `users` e tem `visible_to_companies`. Faltam formação, múltiplas áreas/interesses, projetos, cursos/certificações, experiências, atividades extracurriculares, redes profissionais, idiomas e flag explícita de restrição de modalidade (ex.: remoto exclusivo). |
| `companies` | `id`, `user_id` (UNIQUE), `name`, `description`, `website` | **Aderente**: garante 1:1 com `users` (`UNIQUE`). |
| `skills` | `id`, `name` (UNIQUE), `category` (+ seed inicial de 7 registros) | **Aderente** como catálogo base. |
| `professional_skills` | PK `(professional_id, skill_id)`, `proficiency_level`, `evidence_url` | **Aderente** como base para competências da profissional. |
| `jobs` | `id`, `company_id` (NULL), `company_name`, `title`, `description`, `area`, `experience_level`, `work_mode`, `location`, `application_url`, `status ENUM('active','closed')`, `created_at` | **Parcial**: já permite `company_id NULL` (vagas externas) e `status`. Faltam `origin` e `verification_status` independentes, além de campos preparatórios para futura reivindicação. |
| `job_skills` | PK `(job_id, skill_id)`, `requirement_type ENUM('required','desired')` | **Aderente**: diferencia obrigatórias e desejáveis. |
| `interactions` | PK `(professional_id, job_id)`, `interaction_type ENUM('interested','not_now','not_interested')`, `created_at` | **Parcial**: garante 1 interação atual por par `(professional_id, job_id)`. Faltam `updated_at` e preservação de histórico. |

## 2. Alterações propostas (para ATL-003, após aprovação)

### 2.1 `users` e recuperação de conta
- **[Sugestão técnica]** Adicionar em `users`:
  - `phone VARCHAR(30) NULL` (telefone opcional para recuperação/contato com autorização);
  - `terms_accepted_at DATETIME NULL` e `privacy_accepted_at DATETIME NULL` (registro do aceite obrigatório na criação da conta);
  - avaliar `user_type ENUM('professional','company','admin')` ou tabela dedicada de permissões administrativas (sem cadastro público `admin` e com provisionamento controlado no ambiente).
- **[Sugestão técnica]** Criar tabela `account_recovery_tokens`:
  - `id`, `user_id`, `token_hash` (nunca salvar token em texto puro), `channel` (`email`), `expires_at` (30 minutos), `used_at`, `invalidated_at`, `created_at`.
- **[Nota de segurança]** Novo pedido de recuperação invalida o token anterior; resposta da API nunca deve revelar se o e-mail existe.

### 2.2 `professionals` e dados complementares
- **[Sugestão técnica]** Manter em `professionals` os campos diretos de perfil/preferência (`bio`, `experience_level`, `work_mode`, `location`, `visible_to_companies`, `updated_at`) e adicionar:
  - indicador de restrição explícita de modalidade (ex.: `remote_only BOOLEAN NOT NULL DEFAULT FALSE` ou estrutura de restrições explícitas).
- **[Sugestão técnica]** Normalizar listas repetíveis em tabelas 1:N / N:N (evitando JSON difícil de consultar em matching):
  - `professional_areas` (áreas de atuação e de interesse, diferenciadas por tipo);
  - `professional_education` (formação acadêmica);
  - `professional_projects` (projetos);
  - `professional_certifications` (cursos e certificações);
  - `professional_experiences` (experiências profissionais);
  - `professional_extracurriculars` (atividades extracurriculares);
  - `professional_links` (redes profissionais, substituindo ou complementando `portfolio_url`);
  - `professional_languages` (idiomas e nível).
- **[Sugestão técnica]** Em `professionals`, prever `avatar_url VARCHAR(255) NULL` (foto opcional) e indicador de visibilidade pública por link em `professional_links` (`is_public BOOLEAN NOT NULL DEFAULT TRUE`), além da autorização explícita de contato (`share_email` / `share_phone`) ao demonstrar interesse.

### 2.3 `jobs` (origem, verificação, situação e futura reivindicação)
- **[Aprovado]** Três dimensões independentes:
  - `origin`: cadastrada pela empresa vs. importada de plataforma externa.
  - `verification_status`: não verificada, verificada ou rejeitada.
  - `status`: ativa ou encerrada.
- **[Sugestão técnica]** Evolução proposta para `jobs`:
  - `origin ENUM('company','external') NOT NULL DEFAULT 'company'`;
  - `verification_status ENUM('unverified','verified','rejected') NOT NULL DEFAULT 'unverified'`;
  - `verified_by INT UNSIGNED NULL` e `verified_at DATETIME NULL` (auditoria da verificação feita pela administração da Atalaia);
  - `status ENUM('active','closed') NOT NULL DEFAULT 'active'` *(já existente)*;
  - Preparação para reivindicação futura (sem implementar fluxo no MVP):
    - `external_source VARCHAR(80) NULL`;
    - `external_id VARCHAR(150) NULL`;
    - `claim_status ENUM('none','pending','claimed') NOT NULL DEFAULT 'none'`;
    - `claimed_at DATETIME NULL`.
- **[Aprovado]** Somente registros com `verification_status = 'verified'` e `status = 'active'` entram nas recomendações do MVP. `unverified` aguarda análise; `rejected` nunca é recomendada.

### 2.4 `interactions` e histórico
- **[Aprovado]** Uma interação atual por `(professional_id, job_id)` + preservação do histórico.
- **[Sugestão técnica]**
  - Adicionar `updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` em `interactions`.
  - Criar tabela `interaction_history`:
    - `id`, `professional_id`, `job_id`, `previous_type` (NULL no primeiro registro), `new_type`, `changed_at`.
- **[Sugestão técnica]** Prever em `interactions`:
  - `suppressed_until DATETIME NULL` (para `Agora não`, sugerido 30 dias);
  - campos de consentimento de contato opcional (`share_email`, `share_phone`, `consented_at`).

- **[Implementado — migração 001 / schema.sql]**
  - `professional_work_locations` (`id`, `professional_id`, `city`, `state`, `created_at`, UNIQUE `(professional_id, city, state)`) — localidades aceitas para trabalho, distintas da residência.
  - `contact_consents` (`id`, `professional_id`, `job_id`, `contact_type` `email`/`phone`, `consent_status` `granted`/`denied`, `created_at`, `updated_at`, UNIQUE `(professional_id, job_id, contact_type)`).
  - `contact_consent_history` (`id`, `consent_id`, `previous_status`, `new_status`, `notice_version`, `changed_at`).
  - `professionals` com `accepts_remote`, `accepts_hybrid`, `accepts_onsite` (múltiplas modalidades aceitas) e `jobs` com `city`, `state` e `country_restriction`.

## 3. Pontos de atenção de integridade

- **[Sugestão técnica]** Avaliar `ON DELETE` de `jobs.company_id`: atualmente está `ON DELETE CASCADE`; para preservar histórico de vagas/interações caso uma empresa seja encerrada, avaliar se `SET NULL` (mantendo `company_name`) ou exclusão lógica é preferível.
- **[Pendente]** Definir política de exclusão de conta e retenção de dados (LGPD).
