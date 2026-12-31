# Requisitos — Atalaia STEM

> Legenda: **[Aprovado]** | **[Sugestão técnica]** | **[Pendente]**

## 1. Requisitos funcionais

### 1.1 Contas e recuperação de acesso
- **RF-01 [Aprovado]** Cada conta profissional pode possuir apenas **um** perfil profissional.
- **RF-02 [Aprovado]** Cada conta empresarial pode possuir apenas **um** perfil de empresa.
- **RF-03 [Aprovado]** Deve existir um mecanismo de recuperação de conta caso a usuária perca o acesso.
- **RF-04 [Aprovado]** O cadastro profissional deve contemplar telefone para recuperação de acesso (opcional na criação da conta).
- **RF-05 [Recomendação registrada]** Fluxo de recuperação proposto:
  - Canal oficial: e-mail cadastrado (evitando dependência de SMS ou serviços pagos).
  - Token: código ou link de uso único, expiração em **30 minutos**, sem reutilização.
  - Novo pedido invalida o token anterior.
  - A resposta da solicitação **não** deve revelar se o e-mail possui cadastro.

### 1.2 Cadastro e perfil profissional
- **RF-06 [Aprovado]** O perfil profissional deve prever os seguintes dados:
  - Nome;
  - E-mail e senha da conta;
  - Telefone para recuperação de acesso;
  - Biografia;
  - Formação acadêmica;
  - Áreas de atuação e interesse;
  - Competências;
  - Projetos;
  - Cursos e certificações;
  - Experiências profissionais;
  - Atividades extracurriculares;
  - Redes profissionais;
  - Idiomas;
  - Localização;
  - Modalidade de trabalho desejada.
- **RF-07 [Aprovado]** Nem todos os campos serão obrigatórios. O sistema deve diferenciar:
  1. **Dados necessários para criar a conta**;
  2. **Dados necessários para receber recomendações**;
  3. **Dados complementares/opcionais**.
- **RF-08 [Recomendação registrada]** Separação dos campos do perfil profissional:
  - *Obrigatórios na criação da conta*: nome, e-mail, senha e aceitação dos termos de uso e da política de privacidade.
  - *Obrigatórios para habilitar recomendações*: área de interesse, competências (`skills`), nível de experiência profissional e modalidade de trabalho desejada.
  - *Obrigatoriedade condicional*: localização (exigida quando a pessoa selecionar oportunidades presenciais ou híbridas, para avaliação geográfica).
  - *Opcionais*: telefone, foto de perfil, biografia, formação acadêmica, projetos, cursos e certificações, experiências profissionais, atividades extracurriculares, idiomas e links profissionais.
- **RF-09 [Recomendação registrada]** A usuária pode criar a conta e completar o perfil gradualmente; enquanto faltarem campos obrigatórios para recomendação, a interface deve explicar claramente o que falta.

### 1.3 Privacidade e visibilidade
- **RF-10 [Aprovado]** A profissional pode controlar a visibilidade do seu perfil para empresas.
- **RF-11 [Aprovado]** A configuração de visibilidade deve ser fácil de encontrar, alterar e compreender.
- **RF-12 [Aprovado]** O perfil privado **não** deve impedir o recebimento de recomendações.
- **RF-13 [Aprovado]** A profissional deve ser informada sobre quais dados serão compartilhados quando demonstrar interesse (`Tenho interesse`) em uma oportunidade.
- **RF-14 [Pendente]** Definir o conjunto exato de dados exibidos à empresa quando um perfil estiver visível ou quando houver manifestação de interesse.

### 1.4 Empresas e talentos
- **RF-15 [Aprovado]** No MVP, empresas podem visualizar **todos** os talentos compatíveis com suas **próprias** oportunidades que tenham ativado a visibilidade do perfil (`visible_to_companies = true`).
- **RF-15a [Aprovado]** Não é necessário que a profissional tenha demonstrado interesse previamente para que seu perfil visível apareça entre os talentos compatíveis da vaga.
- **RF-15b [Aprovado]** A demonstração de interesse (`Tenho interesse`) continua sendo uma interação distinta, com aviso claro sobre quais dados serão compartilhados.
- **RF-16 [Aprovado]** Busca avançada no banco de talentos fica fora do MVP (evolução futura).
- **RF-17 [Recomendação registrada]** Matriz de exposição de dados da profissional para a empresa:
  - *Perfil visível e compatível*: nome, foto (se cadastrada), biografia, formação, competências, nível de proficiência, experiências, projetos, cursos/certificações, atividades extracurriculares, idiomas, links profissionais **se marcados como públicos**, localização **apenas geral** (se necessária). **Não** exibir e-mail nem telefone.
  - *Após `Tenho interesse`*: mantém os mesmos dados do perfil visível + links profissionais; e-mail e telefone **somente com autorização explícita**. O clique em `Tenho interesse` não concede autorização irrestrita aos dados de contato.

### 1.5 Oportunidades
- **RF-18 [Aprovado]** Cada oportunidade possui três atributos **independentes**:
  - **Origem**: cadastrada pela empresa ou importada de plataforma externa.
  - **Verificação**: não verificada, verificada ou rejeitada.
  - **Situação**: ativa ou encerrada.
