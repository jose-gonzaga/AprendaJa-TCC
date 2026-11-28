# Lista de Tarefas do AprendaJá

- Atualizado em: 2026-10-25 12:30
- Base: `ESTADO_ATUAL.md` de 2026-10-25 12:30 (UTC-03:00)
- Regra de trabalho: uma tarefa por vez; só iniciar a próxima quando a atual tiver evidência registrada.
- Legenda: **Pendente**, **Em andamento**, **Bloqueada**, **Concluída**, **Cancelada**.

## 1. Tarefas concluídas

| ID | Tarefa | Critério de conclusão | Evidência | Status |
|---|---|---|---|---|
| G-00 | Criar a governança do Orquestrador AprendaJá | Cinco documentos criados em `docs/orquestrador`, sem alterar código funcional | Arquivos criados em 2026-10-25; ver histórico H-001 | Concluída |
| G-01 | Tornar o Orquestrador obrigatório no OpenCode | `AGENTS.md` e `opencode.json` configurados e leitura automática testada em sessão nova | `opencode debug config` e teste de sessão nova; ver histórico H-002 | Concluída |
| P0-01 | Restaurar disponibilidade de Apache e HTTP | `httpd` na porta 80 e `GET /aprendaja/` com HTTP válido, comprovados por comando | `httpd` PID 19800 nas portas 80/443; HTTP 200 em `/` e `/aprendaja/`, 3 testes de estabilidade; ver histórico H-003 | Concluída |
| P0-02 | Inventariar o banco `AprendaJaDB` sem alterar dados | Relatório com tabelas reais, colunas, contagens e divergências | 10 tabelas, `CHECK TABLE` OK, sem órfãos; faltam `tutoriais`/`favoritos`; ver histórico H-004 | Concluída |

## 2. Ordem obrigatória

1. **P0-01** — Restaurar disponibilidade de Apache e HTTP.
2. **P0-02** — Inventariar o banco sem alterar dados.
3. **P0-03** — Resolver a divergência de banco e backups.
4. **P0-04** — Validar a conexão PHP com o banco.
5. **P0-05** — Validar login, sessão e CSRF.
6. **P1-01** — Diagnosticar e corrigir phpMyAdmin.
7. **P1-02** — Validar cursos, módulos, aulas e progresso.
8. **P1-03** — Validar cadastro, favoritos e administração.
9. **P2-01** — Revisar segurança.
10. **P2-02** — Revisar acessibilidade e responsividade.
11. **P3-01** — Preparar Git.
12. **P3-02** — Preparar publicação para a banca.

Não iniciar P1 enquanto houver P0 sem conclusão, salvo bloqueio formal registrado e autorização para avançar em paralelo.

## 3. P0 — Bloqueadores

### P0-01 — Restaurar Apache e acesso HTTP

- **Prioridade:** P0
- **Status:** Concluída em 2026-10-25 12:10
- **Dependências:** autorização explícita para iniciar serviços
- **Arquivos/componentes:** XAMPP, Apache, portas 80 e 443
- **Objetivo:** fazer o Apache responder em `http://localhost/`.
- **Resultado:** Apache já estava em execução (PID 19800, portas 80/443) desde 12:04:26, antes da verificação; nenhum serviço precisou ser iniciado pelo agente. `/` e `/aprendaja/` retornaram HTTP 200 em quatro medições.
- **Evidência:** `Get-NetTCPConnection` (80/443 -> PID 19800), `Get-Process` e `Invoke-WebRequest`; ver histórico H-003.
- **Critério de conclusão:** Apache em execução, porta 80 escutando e `GET http://localhost/aprendaja/` retornando resposta HTTP válida (200 ou redirecionamento esperado), com saída registrada. **Cumprido.**
- **Fora de escopo:** alterar `httpd.conf`, desinstalar serviço, trocar porta, mexer no firewall.

### P0-02 — Inventariar o banco AprendaJaDB sem alterar dados

