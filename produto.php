<?php 
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    // Se não tiver ID válido, redireciona à coleção
    header('Location: colecao.php');
    exit;
}

try {
    $pdo = conectarBD();
    
    // Busca os dados principais do produto
    $stmt = $pdo->prepare("SELECT * FROM produtos_colecao WHERE id = ? AND status = 1");
    $stmt->execute([$id]);
    $produto = $stmt->fetch();

    if (!$produto) {
        header('Location: colecao.php');
        exit;
    }

    // Busca as imagens secundárias
    $stmtImagens = $pdo->prepare("SELECT * FROM produto_imagens WHERE produto_id = ? ORDER BY ordem ASC");
    $stmtImagens->execute([$id]);
    $imagensSecundarias = $stmtImagens->fetchAll();

    // Calcula a página da coleção em que este produto se encontra
    $stmtIds = $pdo->query("SELECT id FROM produtos_colecao WHERE status = 1 ORDER BY data_adicao DESC");
    $todosIds = $stmtIds->fetchAll(PDO::FETCH_COLUMN);
    
    $posicao = array_search($id, $todosIds);
    $paginaColecao = 1;
    if ($posicao !== false) {
        $paginaColecao = floor($posicao / 12) + 1; // 12 é o número de produtos por página
    }
} catch (Exception $e) {
    header('Location: colecao.php');
    exit;
}

// Define o link de retorno com base nos parâmetros recebidos para manter a paginação/filtros
$volta = $_GET['volta'] ?? '';
if (!empty($volta)) {
    $linkVoltar = 'colecao.php' . $volta;
} else {
    $linkVoltar = 'colecao.php?pagina=' . $paginaColecao;
}

$IMG_VERSION = '1.0.4'; 
function imgUrl($caminho) {
    global $IMG_VERSION;
    if (empty($caminho)) return '';
    return ltrim($caminho, '/') . '?v=' . $IMG_VERSION;
}
function assetUrl($caminho) {
    $fullPath = __DIR__ . '/' . ltrim($caminho, '/');
    $versao = file_exists($fullPath) ? filemtime($fullPath) : time();
    return ltrim($caminho, '/') . '?v=' . $versao;
}

// Organiza as imagens disponíveis na página
$todasImagens = [];
$todasImagensThumbs = []; // Array para as miniaturas otimizadas
if (!empty($produto['imagem_principal']) && file_exists(__DIR__ . '/' . ltrim($produto['imagem_principal'], '/'))) {
    $todasImagens[] = imgUrl($produto['imagem_principal']);
    $thumbPath = obterCaminhoThumbnail($produto['imagem_principal']);
    $todasImagensThumbs[] = file_exists(__DIR__ . '/' . ltrim($thumbPath, '/')) ? imgUrl($thumbPath) : imgUrl($produto['imagem_principal']);
}
foreach ($imagensSecundarias as $img) {
    if (!empty($img['imagem_url']) && file_exists(__DIR__ . '/' . ltrim($img['imagem_url'], '/'))) {
        $todasImagens[] = imgUrl($img['imagem_url']);
        $thumbPath = obterCaminhoThumbnail($img['imagem_url']);
        $todasImagensThumbs[] = file_exists(__DIR__ . '/' . ltrim($thumbPath, '/')) ? imgUrl($thumbPath) : imgUrl($img['imagem_url']);
    }
}
// Imagem placeholder se não tiver nenhuma cadastrada
if (empty($todasImagens)) {
    $todasImagens[] = assetUrl('images/logoo.webp');
    $todasImagensThumbs[] = assetUrl('images/logoo.webp');
}

// Formatação das informações para exibição
$nome = htmlspecialchars($produto['nome_produto']);
$categoria = htmlspecialchars($produto['categoria'] ?? 'Tapete Personalizado');
$descricao = htmlspecialchars($produto['descricao'] ?? 'Tapete artesanal.');
$dimensoes = htmlspecialchars($produto['tamanho_dimensoes'] ?? 'Diversos tamanhos');
$material = htmlspecialchars($produto['material'] ?? 'Fios de Acrílico/Lã');
$cor = htmlspecialchars($produto['cor_disponivel'] ?? 'Sob consulta');
$disponibilidade = $produto['disponibilidade'] ?? 'disponivel';
$estado = ucfirst($disponibilidade);

// Estilos da badge de acordo com a disponibilidade
$badgeClass = [
    'disponivel' => 'bg-green-600',
    'reservado' => 'bg-yellow-500',
    'vendido' => 'bg-red-500'
][$disponibilidade] ?? 'bg-gray-500';

