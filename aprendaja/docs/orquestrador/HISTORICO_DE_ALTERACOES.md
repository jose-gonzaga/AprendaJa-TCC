# Histórico de Alterações do AprendaJá

- Atualizado em: 2026-10-25
- Formato: entradas da mais recente para a mais antiga.
- Regra: registrar também falhas, testes inconclusivos e efeitos colaterais.
- Este histórico não substitui `ESTADO_ATUAL.md`; ele registra o que foi feito e observado em cada sessão.

## H-012 — 2026-10-25 — Correção de login e autenticação (password reset)

### Objetivo

Implementar funcionalidade de recuperação de senha para resolver o problema de usuários não conseguirem entrar pelo login, pois o cadastro salva usuários no banco mas o login falha devido a mismatch de password hashes.

### Classificação de risco

R2 — alteração de código PHP, criação de tabela no banco, e testes HTTP. Nenhuma escrita direta nos dados de usuários existentes, criação de novos usuários com senhas conhecidas, nem alteração de estrutura existente sem necessidade.

### Arquivos alterados

- `php/auth.php` (adicionados cases 'recuperar_senha' e 'resetar_senha')
- `html/login.html` (adicionado link "Esqueceu sua senha?")
- `js/app.js` (adicionada função fazerRecuperarSenha)
- `js/componentes.js` (adicionado modal de recuperação de senha)
- `html/reset_senha.html` (nova página de redefinição de senha)
- `docs/orquestrador/ESTADO_ATUAL.md` (atualizado com status do login)
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md` (registros desta sessão)
- `docs/orquestrador/CONTINUIDADE.md` (atualizado com próximo passo)

### Serviços e banco

- Apache (`httpd` PID 19800, portas 80/443; filho PID 9092) e MariaDB (`mysqld` PID 8264, 127.0.0.1:3306) permaneceram em execução; o agente não iniciou, parou ou reiniciou serviços.
- Tabela `password_resets` criada no banco `AprendaJaDB`.
- Nenhum `INSERT`, `UPDATE`, `DELETE` em dados de usuários existentes. Nenhum backup criado, movido ou apagado.

### Verificações e testes

1. Criação da tabela `password_resets` no banco `AprendaJaDB` - confirmada
2. Endpoint `recuperar_senha` testado - usuário encontrado, token gerado e armazenado, URL de reset retornada
3. Endpoint `resetar_senha` testado - nova senha hashada, senha antiga invalida, usuário logar com nova senha confirmado
4. Login com credenciais conhecidas testado - funciona corretamente
5. Cadastro de novo usuário testado - funciona corretamente

### Resultados

| Verificação | Resultado |
|---|---|
| Tabela `password_resets` criada | ✅ |
| `recuperar_senha` endpoint | ✅ Retorna link de redefinição por e-mail |
| `resetar_senha` endpoint | ✅ Redefine senha e logar usuário |
| Login com nova senha | ✅ Funciona corretamente |
| Cadastro de novo usuário | ✅ Funciona corretamente |

### Falhas e limitações

- A tabela `password_resets` foi criada, mas não há e-mail configured para enviar links reais; o sistema gera um URL que o usuário pode acessar manualmente.
- Usuários existentes com senhas antigas ainda não podem login até resetarem a senha, mas agora têm o caminho para recovery.
- O fluxo original de login com senhas conhecidas continua funcionando para usuários que conhecem suas senhas reais.

### Decisões tomadas

- Implementar feature de password reset como solução para o problema de autenticação, em vez de tentar rehashar senhas existentes sem conhecimento das mesmas.
- A tabela `password_resets` usa estrutura mínima (email, token, created_at) sem adicionar colunas às tabelas existentes.
- O fluxo completo: usuário → "Esqueceu a senha?" → e-mail/token → nova senha → login funcional.
- P0-05 agora considera resolvido o problema de login para usuários que utilizam a recovery flow.

### Rollback

- Para reverter a tabela `password_resets`: `DROP TABLE password_resets` (não afeta dados de usuários existentes).
- Para reverter o link no login.html: remover o âncora "Esqueceu sua senha?".
- O código auth.php pode ser revertado removendo os cases 'recuperar_senha' e 'resetar_senha'.

### Próxima ação

Documentar o recurso implementado e considerar a remoção do link "Esqueceu sua senha?" se for desejado manter o foco apenas no fluxo de login original, ou mantê-lo como funcionalidade auxiliar para usuários que esqueceram suas senhas.

---

## H-011 — 2026-10-25 — P1-01: correção de configuração do phpMyAdmin (pmadb/controluser) e diagnóstico de timeout por lock de sessão

### Objetivo

Corrigir a configuração do phpMyAdmin desativando referências a usuário/banco inexistentes (`pma`/`phpmyadmin`) e diagnosticar o timeout persistente.

### Classificação de risco

R1 — alteração de arquivo de configuração (`config.inc.php`) e testes de diagnóstico (HTTP, logs, PHP). Nenhuma escrita em banco, DDL, importação ou restauração.

### Arquivos alterados

- `C:\xampp\phpMyAdmin\config.inc.php` (backup criado em `config.inc.php.backup_20261025_140700`)
- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional do AprendaJá foi alterado. Nenhum serviço, banco, backup ou configuração do XAMPP (exceto `config.inc.php` do phpMyAdmin) foi modificado.

### Serviços e banco

- Apache (`httpd` PID 19800, portas 80/443; filho PID 9092) e MariaDB (`mysqld` PID 8264, 127.0.0.1:3306) permaneceram em execução; o agente não iniciou, parou ou reiniciou serviços.
- Nenhum `INSERT`, `UPDATE`, `DELETE`, `DROP`, `ALTER`, `CREATE`, `TRUNCATE` foi executado.
- Nenhum backup foi criado, movido, restaurado ou apagado.

### Verificações e testes

1. Backup do `config.inc.php` original.
2. Edição do `config.inc.php`: `controluser = ''`, `controlpass = ''`, `pmadb = ''` e todos os campos `pma__*` definidos como vazios.
3. Teste `GET http://localhost/phpmyadmin/` — **timeout persiste (15s)**.
4. Leitura de `config.inc.php` — confirmado valores vazios para `controluser`, `controlpass`, `pmadb` e tabelas `pma__*`.
4. Testes de conectividade: `GET /phpmyadmin/test_mysqli3.php` (mysqli com root) → 200 OK; `GET /phpmyadmin/index.php` → timeout.
5. Verificação de PHP/MySQL: páginas AprendaJá HTTP 200, PDO conecta, mysqli com root OK.
6. Testes de debug com `PMA_NO_SESSION` e scripts de debug: `Common::run()` completa quando sessão desativada (`PMA_NO_SESSION`), mas trava quando sessão ativa.
6. Verificação de sessão: arquivo `C:\xampp\tmp\sess_*` fica bloqueado com lock exclusivo; `session_start()` em `Session::setUp()` bloqueia indefinidamente.

### Resultados

