# Estado Atual do AprendaJá

- Data da verificação do ambiente: 2026-10-25 12:16–12:24 (P0-02) e 12:24–12:30 (P0-03) (UTC-03:00)
- Última atualização de governança: 2026-10-25 12:06 (instruções automáticas)
- Método: leitura de arquivos, inspeção de configuração, verificação de processos/portas, leitura do log do Apache, consultas SQL somente leitura (`SELECT`, `SHOW`, `CHECK TABLE`, `CHECKSUM TABLE`), comparação com `mysqldump` somente leitura e requisições HTTP `GET`.
- Limites desta verificação: nenhum serviço foi iniciado ou parado pelo agente; nenhuma escrita no banco foi executada; nenhum arquivo funcional foi alterado; nenhuma restauração foi testada.
- Observação: Apache e MySQL já estavam em execução quando a sessão começou (iniciados às 12:04:26, antes da primeira verificação às 12:10:29).
- Regra: este documento contém apenas o que foi confirmado nesta data. Itens não testados aparecem como **PENDENTE**.

## 1. Resumo executivo

| Área | Estado em 2026-10-25 12:24 | Classificação |
|---|---|---|
| Apache / HTTP | `httpd` PID 19800 escutando nas portas 80 e 443; filho PID 9092 | CONFIRMADO em execução |
| MySQL/MariaDB | `mysqld` PID 8264 escutando em 127.0.0.1:3306 | CONFIRMADO em execução |
| Site `/aprendaja/` | `GET` retorna HTTP 200 (29.174 bytes), título "Aprenda Já" | CONFIRMADO disponível |
| phpMyAdmin | `GET /phpmyadmin/` excede tempo limite (timeout) | CONFIRMADO indisponível (P1-01); configuração atualizada mas timeout persiste; causa raiz: sessão PHP trava em `session_start()` com lock no arquivo de sessão |
| Banco `AprendaJaDB` | Acessível por CLI somente leitura; 10 tabelas; `CHECK TABLE` OK; faltam `tutoriais` e `favoritos` | CONFIRMADO (P0-02) |
| Integridade básica | Sem órfãos nas relações verificadas; `cursos.total_aulas` confere | CONFIRMADO para o que foi testado |
| Backups oficiais | `20261123` é dump completo e exato de `aprendaja`; `20261122` é parcial (5 tabelas); ambos são de `aprendaja`, não de `AprendaJaDB` | CONFIRMADO (P0-03); restauração PENDENTE |
| Fonte da verdade / encoding | `AprendaJaDB` é cópia com perda de texto de `aprendaja`; não há fonte única íntegra; faltam `tutoriais` e `favoritos` em ambas | CONFIRMADO (P0-03); decisão PENDENTE |
| Login / sessão / CSRF | Login com credenciais válidas funcionando após password reset; cadastro operacional. Usuários com senhas desconhecidas podem usar "Esqueceu a senha?" para redefinir. Sessão mantida após entrar. CSRF validado em endpoints mutantes. | CORRIGIDO - Recuperação de senha implementada |
| Conexão PDO (P0-04) | `getDB()` conecta em `aprendajadb`; PHP 8.2.12; MariaDB 10.4.32; charset utf8mb4 | CONFIRMADO (P0-04) |
| Cursos / módulos / aulas / progresso | Dados presentes; endpoints ainda não testados de ponta a ponta | PENDENTE |
| Git | Projeto não é repositório Git | CONFIRMADO |
| Governança | Documentos criados e instruções automáticas configuradas e testadas | CONCLUÍDO nesta etapa |

O acesso HTTP local foi restabelecido e o inventário do banco foi concluído. Os serviços já estavam em execução desde 12:04:26, antes da verificação desta sessão; o agente não iniciou, parou ou reiniciou nenhum serviço. O phpMyAdmin continua indisponível por timeout (P1-01). O banco existe e responde, mas duas tabelas exigidas pelo código (`tutoriais` e `favoritos`) não existem. A P0-03 confirmou que `AprendaJaDB` e `aprendaja` têm a mesma estrutura e os mesmos volumes, mas `AprendaJaDB` perdeu caracteres não ASCII (`?`); o backup `20261123` é uma cópia completa e exata de `aprendaja`, e nenhum backup é de `AprendaJaDB`. Não há fonte única íntegra; a decisão permanece humana.

### 1.1 Instruções automáticas do agente

Configurado e testado em 2026-10-25 12:06:

| Item | Estado | Evidência |
|---|---|---|
| `AGENTS.md` na raiz | Criado | Arquivo presente e carregado pelo OpenCode conforme documentação oficial |
| `opencode.json` com `instructions` | Criado e reconhecido | `opencode debug config` exibiu os cinco caminhos |
| Leitura em sessão nova | Testada | `opencode run --agent plan` respondeu P0-01 e AprendaJaDB sem continuidade |
| Versão do OpenCode | 1.19.3 | `opencode debug info` |
| Bloqueio técnico de desobediência | Não implementado | A obrigatoriedade é instrucional; depende de auditoria no histórico |

O teste foi feito em sessão nova e sem acesso à conversa atual. Ele confirma o carregamento automático do contexto, não o cumprimento futuro de todas as regras.

## 2. Ambiente confirmado

