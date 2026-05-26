<?php
/**
 * SCRIPT UTILITÁRIO - Criar/Corriger Usuário Admin
 * Execute este script para criar um novo usuário admin ou resetar a senha
 */

require_once '../includes/db.php';

echo "<h2>Diagnóstico de Login - Admin</h2>";

try {
    $pdo = conectarBD();
    echo "<p style='color: green;'>✓ Conexão com banco OK</p>";
    
    // Verifica se tabela existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'usuarios'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>✗ Tabela 'usuarios' não existe!</p>";
        echo "<p>Execute o SQL do arquivo database.sql para criar a tabela.</p>";
        exit;
    }
    echo "<p style='color: green;'>✓ Tabela 'usuarios' existe</p>";
    
    // Verifica usuários existentes
    $stmt = $pdo->query("SELECT id, email, nome, ativo, data_criacao FROM usuarios");
    $usuarios = $stmt->fetchAll();
    
    echo "<h3>Usuários cadastrados:</h3>";
    if (count($usuarios) == 0) {
        echo "<p style='color: orange;'>⚠ Nenhum usuário encontrado. Criando usuário padrão...</p>";
    } else {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Email</th><th>Nome</th><th>Ativo</th><th>Criado em</th></tr>";
        foreach ($usuarios as $u) {
            echo "<tr>";
            echo "<td>" . $u['id'] . "</td>";
            echo "<td>" . htmlspecialchars($u['email']) . "</td>";
            echo "<td>" . htmlspecialchars($u['nome']) . "</td>";
            echo "<td>" . ($u['ativo'] ? 'Sim' : 'Não') . "</td>";
            echo "<td>" . $u['data_criacao'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Formulário para criar novo admin
    echo "<hr style='margin: 30px 0;'>";
    echo "<h3>Criar Novo Usuário Admin</h3>";
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'] ?? '';
        $nome = trim($_POST['nome'] ?? '');
        
        if (!$email || empty($senha) || empty($nome)) {
            echo "<p style='color: red;'>Preencha todos os campos!</p>";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            
            try {
                // Verifica se email já existe
                $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->rowCount() > 0) {
                    // Atualiza senha do usuário existente
                    $stmt = $pdo->prepare("UPDATE usuarios SET senha_hash = ?, nome = ?, ativo = 1 WHERE email = ?");
                    $stmt->execute([$senhaHash, $nome, $email]);
                    echo "<p style='color: green;'>✓ Usuário <b>" . htmlspecialchars($email) . "</b> atualizado com sucesso!</p>";
                } else {
                    // Cria novo usuário
                    $stmt = $pdo->prepare("INSERT INTO usuarios (email, senha_hash, nome, ativo) VALUES (?, ?, ?, 1)");
                    $stmt->execute([$email, $senhaHash, $nome]);
                    echo "<p style='color: green;'>✓ Usuário <b>" . htmlspecialchars($email) . "</b> criado com sucesso!</p>";
                }
                
                echo "<p><b>Email:</b> " . htmlspecialchars($email) . "</p>";
                echo "<p><b>Senha:</b> " . htmlspecialchars($senha) . "</p>";
                echo "<p><a href='login.php' style='color: blue;'>Ir para login →</a></p>";
                
            } catch (PDOException $e) {
                echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
            }
        }
    }
    
    // Mostra hash de exemplo
    $hashExemplo = password_hash('admin123', PASSWORD_DEFAULT);
    
    echo "<form method='POST'>";
    echo "<p>";
    echo "<label>Email:<br>";
    echo "<input type='email' name='email' value='admin@antiquariovigente.com.br' style='padding: 5px; width: 300px;'>";
    echo "</label>";
    echo "</p>";
    echo "<p>";
    echo "<label>Senha:<br>";
    echo "<input type='text' name='senha' value='admin123' style='padding: 5px; width: 300px;'>";
    echo "</label>";
    echo "</p>";
    echo "<p>";
    echo "<label>Nome:<br>";
    echo "<input type='text' name='nome' value='Administrador' style='padding: 5px; width: 300px;'>";
    echo "</label>";
    echo "</p>";
    echo "<p>";
    echo "<button type='submit' name='acao' value='criar' style='padding: 10px 20px; background: #C6A96B; color: white; border: none; cursor: pointer;'>";
    echo "Criar / Atualizar Admin";
    echo "</button>";
    echo "</p>";
    echo "</form>";
    
    echo "<hr style='margin: 30px 0;'>";
    echo "<h3>Hash de senha de exemplo:</h3>";
    echo "<p>Senha 'admin123' gera este hash:</p>";
    echo "<code style='background: #f0f0f0; padding: 10px; display: block; word-break: break-all;'>";
    echo $hashExemplo;
    echo "</code>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erro de conexão: " . $e->getMessage() . "</p>";
}

// Estilo básico
echo "<style>";
echo "body { font-family: Arial, sans-serif; padding: 20px; max-width: 800px; margin: 0 auto; }";
echo "h2, h3 { color: #2F3E34; }";
echo "table { border-collapse: collapse; width: 100%; margin: 20px 0; }";
echo "th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }";
echo "th { background: #2F3E34; color: white; }";
echo "input { margin: 5px 0; }";
echo "</style>";
