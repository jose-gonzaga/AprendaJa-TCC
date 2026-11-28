CREATE DATABASE IF NOT EXISTS `AprendaJaDB` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `AprendaJaDB`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET UNIQUE_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: AprendaJaDB
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `aulas`
--

DROP TABLE IF EXISTS `aulas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `aulas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `modulo_id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text DEFAULT NULL,
  `conteudo` longtext DEFAULT NULL,
  `arquivo_path` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `imagem_path` varchar(255) DEFAULT NULL,
  `duracao_minutos` int(11) DEFAULT 5,
  `ordem` int(11) DEFAULT 1,
  `tipo` varchar(50) DEFAULT 'texto',
  PRIMARY KEY (`id`),
  KEY `modulo_id` (`modulo_id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aulas`
--

LOCK TABLES `aulas` WRITE;
/*!40000 ALTER TABLE `aulas` DISABLE KEYS */;
INSERT INTO `aulas` VALUES (28,5,'WhatsApp - Introdução','Primeiros passos no WhatsApp','O que voce vai aprender\n\nNesta aula, vamos ensinar os primeiros passos no aplicativo WhatsApp. Voce aprendera a configurar e utilizar o aplicativo de mensagens mais popular do Brasil.\n\n? Exemplo prtico\nAbra o aplicativo, aceite os termos de servico e cadastre seu nmero de telefone.\n\n? Atividade\nInstale o WhatsApp no seu celular e verifique seu nmero.\n\n? Dica\nSempre mantenha o aplicativo atualizado para ter acesso a novos recursos.',NULL,NULL,NULL,5,1,'texto'),(29,5,'Mensagens e Chamadas','Como enviar mensagens e fazer chamadas','O que voce vai aprender\n\nNesta aula, vamos ensinar a enviar mensagens e fazer chamadas no WhatsApp. Neste tpcico, ensinaremos a enviar textos, audios e realizar ligaes.\n\n? Exemplo prtico\nDigite uma mensagem na rea de entrada e aperte Enviar. Para ligar, selecione um contato e icone de telefone.\n\n? Atividade\nEnvie uma mensagem de teste para voc mesmo. Faa uma ligao de voz para um contato.\n\n? Dica\nUse o emoji para expressar sentimentos nas mensagens.',NULL,NULL,NULL,5,2,'texto'),(30,5,'Grupos e Listas','Gerenciando grupos e listas de transmiss??o','O que voce vai aprender\n\nNesta aula, vamos ensinar a gerenciar grupos e listas de transmisso no WhatsApp. Aprenda a criar, administrar grupos e enviar mensagens para multiplos contatos ao mesmo tempo.\n\n? Exemplo prtico\nCrie um grupo com amigos e adicione novos participantes. Crie uma lista de transmisso para enviar a mesma mensagem para diversos contatos.\n\n? Atividade\nCrie um grupo com no mnimo 3 participantes. Crie uma lista de transmisso com 3 contatos.\n\n? Dica\nComo administrador de grupo, pode remover participantes indesejados.',NULL,NULL,NULL,5,3,'texto'),(31,5,'Fotos e Vdeos','Compartilhando m??dia','O que voce vai aprender\n\nNesta aula, vamos ensinar a compartilhar fotos e vdeos no WhatsApp. Neste tcopico, ensinaremos a enviar fotos, vdeos e documentos para seus contatos.\n\n? Exemplo prtico\nToque no icone de anexar (clipe de papel), escolha \"Fotos e vdeos\" ou \"Documento\" e selecione o arquivo.\n\n? Atividade\nEnvie uma foto da sua galeria para um contato. Tente enviar um documento PDF.\n\n? Dica\nVerifique o tamanho do arquivo antes de enviar para evitar falhas.',NULL,NULL,NULL,5,3,'texto'),(32,6,'WhatsApp Business','Usando o WhatsApp Business','O que voce vai aprender\n\nNesta aula, vamos ensinar as funcionalidades especficas do WhatsApp Business para empreendedores e pequenas empresas.\n\n? Exemplo prtico\nCrie seu perfil empresarial, configure o catlogo de produtos e utilize respostas rpidas.\n\n? Atividade\nConfigure o perfil do seu negcio no WhatsApp Business. Adicione ao menos 3 produtos no catlogo.\n\n? Dica\nUtilize as estatsticas do WhatsApp Business para entender o engajamento das mensagens.',NULL,NULL,NULL,5,1,'texto'),(33,6,'WhatsApp Web','Usando no computador','O que voce vai aprender\n\nNesta aula, vamos ensinar como conectar e utilizar o WhatsApp no navegador do computador.\n\n? Exemplo prtico\nAcesse web.whatsapp.com no computador, escaneie o cdigo QR com o aplicativo do celular.\n\n? Atividade\nConecte o WhatsApp Web no seu computador e envie sua primeira mensagem.\n\n? Dica\nMantenha o celular conectado lnternet para que o WhatsApp Web funcione corretamente.',NULL,NULL,NULL,5,2,'texto'),(34,6,'Privacidade','Configura????es de privacidade','O que voce vai aprender\n\nNesta aula, vamos ensinar as configuraes de privacidade no WhatsApp. Aprenda a proteger suas informaes e controlar quem pode ver seus dados.\n\n? Exemplo prtico\nAjuste quem pode ver sua foto, status e ltima visualizao. Ative a verificao em dois passos.\n\n? Atividade\nConfigure as configuraes para \"Somente contatos\" ou \"Ninguem\".\n\n? Dica\nRevue periodicamente as configuraes de privacidade apds atualizao do aplicativo.',NULL,NULL,NULL,5,3,'texto'),(35,6,'Backup','Backup de conversas','O que voce vai aprender\n\nNesta aula, vamos ensinar a fazer backup das suas conversas e dados importantes.\n\n? Exemplo prtico\nConfigure o backup no Google Drive ou local do celular. Aguarde a concluso do processo.\n\n? Atividade\nFaa o backup das conversas e teste a restaurao excluindo e reinstalando o aplicativo.\n\n? Dica\nConfigure o backup automtico para no perder msgs importantes.',NULL,NULL,NULL,5,3,'texto'),(36,7,'Internet - Introduo','O que ?? a internet','O que voce vai aprender\n\nNesta aula, vamos ensinar o que e a internet. Neste mdulo, vamos explicar a internet e como ela funciona de forma simples.\n\n? Exemplo prtico\nConecte o computador na rede Wi-Fi e observe o icone de conexo na barra de tarefas.\n\n? Atividade\nConecte seu dispositivo na rede wi-fi de casa e acesse qualquer site.\n\n? Dica\nSe a conexao cair, reinicie o roteador e verifique os cabos.',NULL,NULL,NULL,5,1,'texto'),(37,7,'Navegadores','Navegadores web','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre os principais navegadores e como utiliz-los.\n\n? Exemplo prtico\nAbra o Edge (ou Chrome), digite o endereo de um site e observe a barra de endereos.\n\n? Atividade\nAbra seu navegador e acesse o site da prefeitura da sua cidade.\n\n? Dica\nSempre utilize a verso mais recente do navegador para melhor segurana e desempenho.',NULL,NULL,NULL,5,2,'texto'),(38,7,'Busca no Google','Como pesquisar','O que voce vai aprender\n\nNesta aula, vamos ensinar a pesquisar de forma eficiente e encontrar informaes confiveis.\n\n? Exemplo prtico\nDigite palavras-chave relacionadas ao que procura no campo de busca do Google. Use as ferramentas de filtro para refinar os resultados.\n\n? Atividade\nPesquise \"receitas de bolo\" e selecione um dos 5 primeiros resultados.\n\n? Dica\nUse as aspas para buscar expresses exatas e o sinal menos para excluir palavras.',NULL,NULL,NULL,5,3,'texto'),(39,7,'E-mail','Criando e usando e-mail','O que voce vai aprender\n\nNesta aula, vamos ensinar a criar e utilizar uma conta de e-mail.\n\n? Exemplo prtico\nAcesse o site do provedor de e-mail (Gmail, Outlook, Yahoo), clique em \"Criar conta\" e preencha os dados solicitados.\n\n? Atividade\nCrie uma conta de e-mail temporria e envie um e-mail para si mesmo.\n\n? Dica\nNunca fornea sua senha em e-mails suspeitos e ative a verificao em duas etapas.',NULL,NULL,NULL,5,3,'texto'),(40,8,'Seguranana Bsica','Conceitos de seguran??a','O que voce vai aprender\n\nNesta aula, vamos apresentar os conceitos bsicos de segurana para proteger seus dados e dispositivos.\n\n? Exemplo prtico\nCrie senhas fortes usando letras, nmeros e caracteres especiais. Mantenha-as em local seguro.\n\n? Atividade\nCrie uma senha forte para sua conta de e-mail e anote-a em local seguro (no no computador).\n\n? Dica\nNunca use datas de aniversrio ou bsvios como senhas.',NULL,NULL,NULL,5,1,'texto'),(41,8,'Phishing e Golpes','Como identificar golpes e phishing','O que voce vai aprender\n\nNesta aula, vamos ensinar a identificar golpes e tentativas de phishing na internet. Voce aprender a reconhecer sinais de alerta e proteger suas informacoes pessoais.\n\n? Exemplo prtico\nReceba um e-mail dizendo que voc ganhou um premio e pediu seus dados bancrios. Desconfie sempre de promies demais. Nuno forneca senhas ou dados bancrios por e-mail ou mensagem inesperada.\n\n? Atividade\nPense em trs situaes suspeitas que j recebeu (e-mail, mensagem, ligao). Identifique das delas parecem golpes.\n\n? Dica\nNunca clique em links de e-mails desconhecidos. Verifique o remetente e, quando em duvida, entre em contato com a empresa diretamente pelo site oficial.',NULL,NULL,NULL,5,3,'texto'),(42,8,'Senhas Seguras','Criando senhas fortes','O que voce vai aprender\n\nNesta aula, vamos ensinar a criar senhas fortes e seguras. Voce aprendera a combinar letras, nmeros e caracteres para proteger suas contas.\n\n? Exemplo prtico\nCrie uma senha usando uma frase memorvel com letras, nmmeros e simbolos, como \"MinhaCasa#2024\". No use datas de aniversrio ou nomes de familiares.\n\n? Atividade\nEscreva trs senhas diferentes para trs contas suas. Verifique se cada uma tem pelo menos 8 caracteres.\n\n? Dica\nUse um gerenciador de senhas para gerar e armazenar senhas complexas com segurana.',NULL,NULL,NULL,5,3,'texto'),(43,8,'Autenticao 2FA','Autentica????o em dois fatores','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre autenticao em dois fatores (2FA). Voce aprender a configurar e usar um segundo fator de segurana para proteger suas contas.\n\n? Exemplo prtico\nAtive a autenticacao em dois fatores na sua conta de e-mail. Voce recebera um cdigo no seu celular aps digitar a senha. Digite o cdigo para completar o login.\n\n? Atividade\nV nas configuraoes de seguranca da sua conta principal e ative o 2FA usando um aplicativo autenticador como Google Authenticator ou Microsoft Authenticator.\n\n? Dica\nNunca desative o 2FA sem primeiro configurar um mdeto de backup, como cdigos de recuperao ou um dispositivo secundrio.',NULL,NULL,NULL,5,3,'texto'),(44,9,'Proteo Digital','Protegendo seus dados','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre a proteo digital de seus dados e dispositivos. Voce aprender a proteger informies importantes contra acesso no autorizado.\n\n? Exemplo prtico\nBloqueie seu computador pressionando Windows + L sempre que se afastar. Use senhas diferentes para cada conta importante e mantenha o sistema operacional sempre atualizado.\n\n? Atividade\nListe trs informies sensiveis que voc guarda no computador (senhas, documentos financeiros, fotos pessoais) e verifique se estao protegidas por senhas ou criptografia.\n\n? Dica\nFaa backup das informies importantes em dois locais diferentes, como um HD externo e um servio de nuvem confiavel.',NULL,NULL,NULL,5,1,'texto'),(45,9,'Antivrus','Usando antiv??rus','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre o uso de antivrus para proteger seu computador contra virus e malware. Voce aprender a manter seu sistema seguro.\n\n? Exemplo prtico\nInstale um antivirus confiavel e execute uma varredura completa do sistema uma vez por semana. Mantenha o antivirus sempre atualizado para proteger contra novas ameenas.\n\n? Atividade\nVerifique se seu computador tem um antivirus instalado e ativo. Se no tiver, instale um gratuito de uma fonte oficial.\n\n? Dica\nNunca desative o antivirus em tempo real. Se precisar temporariamente, reate-o o mais rpido possvel.',NULL,NULL,NULL,5,2,'texto'),(46,9,'Backup','Fazendo backup','O que voce vai aprender\n\nNesta aula, vamos ensinar a fazer backup das suas conversas e dados importantes. Voce aprender a proteger suas informies contra perda.\n\n? Exemplo prtico\nFa o backup das conversas do WhatsApp indo em Configuraes > Conversas > Backup de Conversas. Salve o arquivo em seu computador ou na nuvem.\n\n? Atividade\nFa o backup de uma conversa importante seguindo os passos do exemplo prtico e guarde o arquivo em um local seguro.\n\n? Dica\nConfigure o backup automtico para que suas conversas sejam salvas diariamente ou semanalmente sem que voce precise lembrar.',NULL,NULL,NULL,5,3,'texto'),(47,10,'Senhas','Gerenciando senhas','O que voce vai aprender\n\nNesta aula, vamos ensinar a gerenciar senhas de forma segura e organizada. Voce aprendera a manter suas senhas seguras e de facil acesso quando necessario.\n\n? Exemplo prtico\nUse um caderno fsico seguro ou um gerenciador de senhas para registrar suas senhas principais. Nuno armazene senhas em arquivos de texto na rea de trabalho ou na nuvem compartilhada.\n\n? Atividade\nListe suas 3 principais contas e verifique se cada uma tem uma senha diferente e forte.\n\n? Dica\nMude suas senhas principais a cada 6 meses ou sempre que suspeitar de vazamento de dados.',NULL,NULL,NULL,5,1,'texto'),(48,10,'Gerenciador','Usando gerenciador de senhas','O que voce vai aprender\n\nNesta aula, vamos ensinar o uso de um gerenciador de senhas. Voce aprendera a guardar e organizar suas senhas de forma segura utilizando software especializado.\n\n? Exemplo prtico\nInstale um gerenciador de senhas confiavel como Bitwarden ou KeePass. Adicione suas senhas principais e organize por categorias (e-mail, redes sociais, bancos).\n\n? Atividade\nInstale um gerenciador de senhas e adicione pelo menos duas de suas contas principais, definindo senhas mestras fortes e unicas para cada uma.\n\n? Dica\nSempre faca backup do arquivo de dados do gerenciador de senhas ou sincronize com um servico de nuvem seguro para no perder o acesso.',NULL,NULL,NULL,5,2,'texto'),(49,1,'Conhecendo o computador','Aprenda os componentes b??sicos do computador e como ligar/desligar.','O que voce vai aprender\n\nNesta aula, vamos apresentar os componentes bsicos do computador e ensinar como ligar e desligar o equipamento corretamente.\n\n? Exemplo prtico\nLigue o computador, observe a tela de boas-vindas e identifique o btulo de ligar/desligar.\n\n? Atividade\nLigue o computador, espere a rea de trabalho aparecer e aponte com o mouse para o botao Iniciar.\n\n? Dica\nSempre desligue pelo menu Iniciar - Desligar, nunca pelo btulo de foraa.',NULL,NULL,NULL,5,1,'texto'),(50,1,'Arquivos, pastas e organizao','Entenda como criar pastas, mover arquivos e manter o computador organized.','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre arquivos, pastas e organizao do computador. Voce aprendera a manter seu sistema organizado efacil de navegar.\n\n? Exemplo prtico\nCrie uma pasta chamada \"Documentos\" no disco local C:. Mova um arquivo de texto para esta pasta e renomeie-o para \"Relatorio_Mensal\".\n\n? Atividade\nCrie uma pasta chamada \"Fotos\" dentro de \"Documentos\". Mova pelo menos trs arquivos de imagem para esta nova pasta.\n\n? Dica\nUse nomes clars e descritivos para arquivos e pastas. Evite espao s branco e use underline ou cameloCase quando necessario.',NULL,NULL,NULL,5,2,'texto'),(51,1,'Internet e navegacao com segurana','Aprenda a abrir o navegador, pesquisar no Google e identificar sites seguros.','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre internet e navegao com segurana. Voce aprender a usar o navegador de forma segura e identificar sites confiveis.\n\n? Exemplo prtico\nAbra seu navegador (Edge ou Chrome), digite \"google.com\" na barra de endereos e pesquise por \"receitas de bolo\". Observe o cadeado verde ao lado do endereo, indicando conexo segura.\n\n? Atividade\nAbra seu navegador e pesquise por \"dicas de segurana digital\". Escolha um dos 5 primeiros resultados e verifique se o site tem cadeado verde ou \"https\" no endereo.\n\n? Dica\nSempre verifique se o endereo comena com \"https://\" ao digitar dados pessoais ou financeiros. Nao digite senhas em redes Wi-Fi publicas sem usar uma VPN.',NULL,NULL,NULL,5,3,'texto'),(52,2,'Conhecendo o Word','Conhe??a a interface do Word: faixa de op????es, r??gua, ??rea de texto.','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre o Word, o processador de texto da Microsoft. Voce aprendera a conhecer a interface e principais ferramentas.\n\n? Exemplo prtico\nAbra o Word eamiliarize-se com a barra de opes (faixa de opes). Identifique o btulo \"Salvar\" e salve um documento novo em \"Computador\" ou \"OneDrive\".\n\n? Atividade\nAbra o Word e crie um documento em branco. Digite seu nome e sobrenome, salve o arquivo como \"Documento_Pessoal\".\n\n? Dica\nSempre salve seu documento a cada few minutos para evitar perda de dados caso o programa feche inesperadamente.',NULL,'https://www.youtube.com/watch?v=km9Jym7D-TM','word_interface.png',5,1,'texto'),(53,2,'Criando e formatando um documento','Aprenda a criar, salvar, formatar texto, alterar fonte, tamanho, cor e alinhamento.','O que voce vai aprender\n\nNesta aula, vamos ensinar a criar e formatar um documento no Word. Voce aprendera a alterar fonte, tamanho, cor e alinhamento do texto.\n\n? Exemplo prtico\nDigite um tulo em negrito e maior tamanho, em seguida escreva o texto do documento em fonte normal. Alinhe o tulo ao centro e o texto a esqada.\n\n? Atividade\nDigite um pargrafo de 3 linhas. Mude a fonte para Arial 12, cor preta e alinhe o pargrafo ao esquerda. Salve o documento.\n\n? Dica\nUse Ctrl + Z para desfazer mudanas e Ctrl + Y para redo-las. Salve frequentemente.',NULL,NULL,NULL,5,2,'texto'),(54,2,'Tabelas, imagens e listas','Aprenda a inserir tabelas, inserir imagens e criar listas com marcadores ou numera????o.','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre tabelas, imagens e listas no Word. Voce aprendera a inserir e formatar elementos visuais em seu documento.\n\n? Exemplo prtico\nInsira uma tabela com 2 colunas e 3 linhas no documento. Adicione uma imagem do tamanho adequado ao lado do texto. Crie uma lista com marcadores ou numerao com trs itens.\n\n? Atividade\nInsira uma tabela 3x3 no seu documento. Adicione uma legenda abaixo da tabela. Crie uma lista numerada com cinco itens sobre suas tarefas do dia.\n\n? Dica\nUse o texto ao redor da imagem para que o conteudo flua naturalmente. Ajuste a largura da tabela para no ultrapassar a margem da pgina.',NULL,NULL,NULL,5,3,'texto'),(55,3,'Conhecendo o Excel','Entenda a interface do Excel: c??lulas, linhas, colunas, planilhas.','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre o Excel, o poderoso processador de planilhas da Microsoft. Voce aprendera a entender as cells, linhas e colunas.\n\n? Exemplo prtico\nAbra o Excel e familiarize-se com a rea de trabalho. Identifique uma celula, uma linha e uma coluna. Clique na celula A1 e observe o nome da celula no campo de endereo.\n\n? Atividade\nAbra o Excel e preencha a celula A1 com o numero 10 e a celula B2 com o numero 20. Salve o arquivo como \"Planning_Exemplo\".\n\n? Dica\nUse as setas do teclado para navegar entre cells e o mouse para selecionar reas maiores.',NULL,'https://www.youtube.com/watch?v=Ex_UrlBoSfU','excel_interface.png',5,1,'texto'),(56,3,'Criando uma tabela simples','Crie uma tabela, formate cabe??alhos, ajuste largura de colunas e aplique bordas.','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre criar uma tabela simples no Excel. Voce aprendera a organizar dados em linhas e colunas formatadas.\n\n? Exemplo prtico\nAbra o Excel e crie uma tabela com nomes na primeira linha e dados nas linhas abaixo. Formate o cabealho com fundo colorido e texto em negrito.\n\n? Atividade\nCrie uma tabela com 3 colunas (Produto, Quantidade, Preo) e 4 linhas de dados. Formate o cabealho e calcule a soma dos valores.\n\n? Dica\nUse o formato \"Tabela\" do Excel para que as linhas e colunas sejam automaticamente reconhecidas e faciliten a ordenao e filtramento.',NULL,NULL,NULL,5,2,'texto'),(57,3,'Frmulas bsicas: SOMA, Mdia e porcentagem','Aprenda a usar f??rmulas b??sicas: =SOMA(), =M???DIA(), porcentagem.','O que voce vai aprender\n\nNesta aula, vamos ensinar sobre fmulas bsicas no Excel: SOMA, Mdia e porcentagem. Voce aprender a calcular valores rapidamente.\n\n? Exemplo prtico\nUse a fmula =SOMA(A1:A10) para somar os valores de A1 ate A10. Use =Mdia(B1:B10) para calcular a mdia dos valores. Calcule 15% de um valor usando =C1*0,15.\n\n? Atividade\nEm uma planilha em branco, use =SOMA para somar as celulas C1 ate C5. Use =Mdia para calcular a mdia das celulas D1 ate D5. Calcule 10% do valor da celula E1.\n\n? Dica\nTodas as fmulas no Excel comecam com sinal de igua (=). Use parenteses para agrupar operoes e verificar a ordem de calculo.',NULL,NULL,NULL,5,3,'texto'),(58,4,'Criando uma apresentaao','Conhe??a o PowerPoint: slides, layouts, temas, transi????es.','O que voce vai aprender\n\nNesta aula, vamos ensinar a criar uma apresentao no PowerPoint. Voce aprendera a criar slides, adicionar transies e organizar sua apresentao.\n\n? Exemplo prtico\nAbra o PowerPoint e selecione um modelo em branco. Crie trs slides: slide de introduo, slide de conteudo principal e slide de encerramento. Adicione uma transio suave entre os slides.\n\n? Atividade\nCrie uma apresentao de 5 slides sobre seu passeio mais memorvel. Adicione imagens em cada slide e transies entre eles.\n\n? Dica\nUse o visual \"Apresentador\" para ver suas notas enquanto apresenta. Personalize o tema da apresentao para combinar com o seu estilo.',NULL,NULL,NULL,5,1,'texto'),(59,4,'Inserindo imagens e organizando slides','Insira imagens, redimensione, alinhe, use guias e grade.','O que voce vai aprender\n\nNesta aula, vamos ensinar a inserir imagens e organizar slides no PowerPoint. Voce aprendera a adicionar e ajustar imagens em suas apresentaoes.\n\n? Exemplo prtico\nInsira uma foto do seu passeio em um slide. Redimensione a imagem para caber agradavelmente. Adicione um tulo acima da imagem e aplique o efeito \"Borda suave\" para dar destaque.\n\n? Atividade\nInsira duas imagens em slides diferentes. Redimensione cada uma delas de forma diferente. Adicione legendas descritivas abaixo de cada imagem.\n\n? Dica\nUse imagens com alto contraste e dimensao adequada (1920x1080 para apresentaoes em full HD). Evite imagens esticadas ou pixeladas.',NULL,NULL,NULL,5,2,'texto'),(60,4,'Atividade prtica: apresentaao profissional','Crie uma apresenta????o de 3 slides sobre voc??.','O que voce vai aprender\n\nNesta aula, vamos ensinar uma atividadeutica de apresentaoo profissional. Voce aplicar tudo o que aprendeu sobre PowerPoint para criar uma apresentaoo completa.\n\n? Exemplo prtico\nCrie uma apresentaoo de 3 slides sobre um projeto que voc concluiu. Slide 1: tl e objetivo. Slide 2: principais resultados com imagens. Slide 3: concluses e prximos passos. Use transies suaves e mantenha o design consistente.\n\n? Atividade\nCrie sua prpria apresentaoo profissional sobre um tema de sua escolha. Deve ter no mnimo 5 slides, incluir imagens, transies e um slide final de agradecimento. Apresente para um amigo ou familiar e receba feedback.\n\n? Dica\nPractice sua apresentao varias vezes antes do dia importante. Chronometre cada slide para no ultrapassar o tempo limite sugerido.',NULL,NULL,NULL,5,3,'texto');
/*!40000 ALTER TABLE `aulas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `icone` varchar(50) DEFAULT NULL,
  `cor` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (1,'Celular','Aprenda a usar seu celular','smartphone','#4A90D9'),(2,'WhatsApp','Mensagens, chamadas e muito mais','whatsapp','#25D366'),(3,'Internet','Navegar com seguranca','globe','#7B68EE'),(4,'E-mail','Enviar, receber e organizar','email','#FFB347'),(5,'Seguranca','Proteja seus dados e evite golpes','shield','#FF6B6B'),(6,'Pacote Office','Word, Excel e PowerPoint','computer','#2196F3');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conquistas`
--

DROP TABLE IF EXISTS `conquistas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `conquistas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(100) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `icone` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Conquistas dispon?????veis no sistema';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conquistas`
--