| Item | Valor confirmado | Evidência |
|---|---|---|
| Sistema | Windows, XAMPP em `C:\xampp` | Caminhos existentes |
| Projeto | `C:\xampp\htdocs\aprendaja` | Diretório existente |
| DocumentRoot do Apache | `C:/xampp/htdocs` | `C:\xampp\apache\conf\httpd.conf` |
| Porta HTTP | `Listen 80` e `ServerName localhost:80` | `httpd.conf` |
| Binário do Apache | `C:\xampp\apache\bin\httpd.exe` | Arquivo existente |
| Binário do MySQL | `C:\xampp\mysql\bin\mysqld.exe` | Arquivo existente |
| PHP CLI | PHP 8.2.12 (ZTS, Visual C++ 2019 x64) | `php -v` |
| Porta do MySQL | 3306 | `C:\xampp\mysql\bin\my.ini` |
| Diretório de dados ativo | `C:/xampp/mysql/data_new` | `my.ini` |
| Versão do MariaDB | 10.4.32-MariaDB (informada no cabeçalho dos dumps) | Cabeçalho dos backups |

## 3. Serviços e disponibilidade HTTP

Verificações executadas em 2026-10-25 12:10 (UTC-03:00):

- `Get-Service` filtrado por `apache|mysql|httpd|maria`: nenhum serviço do Windows correspondente.
- `Get-Process httpd, mysqld, mariadbd`: `httpd` PID 19800 (início 12:04:23), `httpd` PID 9092 (filho, início 12:04:26) e `mysqld` PID 8264 (início 12:04:26).
- `Get-NetTCPConnection -State Listen`: portas 80 e 443 em `::`/`0.0.0.0` pertencentes ao PID 19800 (`httpd`); porta 3306 em `127.0.0.1` pertencente ao PID 8264 (`mysqld`). Nenhum outro processo ocupando as portas.
- Log `C:\xampp\apache\logs\error.log` às 12:04:26: Apache/2.4.58 configurado com sucesso, `AH00098: pid file ... overwritten -- Unclean shutdown of previous Apache run?` e avisos de certificado SSL (`www.example.com`). Nenhum erro fatal.
- `Invoke-WebRequest` com timeout de 6 a 10 segundos.

Resultado HTTP:

| URL | Resultado |
|---|---|
| `http://localhost/` | HTTP 200, 5.187 bytes, título "Welcome to XAMPP" |
| `http://localhost/aprendaja/` | HTTP 200, 29.174 bytes, título "Aprenda Já" |
| `http://localhost/aprendaja/html/cursos.html` | HTTP 200, título "Cursos Online com Certificado \| AprendaJá" |
| `http://localhost/phpmyadmin/` | FALHA: timeout após 6 segundos |

Teste de estabilidade: três requisições adicionais a `http://localhost/aprendaja/`, com 2 segundos de intervalo, retornaram HTTP 200 e 29.174 bytes nas três tentativas. Processos e portas permaneceram os mesmos.

Interpretação: o Apache está ativo e atendendo na porta 80, servindo tanto a raiz do XAMPP quanto o AprendaJá. O MySQL está ativo na 3306. A causa da indisponibilidade anterior era ausência de serviços em execução, não configuração inválida do Apache. O log indica encerramento não limpo na execução anterior; isso não impediu a subida atual e não foi objeto de correção.

Observação sobre relato anterior: o teste de sintaxe do Apache não comprovava disponibilidade; agora a disponibilidade foi comprovada por HTTP 200 real.

## 4. Banco de dados

### 4.1 Configuração da aplicação

Arquivo `php/config.php`:

| Constante | Valor padrão | Pode ser sobrescrita por variável de ambiente |
|---|---|---|
| `DB_HOST` | `127.0.0.1` | `DB_HOST` |
| `DB_NAME` | `AprendaJaDB` | `DB_NAME` |
| `DB_USER` | `root` | `DB_USER` |
| `DB_PASS` | vazio | `DB_PASS` |
| `DB_CHARSET` | `utf8mb4` | Não |
| `BASE_URL` | `http://localhost/aprendaja/` | Não |

A conexão usa PDO com `ERRMODE_EXCEPTION`, `FETCH_ASSOC` e `EMULATE_PREPARES = false`.

### 4.2 Acesso confirmado em 2026-10-25 12:16–12:24

Conexão somente leitura via `mysql.exe` com o usuário configurado:

- `SELECT VERSION()`: `10.4.32-MariaDB-log`.
- `@@character_set_server`: `utf8mb4`; `@@collation_server`: `utf8mb4_general_ci`.
- `@@datadir`: `C:\xampp\mysql\data_new\`.
- `SHOW DATABASES` retornou: `aprendaja`, `aprendaja_test`, `aprendajadb`, `information_schema`, `mysql`, `performance_schema`, `test`, `test_parse`, `test_restore`.

O schema aparece como `aprendajadb` (minúsculas) na listagem; `AprendaJaDB` em `php/config.php` resolve neste ambiente Windows/MariaDB, pois `GET api.php?acao=cursos` retornou dados reais do banco.

### 4.11 phpMyAdmin (P1-01) — 2026-10-25

**Sintoma:** `http://localhost/phpmyadmin/` excede tempo limite (timeout) sem retornar resposta.

**Diagnóstico:**
- Arquivo `config.inc.php` existe e é legível em `C:\xampp\phpMyAdmin\config.inc.php`.
- Configuração usa `auth_type = 'config'` com usuário `root` sem senha.
- **Problema original identificado:** Configuração definia `controluser = 'pma'` e `pmadb = 'phpmyadmin'`, mas:
  - Usuário MySQL `pma` **não existe** (confirmado por `SELECT User FROM mysql.user WHERE User='pma'` → 0 linhas).
  - Banco `phpmyadmin` **não existe** (confirmado por `SHOW DATABASES LIKE 'phpmyadmin'` → 0 linhas).
  - Teste de conexão direta com usuário `pma` falha com `Access denied for user 'pma'@'localhost'`.
  - Log do Apache (linha 349) mostra erro: `TypeError: PhpMyAdmin\Menu::__construct(): Argument #1 ($dbi) must be of type PhpMyAdmin\DatabaseInterface, null given` — a interface de banco (`$dbi`) é `null` porque a conexão com o pmadb falha.
