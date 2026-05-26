<?php
/**
 * PAINEL DE ADMINISTRAÇÃO - CRUD Produtos (ATUALIZADO)
 * Sistema de gerenciamento da Coleção com múltiplas imagens
 */

// Headers anti-cache para atualizações instantâneas
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Sun, 01 Jan 2014 00:00:00 GMT');

// Inclui arquivos de configuração
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Timestamp único para cache-busting
$IMG_VERSION = time();

function imgUrlAdmin($caminho) {
    global $IMG_VERSION;
    if (empty($caminho)) return '';
    return $caminho . '?v=' . $IMG_VERSION;
}

// Protege página - requer autenticação
requererAutenticacao();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

function validarCsrfToken($token) {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Conecta ao banco de dados
try {
    $pdo = conectarBD();
} catch (Exception $e) {
    die("Erro ao conectar com o banco de dados.");
}

// ============================================
// FUNÇÃO: Buscar imagens do produto
// ============================================
function buscarImagensProduto($pdo, $produtoId) {
    $stmt = $pdo->prepare("SELECT * FROM produto_imagens WHERE produto_id = ? ORDER BY ordem ASC");
    $stmt->execute([$produtoId]);
    return $stmt->fetchAll();
}

// ============================================
// VARIÁVEIS PARA EDIÇÃO
// ============================================
$editando = false;
$produtoEditar = null;
$imagensProduto = [];

// ============================================
// PROCESSAMENTO DE AÇÕES
// ============================================
$mensagem = '';
$tipoMensagem = '';

// --- EXCLUIR IMAGEM INDIVIDUAL ---
if (
    (
        isset($_GET['acao']) && $_GET['acao'] === 'excluir_imagem' &&
        isset($_GET['imagem_id']) && isset($_GET['produto_id'])
    ) ||
    (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        ($_POST['acao'] ?? '') === 'excluir_imagem'
    )
) {
    $isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
    $imagemId = filter_input($isPost ? INPUT_POST : INPUT_GET, 'imagem_id', FILTER_VALIDATE_INT);
    $produtoId = filter_input($isPost ? INPUT_POST : INPUT_GET, 'produto_id', FILTER_VALIDATE_INT);
    $token = $isPost ? ($_POST['csrf_token'] ?? '') : ($_GET['csrf_token'] ?? '');
    $isAjax = isset($_REQUEST['ajax']) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

    if (!validarCsrfToken($token)) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['sucesso' => false, 'erro' => 'Token de segurança inválido.']);
            exit;
        }
        $mensagem = 'Ação bloqueada por segurança. Atualize a página e tente novamente.';
        $tipoMensagem = 'erro';
    }

    if ($imagemId && $produtoId && validarCsrfToken($token)) {
        try {
            // Busca imagem para excluir arquivo
            $stmt = $pdo->prepare("SELECT imagem_url FROM produto_imagens WHERE id = ? AND produto_id = ?");
            $stmt->execute([$imagemId, $produtoId]);
            $imagem = $stmt->fetch();

            if ($imagem) {
                $caminhoImagem = $imagem['imagem_url'];

                // Tenta excluir da pasta correta (raiz/uploads/)
                if (file_exists('../' . $caminhoImagem)) {
                    unlink('../' . $caminhoImagem);
                }
                // Tenta excluir da pasta antiga (admin/uploads/) - compatibilidade
                elseif (file_exists($caminhoImagem)) {
                    unlink($caminhoImagem);
                }
            }

            // Sempre exclui do banco mesmo se o arquivo não for encontrado
            $stmt = $pdo->prepare("DELETE FROM produto_imagens WHERE id = ?");
            $stmt->execute([$imagemId]);

            // Se for AJAX, retorna JSON
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['sucesso' => true, 'imagem_id' => $imagemId]);
                exit;
            }

            header("Location: ?acao=editar&id=" . $produtoId);
            exit;
        } catch (PDOException $e) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
                exit;
            }
            $mensagem = 'Erro ao excluir imagem: ' . $e->getMessage();
            $tipoMensagem = 'erro';
        }
    } else {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['sucesso' => false, 'erro' => 'ID inválido']);
            exit;
        }
    }
}

