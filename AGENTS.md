# Instruções Obrigatórias do Projeto AprendaJá

Estas instruções são carregadas automaticamente pelo OpenCode ao iniciar uma sessão neste projeto. Elas são obrigatórias e não podem ser ignoradas por conveniência.

Elas se aplicam a toda solicitação de trabalho feita em `C:\xampp\htdocs\aprendaja`, incluindo pedidos genéricos como "corrija o site", "veja o erro", "teste isso", "arrume a página" ou "resolva o problema".

## 1. Primeira ação obrigatória

Antes de investigar, executar comandos, alterar arquivos, propor mudanças ou iniciar qualquer tarefa, o agente deve:

1. Ler, com a ferramenta de leitura, nesta ordem:
   - `docs/orquestrador/ORQUESTRADOR.md`
   - `docs/orquestrador/ESTADO_ATUAL.md`
   - `docs/orquestrador/LISTA_DE_TAREFAS.md`
   - `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
   - `docs/orquestrador/CONTINUIDADE.md`
2. Identificar a tarefa prioritária e seu critério de conclusão em `LISTA_DE_TAREFAS.md`.
3. Consultar o histórico e verificar se já houve tentativa equivalente, falha ou decisão sobre o mesmo assunto.
4. Confirmar o estado atual com evidência nova; não presumir que relatórios antigos continuam válidos.
5. Identificar arquivos, endpoints, tabelas e configurações afetados.
6. Declarar o escopo da tarefa antes de alterar qualquer coisa.

Se algum documento não puder ser lido, o agente deve parar e informar o bloqueio. Não prosseguir por memória, suposição ou resumo de outra sessão.

## 2. Precedência

Em caso de conflito, vale a seguinte ordem:

1. Instrução específica e mais recente do responsável humano.
2. `docs/orquestrador/ORQUESTRADOR.md`.
3. `docs/orquestrador/LISTA_DE_TAREFAS.md`.
4. `docs/orquestrador/ESTADO_ATUAL.md`.
5. `docs/orquestrador/CONTINUIDADE.md`.
6. `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`.
7. Relatórios antigos (`FASE_*.txt` e similares), apenas como contexto histórico.

Uma solicitação genérica de correção não autoriza ignorar ou alterar o Orquestrador.

## 3. Limites obrigatórios

Sem autorização explícita e específica do responsável, é proibido:

- iniciar, parar ou reiniciar Apache, MySQL, MariaDB ou qualquer serviço;
- acessar, alterar, migrar, restaurar ou excluir banco de dados;
- executar `DROP`, `TRUNCATE`, `DELETE`, `UPDATE` em massa, `ALTER` ou `CREATE` em banco;
- importar dump ou restaurar backup sobre dados existentes;
- apagar, mover ou sobrescrever backups;
- alterar `httpd.conf`, `php.ini`, `my.ini`, phpMyAdmin ou configuração do XAMPP;
- instalar dependências;
- executar scripts antigos de `fix`, `restore`, `reset`, `drop` ou `populate`;
- fazer commit, push, publicação ou deploy sem pedido explícito;
- expor senhas, cookies, tokens ou dados pessoais;
- alterar arquivos PHP, HTML, CSS, JS ou SQL fora da tarefa atual;
- refatorar, melhorar visualmente ou migrar algo não solicitado.

Acesso somente de leitura ao banco também exige que o estado atual e o escopo tenham sido conferidos, e deve ser registrado.

## 4. Alterações destrutivas ou de alto risco

Qualquer ação destrutiva ou de alto risco exige, antes de executar:

1. justificativa técnica registrada;
2. plano de recuperação e rollback;
3. backup verificado, quando aplicável, sem sobrescrever backup existente;
4. autorização explícita do responsável;
5. teste de sucesso e teste de falha definidos.

Pedido genérico como "conserte", "resolva" ou "limpe" não é autorização para ação destrutiva.

## 5. Testes e conclusão

Uma tarefa só pode ser marcada como concluída quando:

- o critério de conclusão da `LISTA_DE_TAREFAS.md` foi cumprido;
- um teste real foi executado, com comando, resposta ou saída registrada;
- o resultado foi comparado com o esperado;
- falhas e efeitos colaterais foram registrados.

Teste de sintaxe, análise estática ou "parece funcionar" não comprovam funcionamento. Se não for possível testar, a tarefa fica **PENDENTE** ou **BLOQUEADA**, nunca concluída.

É proibido afirmar que um problema foi corrigido sem evidência.

## 6. Registro após cada tarefa

Ao terminar qualquer tarefa, inclusive quando falhar ou for interrompida, o agente deve:

1. adicionar ou atualizar uma entrada em `docs/orquestrador/HISTORICO_DE_ALTERACOES.md` com:
   - data e hora;
   - objetivo;
   - arquivos alterados;
   - comandos e testes executados;
   - resultados confirmados;
   - erros e limitações;
   - rollback;
   - próxima ação;
2. atualizar `docs/orquestrador/ESTADO_ATUAL.md` com o estado confirmado;
3. atualizar `docs/orquestrador/LISTA_DE_TAREFAS.md` com o status real da tarefa;
4. atualizar `docs/orquestrador/CONTINUIDADE.md` com o ponto exato de parada e a próxima ação.

Não criar documentos duplicados. Atualizar os existentes.

## 7. Limite de execução e interrupção

Se o limite de execução estiver próximo:

- não iniciar nova tarefa;
- concluir apenas a etapa pequena em andamento, se for seguro;
- registrar o ponto de parada com tarefa, último passo, comando, resultado, arquivos/serviços/banco alterados, o que falta e o próximo passo exato;
- não deixar alteração pela metade;
- não recomeçar o diagnóstico na sessão seguinte.

A próxima sessão deve retomar a partir do ponto registrado em `CONTINUIDADE.md`.

## 8. Proibição de contorno

O Orquestrador não pode ser ignorado por:

- pressa;
- pedido genérico de correção;
- conveniência;
- suposição de que "já foi resolvido antes";
- limite de execução;
- vontade de testar algo rapidamente.

Uma exceção a estas regras só é válida se o responsável autorizar de forma específica, consciente e registrada. A exceção, o risco e o motivo devem constar no histórico.

## 9. Documentos de referência

- Regras centrais: `docs/orquestrador/ORQUESTRADOR.md`
- Estado confirmado: `docs/orquestrador/ESTADO_ATUAL.md`
- Tarefas e critérios: `docs/orquestrador/LISTA_DE_TAREFAS.md`
- Histórico: `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- Retomada: `docs/orquestrador/CONTINUIDADE.md`

Em caso de dúvida, pare, leia o Orquestrador e peça autorização antes de agir.