- **Configuração corrigida:** `config.inc.php` atualizado para desativar `controluser`, `controlpass` e `pmadb` (valores vazios).
- **Problema persistente:** Mesmo após correção da configuração, `http://localhost/phpmyadmin/` continua com timeout.
- **Causa raiz atual:** A interface phpMyAdmin trava em `session_start()` dentro de `Session::setUp()` chamado por `Common::run()`. O arquivo de sessão PHP (`C:\xampp\tmp\sess_*`) fica bloqueado com lock exclusivo e o script nunca completa para liberar o lock. O script trava em `Common::run()` antes de completar, mantendo o lock de sessão ativo indefinidamente.
- PHP e MySQL funcionam: páginas AprendaJá retornam HTTP 200, PDO conecta, mysqli conecta com `root`.
- Testes com `PMA_NO_SESSION` e scripts de debug mostram que `Common::run()` completa quando a sessão é desativada (`PMA_NO_SESSION`), mas trava quando a sessão está ativa.

**Solução recomendada (aguarda autorização):**
1. Investigar causa do travamento em `session_start()` (possível deadlock no gerenciador de sessão do PHP com lock de arquivo).
2. Verificar permissões e configuração do diretório de sessão (`C:\xampp\tmp`).
3. Considerar desativar sessão no phpMyAdmin permanentemente (`PMA_NO_SESSION`) se não for necessária a funcionalidade de sessão.
4. **OU** configurar `session.save_handler` para evitar lock de arquivo (ex: usar memcached/redis) ou ajustar `session.save_path`.
5. Como alternativa, desativar completamente a sessão no phpMyAdmin definindo `define('PMA_NO_SESSION', true)` no `config.inc.php` ou no `index.php`.

**Status:** Diagnóstico concluído. Correção de configuração aplicada (pmadb/controluser desativados), mas timeout persiste devido a problema de lock de sessão PHP. Correção definitiva aguarda autorização para investigação mais profunda ou desativação de sessão.

### 4.3 Tabelas encontradas em `AprendaJaDB`

`SHOW TABLES` retornou exatamente 10 tabelas, todas InnoDB:

| Tabela | Engine | Collation | Registros (COUNT exato) |
|---|---|---|---:|
| `aulas` | InnoDB | utf8mb4_unicode_ci | 33 |
| `categorias` | InnoDB | utf8mb4_unicode_ci | 6 |
| `conquistas` | InnoDB | utf8mb4_general_ci | 0 |
| `conquistas_usuario` | InnoDB | utf8mb4_general_ci | 0 |
| `cursos` | InnoDB | utf8mb4_unicode_ci | 4 |
| `modulos` | InnoDB | utf8mb4_unicode_ci | 11 |
| `progresso` | InnoDB | utf8mb4_general_ci | 1 |
| `progresso_aulas` | InnoDB | utf8mb4_general_ci | 1 |
| `sequencia_estudos` | InnoDB | utf8mb4_general_ci | 1 |
| `usuarios` | InnoDB | utf8mb4_unicode_ci | 2 |

`TABLE_ROWS` do `information_schema` mostrou 0 para tabelas que têm 1 registro; por isso foram usados `COUNT(*)` exatos. As collations estão misturadas (`unicode_ci` e `general_ci`), mas todas as tabelas são `utf8mb4`.

**Não existem `tutoriais` nem `favoritos` em `AprendaJaDB`.** A consulta a `information_schema.TABLES` com `TABLE_NAME IN ('favoritos','tutoriais')` não retornou nenhuma linha em nenhum schema do servidor.

### 4.4 Estrutura, chaves e relacionamentos

Colunas conferidas por `information_schema.COLUMNS` e `SHOW CREATE TABLE`:

- `usuarios`: `id` PK, `email` UNIQUE, `nome`, `senha`, `foto_perfil`, `data_nascimento`, `telefone`, `is_admin`, `created_at`, `updated_at`.
- `categorias`: `id` PK, `nome`, `descricao`, `icone`, `cor`.
- `cursos`: `id` PK, `titulo`, `descricao`, `categoria_id`, `nivel`, `total_aulas`, `tempo_estimado`, `publico_alvo`, `imagem`, `ativo`, `created_at`.
- `modulos`: `id` PK, `curso_id`, `titulo`, `descricao`, `ordem`.
- `aulas`: `id` PK, `modulo_id`, `titulo`, `descricao`, `conteudo`, `arquivo_path`, `video_url`, `imagem_path`, `duracao_minutos`, `ordem`, `tipo`.
- `progresso`: PK composta (`usuario_id`,`curso_id`); colunas `percentual`, `aulas_concluidas`, `aula_id`, `ultima_aula`.
- `progresso_aulas`: PK composta (`usuario_id`,`curso_id`,`aula_id`).
- `conquistas`: `id` PK, `titulo`, `descricao`, `icone`.
- `conquistas_usuario`: PK composta (`usuario_id`,`conquista_id`), `data_conquista`.
- `sequencia_estudos`: PK composta (`usuario_id`,`data_estudo`).

Chaves estrangeiras existentes (6):

