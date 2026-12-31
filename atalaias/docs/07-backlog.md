# Backlog — Atalaia STEM

> Prioridades conforme `AGENTS.md`:
> - **P0**: obrigatório para o MVP.
> - **P1**: melhoria após conclusão do núcleo.
> - **P2**: evolução futura.
>
> **Atenção**: não iniciar implementação de P1/P2 enquanto houver P0 pendentes. Não iniciar `ATL-002` ou `ATL-003` antes da revisão e autorização da documentação consolidada.

---

## Marco 1 — Fundação (P0)

### ATL-001 — Estruturação do projeto
- **Prioridade**: P0
- **Status**: Parcialmente concluída / Em validação (pendência ambiental local para conexão real ao MySQL)
- **Dependências**: Nenhuma
- **Escopo**: configuração de frontend (Vite), backend (API modular PHP), `.env.example`, configuração PDO, `README.md` e endpoint de health check.
- **Critérios de aceitação**:
  - [x] Frontend executa/compila utilizando Vite (`npm run build` aprovado).
  - [x] Backend responde ao endpoint de health check (`GET /api/health` validado via PHP CLI).
  - [ ] Conexão com MySQL utilizando PDO *(código pronto em `database.php.example` e `HealthRepository`; validação real ainda não executada por ausência de `pdo_mysql` no PHP CLI local e `mysql` fora do `PATH`)*.
  - [x] Arquivo `.env.example` disponível.
  - [x] `README.md` com instruções de execução.
- **Fora do escopo**: autenticação, cadastro de usuários, algoritmo de matching.

### ATL-002 — Estrutura base da API REST e segurança
- **Prioridade**: P0
- **Status**: Implementada (testes CLI aprovados; execução via PHPUnit pendente de instalação)
- **Dependências**: ATL-001
- **Escopo**: padronização de respostas JSON/erros, configuração segura de sessões PHP, proteção CSRF, utilitários de validação e estrutura base de rotas autenticadas/públicas (incluindo autorização por papel: profissional, empresa e administração).
- **Critérios de aceitação**:
  - [x] Cookies de sessão configurados com flags seguras (`HttpOnly`, `SameSite`, `Secure` em HTTPS) em `backend/support/Session.php`.
  - [x] Geração e validação de token CSRF para operações de escrita em `backend/support/Csrf.php` e rota `GET /api/csrf`.
  - [x] Formato consistente de resposta de erro sem expor detalhes internos em produção (`backend/support/Response.php` e handler global em `backend/api/index.php`).
  - [x] Validador base reutilizável nos services/controllers (`backend/support/Validator.php`).
  - [~] Testes automatizados das funções base (`backend/tests/SupportTest.php` criado; validações unitárias executadas e aprovadas via PHP CLI; execução via PHPUnit pendente de instalação de Composer/vendor).

### ATL-003 — Evolução do schema do banco de dados
- **Prioridade**: P0
- **Status**: Implementada em arquivos SQL (validação real no MySQL pendente de ambiente)
- **Dependências**: ATL-001
- **Escopo**: evoluir `database/schema.sql` (sem operações destrutivas) e criar `database/migrations/001_mvp_evolution.sql` para contemplar telefone/recuperação, papel administrativo para verificação de vagas, dados ampliados do perfil profissional (incluindo `professional_work_locations`), dimensões independentes de `jobs` (`origin`, `verification_status`, `status` + auditoria de verificação e campos de reivindicação futura), `interaction_history`, `contact_consents` e `contact_consent_history`.
- **Critérios de aceitação**:
  - [x] `users` contempla telefone de recuperação e existe estrutura `account_recovery_tokens` com hash e expiração.
  - [x] Suporte ao papel administrativo (`admin`) para verificação de oportunidades (sem credenciais/seeds administrativos).
  - [x] `professionals` e tabelas auxiliares contemplam todos os campos aprovados do cadastro profissional, múltiplas modalidades (`accepts_remote`, `accepts_hybrid`, `accepts_onsite`) e `professional_work_locations`.
  - [x] `jobs` separa `origin`, `verification_status` e `status`, permite `company_id NULL`, suporta `city`/`state`/`country_restriction` e prepara campos para reivindicação futura.
  - [x] `interactions` mantém uma interação atual por profissional/vaga, `suppressed_until` e histórico em `interaction_history`.
  - [x] Consentimento de contato separado por profissional, oportunidade e tipo (`email`/`phone`) em `contact_consents` e `contact_consent_history`.
  - [ ] Script validado no MySQL com importação limpa e seed de competências *(pendente de ambiente com MySQL/pdo_mysql)*.

