<?php
/**
 * FUNÇÕES DE AUTENTICAÇÃO - Sistema de Login
 * 
 * Gerenciamento de sessão e segurança do painel admin
 */

// Configuração de cookie de sessão segura
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

/**
 * Verifica se usuário está logado
 * @return bool
 */
function estaLogado() {
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

/**
 * Redireciona para login se não estiver autenticado
 */
function requererAutenticacao() {
    if (!estaLogado()) {
        $_SESSION['erro_login'] = 'Por favor, faça login para acessar o painel administrativo.';
        header('Location: login.php');
        exit;
    }
}

/**
 * Realiza login do usuário
 * @param PDO $pdo - Conexão com banco
 * @param string $email - Email do usuário
 * @param string $senha - Senha digitada
 * @return array - ['sucesso' => bool, 'mensagem' => string]
 */
function realizarLogin($pdo, $email, $senha) {
    try {
        $stmt = $pdo->prepare("SELECT id, email, senha_hash, nome, ativo FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if (!$usuario) {
            return ['sucesso' => false, 'mensagem' => 'Email ou senha incorretos.'];
        }
        
        if (!$usuario['ativo']) {
            return ['sucesso' => false, 'mensagem' => 'Usuário inativo. Contate o administrador.'];
        }
        
        if (!password_verify($senha, $usuario['senha_hash'])) {
            return ['sucesso' => false, 'mensagem' => 'Email ou senha incorretos.'];
        }
        
        // Cria sessão
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        
        // Atualiza último acesso
        $stmt = $pdo->prepare("UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = ?");
        $stmt->execute([$usuario['id']]);
        
        // Regenera ID da sessão por segurança
        session_regenerate_id(true);
        
        return ['sucesso' => true, 'mensagem' => 'Login realizado com sucesso!'];
        
    } catch (PDOException $e) {
        error_log("Erro no login: " . $e->getMessage());
        return ['sucesso' => false, 'mensagem' => 'Erro ao realizar login. Tente novamente.'];
    }
}

/**
 * Realiza logout
 */
function realizarLogout() {
    $_SESSION = [];
    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    session_destroy();
}

/**
 * Retorna dados do usuário logado
 * @return array|null
 */
function usuarioAtual() {
    if (!estaLogado()) return null;
    
    return [
        'id' => $_SESSION['usuario_id'],
        'email' => $_SESSION['usuario_email'],
        'nome' => $_SESSION['usuario_nome']
    ];
}