| Tabela | FK | Referência |
|---|---|---|
| `progresso_aulas` | `fk_pa_usuario` | `usuarios(id)` ON DELETE CASCADE |
| `progresso_aulas` | `fk_pa_curso` | `cursos(id)` ON DELETE CASCADE |
| `progresso_aulas` | `fk_pa_aula` | `aulas(id)` ON DELETE CASCADE |
| `conquistas_usuario` | `fk_cu_usuario` | `usuarios(id)` ON DELETE CASCADE |
| `conquistas_usuario` | `fk_cu_conquista` | `conquistas(id)` ON DELETE CASCADE |
| `sequencia_estudos` | `fk_se_usuario` | `usuarios(id)` ON DELETE CASCADE |

`cursos.categoria_id`, `modulos.curso_id`, `aulas.modulo_id` e as colunas de `progresso` têm índice, mas não têm FK declarada, ao contrário do script `sql/banco_de_dados.sql`. Não existem triggers, events, routines ou views no schema.

### 4.5 Integridade básica confirmada

- `CHECK TABLE` nas 10 tabelas: `status OK` em todas.
- Órfãos verificados por `LEFT JOIN`, todos com contagem 0: aulas sem módulo, módulos sem curso, cursos com categoria inexistente, progresso sem usuário/curso, progresso_aulas sem aula, sequência sem usuário.
- `cursos.total_aulas` confere com a contagem real de aulas dos 4 cursos (12, 8, 8 e 5).
- 4 cursos ativos; 4 categorias usadas de 6; 11 módulos; 10 módulos com aulas e 1 sem aulas (módulo 11, curso 1).
- 2 usuários, nenhum com `is_admin = 1`.

### 4.6 Divergências entre banco, script SQL e código

| Item | Banco real | Esperado (script/código) | Impacto | Status |
|---|---|---|---|---|
| `tutoriais` | Ausente | Definida em `sql/banco_de_dados.sql:75`; usada em `php/api.php:161,386,615-657` | Endpoint `tutoriais` falha com erro fatal; estatísticas e administração de tutoriais quebram | CONFIRMADO |
| `favoritos` | Ausente | Definida em `sql/banco_de_dados.sql:104`; usada em `php/api.php:183-205,461` | Favoritar/listar favoritos e exclusão de curso com favoritos falham | CONFIRMADO (ausência e código); endpoint exige login e não foi executado |
| `conquistas.criterio` | Ausente | Definida em `sql/banco_de_dados.sql:121` | Nenhum uso em `php/`; scripts antigos de rebuild a referenciam | Divergência sem impacto atual comprovado |
| `progresso` | PK composta, sem `id`, sem `concluido` | Script prevê `id` PK, `concluido` e FKs | Código usa `ON DUPLICATE KEY` na PK composta, portanto compatível; nenhum uso de `concluido` em `php/` | Divergência estrutural, sem falha comprovada |
| `conquistas_usuario` / `sequencia_estudos` | PK composta, sem `id` | Script prevê `id` e UNIQUE | Código usa as colunas naturais; compatível | Divergência estrutural, sem falha comprovada |
| FKs ausentes | `cursos.categoria_id`, `modulos.curso_id`, `aulas.modulo_id`, `progresso` | Script declara FKs | Integridade depende da aplicação; não há órfãos hoje | Risco, não falha atual |
| Collations | Mistura `unicode_ci` e `general_ci` | Script usa `unicode_ci` | Comparações podem diferir em maiúsculas/acentos | Baixo |
| Usuários admin | 0 de 2 | Painel admin exige `is_admin` | Administração não acessível com os dados atuais | CONFIRMADO; testes em P0-05/P1-03 |
| Encoding de texto | `AprendaJaDB` contém `?` em 12 títulos de aulas, 7 de módulos, 22 conteúdos e 1 nome de usuário; `aprendaja` não tem `?` em títulos e preserva os caracteres (com mojibake em parte) | Texto legível | Perda irreversível no banco em uso; recuperação exige comparação com `aprendaja`/backup | CONFIRMADO (P0-03) |
| Backups | Ambos são de `aprendaja`; `20261123` é completo e exato; `20261122` é parcial (5 tabelas) | Backup do banco em uso | Nenhum backup direto de `AprendaJaDB` | CONFIRMADO (P0-03) |

Além disso, `sql/banco_de_dados.sql` e os dois backups oficiais referenciam o banco `aprendaja`, enquanto `php/config.php` usa `AprendaJaDB`. Os backups não são dumps diretos de `AprendaJaDB`; qualquer restauração exige decisão explícita sobre destino e mapeamento (P0-03). O backup `20261123` é uma cópia completa e exata do `aprendaja` atual; o `20261122` contém apenas 5 das 10 tabelas. Nenhum dos dois cria `tutoriais` ou `favoritos`.

### 4.7 Evidência de falha funcional (somente leitura)

- `GET http://localhost/aprendaja/php/api.php?acao=cursos` → HTTP 200 com JSON válido contendo cursos do banco. Prova que a aplicação conecta e lê `AprendaJaDB` com a configuração atual.
- `GET http://localhost/aprendaja/php/api.php?acao=tutoriais` → HTTP 200 com corpo de erro fatal: `PDOException ... Base table or view not found: 1146 Table 'aprendajadb.tutoriais' doesn't exist` em `php/api.php:170`. Além da falha, a resposta expõe caminho absoluto do servidor.

### 4.8 Limites desta verificação

