-- ============================================
-- BANCO DE DADOS: Sistema CRUD - Indy Tapetes
-- Hospedagem: Hostinger
-- ============================================

-- Criar banco de dados (executar apenas se necessário)
-- CREATE DATABASE IF NOT EXISTS indy_tapetes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE indy_tapetes;

-- ============================================
-- TABELA: produtos_colecao (ATUALIZADA)
-- ============================================
CREATE TABLE IF NOT EXISTS produtos_colecao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_produto VARCHAR(255) NOT NULL COMMENT 'Nome do produto/móvel',
    descricao TEXT COMMENT 'Descrição detalhada do produto',
    preco DECIMAL(12, 2) COMMENT 'Preço do produto (opcional para sob consulta)',
    imagem_principal VARCHAR(500) COMMENT 'Caminho da imagem principal na pasta uploads',
    
    -- NOVOS CAMPOS
    cor_disponivel VARCHAR(100) COMMENT 'Cores disponíveis do produto',
    disponibilidade ENUM('disponivel', 'reservado', 'vendido') DEFAULT 'disponivel' COMMENT 'Status de disponibilidade',
    tamanho_dimensoes VARCHAR(100) COMMENT 'Tamanho e dimensões do produto (ex: 100x80x75 cm)',
    material VARCHAR(150) COMMENT 'Material do produto (ex: Jacarandá e couro)',
    categoria VARCHAR(100) COMMENT 'Categoria do produto (ex: Poltronas, Mesas, Cadeiras)',
    
    data_adicao DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de criação do registro',
    data_atualizacao DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Data da última atualização',
    status TINYINT DEFAULT 1 COMMENT '1=Ativo, 0=Inativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de produtos da coleção';

-- Índices para otimização
CREATE INDEX idx_status ON produtos_colecao(status);
CREATE INDEX idx_disponibilidade ON produtos_colecao(disponibilidade);
CREATE INDEX idx_categoria ON produtos_colecao(categoria);
CREATE INDEX idx_data_adicao ON produtos_colecao(data_adicao DESC);

-- ============================================
-- TABELA: produto_imagens (NOVA - Múltiplas imagens)
-- ============================================
CREATE TABLE IF NOT EXISTS produto_imagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL COMMENT 'ID do produto relacionado',
    imagem_url VARCHAR(500) NOT NULL COMMENT 'Caminho da imagem na pasta uploads',
    ordem INT DEFAULT 0 COMMENT 'Ordem de exibição das imagens',
    data_upload DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Data do upload',
    
    FOREIGN KEY (produto_id) REFERENCES produtos_colecao(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de imagens adicionais dos produtos';

CREATE INDEX idx_produto_imagens ON produto_imagens(produto_id);
CREATE INDEX idx_ordem_imagens ON produto_imagens(ordem);

-- ============================================
-- SCRIPT DE MIGRAÇÃO (execute se tiver dados antigos)
-- ============================================
-- ALTER TABLE produtos_colecao CHANGE imagem_url imagem_principal VARCHAR(500);

-- ============================================
-- TABELA: usuarios (Sistema de Login)
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE COMMENT 'Email do administrador',
    senha_hash VARCHAR(255) NOT NULL COMMENT 'Senha criptografada com bcrypt',
    nome VARCHAR(100) NOT NULL COMMENT 'Nome do administrador',
    ativo TINYINT DEFAULT 1 COMMENT '1=Ativo, 0=Inativo',
    ultimo_acesso DATETIME NULL COMMENT 'Data do último login',
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de usuários administradores';

CREATE INDEX idx_email ON usuarios(email);

-- ============================================
-- USUÁRIO ADMIN PADRÃO (senha: admin123)
-- ============================================
-- IMPORTANTE: Execute estes comandos após criar as tabelas para criar seu primeiro usuário admin
-- 
-- PASSO 1: Criar usuário admin padrão (senha: admin123)
INSERT INTO usuarios (email, senha_hash, nome, ativo) VALUES 
('admin@indytufting.com.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador', 1);
-- 
-- PASSO 2: Ou crie seu próprio usuário com email e senha personalizados.
-- Substitua SEU_EMAIL e SUA_SENHA_HASH:
-- 
-- Para gerar o hash da sua senha, execute este PHP:
-- <?php echo password_hash('sua_senha_aqui', PASSWORD_DEFAULT); ?>
-- 
-- Exemplo de inserção com dados personalizados:
-- INSERT INTO usuarios (email, senha_hash, nome, ativo) VALUES 
-- ('seu@email.com', '$2y$10$...hash_aqui...', 'Seu Nome', 1);
-- 
-- OBS: NUNCA armazene senhas em texto plano. Sempre use password_hash()!

-- ============================================
-- DADOS DE EXEMPLO (opcional - para testes)
-- ============================================
INSERT INTO produtos_colecao (nome_produto, descricao, preco, imagem_principal, categoria, material, tamanho_dimensoes, cor_disponivel, disponibilidade) VALUES
('Tapete Cuphead', 'Tapete super felpudo do Cuphead, perfeito para quartos de games.', 450.00, 'uploads/cuphead.jpg', 'Geek', 'Fios Acrílicos', '100x85 cm', 'Vermelho e Branco', 'disponivel'),
('Logo Batman', 'Elegância geek para seu estúdio. Logo do Batman em lã.', 300.00, 'uploads/batman.jpg', 'Logos', 'Lã Especial', '70x75 cm', 'Preto e Amarelo', 'disponivel');
