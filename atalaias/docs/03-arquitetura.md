# Arquitetura — Atalaia STEM

> Legenda: **[Aprovado]** | **[Sugestão técnica]** | **[Pendente]**

## 1. Visão geral

**[Aprovado — AGENTS.md]** A Atalaia é um **monólito modular**, compatível com hospedagem compartilhada HostGator:

- **Frontend**: React + TypeScript + Vite + Tailwind CSS + shadcn/ui (build estático em `frontend/dist/`).
- **Backend**: PHP (API REST), PDO, sessões PHP e Composer.
- **Banco de dados**: MySQL.
- **Testes**: PHPUnit (backend) e Vitest (frontend).

Não há microserviços, não há acesso direto do frontend ao banco e não há runtime Node.js em produção.

## 2. Estado atual da implementação (ATL-001)

Preservado na base atual do repositório:

```text
atalaias/
├── .env.example
├── database/
│   └── schema.sql
├── docs/
├── backend/
│   ├── bootstrap.php              # .env + autoload PSR-4 (Composer ou fallback nativo)
│   ├── composer.json
│   ├── api/
│   │   ├── index.php              # Front controller REST (/api/health, 404 JSON, headers)
│   │   ├── .htaccess              # Rewrite Apache para HostGator
│   │   └── db_teste.php           # Diagnóstico simples de conexão PDO
│   ├── config/
│   │   ├── .htaccess              # Require all denied
│   │   ├── env.php                # Leitor .env sem dependências externas
│   │   ├── database.php.example   # Fábrica db(): PDO via env()
│   │   └── database.php           # Local/gitignored (não versionado)
│   ├── controllers/
│   │   └── HealthController.php
│   ├── services/
│   │   └── HealthService.php
│   └── repositories/
│       └── HealthRepository.php
└── frontend/
    ├── index.html                 # lang="pt-BR"
    ├── vite.config.ts             # Proxy /api -> http://localhost:8000
    └── src/
        ├── App.tsx                # Protótipo inicial com dados mockados
        ├── index.css              # Tema Tailwind v4 com tokens de cor
        ├── components/JobDetail.tsx
        ├── services/api.ts        # fetchHealth()
        ├── services/jobs.ts       # Dados mockados temporários
        └── types/job.ts
```

> Situação da validação **[Pendente]**: a estrutura inicial e os arquivos de infraestrutura foram criados, mas a conexão real com MySQL ainda precisa ser validada em ambiente com `pdo_mysql` disponível. O `ATL-001` não deve ser considerado concluído até essa validação e a execução dos testes correspondentes.

## 3. Separação de responsabilidades

**[Aprovado — AGENTS.md]**
- **Controllers**: recebem a requisição HTTP, leem entrada/sessão, acionam serviços e devolvem resposta JSON + status HTTP. Sem regras de negócio.
- **Services**: regras de negócio, fluxos de domínio, autorização de negócio e cálculo de matching.
- **Repositories**: consultas SQL parametrizadas via PDO.
- **Validações**: sanitização e validação de payloads no servidor.
- **Entidades / Modelos de domínio**: estruturas tipadas de domínio (quando necessário, evitando abstrações excessivas).

## 4. Módulos previstos

**[Sugestão técnica]** Organização modular alinhada aos requisitos aprovados:
- `Health` (existente — `ATL-001`)
- `Auth` (cadastro, login, logout, sessão, CSRF, recuperação de conta)
- `Professionals` (perfil profissional, dados complementares, visibilidade)
- `Companies` (perfil empresarial único)
- `Skills` (catálogo de competências)
- `Jobs` (oportunidades, origem, verificação pela administração, situação, competências obrigatórias/desejáveis)
- `Interactions` (estado atual, histórico e coordenação do consentimento de compartilhamento de contatos por oportunidade)
- `ContactConsent` *(serviço interno, sem exigir módulo independente)* (registro, consulta e histórico das autorizações independentes para compartilhamento de e-mail e telefone, contemplando profissional, oportunidade, tipo de contato, decisão, data e versão do aviso apresentado)
- `Matching` (aplicação dos filtros de elegibilidade por histórico de interações, modalidades aceitas e localização quando aplicável; cálculo explicável e separado de compatibilidade e preferência somente após a elegibilidade)

## 5. Segurança e sessões

**[Aprovado — AGENTS.md]**
- Senhas com `password_hash()` e verificação com `password_verify()`.
- Prepared statements obrigatórios via PDO (`ATTR_EMULATE_PREPARES => false`).
- Proteção CSRF para operações de escrita autenticadas.
- Cookies de sessão com flags seguras (`HttpOnly`, `SameSite`, `Secure` em HTTPS).
- Validação de permissão no servidor (ex.: empresa só acessa talentos visíveis compatíveis com suas próprias vagas; profissional só edita o próprio perfil; apenas papel `admin` validado no backend pode executar operações administrativas de verificação de oportunidades).
- Não permitir cadastro público com papel `admin` e nunca versionar credenciais administrativas ou incluí-las em seeds fictícios.
- Não expor stack traces, credenciais ou mensagens internas de banco em produção.

**[Aprovado] Recuperação de conta**
- Tokens aleatórios de uso único, com armazenamento apenas do hash.
- Expiração de 30 minutos.
- Nova solicitação invalida o token anterior.
- Token invalidado após utilização.

**[Pendente]**
- **Sessões**: definir política de expiração por inatividade e duração máxima da sessão (durante a implementação de autenticação).
- **Formato de erros e paginação**: decisão técnica, conforme os endpoints necessários.
- **Logs seguros**: definir antes da implantação em produção na HostGator.

## 6. Integração com evoluções futuras

**[Sugestão técnica]**
- A importação de vagas externas e a **Lina** deverão utilizar a mesma camada de serviços/repositórios de `Jobs`, preservando `origin`, `verification_status` e `status`.
- A reivindicação de vagas externas por empresas poderá ser adicionada como módulo/fluxo próprio sem reestruturar `jobs`.