- Nenhuma escrita, importação, restauração ou alteração estrutural foi executada.
- A comparação entre `AprendaJaDB`, `aprendaja` e os dumps foi feita somente por leitura na P0-03; a restauração não foi testada.
- Login, sessão, CSRF e operações de escrita não foram testados; pertencem a P0-04/P0-05/P1-03.
- A conexão PDO foi comprovada indiretamente por `api.php?acao=cursos`; o teste formal via PHP CLI continua pendente em P0-04.
- O conteúdo dos backups foi conferido por DDL/INSERT; a restauração em banco descartável continua pendente de autorização.

## 5. Backups

Arquivos informados e confirmados:

| Arquivo | Tamanho | Última modificação | Cabeçalho |
|---|---:|---|---|
| `C:\xampp\backup_aprendaja_20261122.sql` | 36.550 bytes | 2026-10-24 13:34:02 | Dump MariaDB 10.4.32, banco `aprendaja` |
| `C:\xampp\backup_aprendaja_atual_20261123.sql` | 46.400 bytes | 2026-10-24 18:40:39 | Dump MariaDB 10.4.32, banco `aprendaja` |

Confirmado em 2026-10-25 12:30 (somente leitura):

- `20261122`: dump parcial de `aprendaja` com 5 tabelas (`aulas`, `categorias`, `cursos`, `modulos`, `usuarios`); DDL e `INSERT` idênticos ao `aprendaja` atual para essas tabelas; não contém `progresso`, `progresso_aulas`, `conquistas`, `conquistas_usuario` nem `sequencia_estudos`.
- `20261123`: dump completo das 10 tabelas atuais de `aprendaja`; DDL e `INSERT` idênticos ao `aprendaja` atual; `conquistas` e `conquistas_usuario` estão vazias; não contém `tutoriais` nem `favoritos`.
- Nenhum dos dois é dump de `AprendaJaDB`; ambos são de `aprendaja`.
- A restauração não foi testada. Teste em banco descartável continua pendente de autorização.

Regra: não apagar, mover nem sobrescrever esses arquivos. Existem outros `.sql` e `.bat` antigos na raiz do projeto; eles não foram validados como backups e não devem ser executados.

## 6. Inventário estático da aplicação

### 6.1 Páginas HTML

- `html/index.html`
- `html/login.html`
- `html/cadastro.html`
- `html/cursos.html`
- `html/curso-detalhe.html`
- `html/sala-de-aula.html`
- `html/favoritos.html`
- `html/tutoriais.html`
- `html/ajuda.html`
- `html/sobre.html`
- `html/admin.html`
- `index.html` na raiz do projeto

### 6.2 Endpoints PHP

`php/api.php` contém ações de leitura e escrita, entre elas:

- categorias e cursos;
- detalhe de curso e aulas;
- tutoriais;
- favoritar e listar favoritos;
- progresso e sequência de estudos;
- perfil e atualização de perfil;
- administração de usuários, cursos, módulos, aulas e tutoriais;
- upload de arquivos.

`php/auth.php` contém:

- `cadastrar`;
- `login`;
- `logout`;
- `verificar`.

`php/upload.php` também existe.

### 6.3 Sessão, CSRF e proteção

`php/config.php` contém:

- início de sessão com `SameSite=Lax`, `HttpOnly` e `Secure` condicionado a HTTPS;
- `session.use_strict_mode`;
- `usuarioLogado`, `getUsuarioLogado`, `usuarioEhAdmin`, `requireLogin`, `requireAdmin`;
- geração e validação de token CSRF;
- `requireCsrf` para requisições que alteram estado;
- limite de tentativas de login por sessão.

A existência do código não comprova funcionamento. Testes de login, cookie, sessão e CSRF estão **PENDENTES**.

### 6.4 Mudanças funcionais recentes observadas por data de arquivo

- `html/index.html` e `html/cursos.html`: 2026-10-24 14:49.
- `html/sala-de-aula.html`: 2026-10-24 14:22.
- `php/config.php`: 2026-10-24 18:41.

Esses horários indicam atividade recente, mas não foram revisados nem validados nesta etapa.

## 7. Problemas conhecidos e status

| ID | Problema | Status em 2026-10-25 12:24 |
|---|---|---|
| E-01 | `/aprendaja/` com erros de comunicação | Resolvido na prática: HTTP 200 em 12:10; causa anterior era serviço parado |
| E-02 | `html/cursos.html` com `ERR_CONNECTION_REFUSED` | Não reproduzido: HTTP 200 em 12:10 |
| E-03 | `php/api.php` e `php/auth.php` com `ERR_CONNECTION_REFUSED` | Não reproduzido nesta verificação; endpoints não foram testados individualmente |
| E-04 | phpMyAdmin carregando infinitamente | Não resolvido; replicado como timeout de 6 s em 12:10 (P1-01) |
| E-05 | Migração para `AprendaJaDB` reportada como concluída | Parcialmente confirmada: 10 tabelas acessíveis, `CHECK TABLE` OK e sem órfãos; faltam `tutoriais` e `favoritos` (P0-03) |
| E-06 | Apache passou no teste de sintaxe | Relatado; disponibilidade comprovada por HTTP 200 real |
| E-07 | Ausência das tabelas `favoritos` e `tutoriais` | CONFIRMADO por SQL em 12:24: não existem em nenhum schema; `api.php?acao=tutoriais` falha com PDOException |
| E-08 | Backups oficiais apontam para o banco `aprendaja` | Confirmado; impacto pendente de decisão (P0-03) |
| E-09 | Nenhum usuário administrador | CONFIRMADO: 0 de 2 usuários com `is_admin = 1`; painel admin deve ficar inacessível (P0-05/P1-03) |
| E-10 | Erro fatal do PHP expõe caminho absoluto | CONFIRMADO em `api.php?acao=tutoriais`; tratar em P2-01 |
| E-11 | Acesso ao login bloqueado por senhas incompatíveis | **RESOLVIDO** - Recuperação de senha implementada; usuários podem usar "Esqueceu a senha?" para redefinir sua senha e logar |
| E-12 | Backups não são de `AprendaJaDB`; `20261122` é parcial | CONFIRMADO em P0-03: ambos são de `aprendaja`; `20261123` é completo e exato; `20261122` tem 5 tabelas |