LOCK TABLES `conquistas` WRITE;
/*!40000 ALTER TABLE `conquistas` DISABLE KEYS */;
/*!40000 ALTER TABLE `conquistas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conquistas_usuario`
--

DROP TABLE IF EXISTS `conquistas_usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `conquistas_usuario` (
  `usuario_id` int(11) NOT NULL,
  `conquista_id` int(11) NOT NULL,
  `data_conquista` date NOT NULL,
  PRIMARY KEY (`usuario_id`,`conquista_id`),
  KEY `fk_cu_conquista` (`conquista_id`),
  CONSTRAINT `fk_cu_conquista` FOREIGN KEY (`conquista_id`) REFERENCES `conquistas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cu_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Conquicias desbloqueadas por usuario';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conquistas_usuario`
--

LOCK TABLES `conquistas_usuario` WRITE;
/*!40000 ALTER TABLE `conquistas_usuario` DISABLE KEYS */;
/*!40000 ALTER TABLE `conquistas_usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cursos`
--

DROP TABLE IF EXISTS `cursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cursos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `descricao` text DEFAULT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `nivel` varchar(50) DEFAULT 'Iniciante',
  `total_aulas` int(11) DEFAULT 0,
  `tempo_estimado` varchar(50) DEFAULT NULL,
  `publico_alvo` text DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `categoria_id` (`categoria_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cursos`
--

LOCK TABLES `cursos` WRITE;
/*!40000 ALTER TABLE `cursos` DISABLE KEYS */;
INSERT INTO `cursos` VALUES (1,'Pacote Office Basico','Aprenda a usar Word, Excel e PowerPoint de forma simples e pratica no seu dia a dia.',6,'Iniciante',12,'7 horas','Pessoas com 50 anos ou mais que desejam aprender informatica','img/excel.jpg',1,'2026-10-19 00:04:21'),(2,'WhatsApp do Basico ao Avancado','Domine o WhatsApp: mensagens, fotos, videos, chamadas e grupos',2,'Iniciante',8,'5 horas','Pessoas que querem se comunicar melhor pelo celular','img/whatsapp_intro.jpg',1,'2026-10-19 00:04:21'),(3,'Navegando na Internet','Aprenda a usar a internet com seguranca e confianca',3,'Iniciante',8,'4 horas','Iniciantes no mundo digital',NULL,1,'2026-10-19 00:04:21'),(4,'Seguranca Digital','Proteja-se de golpes e saiba como navegar com seguranca',5,'Iniciante',5,'3 horas','Pessoas que querem evitar fraudes online',NULL,1,'2026-10-19 00:04:21');
/*!40000 ALTER TABLE `cursos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favoritos`
--

DROP TABLE IF EXISTS `favoritos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `favoritos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `tutorial_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `curso_id` (`curso_id`),
  KEY `tutorial_id` (`tutorial_id`),
  CONSTRAINT `favoritos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `favoritos_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `favoritos_ibfk_3` FOREIGN KEY (`tutorial_id`) REFERENCES `tutoriais` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favoritos`
--

LOCK TABLES `favoritos` WRITE;
/*!40000 ALTER TABLE `favoritos` DISABLE KEYS */;
/*!40000 ALTER TABLE `favoritos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modulos`
--

DROP TABLE IF EXISTS `modulos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `modulos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `curso_id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ordem` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `curso_id` (`curso_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modulos`
--

LOCK TABLES `modulos` WRITE;
/*!40000 ALTER TABLE `modulos` DISABLE KEYS */;
INSERT INTO `modulos` VALUES (1,1,'Primeiros Passos no Computador','Aprenda os fundamentos do computador: arquivos, pastas, internet e seguranca',1),(2,1,'Microsoft Word','Aprenda a criar, editar e formatar documentos de texto',2),(3,1,'Microsoft Excel','Descubra como usar planilhas, f??rmulas e gr??ficos b??sicos',3),(4,1,'PowerPoint e Produtividade','Crie apresenta????es bonitas e organizadas com facilidade',4),(5,2,'WhatsApp B??sico','Aprenda o b??sico do WhatsApp',1),(6,2,'WhatsApp Avan??ado','Recursos avan??ados do WhatsApp',2),(7,3,'Internet B??sica','Fundamentos da internet',1),(8,3,'Seguran??a Online','Como navegar com seguran??a',2),(9,4,'Prote????o Digital','Como se proteger online',1),(10,4,'Senhas e Seguran??a','Gerenciamento de senhas',2),(11,1,'Organiza????o de Arquivos','Aprenda a salvar, organizar e encontrar seus arquivos',5);
/*!40000 ALTER TABLE `modulos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_token` (`token`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `progresso`
--

DROP TABLE IF EXISTS `progresso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `progresso` (
  `usuario_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `percentual` int(11) DEFAULT 0,
  `aulas_concluidas` int(11) DEFAULT 0,
  `aula_id` int(11) DEFAULT 0,
  `ultima_aula` datetime DEFAULT NULL,
  PRIMARY KEY (`usuario_id`,`curso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Progresso do usuario por curso';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `progresso`
--

LOCK TABLES `progresso` WRITE;
/*!40000 ALTER TABLE `progresso` DISABLE KEYS */;
INSERT INTO `progresso` VALUES (1,1,25,1,49,'2026-10-24 14:12:56'),(6,1,17,2,50,'2026-11-02 13:54:43');
/*!40000 ALTER TABLE `progresso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `progresso_aulas`
--

DROP TABLE IF EXISTS `progresso_aulas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `progresso_aulas` (
  `usuario_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `aula_id` int(11) NOT NULL,
  PRIMARY KEY (`usuario_id`,`curso_id`,`aula_id`),
  KEY `idx_progresso_aulas_curso` (`curso_id`),
  KEY `fk_pa_aula` (`aula_id`),
  CONSTRAINT `fk_pa_aula` FOREIGN KEY (`aula_id`) REFERENCES `aulas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pa_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pa_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Historico de aulas concluidas por usuario';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `progresso_aulas`
--

LOCK TABLES `progresso_aulas` WRITE;
/*!40000 ALTER TABLE `progresso_aulas` DISABLE KEYS */;
INSERT INTO `progresso_aulas` VALUES (1,1,49),(6,1,49),(6,1,50);
/*!40000 ALTER TABLE `progresso_aulas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sequencia_estudos`
--

DROP TABLE IF EXISTS `sequencia_estudos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sequencia_estudos` (
  `usuario_id` int(11) NOT NULL,
  `data_estudo` date NOT NULL,
  PRIMARY KEY (`usuario_id`,`data_estudo`),
  CONSTRAINT `fk_se_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Dias consecutivos de estudo';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sequencia_estudos`
--

LOCK TABLES `sequencia_estudos` WRITE;
/*!40000 ALTER TABLE `sequencia_estudos` DISABLE KEYS */;
INSERT INTO `sequencia_estudos` VALUES (1,'2026-10-24'),(6,'2026-11-02');
/*!40000 ALTER TABLE `sequencia_estudos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tutoriais`
--

DROP TABLE IF EXISTS `tutoriais`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tutoriais` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `descricao` text DEFAULT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `duracao_minutos` int(11) DEFAULT 5,
  `conteudo` longtext DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `visualizacoes` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `tutoriais_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tutoriais`
--

LOCK TABLES `tutoriais` WRITE;
/*!40000 ALTER TABLE `tutoriais` DISABLE KEYS */;
INSERT INTO `tutoriais` VALUES (1,'Como enviar fotos pelo WhatsApp','Passo a passo para enviar suas fotos favoritas',2,5,NULL,NULL,0,'2026-10-25 19:40:40'),(2,'Como instalar aplicativos','Aprenda a instalar apps no seu celular com segurança',1,4,NULL,NULL,0,'2026-10-25 19:40:40'),(3,'Como pesquisar no Google','Use o Google para encontrar o que precisa',3,3,NULL,NULL,0,'2026-10-25 19:40:40'),(4,'Como enviar um e-mail com anexo','Envie documentos e fotos por e-mail facilmente',4,6,NULL,NULL,0,'2026-10-25 19:40:40'),(5,'Como criar uma senha segura','Proteja suas contas com senhas fortes',5,5,NULL,NULL,0,'2026-10-25 19:40:40'),(6,'Como fazer videochamada','Fique perto de quem você ama por vídeo',2,7,NULL,NULL,0,'2026-10-25 19:40:40');
/*!40000 ALTER TABLE `tutoriais` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Teste','teste@aprendaja.com','$2y$10$lDv8Iov240G1pFau.UuiL.jmqWy6qLzpoixNM1mT.3Gf8q98/AZZ.',NULL,NULL,NULL,0,'2026-10-19 00:33:23','2026-10-31 13:54:36'),(2,'jos??','00001220113803sp@al.educacao.sp.gov.br','$2y$10$0ENjwiX6NFyz8bh3EZwTB.A/zHBCvU2OyeVXr3XhyG36p9Ua9dQmW',NULL,NULL,NULL,0,'2026-10-19 00:35:06','2026-10-19 00:35:06'),(3,'Teste CSRF','csrf_teste@aprendaja.com','$2y$10$9PocvNKAeI5N0N5pObdmku02ZsjJd7H9R1XhyJUellyFZkbdORSd6',NULL,'2000-01-01','11999999999',0,'2026-10-25 16:04:07','2026-10-25 16:04:07'),(4,'Usuario Teste Login','usuarioteste3@login.com','$2y$10$GEmYMnRWFJP/MILg.3J.gOdLoY8bVg7nfWKyHzkLJYatexHFXJZ86',NULL,NULL,'',0,'2026-10-31 13:32:56','2026-10-31 13:32:56'),(5,'Usuario Teste Cadastro','testeelementario@login.com','$2y$10$bVIgkEQTuyI/8LjITRmtgeQLamo1NXMzGIQpHNnXjblAZdYiwvVhG',NULL,NULL,'',0,'2026-10-31 13:42:52','2026-10-31 13:42:52'),(6,'tcc','tcctrabalho90@gmail.com','$2y$10$ayCEqpa1i9Miuh6mlx35K.5PGyTI647xEqtUI.18RFrOYFx019DBi',NULL,NULL,NULL,1,'2026-10-31 17:47:13','2026-10-31 17:47:13');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-02 14:56:20

SET FOREIGN_KEY_CHECKS = 1;
SET UNIQUE_CHECKS = 1;

UPDATE `usuarios` SET `is_admin` = 1 WHERE `email` = 'teste@aprendaja.com';
INSERT INTO `usuarios` (`nome`, `email`, `senha`, `is_admin`)
SELECT 'Administrador', 'admin@aprendaja.local', '$2y$10$/ysN9p2dgi/wXvyHQyUenObV6hrzrkko7qO28AZ2xaiUZ7Qb/n4We', 1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `usuarios` WHERE `email` = 'admin@aprendaja.local');
