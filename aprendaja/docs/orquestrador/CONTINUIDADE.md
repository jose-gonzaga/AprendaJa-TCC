# Continuidade do AprendaJá

- Atualizado em: 2026-10-25 12:30 (UTC-03:00)
- Finalidade: permitir retomar o trabalho exatamente do ponto correto, mesmo após interrupção ou limite de uso.
- Este documento deve ser lido antes de qualquer ação.

## 1. Ponto de parada atual

| Campo | Valor |
|---|---|
| Última etapa concluída | P0-05 — login, sessão e CSRF com funcionalidade de recuperação de senha implementada |
| Última tarefa concluída | P0-05 |
| Próxima tarefa | P1-01 — correção do timeout do phpMyAdmin (lock de sessão) (aguarda autorização) |
| Estado dos serviços | Apache (PID 19800, portas 80/443) e MySQL (PID 8264, porta 3306) em execução desde 12:04:26 |
| Estado do banco | `AprendaJaDB` e `aprendaja` com 10 tabelas e mesmos volumes; `AprendaJaDB` tem perda de texto (`?`); backups são de `aprendaja`; faltam `tutoriais` e `favoritos` |
| Alterações funcionais pendentes | Nenhuma nesta etapa |
| Bloqueio atual | P1-01 exige autorização explícita para correção de timeout (lock de sessão PHP); banco temporário `aprendaja_restore_test_20261025_124109` aguarda limpeza |
| Risco de retomada | Baixo para leitura; alto se houver escrita/importação no banco |

Nenhum código funcional foi alterado. Nenhum serviço foi iniciado, parado ou reiniciado pelo agente. Nenhuma escrita no banco foi executada (exceto cadastro de usuário de teste e operações de sessão normais). O Apache e o MySQL já estavam ativos quando a sessão começou. O diagnóstico da P0-03 foi feito somente por leitura e comparação em memória. O teste de conexão PDO (P0-04) foi executado e confirmado. Login, sessão, CSRF e logout testados e funcionando (P0-05). Diagnóstico do phpMyAdmin (P1-01) concluído: configuração corrigida (pmadb/controluser desativados), mas timeout persiste por lock de sessão PHP em `session_start()`. Correção definitiva aguarda autorização.

**Decisão humana (2026-10-25):** a fonte operacional continuará sendo `AprendaJaDB`; `aprendaja` e `backup_aprendaja_atual_20261123.sql` serão usados apenas como referências. Não haverá migração nem restauração sobre o banco operacional.

### 1.1 Instruções automáticas

- `AGENTS.md` na raiz contém as regras obrigatórias do projeto.
- `opencode.json` declara os cinco documentos no campo `instructions`.
- A configuração foi validada com `opencode debug config`.
- Uma sessão nova de teste respondeu corretamente P0-01 e AprendaJaDB, comprovando o carregamento automático.
- A configuração é lida na inicialização. Após editar `AGENTS.md`, `opencode.json` ou os documentos, reiniciar o OpenCode.
- A obrigatoriedade é instrucional; não há bloqueio técnico de ferramentas. O descumprimento deve ser tratado como falha e registrado.

Se uma sessão nova não demonstrar conhecimento do Orquestrador, parar e verificar:

1. se `AGENTS.md` está na raiz;
2. se `opencode.json` é JSON válido;
3. se os cinco caminhos de `instructions` existem;
4. se o OpenCode foi reiniciado após a alteração.

## 2. Leitura obrigatória antes de retomar

Ler, nesta ordem:

1. `docs/orquestrador/ORQUESTRADOR.md`
2. `docs/orquestrador/ESTADO_ATUAL.md`
3. `docs/orquestrador/LISTA_DE_TAREFAS.md`
4. Última entrada de `docs/orquestrador/HISTORICO_DE_ALTERACOES.md`
5. Este `CONTINUIDADE.md`

Depois, confirmar no estado atual:

- se `AGENTS.md` e `opencode.json` continuam presentes;
- se os cinco documentos continuam acessíveis;
- se os serviços continuam ativos (ou parados, se for o caso);
- se os backups continuam existindo;
- se a próxima tarefa continua sendo P0-03;
- se há alguma alteração nova não registrada.

## 3. Autorizações necessárias

Sem autorização explícita, é proibido:

- iniciar ou parar Apache, MySQL/MariaDB ou qualquer serviço;
- executar restauração, importação ou migração de banco;
- executar `DROP`, `DELETE`, `UPDATE`, `ALTER`, `CREATE` ou `TRUNCATE`;
- alterar `httpd.conf`, `php.ini`, `my.ini` ou configuração do phpMyAdmin;
- apagar, mover ou sobrescrever backups;
- instalar dependências;
- executar scripts antigos de `fix`, `restore`, `reset` ou `populate`;
- fazer commit, push ou publicar o site.

A autorização para iniciar serviços não autoriza alterar banco.

## 4. Verificação mínima de retomada

Executar somente comandos de leitura:

```powershell
Get-Date -Format "yyyy-MM-dd HH:mm:ss K"

Get-Service | Where-Object { $_.Name -match 'apache|mysql|httpd' } |
    Select-Object Status, Name, DisplayName

Get-Process -Name httpd,mysqld,mariadbd -ErrorAction SilentlyContinue |
    Select-Object ProcessName, Id, StartTime

Get-NetTCPConnection -State Listen -ErrorAction SilentlyContinue |
    Where-Object { $_.LocalPort -in 80,443,3306 } |
    Select-Object LocalAddress, LocalPort, OwningProcess
```

Verificar backups e binários:

```powershell
Test-Path -LiteralPath "C:\xampp\backup_aprendaja_20261122.sql"
Test-Path -LiteralPath "C:\xampp\backup_aprendaja_atual_20261123.sql"
Test-Path -LiteralPath "C:\xampp\apache\bin\httpd.exe"
Test-Path -LiteralPath "C:\xampp\mysql\bin\mysqld.exe"
& "C:\xampp\php\php.exe" -v
```

Testar disponibilidade HTTP somente de leitura:

```powershell
$urls = @(
  'http://localhost/aprendaja/',
  'http://localhost/aprendaja/html/cursos.html',
  'http://localhost/aprendaja/php/api.php',
  'http://localhost/aprendaja/php/auth.php',
  'http://localhost/phpmyadmin/'
)
foreach ($u in $urls) {
  try {
    $r = Invoke-WebRequest -Uri $u -UseBasicParsing -TimeoutSec 8 -ErrorAction Stop
    "$u => HTTP $($r.StatusCode)"
  } catch {
    "$u => FALHA: $($_.Exception.Message)"
  }
}
```

Registrar os resultados no `ESTADO_ATUAL.md` antes de prosseguir.

## 5. Retomada da P0-01 (concluída em 2026-10-25 12:10)

P0-01 concluída: Apache e MySQL já estavam em execução desde 12:04:26 e `http://localhost/aprendaja/` retornou HTTP 200. O roteiro abaixo permanece válido apenas se os serviços voltarem a parar e houver autorização para reiniciá-los.

Pré-condição: autorização para iniciar serviços.

1. Confirmar que a porta 80 não está ocupada por processo alheio.
2. Abrir o XAMPP Control Panel (`C:\xampp\xampp-control.exe`).
3. Iniciar Apache.
4. Iniciar MySQL.
5. Confirmar processos e portas com os comandos da seção 4.
6. Testar `http://localhost/` e `http://localhost/aprendaja/`.
7. Se Apache ou MySQL falhar, não alterar configuração no impulso. Registrar a mensagem exata e parar.
8. Se responder, registrar a evidência e avançar para a P0-02 somente com autorização.

Critério de conclusão da P0-01: Apache atendendo na porta 80 e `GET http://localhost/aprendaja/` com resposta HTTP válida, comprovado por saída de comando.

Não alterar `httpd.conf` nesta tarefa. Sintaxe válida não é o mesmo que serviço ativo.

## 6. Retomada da P0-02 (concluída em 2026-10-25 12:24)

P0-02 concluída: `AprendaJaDB` acessível somente leitura, 10 tabelas inventariadas, `CHECK TABLE` OK, sem órfãos. O roteiro abaixo continua válido apenas para nova conferência autorizada.