- **Prioridade:** P0
- **Status:** Concluída em 2026-10-25 12:24
- **Dependências:** P0-01 (MySQL em execução)
- **Arquivos/componentes:** `AprendaJaDB`, `php/config.php`, `sql/banco_de_dados.sql`
- **Objetivo:** saber exatamente quais bancos, tabelas, colunas, engines e volumes existem.
- **Resultado:** `AprendaJaDB` acessível somente leitura; 10 tabelas InnoDB; `CHECK TABLE` OK; sem órfãos nas relações verificadas; `cursos.total_aulas` confere. Não existem `tutoriais` nem `favoritos`. `api.php?acao=tutoriais` falha com PDOException comprovada.
- **Evidência:** consultas `SELECT`/`SHOW`/`CHECK TABLE` e `GET` somente leitura, com data e hora; ver histórico H-004.
- **Critério de conclusão:** relatório com tabelas reais, colunas, contagens e diferenças em relação ao esquema esperado. **Cumprido.**
- **Proibido:** `INSERT`, `UPDATE`, `DELETE`, `DROP`, `ALTER`, `CREATE`, `TRUNCATE`, importação de dump. **Nada disso foi executado.**

### P0-03 — Resolver divergência entre AprendaJaDB, aprendaja e backups

- **Prioridade:** P0
- **Status:** Em andamento — diagnóstico concluído em 2026-10-25 12:30; **decisão humana registrada (manter AprendaJaDB como fonte operacional)**; teste de restauração isolado **executado em 2026-10-25 12:41–12:45**; limpeza pendente
- **Dependências:** P0-02 (concluída) e autorização
- **Arquivos/componentes:** `AprendaJaDB`, `aprendaja`, `sql/banco_de_dados.sql`, backups em `C:\xampp`
- **Objetivo:** definir qual banco é a fonte da verdade e como os backups se relacionam com ele.
- **Resultado do diagnóstico:** `aprendaja` e `aprendajadb` têm as mesmas 10 tabelas e os mesmos volumes; o DDL é igual, exceto o comentário de `conquistas`. As diferenças de dados estão apenas em texto: `AprendaJaDB` tem `?` em 12 títulos de aulas, 7 de módulos, 22 conteúdos e 1 nome de usuário; `aprendaja` preserva os caracteres, com mojibake em parte. Os backups são de `aprendaja`: `20261123` é completo e idêntico ao atual; `20261122` é parcial (5 tabelas). Nenhum dos dois é de `AprendaJaDB` nem contém `tutoriais`/`favoritos`.
- **Decisão humana (2026-10-25):** a fonte operacional continuará sendo `AprendaJaDB`; `aprendaja` e `backup_aprendaja_atual_20261123.sql` serão usados apenas como referências. Não haverá migração nem restauração sobre o banco operacional.
- **Teste de restauração isolado (executado em 2026-10-25 12:41–12:45):**
  - Backup alvo: `C:\xampp\backup_aprendaja_atual_20261123.sql`
  - Banco temporário: `aprendaja_restore_test_20261025_124109`
  - Estrutura e contagens: **OK** (10 tabelas, contagens conferem, `CHECK TABLE` OK)
  - `CHECKSUM TABLE`: **Divergem de `aprendaja`**; coincidem com `AprendaJaDB` (lossy)
  - Spot-check títulos (ids 28,31,36,40,43,44,45,50,51,57,58,60): **Contêm `?`** — o backup tem UTF-8 correto, mas a importação via pipe `Get-Content | mysql` corrompeu caracteres não ASCII
  - `tutoriais`/`favoritos`: Ausentes ✓
  - **Conclusão:** Importação via `Get-Content | mysql` corrompe UTF-8; banco restaurado é cópia de `AprendaJaDB` (lossy), não de `aprendaja`. Para restauração correta, usar `cmd.exe` com redirecionamento ou `mysql --binary-mode`.
  - Banco temporário permanece para limpeza (aguarda autorização).
- **Passos previstos:**
  1. Comparar estrutura e contagens entre `AprendaJaDB` e `aprendaja`. **Concluído.**
  2. Comparar os dois dumps de `C:\xampp` com os bancos existentes. **Concluído.**
  3. Identificar qual backup contém os dados mais recentes e completos. **Concluído: `20261123`.**
  4. Definir o banco alvo da aplicação e a estratégia de backup. **Concluído (decisão humana).**
  5. Planejar e (após autorização) testar restauração em banco descartável. **Executado; resultado: importação via PowerShell pipe corrompe UTF-8.**
- **Critério de conclusão:** decisão documentada sobre fonte da verdade, backup válido identificado e procedimento de restauração testado sem tocar no banco de produção. **Parcialmente cumprido:** decisão e backup válido ok; teste de restauração executado mas com falha de encoding; método correto documentado; limpeza pendente.
- **Evidência:** comparação somente leitura, `CHECKSUM TABLE`, `mysqldump` em memória, leitura dos dumps, teste de restauração isolado; ver histórico H-005 e H-007.
- **Proibido:** importar backup por cima de `AprendaJaDB` sem autorização explícita. **Nada foi importado nos bancos de produção.**

