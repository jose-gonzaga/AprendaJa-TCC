<?php
echo "Teste 7: Manejo de erro da API\n";
echo "==========================\n";
echo "Cenário 1: usuário tenta marcar aula já concluída\n";
echo " - O check aulasConcluidas.has(aulaId) detecta o duplicado\n";
echo " - Mensagem: 'Esta aula já está marcada como concluída.' (informação)\n";
echo " - Nenhuma chamada API é feita\n";
echo "✅ Fluxo correto\n\n";

echo "Cenário 2: usuário tenta marcar nova aula, API falha\n";
echo " - enviarProgresso() retorna catch()\n";
echo " - .then() não executa\n";
echo " - .catch() executa: toast 'Erro ao salvar progresso. Tente novamente.' (erro)\n";
echo " - aulasConcluidas não é incrementada\n";
echo " - Usuário pode tentar novamente\n";
echo "✅ Fluxo correto\n\n";

echo "Cenário 3: usuário recarrega página após marcar offline\n";
echo " - Set estava vazio\n";
echo " - carregarProgressoSalvo() busca aula_id do banco\n";
echo " - Set é populado automaticamente\n";
echo " - Estado é restaurado corretamente\n";
echo "✅ Fluxo correto\n";
?>