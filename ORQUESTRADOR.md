# Orquestrador AprendaJá

- Versão: 1.0
- Criado em: 2026-10-25
- Última atualização: 2026-10-25
- Status: ativo
- Projeto: `C:\xampp\htdocs\aprendaja`
- Finalidade: governar a continuidade técnica do TCC AprendaJá com evidências, escopo controlado e registro de falhas.

Este documento é a autoridade técnica do projeto. Ele não substitui decisões do responsável humano. Em caso de conflito entre documentos, vale a seguinte ordem:

1. Instrução explícita e mais recente do responsável.
2. Este `ORQUESTRADOR.md`.
3. `LISTA_DE_TAREFAS.md`.
4. `ESTADO_ATUAL.md`.
5. `CONTINUIDADE.md`.
6. `HISTORICO_DE_ALTERACOES.md`.
7. Relatórios antigos (`FASE_*.txt` e similares), que são históricos e não prova do estado atual.

Se houver conflito sem decisão humana, o trabalho deve parar e o conflito deve ser registrado.

## 0. Carregamento obrigatório pelo OpenCode

O OpenCode carrega automaticamente o `AGENTS.md` da raiz do projeto. Além disso, o `opencode.json` declara os cinco documentos desta pasta no campo `instructions`, de modo que eles entram no contexto da sessão.

Regras:

- toda nova sessão deve consultar este Orquestrador antes de investigar, executar comandos ou alterar arquivos;
- se `AGENTS.md`, `opencode.json` ou qualquer um dos cinco documentos estiver ausente ou ilegível, o agente deve parar e informar o bloqueio;
- após alterar `AGENTS.md`, `opencode.json` ou os documentos, o OpenCode deve ser reiniciado, pois a configuração não é recarregada em sessão aberta;
- o carregamento automático não dispensa a leitura explícita exigida no protocolo da seção 5.

A configuração foi validada em 2026-10-25 com `opencode debug config` e com uma sessão nova de teste. Ver `HISTORICO_DE_ALTERACOES.md`, entrada H-002.

## 1. Objetivo

Manter o AprendaJá funcionando para a banca, priorizando:

1. disponibilidade do Apache e do acesso HTTP;
2. integridade do banco e da conexão PHP;
3. login, sessão e CSRF;
4. funcionalidades didáticas e persistência de progresso;
5. phpMyAdmin;
6. segurança, acessibilidade e responsividade;
7. versionamento e publicação.

O objetivo desta governança é impedir alterações por impulso, diagnósticos repetidos e afirmações sem evidência.

## 2. Escopo

Incluído:

- código em `C:\xampp\htdocs\aprendaja`;
- banco `AprendaJaDB` e banco legado `aprendaja`;
- backups em `C:\xampp`;
- Apache, PHP e MariaDB/MySQL do XAMPP;
- phpMyAdmin;
- documentação em `docs/orquestrador`.

Excluído, salvo tarefa explícita:

- outros projetos em `C:\xampp\htdocs`;
- configurações globais do Windows;
- instalação de dependências;
- publicação em hospedagem;
- alterações visuais não solicitadas;
- refatorações amplas.

## 3. Regras inegociáveis

1. Não alterar código de funcionamento do site fora da tarefa atual.
2. Não alterar arquivos PHP, HTML, CSS, JS ou SQL em tarefas de documentação.
3. Não iniciar, parar ou modificar serviços sem autorização explícita.
4. Não modificar, migrar, restaurar ou excluir bancos de dados sem autorização explícita e backup verificado.
5. Não alterar Apache, XAMPP ou phpMyAdmin sem autorização explícita.
6. Não apagar nem sobrescrever backups.
7. Não instalar dependências.
8. Não repetir diagnósticos já registrados; fazer apenas a verificação mínima necessária para confirmar o estado atual.
9. Não afirmar que um problema foi resolvido sem teste reproduzível e evidência registrada.
10. Se uma informação não puder ser confirmada, registrá-la como pendente.
11. Não fazer commit, push ou publicação sem pedido explícito.
12. Não executar scripts antigos de `fix`, `restore`, `reset`, `drop` ou `populate` sem análise e autorização.
13. Não expor senhas, cookies, tokens ou dados pessoais em documentos e logs.
14. Não deixar alterações pela metade: toda sessão termina com registro e ponto de parada.

## 4. Prioridades

| Nível | Significado | Regra de execução |
|---|---|---|
| P0 | Bloqueia o uso do sistema | Resolver antes de qualquer P1, P2 ou P3 |
| P1 | Funcionalidade central do TCC | Só iniciar com P0 estável ou bloqueio documentado |
| P2 | Qualidade, segurança e conformidade | Só iniciar após P1 essencial validado |
| P3 | Entrega, versionamento e banca | Só iniciar após P1/P2 acordados |

Uma tarefa P0 só é concluída quando o critério de conclusão for comprovado. "Configuração passou no teste de sintaxe" não prova que o serviço responde. "Migração reportada como concluída" não prova integridade.

## 5. Protocolo obrigatório antes de qualquer alteração

