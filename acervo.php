<?php 
// Headers anti-cache para atualizações instantâneas
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Sun, 01 Jan 2014 00:00:00 GMT');

require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Versão estática ou baseada em data para permitir cache no navegador
$IMG_VERSION = '1.0.4'; 

function imgUrl($caminho) {
    global $IMG_VERSION;
    if (empty($caminho)) return '';
    return $caminho . '?v=' . $IMG_VERSION;
}

function assetUrl($caminho) {
    $fullPath = __DIR__ . '/' . ltrim($caminho, '/');
    $versao = file_exists($fullPath) ? filemtime($fullPath) : time();
    return $caminho . '?v=' . $versao;
}

// Buscar produtos do banco de dados com imagens
try {
    $pdo = conectarBD();
    
    // Buscar produtos
    $stmt = $pdo->query("SELECT * FROM produtos_colecao WHERE status = 1 ORDER BY data_adicao DESC");
    $produtos_db = $stmt->fetchAll();
    
    // Buscar todas as imagens
    $stmtImagens = $pdo->query("SELECT * FROM produto_imagens ORDER BY produto_id, ordem ASC");
    $todasImagens = $stmtImagens->fetchAll();
    
    // Organizar imagens por produto
    $imagensPorProduto = [];
    foreach ($todasImagens as $img) {
        // Imagens agora estão na pasta uploads/ na raiz
        $imagensPorProduto[$img['produto_id']][] = $img['imagem_url'];
    }
    
    // Mapear para o formato esperado pelo frontend
    $produtos = [];
    foreach ($produtos_db as $p) {
        // Imagem principal também na pasta uploads/ na raiz
        $imagemPrincipal = $p['imagem_principal'] ?? '';
        $imagensAdicionais = $imagensPorProduto[$p['id']] ?? [];
        $todasImagensProduto = array_merge([$imagemPrincipal], $imagensAdicionais);
        $todasImagensProduto = array_filter($todasImagensProduto, function ($imgPath) {
            if (empty($imgPath)) {
                return false;
            }
            // Evita renderizar imagem quebrada quando arquivo já foi removido do disco
            return file_exists(__DIR__ . '/' . ltrim($imgPath, '/'));
        });
        // Aplicar cache-busting em todas as imagens (apenas uma vez)
        $todasImagensProduto = array_map('imgUrl', array_values($todasImagensProduto));
        
        $imagensCard = array_map(function ($imgPath) {
            $thumbPath = obterCaminhoThumbnail($imgPath);
            $thumbFullPath = __DIR__ . '/' . ltrim($thumbPath, '/');
            return imgUrl(file_exists($thumbFullPath) ? $thumbPath : $imgPath);
        }, $todasImagensProduto);

        $dataAdicaoTs = !empty($p['data_adicao']) ? strtotime($p['data_adicao']) : 0;

        $produtos[] = [
            'id' => $p['id'],
            'nome' => $p['nome_produto'],
            'categoria' => $p['categoria'] ?? 'Tapete Personalizado',
            'epoca' => 'Retrô 1930',
            'preco' => formatarPreco($p['preco']),
            'descricao' => $p['descricao'] ?? 'Tapete tufado artesanalmente.',
            'imagem_url' => imgUrl($imagemPrincipal),
            'imagens' => $todasImagensProduto,
            'imagens_card' => $imagensCard,
            'dimensoes' => $p['tamanho_dimensoes'] ?? 'Sob consulta',
            'material' => $p['material'] ?? 'Lã/Acrílico',
            'cor' => $p['cor_disponivel'] ?? '',
            'disponibilidade' => $p['disponibilidade'] ?? 'disponivel',
            'estado' => ucfirst($p['disponibilidade'] ?? 'disponivel'),
            'data_adicao' => $p['data_adicao'] ?? null,
            'is_novo' => ($dataAdicaoTs > 0 && $dataAdicaoTs >= strtotime('-14 days'))
        ];
    }
} catch (Exception $e) {
    $produtos = [];
    $erro_banco = "Erro ao carregar produtos do acervo.";
}

$categoria_filtro = trim($_GET['categoria'] ?? '');
$busca = trim($_GET['q'] ?? '');
$disponibilidade_filtro = trim($_GET['disponibilidade'] ?? '');
$ordenacao = trim($_GET['ordenar'] ?? 'recentes');
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$porPagina = 12;

$produtos_filtrados = array_filter($produtos, function ($p) use ($categoria_filtro, $busca, $disponibilidade_filtro) {
    if ($categoria_filtro && strtolower($p['categoria']) !== strtolower($categoria_filtro)) return false;
    if ($disponibilidade_filtro && strtolower($p['disponibilidade']) !== strtolower($disponibilidade_filtro)) return false;
    if ($busca !== '') {
        $alvo = mb_strtolower(($p['nome'] ?? '') . ' ' . ($p['material'] ?? '') . ' ' . ($p['descricao'] ?? '') . ' ' . ($p['categoria'] ?? ''), 'UTF-8');
        if (mb_strpos($alvo, mb_strtolower($busca, 'UTF-8')) === false) return false;
    }
    return true;
});