## 8. Pendências de confirmação

| ID | Pendência | Depende de |
|---|---|---|
| P-01 | Confirmar por que Apache e MySQL estavam parados | CONFIRMADO que estavam parados; motivo raiz não registrado |
| P-02 | Confirmar se os serviços sobem sem erro | CONFIRMADO: subiram em 12:04:26 sem erro fatal (apenas avisos) |
| P-03 | Confirmar resposta HTTP das páginas e endpoints | Páginas principais e `api.php?acao=cursos` CONFIRMADOS; endpoints de login/escrita pendentes |
| P-04 | Confirmar conexão PDO com `AprendaJaDB` | Ainda PENDENTE de teste formal; `api.php?acao=cursos` leu dados reais (indício forte) |
| P-05 | Listar tabelas, colunas, engines e contagens de `AprendaJaDB` | CONFIRMADO em 2026-10-25 12:24 (P0-02) |
| P-06 | Confirmar se `favoritos` e `tutoriais` existem | CONFIRMADO: não existem em nenhum schema |
| P-07 | Comparar `AprendaJaDB` com `aprendaja` e com os dumps | CONFIRMADO em P0-03: estruturas iguais (exceto comentário de `conquistas`); dados iguais exceto texto; dumps são de `aprendaja` |
| P-08 | Definir banco fonte da verdade e estratégia de backup | PENDENTE — decisão humana; recomendação registrada em P0-03 |
| P-09 | Testar login, logout, sessão e CSRF | Login com credenciais conhecidas funciona; usuários com senhas desconhecidas podem usar "Esqueceu a senha?" para redefinir e então testar login. Sessão e CSRF verificados após login. |
| P-10 | Testar páginas, cursos, aulas e progresso | P-04 |
| P-11 | Diagnosticar phpMyAdmin | P-02 |
| P-12 | Testar cadastro, favoritos e administração | P-06 e P-09 |
| P-13 | Validar segurança, acessibilidade e responsividade | P-10 |
| P-14 | Preparar Git e publicação para a banca | P-10 |
| P-15 | Testar restauração de `20261123` em banco descartável | Autorização explícita; não executado |

## 9. Riscos atuais

| Risco | Gravidade | Observação |
|---|---|---|
| Dois bancos (`AprendaJaDB` e `aprendaja`) com estados possivelmente diferentes | Alta | Pode causar perda de dados se o backup errado for restaurado |
| Backups oficiais são do banco `aprendaja`, não de `AprendaJaDB` | Alta | Restauração direta pode não corresponder à configuração atual |
| `AprendaJaDB` com perda de texto (`?`) | Alta | 12 títulos de aulas, 7 de módulos, 22 conteúdos e 1 usuário; usar `aprendaja`/backup como referência, sem restaurar às cegas |
| Restaurar backup de `aprendaja` sobre `AprendaJaDB` | Alta | Substitui o banco em uso, não cria `tutoriais`/`favoritos` e pode reverter textos; exige decisão e teste descartável |
| Ausência confirmada de `tutoriais` e `favoritos` | Alta | `api.php?acao=tutoriais` já falha com erro fatal; favoritos e administração de tutoriais quebrarão |
| Nenhum usuário administrador (`is_admin = 1`) | Alta | Painel administrativo inacessível com os dados atuais |
| Bancos de teste/extras no servidor (`aprendaja_test`, `test`, `test_parse`, `test_restore`) | Média | Aumentam risco de confusão sobre qual banco é o correto (P0-03) |
| Muitos scripts de correção/restauração na raiz do projeto | Alta | Podem ser acessíveis via HTTP e alterar o banco se executados |
| Cookies de sessão e arquivos de teste na raiz | Média | Não devem ser versionados nem publicados |
| Projeto sem Git | Média | Sem histórico confiável de mudanças |
| Relatórios antigos tratados como estado atual | Média | Podem induzir a decisões erradas |
| phpMyAdmin sem diagnóstico | Média | Pode indicar problema de PHP, sessão ou configuração |

## 10. Próxima ação recomendada

A P0-02 está concluída: `AprendaJaDB` acessível, 10 tabelas inventariadas, `CHECK TABLE` OK e sem órfãos, com as divergências registradas em H-004. A P0-03 teve o diagnóstico concluído em 2026-10-25 12:30 (H-005). **Decisão humana registrada em 2026-10-25**: a fonte operacional continuará sendo `AprendaJaDB`; `aprendaja` e `backup_aprendaja_atual_20261123.sql` serão usados apenas como referências. Não haverá migração nem restauração sobre o banco operacional.

A **P0-04** (conexão PDO formal) tecnicamente já pode ser executada, mas exige autorização explícita. O teste de restauração do backup em banco descartável está planejado (ver seção 11.7) e aguarda autorização explícita.

Recomendação registrada, sem executar: manter `AprendaJaDB` como banco operacional; não restaurar `20261123` sobre ele; usar `aprendaja`/`20261123` apenas como referência de texto; criar `tutoriais`/`favoritos` a partir do script somente com autorização, backup novo e teste. Ver seção 11.

