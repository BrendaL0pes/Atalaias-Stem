# Regras de Matching — Atalaia STEM

> Legenda: **[Aprovado]** | **[Sugestão técnica]** | **[Pendente]**

## 1. Separação conceitual obrigatória

**[Aprovado]** O motor de recomendação deve manter **Compatibilidade** e **Preferência** como conceitos separados:

1. **Compatibilidade**: o quanto o perfil da profissional corresponde aos requisitos da oportunidade.
2. **Preferência**: o quanto a oportunidade corresponde aos interesses e preferências declaradas pela profissional.

## 2. Parâmetros iniciais de pesos aprovados

**[Aprovado — ponto de partida sujeito a ajustes nos testes]**

| Critério | Peso |
| --- | ---: |
| Competências obrigatórias | 35% |
| Competências desejáveis | 15% |
| Área de atuação/interesse | 15% |
| Proficiência nas competências | 15% |
| Nível de experiência | 10% |
| Modalidade de trabalho | 10% |
| **Total** | **100%** |

> Esses pesos são **parâmetros iniciais** para implementação e testes. Deverão ser parametrizados (não chumbados de forma rígida) para permitir avaliação e ajustes.

## 3. Proposta de separação entre Compatibilidade e Preferência

**[Pendente — proposta submetida para aprovação antes de virar regra definitiva]**

Agrupar os 6 critérios já aprovados em duas dimensões independentes, **sem somar as duas em uma única porcentagem na interface**:

### Compatibilidade — 75% (aderência do perfil aos requisitos da oportunidade)
| Critério | Peso |
| --- | ---: |
| Competências obrigatórias | 35% |
| Competências desejáveis | 15% |
| Proficiência nas competências | 15% |
| Nível de experiência | 10% |

### Preferência — 25% (aderência da oportunidade ao que a profissional procura)
| Critério | Peso |
| --- | ---: |
| Área de atuação/interesse | 15% |
| Modalidade de trabalho | 10% |

- **Exibição proposta na interface**: dois indicadores independentes — ex.: **Compatibilidade: 85%** e **Aderência às preferências: Alta / Média / Baixa** (ou percentual próprio quando a escala estiver definida).
- **Ordenação proposta**: priorizar compatibilidade e usar preferência como critério secundário.

### Escalas ordinais sugeridas **[Pendente de aprovação]**

`proficiency_level` (domínio de uma competência específica):
| Valor | Nível |
| ---: | --- |
| 1 | Iniciante |
| 2 | Básico |
| 3 | Intermediário |
| 4 | Avançado |
| 5 | Especialista |

`experience_level` (estágio profissional):
| Valor | Nível |
| ---: | --- |
| 1 | Estágio |
| 2 | Júnior |
| 3 | Pleno |
| 4 | Sênior |

> Uma profissional pode, por exemplo, estar no nível Júnior e possuir proficiência Avançada em Java. São dimensões distintas e não devem ser confundidas.

## 4. Princípios aprovados

- **[Aprovado]** **Explicabilidade**: toda recomendação deve informar quais critérios contribuíram para o resultado.
- **[Aprovado]** **Não eliminação por falta de competência obrigatória**: a ausência de uma competência obrigatória **não** elimina automaticamente uma oportunidade; ela reduz a pontuação e deve ser sinalizada com clareza.
- **[Aprovado]** **Localização como elegibilidade**: a localização deve ser tratada como **restrição de elegibilidade** quando necessário, e **não** como penalização genérica na pontuação.
- **[Aprovado]** **Restrições explícitas obrigatórias**: restrições explícitas declaradas pela profissional (por exemplo, aceitar exclusivamente trabalho remoto) devem ser respeitadas como filtro obrigatório.
- **[Aprovado]** **Privacidade não bloqueia recomendações**: uma profissional com perfil privado continua recebendo recomendações normalmente.
- **[Aprovado]** **Histórico de interações**: o estado atual e o histórico (`Tenho interesse`, `Agora não`, `Não tenho interesse`) devem ser considerados para evitar recomendações inadequadas.
- **[Aprovado — evolução futura]** A seção **"Fora do radar"** poderá exibir oportunidades compatíveis que não atendam integralmente às preferências declaradas, mas **deve** continuar respeitando restrições explícitas e o histórico de interações.

## 5. Regras de elegibilidade (antes do cálculo)

**[Aprovado]**
- Situação da oportunidade: somente **`Ativa`** (`status = 'active'`).
- Verificação da oportunidade: somente **`Verificada`** (`verification_status = 'verified'`).
  - Oportunidades `Não verificadas` permanecem aguardando análise da administração da Atalaia.
  - Oportunidades `Rejeitadas` não podem ser recomendadas.
- Restrições explícitas da profissional (ex.: remoto exclusivo).
- Elegibilidade por localização quando aplicável (vaga presencial/híbrida incompatível com a restrição de localização).
- Histórico de interações (não reexibir como recomendação ativa o que foi marcado como `Não tenho interesse`).

**[Pendente]**
- Aprovar a proposta de agrupamento **Compatibilidade (75%) vs. Preferência (25%)** e as escalas ordinais de `proficiency_level` e `experience_level` acima.
- Confirmar a supressão recomendada de **30 dias** para oportunidades marcadas como `Agora não` (`not_now`).
- Definir o critério de corte mínimo para a futura seção **"Fora do radar"**.

## 6. Divergência observada no protótipo existente

- O arquivo `frontend/src/components/JobDetail.tsx` contém atualmente uma função provisória `score(job)` que atribui **3 pontos** para competência obrigatória e **1 ponto** para desejável, com dados fictícios em `frontend/src/services/jobs.ts`.
- Esse cálculo é apenas um protótipo anterior e será substituído pelo serviço real no backend durante a `ATL-009`.