usort($produtos_filtrados, function ($a, $b) use ($ordenacao) {
    switch ($ordenacao) {
        case 'nome_asc': return strcasecmp($a['nome'], $b['nome']);
        case 'nome_desc': return strcasecmp($b['nome'], $a['nome']);
        case 'recentes':
        default: return strcmp($b['data_adicao'] ?? '', $a['data_adicao'] ?? '');
    }
});

$totalProdutosFiltrados = count($produtos_filtrados);
$totalPaginas = max(1, (int)ceil($totalProdutosFiltrados / $porPagina));
$pagina = min($pagina, $totalPaginas);
$produtos_paginados = array_slice($produtos_filtrados, ($pagina - 1) * $porPagina, $porPagina);

$metaDescription = $busca !== ''
    ? "Resultados para '{$busca}' na coleção da Indy."
    : "Explore a nossa galeria de tapetes personalizados feitos com tufting gun estilo retrô e geeks no DF.";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18087516309"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'AW-18087516309');
    </script>

    <!-- Event snippet for Contato conversion page -->
    <script>
    function gtag_report_conversion(url) {
      var callback = function () {
        if (typeof(url) != 'undefined') {
          window.location = url;
        }
      };
      gtag('event', 'conversion', {
          'send_to': 'AW-18087516309/3EVeCLfsu6gcEJWx5rBD',
          'value': 1.0,
          'currency': 'BRL',
          'event_callback': callback
      });
      if (typeof fbq !== 'undefined') { fbq('track', 'Contact'); }
      return false;
    }
    </script>

    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '861405059622232');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=861405059622232&ev=PageView&noscript=1"/></noscript>
    <!-- End Meta Pixel Code -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Coleção | <?php echo htmlspecialchars($site_tagline); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <meta name="keywords" content="coleção de tapetes, tapetes tufting, galeria de tapetes, modelos de tapetes, tapetes geek, tapeçaria df">
    <meta name="author" content="Indy">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#F4EED7">
    <meta property="og:title" content="Coleção de Tapetes | <?php echo htmlspecialchars($site_tagline); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($colecao_url); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars(assetUrl('images/logoo.webp')); ?>">
    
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
    
    <!-- Preload recursos críticos -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Rye&display=swap" as="style">
    <link rel="preload" href="images/Banner_hero_pc1.webp" as="image" type="image/webp" media="(min-width: 768px)" fetchpriority="high">
    <link rel="preload" href="images/Banner_hero_mobile.webp" as="image" type="image/webp" media="(max-width: 767px)" fetchpriority="high">
    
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
        .glass-nav {
            background-color: #F4EED7;
            border-bottom: 2px solid #221F20;
        }
        .hero-vignette {
            background: radial-gradient(circle at center, rgba(0, 0, 0, 0) 45%, rgba(10, 10, 10, 0.42) 100%);
        }
        .curation-seal {
            border: 2px solid #221F20;
            background: #D32F2F;
            color: #F4EED7;
            box-shadow: 2px 2px 0px #221F20;
        }
        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.8);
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
        
        /* Carrossel Styles */
        .carousel-container {
            position: relative;
            overflow: hidden;
        }
        .carousel-track {
            display: flex;
            transition: transform 0.5s ease;
            width: 100%;
            height: 100%;
        }
        .carousel-slide {
            min-width: 100%;
            max-width: 100%;
            width: 100%;
            flex-shrink: 0;
            overflow: hidden;
            position: relative;
        }
        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            background-color: #F4EED7;
        }
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(10, 10, 10, 0.7);
            color: #D32F2F;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }
        .carousel-btn:hover {
            background: #D32F2F;
            color: #F4EED7;
        }
        .carousel-btn.prev { left: 0; }
        .carousel-btn.next { right: 0; }
        .carousel-dots {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            z-index: 10;
        }
        .carousel-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .carousel-dot.active {
            background: #D32F2F;
            transform: scale(1.2);
        }
        
        /* Mini carrossel no grid */
        .mini-carousel {
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }
        .mini-carousel .carousel-track {
            width: 100%;
            height: 100%;
        }
        .mini-carousel .carousel-slide {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        .mini-carousel .carousel-btn {
            width: 28px;
            height: 28px;
            font-size: 12px;
            opacity: 0;
        }
        .mini-carousel:hover .carousel-btn {
            opacity: 1;
        }
        .mini-carousel .carousel-dots {
            bottom: 5px;
        }
        .mini-carousel .carousel-dot {
            width: 6px;
            height: 6px;
        }
        
        /* Badge de disponibilidade */
        .badge-disponivel { background: #22c55e; }
        .badge-reservado { background: #eab308; }
        .badge-vendido { background: #ef4444; }

        .acervo-card {
            border: 2px solid #221F20;
            box-shadow: 6px 6px 0px rgba(34, 31, 32, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.45s ease;
            opacity: 0;
            transform: translateY(16px);
        }
        .acervo-card.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .acervo-card {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
        .acervo-card:hover {
            transform: translate(-2px, -2px);
            box-shadow: 8px 8px 0px rgba(34, 31, 32, 1);
        }

        /* Filtros e paginação */
        .filter-panel {
            background: #F4EED7;
            border: 2px solid #221F20;
            box-shadow: 4px 4px 0px #221F20;
        }
        .filter-bar-sticky {
            position: static;
            top: auto;
            z-index: 30;
            backdrop-filter: none;
            background: #F4EED7;
        }
        @media (max-width: 768px) {
            .filter-bar-sticky {
                position: static;
                top: auto;
                backdrop-filter: none;
                background: #F4EED7;
            }
            .filter-panel {
                padding: 0.85rem;
            }
        }
        .filter-control {
            border: 2px solid #221F20;
            background: #F4EED7;
            color: #1f2937;
            border-radius: 0.125rem;
            min-height: 42px;
        }
        .filter-control:focus {
            outline: none;
            border-color: #D32F2F;
            box-shadow: 0 0 0 3px rgba(211, 47, 47, 0.2);
        }
        .pagination-link {
            min-width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #221F20;
            background: #F4EED7;
            color: #0F0F0F;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.04em;
            transition: all 0.2s ease;
        }
        .pagination-link:hover {
            border-color: #D32F2F;
            color: #D32F2F;
            transform: translate(-1px, -1px);
            box-shadow: 2px 2px 0px #221F20;
        }
        .pagination-link.is-active {
            background: #0F0F0F;
            color: #fff;
            border-color: #0F0F0F;
        }
        .modal-shell {
            border: 2px solid #221F20;
            box-shadow: 8px 8px 0px #221F20;
        }
        .focus-accent:focus-visible {
            outline: 2px solid rgba(211, 47, 47, 0.75);
            outline-offset: 2px;
        }
    </style>
    <script>
        // Força recarregamento sem cache quando há atualizações
        (function() {
            const params = new URLSearchParams(window.location.search);
            
            // Se veio com force=1, limpa o cache e recarrega
            if (params.has('force')) {
                // Atualiza todas as imagens já existentes na página
                document.addEventListener('DOMContentLoaded', function() {
                    const timestamp = Date.now();
                    // Atualiza imagens dos cards
                    document.querySelectorAll('img').forEach(function(img) {
                        if (img.src && img.src.includes('uploads/')) {
                            const baseUrl = img.src.split('?')[0];
                            img.src = baseUrl + '?v=' + timestamp;
                        }
                    });
                    // Atualiza também os dados JavaScript
                    if (typeof produtos !== 'undefined') {
                        produtos.forEach(function(p) {
                            if (p.imagens) {
                                p.imagens = p.imagens.map(function(img) {
                                    return img.split('?')[0] + '?v=' + timestamp;
                                });
                            }
                        });
                    }
                });
                
                // Remove o parametro da URL sem recarregar
                if (window.history.replaceState) {
                    const newUrl = window.location.pathname + window.location.search.replace(/[?&]force=1/, '').replace(/\?&/, '?').replace(/\?$/, '');
                    window.history.replaceState({}, document.title, newUrl);
                }
            }
        })();
    </script>
</head>
<body class="font-sans text-brand-800 bg-brand-50 antialiased">
    <!-- Skip Links para Acessibilidade -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-accent focus:text-brand-50 focus:px-4 focus:py-2 focus:rounded text-xs font-bold uppercase tracking-wider">
        Pular para conteúdo principal
    </a>
    <a href="#acervo-grid" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-accent focus:text-brand-50 focus:px-4 focus:py-2 focus:rounded text-xs font-bold uppercase tracking-wider" style="margin-left: 220px;">
        Pular para a coleção
    </a>

    <!-- Faixa Superior -->
    <div class="fixed top-0 left-0 w-full h-1 bg-accent z-50" aria-hidden="true"></div>

   <nav class="fixed w-full z-40 glass-nav transition-all duration-300 top-1 border-b border-brand-800/50" role="navigation" aria-label="Navegação principal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="index.php" class="flex-shrink-0 flex items-center" aria-label="Voltar para página inicial">
                    <img src="<?php echo htmlspecialchars(assetUrl('images/logoo.webp')); ?>" 
                         alt="Logo Indy" 
                         class="h-[50px] sm:h-[50px] w-auto"
                         width="150"
                         height="50"
                         fetchpriority="high">
                </a>
                
                <div class="hidden sm:flex items-center gap-8">
                    <a href="index.php" class="text-[14px] font-bold uppercase tracking-[0.1em] text-brand-900 hover:text-accent transition-colors">Início</a>
                    <a href="colecao.php" class="text-[14px] font-bold uppercase tracking-[0.1em] text-accent hover:text-brand-900 transition-colors">Coleção</a>
                    <button onclick="goToForm('Atendimento Acervo')" class="flex items-center gap-2 text-[12px] uppercase tracking-[0.1em] font-bold px-6 py-3 luxury-cta rounded-sm">
                        <i class="ph-fill ph-whatsapp-logo text-lg"></i>
                        <span>Encomendar Tapete</span>
                    </button>
                </div>
                
                <div class="sm:hidden flex items-center gap-4">
                    <a href="index.php" class="text-accent text-[12px] font-bold uppercase tracking-[0.1em]">Início</a>
                    <button onclick="goToForm('Atendimento Acervo')" class="p-2 text-brand-900 luxury-cta rounded-sm">
                        <i class="ph-fill ph-whatsapp-logo text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <?php
        // Se houver erro no banco
        if (isset($erro_banco)) {
            echo '<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded text-center mx-4 mt-24">' . $erro_banco . '</div>';
        }
    ?>

<header class="relative h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="images/banner_moblie1.webp"
             alt="Ambiente luxuoso com mobiliário de época"
             class="w-full h-full object-cover block md:hidden"
             width="768"
             height="1200"
             fetchpriority="high"
             decoding="async"
             loading="eager">

        <img src="images/banner_colecao.webp"
             alt="Ambiente luxuoso com mobiliário de época"
             class="w-full h-full object-cover hidden md:block"
             width="1920"
             height="1080"
             fetchpriority="high"
             decoding="async"
             loading="eager">

        <div class="absolute inset-0 bg-gradient-to-b from-brand-950/100 via-brand-900/60 to-brand-950/15"></div>
        <div class="absolute inset-0 hero-vignette"></div>
    </div>

    <div class="relative z-10 text-center px-4 max-w-5xl mx-auto mt-16">
        <span class="inline-flex items-center gap-2 curation-seal text-brand-50 text-[12px] uppercase tracking-[0.1em] font-bold px-4 py-2 mb-6">
            <i class="ph-fill ph-star"></i> Feito à Mão
        </span>
        <span class="text-brand-50 tracking-[0.2em] uppercase text-[14px] font-bold mb-6 block" style="text-shadow: 2px 2px 0px #221F20;">Tufting Gun Art • Anos 1930</span>
        <h1 class="font-retro text-5xl sm:text-6xl md:text-8xl text-white font-semibold mb-8 text-shadow leading-tight" style="letter-spacing: 0.03em; text-shadow: 4px 4px 0px #221F20;">
           Tapetes<br>Indy
        </h1>
        <p class="mt-6 text-lg md:text-xl text-brand-50 font-bold max-w-2xl mx-auto mb-12" style="text-shadow: 2px 2px 0px #221F20;">
            Traga a magia das animações antigas para o seu chão. Tapetes tufados à mão com muito carinho e estilo cartoon!
        </p>
    </div>
</header>

    <!-- FILTROS -->
    <section class="py-8 bg-brand-50 border-b-2 border-brand-900 filter-bar-sticky">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="filter-panel rounded-sm p-4 sm:p-5">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-3 items-end">
                    <div class="xl:col-span-1 flex items-center gap-2">
                        <i class="ph ph-faders text-accent"></i>
                        <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Filtros da coleção</span>
                    </div>
                    <div class="xl:col-span-2">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-gray-500 font-semibold mb-1">Busca</label>
                        <input type="text" name="q" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Nome, material ou descrição" class="filter-control w-full py-2.5 px-3 text-sm">
                    </div>
                    <div class="relative">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-gray-500 font-semibold mb-1">Categoria</label>
                        <select name="categoria" class="filter-control appearance-none w-full py-2.5 pr-9 pl-3 text-sm cursor-pointer">
                        <option value="">Todas as Categorias</option>
                        <option value="Geek" <?php echo $categoria_filtro == 'Geek' ? 'selected' : ''; ?>>Geek & Animação</option>
                        <option value="Logos" <?php echo $categoria_filtro == 'Logos' ? 'selected' : ''; ?>>Logos & Marcas</option>
                        <option value="Abstrato" <?php echo $categoria_filtro == 'Abstrato' ? 'selected' : ''; ?>>Abstrato</option>
                        <option value="Animais" <?php echo $categoria_filtro == 'Animais' ? 'selected' : ''; ?>>Animais & Pets</option>
                        <option value="Letreiros" <?php echo $categoria_filtro == 'Letreiros' ? 'selected' : ''; ?>>Letreiros</option>
                        <option value="Outros" <?php echo $categoria_filtro == 'Outros' ? 'selected' : ''; ?>>Outros</option>
                    </select>
                        <i class="ph ph-caret-down absolute right-3 top-[34px] text-accent pointer-events-none"></i>
                    </div>
                    <div class="relative">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-gray-500 font-semibold mb-1">Status</label>
                        <select name="disponibilidade" class="filter-control appearance-none w-full py-2.5 pr-9 pl-3 text-sm cursor-pointer">
                        <option value="">Todos status</option>
                        <option value="disponivel" <?php echo $disponibilidade_filtro == 'disponivel' ? 'selected' : ''; ?>>Disponível</option>
                        <option value="reservado" <?php echo $disponibilidade_filtro == 'reservado' ? 'selected' : ''; ?>>Reservado</option>
                        <option value="vendido" <?php echo $disponibilidade_filtro == 'vendido' ? 'selected' : ''; ?>>Vendido</option>
                    </select>
                        <i class="ph ph-caret-down absolute right-3 top-[34px] text-accent pointer-events-none"></i>
                    </div>
                    <div class="relative">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-gray-500 font-semibold mb-1">Ordenar</label>
                        <select name="ordenar" class="filter-control appearance-none w-full py-2.5 pr-9 pl-3 text-sm cursor-pointer">
                        <option value="recentes" <?php echo $ordenacao === 'recentes' ? 'selected' : ''; ?>>Mais recentes</option>
                            <option value="nome_asc" <?php echo $ordenacao === 'nome_asc' ? 'selected' : ''; ?>>Nome A-Z</option>
                            <option value="nome_desc" <?php echo $ordenacao === 'nome_desc' ? 'selected' : ''; ?>>Nome Z-A</option>
                    </select>
                        <i class="ph ph-caret-down absolute right-3 top-[34px] text-accent pointer-events-none"></i>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="bg-brand-900 text-white px-4 py-2.5 uppercase tracking-widest text-[10px] font-semibold hover:bg-brand-800 transition-colors min-h-[42px]">
                            Filtrar
                        </button>
                        <?php if ($categoria_filtro || $busca !== '' || $disponibilidade_filtro || $ordenacao !== 'recentes'): ?>
                        <a href="colecao.php" class="text-xs text-gray-500 hover:text-brand-900 underline">Limpar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <p class="text-xs text-gray-400 mt-3 flex items-center gap-2">
                <i class="ph-fill ph-star text-accent"></i>
                <?php echo count($produtos_filtrados); ?> tapete(s) encontrado(s) • Página <?php echo $pagina; ?> de <?php echo $totalPaginas; ?>
            </p>
        </div>
    </section>

    <!-- Conteúdo Principal -->
    <main id="main-content">
    
    <!-- GRID DE PRODUTOS COM CARROSSEL -->
    <section id="acervo-grid" class="py-20 bg-brand-50 london-pattern" aria-label="Acervo de produtos">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                
                <?php foreach ($produtos_paginados as $produto): 
                    $temImagens = !empty($produto['imagens_card']);
                    $qtdImagens = count($produto['imagens_card']);
                    $badgeClass = 'badge-' . $produto['disponibilidade'];
                    $disponibilidadeLabel = [
                        'disponivel' => 'Disponível',
                        'reservado' => 'Reservado',
                        'vendido' => 'Vendido'
                    ][$produto['disponibilidade']];
                ?>
                <div class="group acervo-card bg-brand-50" data-reveal>
                    <!-- Carrossel de Imagens no Card -->
                    <div class="relative overflow-hidden aspect-[4/5] bg-gray-100 mini-carousel" id="carousel-<?php echo $produto['id']; ?>">
                        <?php if ($temImagens): ?>
                            <div class="carousel-track h-full" id="track-<?php echo $produto['id']; ?>">
                                <?php foreach ($produto['imagens_card'] as $index => $img): ?>
                                    <div class="carousel-slide h-full">
                                        <img src="<?php echo htmlspecialchars($img); ?>" 
                                            alt="<?php echo htmlspecialchars($produto['nome']); ?> - Foto <?php echo $index + 1; ?>"
                                            class="w-full h-full object-contain"
                                            loading="lazy"
                                            sizes="(max-width: 768px) 100vw, (max-width: 1280px) 50vw, 25vw"
                                            width="400"
                                            height="500"
                                            decoding="async"
                                            onerror="this.onerror=null;this.src='<?php echo htmlspecialchars(assetUrl('images/logoo.webp')); ?>';this.classList.add('object-contain','p-6','bg-brand-50');">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if ($qtdImagens > 1): ?>
                                <!-- Botões de navegação -->
                                <button class="carousel-btn prev" onclick="moveCarousel(<?php echo $produto['id']; ?>, -1)" aria-label="Imagem anterior">
                                    <i class="ph ph-caret-left" aria-hidden="true"></i>
                                </button>
                                <button class="carousel-btn next" onclick="moveCarousel(<?php echo $produto['id']; ?>, 1)" aria-label="Próxima imagem">
                                    <i class="ph ph-caret-right" aria-hidden="true"></i>
                                </button>
                                
                                <!-- Dots -->
                                <div class="carousel-dots" role="tablist" aria-label="Navegação do carrossel">
                                    <?php for ($i = 0; $i < $qtdImagens; $i++): ?>
                                        <span class="carousel-dot <?php echo $i === 0 ? 'active' : ''; ?>" 
                                              onclick="goToSlide(<?php echo $produto['id']; ?>, <?php echo $i; ?>)"
                                              role="tab"
                                              aria-label="Ir para imagem <?php echo $i + 1; ?>"
                                              tabindex="0"></span>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="absolute inset-0 flex items-center justify-center text-gray-300">
                                <i class="ph-thin ph-image text-6xl"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Badge de Disponibilidade -->
                        <div class="absolute top-4 left-4 <?php echo $badgeClass; ?> text-white px-3 py-1 text-[10px] uppercase tracking-widest font-bold shadow-lg">
                            <?php echo $disponibilidadeLabel; ?>
                        </div>
                        <?php if (!empty($produto['is_novo'])): ?>
                        <div class="absolute top-4 right-4 bg-brand-900 text-gold px-3 py-1 text-[10px] uppercase tracking-widest font-bold shadow-lg border border-gold/40">
                            Novo na coleção
                        </div>
                        <?php endif; ?>
                        
                        <!-- Botão Ver Detalhes -->
                        <?php if ($produto['disponibilidade'] !== 'vendido'): ?>
                        <div class="absolute inset-0 bg-brand-900/0 group-hover:bg-brand-900/30 transition-all duration-500 flex items-center justify-center">
                            <button onclick="window.location.href='produto.php?id=<?php echo $produto['id']; ?>&volta=' + encodeURIComponent(window.location.search)" 
                                class="text-white opacity-0 group-hover:opacity-100 transition-all duration-300 uppercase tracking-[0.2em] text-[10px] font-bold flex items-center gap-2 bg-brand-950/90 px-4 py-3 border border-gold/50 hover:bg-brand-900">
                                Ver detalhes <i class="ph ph-magnifying-glass-plus text-lg"></i>
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Info do Produto -->
                    <div class="p-6">
                        <span class="text-[9px] uppercase tracking-[0.3em] text-gold font-bold"><?php echo $produto['categoria']; ?></span>
                        <h3 class="font-playfair text-lg mb-2 text-brand-900 group-hover:text-gold transition-colors leading-tight"><?php echo $produto['nome']; ?></h3>
                        
                        <?php if ($produto['material'] && $produto['material'] !== 'Sob consulta'): ?>
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="ph ph-hammer mr-1"></i> <?php echo $produto['material']; ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if ($produto['dimensoes'] && $produto['dimensoes'] !== 'Sob consulta'): ?>
                        <p class="text-xs text-gray-500 mb-3">
                            <i class="ph ph-ruler mr-1"></i> <?php echo $produto['dimensoes']; ?>
                        </p>
                        <?php endif; ?>
                        
                        <div class="flex justify-between items-center border-t border-gray-100 pt-3">
                            <span class="text-xs uppercase tracking-[0.2em] text-gold font-semibold">Preço sob consulta</span>
                            <?php if ($produto['cor']): ?>
                            <span class="text-xs text-gray-500"><?php echo $produto['cor']; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (empty($produtos_filtrados)): ?>
            <div class="text-center py-20">
                <i class="ph ph-magnifying-glass text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 font-light">Nenhuma peça encontrada com os filtros selecionados.</p>
                <a href="colecao.php" class="inline-block mt-4 text-brand-900 underline">Ver todas as artes</a>
            </div>
            <?php endif; ?>

            <?php if ($totalPaginas > 1): ?>
            <div class="flex items-center justify-center gap-2 mt-10 flex-wrap">
                <?php if ($pagina > 1): ?>
                    <?php $queryPrev = $_GET; $queryPrev['pagina'] = $pagina - 1; ?>
                    <a href="colecao.php?<?php echo htmlspecialchars(http_build_query($queryPrev)); ?>" class="pagination-link px-3 focus-gold">
                        <i class="ph ph-caret-left"></i>
                    </a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <?php $query = $_GET; $query['pagina'] = $i; ?>
                    <a href="colecao.php?<?php echo htmlspecialchars(http_build_query($query)); ?>"
                       class="pagination-link focus-gold <?php echo $i === $pagina ? 'is-active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                <?php if ($pagina < $totalPaginas): ?>
                    <?php $queryNext = $_GET; $queryNext['pagina'] = $pagina + 1; ?>
                    <a href="colecao.php?<?php echo htmlspecialchars(http_build_query($queryNext)); ?>" class="pagination-link px-3 focus-gold">
                        <i class="ph ph-caret-right"></i>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- Modal removido em favor da página produto.php -->

    </main>

    <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp_number); ?>?text=<?php echo rawurlencode('Olá! Vim pela galeria e gostaria de um orçamento de tapete.'); ?>"
       target="_blank"
       onclick="return gtag_report_conversion('https://wa.me/<?php echo htmlspecialchars($whatsapp_number); ?>?text=<?php echo rawurlencode('Olá! Vim pela galeria e gostaria de um orçamento de tapete.'); ?>');"
       class="fixed bottom-6 right-6 z-50 sm:hidden bg-green-600 text-white w-14 h-14 rounded-full shadow-xl flex items-center justify-center hover:bg-green-700 transition-colors"
       aria-label="Falar no WhatsApp">
        <i class="ph-fill ph-whatsapp-logo text-2xl"></i>
    </a>

    <!-- FOOTER -->
    <footer class="bg-brand-950 text-gray-400 py-20 border-t border-brand-900" role="contentinfo">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-16 text-center md:text-left">
            
<div class="flex flex-col items-center">
    <img src="<?php echo htmlspecialchars(assetUrl('images/logoo.webp')); ?>" 
         alt="Logo Antiquário Vigente" 
         class="h-[50px] w-auto mb-4"
         width="150"
         height="50"
         loading="lazy">
    <p class="text-sm font-light text-gray-500 max-w-sm mx-auto leading-relaxed text-center">
        A preservação do luxo histórico através da seleção implacável. Negociamos heranças, não apenas mobiliário.
    </p>
</div>

            <div class="flex flex-col items-center md:items-start">
                <h4 class="text-white font-bold uppercase tracking-[0.3em] text-[9px] mb-6">Suporte a Colecionadores</h4>
                <p class="text-sm font-light mb-2">Brasília DF — Asa Norte</p>
                <p class="text-sm font-light mb-2">Seg - Sáb: 9h às 17h</p>
                <p class="text-sm text-gold font-light mb-2">
                    <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp_number); ?>" target="_blank" 
                       onclick="return gtag_report_conversion('https://wa.me/<?php echo htmlspecialchars($whatsapp_number); ?>');"
                       class="hover:text-white transition-colors">(61) 9601-1812</a>
                </p>
               
                <a href="#contato" class="text-gold hover:text-white transition-colors text-xs uppercase tracking-[0.1em] font-bold">
                    Faça uma visita
                </a>
            </div>

            <div class="flex flex-col items-center md:items-start">
                <h4 class="text-white font-bold uppercase tracking-[0.3em] text-[9px] mb-6">Canais Vigente</h4>
                <div class="flex gap-4">
                    <a href="https://www.instagram.com/antiquario_vigente" target="_blank" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center text-gray-400 hover:text-gold hover:border-gold transition-colors">
                        <i class="ph ph-instagram-logo text-xl"></i>
                    </a>
                    <a href="mailto:antiguariovigente@gmail.com" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center text-gray-400 hover:text-gold hover:border-gold transition-colors">
                        <i class="ph ph-envelope-simple text-xl"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-brand-900/50 text-center">
            <p class="text-xs text-gray-500">© <?php echo date('Y'); ?> Antiquário Vigente. Todos os direitos reservados.</p>
            <p class="text-xs text-gray-500 mt-1">CNPJ: 60.785.993/0001-86 | <a href="politica-privacidade.php" class="hover:text-gold transition-colors">Política de Privacidade</a></p>
        </div>
    </footer>

    <script type="application/ld+json">
<?php
$itemList = [];
foreach ($produtos_paginados as $idx => $produto) {
    $itemList[] = [
        "@type" => "ListItem",
        "position" => $idx + 1,
        "item" => [
            "@type" => "Product",
            "name" => $produto['nome'],
            "category" => $produto['categoria'],
            "description" => $produto['descricao']
        ]
    ];
}
echo json_encode([
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => "Organization",
            "name" => $site_name,
            "url" => $base_url
        ],
        [
            "@type" => "ItemList",
            "name" => "Coleção de Tapetes Indy",
            "numberOfItems" => count($itemList),
            "itemListElement" => $itemList
        ]
    ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
    </script>

    <script>
        const WA_NUMBER = "<?php echo $whatsapp_number; ?>";
        const produtos = <?php echo json_encode($produtos_paginados); ?>;
        const IMG_VERSION = "<?php echo $IMG_VERSION; ?>";
        
        // Carrosséis individuais por produto
        const carousels = {};
        
        // Inicializar carrosséis
        produtos.forEach(p => {
            if (p.imagens_card && p.imagens_card.length > 1) {
                carousels[p.id] = {
                    current: 0,
                    total: p.imagens_card.length
                };
            }
        });
        
        function moveCarousel(produtoId, direction) {
            if (!carousels[produtoId]) return;
            
            const carousel = carousels[produtoId];
            carousel.current += direction;
            
            if (carousel.current < 0) carousel.current = carousel.total - 1;
            if (carousel.current >= carousel.total) carousel.current = 0;
            
            updateCarousel(produtoId);
        }
        
        function goToSlide(produtoId, index) {
            if (!carousels[produtoId]) return;
            carousels[produtoId].current = index;
            updateCarousel(produtoId);
        }
        
        function updateCarousel(produtoId) {
            const track = document.getElementById('track-' + produtoId);
            const dots = document.querySelectorAll('#carousel-' + produtoId + ' .carousel-dot');
            const carousel = carousels[produtoId];
            
            if (track) {
                track.style.transform = `translateX(-${carousel.current * 100}%)`;
            }
            
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === carousel.current);
            });
        }
        
        // Modal Carousel
        let modalCarousel = { current: 0, total: 0, imagens: [] };
        
        function openModal(id) {
            const produto = produtos.find(p => p.id == id);
            if (!produto) return;
            
            document.getElementById('modal-nome').textContent = produto.nome;
            document.getElementById('modal-categoria').textContent = produto.categoria;
            document.getElementById('modal-descricao').textContent = produto.descricao;
            document.getElementById('modal-dimensoes').textContent = produto.dimensoes;
            document.getElementById('modal-material').textContent = produto.material;
            document.getElementById('modal-cor').textContent = produto.cor || 'Sob consulta';
            // Badge de disponibilidade no modal
            const dispBadge = document.getElementById('modal-disponibilidade');
            dispBadge.textContent = produto.estado;
            dispBadge.className = 'text-[10px] uppercase tracking-widest text-white px-2 py-1 ' + 
                (produto.disponibilidade === 'disponivel' ? 'bg-green-500' : 
                 produto.disponibilidade === 'reservado' ? 'bg-yellow-500' : 'bg-red-500');
            
            // Configurar carrossel do modal
            const modalTrack = document.getElementById('modal-track');
            const modalDots = document.getElementById('modal-dots');
            
            modalTrack.innerHTML = '';
            modalDots.innerHTML = '';
            
            if (produto.imagens && produto.imagens.length > 0) {
                modalCarousel.imagens = produto.imagens;
                modalCarousel.total = produto.imagens.length;
                modalCarousel.current = 0;
                
                produto.imagens.forEach((img, index) => {
                    const slide = document.createElement('div');
                    slide.className = 'carousel-slide h-full';
                    // Sempre usa a URL base e adiciona versão atual para evitar cache
                    const imgBase = img.includes('?') ? img.split('?')[0] : img;
                    const freshUrl = `${imgBase}?v=${IMG_VERSION}&t=${Date.now()}`;
                    slide.innerHTML = `<img src="${freshUrl}" alt="${produto.nome}" class="w-full h-full object-cover" loading="eager" onerror="this.src='${imgBase}?v=' + Date.now()">`;
                    modalTrack.appendChild(slide);
                    
                    const dot = document.createElement('span');
                    dot.className = 'carousel-dot ' + (index === 0 ? 'active' : '');
                    dot.onclick = () => goToModalSlide(index);
                    modalDots.appendChild(dot);
                });
                
                updateModalCarousel();
            } else {
                modalTrack.innerHTML = '<div class="flex items-center justify-center h-full"><i class="ph ph-image text-8xl text-gray-300"></i></div>';
            }
            
            const msg = `Olá! Tenho interesse na peça *${produto.nome}*.\n\nGostaria de verificar a disponibilidade e mais informações sobre:\n- Material: ${produto.material}\n- Dimensões: ${produto.dimensoes}\n- Cor: ${produto.cor || 'Sob consulta'}\n\nAguardo retorno!`;
            document.getElementById('modal-whatsapp').href = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(msg)}`;
            
            document.getElementById('modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function moveModalCarousel(direction) {
            modalCarousel.current += direction;
            if (modalCarousel.current < 0) modalCarousel.current = modalCarousel.total - 1;
            if (modalCarousel.current >= modalCarousel.total) modalCarousel.current = 0;
            updateModalCarousel();
        }
        
        function goToModalSlide(index) {
            modalCarousel.current = index;
            updateModalCarousel();
        }
        
        function updateModalCarousel() {
            const track = document.getElementById('modal-track');
            const dots = document.querySelectorAll('#modal-dots .carousel-dot');
            
            track.style.transform = `translateX(-${modalCarousel.current * 100}%)`;
            
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === modalCarousel.current);
            });
        }
        
        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
            document.body.style.overflow = '';
        }
        
        function goToForm(context) {
            window.location.href = 'index.php#contato';
        }

        function initCardReveal() {
            const cards = document.querySelectorAll('[data-reveal]');
            if (!cards.length) return;

            if (!('IntersectionObserver' in window)) {
                cards.forEach(card => card.classList.add('revealed'));
                return;
            }

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('revealed');
                    obs.unobserve(entry.target);
                });
            }, { threshold: 0.14 });

            cards.forEach(card => observer.observe(card));
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            initCardReveal();
        });
    </script>

</body>
</html>