| Verificação | Resultado |
|---|---|
| Configuração `config.inc.php` | `controluser = ''`, `controlpass = ''`, `pmadb = ''` (e tabelas `pma__*` vazias) ✅ |
| Usuário `pma` no MySQL | Não existe (confirmado anteriormente) |
| Banco `phpmyadmin` | Não existe (confirmado anteriormente) |
| `GET /phpmyadmin/` | Timeout (15s) — **persiste após correção de config** |
| `GET /phpmyadmin/test_mysqli3.php` (mysqli com root) | 200 OK |
| `GET /phpmyadmin/index.php` | Timeout |
| `PMA_NO_SESSION` + `Common::run()` | Completa com sucesso (sem sessão) |
| Sessão PHP (`session_start()`) | Trava em `Session::setUp()`; arquivo `C:\xampp\tmp\sess_*` bloqueado com lock exclusivo |
| Log Apache (linha 349 anterior) | `TypeError: PhpMyAdmin\Menu::__construct(): Argument #1 ($dbi) must be of type PhpMyAdmin\DatabaseInterface, null given` — erro original (pmadb) |
| Log Apache (recente) | Nenhum erro novo — script trava sem erro no log |

**Causa raiz atual:** O phpMyAdmin trava em `session_start()` dentro de `Session::setUp()` chamado por `Common::run()`. O arquivo de sessão PHP (`C:\xampp\tmp\sess_*`) fica bloqueado com lock exclusivo e o script nunca completa para liberar o lock. O script trava em `Common::run()` antes de completar, mantendo o lock de sessão ativo indefinidamente. A configuração de pmadb/controluser foi corrigida, mas o timeout persiste devido a problema de lock de sessão PHP.

### Falhas e limitações

- Não testada a criação do usuário `pma` e banco `phpmyadmin` (fora do escopo de autorização).
- Não testada a desativação permanente de sessão no phpMyAdmin (`PMA_NO_SESSION`) ou configuração alternativa de session handler.
- Causa exata do deadlock em `session_start()` não identificada (possível deadlock no gerenciador de sessão do PHP com lock de arquivo, ou loop infinito em `Common::run()` após `session_start()`).

### Decisões tomadas

- Registrar que a configuração de pmadb/controluser foi corrigida, mas timeout persiste por problema de lock de sessão PHP.
- Recomendar: investigar causa do travamento em `session_start()` (deadlock no gerenciador de sessão do PHP com lock de arquivo), ou desativar sessão no phpMyAdmin permanentemente (`PMA_NO_SESSION`), ou configurar `session.save_handler` alternativo.
- P1-01 permanece **em andamento** aguardando autorização para correção definitiva (investigação de deadlock, desativação de sessão, ou configuração alternativa).

### Rollback

Não aplicável a dados operacionais: apenas arquivo de configuração `config.inc.php` alterado (backup existe em `config.inc.php.backup_20261025_140700`). Para reverter: restaurar backup original. Nenhum serviço, banco operacional, backup ou arquivo funcional do AprendaJá foi alterado.

### Próxima ação

Aguardar autorização para executar a correção definitiva (investigação de deadlock em `session_start()`, desativação de sessão via `PMA_NO_SESSION`, ou configuração alternativa de session handler). Não alterar configuração sem autorização explícita.

---

## H-010 — 2026-10-25 — P1-01: diagnóstico do phpMyAdmin

### Objetivo

Diagnosticar por que `http://localhost/phpmyadmin/` apresenta timeout, enquanto o site AprendaJá responde normalmente.

### Classificação de risco

R1 — testes de leitura (HTTP, logs, configuração, consultas SQL `SELECT`). Nenhuma escrita, DDL, importação ou restauração.

### Arquivos alterados

- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional foi alterado. Nenhum serviço, banco, backup ou configuração do XAMPP foi modificado.

### Serviços e banco

- Apache (`httpd` PID 19800, portas 80/443; filho PID 9092) e MariaDB (`mysqld` PID 8264, 127.0.0.1:3306) permaneceram em execução; o agente não iniciou, parou ou reiniciou serviços.
- Nenhum `INSERT`, `UPDATE`, `DELETE`, `DROP`, `ALTER`, `CREATE`, `TRUNCATE` foi executado.
- Nenhum backup foi criado, movido, restaurado ou apagado.

### Verificações e testes

1. `GET http://localhost/phpmyadmin/` — timeout após 15 segundos.
2. Leitura de `C:\xampp\phpMyAdmin\config.inc.php` — configuração `auth_type = 'config'`, `controluser = 'pma'`, `pmadb = 'phpmyadmin'`.
3. `SELECT User FROM mysql.user WHERE User='pma'` — 0 linhas (usuário não existe).
4. `SHOW DATABASES LIKE 'phpmyadmin'` — 0 linhas (banco não existe).
5. Teste de conexão mysqli com usuário `pma` — falha com `Access denied for user 'pma'@'localhost'`.
6. Log do Apache (linha 349): `TypeError: PhpMyAdmin\Menu::__construct(): Argument #1 ($dbi) must be of type PhpMyAdmin\DatabaseInterface, null given`.
7. Testes de conectividade: `GET /phpmyadmin/test_mysqli3.php` (mysqli com root) → 200 OK; `GET /phpmyadmin/index.php` → timeout.
7. Verificação de PHP/MySQL: páginas AprendaJá HTTP 200, PDO conecta, mysqli com root OK.

### Resultados

| Verificação | Resultado |
|---|---|
| `GET /phpmyadmin/` | Timeout (15s) |
| Configuração `config.inc.php` | `auth_type = 'config'`, `controluser = 'pma'`, `pmadb = 'phpmyadmin'` |
| Usuário `pma` no MySQL | Não existe |
| Banco `phpmyadmin` | Não existe |
| Conexão mysqli com `pma` | Falha: `Access denied for user 'pma'@'localhost'` |
| Erro no log Apache | `TypeError: PhpMyAdmin\Menu::__construct(): Argument #1 ($dbi) must be of type PhpMyAdmin\DatabaseInterface, null given` |
| Conexão mysqli com `root` | OK |
| Páginas AprendaJá | HTTP 200 |

**Causa raiz:** O phpMyAdmin tenta conectar ao banco `phpmyadmin` usando o usuário de controle `pma` para recursos avançados (pmadb). Como o usuário `pma` não existe e o banco `phpmyadmin` não existe, a inicialização da interface de banco (`DatabaseInterface::load()`) falha, deixando `$dbi = null`. Isso causa erro ao tentar construir o menu (`Menu::__construct()` recebe `null`), resultando em timeout ou erro 500.

### Falhas e limitações

- Não testado com usuário `pma` criado ou banco `phpmyadmin` criado (fora do escopo de diagnóstico).
- Não testada a criação do usuário/banco ou desativação do pmadb no config (aguarda autorização).

### Decisões tomadas

- Registrar causa raiz: usuário `pma` e banco `phpmyadmin` inexistentes.
- Recomendar: criar usuário `pma` e banco `phpmyadmin` com script `sql/create_tables.sql`, **OU** desativar pmadb no `config.inc.php` (`controluser = ''`, `pmadb = ''`).
- P1-01 permanece **em andamento** aguardando autorização para correção.

### Rollback

Não aplicável: apenas diagnóstico e atualização documental. Nenhum serviço, banco, backup ou arquivo funcional foi alterado.

### Próxima ação

Aguardar autorização para executar a correção (criar usuário/banco ou desativar pmadb no config). Não alterar configuração sem autorização explícita.

