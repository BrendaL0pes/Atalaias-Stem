# Progresso da Atalaia

## Marco atual

M2 — Identidade e Perfis *(backend e interfaces implementados; validação integrada com MySQL e envio SMTP pendentes)*

## Status

- [~] ATL-001 — Estruturação do projeto *(parcialmente concluída / em validação: conexão real MySQL ainda não testada)*
- [x] ATL-002 — Estrutura base da API REST e segurança *(implementada; validações CLI aprovadas; PHPUnit pendente de instalação)*
- [~] ATL-003 — Evolução do schema do banco de dados *(arquivos SQL e migração não destrutiva implementados; importação real no MySQL pendente de ambiente)*
- [~] ATL-004 — Autenticação e recuperação de conta *(backend e interface implementados; envio SMTP e testes MySQL pendentes)*
- [~] ATL-005 — Perfil profissional e visibilidade *(backend e interface implementados; testes MySQL pendentes)*
- [~] ATL-006 — Perfil empresarial único *(backend e interface implementados; testes MySQL pendentes)*

## Decisões aprovadas consolidadas na documentação

1. **Visibilidade dos profissionais**: empresas visualizam todos os talentos compatíveis com suas próprias vagas que tenham ativado a visibilidade do perfil, sem necessidade de interesse prévio; `Tenho interesse` permanece como interação distinta.
2. **Verificação de oportunidades**: responsabilidade da administração da Atalaia; apenas oportunidades `Verificadas` aparecem nas recomendações do MVP (`Não verificadas` aguardam análise e `Rejeitadas` nunca são recomendadas).
3. **Matching**: pesos iniciais aprovados (35% obrigatórias, 15% desejáveis, 15% área, 15% proficiência, 10% experiência, 10% modalidade = 100%) sujeitos a ajuste nos testes; Compatibilidade e Preferência separados; localização como restrição de elegibilidade quando necessário.
4. **Identidade visual**: Paleta B completa registrada (`#C5979D`, `#4B8F8C`, `#484D6D`, `#2C365E`, `#2B193D`) + magenta `#B64FFB` complementar; tokens semânticos propostos (sujeitos a validação de contraste/acessibilidade); tipografia `Space Grotesk` (títulos) e `Inter` (textos/interface), ainda não configuradas no frontend.