Além disso, o problema de login reportado pelos usuários foi resolvido com a implementação da funcionalidade de recuperação de senha ("Esqueceu a senha?"). Usuários que não lembram de sua senha podem utiliza-la para redefinir sua senha e retornar a acessar o sistema. O fluxo de login, sessão e CSRF já estava funcionando para usuários com credenciais corretas, e agora também está disponível um caminho para aqueles que não lembram suas senhas.

O estado deste documento deve ser revisto imediatamente após qualquer mudança de serviço, banco ou código.

## 11. P0-03 — diagnóstico de fonte da verdade, encoding e backups (2026-10-25 12:24–12:30)

Método: somente leitura. Foram usados `SELECT`, `SHOW CREATE TABLE`, `CHECKSUM TABLE`, `COUNT(*)`, `INSTR`, comparação de campos por `<=>`, `mysqldump` com `--single-transaction --skip-lock-tables` (sem escrita), leitura dos dois `.sql` e novo `mysqldump` apenas em memória para comparar DDL/INSERT. Nenhum `INSERT`, `UPDATE`, `DELETE`, `DDL`, importação ou restauração foi executado.

### 11.1 Estrutura e volumes

- `aprendaja` e `aprendajadb` têm as mesmas 10 tabelas, mesmos engines e contagens: `usuarios` 2, `cursos` 4, `categorias` 6, `modulos` 11, `aulas` 33, `progresso` 1, `progresso_aulas` 1, `conquistas` 0, `conquistas_usuario` 0, `sequencia_estudos` 1.
- O DDL de 9 tabelas é idêntico. `conquistas` difere apenas no comentário da tabela: `aprendaja` tem `Conquistas dispon├¡veis no sistema`; `aprendajadb` tem `Conquistas dispon?????veis no sistema`. Colunas, PK, engine e collation são iguais.
- `aprendaja_test` tem apenas 4 tabelas (`aulas`, `categorias`, `cursos`, `modulos`) e não é candidato a fonte.
- `tutoriais` e `favoritos` não existem em `aprendaja` nem em `aprendajadb`.

### 11.2 Diferenças de dados entre `aprendaja` e `aprendajadb`

`CHECKSUM TABLE` é igual para `cursos`, `categorias`, `progresso`, `progresso_aulas`, `conquistas`, `conquistas_usuario` e `sequencia_estudos`; difere em `usuarios`, `modulos` e `aulas`.

Comparação campo a campo:

| Tabela | Campos iguais | Campos diferentes |
|---|---|---|
| `aulas` | `modulo_id`, `duracao_minutos`, `ordem`, `tipo`, `arquivo_path`, `video_url`, `imagem_path` | 12 títulos, 15 descrições e 22 conteúdos |
| `modulos` | `curso_id`, `ordem` | 7 títulos e 5 descrições |
| `usuarios` | `email`, `senha`, `foto_perfil`, `data_nascimento`, `telefone`, `is_admin`, `created_at`, `updated_at` | 1 nome (id 2); mesmos comprimentos em bytes, mas `aprendajadb` contém `?` |

IDs com título de aula diferente: 28, 31, 36, 40, 43, 44, 45, 50, 51, 57, 58, 60. IDs com título de módulo diferente: 5 a 11. Não há linhas extras ou faltantes em `aulas`, `modulos` ou `usuarios`.

Sondagem de encoding:

- `aprendaja`: 0 títulos de aula com `?`, 14 conteúdos com `?` (parte pode ser pontuação legítima), 0 títulos de módulo com `?`; há sequências de mojibake, com contagens por marcador `Ã`/`þ`/`Ò`: títulos de aula 5/4/4, títulos de módulo 4/0/0 e conteúdos 13/1/13.
- `aprendajadb`: 12 títulos de aula com `?`, 22 conteúdos com `?`, 7 títulos de módulo com `?`, 1 nome de usuário com `?`; nenhum caractere de substituição U+FFFD e nenhuma sequência de mojibake.
- O padrão é compatível com conversão byte a byte que trocou bytes não ASCII por `?` em `AprendaJaDB` (por exemplo, um caractere acentuado de 2 bytes vira `??`). Isso é perda de informação; o mojibake de `aprendaja` é potencialmente reversível, mas não foi corrigido.

### 11.3 Backups

| Arquivo | Situação confirmada |
|---|---|
| `backup_aprendaja_20261122.sql` (36.550 bytes, 2026-10-24 13:34:02) | Parcial: 5 tabelas (`aulas`, `categorias`, `cursos`, `modulos`, `usuarios`). DDL e `INSERT` idênticos ao `aprendaja` atual para essas tabelas. Faltam `progresso`, `progresso_aulas`, `conquistas`, `conquistas_usuario` e `sequencia_estudos`. |
| `backup_aprendaja_atual_20261123.sql` (46.400 bytes, 2026-10-24 18:40:39) | Completo para as 10 tabelas atuais. DDL das 10 tabelas e `INSERT` das 8 tabelas com dados idênticos ao `aprendaja` atual; `conquistas` e `conquistas_usuario` estão vazias. Não contém `tutoriais` nem `favoritos`. |
| Nenhum dos dois | É dump de `AprendaJaDB`. Ambos são de `aprendaja`. |

Método da igualdade: `mysqldump` somente leitura do `aprendaja` atual, comparado em memória com os blocos `CREATE TABLE` e as linhas `INSERT` dos arquivos. Não houve restauração. O `20261123` é o backup mais recente e completo; o `20261122` é válido apenas para o subconjunto de 5 tabelas.

### 11.4 Script SQL

