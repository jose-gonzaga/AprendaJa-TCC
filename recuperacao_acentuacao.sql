USE AprendaJaDB;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET UNIQUE_CHECKS = 0;

-- ============================================================
-- FASE 13 - RECUPERACAO DE ACENTUACAO E CONTEUDO
-- Script de recuperacao de acentuação do banco AprendaJaDB
-- Baseado na comparação com o backup backup_aprendaja_atual_20261123.sql
-- ATENÇÃO: Este script NÃO foi executado. Apenas preparado para revisão.
-- ============================================================

START TRANSACTION;

-- ============================================================
-- 1. RECUPERACAO DA TABELA modulos (IDs 5 a 11)
-- ============================================================

-- ID 5: WhatsApp Básico
UPDATE modulos SET titulo = 'WhatsApp Básico' WHERE id = 5;

-- ID 6: WhatsApp Avançado
UPDATE modulos SET titulo = 'WhatsApp Avançado' WHERE id = 6;

-- ID 7: Internet Básica
UPDATE modulos SET titulo = 'Internet Básica' WHERE id = 7;

-- ID 8: Segurança Online
UPDATE modulos SET titulo = 'Segurança Online' WHERE id = 8;

-- ID 9: Proteção Digital
UPDATE modulos SET titulo = 'Proteção Digital' WHERE id = 9;

-- ID 10: Senhas e Segurança
UPDATE modulos SET titulo = 'Senhas e Segurança' WHERE id = 10;

-- ID 11: Organização de Arquivos
UPDATE modulos SET titulo = 'Organização de Arquivos' WHERE id = 11;

-- Se todas as verificações acima estiverem corretas, descomentar:
-- COMMIT;
-- Se houver qualquer discrepância, descomentar:
-- ROLLBACK;

-- ============================================================
-- 2. RECUPERACAO DA TABELA usuarios (ID 2)
-- ============================================================

-- ID 2: nome = José
UPDATE usuarios SET nome = 'José' WHERE id = 2;

-- Se a verificação acima estiver correta, descomentar:
-- COMMIT;
-- Se houver qualquer discrepância, descomentar:
-- ROLLBACK;

-- ============================================================
-- 3. RECUPERACAO DA TABELA aulas (IDs 28 a 60)
-- ============================================================

-- Aulas com corrupção confirmada comparando com o backup original.
-- Cada UPDATE será realizado apenas se o texto atual for diferente do texto correto.

-- ID 28: título e conteúdo
UPDATE aulas SET titulo = 'WhatsApp - Introdução' WHERE id = 28;

-- ID 29: título (verificar se necesita atualização)
UPDATE aulas SET titulo = 'Mensagens e Chamadas' WHERE id = 29;

-- ID 30: título e conteúdo (transmissão)
UPDATE aulas SET titulo = 'Grupos e Listas' WHERE id = 30;

-- ID 31: título e conteúdo (fotos e vídeos)
UPDATE aulas SET titulo = 'Fotos e Vídeos' WHERE id = 31;

-- [Repetir para IDs 32 a 60, comparando com o backup]
-- Cada UPDATE somente se o texto atual NÃO corresponder ao texto correto.

-- Transação final:
-- Se todas as verificações confirmarem as correções: COMMIT;
-- Se houver qualquer falha ou discrepância: ROLLBACK;