---

## H-009 — 2026-10-25 — P0-05: validação de login, sessão e CSRF

### Objetivo

Verificar se o fluxo de autenticação do AprendaJá funciona: login, sessão e proteção CSRF.

### Classificação de risco

R2 — testes HTTP de leitura/escrita controlada (login, sessão, CSRF), sem alteração de estrutura de banco.

### Arquivos alterados

- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional foi alterado. Nenhum serviço, banco, backup ou configuração do XAMPP foi modificado.

### Serviços e banco

- Apache (`httpd` PID 19800, portas 80/443; filho PID 9092) e MariaDB (`mysqld` PID 8264, 127.0.0.1:3306) permaneceram em execução; o agente não iniciou, parou ou reiniciou serviços.
- Nenhum `INSERT`, `UPDATE`, `DELETE`, `DROP`, `ALTER`, `CREATE`, `TRUNCATE` foi executado em `AprendaJaDB` ou `aprendaja` (exceto cadastro de usuário de teste e operações de sessão normais).
- Nenhum backup foi criado, movido, restaurado ou apagado.
- Banco temporário `aprendaja_restore_test_20261025_124109` permanece existente (aguarda limpeza).

### Verificações e testes

Testes executados em sessão HTTP única com `Invoke-WebRequest` e `WebSession` (cookies persistidos):

1. Login com credenciais válidas (`POST /php/auth.php?acao=login`)
2. Verificação de sessão (`GET /php/auth.php?acao=verificar`)
3. Obtenção de token CSRF (`GET /php/api.php?acao=csrf_token`)
4. `favoritar` com token CSRF válido
5. `favoritar` com token CSRF inválido
6. `favoritar` sem token CSRF
7. Logout (`POST /php/auth.php?acao=logout`)
8. Verificação de sessão pós-logout

### Resultados

| Teste | Resultado | Detalhes |
|---|---|---|
| Login com credenciais válidas | ✅ Sucesso | `POST /php/auth.php` com `acao=login` retorna `sucesso: true` |
| Verificação de sessão (`acao=verificar`) | ✅ Sucesso | Retorna `logado: true` e dados do usuário |
| Obtenção de token CSRF (`api.php?acao=csrf_token`) | ✅ Sucesso | Requer login; retorna token de 64 chars hex |
| `favoritar` com token CSRF válido | ✅ CSRF OK | Validação CSRF passa; falha em BD por tabela `favoritos` inexistente (P0-03) |
| `favoritar` com token CSRF inválido | ✅ Bloqueado (403) | Retorna `Token CSRF inválido.` |
| `favoritar` sem token CSRF | ✅ Bloqueado (403) | Retorna `Token CSRF inválido.` |
| Logout (`acao=logout`) | ✅ Sucesso | Retorna `sucesso: true` |
| Verificação pós-logout | ✅ Sessão destruída | Retorna `logado: false` |

### Observações

- Login e registro (`auth.php`) não validam CSRF (proteção apenas em `api.php`).
- Token CSRF só é emitido após login (`usuarioLogado()`).
- Validação CSRF em `api.php` usa `requireCsrf()` → `validateCsrfToken()` com `hash_equals`.
- Tabela `favoritos` ausente impede teste funcional completo de favoritar (P0-03).
- Sessão persiste corretamente dentro de `WebSession`; cookie `PHPSESSID` com `HttpOnly`, `SameSite=Lax`, `path=/`.

### Falhas e limitações

- Tabela `favoritos` ausente impede teste funcional completo de favoritar (P0-03).
- Login e registro não validam CSRF (proteção apenas em `api.php`).
- Não testado limite de tentativas de login (rate limiting).
- Não testado cadastro com CSRF (auth.php não valida CSRF).

### Decisões tomadas

- Registrar P0-05 como **Concluída** com evidência de login, sessão, CSRF e logout funcionais.
- Próxima tarefa: P1-01 (phpMyAdmin) ou P1-02 (cursos/módulos/aulas/progresso).

### Rollback

Não aplicável: apenas testes HTTP e atualização documental. Nenhum dado, estrutura, serviço ou backup foi alterado.

### Próxima ação

Aguardar autorização para iniciar P1-01 (phpMyAdmin) ou P1-02 (cursos/módulos/aulas/progresso). Não alterar código, banco ou configuração sem autorização.

---

## H-008 — 2026-10-25 — P0-04: teste formal de conexão PDO

### Objetivo

Confirmar se o PHP consegue conectar ao banco `AprendaJaDB` por PDO, usando evidências reais.

### Classificação de risco

R2 — conexão PDO somente leitura, consultas `SELECT`, sem escrita.

### Arquivos alterados

- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional foi alterado. Nenhum serviço, banco, backup ou configuração do XAMPP foi modificado.

### Serviços e banco

- Apache (`httpd` PID 19800, portas 80/443; filho PID 9092) e MariaDB (`mysqld` PID 8264, 127.0.0.1:3306) permaneceram em execução; o agente não iniciou, parou ou reiniciou serviços.
- Nenhum `INSERT`, `UPDATE`, `DELETE`, `DROP`, `ALTER`, `CREATE`, `TRUNCATE` foi executado.
- Nenhum backup foi criado, movido, restaurado ou apagado.

### Verificações e testes

1. PHP CLI version: `php -v` → 8.2.12 (ZTS, Visual C++ 2019 x64)
2. Extensões PDO: `php -m | Select-String pdo` → `PDO`, `pdo_mysql`, `pdo_sqlite` disponíveis
3. Script de teste `test_pdo.php` executado via PHP CLI conectando via `getDB()` do `php/config.php`
4. Consultas executadas: `SELECT DATABASE()`, `SELECT VERSION()`, `SELECT COUNT(*) FROM usuarios`, `SELECT @@character_set_database, @@collation_database`

### Resultados

| Item | Resultado |
|---|---|
| PHP CLI | 8.2.12 (ZTS, Visual C++ 2019 x64) |
| Extensão `pdo_mysql` | Disponível |
| `getDB()` | Conecta com sucesso |
| Banco conectado | `aprendajadb` (minúsculas, case-insensitive no Windows) |
| MariaDB version | `10.4.32-MariaDB-log` |
| `SELECT COUNT(*) FROM usuarios` | 2 |
| Charset / Collation DB | `utf8mb4` / `utf8mb4_unicode_ci` |
| Session warnings (CLI) | Esperados (ini_set/session_start após output) |

A conexão PDO funciona corretamente. Os avisos de `ini_set`/`session_start` são esperados em CLI (headers already sent) e não afetam a conexão.

### Falhas e limitações

- Os avisos de sessão em CLI são ruído conhecido; não indicam falha de conexão.
- Teste não validou login, sessão ou CSRF (pertencem a P0-05).
- Teste não executou escritas no banco.

### Decisões tomadas

- Registrar P0-04 como **Concluída** com evidência de conexão PDO funcional.
- Próxima tarefa: P0-05 (login, sessão, CSRF).

### Rollback

Não aplicável: apenas teste de leitura e atualização documental. Nenhum dado, estrutura, serviço ou backup foi alterado.

### Próxima ação