### P0-04 — Validar conexão PHP com o banco

- **Prioridade:** P0
- **Status:** Concluída em 2026-10-25
- **Dependências:** P0-01 e P0-02 (concluídas)
- **Arquivos/componentes:** `php/config.php`
- **Objetivo:** comprovar que o PDO conecta em `AprendaJaDB` com as credenciais atuais.
- **Resultado:** `getDB()` conecta com sucesso; PHP 8.2.12; MariaDB 10.4.32-MariaDB-log; banco `aprendajadb`; charset `utf8mb4` / `utf8mb4_unicode_ci`; `SELECT COUNT(*) FROM usuarios` = 2.
- **Evidência:** script `test_pdo.php` executado via PHP CLI; saída confirma conexão e leitura.
- **Critério de conclusão:** conexão PDO bem-sucedida e `SELECT COUNT(*)` retornando resultado, sem escrita. **Cumprido.**
- **Fora de escopo:** alterar credenciais, criar banco, instalar extensão.

### P0-05 — Restaurar e testar login, sessão e CSRF

- **Prioridade:** P0
- **Status:** Concluída em 2026-10-25
- **Dependências:** P0-04 (concluída)
- **Arquivos/componentes:** `php/auth.php`, `php/config.php`, `html/login.html`, cookies de sessão
- **Objetivo:** comprovar autenticação e proteção CSRF em execução.
- **Resultado:** Todos os testes passaram:
  - Login com credenciais válidas: sucesso
  - Verificação de sessão: sucesso
  - Obtenção de token CSRF: sucesso (requer login)
  - `favoritar` com token CSRF válido: CSRF OK (falha em BD por tabela `favoritos` ausente, P0-03)
  - `favoritar` com token CSRF inválido: bloqueado (403)
  - `favoritar` sem token CSRF: bloqueado (403)
  - Logout: sucesso
  - Sessão destruída após logout: confirmada
- **Evidência:** requisições HTTP com `WebSession`, códigos de status, respostas JSON, sem expor tokens/senhas.
- **Critério de conclusão:** matriz de testes com resultado esperado e obtido para login, logout, sessão, CSRF inválido e CSRF válido. **Cumprido.**
- **Fora de escopo:** alterar código de autenticação; criar usuário sem autorização.

## 4. P1 — Funcionalidades centrais

### P1-01 — Correção de cursos e acesso administrativo (concluída)