---

## Marco 2 — Identidade e Perfis (P0)

### ATL-004 — Autenticação e recuperação de conta
- **Prioridade**: P0
- **Status**: Implementada no backend (testes integrados com MySQL e envio SMTP pendentes)
- **Dependências**: ATL-002, ATL-003
- **Critérios de aceitação**:
  - [x] Cadastro cria conta profissional (1:1) ou empresarial (1:1) com `password_hash`, exigindo aceite de termos e política de privacidade (`AuthService::register`).
  - [x] Login valida senha com `password_verify` e inicia sessão segura com `Session::regenerate()`.
  - [x] Logout invalida a sessão no servidor.
  - [x] Fluxo de recuperação de conta conforme política registrada (token com hash `sha256`, expiração de 30 min, uso único, invalidação do anterior, resposta neutra). *(Envio real de e-mail pendente de configuração SMTP.)*
  - [x] Nenhum endpoint público permite criar conta com papel `admin`.
  - [x] Proteção CSRF ativa em todos os endpoints de escrita.

### ATL-005 — Perfil profissional e visibilidade
- **Prioridade**: P0
- **Status**: Implementada no backend (interface frontend e testes integrados com MySQL pendentes)
- **Dependências**: ATL-004
- **Critérios de aceitação**:
  - [x] Edição gradual do perfil único da profissional (`ProfessionalService`), retornando `recommendation_readiness` com lista clara do que falta.
  - [x] Obrigatórios para recomendações: área de interesse, competências, nível de experiência e modalidade desejada (+ `work_locations` quando aceitar híbrida ou presencial).
  - [x] Opcionais suportados na API: telefone, foto, biografia, localização, portfólio, links profissionais (`is_public`). *(Sub-rotas para formação, projetos, certificações, experiências, extracurriculares e idiomas ficam para iteração seguinte.)*
  - [x] Controle de visibilidade (`PATCH /api/professional/visibility`) validado no servidor.
  - [x] Manter o perfil privado não bloqueia recomendações.

### ATL-006 — Perfil empresarial único
- **Prioridade**: P0
- **Status**: Implementada no backend (interface frontend e testes integrados com MySQL pendentes)
- **Dependências**: ATL-004
- **Critérios de aceitação**:
  - [x] Cada conta empresarial acessa e edita apenas seu próprio perfil de empresa (1:1) via `GET/PUT /api/company/profile`.
  - [x] Validação de permissão no servidor (`Authorization::requireRole(['company'])`) impede acesso cruzado entre empresas.

---

## Marco 3 — Oportunidades e Interações (P0)

### ATL-007 — Gestão e verificação de oportunidades
- **Prioridade**: P0
- **Status**: A fazer *(recomendação registrada: incluir interface administrativa mínima no MVP)*
- **Dependências**: ATL-003, ATL-006
- **Critérios de aceitação**:
  - [ ] Cadastro, edição e encerramento de oportunidades pela empresa dona da vaga.
  - [ ] Campos independentes de origem (`company`/`external`), verificação (`unverified`/`verified`/`rejected`) e situação (`active`/`closed`).
  - [ ] Interface administrativa mínima para listar não verificadas, consultar dados/origem, marcar como `Verificada`/`Rejeitada` e listar analisadas.
  - [ ] Papel `admin` verificado no backend em todas as operações administrativas (sem credenciais em arquivos versionados/seeds fictícios).
  - [ ] Suporte a oportunidades externas sem `company_id`.
  - [ ] Classificação de competências da vaga como `obrigatórias` ou `desejáveis`.

