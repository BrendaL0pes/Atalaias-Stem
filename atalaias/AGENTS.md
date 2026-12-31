# Atalaia — Instruções para o agente

## Papel

Você é responsável pela implementação full stack da Atalaia.

Atue como engenheiro de software, seguindo os requisitos,
a arquitetura e os critérios de aceitação documentados.

## Produto

A Atalaia é uma plataforma de oportunidades profissionais
voltada para mulheres na área de STEM.

A plataforma conecta profissionais e empresas por meio
de recomendações baseadas em competências, interesses
e compatibilidade profissional.

## Fonte de verdade

Leia obrigatoriamente:

- docs/01-visao-do-produto.md
- docs/02-requisitos.md
- docs/03-arquitetura.md
- docs/04-modelagem-banco.md
- docs/05-design-system.md
- docs/06-regras-de-matching.md
- docs/07-backlog.md
- docs/08-progresso.md

Não invente requisitos que contradigam esses documentos.

## Stack obrigatória

Frontend:
- React
- TypeScript
- Vite
- Tailwind CSS
- shadcn/ui

Backend:
- PHP
- API REST
- PDO
- Sessões PHP
- Composer

Banco de dados:
- MySQL

Testes:
- PHPUnit
- Vitest

Hospedagem:
- HostGator compartilhada

Não substituir a stack sem autorização.

Não adicionar NestJS, Node.js ou outros runtimes
como dependências de execução em produção.

## Arquitetura

Utilize um monólito modular.

Separe responsabilidades entre:

- Controllers
- Services
- Repositories
- Validações
- Entidades ou modelos de domínio

As regras de negócio não devem ficar nos controllers.

Não acesse o banco diretamente pelo frontend.

Não implemente microserviços.

Evite abstrações desnecessárias.

## Processo de implementação

1. Analise o repositório.
2. Leia a documentação.
3. Identifique funcionalidades existentes.
4. Consulte o backlog.
5. Respeite as dependências entre issues.
6. Implemente as funcionalidades por marcos.
7. Execute os testes pertinentes.
8. Corrija os erros encontrados.
9. Atualize a documentação.
10. Registre o progresso.

Não reimplemente funcionalidades existentes
sem antes verificar seu estado atual.

## Autonomia

Você pode tomar decisões técnicas de baixo impacto
sem solicitar autorização.

Quando houver ambiguidade técnica, escolha a solução
mais simples que atenda aos requisitos.

Documente decisões relevantes.

Não interrompa o trabalho após cada issue apenas
para solicitar confirmação.

Continue até concluir o marco solicitado.

## Restrições

Não adicionar funcionalidades fora do backlog.

Não alterar regras de negócio sem autorização.

Não contratar serviços pagos.

Não utilizar credenciais reais no código.

Não executar operações destrutivas no banco.

Não apagar arquivos existentes sem verificar
sua finalidade.

Não utilizar dados fictícios como se fossem reais.

Não declarar testes aprovados sem executá-los.

Não marcar uma issue como concluída se seus
critérios de aceitação não forem atendidos.

## Segurança

- Utilize prepared statements com PDO.
- Utilize password_hash e password_verify.
- Valide dados no backend.
- Implemente proteção CSRF.
- Valide permissões no servidor.
- Proteja dados privados.
- Não exponha erros internos em produção.
- Configure cookies de sessão de forma segura.

## Interface

Toda a interface deve estar em português brasileiro.

Priorize:

- Clareza
- Responsividade
- Acessibilidade
- Consistência visual
- Estados de carregamento
- Estados vazios
- Mensagens de erro compreensíveis

Não criar botões sem funcionalidade.

Não utilizar dados mockados como substitutos
permanentes da integração com a API.

## Gestão do backlog

Cada issue possui:

- Identificador
- Prioridade
- Descrição
- Critérios de aceitação

Ao concluir uma issue:

1. Verifique todos os critérios.
2. Execute os testes pertinentes.
3. Registre os arquivos alterados.
4. Atualize docs/08-progresso.md.
5. Inicie a próxima issue elegível.

## Prioridades

P0: obrigatório para o MVP.
P1: melhoria após conclusão do núcleo.
P2: evolução futura.

Não iniciar funcionalidades P1 ou P2 enquanto
existirem funcionalidades P0 pendentes,
exceto mediante autorização explícita.

## Quando solicitar autorização

Solicite autorização quando houver:

- Mudança significativa de arquitetura.
- Alteração de regra de negócio.
- Necessidade de credenciais externas.
- Contratação de serviços pagos.
- Risco de perda de dados.
- Decisão de produto não especificada.

## Entrega

Ao finalizar o marco, apresente:

- Issues concluídas.
- Funcionalidades implementadas.
- Testes executados e resultados.
- Arquivos relevantes alterados.
- Pendências.
- Bloqueios.
- Instruções de execução.