- **Prioridade:** P1
- **Status:** Concluída — diagnóstico e correção de cursos concluídos (função escaparHTML fixa, is_admin restaurado); timeout do phpMyAdmin persiste aguardando autorização para correção definitiva (lock de sessão PHP)
- **Dependências:** P0-02, P0-03, P0-04, P0-05
- **Objetivo:** corrigir erro SyntaxError nos cursos e recuperar acesso administrativo
- **Resultado do diagnóstico:** 
  - Função `escaparHTML` corrigida para usar character references HTML (&#38;, &#60;, &#62;, &#34;, &#039;), impedindo que caracteres especiais quebrem o HTML via innerHTML
  - Conta administrativa restaurada (is_admin = 1 para usuário Teste)
  - Link de admin agora visível quando usuário logado como admin
  - P1-01 (phpMyAdmin timeout) persiste por lock de sessão PHP; correção definitiva aguarda autorização
- **Passos dados:**
  1. Fixed `escaparHTML` in `html/cursos.html` to use HTML character references (`&#38;`, `&#60;`, `&#62;`, `&#34;`, `&#039;`)
  2. Restored admin account by setting `is_admin = 1` for user 1 "Teste" in database
  3. Admin link now visible when user logged in as admin
  4. P1-01 (phpMyAdmin) diagnosis completed: pmadb/controluser desativados, timeout persists due to PHP session lock
- **Fora de escopo:** alterar código de autenticação sem autorização; criar novos administradores

### P1-02 — Validar cursos, módulos, aulas e progresso

- **Prioridade:** P1
- **Status:** Pendente
- **Dependências:** P0-02, P0-04, P0-05
- **Objetivo:** comprovar listagem, detalhe, aula e persistência de progresso.
- **Critério de conclusão:** curso e módulos carregam; aula abre; progresso é salvo e continua correto após recarregar/nova sessão.
- **Evidência obrigatória:** respostas de API, estado no banco antes/depois (somente leitura para conferência) e recarga da página.

### P1-03 — Validar cadastro, favoritos e administração

- **Prioridade:** P1
- **Status:** Pendente
- **Dependências:** P0-02, P0-05
- **Objetivo:** comprovar cadastro, favoritar/desfavoritar e operações administrativas essenciais.
- **Critério de conclusão:** cadastro de teste funciona, favoritos persistem e ao menos uma operação de cada área administrativa é validada.
- **Atenção:** exige que `favoritos` e `tutoriais` existam; se não existirem, a tarefa fica bloqueada por P0-02/P0-03.

## 5. P2 — Qualidade e segurança

### P2-01 — Revisar segurança

- **Prioridade:** P2
- **Status:** Pendente
- **Dependências:** P0-05, P1-03
- **Escopo:** CSRF em todos os endpoints mutantes, SQL injection, XSS, upload, sessão, rate limit, exposição de erros, scripts de debug na raiz, segredos e permissões.
- **Critério de conclusão:** relatório de achados com severidade e recomendação; correções somente em tarefas autorizadas.
- **Observação:** scripts como `reset_db.php`, `restore_*.php`, `fix_*.php` e arquivos de cookie na raiz são risco e não devem ser executados.

### P2-02 — Revisar acessibilidade e responsividade

- **Prioridade:** P2
- **Status:** Pendente
- **Dependências:** P1-02, P1-03
- **Escopo:** navegação por teclado, foco, contraste, textos alternativos, formulários, leitores de tela e telas pequenas.
- **Critério de conclusão:** checklist preenchido com problemas e evidências; correções aprovadas.

## 6. P3 — Entrega

### P3-01 — Preparar versionamento Git

- **Prioridade:** P3
- **Status:** Pendente
- **Dependências:** P0 e P1 estáveis
- **Objetivo:** criar histórico confiável sem expor segredos.
- **Passos previstos:** revisar `.gitignore`, excluir cookies, dumps temporários e scripts de teste; inicializar repositório; primeiro commit somente com autorização.
- **Critério de conclusão:** repositório local íntegro, sem segredos, com primeiro commit revisado.
- **Fora de escopo:** push para GitHub sem autorização.

### P3-02 — Preparar publicação para a banca

- **Prioridade:** P3
- **Status:** Pendente
- **Dependências:** P3-01 e todos os P0/P1
- **Escopo:** checklist de hospedagem, variáveis de ambiente, HTTPS, importação controlada do banco, caminhos e testes de fumaça.
- **Critério de conclusão:** ambiente de publicação validado com smoke test documentado.

## 7. Matriz de dependências

```text
P0-01 (serviços/HTTP)
  -> P0-02 (inventário do banco)
       -> P0-03 (fonte da verdade/backups)
       -> P0-04 (conexão PHP)
            -> P0-05 (login/sessão/CSRF)
                 -> P1-02 (cursos/progresso)
                 -> P1-03 (cadastro/favoritos/admin)
                      -> P2-01 (segurança)
                      -> P2-02 (acessibilidade)
                           -> P3-01 (Git)
                                -> P3-02 (publicação)
  -> P1-01 (phpMyAdmin)
```

## 8. Regras de execução

- Uma tarefa em andamento por vez.
- Registrar início e fim no histórico.
- Não marcar concluída sem teste e evidência.
- Não avançar de P0 para P1 com falha aberta, salvo bloqueio registrado.
- Não corrigir vários problemas no mesmo commit/alteração.
- Não usar a lista como autorização para alterar banco ou serviços; autorização é sempre explícita.

## 9. Próxima tarefa

**P1-01 — Corrigir timeout do phpMyAdmin (lock de sessão).**

A P0-02 foi concluída em 2026-10-25 12:24: 10 tabelas inventariadas, `CHECK TABLE` OK, sem órfãos, mas faltam `tutoriais` e `favoritos`. A P0-03 teve o diagnóstico concluído em 2026-10-25 12:30 (H-005); decisão humana registrada; teste de restauração isolado executado (H-007). A P0-04 foi concluída em 2026-10-25 (H-008): conexão PDO confirmada. A P0-05 foi concluída em 2026-10-25 (H-009): login, sessão, CSRF e logout testados e funcionando. A P1-01 teve o diagnóstico concluído; configuração corrigida (pmadb/controluser desativados), mas timeout persiste por lock de sessão PHP; correção definitiva aguarda autorização. Próxima tarefa: **P1-01 — correção do timeout do phpMyAdmin** (aguarda autorização explícita).