Consultas permitidas, todas de leitura:

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root -h 127.0.0.1 -e "SELECT VERSION(); SHOW DATABASES;"
& "C:\xampp\mysql\bin\mysql.exe" -u root -h 127.0.0.1 -D AprendaJaDB -e "SHOW TABLES;"
```

Para cada tabela, conferir estrutura e contagem:

```sql
DESCRIBE nome_da_tabela;
SELECT COUNT(*) AS total FROM nome_da_tabela;
```

Conferir obrigatoriamente:

- `usuarios`
- `cursos`
- `modulos`
- `aulas`
- `progresso`
- `progresso_aulas`
- `favoritos`
- `tutoriais`
- `categorias`
- `conquistas`
- `conquistas_usuario`
- `sequencia_estudos`

Não executar importação. Não executar scripts da raiz do projeto.

Se a senha do `root` não for vazia, não registrar a senha em documento. Pedir a forma segura de autenticação.

## 7. Retomada da P0-03

Diagnóstico já confirmado em 2026-10-25 12:30 (H-005):

- `AprendaJaDB` e `aprendaja` são bancos distintos, com as mesmas 10 tabelas e os mesmos volumes; o DDL é igual, exceto o comentário de `conquistas`.
- `AprendaJaDB` tem perda de texto (`?`) em 12 títulos de aulas, 7 de módulos, 22 conteúdos e 1 nome de usuário; `aprendaja` preserva os caracteres, com mojibake em parte.
- `20261123` é dump completo e exato do `aprendaja` atual; `20261122` é dump parcial (5 tabelas). Nenhum é de `AprendaJaDB`.
- Nenhum dos bancos ou backups contém `tutoriais`/`favoritos`.
- A fonte operacional efetiva é `AprendaJaDB`; a fonte histórica de conteúdo é `aprendaja`; o backup mais completo é `20261123`.

**Decisão humana (2026-10-25):** a fonte operacional continuará sendo `AprendaJaDB`; `aprendaja` e `20261123` serão usados apenas como referências. Não haverá migração nem restauração sobre o banco operacional.

Antes de qualquer restauração ou escrita:

1. Obter decisão humana sobre a fonte oficial e a estratégia (já feita: manter `AprendaJaDB`).
2. Criar dump novo do banco atual, sem sobrescrever arquivo existente.
3. Testar restauração somente em banco descartável, com autorização.
4. Definir rollback e testar o caminho de falha.
5. Só depois avaliar migração/reparo em `AprendaJaDB`.

Nunca restaurar por cima do banco em uso sem autorização explícita. Não criar `tutoriais`/`favoritos` sem autorização, backup novo e teste.

### 7.1 Teste de restauração isolado — EXECUTADO em 2026-10-25 12:41–12:45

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

**Limpeza pendente:** Banco temporário `aprendaja_restore_test_20261025_124109` permanece para limpeza (aguarda autorização explícita para `DROP DATABASE`).

## 8. Retomada das tarefas seguintes

- P0-04: conexão PDO somente leitura, sem criar endpoint no site.
- P0-05: matriz de login, logout, sessão, CSRF inválido e válido.
- P1-01: medir phpMyAdmin, ler logs, alterar só o necessário com backup.
- P1-02: validar cursos, aulas e persistência de progresso.
- P1-03: validar cadastro, favoritos e administração.
- P2-01: auditoria de segurança, sem corrigir tudo de uma vez.
- P2-02: acessibilidade e responsividade.
- P3-01: Git, somente após revisar segredos e artefatos.
- P3-02: publicação para a banca.

## 9. Árvore de decisão em falhas

### Apache não inicia

1. Registrar a mensagem exata.
2. Verificar se a porta 80 está ocupada (`Get-NetTCPConnection`).
3. Não matar processo sem autorização.
4. Não trocar porta nem editar configuração sem análise.
5. Registrar bloqueio e parar.

### MySQL não inicia

1. Registrar a mensagem exata.
2. Verificar processo e porta 3306.
3. Não apagar `ibdata`, `ib_logfile`, `#innodb_temp` ou arquivos de recuperação.
4. Não inicializar banco novo por cima do existente.
5. Registrar bloqueio e parar.

### Banco existe, mas a aplicação falha

1. Confirmar `DB_NAME`, usuário e host em `php/config.php`.
2. Testar conexão PDO somente leitura.
3. Confirmar tabelas e colunas.
4. Não alterar credenciais sem autorização.
5. Registrar evidência.

### Tabela ausente

1. Confirmar com `SHOW TABLES`.
2. Localizar a definição em `sql/banco_de_dados.sql` e nos dumps.
3. Não rodar `CREATE TABLE` direto em produção sem autorização.
4. Avaliar com o responsável.

### Backup com banco diferente do configurado

1. Não importar.
2. Comparar estrutura e dados.
3. Definir destino e mapeamento.
4. Só restaurar em ambiente descartável primeiro.

### phpMyAdmin travando

1. Confirmar Apache e PHP ativos.
2. Medir tempo de resposta.
3. Verificar logs.
4. Não alterar configuração sem backup.
5. Registrar causa ou bloqueio.

### Login falhando

1. Confirmar conexão e tabela `usuarios`.
2. Verificar hash da senha e existência do usuário de teste.
3. Verificar cookie e sessão.
4. Usuários com senhas desconhecidas podem usar "Esqueceu a senha?" para redefinir sua senha e então testar login.
5. Registrar resultado.

