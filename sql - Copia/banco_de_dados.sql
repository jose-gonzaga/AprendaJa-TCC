-- =============================================
-- BANCO DE DADOS: aprendaja
-- Plataforma de cursos para idosos
-- =============================================

CREATE DATABASE IF NOT EXISTS aprendaja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aprendaja;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto_perfil VARCHAR(255) DEFAULT NULL,
    data_nascimento DATE DEFAULT NULL,
    telefone VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de categorias
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    icone VARCHAR(50),
    cor VARCHAR(20)
);

-- Tabela de cursos
CREATE TABLE cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    categoria_id INT,
    nivel VARCHAR(50) DEFAULT 'Iniciante',
    total_aulas INT DEFAULT 0,
    tempo_estimado VARCHAR(50),
    publico_alvo TEXT,
    imagem VARCHAR(255),
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Tabela de módulos
CREATE TABLE modulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    ordem INT DEFAULT 1,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
);

-- Tabela de aulas
CREATE TABLE aulas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modulo_id INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    conteudo LONGTEXT,
    duracao_minutos INT DEFAULT 5,
    ordem INT DEFAULT 1,
    tipo VARCHAR(50) DEFAULT 'texto',
    FOREIGN KEY (modulo_id) REFERENCES modulos(id) ON DELETE CASCADE
);

-- Tabela de tutoriais
CREATE TABLE tutoriais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    categoria_id INT,
    duracao_minutos INT DEFAULT 5,
    conteudo LONGTEXT,
    imagem VARCHAR(255),
    visualizacoes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Tabela de progresso do aluno
CREATE TABLE progresso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    curso_id INT NOT NULL,
    aula_id INT,
    percentual INT DEFAULT 0,
    aulas_concluidas INT DEFAULT 0,
    ultima_aula TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    concluido TINYINT(1) DEFAULT 0,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    UNIQUE KEY unico_progresso (usuario_id, curso_id)
);

-- Tabela de favoritos
CREATE TABLE favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    curso_id INT,
    tutorial_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    FOREIGN KEY (tutorial_id) REFERENCES tutoriais(id) ON DELETE CASCADE
);

-- Tabela de conquistas
CREATE TABLE conquistas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT,
    icone VARCHAR(50),
    criterio VARCHAR(255)
);

-- Tabela de conquistas do usuário
CREATE TABLE conquistas_usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    conquista_id INT NOT NULL,
    data_conquista TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (conquista_id) REFERENCES conquistas(id)
);

-- Tabela de sequência de estudos
CREATE TABLE sequencia_estudos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    data_estudo DATE NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    UNIQUE KEY unico_dia (usuario_id, data_estudo)
);

-- =============================================
-- DADOS INICIAIS
-- =============================================

-- Categorias
INSERT INTO categorias (nome, descricao, icone, cor) VALUES
('Celular', 'Aprenda a usar seu celular', 'smartphone', '#4A90D9'),
('WhatsApp', 'Mensagens, chamadas e muito mais', 'whatsapp', '#25D366'),
('Internet', 'Navegar com segurança', 'globe', '#7B68EE'),
('E-mail', 'Enviar, receber e organizar', 'email', '#FFB347'),
('Segurança', 'Proteja seus dados e evite golpes', 'shield', '#FF6B6B'),
('Pacote Office', 'Word, Excel e PowerPoint', 'computer', '#2196F3');

-- Conquistas
INSERT INTO conquistas (titulo, descricao, icone, criterio) VALUES
('Primeiros Passos', 'Concluiu sua primeira aula', '🌟', 'primeira_aula'),
('Dedicado', 'Estudou 5 dias seguidos', '🔥', 'sequencia_5'),
('Em Constante Evolução', 'Concluiu 50% de um curso', '📈', 'meio_curso'),
('Mestre do Conhecimento', 'Concluiu um curso completo', '🎓', 'curso_completo');

-- Cursos
INSERT INTO cursos (titulo, descricao, categoria_id, nivel, total_aulas, tempo_estimado, publico_alvo, imagem) VALUES
('Pacote Office Básico', 'Aprenda a usar Word, Excel e PowerPoint de forma simples e prática no seu dia a dia.', 6, 'Iniciante', 27, '7 horas', 'Pessoas com 50 anos ou mais que desejam aprender informática.', 'img/curso.jpeg'),
('WhatsApp do Básico ao Avançado', 'Domine o WhatsApp: mensagens, fotos, vídeos, chamadas e grupos.', 2, 'Iniciante', 20, '5 horas', 'Pessoas que querem se comunicar melhor pelo celular.', null),
('Navegando na Internet', 'Aprenda a usar a internet com segurança e confiança.', 3, 'Iniciante', 15, '4 horas', 'Iniciantes no mundo digital.', null),
('Segurança Digital', 'Proteja-se de golpes e saiba como navegar com segurança.', 5, 'Iniciante', 12, '3 horas', 'Pessoas que querem evitar fraudes online.', null);

-- Módulos do Pacote Office
INSERT INTO modulos (curso_id, titulo, descricao, ordem) VALUES
(1, 'Microsoft Word', 'Aprenda a criar, editar e formatar documentos de texto.', 1),
(1, 'Microsoft Excel', 'Descubra como usar planilhas, fórmulas e gráficos básicos.', 2),
(1, 'Microsoft PowerPoint', 'Crie apresentações bonitas e organizadas com facilidade.', 3),
(1, 'Organização de Arquivos', 'Aprenda a salvar, organizar e encontrar seus arquivos.', 4);

-- Tutoriais
INSERT INTO tutoriais (titulo, descricao, categoria_id, duracao_minutos, imagem) VALUES
('Como enviar fotos pelo WhatsApp', 'Passo a passo para enviar suas fotos favoritas', 2, 5, null),
('Como instalar aplicativos', 'Aprenda a instalar apps no seu celular com segurança', 1, 4, null),
('Como pesquisar no Google', 'Use o Google para encontrar o que precisa', 3, 3, null),
('Como enviar um e-mail com anexo', 'Envie documentos e fotos por e-mail facilmente', 4, 6, null),
('Como criar uma senha segura', 'Proteja suas contas com senhas fortes', 5, 5, null),
('Como fazer videochamada', 'Fique perto de quem você ama por vídeo', 2, 7, null);

-- Usuário de demonstração (senha: 123456)
INSERT INTO usuarios (nome, email, senha, data_nascimento) VALUES
('Maria Silva', 'maria@exemplo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1965-03-15');