- **RF-19 [Aprovado]** Uma oportunidade externa pode existir sem uma empresa cadastrada na Atalaia.
- **RF-20 [Aprovado]** As competências de cada oportunidade podem ser classificadas como **obrigatórias** ou **desejáveis**.
- **RF-21 [Aprovado]** O fluxo de reivindicação e vinculação de oportunidades externas por empresas cadastradas fica para evolução futura; a modelagem deve ficar preparada para isso.
- **RF-22 [Aprovado]** A verificação de oportunidades é responsabilidade da **administração da Atalaia**:
  - Somente oportunidades com estado **`Verificada`** (`verified`) podem aparecer nas recomendações do MVP.
  - Oportunidades **`Não verificadas`** (`unverified`) permanecem aguardando análise e não são recomendadas.
  - Oportunidades **`Rejeitadas`** (`rejected`) não podem ser recomendadas.
- **RF-22a [Recomendação registrada]** Incluir interface administrativa mínima no MVP para listar não verificadas, consultar dados/origem, marcar como `Verificada` ou `Rejeitada` e consultar já analisadas. Provisionamento controlado (sem cadastro público `admin`, sem credenciais versionadas/seeds fictícios e com autorização verificada no backend).

### 1.6 Interações
- **RF-23 [Aprovado]** Cada profissional possui apenas **uma interação atual** por oportunidade, podendo atualizá-la.
- **RF-24 [Aprovado]** Estados permitidos:
  - `Tenho interesse` (`interested`);
  - `Agora não` (`not_now`);
  - `Não tenho interesse` (`not_interested`).
- **RF-25 [Aprovado]** O histórico de interações deve ser preservado para evitar recomendações inadequadas e permitir alteração posterior de decisão.
- **RF-26 [Recomendação registrada]** Supressão de **`Agora não`** por **30 dias** sem recomendar novamente a oportunidade para a mesma profissional, mantendo a possibilidade de alterar a decisão posteriormente (histórico preservado, respeitando o estado atual).

### 1.7 Matching e recomendações
- **RF-27 [Aprovado]** Separar **Compatibilidade** (aderência do perfil aos requisitos da oportunidade) de **Preferência** (aderência da oportunidade aos interesses da profissional).
- **RF-28 [Aprovado]** O matching deve ser explicável, exibindo os critérios que contribuíram para a recomendação.
- **RF-29 [Aprovado]** A ausência de competência obrigatória não elimina automaticamente a oportunidade; deve refletir na pontuação.
- **RF-30 [Aprovado]** Restrições explícitas da profissional (ex.: aceitar exclusivamente trabalho remoto) devem ser respeitadas; a **localização** deve ser tratada como restrição de elegibilidade quando necessário, e não como penalização genérica.
- **RF-30a [Aprovado]** Antes do cálculo do matching, o sistema deve aplicar os filtros de elegibilidade:
  - Considerar apenas oportunidades ativas e verificadas, respeitando o histórico de interações.
  - Excluir oportunidades cuja modalidade não esteja entre as modalidades aceitas pela profissional.
  - Para oportunidades presenciais ou híbridas, verificar se o município e a UF da oportunidade correspondem a uma das localidades aceitas pela profissional.
  - Para oportunidades remotas, não aplicar filtro municipal, exceto quando houver restrição explícita de contratação por região.
  - Somente após esses filtros calcular os indicadores de Compatibilidade e Preferência. Nenhuma pontuação pode superar uma restrição explícita de elegibilidade.
- **RF-31 [Aprovado — parâmetros iniciais]** Pesos iniciais do matching aprovados como ponto de partida em `docs/06-regras-de-matching.md`, sujeitos a avaliação e ajustes durante os testes.

### 1.8 Evoluções futuras
- **RF-32 [Aprovado — P1/P2]** Seção **"Fora do radar"**: oportunidades compatíveis que não correspondam integralmente às preferências declaradas, respeitando restrições explícitas e histórico de interações.
- **RF-33 [Aprovado — P2]** Busca avançada no banco de talentos.
- **RF-34 [Aprovado — P2]** Reivindicação e vinculação de oportunidades externas por empresas cadastradas.
- **RF-35 [Aprovado — P2]** **Lina**: agregação de oportunidades externas e recomendações mais avançadas.

## 2. Requisitos não funcionais

- **RNF-01 [Aprovado — AGENTS.md]** Interface integralmente em português brasileiro, responsiva e acessível.
- **RNF-02 [Aprovado — AGENTS.md]** Segurança: prepared statements (PDO), `password_hash`/`password_verify`, validação no backend, proteção CSRF, autorização no servidor, cookies de sessão seguros e ocultação de erros internos em produção.
- **RNF-03 [Aprovado — AGENTS.md]** Compatibilidade com hospedagem compartilhada HostGator (PHP + MySQL, sem runtime Node.js em produção).
- **RNF-04 [Aprovado — AGENTS.md]** Estados de carregamento, estados vazios e mensagens de erro compreensíveis na interface.
