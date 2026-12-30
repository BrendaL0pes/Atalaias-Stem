
# AGENTS.md

## Projeto

Atalaias STEM. Contexto em docs/vision.md e escopo em docs/requirements.md.

## Stack

- Frontend: React, TypeScript, Vite, Tailwind, shadcn/ui
- Backend: PHP (API REST, JSON), PDO
- Banco: MySQL
- Hospedagem: HostGator compartilhada (sem Node.js no servidor)

## Estrutura

- frontend/  interface
- backend/   api, controllers, services, repositories
- database/  schema.sql
- docs/      documentação

## Regras do desafio

- A IA atua só na implementação: gerar, corrigir, otimizar, refatorar e testar código.
- Não propor ideia, conceito, solução ou funcionalidades novas.
- Implementar apenas o que está em docs/requirements.md. Na dúvida, perguntar.
- Explicar o código gerado, para que a autora consiga defendê-lo.

## Padrões de código

- Consultas sempre com prepared statements.
- Senhas com password_hash() e password_verify().
- Validar entradas e checar autorização no backend.
- Nunca versionar senhas ou credenciais (.env e config fora do Git).

## Fluxo de trabalho

- Uma tarefa pequena por vez.
- Testar antes de cada commit.
- Commits curtos e descritivos.

## Comandos

- cd frontend && npm run dev
- php -S localhost:8000 -t backend
- cd frontend && npm run build