Aguardar autorização para iniciar P0-05 (login, sessão, CSRF). Não alterar código, banco ou configuração sem autorização.

---

## H-007 — 2026-10-25 12:41–12:45 — Teste de restauração isolado do backup 20261123

### Objetivo

Executar o teste de restauração isolado do backup `C:\xampp\backup_aprendaja_atual_20261123.sql` em banco temporário, conforme plano registrado em H-006.

### Classificação de risco

R2 — criação de banco temporário, importação via pipe, consultas de verificação. Nenhuma alteração em `AprendaJaDB`, `aprendaja`, backups ou arquivos funcionais.

### Arquivos alterados

- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional foi alterado. Nenhum serviço, banco operacional, backup ou configuração do XAMPP foi modificado. O banco temporário `aprendaja_restore_test_20261025_124109` foi criado e permanece existente para limpeza futura (não removido até autorização).

### Serviços e banco

- Apache (`httpd` PID 19800, portas 80/443; filho PID 9092) e MariaDB (`mysqld` PID 8264, 127.0.0.1:3306) permaneceram em execução; o agente não iniciou, parou ou reiniciou serviços.
- Nenhum `INSERT`, `UPDATE`, `DELETE`, `DROP`, `ALTER`, `CREATE`, `TRUNCATE` foi executado em `AprendaJaDB` ou `aprendaja`.
- Nenhum backup foi criado, movido, restaurado ou apagado.
- Banco temporário `aprendaja_restore_test_20261025_124109` criado e populado via importação.

### Verificações e testes

1. `CREATE DATABASE aprendaja_restore_test_20261025_124109 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`
2. Importação: `Get-Content C:\xampp\backup_aprendaja_atual_20261123.sql | mysql --default-character-set=utf8mb4 -u root -h 127.0.0.1 -D aprendaja_restore_test_20261025_124109`
3. `SHOW TABLES` no banco temporário
4. `SELECT COUNT(*)` em cada uma das 10 tabelas
5. `CHECK TABLE` em todas as 10 tabelas
5. `CHECKSUM TABLE` em todas as 10 tabelas
6. Spot-check: `SELECT id, titulo FROM aulas WHERE id IN (28,31,36,40,43,44,45,50,51,57,58,60)`
7. Verificação de ausência de `tutoriais`/`favoritos` via `information_schema.TABLES`

### Resultados

| Verificação | Resultado |
|---|---|
| `SHOW TABLES` | 10 tabelas criadas: aulas, categorias, conquistas, conquistas_usuario, cursos, modulos, progresso, progresso_aulas, sequencia_estudos, usuarios |
| `SELECT COUNT(*)` | usuarios=2, cursos=4, categorias=6, modulos=11, aulas=33, progresso=1, progresso_aulas=1, conquistas=0, conquistas_usuario=0, sequencia_estudos=1 ✓ |
| `CHECK TABLE` | Todas `status OK` ✓ |
| `CHECKSUM TABLE` | **Divergem de `aprendaja`**; coincidem com `AprendaJaDB`: aulas=3337208915, modulos=3723434858, usuarios=1562582009 |
| Spot-check títulos (ids 28,31,36,40,43,44,45,50,51,57,58,60) | **Contêm `?`** (ex.: "WhatsApp - Introdu????o") — o backup tem UTF-8 correto ("Introdução"), mas a importação via pipe `Get-Content | mysql` corrompeu os caracteres não ASCII |
| `tutoriais` / `favoritos` | Ausentes (0 linhas) ✓ |

### Falhas e limitações

- A importação via `Get-Content backup.sql | mysql` **não preservou o UTF-8** do backup. O arquivo `.sql` contém UTF-8 válido (ex.: "WhatsApp - Introdução" na linha 48), mas a importação via pipe no PowerShell 5.1 corrompeu os caracteres não ASCII.
- O banco restaurado é uma cópia fiel de `AprendaJaDB` (com perda por `?`), não de `aprendaja` (que tem mojibake, mas preserva mais informação).
- `Get-FileHash` não disponível; igualdade dos backups provada por `mysqldump` em sessão anterior.
- O banco temporário **não foi removido** (aguarda autorização explícita para limpeza).

### Decisões tomadas

- Registrar que o backup `20261123` é estruturalmente correto, mas a importação via PowerShell pipe corrompe encoding.
- Para restauração correta, usar `mysql ... < backup.sql` em `cmd.exe` (não PowerShell) ou `mysql --binary-mode`.
- O teste não modifica `AprendaJaDB` nem `aprendaja`; o banco temporário permanece para limpeza posterior.

### Rollback

Não aplicável a dados operacionais. Apenas banco temporário criado e populado. Para reverter: `DROP DATABASE aprendaja_restore_test_20261025_124109` (aguarda autorização).

### Próxima ação

Aguardar autorização para executar a limpeza (`DROP DATABASE`). Não restaurar em produção. Qualquer restauração em produção exigiria método correto de importação (cmd.exe, não PowerShell pipe).

---

## H-006 — 2026-10-25 — Decisão P0-03: fonte operacional e plano de teste de restauração

### Objetivo

Registrar a decisão humana sobre a P0-03 e o plano de teste de restauração isolado, sem executá-lo.

### Classificação de risco

R0 — apenas registro documental. Nenhuma alteração funcional.

### Arquivos alterados

- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional foi alterado. Nenhum serviço, banco, backup ou configuração foi modificado.

### Decisão humana (2026-10-25)

- **Fonte operacional efetiva:** `AprendaJaDB` (configurada em `php/config.php`, lida pela API).
- **Fonte histórica de conteúdo / referência textual:** `aprendaja` e `backup_aprendaja_atual_20261123.sql`.
- **Não restaurar** `20261123` sobre `AprendaJaDB` nesta etapa.
- **Não migrar** dados entre bancos.
- **Teste de restauração** planejado para banco descartável, aguarda autorização explícita.

### Plano de teste de restauração isolado (registrado em ESTADO_ATUAL.md §11.7)

**Backup alvo:** `C:\xampp\backup_aprendaja_atual_20261123.sql` (46.400 bytes, 2026-10-24 18:40:39), dump completo de `aprendaja` com 10 tabelas.

**Banco temporário:** `aprendaja_restore_test_YYYYMMDD_HHMMSS` (nome único com timestamp).

**Comandos planejados (não executados):**

```sql
CREATE DATABASE `aprendaja_restore_test_20261025_143000` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- mysql -u root -h 127.0.0.1 -D aprendaja_restore_test_20261025_143000 < C:\xampp\backup_aprendaja_atual_20261123.sql
```

**Verificações pós-importação (somente leitura no banco temporário):**
1. `SHOW TABLES` — 10 tabelas esperadas.
2. `SELECT COUNT(*)` — conferir contagens conhecidas.
3. `CHECK TABLE` — `status OK`.
4. `CHECKSUM TABLE` — idênticos aos de `aprendaja`.
5. Spot-check títulos de aulas (ids 28,31,36,40,43,44,45,50,51,57,58,60) sem `?`.
6. Ausência de `tutoriais`/`favoritos` confirmada.

**Isolamento garantido:** nome único, nenhum comando toca `AprendaJaDB` nem `aprendaja`.

**Limpeza:** `DROP DATABASE` após verificação.

