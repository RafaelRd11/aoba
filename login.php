<?php
/**
 * PÁGINA DE LOGIN - Painel Administrativo
 */

require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Se já estiver logado, redireciona para admin
if (estaLogado()) {
    header('Location: admin.php');
    exit;
}

$mensagem = '';
$tipo = 'erro';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    
    if (!$email || empty($senha)) {
        $mensagem = 'Por favor, preencha todos os campos.';
    } else {
        try {
            $pdo = conectarBD();
            $resultado = realizarLogin($pdo, $email, $senha);
            
            if ($resultado['sucesso']) {
                header('Location: admin.php');
                exit;
            } else {
                $mensagem = $resultado['mensagem'];
            }
        } catch (Exception $e) {
            $mensagem = 'Erro ao conectar com o banco de dados.';
        }
    }
}

// Verifica mensagem de sessão
if (isset($_SESSION['erro_login'])) {
    $mensagem = $_SESSION['erro_login'];
    unset($_SESSION['erro_login']);
}

if (isset($_SESSION['sucesso_logout'])) {
    $mensagem = $_SESSION['sucesso_logout'];
    $tipo = 'sucesso';
    unset($_SESSION['sucesso_logout']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Painel Administrativo</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="../favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../apple-touch-icon.png">
    <link rel="manifest" href="../site.webmanifest">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap');
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #0A0A0A 0%, #1a1a1a 50%, #2F3E34 100%);
            min-height: 100vh;
        }
        h1, h2 { font-family: 'Playfair Display', serif; }
        .gold-gradient { 
            background: linear-gradient(135deg, #C6A96B 0%, #A88B4A 100%);
            box-shadow: 0 4px 15px rgba(198, 169, 107, 0.3);
        }
        .gold-gradient:hover {
            box-shadow: 0 6px 20px rgba(198, 169, 107, 0.5);
            transform: translateY(-1px);
        }
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(198, 169, 107, 0.2);
        }
        .input-field:focus {
            border-color: #C6A96B;
            box-shadow: 0 0 0 3px rgba(198, 169, 107, 0.1);
        }
        .decorative-line {
            height: 2px;
            background: linear-gradient(90deg, transparent, #C6A96B, transparent);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="mb-6">
                <img src="../images/logoo.webp" alt="Antiquário Vigente" class="h-16 w-auto mx-auto drop-shadow-lg">
            </div>
            <div class="decorative-line w-24 mx-auto mb-4"></div>
            <h1 class="text-3xl text-white font-semibold tracking-wide" style="font-family: 'Playfair Display', serif;">Painel Administrativo</h1>
            <p class="text-gray-400 text-sm mt-2 tracking-wider uppercase">Área Restrita</p>
        </div>
        
        <!-- Card de Login -->
        <div class="login-card rounded-sm shadow-2xl p-8">
            <h2 class="text-xl text-[#2F3E34] font-semibold mb-6 text-center" style="font-family: 'Playfair Display', serif;">Acessar Sistema</h2>
            
            <?php if ($mensagem): ?>
                <?php exibirAlerta($mensagem, $tipo); ?>
            <?php endif; ?>
            
            <form method="POST" class="space-y-5">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Email</label>
                    <div class="relative">
                        <i class="ph ph-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" name="email" required 
                            class="input-field w-full pl-10 pr-4 py-3 border border-gray-200 rounded-sm focus:outline-none transition-all duration-200"
                            placeholder="seu@email.com"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>
                
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Senha</label>
                    <div class="relative">
                        <i class="ph ph-lock-key absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="senha" required 
                            class="input-field w-full pl-10 pr-4 py-3 border border-gray-200 rounded-sm focus:outline-none transition-all duration-200"
                            placeholder="••••••••">
                    </div>
                </div>
                
                <button type="submit" class="w-full gold-gradient text-white py-3 rounded-sm font-semibold uppercase text-sm tracking-wider transition-all duration-300 flex items-center justify-center gap-2">
                    <i class="ph-fill ph-sign-in"></i>
                    Entrar
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <a href="../index.html" class="text-xs text-gray-400 hover:text-[#C6A96B] transition-colors flex items-center justify-center gap-1">
                    <i class="ph ph-arrow-left"></i>
                    Voltar para o site
                </a>
            </div>
        </div>
        
        <!-- Rodapé -->
        <div class="text-center mt-8">
            <div class="decorative-line w-16 mx-auto mb-4"></div>
            <p class="text-gray-500 text-xs">
                © <?php echo date('Y'); ?> Antiquário Vigente. Todos os direitos reservados.
            </p>
            <p class="text-gray-600 text-xs mt-1">CNPJ: 60.785.993/0001-86</p>
        </div>
    </div>
    
</body>
</html>