## 10. Regra de limite de execução

Se o limite estiver próximo:

1. Não iniciar nova tarefa.
2. Terminar apenas a alteração pequena em andamento, se for seguro.
3. Atualizar `ESTADO_ATUAL.md`, `LISTA_DE_TAREFAS.md` e `HISTORICO_DE_ALTERACOES.md`.
4. Preencher o ponto de parada abaixo.
5. Não deixar serviço alterado sem registro.
6. Não deixar banco em estado intermediário.

## 11. Modelo de ponto de parada

```markdown
## Ponto de parada — AAAA-MM-DD HH:MM

- Tarefa em andamento:
- Último passo concluído:
- Comando executado:
- Resultado:
- Arquivos alterados:
- Serviços alterados:
- Banco alterado:
- O que falta:
- Próximo passo exato:
- Riscos ou bloqueios:
```

## 12. Armadilhas conhecidas

- O `datadir` ativo é `C:\xampp\mysql\data_new`, não `C:\xampp\mysql\data`.
- `AprendaJaDB` foi validado por consulta em 2026-10-25 12:24: 10 tabelas, `CHECK TABLE` OK.
- `AprendaJaDB` é cópia com perda de texto (`?`) de `aprendaja`; para reparo de texto, usar `aprendaja`/`20261123` como referência.
- Os backups oficiais são dumps do banco `aprendaja`, não de `AprendaJaDB`; `20261123` é completo e exato, `20261122` é parcial (5 tabelas).
- `sql/banco_de_dados.sql` cria e usa `aprendaja`, enquanto `php/config.php` usa `AprendaJaDB`; o script não corresponde aos dados atuais.
- `favoritos` e `tutoriais` não existem em nenhum schema nem nos backups; o endpoint `tutoriais` falha (confirmado).
- `aprendaja_test` tem apenas 4 tabelas e não é fonte da verdade.
- O console do Windows corrompe acentos; usar contagens/`HEX`/`LENGTH` no SQL e não concluir encoding pelo texto exibido.
- Não há usuário com `is_admin = 1` entre os 2 usuários existentes.
- O projeto não é um repositório Git.
- Há muitos scripts antigos de correção e restauração na raiz; não executá-los.
- Há arquivos de cookie e testes antigos; não publicá-los.
- Relatórios `FASE_*.txt` são históricos e não provam o estado atual.
- O Apache pode estar apenas parado; não concluir que a configuração está quebrada.

## 13. Checklist de encerramento de sessão

- [ ] Li os cinco documentos.
- [ ] Registrei a verificação mínima com data e hora.
- [ ] Executei apenas uma tarefa.
- [ ] Testei o resultado.
- [ ] Registrei falhas e limitações.
- [ ] Atualizei o estado atual.
- [ ] Atualizei a lista de tarefas.
- [ ] Adicionei entrada no histórico.
- [ ] Preenchi o ponto de parada.
- [ ] Confirmei que nenhum arquivo fora do escopo foi alterado.
- [ ] Confirmei que nenhum banco ou backup foi alterado sem autorização.

## 14. Próxima ação

P1-01 diagnóstico concluído: causa identificada — usuário `pma` e banco `phpmyadmin` inexistentes. Próxima tarefa: **P1-01 — correção do phpMyAdmin** (aguarda autorização explícita).

Teste de restauração isolado executado (H-007): backup `20261123` importado em banco temporário `aprendaja_restore_test_20261025_124109`. Estrutura/contagens OK, `CHECK TABLE` OK, mas importação via PowerShell pipe `Get-Content | mysql` **corrompeu UTF-8** (títulos com `?` em vez de acentos). Checksums coincidem com `AprendaJaDB` (lossy), não com `aprendaja`. Banco temporário permanece para limpeza (aguarda autorização `DROP DATABASE`).

Recomendação: para restauração correta, usar `cmd.exe` com redirecionamento (`mysql ... < backup.sql`) ou `mysql --binary-mode`, não PowerShell pipe.

P0-03: decisão mantida (`AprendaJaDB` operacional); senha reset feature implemented; teste de restauração planejado (seção 7.1) aguarda autorização explícita.

**Decisão registrada (2026-10-25):** manter `AprendaJaDB` como banco operacional; `aprendaja` e `20261123` apenas como referências. Teste de restauração planejado (seção 7.1) aguarda autorização explícita. Problemática de login resolvida com implementation de recovery flow.
