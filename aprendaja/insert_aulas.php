<?php
$host = "localhost";
$db = "aprendaja";
$user = "root";
$pass = "";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "INSERT INTO aulas (modulo_id, titulo, descricao, conteudo, duracao_minutos, ordem, tipo) VALUES
(1, "Microsoft Word - Introdução", "Primeira aula sobre Word", "Conteúdo da aula 1", 5, 1, "texto"),
(1, "Microsoft Word - Formatação", "Segunda aula sobre formatação", "Conteúdo da aula 2", 5, 2, "texto"),
(1, "Microsoft Word - Salvar", "Terceira aula sobre salvar documentos", "Conteúdo da aula 3", 5, 3, "texto"),
(1, "Microsoft Word - Imprimir", "Quarta aula sobre imprimir", "Conteúdo da aula 4", 5, 4, "texto"),
(1, "Microsoft Word - Dicas", "Quinta aula com dicas de Word", "Conteúdo da aula 5", 5, 5, "texto"),
(2, "Microsoft Excel - Basics", "Primeira aula sobre Excel", "Conteúdo da aula 6", 5, 1, "texto"),
(2, "Microsoft Excel - Formulas", "Segunda aula sobre fórmulas", "Conteúdo da aula 7", 5, 2, "texto"),
(2, "Microsoft Excel - Gráficos", "Terceira aula sobre gráficos", "Conteúdo da aula 8", 5, 3, "texto"),
(2, "Microsoft Excel - Planilhas", "Quarta aula sobre planilhas", "Conteúdo da aula 9", 5, 4, "texto"),
(2, "Microsoft Excel - Dicas", "Quinta aula com dicas de Excel", "Conteúdo da aula 10", 5, 5, "texto"),
(3, "Microsoft PowerPoint - Início", "Primeira aula sobre PowerPoint", "Conteúdo da aula 11", 5, 1, "texto"),
(3, "Microsoft PowerPoint - Slides", "Segunda aula sobre criar slides", "Conteúdo da aula 12", 5, 2, "texto"),
(3, "Microsoft PowerPoint - Transições", "Terceira aula sobre transições", "Conteúdo da aula 13", 5, 3, "texto"),
(3, "Microsoft PowerPoint - Animações", "Quarta aula sobre animações", "Conteúdo da aula 14", 5, 4, "texto"),
(4, "Organização - Planos", "Primeira aula sobre organizar planos", "Conteúdo da aula 15", 5, 1, "texto"),
(4, "Organização - Pastas", "Segunda aula sobre pastas", "Conteúdo da aula 16", 5, 2, "texto"),
(4, "Organização - Backup", "Terceira aula sobre backup", "Conteúdo da aula 17", 5, 3, "texto"),
(1, "Word - Revisão", "Sexta aula sobre revisão", "Conteúdo da aula 18", 5, 6, "texto"),
(1, "Word - Modelos", "Sétima aula sobre modelos", "Conteúdo da aula 20", 5, 7, "texto"),
(2, "Excel - Tabelas", "Oitava aula sobre tabelas", "Conteúdo da aula 21", 5, 6, "texto"),
(2, "Excel - Gráficos Avançados", "Nona aula sobre gráficos avançados", "Conteúdo da aula 22", 5, 7, "texto"),
(3, "PowerPoint - Layout", "Décima aula sobre layout", "Conteúdo da aula 23", 5, 5, "texto"),
(3, "PowerPoint - Master", "Décima primeira aula sobre master", "Conteúdo da aula 24", 5, 6, "texto"),
(4, "Organização - Nuvem", "Décima segunda aula sobre nuvem", "Conteúdo da aula 25", 5, 4, "texto"),
(1, "Word - Compartilhamento", "Décima terceira aula sobre compartilhamento", "Conteúdo da aula 26", 5, 8, "texto"),
(2, "Excel - Segurança", "Décima quarta aula sobre segurança", "Conteúdo da aula 27", 5, 8, "texto"),
(3, "PowerPoint - Exportar", "Décima quinta aula sobre exportar", "Conteúdo da aula 28", 5, 7, "texto");";

if ($conn->multi_query($sql) === TRUE) {
    echo "Successfully inserted " . $conn->affected_rows . " aula records";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?