### ATL-008 — Interações da profissional com oportunidades
- **Prioridade**: P0
- **Status**: A fazer *(recomendação registrada: supressão de `Agora não` por 30 dias; e-mail e telefone somente com autorização explícita)*
- **Dependências**: ATL-005, ATL-007
- **Critérios de aceitação**:
  - [ ] Registro e atualização de `Tenho interesse`, `Agora não` e `Não tenho interesse` (apenas 1 estado atual por profissional/vaga).
  - [ ] Histórico completo salvo em `interaction_history` a cada mudança, respeitando sempre o estado atual.
  - [ ] Aviso transparente exibindo quais dados serão compartilhados antes de confirmar `Tenho interesse` (e-mail/telefone apenas com autorização explícita).
  - [ ] Supressão de `Agora não` conforme prazo aprovado (sugerido: 30 dias).

---

## Marco 4 — Matching e Visão de Talentos (P0)

### ATL-009 — Matching explicável (compatibilidade e preferência)
- **Prioridade**: P0
- **Status**: A fazer (pesos iniciais aprovados; pendente agrupamento explícito entre Compatibilidade e Preferência e escalas de proficiência/experiência)
- **Dependências**: ATL-005, ATL-007, ATL-008
- **Critérios de aceitação**:
  - [ ] Utiliza os pesos iniciais aprovados (35% obrigatórias, 15% desejáveis, 15% área, 15% proficiência, 10% experiência, 10% modalidade) de forma parametrizável.
  - [ ] Calcula e retorna separadamente **Compatibilidade** e **Preferência**.
  - [ ] Exibe os critérios que contribuíram para cada indicador.
  - [ ] Recomenda apenas oportunidades com situação `Ativa` e verificação `Verificada`.
  - [ ] Ausência de competência obrigatória reduz a pontuação sem eliminar automaticamente a vaga.
  - [ ] Localização é aplicada como restrição de elegibilidade quando necessário, e não como penalização genérica.
  - [ ] Respeita restrições explícitas (ex.: remoto exclusivo) e histórico de interações.
  - [ ] Frontend consome a API real (sem dados mockados permanentes).

### ATL-010 — Visualização de talentos compatíveis pela empresa
- **Prioridade**: P0
- **Status**: A fazer (pendência **[Pendente]**: lista exata de campos exibidos sem interesse prévio vs. com interesse)
- **Dependências**: ATL-006, ATL-007, ATL-008, ATL-009
- **Critérios de aceitação**:
  - [ ] Empresa visualiza **todos** os talentos compatíveis com suas **próprias** oportunidades que ativaram a visibilidade do perfil (`visible_to_companies = true`), independentemente de interesse prévio.
  - [ ] Demonstração de interesse permanece sinalizada como uma interação distinta.
  - [ ] Perfis privados não são expostos.
  - [ ] Autorização validada integralmente no servidor.

---

## Evoluções posteriores (P1 / P2 — fora do MVP)

### ATL-101 — Seção "Fora do radar"
- **Prioridade**: P1
- **Dependências**: ATL-009
- **Escopo**: exibir oportunidades compatíveis que não correspondam integralmente às preferências declaradas, respeitando restrições explícitas e histórico de interações.

### ATL-102 — Busca avançada no banco de talentos
- **Prioridade**: P2
- **Dependências**: ATL-010
- **Escopo**: filtros avançados para empresas pesquisarem talentos visíveis além das próprias vagas.

### ATL-103 — Reivindicação e vinculação de oportunidades externas
- **Prioridade**: P2
- **Dependências**: ATL-007
- **Escopo**: fluxo para empresas cadastradas reivindicarem e vincularem oportunidades originalmente externas usando os campos preparados em `jobs`.

### ATL-104 — Lina (agregação e recomendações avançadas)
- **Prioridade**: P2
- **Dependências**: ATL-007, ATL-009
- **Escopo**: agregação de oportunidades externas e evolução dos algoritmos de recomendação.