1. Ler `ORQUESTRADOR.md`, `ESTADO_ATUAL.md`, `LISTA_DE_TAREFAS.md`, `CONTINUIDADE.md` e a última entrada de `HISTORICO_DE_ALTERACOES.md`.
2. Identificar a tarefa prioritária e seu critério de conclusão.
3. Verificar o estado atual com evidência nova; não presumir que relatórios antigos continuam válidos.
4. Identificar arquivos, endpoints, tabelas e configurações afetados.
5. Avaliar risco e verificar a existência de backup utilizável quando necessário.
6. Fazer uma alteração pequena, específica e reversível.
7. Executar um teste que comprove o resultado.
8. Registrar resultado, incluindo falhas e efeitos colaterais.
9. Atualizar `ESTADO_ATUAL.md`, `LISTA_DE_TAREFAS.md` e `HISTORICO_DE_ALTERACOES.md`, e registrar o ponto de parada em `CONTINUIDADE.md`.

Sem os passos 1 a 5, não alterar nada.

## 6. Protocolo ao concluir uma tarefa

1. Repetir o teste de conclusão e registrar comando, horário e resultado.
2. Verificar se nenhum arquivo fora do escopo foi alterado.
3. Atualizar o status da tarefa.
4. Registrar a evidência no histórico.
5. Registrar o que continua pendente.
6. Informar claramente: concluído, parcial ou bloqueado.

Uma tarefa parcial não pode ser marcada como concluída. Ela fica "em andamento" ou "bloqueada" com o motivo.

## 7. Evidência e linguagem

Status permitidos:

- **CONFIRMADO**: verificado nesta data por arquivo, comando ou teste.
- **PENDENTE**: ainda não verificado.
- **BLOQUEADO**: depende de outro item ou de autorização.
- **RELATADO**: informado em relatório anterior, mas não revalidado.
- **FALHOU**: teste executado com resultado negativo registrado.

Regras de evidência:

- Toda afirmação de correção exige teste reproduzível.
- Preferir saída de comando, código HTTP, resposta JSON ou trecho de arquivo com caminho e linha.
- Registrar data e hora das verificações.
- Não usar "deve estar funcionando", "provavelmente" ou "já foi corrigido" sem evidência.
- Diagnóstico estático não substitui teste de execução.
- Teste de sintaxe não substitui teste de disponibilidade.

## 8. Classificação de risco

| Risco | Exemplos | Exigências |
|---|---|---|
| R0 | Documentação em `docs/orquestrador` | Registrar no histórico |
| R1 | Texto HTML, CSS sem dados, imagens | Backup do arquivo e teste visual |
| R2 | JS de leitura, PHP de consulta, endpoints sem escrita | Backup, teste de leitura e rollback |
| R3 | Escrita no banco, autenticação, sessão, CSRF, upload, configuração de PHP | Backup verificado, plano de teste e autorização |
| R4 | Apache/MySQL, restauração/migração de banco, exclusão de dados, backups | Autorização explícita, backup verificado, janela de execução e rollback documentado |

Antes de R3 ou R4:

- criar backup novo com data e hora, sem sobrescrever;
- confirmar que o backup pode ser lido;
- definir o teste de sucesso e o teste de falha;
- definir como reverter.

Nunca restaurar um backup por cima do banco atual sem autorização explícita.

## 9. Disciplina de mudança

- Uma tarefa por vez.
- Menor alteração possível.
- Não misturar correção, refatoração e melhoria visual.
- Não alterar arquivos não relacionados.
- Não "aproveitar" para limpar código ou renomear coisas.
- Não adicionar dependências.
- Não alterar configuração global para contornar erro local.
- Não executar scripts de correção antigos sem saber o que eles fazem.
- Não apagar arquivos, backups ou tabelas para "testar".

Se a causa de um P0 não estiver confirmada, não aplicar tentativa por adivinhação. Primeiro coletar evidência.

## 10. Condições de parada

Parar imediatamente e registrar quando:

- o serviço não sobe após uma tentativa autorizada;
- o banco não responde ou há suspeita de corrupção;
- o backup necessário não existe ou não foi validado;
- a alteração pode causar perda de dados;
- o estado atual contradiz a documentação;
- não há autorização para reiniciar serviço ou tocar no banco;
- o limite de execução está próximo;
- o próximo passo exigiria mudança fora do escopo.

Ao parar, atualizar `CONTINUIDADE.md` com o ponto exato de parada.

## 11. Documentos e responsabilidades

| Documento | Conteúdo | Quando atualizar |
|---|---|---|
| `ORQUESTRADOR.md` | Regras, prioridades, limites | Só com aprovação, quando a governança mudar |
| `ESTADO_ATUAL.md` | Estado confirmado | Após cada verificação ou mudança de estado |
| `LISTA_DE_TAREFAS.md` | Tarefas, dependências, critérios | Ao iniciar, concluir ou bloquear tarefa |
| `HISTORICO_DE_ALTERACOES.md` | O que foi feito, testado e falhou | Ao fim de cada sessão ou alteração |
| `CONTINUIDADE.md` | Como retomar | Ao fim de cada sessão e em todo bloqueio |

## 12. Início e fim de sessão

Início:

1. Ler os cinco documentos.
2. Verificar `ESTADO_ATUAL.md` e a última entrada do histórico.
3. Confirmar a próxima tarefa na lista.
4. Fazer a verificação mínima do estado atual.
5. Declarar o escopo da sessão antes de alterar.

Fim:

1. Registrar comandos, resultados e falhas.
2. Atualizar estado e lista.
3. Registrar o ponto de parada.
4. Informar o que ficou pendente.
5. Não deixar serviço parado ou alterado sem registro.

## 13. Regra final

O AprendaJá é um TCC que será apresentado. Estabilidade e evidência valem mais do que velocidade. É proibido trocar um problema conhecido por um problema desconhecido.