### ATL-002 — Estrutura base da API REST e segurança
- Classes base em `backend/support/`: `Response`, `Request`, `Session`, `Csrf`, `Authorization` (`professional`, `company`, `admin`) e `Validator`.
- Registrado namespace `Atalaia\Support\` em `backend/bootstrap.php` e `backend/composer.json`.
- `backend/controllers/CsrfController.php` e rota `GET /api/csrf` adicionados; `HealthController` atualizado para usar `Response::json()`.
- `backend/api/index.php` atualizado com `Referrer-Policy`, tratamento global de exceções (sem expor detalhes internos em produção) e roteamento padronizado.
- `frontend/src/services/api.ts` atualizado com `ApiError`, `fetchCsrfToken()` e `apiRequest<T>()` (envia `credentials: 'include'` e `X-CSRF-Token` em métodos de escrita).
- `backend/tests/SupportTest.php` criado para PHPUnit.

### ATL-003 — Evolução do schema do banco de dados
- `database/schema.sql` atualizado para novas instalações (sem credenciais administrativas e com `INSERT IGNORE` no seed de `skills`).
- `database/migrations/001_mvp_evolution.sql` criado para migração não destrutiva (sem `DROP`/`TRUNCATE`/`DELETE`).
- Contempla: `account_recovery_tokens`, papel `admin`, `terms_accepted_at`/`privacy_accepted_at`, `accepts_remote`/`accepts_hybrid`/`accepts_onsite`, `professional_work_locations`, tabelas complementares do perfil profissional, `jobs` (`origin`, `verification_status`, `verified_by`/`verified_at`, `city`/`state`/`country_restriction`, campos de reivindicação futura), `interaction_history`, `contact_consents` e `contact_consent_history`.
- **Pendência**: executar a importação em um servidor MySQL real quando o ambiente estiver disponível.

### Marco 2 — ATL-004, ATL-005 e ATL-006 (backend)
- Repositories: `UserRepository`, `ProfessionalRepository`, `CompanyRepository` (PDO com prepared statements).
- Services: `AuthService` (cadastro sem `admin`, login/logout com regeneração de sessão, recuperação por hash com expiração de 30 min e resposta neutra), `ProfessionalService` (perfil gradual + `recommendation_readiness` + visibilidade) e `CompanyService` (1:1).
- Controllers: `AuthController`, `ProfessionalController`, `CompanyController` + `HttpException` em `backend/support/`.
- Rotas registradas em `backend/api/index.php` (`/api/auth/*`, `/api/professional/*`, `/api/company/*`) com proteção CSRF e falha segura `503` quando MySQL não estiver disponível.
- `backend/tests/ProfessionalReadinessTest.php` criado.

## Issues parcialmente concluídas

### ATL-001 — Estruturação do projeto
- Estrutura modular do backend organizada em `controllers/`, `services/`, `repositories/`, `config/` e `api/`.
- Endpoint de health check implementado em `backend/api/index.php` (`/api/health`, `/health`, `/`), utilizando `HealthController`, `HealthService` e `HealthRepository`.
- Resposta 404 padronizada em JSON e cabeçalhos básicos de segurança (`X-Content-Type-Options`, `X-Frame-Options`, CORS opcional via `.env`).
- Arquivo `.env.example` criado e carregador `backend/config/env.php` implementado sem dependências externas.
- `backend/config/database.php.example` atualizado para variáveis de ambiente via `env()` e opções seguras de PDO (`ERRMODE_EXCEPTION`, `DEFAULT_FETCH_MODE => FETCH_ASSOC`, `EMULATE_PREPARES => false`).
- `backend/bootstrap.php` e `backend/composer.json` adicionados com autoload PSR-4 e fallback nativo.
- `backend/api/.htaccess` adicionado para reescrita de rotas na HostGator (Apache).
- `frontend/index.html` ajustado para `lang="pt-BR"` e título `Atalaia STEM`.
- `frontend/src/services/api.ts` criado com tipagem e função `fetchHealth()`.
- `README.md` atualizado com instruções de execução, build/lint e deploy na HostGator.
- **Pendência para encerrar 100% da ATL-001**: executar teste real de conexão PDO com MySQL (`database.connected: true` em `/api/health` e `backend/api/db_teste.php`).

## Issues bloqueadas / pendências

### Pendências de aprovação final (antes da implementação correspondente)
- **Matching (`docs/06` / `ATL-009`)**: aprovar a proposta de agrupamento **Compatibilidade (75%) vs. Preferência (25%)**, exibição em dois indicadores independentes e escalas ordinais de `proficiency_level` (1–5) e `experience_level` (1–4).
- **Design System (`docs/05`)**: definir e validar contraste/acessibilidade dos tokens de texto, bordas, sucesso, alerta e erro sobre a Paleta B + `#B64FFB`.
- **Recomendações registradas aguardando confirmação final para codificação**: política de recuperação por e-mail (`ATL-004`), obrigatoriedade gradual de campos (`ATL-005`), interface administrativa mínima (`ATL-007`), matriz de privacidade/compartilhamento e supressão de 30 dias em `Agora não` (`ATL-008` / `ATL-010`).

### Sequência recomendada para o ambiente local (sem instalação automática nesta etapa)
1. Habilitar `pdo_mysql` em `C:\Users\ResTIC16\AppData\Local\Programs\PHP\php.ini`.
2. Confirmar a conexão real com MySQL (`backend/api/db_teste.php` e `GET /api/health`).
3. Instalar Composer e PHPUnit.
4. Configurar Vitest no frontend.
5. Configurar `shadcn/ui` conforme a estrutura atual do frontend.
6. Executar os testes e registrar os resultados reais da `ATL-001` antes de marcá-la como concluída.

### Bloqueios de ambiente atuais
- **PHP/MySQL**: `pdo_mysql` ausente no PHP CLI local (`php -m` lista `PDO`, `mysqlnd` e `json`, sem `pdo_mysql`).
- **Ferramentas ausentes no `PATH`**: `composer` e `mysql` não foram encontrados.
- **Dependências de teste e UI ausentes**: `backend/vendor/` (PHPUnit), `frontend/node_modules/vitest` (Vitest) e `shadcn/ui` não estão instalados.
- **Servidor HTTP local no sandbox**: `php -S 127.0.0.1:8011` com `Invoke-WebRequest` não conectou no sandbox; o roteamento foi verificado diretamente via PHP CLI.

## Decisões técnicas registradas

- Preservada a assinatura global `db(): PDO` em `backend/config/database.php.example` para manter compatibilidade com `backend/api/db_teste.php` e o `backend/config/database.php` local (gitignored, não alterado).
- Criado autoload PSR-4 nativo como fallback em `backend/bootstrap.php`, pois o Composer não está instalado no ambiente local.
- Em `backend/config/env.php`, removida a checagem `is_readable()` após o teste em Windows retornar `false` incorretamente mesmo com leitura funcional via `@file()`.
- O endpoint `GET /api/health` não expõe mensagens internas de exceção, credenciais ou stack trace; retorna `status: "ok"` quando o banco conecta e `status: "degraded"` com `database.connected: false` quando indisponível.

## Testes executados

- `npm --prefix atalaias/frontend run build`: **aprovado** (`tsc -b && vite build`, build gerado em 750ms).
- `npm --prefix atalaias/frontend run lint`: **aprovado** (`oxlint`, 0 erros, 1 aviso pré-existente em `src/components/JobDetail.tsx`).
- `php -l` em todos os arquivos PHP do backend (exceto `database.php` local): **aprovado** (0 erros de sintaxe).
- Teste de roteamento via PHP CLI (`backend/api/index.php`):
  - `GET /api/health`: retornou JSON estruturado (`status: "degraded"`, `service: "atalaia-api"`, `database.configured: true`, `database.connected: false`).
  - `GET /api/nao-existe`: retornou HTTP 404 com `{"status":"error","message":"Rota não encontrada."}`.
- Teste de `backend/config/env.php` com `.env.example`: **aprovado** após remover `is_readable()` (`APP_NAME=Atalaia DB_PORT=3306 DB_CHARSET=utf8mb4`, `php -l` sem erros).
- **ATL-002 (execução mais recente)**:
  - `php -l` em todos os 15 arquivos PHP do backend (exceto `database.php` local): **aprovado** (0 erros).
  - Verificações unitárias CLI (`Validator` e `Csrf`): **aprovado** (`ALL SUPPORT CHECKS PASSED`).
  - Rotas via PHP CLI: `GET /api/csrf` (token JSON), `GET /api/health` (`degraded`, `database.connected: false`) e `GET /api/nao-existe` (erro JSON): **aprovadas**.
  - `npm --prefix atalaias/frontend run build`: **aprovado** (`tsc -b && vite build`, 428ms).
  - `npm --prefix atalaias/frontend run lint`: **aprovado** (`oxlint`, 0 erros, 1 aviso pré-existente em `src/components/JobDetail.tsx`).
- **Marco 2 — ATL-004/005/006 (execução mais recente)**:
  - `php -l` em todos os 26 arquivos PHP do backend (exceto `database.php` local): **aprovado** (0 erros).
  - Verificações unitárias CLI de `ProfessionalService::evaluateRecommendationReadiness`: **aprovado** (`ALL READINESS CHECKS PASSED`).
  - Rota `POST /api/auth/login` sem driver MySQL: retornou JSON genérico de indisponibilidade (`503`), sem vazar detalhes internos.
  - Interfaces frontend de autenticação, recuperação, perfil profissional e perfil empresarial implementadas.
  - `npm --prefix atalaias/frontend run build`: **aprovado** após restaurar `class-variance-authority`, `clsx` e `tailwind-merge`.
  - `npm --prefix atalaias/frontend run lint`: **aprovado** (1 aviso preexistente em `src/components/JobDetail.tsx`).
- `php -S` com `Invoke-WebRequest`: **não concluído** no sandbox local.
- `PHPUnit` / `Vitest`: **não executados** (não instalados).
- Conexão real MySQL (`backend/api/db_teste.php` e `database.connected: true`): **não executada** (`pdo_mysql` ausente no PHP CLI local).

## Próxima tarefa

Aguardar revisão da documentação consolidada (`docs/01` a `docs/08`) e autorização explícita para iniciar `ATL-002` e `ATL-003`.