// --- EXCLUIR PRODUTO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'excluir_produto') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $token = $_POST['csrf_token'] ?? '';

    if (!validarCsrfToken($token)) {
        $mensagem = 'Ação bloqueada por segurança. Atualize a página e tente novamente.';
        $tipoMensagem = 'erro';
    } elseif ($id) {
        try {
            // Busca imagens adicionais para excluir
            $imagens = buscarImagensProduto($pdo, $id);
            foreach ($imagens as $img) {
                // Tenta pasta correta (raiz/uploads/)
                if (file_exists('../' . $img['imagem_url'])) {
                    unlink('../' . $img['imagem_url']);
                }
                // Tenta pasta antiga (admin/uploads/)
                elseif (file_exists($img['imagem_url'])) {
                    unlink($img['imagem_url']);
                }
            }

            // Busca imagem principal para excluir
            $stmt = $pdo->prepare("SELECT imagem_principal FROM produtos_colecao WHERE id = ?");
            $stmt->execute([$id]);
            $produto = $stmt->fetch();

            if ($produto && !empty($produto['imagem_principal'])) {
                // Tenta pasta correta
                if (file_exists('../' . $produto['imagem_principal'])) {
                    unlink('../' . $produto['imagem_principal']);
                }
                // Tenta pasta antiga
                elseif (file_exists($produto['imagem_principal'])) {
                    unlink($produto['imagem_principal']);
                }
            }

            // Exclui do banco (cascade excluirá imagens automaticamente)
            $stmt = $pdo->prepare("DELETE FROM produtos_colecao WHERE id = ?");
            $stmt->execute([$id]);

            $mensagem = 'Produto excluído com sucesso!';
            $tipoMensagem = 'sucesso';
        } catch (PDOException $e) {
            $mensagem = 'Erro ao excluir produto: ' . $e->getMessage();
            $tipoMensagem = 'erro';
        }
    }
}

// --- CARREGAR PARA EDIÇÃO ---
if (isset($_GET['acao']) && $_GET['acao'] === 'editar' && isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if ($id) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM produtos_colecao WHERE id = ?");
            $stmt->execute([$id]);
            $produtoEditar = $stmt->fetch();
            
            if ($produtoEditar) {
                $editando = true;
                $imagensProduto = buscarImagensProduto($pdo, $id);
            }
        } catch (PDOException $e) {
            $mensagem = 'Erro ao carregar produto.';
            $tipoMensagem = 'erro';
        }
    }
}

