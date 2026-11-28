H-031 — 2026-11-21 — Atualização de versões de script src em arquivos .html (CONCLUIDO)

### Objetivo
Atualizar o parâmetro de versão (cache-busting) nos arquivos .html de todas as páginas do AprendaJá:
- app.js: `?v=20261120b` → `?v=20261121b`
- componentes.js: `?v=20261118b` ou `?v=20261120b` → `?v=20261121b`

### Arquivos modificados
- 17 arquivos em html/ (pasta raiz)
- 12 arquivos em aprendaja/html/ (subpasta)
- 2 arquivos avulsos de curso (course1.html, course3.html)
- Total: 31 arquivos .html na pasta raiz + 7 na subpasta = 38 arquivos alterados

### Método
- Uso da ferramenta Edit para edições diretas em arquivos selecionados
- Uso do PowerShell -replace para atualizações em lote de múltiplos arquivos
- Verificação por leitura de arquivos confirmando as alterações

### Confirmação
Todos os arquivos verificados confirmam a presença de `?v=20261121b` tanto nos tags `<script src="../js/app.js">` quanto em `<script src="../js/componentes.js">`.

### Status: CONCLUÍDO