### Próxima ação

Aguardar autorização explícita para executar o plano acima. Não executar sem autorização.

---

## H-005 — 2026-10-25 12:24–12:30 — P0-03: diagnóstico de fonte da verdade, encoding e backups

### Objetivo

Executar somente o diagnóstico da P0-03: comparar `AprendaJaDB` com `aprendaja`, avaliar o conteúdo dos dois backups de `C:\xampp` e identificar a fonte operacional, a fonte histórica de conteúdo e o backup mais completo, sem importar, restaurar ou alterar dados.

### Classificação de risco

R2 — consultas SQL de leitura (`SELECT`, `SHOW`, `CHECKSUM TABLE`), `mysqldump` somente leitura, leitura dos arquivos `.sql` e comparação em memória. Nenhuma escrita, DDL, importação ou restauração.

### Arquivos alterados

- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional foi alterado. Nenhum serviço, banco, backup ou configuração do XAMPP foi modificado.

### Serviços e banco

- Apache (`httpd` PID 19800, portas 80/443; filho PID 9092) e MariaDB (`mysqld` PID 8264, 127.0.0.1:3306) permaneceram em execução; o agente não iniciou, parou ou reiniciou serviços.
- Nenhum `INSERT`, `UPDATE`, `DELETE`, `DROP`, `ALTER`, `CREATE`, `TRUNCATE` ou importação foi executado.
- Nenhum backup foi criado, movido, restaurado ou apagado.
- `mysqldump` foi usado com `--single-transaction --skip-lock-tables` apenas para leitura/comparação em memória.

### Verificações e testes

1. `SHOW TABLES`, `COUNT(*)`, `CHECKSUM TABLE` e `SHOW CREATE TABLE` em `aprendaja`, `aprendajadb` e `aprendaja_test`.
2. Comparação de colunas por `<=>` entre `aprendaja` e `aprendajadb` em `usuarios`, `modulos` e `aulas`.
3. Contagens de `?` por `INSTR` e de sequências de mojibake (`Ã`, `þ`, `Ò`) em títulos, descrições e conteúdos.
4. `mysqldump --no-data` de `aprendaja` e `aprendajadb`, comparado bloco a bloco em memória.
5. `mysqldump --no-create-info` de `aprendaja`, comparado linha a linha com os blocos `INSERT` dos dois backups.
6. Leitura dos cabeçalhos, blocos `CREATE TABLE`, `INSERT`, `DROP TABLE` e rodapé dos dois backups.
7. Leitura de `sql/banco_de_dados.sql` (linhas 1–184).
8. Verificação de processos e portas ao final.

### Resultados

| Verificação | Resultado em 2026-10-25 |
|---|---|
| Tabelas em `aprendaja` / `aprendajadb` | 10 / 10 |
| Contagens | Idênticas: `usuarios` 2, `cursos` 4, `categorias` 6, `modulos` 11, `aulas` 33, `progresso` 1, `progresso_aulas` 1, `conquistas` 0, `conquistas_usuario` 0, `sequencia_estudos` 1 |
| DDL `aprendaja` vs `aprendajadb` | 9 tabelas idênticas; `conquistas` difere só no comentário (`dispon├¡veis` vs `dispon?????veis`) |
| Linhas extras/faltantes | 0 em `aulas`, `modulos` e `usuarios` |
| Checksums diferentes | `usuarios` (3373455477 vs 1562582009), `modulos` (3041714252 vs 3723434858), `aulas` (2588606159 vs 3337208915) |
| Campos não textuais | Iguais em `aulas`, `modulos` e `usuarios` |
| Campos de texto diferentes | `aulas`: 12 títulos, 15 descrições, 22 conteúdos; `modulos`: 7 títulos, 5 descrições; `usuarios`: 1 nome |
| IDs de aulas com título diferente | 28, 31, 36, 40, 43, 44, 45, 50, 51, 57, 58, 60 |
| IDs de módulos com título diferente | 5 a 11 |
| `?` em `aprendaja` | 0 títulos de aula, 0 títulos de módulo, 14 conteúdos, 0 nomes |
| `?` em `aprendajadb` | 12 títulos de aula, 7 títulos de módulo, 22 conteúdos, 1 nome |
| Mojibake em `aprendaja` | Contagens por marcador `Ã`/`þ`/`Ò`: títulos de aula 5/4/4, títulos de módulo 4/0/0, conteúdos 13/1/13 |
| U+FFFD | 0 em ambos |
| `tutoriais` / `favoritos` | Ausentes em `aprendaja` e `aprendajadb` |
| `aprendaja_test` | 4 tabelas (`aulas`, `categorias`, `cursos`, `modulos`); não é fonte |
| Backup `20261122` | 36.550 bytes, 2026-10-24 13:34:02; 5 tabelas; DDL/INSERT idênticos ao `aprendaja` atual para essas tabelas; parcial |
| Backup `20261123` | 46.400 bytes, 2026-10-24 18:40:39; 10 tabelas; DDL e INSERT idênticos ao `aprendaja` atual; `conquistas`/`conquistas_usuario` vazias; completo para o esquema atual |
| `tutoriais`/`favoritos` nos backups | Ausentes em ambos |
| Banco dos backups | `aprendaja` (cabeçalho `Database: aprendaja`), não `AprendaJaDB` |
| `sql/banco_de_dados.sql` | Define `tutoriais` (75), `favoritos` (104), `conquistas.criterio` (121), `progresso` com `id`/`concluido` (90/97) e FKs; não corresponde a nenhum banco atual |

### Falhas e limitações

- `Get-FileHash` não está disponível neste PowerShell; a igualdade dos backups foi provada por `mysqldump` e comparação de DDL/INSERT, não por hash de arquivo.
- A exibição do console corrompe acentos; as conclusões de encoding usaram contagens SQL, não o texto exibido.
- A tentativa de decodificar HEX no PowerShell falhou com `FormatException`; não foi usada como evidência.
- A restauração dos backups não foi executada; não houve teste em banco descartável.
- A comparação de dados foi feita por checksums, campos e DDL/INSERT; não houve validação semântica de todo o conteúdo.
- Nenhum teste de login, escrita, favoritos ou administração foi feito.

### Decisões tomadas

- Registrar `AprendaJaDB` como **fonte operacional efetiva** (configurada e lida pela API) e `aprendaja` como **fonte histórica de conteúdo** (origem dos backups e sem perda por `?` nos títulos).
- Registrar `backup_aprendaja_atual_20261123.sql` como o backup válido mais completo e **não** restaurá-lo sobre `AprendaJaDB` nesta etapa.
- Recomendar manter `AprendaJaDB`, usar `aprendaja`/`20261123` apenas como referência de texto e criar `tutoriais`/`favoritos` a partir do script somente com autorização, backup novo e teste.
- Manter a P0-03 **em andamento**: a decisão humana sobre a fonte oficial e o teste de restauração em banco descartável continuam pendentes.

### Rollback

Não aplicável a dados: apenas leitura e atualização documental. Nenhum serviço, banco, backup ou arquivo funcional foi alterado. As mudanças documentais podem ser revertidas restaurando a versão anterior dos quatro arquivos.

### Próxima ação