// --- ADICIONAR OU ATUALIZAR PRODUTO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['acao'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = trim($_POST['nome_produto'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
    $cor = trim($_POST['cor_disponivel'] ?? '');
    $disponibilidade = $_POST['disponibilidade'] ?? 'disponivel';
    $tamanho = trim($_POST['tamanho_dimensoes'] ?? '');
    $material = trim($_POST['material'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $imagemPrincipalAtual = $_POST['imagem_principal_atual'] ?? '';
    
    // Validações
    $erros = [];
    if (empty($nome)) {
        $erros[] = 'Nome do produto é obrigatório.';
    }
    
    if (empty($erros)) {
        $caminhoImagemPrincipal = $imagemPrincipalAtual;
        $novoProdutoId = null;
        
        // Processa upload da imagem principal
        if (isset($_FILES['imagem_principal']) && $_FILES['imagem_principal']['error'] === UPLOAD_ERR_OK) {
            $upload = processarUploadImagem($_FILES['imagem_principal'], '../uploads/');

            if ($upload['sucesso']) {
                // Exclui imagem antiga se existir (tenta ambas as pastas)
                if (!empty($imagemPrincipalAtual)) {
                    if (file_exists('../' . $imagemPrincipalAtual)) {
                        unlink('../' . $imagemPrincipalAtual);
                    } elseif (file_exists($imagemPrincipalAtual)) {
                        unlink($imagemPrincipalAtual);
                    }
                }
                // Remove o ../ do caminho para salvar no banco
                $caminhoImagemPrincipal = str_replace('../', '', $upload['caminho']);
            } else {
                $erros[] = $upload['erro'];
            }
        }
        
        if (empty($erros)) {
            try {
                if ($id) {
                    // ATUALIZAR
                    $stmt = $pdo->prepare("UPDATE produtos_colecao SET 
                        nome_produto = ?, descricao = ?, preco = ?, imagem_principal = ?,
                        cor_disponivel = ?, disponibilidade = ?, tamanho_dimensoes = ?, 
                        material = ?, categoria = ?, status = 1 
                        WHERE id = ?");
                    $stmt->execute([$nome, $descricao, $preco, $caminhoImagemPrincipal, 
                        $cor, $disponibilidade, $tamanho, $material, $categoria, $id]);
                    $novoProdutoId = $id;
                    $mensagem = 'Produto atualizado com sucesso!';
                } else {
                    // INSERIR
                    $stmt = $pdo->prepare("INSERT INTO produtos_colecao 
                        (nome_produto, descricao, preco, imagem_principal, 
                        cor_disponivel, disponibilidade, tamanho_dimensoes, material, categoria, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
                    $stmt->execute([$nome, $descricao, $preco, $caminhoImagemPrincipal,
                        $cor, $disponibilidade, $tamanho, $material, $categoria]);
                    $novoProdutoId = $pdo->lastInsertId();
                    $mensagem = 'Produto adicionado com sucesso!';
                }
                $tipoMensagem = 'sucesso';
                
                // Processa upload de imagens adicionais (até 5)
                if (!empty($_FILES['imagens_adicionais']['name'][0])) {
                    $contadorImagens = count($imagensProduto);
                    $maxImagens = 5;
                    
                    foreach ($_FILES['imagens_adicionais']['tmp_name'] as $index => $tmpName) {
                        if ($contadorImagens >= $maxImagens) break;
                        if ($_FILES['imagens_adicionais']['error'][$index] === UPLOAD_ERR_OK) {
                            $arquivo = [
                                'name' => $_FILES['imagens_adicionais']['name'][$index],
                                'type' => $_FILES['imagens_adicionais']['type'][$index],
                                'tmp_name' => $tmpName,
                                'error' => $_FILES['imagens_adicionais']['error'][$index],
                                'size' => $_FILES['imagens_adicionais']['size'][$index]
                            ];
                            
                            $upload = processarUploadImagem($arquivo, '../uploads/');
                            if ($upload['sucesso']) {
                                // Remove o ../ do caminho para salvar no banco
                                $caminhoImagem = str_replace('../', '', $upload['caminho']);
                                $stmt = $pdo->prepare("INSERT INTO produto_imagens (produto_id, imagem_url, ordem) VALUES (?, ?, ?)");
                                $stmt->execute([$novoProdutoId, $caminhoImagem, $contadorImagens]);
                                $contadorImagens++;
                            }
                        }
                    }
                }
                
                // Limpa formulário após sucesso (se não estiver editando)
                if (!$id) {
                    $editando = false;
                    $produtoEditar = null;
                }
                
                // REDIRECIONAMENTO COM TIMESTAMP - força recarregamento sem cache
                header("Location: ?acao=editar&id=" . $novoProdutoId . "&t=" . time());
                exit;
                
            } catch (PDOException $e) {
                $mensagem = 'Erro ao salvar no banco de dados.';
                $tipoMensagem = 'erro';
            }
        }
    }
    
    if (!empty($erros)) {
        $mensagem = implode('<br>', $erros);
        $tipoMensagem = 'erro';
        
        // Mantém dados no formulário em caso de erro
        if ($id) {
            $editando = true;
        }
    }
}

// --- BUSCAR PRODUTOS ---
try {
    // Busca consistente dos dados do banco
    $stmt = $pdo->query("SELECT * FROM produtos_colecao WHERE status = 1 ORDER BY data_adicao DESC");
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Log para debug (remover em produção)
    error_log("Admin: Carregados " . count($produtos) . " produtos");
} catch (PDOException $e) {
    $produtos = [];
    $mensagem = 'Erro ao carregar produtos: ' . $e->getMessage();
    $tipoMensagem = 'erro';
    error_log("Admin ERRO: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Meta tags anti-cache para atualizações instantâneas -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <title>Admin - Indy Tapetes</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="../favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../apple-touch-icon.png">
    <link rel="manifest" href="../site.webmanifest">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        retro: ['"Rye"', 'serif'],
                        sans: ['"Space Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#F4EED7',
                            100: '#E8DCC0',
                            700: '#1A85A7',
                            900: '#221F20',
                            950: '#111010',
                        },
                        accent: {
                            DEFAULT: '#D32F2F',
                            light: '#E53935',
                            dark: '#B71C1C',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Rye&display=swap');
        
        body { font-family: 'Space Mono', monospace; background-color: #F4EED7; }
        h1, h2, h3 { font-family: 'Rye', serif; }
        .accent-gradient { 
            background: #D32F2F;
            box-shadow: 4px 4px 0px #221F20;
            border: 2px solid #221F20;
        }
        .accent-gradient:hover {
            box-shadow: 2px 2px 0px #221F20;
            transform: translate(2px, 2px);
        }
        .brand-green { 
            background: linear-gradient(135deg, #0A0A0A 0%, #1a1a1a 50%, #2F3E34 100%);
        }
        .brand-green-light { background-color: #3D4F42; }
        .imagem-preview { transition: all 0.3s ease; }
        .imagem-preview:hover { transform: scale(1.05); }
        .glass-header {
            background: #F4EED7;
            border-bottom: 2px solid #221F20;
        }
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #221F20;
            box-shadow: 4px 4px 0px #221F20;
        }
        .accent-border-bottom {
            border-bottom: 2px solid #D32F2F;
        }
        .input-focus:focus {
            border-color: #D32F2F;
            box-shadow: 0 0 0 3px rgba(211, 47, 47, 0.2);
        }
        .status-badge {
            transition: all 0.2s ease;
        }
        .status-badge:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Faixa -->
    <div class="fixed top-0 left-0 w-full h-1 bg-accent z-50" aria-hidden="true"></div>

    <!-- Header -->
    <header class="glass-header text-brand-900 py-4 shadow-lg fixed w-full z-40 top-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="admin.php" class="flex items-center gap-3 hover:opacity-90 transition-opacity">
                    <img src="../images/logoo.webp?v=<?php echo time(); ?>" alt="Indy" class="h-10 w-auto">
                </a>
                <div class="hidden sm:block h-8 w-px bg-gray-700"></div>
                <div class="hidden sm:block">
                    <h1 class="text-lg font-semibold tracking-wide text-brand-900" style="font-family: 'Rye', serif;">Painel Administrativo</h1>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Gestão de Tapetes</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-300 hidden md:flex items-center gap-2 bg-brand-900/50 px-3 py-1.5 rounded-sm">
                    <i class="ph-fill ph-user text-accent"></i>
                    <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? 'Admin'); ?>
                </span>
                <a href="../colecao.php?force=1" target="_blank" class="text-sm text-accent hover:text-brand-900 transition-colors flex items-center gap-2 bg-brand-900/10 px-3 py-1.5 rounded-sm hover:bg-brand-900/20" id="ver-colecao-link">
                    <i class="ph ph-eye"></i> <span class="hidden sm:inline">Ver Coleção</span>
                </a>
                <button type="button" onclick="window.location.reload(true)" class="text-sm text-green-400 hover:text-green-300 transition-colors flex items-center gap-2 bg-green-900/20 px-3 py-1.5 rounded-sm hover:bg-green-900/30" title="Recarregar página (Ctrl+F5)">
                    <i class="ph ph-arrows-clockwise"></i> <span class="hidden sm:inline">Atualizar</span>
                </button>
                <a href="logout.php" class="text-sm text-red-400 hover:text-red-300 transition-colors flex items-center gap-2 bg-red-900/20 px-3 py-1.5 rounded-sm hover:bg-red-900/30">
                    <i class="ph ph-sign-out"></i> <span class="hidden sm:inline">Sair</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Spacer para o header fixo -->
    <div class="h-20"></div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Mensagem de alerta -->
        <?php if ($mensagem): ?>
            <?php exibirAlerta($mensagem, $tipoMensagem); ?>
        <?php endif; ?>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Formulário -->
            <div class="xl:col-span-1">
                <div class="form-card rounded-sm shadow-lg p-6 sticky top-24 max-h-[85vh] overflow-y-auto">
                    <div class="accent-border-bottom pb-4 mb-6">
                        <h2 class="text-xl font-semibold text-brand-900 flex items-center gap-2" style="font-family: 'Rye', serif;">
                            <i class="ph-fill ph-<?php echo $editando ? 'pencil' : 'plus-circle'; ?> text-accent"></i>
                            <?php echo $editando ? 'Editar Produto' : 'Adicionar Produto'; ?>
                        </h2>
                        <p class="text-xs text-gray-500 mt-1"><?php echo $editando ? 'Atualize as informações do tapete' : 'Preencha os dados do novo tapete'; ?></p>
                    </div>
                    
<form method="POST" enctype="multipart/form-data" class="space-y-4" id="produto-form">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                        <input type="hidden" name="id" value="<?php echo $produtoEditar['id'] ?? ''; ?>">
                        <input type="hidden" name="imagem_principal_atual" value="<?php echo htmlspecialchars($produtoEditar['imagem_principal'] ?? ''); ?>">
                        
                        <!-- Nome -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Nome do Produto *</label>
                            <input type="text" name="nome_produto" required 
                                value="<?php echo htmlspecialchars($produtoEditar['nome_produto'] ?? ''); ?>"
                                class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-accent transition-colors bg-transparent"
                                placeholder="Ex: Tapete Cuphead">
                        </div>
                        
                        <!-- Categoria -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Categoria</label>
                            <select name="categoria" class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-accent transition-colors bg-transparent">
                                <option value="">Selecione...</option>
                                <option value="Geek" <?php echo ($produtoEditar['categoria'] ?? '') === 'Geek' ? 'selected' : ''; ?>>Geek & Animação</option>
                                <option value="Logos" <?php echo ($produtoEditar['categoria'] ?? '') === 'Logos' ? 'selected' : ''; ?>>Logos & Marcas</option>
                                <option value="Abstrato" <?php echo ($produtoEditar['categoria'] ?? '') === 'Abstrato' ? 'selected' : ''; ?>>Abstrato</option>
                                <option value="Animais" <?php echo ($produtoEditar['categoria'] ?? '') === 'Animais' ? 'selected' : ''; ?>>Animais & Pets</option>
                                <option value="Letreiros" <?php echo ($produtoEditar['categoria'] ?? '') === 'Letreiros' ? 'selected' : ''; ?>>Letreiros</option>
                                <option value="Outros" <?php echo ($produtoEditar['categoria'] ?? '') === 'Outros' ? 'selected' : ''; ?>>Outros</option>
                            </select>
                        </div>
                        
                        <!-- Descrição -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Descrição</label>
                            <textarea name="descricao" rows="3" 
                                class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-accent transition-colors resize-none bg-transparent"
                                placeholder="Descrição detalhada do produto..."><?php echo htmlspecialchars($produtoEditar['descricao'] ?? ''); ?></textarea>
                        </div>
                        
                        <!-- Preço -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Preço (R$)</label>
                            <input type="number" name="preco" step="0.01" 
                                value="<?php echo $produtoEditar['preco'] ?? ''; ?>"
                                class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-accent transition-colors bg-transparent"
                                placeholder="Deixe em branco para 'Sob consulta'">
                            <p class="text-xs text-gray-400 mt-1">Deixe em branco para "Sob consulta"</p>
                        </div>
                        
                        <!-- Disponibilidade -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Disponibilidade</label>
                            <select name="disponibilidade" class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-accent transition-colors bg-transparent">
                                <option value="disponivel" <?php echo ($produtoEditar['disponibilidade'] ?? 'disponivel') === 'disponivel' ? 'selected' : ''; ?>>Disponível</option>
                                <option value="reservado" <?php echo ($produtoEditar['disponibilidade'] ?? '') === 'reservado' ? 'selected' : ''; ?>>Reservado</option>
                                <option value="vendido" <?php echo ($produtoEditar['disponibilidade'] ?? '') === 'vendido' ? 'selected' : ''; ?>>Vendido</option>
                            </select>
                        </div>
                        
                        <!-- Cor Disponível -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Cor Disponível</label>
                            <input type="text" name="cor_disponivel" 
                                value="<?php echo htmlspecialchars($produtoEditar['cor_disponivel'] ?? ''); ?>"
                                class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-accent transition-colors bg-transparent"
                                placeholder="Ex: Vermelho, Preto, Amarelo">
                        </div>
                        
                        <!-- Tamanho/Dimensões -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Tamanho / Dimensões</label>
                            <input type="text" name="tamanho_dimensoes" 
                                value="<?php echo htmlspecialchars($produtoEditar['tamanho_dimensoes'] ?? ''); ?>"
                                class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-accent transition-colors bg-transparent"
                                placeholder="Ex: 100x100 cm">
                        </div>
                        
                        <!-- Material -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Material</label>
                            <input type="text" name="material" 
                                value="<?php echo htmlspecialchars($produtoEditar['material'] ?? ''); ?>"
                                class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-accent transition-colors bg-transparent"
                                placeholder="Ex: Fios de Acrílico e Lã">
                        </div>
                        
                        <!-- Imagem Principal -->
                        <div class="border-t border-gray-100 pt-4">
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">
                                Imagem Principal <?php echo $editando ? '' : '*'; ?>
                            </label>
                            <input type="file" name="imagem_principal" accept="image/*" <?php echo $editando ? '' : 'required'; ?>
                                class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-accent file:text-white hover:file:opacity-90 cursor-pointer">
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP ou GIF (máx. 5MB)</p>
                        </div>
                        
                        <!-- Preview da imagem principal -->
                        <?php if ($editando && !empty($produtoEditar['imagem_principal'])): ?>
                            <?php if (file_exists('../' . $produtoEditar['imagem_principal'])): ?>
                                <div class="mt-2">
                                    <p class="text-xs text-gray-500 mb-2">Imagem principal atual:</p>
                                    <img src="../<?php echo htmlspecialchars(imgUrlAdmin($produtoEditar['imagem_principal'])); ?>" 
                                        alt="Preview" class="w-full h-32 object-cover rounded shadow-sm">
                                </div>
                            <?php else: ?>
                                <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded">
                                    <p class="text-xs text-yellow-700">
                                        <i class="ph-fill ph-warning mr-1"></i>
                                        Imagem não encontrada. Por favor, reenvie a imagem principal.
                                    </p>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <!-- Imagens Adicionais (até 5) -->
                        <div class="border-t border-gray-100 pt-4">
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">
                                Imagens Adicionais (máx. 5)
                            </label>
                            <input type="file" name="imagens_adicionais[]" accept="image/*" multiple 
                                class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gray-700 file:text-white hover:file:opacity-90 cursor-pointer"
                                onchange="validarImagens(this)">
                            <p class="text-xs text-gray-400 mt-1">Selecione até 5 imagens adicionais</p>
                            <p id="erro-imagens" class="text-xs text-red-500 mt-1 hidden"></p>
                        </div>
                        
                        <!-- Preview das imagens adicionais existentes -->
                        <?php if ($editando && !empty($imagensProduto)): ?>
                            <div class="mt-4">
                                <p class="text-xs text-gray-500 mb-2">Imagens adicionais cadastradas (<?php echo count($imagensProduto); ?>/5):</p>
                                <div class="grid grid-cols-3 gap-2">
                                    <?php foreach ($imagensProduto as $img): ?>
                                        <?php if (file_exists('../' . $img['imagem_url'])): ?>
                                            <div class="relative group">
                                                <img src="../<?php echo htmlspecialchars(imgUrlAdmin($img['imagem_url'])); ?>" 
                                                    alt="" class="w-full h-20 object-cover rounded shadow-sm imagem-preview"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <button type="button"
                                                    onclick="excluirImagem(<?php echo $img['id']; ?>, <?php echo $produtoEditar['id']; ?>, this)"
                                                    class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity shadow-md cursor-pointer hover:bg-red-600"
                                                    title="Excluir imagem">
                                                    <i class="ph-fill ph-x"></i>
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <div class="w-full h-20 bg-yellow-50 border border-yellow-200 rounded flex items-center justify-center">
                                                <span class="text-xs text-yellow-700 text-center px-1">
                                                    <i class="ph-fill ph-warning"></i><br>Reenviar
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Botões -->
                        <div class="flex gap-3 pt-4 border-t border-gray-100">
                            <button type="submit" class="flex-1 accent-gradient text-white py-3 px-4 rounded font-semibold uppercase text-xs tracking-wider transition-all flex items-center justify-center gap-2">
                                <i class="ph-fill ph-check"></i>
                                <?php echo $editando ? 'Atualizar' : 'Adicionar'; ?>
                            </button>
                            
                            <?php if ($editando): ?>
                                <a href="admin.php" class="bg-gray-200 text-gray-700 py-3 px-4 rounded font-semibold uppercase text-xs tracking-wider hover:bg-gray-300 transition-colors flex items-center justify-center">
                                    <i class="ph-fill ph-x"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lista de Produtos -->
            <div class="xl:col-span-2">
                <div class="bg-white rounded-sm shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-6 border-b-2 border-accent flex items-center justify-between bg-brand-50">
                        <div>
                            <h2 class="text-xl font-semibold text-brand-900 flex items-center gap-2" style="font-family: 'Rye', serif;">
                                <i class="ph-fill ph-archive text-accent"></i>
                                Produtos Cadastrados
                            </h2>
                            <p class="text-xs text-gray-500 mt-1">Gerencie os itens da sua coleção</p>
                        </div>
                        <span class="text-sm bg-brand-900 text-brand-50 px-4 py-2 rounded-sm font-semibold border-2 border-brand-900">
                            <?php echo count($produtos); ?> produto(s)
                        </span>
                    </div>
                    
                    <?php if (empty($produtos)): ?>
                        <div class="p-12 text-center text-gray-500">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="ph ph-package text-3xl text-gray-400"></i>
                            </div>
                            <p class="text-lg font-medium text-gray-600 mb-2">Nenhum produto cadastrado</p>
                            <p class="text-sm">Adicione seu primeiro item usando o formulário ao lado.</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Produto</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Categoria</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Preço</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($produtos as $produto): ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-4">
                                                <div class="flex items-center gap-3">
                                                    <?php if (!empty($produto['imagem_principal']) && file_exists('../' . $produto['imagem_principal'])): ?>
                                                        <img src="../<?php echo htmlspecialchars(imgUrlAdmin($produto['imagem_principal'])); ?>" 
                                                            alt="" class="w-12 h-12 object-cover rounded shadow-sm">
                                                    <?php else: ?>
                                                        <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center text-gray-400">
                                                            <i class="ph ph-image"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($produto['nome_produto']); ?></p>
                                                        <p class="text-xs text-gray-500">
                                                            <?php echo htmlspecialchars($produto['material'] ?? ''); ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">
                                                <?php echo htmlspecialchars($produto['categoria'] ?? '-'); ?>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">
                                                <?php echo formatarPreco($produto['preco']); ?>
                                            </td>
                                            <td class="px-4 py-4">
                                                <?php 
                                                $statusClass = [
                                                    'disponivel' => 'bg-green-100 text-green-700 border border-green-200',
                                                    'reservado' => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
                                                    'vendido' => 'bg-red-100 text-red-700 border border-red-200'
                                                ][$produto['disponibilidade'] ?? 'disponivel'];
                                                $statusLabel = [
                                                    'disponivel' => 'Disponível',
                                                    'reservado' => 'Reservado',
                                                    'vendido' => 'Vendido'
                                                ][$produto['disponibilidade'] ?? 'disponivel'];
                                                ?>
                                                <span class="status-badge px-3 py-1.5 rounded-sm text-xs font-semibold <?php echo $statusClass; ?>">
                                                    <i class="ph-fill ph-circle text-[8px] mr-1"></i>
                                                    <?php echo $statusLabel; ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-right">
                                                <div class="flex justify-end gap-2">
                                                    <a href="?acao=editar&id=<?php echo $produto['id']; ?>" 
                                                        class="bg-blue-100 text-blue-700 p-2 rounded hover:bg-blue-200 transition-colors"
                                                        title="Editar">
                                                        <i class="ph-fill ph-pencil-simple"></i>
                                                    </a>
                                                    <form method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este produto?')" class="inline">
                                                        <input type="hidden" name="acao" value="excluir_produto">
                                                        <input type="hidden" name="id" value="<?php echo (int)$produto['id']; ?>">
                                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                                        <button type="submit"
                                                            class="bg-red-100 text-red-700 p-2 rounded hover:bg-red-200 transition-colors"
                                                            title="Excluir">
                                                            <i class="ph-fill ph-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-brand-900 border-t-4 border-brand-950 mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <img src="../images/logoo.webp?v=<?php echo time(); ?>" alt="Indy" class="h-8 w-auto opacity-80">
                    <div class="h-6 w-px bg-gray-700 hidden md:block"></div>
                    <p class="text-gray-400 text-sm">Painel Administrativo</p>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-gray-500 text-xs">&copy; <?php echo date('Y'); ?> Indy. Todos os direitos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const CSRF_TOKEN = "<?php echo htmlspecialchars($csrfToken); ?>";

        function validarImagens(input) {
            const erroDiv = document.getElementById('erro-imagens');
            const arquivos = input.files;
            const maxImagens = 5;
            
            if (arquivos.length > maxImagens) {
                erroDiv.textContent = 'Máximo de ' + maxImagens + ' imagens permitidas!';
                erroDiv.classList.remove('hidden');
                input.value = '';
                return false;
            }
            
            erroDiv.classList.add('hidden');
            return true;
        }

        // Função para excluir imagem via AJAX (instantâneo)
        function excluirImagem(imagemId, produtoId, botao) {
            if (!confirm('Excluir esta imagem?')) return;
            
            const container = botao.closest('.relative.group');
            const formData = new FormData();
            formData.append('acao', 'excluir_imagem');
            formData.append('imagem_id', imagemId);
            formData.append('produto_id', produtoId);
            formData.append('csrf_token', CSRF_TOKEN);
            formData.append('ajax', '1');
            
            // Mostrar loading
            botao.innerHTML = '<i class="ph ph-spinner animate-spin"></i>';
            botao.disabled = true;
            
            fetch(window.location.pathname, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.sucesso) {
                    // Animação de fade out
                    container.style.transition = 'all 0.3s ease';
                    container.style.opacity = '0';
                    container.style.transform = 'scale(0.8)';
                    
                    setTimeout(() => {
                        container.remove();
                        // Atualizar contador
                        const contador = document.querySelector('.text-xs.text-gray-500.mb-2');
                        if (contador) {
                            const match = contador.textContent.match(/(\d+)\/5/);
                            if (match) {
                                const novoTotal = parseInt(match[1]) - 1;
                                contador.textContent = `Imagens adicionais cadastradas (${novoTotal}/5):`;
                            }
                        }
                    }, 300);
                } else {
                    alert('Erro ao excluir imagem: ' + (data.erro || 'Tente novamente'));
                    botao.innerHTML = '<i class="ph-fill ph-x"></i>';
                    botao.disabled = false;
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                // Se falhar, tenta o método tradicional
                const fallbackUrl = `?acao=editar&id=${produtoId}`;
                window.location.href = fallbackUrl;
            });
        }

        // Forçar recarregamento das imagens sem cache ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            const imagens = document.querySelectorAll('img.imagem-preview, img[src*="uploads/"]');
            imagens.forEach(function(img) {
                if (img.src && !img.src.includes('?v=') && !img.src.includes('?t=')) {
                    img.src = img.src + (img.src.includes('?') ? '&' : '?') + '_=' + Date.now();
                }
            });
        });

        // Verificar atualizações a cada 30 segundos
        let ultimoCheck = Date.now();
        setInterval(function() {
            fetch('?check_update=' + Date.now(), { 
                cache: 'no-store',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.text())
            .then(() => {
                // Recarrega imagens visíveis
                document.querySelectorAll('img[src*="uploads/"]').forEach(img => {
                    const baseUrl = img.src.split('?')[0];
                    img.src = baseUrl + '?v=' + Date.now();
                });
            });
        }, 30000);

        // Salva rascunho local para evitar perda de dados no formulário
        (function setupDraftAutosave() {
            const form = document.getElementById('produto-form');
            if (!form) return;
            const draftKey = 'admin_produto_draft_v1';

            const campos = Array.from(form.querySelectorAll('input[type="text"], input[type="number"], textarea, select'));

            const salvarRascunho = () => {
                const dados = {};
                campos.forEach(campo => {
                    if (!campo.name || campo.type === 'file') return;
                    dados[campo.name] = campo.value;
                });
                localStorage.setItem(draftKey, JSON.stringify(dados));
            };

            const restaurarRascunho = () => {
                const idAtual = form.querySelector('input[name="id"]')?.value || '';
                if (idAtual) return; // não sobrescreve edição existente
                const raw = localStorage.getItem(draftKey);
                if (!raw) return;
                try {
                    const dados = JSON.parse(raw);
                    campos.forEach(campo => {
                        if (!campo.name || !(campo.name in dados)) return;
                        campo.value = dados[campo.name] ?? '';
                    });
                } catch (e) {
                    localStorage.removeItem(draftKey);
                }
            };

            restaurarRascunho();
            campos.forEach(campo => campo.addEventListener('input', salvarRascunho));
            form.addEventListener('submit', () => localStorage.removeItem(draftKey));
        })();
    </script>
</body>
</html>