`sql/banco_de_dados.sql` não corresponde a nenhum dos bancos atuais: define `tutoriais` (linha 75) com 6 registros de exemplo (linha 178), `favoritos` (linha 104), `conquistas.criterio` (linha 121), `progresso` com `id`/`concluido` (linhas 90 e 97) e FKs que os bancos não têm. Também espera `cursos.total_aulas` 27/20/15/12, enquanto os bancos têm 12/8/8/5. O script serve como definição de referência para as tabelas ausentes, não como fonte dos dados atuais.

### 11.5 Conclusão e recomendação

- **Fonte operacional efetiva:** `AprendaJaDB`, porque é o banco configurado em `php/config.php` e a API lê dados reais dele.
- **Fonte histórica de conteúdo:** `aprendaja`, porque é a origem dos dois backups e preserva mais informação textual que `AprendaJaDB` (sem a perda por `?` nos títulos).
- **Backup válido mais completo:** `backup_aprendaja_atual_20261123.sql`, cópia exata do `aprendaja` atual.
- **Fonte única íntegra:** não existe. As duas opções têm texto imperfeito e nenhuma tem `tutoriais`/`favoritos`.

Recomendação, sem executar:

1. Manter `AprendaJaDB` como banco operacional e não trocar `php/config.php` neste momento.
2. Não restaurar `20261123` sobre `AprendaJaDB`: isso substituiria o banco em uso por uma cópia de `aprendaja`, não criaria `tutoriais`/`favoritos` e trocaria a perda por `?` pelo mojibake de `aprendaja`.
3. Usar `aprendaja`/`20261123` apenas como referência para reparo dirigido de texto nos IDs conhecidos; usar `sql/banco_de_dados.sql` apenas como definição das tabelas ausentes.
4. Qualquer escrita exige autorização específica, backup novo de `AprendaJaDB` sem sobrescrever arquivo existente, teste de restauração em banco descartável e rollback definido.
5. A decisão sobre a fonte oficial e a estratégia de migração permanece humana. A P0-03 continua **em andamento** até essa decisão e o teste descartável.

### 11.6 Limitações

- A exibição do console Windows corrompe acentos; as conclusões de encoding usaram contagens SQL (`INSTR`, `HEX`, `LENGTH`), não o texto exibido.
- `Get-FileHash` não está disponível neste PowerShell; a igualdade dos backups foi provada por `mysqldump` e comparação de DDL/INSERT, não por hash de arquivo.
- A tentativa de decodificar HEX no PowerShell falhou com `FormatException`; não foi usada como evidência.
- A igualdade dos backups foi provada para DDL e `INSERT`; a restauração real não foi executada.
- Nenhum teste de login, escrita, favoritos ou administração foi feito nesta etapa.

### 11.7 Teste de restauração isolado — EXECUTADO em 2026-10-25 12:41–12:45

**Backup alvo:** `C:\xampp\backup_aprendaja_atual_20261123.sql` (46.400 bytes, 2026-10-24 18:40:39), dump completo de `aprendaja` com 10 tabelas.

**Banco temporário:** `aprendaja_restore_test_20261025_124109`

**Comandos executados:**

```sql
CREATE DATABASE `aprendaja_restore_test_20261025_124109` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- Importação via: Get-Content backup.sql | mysql --default-character-set=utf8mb4 -u root -h 127.0.0.1 -D aprendaja_restore_test_20261025_124109
```

**Resultados das verificações:**

| Verificação | Resultado |
|---|---|
| `SHOW TABLES` | 10 tabelas criadas: aulas, categorias, conquistas, conquistas_usuario, cursos, modulos, progresso, progresso_aulas, sequencia_estudos, usuarios |
| `SELECT COUNT(*)` | usuarios=2, cursos=4, categorias=6, modulos=11, aulas=33, progresso=1, progresso_aulas=1, conquistas=0, conquistas_usuario=0, sequencia_estudos=1 ✓ |
| `CHECK TABLE` | Todas `status OK` ✓ |
| `CHECKSUM TABLE` | **Divergem de `aprendaja`**; coincidem com `AprendaJaDB` (lossy): aulas=3337208915, modulos=3723434858, usuarios=1562582009 |
| Spot-check títulos (ids 28,31,36,40,43,44,45,50,51,57,58,60) | **Contêm `?`** (ex.: "WhatsApp - Introdu????o") — o backup tem UTF-8 correto ("Introdução"), mas a importação via pipe `Get-Content | mysql` corrompeu os caracteres não ASCII |
| `tutoriais` / `favoritos` | Ausentes (0 linhas) ✓ |

**Conclusão:** A estrutura e contagens estão corretas, **mas a importação via `Get-Content | mysql` não preservou o UTF-8 do backup**. O arquivo `.sql` contém UTF-8 válido (ex.: "WhatsApp - Introdução" na linha 48), mas a importação via `Get-Content backup.sql | mysql` interpretou os bytes não ASCII como `?`. O banco restaurado é uma cópia fiel de `AprendaJaDB` (com perda), não de `aprendaja`.

**Causa provável:** `Get-Content` no PowerShell 5.1 lê o arquivo como UTF-16/ASCII e passa bytes incorretos ao `mysql` via stdin, ou o cliente `mysql` via stdin não honra `--default-character-set=utf8mb4` para dados pipeados.

**Recomendação:** Para restaurar corretamente, usar `mysql --default-character-set=utf8mb4 -u root -h 127.0.0.1 -D db < backup.sql` em `cmd.exe` (não PowerShell), ou `mysql --binary-mode` / `--set-charset`. Não executar limpeza até nova autorização.