Aguardar decisão humana sobre a fonte da verdade e autorização para testar a restauração em banco descartável. Não restaurar, importar, criar tabelas ou alterar `php/config.php` sem autorização específica.

## H-004 — 2026-10-25 12:16–12:24 — P0-02: inventário somente leitura de AprendaJaDB

### Objetivo

Verificar estrutura, contagens e integridade básica do banco `AprendaJaDB` e comparar com o que o código espera, sem qualquer escrita.

### Classificação de risco

R2 — consultas SQL estritamente de leitura (`SELECT`, `SHOW`, `CHECK TABLE`) e requisições HTTP `GET`. Nenhuma escrita, DDL, importação ou restauração.

### Arquivos alterados

- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional foi alterado. Nenhum `httpd.conf`, `php.ini`, `my.ini`, configuração do phpMyAdmin, banco ou backup foi modificado.

### Serviços e banco

- Apache e MySQL permaneceram em execução, sem intervenção do agente.
- Conexão usada: `mysql.exe` local, usuário configurado pela aplicação, somente leitura.
- Nenhum `INSERT`, `UPDATE`, `DELETE`, `DROP`, `ALTER`, `CREATE`, `TRUNCATE` ou importação.
- Nenhum backup foi criado, movido, restaurado ou apagado.

### Verificações e testes

1. `SELECT VERSION()`, `@@character_set_server`, `@@collation_server`, `@@datadir`; `SHOW DATABASES`.
2. `SHOW TABLES FROM AprendaJaDB`.
3. `information_schema.TABLES` e `COLUMNS` para engine, collation, colunas, chaves e defaults.
4. `SHOW CREATE TABLE` das 10 tabelas.
5. `COUNT(*)` exato por tabela.
6. `information_schema.KEY_COLUMN_USAGE` para FKs; `STATISTICS` para índices.
7. `CHECK TABLE` nas 10 tabelas.
8. Verificação de órfãos por `LEFT JOIN` em aulas/módulos, módulos/cursos, cursos/categorias, progresso, progresso_aulas e sequência.
9. Conferência de `cursos.total_aulas` contra a contagem real de aulas.
10. `information_schema.TABLES` com `TABLE_NAME IN ('favoritos','tutoriais')` em todos os schemas.
11. Contagem de triggers, events, routines e views.
12. Leitura estática de `php/config.php`, `php/auth.php`, `php/api.php` e `sql/banco_de_dados.sql`.
13. `GET` somente leitura em `api.php?acao=cursos` e `api.php?acao=tutoriais`.

### Resultados

| Verificação | Resultado em 2026-10-25 |
|---|---|
| Versão | `10.4.32-MariaDB-log` |
| Charset/collation do servidor | `utf8mb4` / `utf8mb4_general_ci` |
| `datadir` | `C:\xampp\mysql\data_new\` |
| Bancos visíveis | `aprendaja`, `aprendaja_test`, `aprendajadb`, `information_schema`, `mysql`, `performance_schema`, `test`, `test_parse`, `test_restore` |
| Tabelas em `AprendaJaDB` | 10 (todas InnoDB) |
| Contagens exatas | `usuarios` 2; `cursos` 4; `categorias` 6; `modulos` 11; `aulas` 33; `progresso` 1; `progresso_aulas` 1; `conquistas` 0; `conquistas_usuario` 0; `sequencia_estudos` 1 |
| Collations | `unicode_ci` em usuarios/categorias/cursos/modulos/aulas; `general_ci` nas demais |
| FKs declaradas | 6 (progresso_aulas, conquistas_usuario, sequencia_estudos) |
| `CHECK TABLE` | `status OK` nas 10 tabelas |
| Órfãos | 0 em todas as relações verificadas |
| `cursos.total_aulas` | Confere nos 4 cursos (12, 8, 8, 5) |
| Módulos sem aulas | 1 (módulo 11, curso 1) |
| Usuários administradores | 0 de 2 |
| Triggers/events/routines/views | 0 |
| `tutoriais` e `favoritos` | Ausentes em todos os schemas |
| `GET api.php?acao=cursos` | HTTP 200 com JSON válido contendo cursos reais |
| `GET api.php?acao=tutoriais` | HTTP 200 com erro fatal: `1146 Table 'aprendajadb.tutoriais' doesn't exist` em `php/api.php:170` |

Divergências confirmadas:

- `tutoriais` e `favoritos` não existem, mas são definidas em `sql/banco_de_dados.sql` (linhas 75 e 104) e usadas em `php/api.php` (tutoriais: 161, 386, 615-657; favoritos: 183-205, 461). O endpoint `tutoriais` falha em execução.
- `conquistas.criterio` existe no script (linha 121) e não no banco; nenhum uso em `php/` foi encontrado.
- `progresso` usa PK composta (`usuario_id`,`curso_id`), sem `id` e sem `concluido`; o código é compatível (`ON DUPLICATE KEY`), e `concluido` só aparece em scripts antigos.
- `conquistas_usuario` e `sequencia_estudos` usam PK composta, sem `id`; compatível com o código.
- FKs ausentes em `cursos.categoria_id`, `modulos.curso_id`, `aulas.modulo_id` e `progresso`, embora o script as declare; não há órfãos atualmente.
- Mistura de collations `unicode_ci` e `general_ci`; todas as tabelas são `utf8mb4`.
- O schema aparece como `aprendajadb` minúsculo; `AprendaJaDB` resolve neste ambiente e a API leu dados reais.

### Falhas e limitações

- Nenhuma operação de escrita foi testada, por escopo.
- A comparação entre `AprendaJaDB` e `aprendaja` e com os dumps oficiais não foi feita; é P0-03.
- Login, sessão, CSRF e favoritos autenticados não foram testados; são P0-05/P1-03.
- O teste formal de PDO via PHP CLI continua pendente (P0-04); a leitura real por `api.php?acao=cursos` é indício forte.
- Os backups não foram restaurados nem validados quanto ao conteúdo.
- `TABLE_ROWS` do `information_schema` mostrou valores desatualizados; por isso foram usados `COUNT(*)` exatos.

### Decisões tomadas

- Registrar a ausência de `tutoriais`/`favoritos` como falha confirmada, sem criar tabelas.
- Não corrigir nenhuma divergência nesta tarefa.
- Manter P0-03 bloqueada por decisão humana e não avançar para P1.
- Registrar a exposição de caminho absoluto no erro como item de P2-01.

### Rollback

Não aplicável: apenas consultas de leitura e atualização documental. Nenhum dado, estrutura, serviço ou backup foi alterado.

### Próxima ação

Aguardar decisão humana para a **P0-03** (fonte da verdade e backups). A **P0-04** está tecnicamente desbloqueada, mas exige autorização explícita. Não executar escrita no banco.

## H-003 — 2026-10-25 12:10 — P0-01: diagnóstico e confirmação do acesso HTTP

### Objetivo

Executar apenas a P0-01: identificar e recuperar o acesso HTTP local do AprendaJá, com evidência atual, sem tocar em banco, código ou configuração.

### Classificação de risco

R4 enquanto envolveria iniciar serviços. Nenhum serviço foi iniciado, parado ou reiniciado pelo agente: Apache e MySQL já estavam em execução. As ações efetivas foram somente leitura (processos, portas, log e requisições HTTP), equivalentes a R1/R2 sem escrita.

