# Design System — Atalaia STEM

> Legenda: **[Aprovado]** | **[Sugestão técnica]** | **[Pendente]**

## 1. Paleta B (aprovada)

**[Aprovado]** Paleta B como identidade visual principal, utilizando o magenta `#B64FFB` como cor complementar:

| Nome | Hexadecimal | Uso sugerido |
| --- | --- | --- |
| Dusty rose | `#C5979D` | Elementos decorativos e destaques suaves |
| Teal | `#4B8F8C` | Ações positivas e elementos de interação |
| Slate indigo | `#484D6D` | Superfícies secundárias |
| Deep blue | `#2C365E` | Navegação e superfícies principais |
| Dark plum | `#2B193D` | Fundo escuro e identidade principal |
| Magenta | `#B64FFB` | Destaques especiais e elementos de ênfase |

## 2. Tokens semânticos (primeira proposta)

**[Sugestão técnica — validar contraste/acessibilidade antes de aplicar]**

| Token | Cor |
| --- | --- |
| `--color-background` | `#2B193D` |
| `--color-surface` | `#2C365E` |
| `--color-surface-secondary` | `#484D6D` |
| `--color-primary` | `#4B8F8C` |
| `--color-secondary` | `#C5979D` |
| `--color-accent` | `#B64FFB` |

**[Pendente]** Definir tokens de **texto**, **bordas**, **sucesso**, **alerta** e **erro** com verificação prévia de contraste e acessibilidade (não apenas estética).

### Estado atual do código (`frontend/src/index.css`)

Os tokens abaixo pertencem ao protótipo inicial e ainda não foram substituídos pela Paleta B (nenhuma alteração visual aplicada nesta etapa documental):

- `--color-papel: #EDEDE8`
- `--color-gelo: #C5F9FC`
- `--color-azul: #5320C0`
- `--color-vinho: #4F032E`
- `--color-noite: #1D0C13`

## 3. Tipografia

- **[Aprovado — condicionado à conferência do frontend]**
  - **Space Grotesk**: títulos.
  - **Inter**: textos corridos e elementos de interface.
- **[Conferência do frontend realizada]**
  - `frontend/index.html`, `frontend/src/index.css` e `frontend/package.json` atualmente **não** carregam `Inter` nem `Space Grotesk`.
  - **[Sugestão técnica]** Instalar/configurar `Inter` e `Space Grotesk` (Google Fonts ou `@fontsource/*`) ao iniciar a implementação visual.

## 4. Diretrizes de experiência e acessibilidade

**[Aprovado — AGENTS.md e decisões de produto]**
- Toda a interface em **português brasileiro**, responsiva e acessível.
- Estados de carregamento, estados vazios e mensagens de erro compreensíveis.
- **Visibilidade do perfil**: controle fácil de encontrar, alterar e compreender; deixar claro que perfil privado **não** impede recomendações e que perfil visível permite visualização por empresas em vagas compatíveis mesmo sem interesse prévio.
- **Transparência no `Tenho interesse`**: exibir claramente quais dados serão compartilhados e que e-mail/telefone só são compartilhados com autorização explícita.
- **Matching explicável**: apresentar **Compatibilidade** e **Aderência às preferências** como indicadores independentes (sem somar em uma única porcentagem).
- **Ausência de competência obrigatória**: apresentar como ponto a desenvolver, sem linguagem punitiva ou eliminação automática da vaga.
- **Status independentes da oportunidade**: diferenciar origem, verificação e situação.

## 5. Componentes e `shadcn/ui`

- **[Aprovado — AGENTS.md]** Stack prevê uso de `shadcn/ui` sobre Tailwind CSS.
- **[Conferência do estado atual]** `shadcn/ui` ainda **não** está instalado/configurado em `frontend/`.
