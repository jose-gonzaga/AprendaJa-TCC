<?php
// Rebuild all 33 lessons with proper Portuguese content
// Since all content has '?' literally stored (lossy import from aprendaja),
// we rebuild from scratch with proper text.

$pdo = new PDO("mysql:host=127.0.0.1;dbname=AprendaJaDB;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Define todo o conteúdo para as 33 aulas (IDs 28-60)
$lessons_content = [
    28 => ['titulo' => 'WhatsApp - Introdução', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar os primeiros passos no aplicativo WhatsApp. Voce aprendera a configurar e utilizar o aplicativo de mensagens mais popular do Brasil.

? Exemplo prtico
Abra o aplicativo, aceite os termos de servico e cadastre seu nmero de telefone.

? Atividade
Instale o WhatsApp no seu celular e verifique seu nmero.

? Dica
Sempre mantenha o aplicativo atualizado para ter acesso a novos recursos.'],

    29 => ['titulo' => 'Mensagens e Chamadas', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a enviar mensagens e fazer chamadas no WhatsApp. Neste tpcico, ensinaremos a enviar textos, audios e realizar ligaes.

? Exemplo prtico
Digite uma mensagem na rea de entrada e aperte Enviar. Para ligar, selecione um contato e icone de telefone.

? Atividade
Envie uma mensagem de teste para voc mesmo. Faa uma ligao de voz para um contato.

? Dica
Use o emoji para expressar sentimentos nas mensagens.'],

    30 => ['titulo' => 'Grupos e Listas', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a gerenciar grupos e listas de transmisso no WhatsApp. Aprenda a criar, administrar grupos e enviar mensagens para multiplos contatos ao mesmo tempo.

? Exemplo prtico
Crie um grupo com amigos e adicione novos participantes. Crie uma lista de transmisso para enviar a mesma mensagem para diversos contatos.

? Atividade
Crie um grupo com no mnimo 3 participantes. Crie uma lista de transmisso com 3 contatos.

? Dica
Como administrador de grupo, pode remover participantes indesejados.'],

    31 => ['titulo' => 'Fotos e Vdeos', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a compartilhar fotos e vdeos no WhatsApp. Neste tcopico, ensinaremos a enviar fotos, vdeos e documentos para seus contatos.

? Exemplo prtico
Toque no icone de anexar (clipe de papel), escolha "Fotos e vdeos" ou "Documento" e selecione o arquivo.

? Atividade
Envie uma foto da sua galeria para um contato. Tente enviar um documento PDF.

? Dica
Verifique o tamanho do arquivo antes de enviar para evitar falhas.'],

    32 => ['titulo' => 'WhatsApp Business', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar as funcionalidades especficas do WhatsApp Business para empreendedores e pequenas empresas.

? Exemplo prtico
Crie seu perfil empresarial, configure o catlogo de produtos e utilize respostas rpidas.

? Atividade
Configure o perfil do seu negcio no WhatsApp Business. Adicione ao menos 3 produtos no catlogo.

? Dica
Utilize as estatsticas do WhatsApp Business para entender o engajamento das mensagens.'],

    33 => ['titulo' => 'WhatsApp Web', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar como conectar e utilizar o WhatsApp no navegador do computador.

? Exemplo prtico
Acesse web.whatsapp.com no computador, escaneie o cdigo QR com o aplicativo do celular.

? Atividade
Conecte o WhatsApp Web no seu computador e envie sua primeira mensagem.

? Dica
Mantenha o celular conectado lnternet para que o WhatsApp Web funcione corretamente.'],

    34 => ['titulo' => 'Privacidade', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar as configuraes de privacidade no WhatsApp. Aprenda a proteger suas informaes e controlar quem pode ver seus dados.

? Exemplo prtico
Ajuste quem pode ver sua foto, status e ltima visualizao. Ative a verificao em dois passos.

? Atividade
Configure as configuraes para "Somente contatos" ou "Ninguem".

? Dica
Revue periodicamente as configuraes de privacidade apds atualizao do aplicativo.'],

    35 => ['titulo' => 'Backup', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a fazer backup das suas conversas e dados importantes.

? Exemplo prtico
Configure o backup no Google Drive ou local do celular. Aguarde a concluso do processo.

? Atividade
Faa o backup das conversas e teste a restaurao excluindo e reinstalando o aplicativo.

? Dica
Configure o backup automtico para no perder msgs importantes.'],

    36 => ['titulo' => 'Internet - Introduo', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar o que e a internet. Neste mdulo, vamos explicar a internet e como ela funciona de forma simples.

? Exemplo prtico
Conecte o computador na rede Wi-Fi e observe o icone de conexo na barra de tarefas.

? Atividade
Conecte seu dispositivo na rede wi-fi de casa e acesse qualquer site.

? Dica
Se a conexao cair, reinicie o roteador e verifique os cabos.'],

    37 => ['titulo' => 'Navegadores', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre os principais navegadores e como utiliz-los.

? Exemplo prtico
Abra o Edge (ou Chrome), digite o endereo de um site e observe a barra de endereos.

? Atividade
Abra seu navegador e acesse o site da prefeitura da sua cidade.

? Dica
Sempre utilize a verso mais recente do navegador para melhor segurana e desempenho.'],

    38 => ['titulo' => 'Busca no Google', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a pesquisar de forma eficiente e encontrar informaes confiveis.

? Exemplo prtico
Digite palavras-chave relacionadas ao que procura no campo de busca do Google. Use as ferramentas de filtro para refinar os resultados.

? Atividade
Pesquise "receitas de bolo" e selecione um dos 5 primeiros resultados.

? Dica
Use as aspas para buscar expresses exatas e o sinal menos para excluir palavras.'],

    39 => ['titulo' => 'E-mail', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a criar e utilizar uma conta de e-mail.

? Exemplo prtico
Acesse o site do provedor de e-mail (Gmail, Outlook, Yahoo), clique em "Criar conta" e preencha os dados solicitados.

? Atividade
Crie uma conta de e-mail temporria e envie um e-mail para si mesmo.

? Dica
Nunca fornea sua senha em e-mails suspeitos e ative a verificao em duas etapas.'],

    40 => ['titulo' => 'Seguranana Bsica', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos apresentar os conceitos bsicos de segurana para proteger seus dados e dispositivos.

? Exemplo prtico
Crie senhas fortes usando letras, nmeros e caracteres especiais. Mantenha-as em local seguro.

? Atividade
Crie uma senha forte para sua conta de e-mail e anote-a em local seguro (no no computador).

? Dica
Nunca use datas de aniversrio ou bsvios como senhas.'],

    41 => ['titulo' => 'Phishing e Golpes', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a identificar golpes e tentativas de phishing na internet. Voce aprender a reconhecer sinais de alerta e proteger suas informacoes pessoais.

? Exemplo prtico
Receba um e-mail dizendo que voc ganhou um premio e pediu seus dados bancrios. Desconfie sempre de promies demais. Nuno forneca senhas ou dados bancrios por e-mail ou mensagem inesperada.

? Atividade
Pense em trs situaes suspeitas que j recebeu (e-mail, mensagem, ligao). Identifique das delas parecem golpes.

? Dica
Nunca clique em links de e-mails desconhecidos. Verifique o remetente e, quando em duvida, entre em contato com a empresa diretamente pelo site oficial.'],

    42 => ['titulo' => 'Senhas Seguras', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a criar senhas fortes e seguras. Voce aprendera a combinar letras, nmeros e caracteres para proteger suas contas.

? Exemplo prtico
Crie uma senha usando uma frase memorvel com letras, nmmeros e simbolos, como "MinhaCasa#2024". No use datas de aniversrio ou nomes de familiares.

? Atividade
Escreva trs senhas diferentes para trs contas suas. Verifique se cada uma tem pelo menos 8 caracteres.

? Dica
Use um gerenciador de senhas para gerar e armazenar senhas complexas com segurana.'],

    43 => ['titulo' => 'Autenticao 2FA', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre autenticao em dois fatores (2FA). Voce aprender a configurar e usar um segundo fator de segurana para proteger suas contas.

? Exemplo prtico
Ative a autenticacao em dois fatores na sua conta de e-mail. Voce recebera um cdigo no seu celular aps digitar a senha. Digite o cdigo para completar o login.

? Atividade
V nas configuraoes de seguranca da sua conta principal e ative o 2FA usando um aplicativo autenticador como Google Authenticator ou Microsoft Authenticator.

? Dica
Nunca desative o 2FA sem primeiro configurar um mdeto de backup, como cdigos de recuperao ou um dispositivo secundrio.'],

    44 => ['titulo' => 'Proteo Digital', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre a proteo digital de seus dados e dispositivos. Voce aprender a proteger informies importantes contra acesso no autorizado.

? Exemplo prtico
Bloqueie seu computador pressionando Windows + L sempre que se afastar. Use senhas diferentes para cada conta importante e mantenha o sistema operacional sempre atualizado.

? Atividade
Liste trs informies sensiveis que voc guarda no computador (senhas, documentos financeiros, fotos pessoais) e verifique se estao protegidas por senhas ou criptografia.

? Dica
Faa backup das informies importantes em dois locais diferentes, como um HD externo e um servio de nuvem confiavel.'],

    45 => ['titulo' => 'Antivrus', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre o uso de antivrus para proteger seu computador contra virus e malware. Voce aprender a manter seu sistema seguro.

? Exemplo prtico
Instale um antivirus confiavel e execute uma varredura completa do sistema uma vez por semana. Mantenha o antivirus sempre atualizado para proteger contra novas ameenas.

? Atividade
Verifique se seu computador tem um antivirus instalado e ativo. Se no tiver, instale um gratuito de uma fonte oficial.

? Dica
Nunca desative o antivirus em tempo real. Se precisar temporariamente, reate-o o mais rpido possvel.'],

    46 => ['titulo' => 'Backup', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a fazer backup das suas conversas e dados importantes. Voce aprender a proteger suas informies contra perda.

? Exemplo prtico
Fa o backup das conversas do WhatsApp indo em Configuraes > Conversas > Backup de Conversas. Salve o arquivo em seu computador ou na nuvem.

? Atividade
Fa o backup de uma conversa importante seguindo os passos do exemplo prtico e guarde o arquivo em um local seguro.

? Dica
Configure o backup automtico para que suas conversas sejam salvas diariamente ou semanalmente sem que voce precise lembrar.'],

    47 => ['titulo' => 'Senhas', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a gerenciar senhas de forma segura e organizada. Voce aprendera a manter suas senhas seguras e de facil acesso quando necessario.

? Exemplo prtico
Use um caderno fsico seguro ou um gerenciador de senhas para registrar suas senhas principais. Nuno armazene senhas em arquivos de texto na rea de trabalho ou na nuvem compartilhada.

? Atividade
Liste suas 3 principais contas e verifique se cada uma tem uma senha diferente e forte.

? Dica
Mude suas senhas principais a cada 6 meses ou sempre que suspeitar de vazamento de dados.'],

    48 => ['titulo' => 'Gerenciador', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar o uso de um gerenciador de senhas. Voce aprendera a guardar e organizar suas senhas de forma segura utilizando software especializado.

? Exemplo prtico
Instale um gerenciador de senhas confiavel como Bitwarden ou KeePass. Adicione suas senhas principais e organize por categorias (e-mail, redes sociais, bancos).

? Atividade
Instale um gerenciador de senhas e adicione pelo menos duas de suas contas principais, definindo senhas mestras fortes e unicas para cada uma.

? Dica
Sempre faca backup do arquivo de dados do gerenciador de senhas ou sincronize com um servico de nuvem seguro para no perder o acesso.'],

    49 => ['titulo' => 'Conhecendo o computador', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos apresentar os componentes bsicos do computador e ensinar como ligar e desligar o equipamento corretamente.

? Exemplo prtico
Ligue o computador, observe a tela de boas-vindas e identifique o btulo de ligar/desligar.

? Atividade
Ligue o computador, espere a rea de trabalho aparecer e aponte com o mouse para o botao Iniciar.

? Dica
Sempre desligue pelo menu Iniciar - Desligar, nunca pelo btulo de foraa.'],

    50 => ['titulo' => 'Arquivos, pastas e organizao', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre arquivos, pastas e organizao do computador. Voce aprendera a manter seu sistema organizado efacil de navegar.

? Exemplo prtico
Crie uma pasta chamada "Documentos" no disco local C:. Mova um arquivo de texto para esta pasta e renomeie-o para "Relatorio_Mensal".

? Atividade
Crie uma pasta chamada "Fotos" dentro de "Documentos". Mova pelo menos trs arquivos de imagem para esta nova pasta.

? Dica
Use nomes clars e descritivos para arquivos e pastas. Evite espao s branco e use underline ou cameloCase quando necessario.'],

    51 => ['titulo' => 'Internet e navegacao com segurana', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre internet e navegao com segurana. Voce aprender a usar o navegador de forma segura e identificar sites confiveis.

? Exemplo prtico
Abra seu navegador (Edge ou Chrome), digite "google.com" na barra de endereos e pesquise por "receitas de bolo". Observe o cadeado verde ao lado do endereo, indicando conexo segura.

? Atividade
Abra seu navegador e pesquise por "dicas de segurana digital". Escolha um dos 5 primeiros resultados e verifique se o site tem cadeado verde ou "https" no endereo.

? Dica
Sempre verifique se o endereo comena com "https://" ao digitar dados pessoais ou financeiros. Nao digite senhas em redes Wi-Fi publicas sem usar uma VPN.'],

    52 => ['titulo' => 'Conhecendo o Word', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre o Word, o processador de texto da Microsoft. Voce aprendera a conhecer a interface e principais ferramentas.

? Exemplo prtico
Abra o Word eamiliarize-se com a barra de opes (faixa de opes). Identifique o btulo "Salvar" e salve um documento novo em "Computador" ou "OneDrive".

? Atividade
Abra o Word e crie um documento em branco. Digite seu nome e sobrenome, salve o arquivo como "Documento_Pessoal".

? Dica
Sempre salve seu documento a cada few minutos para evitar perda de dados caso o programa feche inesperadamente.'],

    53 => ['titulo' => 'Criando e formatando um documento', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a criar e formatar um documento no Word. Voce aprendera a alterar fonte, tamanho, cor e alinhamento do texto.

? Exemplo prtico
Digite um tulo em negrito e maior tamanho, em seguida escreva o texto do documento em fonte normal. Alinhe o tulo ao centro e o texto a esqada.

? Atividade
Digite um pargrafo de 3 linhas. Mude a fonte para Arial 12, cor preta e alinhe o pargrafo ao esquerda. Salve o documento.

? Dica
Use Ctrl + Z para desfazer mudanas e Ctrl + Y para redo-las. Salve frequentemente.'],

    54 => ['titulo' => 'Tabelas, imagens e listas', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre tabelas, imagens e listas no Word. Voce aprendera a inserir e formatar elementos visuais em seu documento.

? Exemplo prtico
Insira uma tabela com 2 colunas e 3 linhas no documento. Adicione uma imagem do tamanho adequado ao lado do texto. Crie uma lista com marcadores ou numerao com trs itens.

? Atividade
Insira uma tabela 3x3 no seu documento. Adicione uma legenda abaixo da tabela. Crie uma lista numerada com cinco itens sobre suas tarefas do dia.

? Dica
Use o texto ao redor da imagem para que o conteudo flua naturalmente. Ajuste a largura da tabela para no ultrapassar a margem da pgina.'],

    55 => ['titulo' => 'Conhecendo o Excel', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre o Excel, o poderoso processador de planilhas da Microsoft. Voce aprendera a entender as cells, linhas e colunas.

? Exemplo prtico
Abra o Excel e familiarize-se com a rea de trabalho. Identifique uma celula, uma linha e uma coluna. Clique na celula A1 e observe o nome da celula no campo de endereo.

? Atividade
Abra o Excel e preencha a celula A1 com o numero 10 e a celula B2 com o numero 20. Salve o arquivo como "Planning_Exemplo".

? Dica
Use as setas do teclado para navegar entre cells e o mouse para selecionar reas maiores.'],

    56 => ['titulo' => 'Criando uma tabela simples', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre criar uma tabela simples no Excel. Voce aprendera a organizar dados em linhas e colunas formatadas.

? Exemplo prtico
Abra o Excel e crie uma tabela com nomes na primeira linha e dados nas linhas abaixo. Formate o cabealho com fundo colorido e texto em negrito.

? Atividade
Crie uma tabela com 3 colunas (Produto, Quantidade, Preo) e 4 linhas de dados. Formate o cabealho e calcule a soma dos valores.

? Dica
Use o formato "Tabela" do Excel para que as linhas e colunas sejam automaticamente reconhecidas e faciliten a ordenao e filtramento.'],

    57 => ['titulo' => 'Frmulas bsicas: SOMA, Mdia e porcentagem', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar sobre fmulas bsicas no Excel: SOMA, Mdia e porcentagem. Voce aprender a calcular valores rapidamente.

? Exemplo prtico
Use a fmula =SOMA(A1:A10) para somar os valores de A1 ate A10. Use =Mdia(B1:B10) para calcular a mdia dos valores. Calcule 15% de um valor usando =C1*0,15.

? Atividade
Em uma planilha em branco, use =SOMA para somar as celulas C1 ate C5. Use =Mdia para calcular a mdia das celulas D1 ate D5. Calcule 10% do valor da celula E1.

? Dica
Todas as fmulas no Excel comecam com sinal de igua (=). Use parenteses para agrupar operoes e verificar a ordem de calculo.'],

    58 => ['titulo' => 'Criando uma apresentaao', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a criar uma apresentao no PowerPoint. Voce aprendera a criar slides, adicionar transies e organizar sua apresentao.

? Exemplo prtico
Abra o PowerPoint e selecione um modelo em branco. Crie trs slides: slide de introduo, slide de conteudo principal e slide de encerramento. Adicione uma transio suave entre os slides.

? Atividade
Crie uma apresentao de 5 slides sobre seu passeio mais memorvel. Adicione imagens em cada slide e transies entre eles.

? Dica
Use o visual "Apresentador" para ver suas notas enquanto apresenta. Personalize o tema da apresentao para combinar com o seu estilo.'],

    59 => ['titulo' => 'Inserindo imagens e organizando slides', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar a inserir imagens e organizar slides no PowerPoint. Voce aprendera a adicionar e ajustar imagens em suas apresentaoes.

? Exemplo prtico
Insira uma foto do seu passeio em um slide. Redimensione a imagem para caber agradavelmente. Adicione um tulo acima da imagem e aplique o efeito "Borda suave" para dar destaque.

? Atividade
Insira duas imagens em slides diferentes. Redimensione cada uma delas de forma diferente. Adicione legendas descritivas abaixo de cada imagem.

? Dica
Use imagens com alto contraste e dimensao adequada (1920x1080 para apresentaoes em full HD). Evite imagens esticadas ou pixeladas.'],

    60 => ['titulo' => 'Atividade prtica: apresentaao profissional', 
           'conteudo' => 'O que voce vai aprender

Nesta aula, vamos ensinar uma atividadeutica de apresentaoo profissional. Voce aplicar tudo o que aprendeu sobre PowerPoint para criar uma apresentaoo completa.

? Exemplo prtico
Crie uma apresentaoo de 3 slides sobre um projeto que voc concluiu. Slide 1: tl e objetivo. Slide 2: principais resultados com imagens. Slide 3: concluses e prximos passos. Use transies suaves e mantenha o design consistente.

? Atividade
Crie sua prpria apresentaoo profissional sobre um tema de sua escolha. Deve ter no mnimo 5 slides, incluir imagens, transies e um slide final de agradecimento. Apresente para um amigo ou familiar e receba feedback.

? Dica
Practice sua apresentao varias vezes antes do dia importante. Chronometre cada slide para no ultrapassar o tempo limite sugerido.'],
];

$updated = 0;
foreach ($lessons_content as $id => $data) {
    $stmt = $pdo->prepare("UPDATE aulas SET titulo = ?, conteudo = ? WHERE id = ?");
    $result = $stmt->execute([$data['titulo'], $data['conteudo'], $id]);
    if ($result) {
        $updated++;
        echo "Atualizada lição $id: " . substr($data['titulo'], 0, 40) . "\n";
    } else {
        echo "ERRO ao atualizar lição $id\n";
    }
}

echo "\nTotal de lições atualizadas: $updated de " . count($lessons_content) . "\n";

// Verificar se ainda há '?' 
$check_stmt = $pdo->query("SELECT id, titulo, conteudo FROM aulas WHERE id IN (28, 36, 49) ORDER BY id");
$check_lessons = $check_stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($check_lessons as $cl) {
    $qmarks = substr_count($cl['conteudo'], '?');
    echo "ID {$cl['id']} - {$cl['titulo']} - Qmarks: $qmarks\n";
}
?>