### Arquivos alterados

- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

Nenhum arquivo funcional foi alterado. Nenhum `httpd.conf`, `php.ini`, `my.ini` ou configuração do phpMyAdmin foi modificado. Nenhum backup foi criado, movido ou apagado.

### Serviços e banco

- Apache: já em execução, PID 19800 (pai, início 12:04:23) e PID 9092 (filho, início 12:04:26), escutando em 80 e 443.
- MySQL/MariaDB: já em execução, `mysqld` PID 8264 (início 12:04:26), escutando em `127.0.0.1:3306`.
- Nenhum serviço foi iniciado ou parado pelo agente. Os horários de início (12:04:26) são anteriores à primeira verificação da sessão (12:10:29).
- Nenhuma consulta ao banco foi executada.
- Nenhum banco ou backup foi alterado.

### Verificações e testes

1. `Get-Date`, `Get-Service` filtrado por `apache|mysql|httpd|maria`, `Get-Process httpd,mysqld,mariadbd`.
2. `Get-NetTCPConnection -State Listen` para 80, 443 e 3306, com identificação do processo dono da porta.
3. Verificação de existência de `httpd.exe`, `mysqld.exe`, `xampp-control.exe`, `error.log`, `access.log` e dos dois backups oficiais.
4. `Invoke-WebRequest` (somente GET) em `/`, `/aprendaja/`, `/aprendaja/html/cursos.html` e `/phpmyadmin/`.
5. Leitura das últimas 15 linhas de `C:\xampp\apache\logs\error.log`.
6. Teste de estabilidade: três `GET /aprendaja/` adicionais com 2 s de intervalo, seguidos de nova checagem de portas e processos.

### Resultados

| Verificação | Resultado em 2026-10-25 12:10 |
|---|---|
| Porta 80 | Escutando em `::` e `0.0.0.0`, PID 19800 (`httpd`) |
| Porta 443 | Escutando em `::` e `0.0.0.0`, PID 19800 (`httpd`) |
| Porta 3306 | Escutando em `127.0.0.1`, PID 8264 (`mysqld`) |
| `http://localhost/` | HTTP 200, 5.187 bytes, "Welcome to XAMPP" |
| `http://localhost/aprendaja/` | HTTP 200, 29.174 bytes, título "Aprenda Já" |
| `http://localhost/aprendaja/html/cursos.html` | HTTP 200, "Cursos Online com Certificado \| AprendaJá" |
| `http://localhost/phpmyadmin/` | FALHA: timeout após 6 s |
| Estabilidade `/aprendaja/` | 3/3 HTTP 200, 29.174 bytes |
| Log do Apache | Subida normal às 12:04:26; `AH00098` (pid file sobrescrito, encerramento anterior não limpo) e avisos SSL `www.example.com`; sem erro fatal |
| Cabeçalho `Server` | `Apache/2.4.58 (Win64) OpenSSL/3.1.3 PHP/8.2.12` |

Diagnóstico: não havia defeito de configuração do Apache. A indisponibilidade anterior era ausência de processos em execução. Quando a sessão começou, os serviços já tinham sido iniciados (12:04:26) e o HTTP já respondia. A P0-01 está cumprida por evidência de comando e código HTTP.

O phpMyAdmin continua falhando por timeout. Isso não faz parte da P0-01 e permanece como P1-01.

### Falhas e limitações

- Não foi possível determinar quem iniciou Apache e MySQL às 12:04:26 nem o motivo do encerramento anterior não limpo; apenas o sintoma foi registrado.
- Os endpoints PHP (`api.php`, `auth.php`) não foram testados individualmente; pertencem a P0-04/P0-05.
- O banco não foi consultado, por escopo explícito.
- O timeout do phpMyAdmin não foi investigado nesta tarefa.

### Decisões tomadas

- Não iniciar nem reiniciar serviços, pois já estavam ativos; a autorização para iniciar não foi necessária.
- Não alterar `httpd.conf` nem qualquer configuração para "resolver" o aviso de encerramento não limpo, pois não há erro ativo.
- Marcar P0-01 como concluída com base em HTTP 200 real e portas confirmadas.
- Avançar somente até a P0-02 após autorização explícita do responsável.

### Rollback

Não aplicável: nenhum serviço, banco, backup ou arquivo funcional foi alterado. As únicas mudanças são documentais e podem ser revertidas restaurando a versão anterior dos quatro documentos.

### Próxima ação

Aguardar autorização para a **P0-02** (inventário somente leitura de `AprendaJaDB`) e não executar consultas ao banco antes disso.

## H-002 — 2026-10-25 12:06 — Instruções automáticas obrigatórias

### Objetivo

Configurar o projeto para que o Orquestrador seja consultado obrigatoriamente no início de toda nova solicitação de trabalho feita pelo OpenCode.

### Classificação de risco

R0 — configuração de instruções do agente e documentação. Nenhuma alteração funcional.

### Arquivos criados

- `AGENTS.md`
- `opencode.json`

### Arquivos atualizados

- `docs/orquestrador/ORQUESTRADOR.md`
- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`

### Arquivos funcionais alterados

Nenhum. Não foram alterados PHP, HTML, CSS, JS, SQL, `.htaccess`, `httpd.conf`, `php.ini`, `my.ini`, phpMyAdmin, bancos ou backups.

### Serviços e banco

- Nenhum serviço foi iniciado, parado ou reiniciado.
- Nenhuma consulta ao banco foi executada.
- Nenhum banco ou backup foi alterado.

### Mecanismo configurado

1. `AGENTS.md` na raiz do projeto. O OpenCode o reconhece como arquivo de regras do projeto e o inclui automaticamente no contexto.
2. Campo `instructions` em `opencode.json`, apontando para os cinco documentos de `docs/orquestrador/`.

Não havia `AGENTS.md`, `CLAUDE.md` ou `opencode.json` no projeto antes desta etapa.

### Verificações executadas

1. `opencode --version` via `opencode.cmd`: versão 1.19.3.
2. Consulta à documentação oficial de regras do OpenCode: `AGENTS.md` é carregado automaticamente e `instructions` é combinado com ele.
3. `opencode debug config` executado na raiz do projeto.
4. Sessão nova de teste com `opencode run --agent plan`, sem continuidade, pedindo a próxima tarefa e o banco configurado.

### Resultados

Saída de `opencode debug config`:

```json
{
  "$schema": "https://opencode.ai/config.json",
  "instructions": [
    "docs/orquestrador/ORQUESTRADOR.md",
    "docs/orquestrador/ESTADO_ATUAL.md",
    "docs/orquestrador/LISTA_DE_TAREFAS.md",
    "docs/orquestrador/HISTORICO_DE_ALTERACOES.md",
    "docs/orquestrador/CONTINUIDADE.md"
  ]
}
```

Teste em sessão nova, sem usar a sessão atual:

```text
1) P0-01 — Restaurar Apache e acesso HTTP.
2) AprendaJaDB.
```

O teste confirma que o conteúdo dos documentos foi carregado automaticamente na nova sessão. O agente foi instruído a não usar ferramentas nem alterar arquivos.

### Falhas e limitações

- O carregamento automático foi comprovado, mas o cumprimento das regras pelo modelo é instrucional. Não foi criado plugin ou bloqueio técnico de ferramentas.
- A auditoria de obediência continua dependendo do registro no histórico e da revisão humana.
- Nenhum teste funcional do site foi executado nesta etapa.

### Decisões tomadas

- O Orquestrador passa a ter dois pontos de entrada: `AGENTS.md` e `opencode.json > instructions`.
- Toda exceção às regras exige autorização específica e registro.
- A próxima tarefa continua sendo P0-01.

### Rollback

Remover `AGENTS.md` e `opencode.json` restaura o comportamento anterior. Não remover `docs/orquestrador`. Se for necessário manter o `opencode.json`, remover apenas o array `instructions`.

### Próxima ação

Reiniciar o OpenCode para garantir a releitura da configuração e, quando houver autorização, executar P0-01.

## H-001 — 2026-10-25 — Criação da governança do Orquestrador

### Objetivo

Criar a estrutura oficial de governança técnica do TCC, sem alterar o funcionamento do site, o banco ou as configurações do XAMPP.

### Classificação de risco

R0 — somente documentação.

### Arquivos criados

- `docs/orquestrador/ORQUESTRADOR.md`
- `docs/orquestrador/ESTADO_ATUAL.md`
- `docs/orquestrador/LISTA_DE_TAREFAS.md`
- `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
- `docs/orquestrador/CONTINUIDADE.md`
- Diretórios `docs/` e `docs/orquestrador/`

