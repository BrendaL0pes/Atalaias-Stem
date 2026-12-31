# Atalaia STEM

Plataforma de oportunidades profissionais voltada para mulheres na área de STEM.

Aplicação organizada como monólito modular com frontend em React + TypeScript + Vite + Tailwind CSS e backend em PHP (API REST com PDO) + MySQL.

## Estrutura do projeto

- `frontend/`: interface web com React, TypeScript, Vite e Tailwind CSS.
- `backend/`: API REST em PHP organizada em:
  - `api/`: ponto de entrada (`index.php`), `.htaccess` para Apache/HostGator e `db_teste.php`.
  - `config/`: carregamento de `.env` (`env.php`), exemplo de conexão PDO (`database.php.example`) e proteção `.htaccess`.
  - `controllers/`: camada HTTP.
  - `services/`: regras de negócio.
  - `repositories/`: acesso a dados via PDO.
  - `bootstrap.php`: inicialização do autoload (Composer ou fallback PSR-4 nativo) e variáveis de ambiente.
  - `composer.json`: dependências e autoload PSR-4.
- `database/schema.sql`: estrutura inicial do banco MySQL e dados iniciais de `skills`.
- `docs/`: documentação de produto, requisitos, arquitetura, backlog e progresso.

## Pré-requisitos

- PHP >= 8.1 com extensões `pdo`, `pdo_mysql` e `json`.
- MySQL (ou MariaDB compatível).
- Node.js e npm (para desenvolvimento e build do frontend).
- Composer (opcional localmente; recomendado para instalar `phpunit` e gerar `vendor/autoload.php`).

## Configuração de ambiente

1. Copie `.env.example` para `.env` na raiz de `atalaias/`:

```bash
cp .env.example .env
```

2. Preencha as variáveis `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` e `DB_PASS` no `.env`.
3. Se preferir configurar via arquivo PHP (como na HostGator), copie `backend/config/database.php.example` para `backend/config/database.php`.

> Nunca versione `.env` ou `backend/config/database.php` com credenciais reais.

## Banco de dados

Importe `database/schema.sql` no MySQL (via CLI ou phpMyAdmin com o banco já selecionado).

## Como executar localmente

### 1. Backend (API PHP)

Na pasta `atalaias/`:

```bash
php -S localhost:8000 -t backend/api
```

Endpoint de health check:

- `GET http://localhost:8000/api/health` (também disponível em `/health` e `/`).

### 2. Frontend (React + Vite)

Em outro terminal, na pasta `atalaias/frontend/`:

```bash
npm install
npm run dev
```

O Vite faz proxy de `/api` para `http://localhost:8000` (configurado em `frontend/vite.config.ts`).

## Build e verificação

Frontend (`atalaias/frontend/`):

```bash
npm run build
npm run lint
```

Backend (`atalaias/`):

```bash
composer test   # quando Composer e PHPUnit estiverem instalados
```

## Deploy (HostGator compartilhada)

- Envie o conteúdo de `frontend/dist/` após executar `npm run build`.
- Envie a pasta `backend/` preservando `backend/config/.htaccess` (`Require all denied`) e `backend/api/.htaccess` (`mod_rewrite`).
- Configure `backend/config/database.php` ou `.env` diretamente no servidor com as credenciais do banco MySQL.
