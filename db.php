<?php
/**
 * CONEXÃO SEGURA COM BANCO DE DADOS - PDO
 * Hostinger - MySQL
 * 
 * Seguranças implementadas:
 * - PDO com prepared statements (proteção contra SQL Injection)
 * - UTF-8 para caracteres especiais
 * - Tratamento de erros sem expor informações sensíveis
 */

// ============================================
// CONFIGURAÇÕES DO BANCO DE DADOS
// ============================================
define('DB_HOST', 'localhost');          // Servidor MySQL (Hostinger geralmente usa 'localhost' ou IP específico)
define('DB_NAME', 'u724111579_fotos');    // Nome do banco de dados
define('DB_USER', 'u724111579_indy');     // Usuário do banco
define('DB_PASS', 'ph/AnBl^0');           // Senha do banco
define('DB_CHARSET', 'utf8mb4');         // Charset para suportar caracteres especiais

// ============================================
// FUNÇÃO DE CONEXÃO PDO
// ============================================
function conectarBD() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $opcoes = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // Lançar exceções em erros
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Retornar arrays associativos
            PDO::ATTR_EMULATE_PREPARES => false,              // Desativar emulação de prepared statements
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
        return $pdo;
        
    } catch (PDOException $e) {
        // Log do erro (em produção, não exibir detalhes)
        error_log("Erro de conexão com banco: " . $e->getMessage());
        die("Erro ao conectar com o banco de dados. Tente novamente mais tarde.");
    }
}

// ============================================
// FUNÇÃO PARA VERIFICAR SE TABELA EXISTE
// ============================================
function verificarTabela($pdo) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'produtos_colecao'");
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    }
}
?>
