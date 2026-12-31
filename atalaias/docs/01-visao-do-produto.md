# Visão do Produto — Atalaia STEM

> Legenda usada em toda a documentação:
> - **[Aprovado]**: decisão confirmada de produto.
> - **[Sugestão técnica]**: proposta técnica para viabilizar a decisão aprovada, sujeita a revisão.
> - **[Pendente]**: definição de produto ou negócio que ainda exige aprovação explícita.

## 1. Propósito

**[Aprovado]** A Atalaia é uma plataforma de oportunidades profissionais voltada para mulheres na área de STEM.

O objetivo é conectar profissionais e empresas por meio de recomendações explicáveis baseadas em competências, interesses, preferências e compatibilidade profissional.

## 2. Públicos-alvo

- **Profissionais STEM**: gerenciam seu perfil, controlam a visibilidade para empresas, recebem recomendações explicáveis e registram interações sobre oportunidades.
- **Empresas**: gerenciam um perfil empresarial único, publicam oportunidades e visualizam talentos compatíveis com suas próprias vagas.

## 3. Princípios do produto

- **[Aprovado]** **Privacidade e controle**: a profissional decide se seu perfil fica visível para empresas, sem perder o acesso às recomendações quando estiver privado.
- **[Aprovado]** **Transparência no compartilhamento**: antes de demonstrar interesse em uma oportunidade, a profissional deve saber exatamente quais dados serão compartilhados.
- **[Aprovado]** **Recomendações explicáveis**: cada recomendação deve apresentar os critérios que contribuíram para o resultado.
- **[Aprovado]** **Inclusão e desenvolvimento**: a ausência de uma competência obrigatória não elimina automaticamente uma oportunidade; ela reflete na pontuação de compatibilidade.
- **[Aprovado]** **Respeito a restrições explícitas**: restrições declaradas pela profissional (por exemplo, aceitar exclusivamente trabalho remoto) devem ser respeitadas.
- **[Aprovado]** **Separação entre compatibilidade e preferência**: medir separadamente o quanto o perfil atende à vaga e o quanto a vaga atende aos interesses da profissional.

## 4. Escopo do MVP

**[Aprovado]**
- Cadastro, autenticação e recuperação de conta por e-mail.
- Perfil profissional único por conta, com diferenciação entre dados obrigatórios de conta, dados necessários para recomendações e dados opcionais.
- Controle simples e acessível de visibilidade do perfil para empresas, com compartilhamento restrito às informações profissionais e consentimento independente para dados de contato.
- Perfil empresarial único por conta.
- Cadastro e gestão de oportunidades, mantendo origem, verificação e situação como dimensões independentes, com competências obrigatórias e desejáveis.
- Suporte estrutural a oportunidades externas, sem integração ou agregação automática de plataformas externas no MVP.
- Recomendações explicáveis, com indicadores separados de compatibilidade e preferência, respeitando restrições explícitas e histórico de interações.
- Interações da profissional com oportunidades (`Tenho interesse`, `Agora não`, `Não tenho interesse`), mantendo estado atual único e histórico.
- Painel administrativo mínimo para verificar oportunidades, permitindo consultar oportunidades não verificadas, aprovar ou rejeitar sua origem e consultar oportunidades já analisadas.
- Visualização, pela empresa, de talentos compatíveis com suas próprias oportunidades, respeitando as configurações de visibilidade e as regras de compartilhamento de dados.

## 5. Evoluções futuras (fora do MVP)

**[Aprovado]** Registradas para fases posteriores (`P1` / `P2`):
- **Seção "Fora do radar"**: oportunidades compatíveis que não correspondam integralmente às preferências declaradas, mas respeitando restrições explícitas e o histórico de interações.
- **Busca avançada de talentos** para empresas.
- **Reivindicação e vinculação de oportunidades externas** por empresas cadastradas.
- **Lina**: agregação de oportunidades externas e recomendações mais avançadas.

## 6. Questões pendentes de aprovação

- **[Pendente]** Definir o limite mínimo de compatibilidade para exibir oportunidades na seção "Fora do radar".
- **[Pendente]** Definir a política de retenção e exclusão de dados, incluindo o tratamento de contas encerradas e dados pessoais, considerando a LGPD.
- **[Pendente]** Definir os critérios operacionais para provisionamento e manutenção de contas administrativas, além dos detalhes técnicos de autorização.