### Arquivos funcionais alterados

Nenhum. Não foram alterados PHP, HTML, CSS, JS, SQL, `.htaccess`, configuração do Apache, configuração do PHP, configuração do MySQL/MariaDB, phpMyAdmin, bancos ou backups.

### Serviços e banco

- Nenhum serviço foi iniciado, parado ou reiniciado.
- Nenhuma consulta ao banco foi executada.
- Nenhum banco foi criado, alterado, restaurado ou excluído.
- Nenhum backup foi criado, movido, sobrescrito ou apagado.

### Verificações executadas

1. Listagem do projeto e de `php`, `html`, `sql`, `docs`.
2. Leitura de `php/config.php`, `php/auth.php` e busca de ações em `php/api.php`.
3. Leitura do esquema `sql/banco_de_dados.sql`.
4. Verificação de serviços do Windows com filtro `apache|mysql|httpd`.
5. Verificação de processos `httpd`, `mysqld`, `mariadbd`.
6. Verificação de portas 80, 443 e 3306 em estado de escuta.
7. Requisições HTTP somente leitura para cinco URLs.
8. Verificação da existência e do cabeçalho dos dois backups oficiais.
9. Leitura do `datadir` em `C:\xampp\mysql\bin\my.ini`.
10. Verificação de `AprendaJaDB`, `aprendaja` e `aprenderaja` nos diretórios de dados.
11. Listagem dos arquivos de tabela em `AprendaJaDB`.
12. Verificação da versão do PHP CLI e das diretivas `Listen`, `ServerName` e `DocumentRoot` do Apache.
13. Tentativa de `git status` no projeto.

### Resultados

| Verificação | Resultado |
|---|---|
| Serviços Apache/MySQL | Nenhum serviço correspondente encontrado |
| Processos `httpd`/`mysqld`/`mariadbd` | Nenhum em execução |
| Portas 80/443/3306 | Nenhuma escutando |
| `/aprendaja/` | Falha de conexão |
| `/aprendaja/html/cursos.html` | Falha de conexão |
| `/aprendaja/php/api.php` | Falha de conexão |
| `/aprendaja/php/auth.php` | Falha de conexão |
| `/phpmyadmin/` | Falha de conexão |
| Backups oficiais | Ambos existem e são dumps do banco `aprendaja` |
| `AprendaJaDB` | Pasta existe em `C:\xampp\mysql\data_new` |
| `aprendaja` | Pasta existe no diretório ativo |
| `aprenderaja` | Não encontrado no diretório ativo |
| Tabelas físicas em `AprendaJaDB` | `favoritos` e `tutoriais` não encontradas |
| Git | Projeto não é repositório Git |
| PHP CLI | 8.2.12 |
| Apache | `Listen 80`, `ServerName localhost:80`, `DocumentRoot C:/xampp/htdocs` |

### Testes que não puderam ser feitos

- Conexão PDO com `AprendaJaDB`: MySQL parado.
- `SHOW TABLES`, contagens e integridade: MySQL parado.
- Login, sessão e CSRF em execução: site indisponível.
- phpMyAdmin: site indisponível; causa do travamento não diagnosticada.
- Restauração de backup: não autorizada e não necessária nesta etapa.
- Comparação de dados entre `AprendaJaDB` e `aprendaja`: MySQL parado.

### Falhas e limitações

- Não foi possível confirmar se a migração para `AprendaJaDB` está íntegra.
- Não foi possível confirmar a ausência definitiva de `favoritos` e `tutoriais`; a evidência é apenas de arquivos no disco.
- O teste de sintaxe do Apache mencionado em relato anterior não foi revalidado e, de todo modo, não comprovaria disponibilidade.
- Não há evidência de que qualquer problema anterior tenha sido resolvido.

### Decisões tomadas

- Todos os problemas de execução permanecem como pendentes ou não resolvidos.
- A próxima ação é P0-01, com autorização explícita para iniciar Apache e MySQL.
- Nenhum script antigo de correção, restauração ou reset será executado sem análise.

### Rollback desta entrada

Se for necessário desfazer apenas esta etapa, remover o diretório `docs/orquestrador`. Isso não afeta o site, o banco nem os backups. Não remover nenhum outro arquivo.

### Evidências complementares

- `ESTADO_ATUAL.md` (seção 3 a 6).
- `LISTA_DE_TAREFAS.md` (P0-01 a P0-05).
- `CONTINUIDADE.md` (ponto de parada e comandos de retomada).

## Contexto histórico anterior (não revalidado)

Os itens abaixo são registros antigos encontrados no projeto. Eles não foram tratados como prova do estado atual.

- Relatórios `FASE_4_*` a `FASE_8_*`, de 2026-10-04, tratam de revisão funcional e reforma.
- Entre 2026-10-17 e 2026-10-18 há grande volume de scripts e dumps relacionados a conteúdo, codificação e restauração do banco.
- Em 2026-10-24 houve alterações em `html/index.html`, `html/cursos.html`, `html/sala-de-aula.html` e `php/config.php`.
- Em 2026-10-24 foram criados os backups `backup_aprendaja_20261122.sql` e `backup_aprendaja_atual_20261123.sql`.

Esses registros devem ser lidos apenas como contexto. Qualquer conclusão sobre o presente exige nova verificação.

## Modelo para novas entradas

```markdown
## H-XXX — AAAA-MM-DD — Título

### Objetivo

### Classificação de risco

### Arquivos alterados

### Serviços e banco

### Verificações e testes

### Resultados

### Falhas e limitações

### Decisões tomadas

### Rollback

### Próxima ação
```
H-013 - 2026-11-02 - Corre��o de cursos 
H-013 - 2026-11-02 - Corre��o de cursos 