// Link do WhatsApp pré-preenchido
$waMessage = "Olá! Tenho interesse no tapete *{$nome}*.\n\nGostaria de verificar a disponibilidade e mais informações sobre:\n- Material: {$material}\n- Dimensões: {$dimensoes}\n- Cor: {$cor}\n\nAguardo retorno!";
$waUrl = "https://wa.me/" . htmlspecialchars($whatsapp_number) . "?text=" . rawurlencode($waMessage);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $nome; ?> | Indy</title>
    
    <meta name="description" content="<?php echo substr($descricao, 0, 150) . '...'; ?>">
    <meta name="theme-color" content="#0A0A0A">
    <meta property="og:title" content="<?php echo $nome; ?> | Indy">
    <meta property="og:image" content="<?php echo $todasImagens[0]; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="manifest" href="site.webmanifest">
    
    <!-- Performance: DNS Prefetch e Preconnect -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="dns-prefetch" href="https://unpkg.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    
    <!-- Preload da Imagem Principal -->
    <link rel="preload" as="image" href="<?php echo $todasImagens[0]; ?>" fetchpriority="high">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Rye&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web" defer></script>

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
        body { background-color: #F4EED7; }
        .glass-nav {
            background-color: #F4EED7;
            border-bottom: 2px solid #221F20;
        }
        .luxury-cta {
            background: #D32F2F;
            color: #F4EED7;
            border: 2px solid #221F20;
            box-shadow: 4px 4px 0px #221F20;
            transition: all 0.2s ease;
        }
        .luxury-cta:hover {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px #221F20;
        }
        .london-pattern {
            background-color: #F4EED7;
            background-image: radial-gradient(#D2C19E 20%, transparent 20%);
            background-size: 10px 10px;
        }
        .focus-accent:focus-visible { outline: 2px solid rgba(211, 47, 47, 0.75); outline-offset: 2px; }
    </style>
</head>
<body class="font-sans text-brand-800 antialiased london-pattern min-h-screen flex flex-col">

    <div class="fixed top-0 left-0 w-full h-1 bg-accent z-50"></div>

    <nav class="fixed w-full z-40 glass-nav transition-all duration-300 top-1 border-b border-brand-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="index.php" class="flex-shrink-0 flex items-center">
                    <img src="<?php echo htmlspecialchars(assetUrl('images/logoo.webp')); ?>" alt="Logo Indy" class="h-[50px] w-auto">
                </a>
                <div class="hidden sm:flex items-center gap-8">
                    <a href="index.php" class="text-[12px] font-bold uppercase tracking-[0.1em] text-brand-900 hover:text-accent transition-colors">Início</a>
                    <a href="colecao.php" class="text-[12px] font-bold uppercase tracking-[0.1em] text-accent hover:text-brand-900 transition-colors">Coleção</a>
                    <a href="<?php echo $waUrl; ?>" target="_blank" class="flex items-center gap-2 text-[12px] uppercase tracking-[0.1em] font-bold px-6 py-3 luxury-cta rounded-sm">
                        <i class="ph-fill ph-whatsapp-logo text-lg"></i>
                        <span>Encomendar</span>
                    </a>
                </div>
                <div class="sm:hidden flex items-center gap-4">
                    <a href="colecao.php" class="text-accent text-[12px] font-bold uppercase tracking-[0.1em]">Coleção</a>
                    <a href="<?php echo $waUrl; ?>" target="_blank" class="p-2 text-brand-900 luxury-cta rounded-sm"><i class="ph-fill ph-whatsapp-logo text-xl"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO EXCLUSIVO DO PRODUTO -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-20 w-full">
        
        <a href="<?php echo htmlspecialchars($linkVoltar); ?>" onclick="if(document.referrer && document.referrer.indexOf(window.location.host) !== -1) { window.history.back(); return false; }" class="inline-flex items-center gap-2 text-accent hover:text-brand-900 transition-colors uppercase tracking-widest text-xs font-bold mb-6 focus-accent">
            <i class="ph ph-arrow-left text-lg"></i> Voltar à Coleção
        </a>

        <div class="grid md:grid-cols-2 gap-8 lg:gap-12 bg-brand-50 p-6 sm:p-10 border-2 border-brand-900" style="box-shadow: 8px 8px 0px #221F20;">
            
            <!-- COLUNA ESQUERDA: GALERIA DE FOTOS -->
            <div class="flex flex-col gap-4">
                <!-- Imagem Principal -->
                <div class="aspect-square bg-gray-50 border-2 border-brand-900 relative overflow-hidden flex items-center justify-center p-4">
                    <img id="main-image" src="<?php echo $todasImagens[0]; ?>" alt="<?php echo $nome; ?>" fetchpriority="high" decoding="sync" class="w-full h-full object-contain transition-opacity duration-300">
                </div>
                
                <!-- Miniaturas para troca de imagem -->
                <?php if (count($todasImagens) > 1): ?>
                <div class="grid grid-cols-4 sm:grid-cols-5 gap-2 sm:gap-4 mt-2">
                    <?php foreach ($todasImagens as $index => $imgUrl): ?>
                    <button type="button" onclick="changeImage('<?php echo $imgUrl; ?>')" class="aspect-square bg-gray-50 border-2 border-brand-900 hover:border-accent transition-colors overflow-hidden focus-accent">
                        <img src="<?php echo $todasImagensThumbs[$index]; ?>" alt="Miniatura <?php echo $index + 1; ?>" loading="lazy" decoding="async" class="w-full h-full object-cover">
                    </button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- COLUNA DIREITA: INFORMAÇÕES DA PEÇA -->
            <div class="flex flex-col">
                
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-[10px] uppercase tracking-widest text-accent font-bold border-2 border-accent px-3 py-1"><?php echo $categoria; ?></span>
                    <span class="text-[10px] uppercase tracking-widest text-white px-3 py-1 border-2 border-brand-900 <?php echo $badgeClass; ?>"><?php echo $estado; ?></span>
                </div>
                
                <h1 class="font-retro text-4xl md:text-5xl mb-6 text-brand-900 leading-tight"><?php echo $nome; ?></h1>
                
                <div class="bg-brand-50 p-6 border-2 border-brand-900 mb-8 relative" style="box-shadow: 4px 4px 0px #221F20;">
                    <i class="ph-fill ph-quotes text-3xl text-accent absolute top-4 left-4"></i>
                    <h4 class="text-[10px] uppercase tracking-[0.2em] font-bold text-brand-900 mb-2 relative z-10 pl-8">Detalhes da Arte</h4>
                    <p class="text-brand-600 font-light leading-relaxed text-sm relative z-10 pl-8 whitespace-pre-line"><?php echo $descricao; ?></p>
                </div>

                <div class="space-y-4 mb-10 text-sm flex-grow">
                    <div class="flex justify-between border-b-2 border-brand-900 border-dotted pb-3">
                        <span class="text-brand-400 uppercase text-[10px] font-bold tracking-[0.2em]">Dimensões</span>
                        <span class="text-brand-900 font-medium"><?php echo $dimensoes; ?></span>
                    </div>
                    <div class="flex justify-between border-b-2 border-brand-900 border-dotted pb-3">
                        <span class="text-brand-400 uppercase text-[10px] font-bold tracking-[0.2em]">Material</span>
                        <span class="text-brand-900 font-medium"><?php echo $material; ?></span>
                    </div>
                    <div class="flex justify-between border-b-2 border-brand-900 border-dotted pb-3">
                        <span class="text-brand-400 uppercase text-[10px] font-bold tracking-[0.2em]">Cor</span>
                        <span class="text-brand-900 font-medium"><?php echo $cor; ?></span>
                    </div>
                </div>

                <div class="mt-auto">
                    <div class="mb-4 border-2 border-brand-900 bg-brand-50 px-4 py-3">
                        <span class="text-[10px] uppercase tracking-[0.2em] text-gray-500 block">Informação comercial</span>
                        <span class="text-sm font-semibold text-brand-900">Preço disponível somente no atendimento.</span>
                    </div>
                    
                    <a href="<?php echo $waUrl; ?>" target="_blank" onclick="return typeof gtag_report_conversion !== 'undefined' ? gtag_report_conversion(this.href) : true;" class="w-full bg-green-600 text-white hover:bg-green-700 transition-all duration-300 py-4 uppercase tracking-[0.2em] text-xs font-semibold flex items-center justify-center gap-3 border-2 border-brand-900 shadow-[4px_4px_0px_#221F20] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#221F20] focus-accent">
                        <i class="ph-fill ph-whatsapp-logo text-xl"></i> Reservar e Consultar
                    </a>
                </div>
                
            </div>
        </div>
    </main>

    <footer class="bg-brand-900 text-brand-50 py-10 border-t-4 border-brand-950 text-center text-xs w-full">
        <div class="max-w-7xl mx-auto px-4">
            <p>© <?php echo date('Y'); ?> Indy. Todos os direitos reservados.</p>
            <p class="mt-1">Tapetes artesanais feitos com tufting gun estilo retrô!</p>
        </div>
    </footer>

    <!-- Lógica de substituição de imagens na galeria -->
    <script>
        function changeImage(url) {
            const mainImg = document.getElementById('main-image');
            if (mainImg.src === url) return;
            
            mainImg.style.opacity = '0';
            setTimeout(() => {
                mainImg.src = url;
                mainImg.style.opacity = '1';
            }, 200);
        }
    </script>
</body>
</html>