<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$produtos_carrossel = [];
try {
    $pdo = conectarBD();
    $stmt = $pdo->query("SELECT id, nome_produto, categoria, imagem_principal FROM produtos_colecao WHERE status = 1 ORDER BY data_adicao DESC LIMIT 10");
    $produtos_db = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($produtos_db as $p) {
        $imagem = !empty($p['imagem_principal']) ? ltrim($p['imagem_principal'], '/') . '?v=' . time() : '';
        $produtos_carrossel[] = [
            'id' => $p['id'],
            'nome' => $p['nome_produto'],
            'categoria' => $p['categoria'] ?? 'Tapete Personalizado',
            'epocaNome' => 'Artesanal',
            'origem' => 'Indy, DF',
            'escassez' => 'Exclusivo',
            'imagem' => $imagem
        ];
    }
} catch (Exception $e) {
    // Silencioso
}
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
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
    
    <!-- SEO Aprimorado -->
    <title>Indy Tufting Gun | Tapetes Artesanais Personalizados no DF</title>
    <meta name="description" content="A Indy cria tapetes 100% artesanais e personalizados com tufting gun no Distrito Federal. Logos, pets, geek, retrô — transformamos qualquer ideia em um tapete felpudo e exclusivo.">
    <meta name="keywords" content="tapetes personalizados, tufting gun, tapete geek, tapete logo, tapeçaria df, tapetes brasília, tapete retrô, tapetes sob encomenda">
    <meta name="author" content="Indy">
    <meta name="theme-color" content="#F4EED7">
    <meta property="og:title" content="Indy Tufting Gun | Tapetes que Contam a Sua História">
    <meta property="og:description" content="Cada tapete é uma obra de arte feita à mão. Peça o seu tapete personalizado agora — entregamos em todo o Brasil.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="images/logoo.webp">
    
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
    
    <!-- Preload apenas do Hero LCP -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Rye&display=swap" as="style">
    <link rel="preload" href="images/Banner_hero_pc1.webp" as="image" type="image/webp" media="(min-width: 768px)" fetchpriority="high">
    <link rel="preload" href="images/Banner_hero_mobile.webp" as="image" type="image/webp" media="(max-width: 767px)" fetchpriority="high">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Rye&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

    <!-- Tailwind Config -->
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
        /* Base e Navegação */
        .glass-nav {
            background-color: #F4EED7;
            border-bottom: 2px solid #221F20;
        }
        .hero-vignette {
            background: radial-gradient(circle at center, rgba(0, 0, 0, 0) 46%, rgba(10, 10, 10, 0.45) 100%);
        }
        .curation-seal {
            border: 2px solid #221F20;
            background: #D32F2F;
            color: #F4EED7;
            box-shadow: 2px 2px 0px #221F20;
        }
        .text-shadow { text-shadow: 4px 4px 0px #221F20; }
        .text-shadow-sm { text-shadow: 2px 2px 0px #221F20; }

        /* Estética AAA */
        .london-title { letter-spacing: 0.03em; }
        .london-pattern {
            background-color: #F4EED7;
            background-image: radial-gradient(#D2C19E 20%, transparent 20%);
            background-size: 10px 10px;
        }
        
        /* Botões de Alta Conversão */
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
        .focus-accent:focus-visible {
            outline: 2px solid rgba(211, 47, 47, 0.85);
            outline-offset: 2px;
        }

        .whatsapp-cta {
            background: #F4EED7;
            color: #D32F2F;
            border: 2px solid #221F20;
            box-shadow: 4px 4px 0px #221F20;
            transition: all 0.3s ease;
        }
        .whatsapp-cta:hover {
            background: #D32F2F;
            color: #F4EED7;
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px #221F20;
        }

        /* Carrossel Infinito */
        .carousel-wrapper { width: 100%; overflow: hidden; position: relative; }
        .carousel-track {
            display: flex; gap: 2rem; width: max-content;
            will-change: transform;
        }
        .carousel-item { flex-shrink: 0; width: 320px; pointer-events: none; }
        .carousel-item * { pointer-events: none; }

        /* Timeline - Como Pedir */
        .timeline-section { background: #F4EED7; }
        .timeline-container { position: relative; max-width: 1000px; margin: 0 auto; }
        .timeline-line {
            position: absolute; left: 50%; top: 0; bottom: 0;
            width: 4px; background: #221F20;
            transform: translateX(-50%);
        }
        .timeline-item {
            position: relative; width: 50%; padding: 2rem 3rem;
            opacity: 0; transform: translateY(30px);
            transition: all 0.6s ease-out;
        }
        .timeline-item.visible {
            opacity: 1; transform: translateY(0);
        }
        .timeline-item:nth-child(odd) { left: 0; text-align: right; padding-right: 4rem; }
        .timeline-item:nth-child(even) { left: 50%; text-align: left; padding-left: 4rem; }
        .timeline-item:nth-child(odd) .timeline-number,
        .timeline-item:nth-child(even) .timeline-number {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 48px; height: 48px;
            background: #D32F2F; color: #F4EED7;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-family: 'Rye', serif; font-size: 1.25rem; font-weight: 600;
            border: 4px solid #221F20; z-index: 10;
            transition: all 0.3s ease;
        }
        .timeline-item:nth-child(odd) .timeline-number { right: -24px; }
        .timeline-item:nth-child(even) .timeline-number { left: -24px; }
        .timeline-item:nth-child(odd) .timeline-number.pulse,
        .timeline-item:nth-child(even) .timeline-number.pulse {
            animation: numberPulse 1s ease-out;
        }
        @keyframes numberPulse {
            0%, 100% { transform: translateY(-50%) scale(1); box-shadow: 0 0 0 0 rgba(211, 47, 47, 0.7); }
            50% { transform: translateY(-50%) scale(1.15); box-shadow: 0 0 0 15px rgba(211, 47, 47, 0); }
        }
        .timeline-content {
            background: #F4EED7; padding: 1.5rem; border: 2px solid #221F20;
            box-shadow: 6px 6px 0px #221F20;
        }
        .timeline-content h3 {
            font-family: 'Rye', serif; color: #D32F2F;
            font-size: 1.125rem; margin-bottom: 0.5rem;
        }
        .timeline-content p {
            color: #221F20; font-size: 0.875rem; font-weight: bold; line-height: 1.6;
        }
        /* Mobile: alinhado à esquerda */
        @media (max-width: 768px) {
            .timeline-line { left: 24px; }
            .timeline-item { width: 100%; left: 0 !important; padding-left: 5rem !important; padding-right: 1rem !important; text-align: left !important; }
            .timeline-item:nth-child(odd) .timeline-number,
            .timeline-item:nth-child(even) .timeline-number {
                left: 24px; right: auto;
                transform: translate(-50%, -50%);
            }
            @keyframes numberPulse {
                0%, 100% { transform: translate(-50%, -50%) scale(1); box-shadow: 0 0 0 0 rgba(211, 47, 47, 0.7); }
                50% { transform: translate(-50%, -50%) scale(1.15); box-shadow: 0 0 0 15px rgba(211, 47, 47, 0); }
            }
        }

        /* Utilitários */
        .fade-in { animation: fadeIn 0.3s ease-out forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .catalog-cta { animation: pulse-btn 3s ease-in-out infinite; }
        .catalog-cta-dominant {
            border: 2px solid #221F20;
            box-shadow: 6px 6px 0px #221F20;
        }
        .catalog-cta-dominant:hover {
            box-shadow: 2px 2px 0px #221F20; transform: translate(4px, 4px);
        }
        @keyframes pulse-btn {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        .reveal-up {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }
        .reveal-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .service-card {
            transition: transform 0.4s ease, box-shadow 0.4s ease, border-color 0.4s ease;
        }
        .service-card:hover {
            transform: translate(-4px, -4px);
            box-shadow: 8px 8px 0px #221F20;
        }

        /* Polimento mobile-first */
        @media (max-width: 640px) {
            .fade-in { animation: none !important; opacity: 1 !important; transform: none !important; }
            .reveal-up { opacity: 1 !important; transform: none !important; transition: none !important; }
            .hero-mobile-pad { padding-top: 5.5rem; padding-bottom: 2rem; }
            .hero-mobile-title { font-size: 2.25rem; line-height: 1.1; letter-spacing: 0.01em; }
            .hero-mobile-subtitle { font-size: 0.98rem; line-height: 1.55; }
            .hero-mobile-actions { width: 100%; gap: 0.85rem; }
            .hero-mobile-actions > a, .hero-mobile-actions > button { width: 100%; justify-content: center; min-height: 52px; padding-top: 0.95rem; padding-bottom: 0.95rem; }
            .section-mobile-tight { padding-top: 5rem; padding-bottom: 5rem; }
            .section-mobile-title { font-size: 2rem; line-height: 1.2; }
            .mobile-stack-gap { gap: 2.5rem; }
        }
    </style>
</head>
<body class="font-sans text-brand-900 bg-brand-50 antialiased selection:bg-accent selection:text-brand-50">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-accent focus:text-brand-50 focus:px-4 focus:py-2 focus:rounded text-xs font-bold uppercase tracking-wider">
        Pular para conteúdo principal
    </a>
    <a href="#formulario-contato" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-accent focus:text-brand-50 focus:px-4 focus:py-2 focus:rounded text-xs font-bold uppercase tracking-wider" style="margin-left: 220px;">
        Pular para formulário
    </a>

    <div class="fixed top-0 left-0 w-full h-1 bg-accent z-50" aria-hidden="true"></div>

    <!-- NAVBAR FIXA -->
    <nav class="fixed w-full z-40 glass-nav transition-all duration-300 top-1 border-b border-brand-800/50" role="navigation" aria-label="Navegação principal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="index.php" class="flex-shrink-0 flex items-center cursor-pointer" aria-label="Voltar para início">
                    <img src="images/logoo.webp" alt="Logo Indy" class="h-[50px] sm:h-[50px] w-auto" width="150" height="50" fetchpriority="high">
                </a>
                
                <div class="hidden sm:flex items-center gap-8">
                    <a href="index.php" class="nav-link text-[12px] font-bold uppercase tracking-[0.1em] text-accent hover:text-brand-900 transition-colors">Início</a>
                    <a href="colecao.php" class="nav-link text-[12px] font-bold uppercase tracking-[0.1em] text-brand-900 hover:text-accent transition-colors">Coleção</a>
                    <button onclick="goToForm('falar com a curadoria')" class="flex items-center gap-2 text-[10px] uppercase tracking-[0.1em] font-bold px-6 py-3 luxury-cta rounded-sm">
                        <i class="ph-fill ph-whatsapp-logo text-lg"></i>
                        <span>Fazer Orçamento (DF)</span>
                    </button>
                </div>
                
                <div class="sm:hidden flex items-center gap-4">
                    <a href="colecao.php" class="text-brand-900 text-[10px] font-bold uppercase tracking-[0.1em]">Coleção</a>
                    <button onclick="goToForm('Falar com a curadoria')" class="p-2 text-brand-900 luxury-cta rounded-sm">
                        <i class="ph-fill ph-whatsapp-logo text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div id="view-home" class="block">
        
        <!-- HERO SECTION -->
        <header id="main-content" class="relative h-screen flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img src="images/Banner_hero_mobile.webp" alt="Fundo tapetes" class="w-full h-full object-cover block md:hidden" width="768" height="1200" fetchpriority="high" decoding="async" loading="eager">
                <img src="images/Banner_hero_pc1.webp" alt="Fundo tapetes" class="w-full h-full object-cover hidden md:block" width="1920" height="1080" fetchpriority="high" decoding="async" loading="eager">
                <div class="absolute inset-0 bg-gradient-to-b from-brand-950/100 via-brand-900/60 to-brand-950/15"></div>
                <div class="absolute inset-0 hero-vignette"></div>
            </div>

            <div class="relative z-10 text-center px-4 max-w-5xl mx-auto mt-16 hero-mobile-pad">
                <span class="inline-flex items-center gap-2 curation-seal text-brand-50 text-[12px] uppercase tracking-[0.1em] font-bold px-4 py-2 mb-6 fade-in" style="animation-delay: 0.02s; opacity: 0;">
                    <i class="ph-fill ph-seal-check"></i> Feito à mão, fio a fio • Arte têxtil do DF
                </span>
                <h1 class="font-retro text-5xl sm:text-6xl md:text-8xl text-brand-50 font-semibold mb-8 text-shadow leading-tight london-title hero-mobile-title fade-in" style="animation-delay: 0.15s; opacity: 0;">
                    O Seu Tapete.<br>Do Jeito que Você Imaginou.
                </h1>
                <p class="mt-6 text-lg md:text-xl text-brand-50 font-bold max-w-2xl mx-auto mb-12 text-shadow-sm hero-mobile-subtitle fade-in" style="animation-delay: 0.25s; opacity: 0;">
                    Criamos tapetes artesanais 100% personalizados com tufting gun — sua logo, seu pet, seu personagem favorito. Feitos à mão, com amor, no DF.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center hero-mobile-actions fade-in" style="animation-delay: 0.35s; opacity: 0;">
                    <a href="colecao.php" class="whatsapp-cta focus-accent px-10 py-5 uppercase tracking-[0.1em] text-xs font-bold flex items-center justify-center gap-3">
                        <i class="ph-fill ph-book-open-text text-lg"></i> Ver Tapetes
                    </a>
                    <button onclick="goToForm('Falar com a curadoria')" class="luxury-cta focus-accent px-10 py-5 uppercase tracking-[0.1em] text-xs font-bold flex items-center justify-center gap-3">
                        <i class="ph-fill ph-whatsapp-logo text-lg"></i> Pedir Orçamento pelo WhatsApp
                    </button>
                </div>
                <p class="mt-6 text-[11px] uppercase tracking-[0.1em] text-brand-50 font-bold fade-in text-shadow-sm" style="animation-delay: 0.45s; opacity: 0;">
                    Produção sob encomenda — cada tapete é único e exclusivo.
                </p>
            </div>
        </header>

        <!-- FAIXA DE AUTORIDADE -->
        <section class="bg-brand-900 border-b-4 border-brand-950 text-brand-50 py-16 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-brand-950/50 border-4 border-brand-950 p-6 bg-brand-900 shadow-[8px_8px_0px_#111010]">
                    <div class="flex flex-col items-center">
                        <span class="text-3xl md:text-4xl font-retro text-accent mb-2">+200</span>
                        <span class="text-[10px] uppercase tracking-[0.1em] font-bold">Tapetes Entregues</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="text-3xl md:text-4xl font-retro text-accent mb-2">100%</span>
                        <span class="text-[10px] uppercase tracking-[0.1em] font-bold">Feito à Mão</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="text-3xl md:text-4xl font-retro text-accent mb-2">DF</span>
                        <span class="text-[10px] uppercase tracking-[0.1em] font-bold">Brasília</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <i class="ph-fill ph-truck text-3xl md:text-4xl text-accent mb-2"></i>
                        <span class="text-[10px] uppercase tracking-[0.1em] font-bold">Entrega em Todo o Brasil</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- STORYTELLING -->
        <section class="py-32 bg-brand-50 relative overflow-hidden reveal-up section-mobile-tight" data-reveal>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center gap-16 mobile-stack-gap">
                <div class="md:w-1/2 relative">
                    <div class="absolute inset-0 bg-accent translate-x-4 translate-y-4 border-2 border-brand-900"></div>
                    <picture class="relative z-10 block w-full h-[400px] md:h-[500px] border-2 border-brand-900">
                        <img src="images/logoo.webp" alt="Processo de Tufting" class="w-full h-full object-contain bg-brand-100" width="600" height="600" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="md:w-1/2">
                    <span class="text-[12px] uppercase tracking-[0.1em] text-accent font-bold mb-4 block">Nossa Essência</span>
                    <h2 class="font-retro text-4xl md:text-5xl text-brand-900 mb-8 london-title leading-tight section-mobile-title">A gente não faz tapete.<br>A gente faz a sua história virar arte.</h2>
                    <div class="space-y-6 text-brand-900 font-bold text-sm md:text-base leading-relaxed">
                        <p>Na Indy, cada tapete começa com uma ideia sua. Pode ser a logo da sua empresa, o rosto do seu pet, um personagem que você ama ou um design que só existe na sua cabeça. A gente transforma em realidade — fio a fio, ponto a ponto.</p>
                        <p>Usamos a técnica de tufting gun para criar tapetes felpudos, resistentes e cheios de personalidade. O resultado é uma peça artesanal que não existe em nenhuma loja — porque foi feita especialmente para você.</p>
                        <p>Seja para decorar seu espaço, presentear alguém especial ou fortalecer a identidade da sua marca — um tapete Indy é muito mais do que decoração. É uma declaração.</p>
                    </div>
                    <a href="colecao.php" class="mt-10 pb-2 border-b-2 border-accent text-brand-900 font-bold uppercase text-[12px] tracking-[0.1em] hover:text-accent transition-colors inline-block">
                        Ver a Coleção
                    </a>
                </div>
            </div>
        </section>

        <!-- CARROSSEL DE DESTAQUES (BANCO DE DADOS) -->
        <section class="py-32 bg-brand-100 border-y-4 border-brand-900 overflow-hidden reveal-up section-mobile-tight london-pattern" data-reveal>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
                <div class="text-center">
                    <span class="text-[12px] uppercase tracking-[0.1em] text-brand-50 bg-brand-900 border-2 border-brand-900 px-4 py-1 font-bold">Inspirações</span>
                    <h2 class="font-retro text-4xl md:text-5xl text-brand-900 mt-6 london-title section-mobile-title" style="text-shadow: 2px 2px 0px #F4EED7;">Tapetes que já saíram daqui</h2>
                </div>
            </div>

            <div class="carousel-wrapper relative">
                <div class="carousel-track" id="home-carousel-track">
                    <!-- Preenchido via PHP/JS do banco de dados -->
                </div>
            </div>

            <div class="text-center mt-16">
                <a href="colecao.php" class="catalog-cta catalog-cta-dominant focus-accent inline-flex items-center gap-3 bg-accent text-brand-50 px-14 py-6 uppercase tracking-[0.1em] text-xs font-bold hover:bg-accent-dark transition-all">
                    Ver Coleção Completa <i class="ph-bold ph-arrow-right text-lg"></i>
                </a>
                <p class="mt-4 text-[11px] uppercase tracking-[0.1em] text-brand-900 font-bold">
                    Cada tapete é único. O seu será criado do zero, só para você.
                </p>
            </div>
        </section>

        <!-- COMO PEDIR - TIMELINE -->
        <section class="timeline-section py-28 relative overflow-hidden reveal-up section-mobile-tight" data-reveal>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="text-accent text-[12px] font-bold uppercase tracking-[0.1em] block mb-4">Como Funciona</span>
                    <h2 class="font-retro text-4xl md:text-5xl text-brand-900 london-title mb-4 section-mobile-title">Da ideia ao tapete: simples assim.</h2>
                    <p class="text-brand-900 font-bold text-lg">Processo 100% artesanal e transparente.</p>
                </div>

                <div class="timeline-container">
                    <div class="timeline-line"></div>

                    <div class="timeline-item" data-step="1">
                        <div class="timeline-number">1</div>
                        <div class="timeline-content">
                            <h3>Entre em contato</h3>
                            <p>Manda uma mensagem no WhatsApp com a sua ideia — pode ser uma foto, referência ou só uma descrição.</p>
                        </div>
                    </div>
                    <div class="timeline-item" data-step="2">
                        <div class="timeline-number">2</div>
                        <div class="timeline-content">
                            <h3>Alinhamos o projeto</h3>
                            <p>A equipe Indy bate um papo, entende o que você quer e apresenta o orçamento sem compromisso.</p>
                        </div>
                    </div>
                    <div class="timeline-item" data-step="3">
                        <div class="timeline-number">3</div>
                        <div class="timeline-content">
                            <h3>A gente cria</h3>
                            <p>Com sua aprovação, começamos a produção artesanal do seu tapete — cada ponto feito à mão, com cuidado.</p>
                        </div>
                    </div>
                    <div class="timeline-item" data-step="4">
                        <div class="timeline-number">4</div>
                        <div class="timeline-content">
                            <h3>Receba em casa</h3>
                            <p>Embalamos com segurança e enviamos para qualquer lugar do Brasil. É só abrir e se apaixonar.</p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-20">
                    <button onclick="goToForm('Falar com a curadoria')" class="luxury-cta inline-flex items-center gap-3 px-14 py-6 uppercase tracking-[0.1em] text-xs font-bold">
                        <i class="ph-fill ph-whatsapp-logo text-lg"></i> Quero o Meu Tapete Personalizado
                    </button>
                </div>
            </div>
        </section>

        <!-- SERVIÇOS -->
        <section class="py-28 bg-brand-900 border-y-4 border-brand-950 relative overflow-hidden reveal-up section-mobile-tight" data-reveal>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-16">
                    <span class="text-accent text-[12px] font-bold uppercase tracking-[0.1em] block mb-4">O que a Indy faz</span>
                    <h2 class="font-retro text-4xl md:text-5xl text-brand-50 london-title section-mobile-title" style="text-shadow: 4px 4px 0px #111010;">Tapetes para Todo Tipo de Ideia</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="group service-card bg-brand-50 border-4 border-brand-950 p-10 transition-all duration-500 relative overflow-hidden shadow-[8px_8px_0px_#111010]">
                        <div class="w-14 h-14 border-2 border-brand-900 bg-accent flex items-center justify-center mb-8">
                            <i class="ph-fill ph-palette text-2xl text-white"></i>
                        </div>
                        <h3 class="font-retro text-2xl text-brand-900 mb-4">Tapetes Personalizados</h3>
                        <p class="text-brand-900 font-bold text-sm leading-relaxed">Logos, pets, personagens, times, frases — se você imaginou, a gente faz. Cada tapete é criado do zero exclusivamente para você.</p>
                    </div>

                    <div class="group service-card bg-brand-50 border-4 border-brand-950 p-10 transition-all duration-500 relative overflow-hidden shadow-[8px_8px_0px_#111010]">
                        <div class="w-14 h-14 border-2 border-brand-900 bg-accent flex items-center justify-center mb-8">
                            <i class="ph-fill ph-gift text-2xl text-white"></i>
                        </div>
                        <h3 class="font-retro text-2xl text-brand-900 mb-4">Presentes Memoráveis</h3>
                        <p class="text-brand-900 font-bold text-sm leading-relaxed">Quer presentear alguém de forma única e especial? Um tapete personalizado é o presente que ninguém esquece.</p>
                    </div>

                    <div class="group service-card bg-brand-50 border-4 border-brand-950 p-10 transition-all duration-500 relative overflow-hidden shadow-[8px_8px_0px_#111010]">
                        <div class="w-14 h-14 border-2 border-brand-900 bg-accent flex items-center justify-center mb-8">
                            <i class="ph-fill ph-buildings text-2xl text-white"></i>
                        </div>
                        <h3 class="font-retro text-2xl text-brand-900 mb-4">Identidade para Empresas</h3>
                        <p class="text-brand-900 font-bold text-sm leading-relaxed">Coloque a logo da sua empresa em um tapete exclusivo. Perfeito para escritórios, lojas, recepções e eventos.</p>
                    </div>
                </div>

                <div class="text-center mt-14">
                    <button onclick="goToForm('Falar com a curadoria')" class="luxury-cta px-10 py-5 uppercase tracking-[0.1em] text-xs font-bold inline-flex items-center gap-3">
                        <i class="ph-fill ph-whatsapp-logo text-lg"></i> Fazer Orçamento Agora
                    </button>
                </div>
            </div>
        </section>
    </div>

    <!-- VISITA -->
    <section class="py-28 bg-brand-50 relative overflow-hidden reveal-up section-mobile-tight london-pattern" data-reveal>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <span class="text-accent text-[12px] font-bold uppercase tracking-[0.1em] block mb-4">Vem Nos Visitar</span>
                <h2 class="font-retro text-4xl md:text-5xl text-brand-900 london-title section-mobile-title">Conheça o Ateliê Indy</h2>
                <p class="text-brand-900 font-bold mt-6 max-w-2xl mx-auto text-sm md:text-base">Nosso ateliê fica em <strong class="text-accent">Brasília — DF</strong>. Venha ver de perto como os tapetes são criados, tocar a textura e se inspirar para o seu projeto.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
                <div class="bg-brand-100 border-4 border-brand-900 p-2 relative group shadow-[8px_8px_0px_#221F20]">
                    <div class="aspect-[9/16] md:aspect-video w-full relative bg-brand-900 border-2 border-brand-900">
                        <video class="absolute inset-0 w-full h-full object-contain" autoplay loop muted playsinline>
                            <source src="videos/visita.webm" type="video/webm">
                            <source src="videos/visita.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="bg-brand-100 border-4 border-brand-900 p-2 relative group shadow-[8px_8px_0px_#221F20]">
                    <div class="aspect-video w-full relative bg-brand-50 flex items-center justify-center border-2 border-brand-900">
                        <iframe class="absolute inset-0 w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d950!2d-47.7686221!3d-15.9018262!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x935a21507c8cda3d%3A0x6456afc1b11f6379!2sIndy!5e1!3m2!1spt-BR!2sbr!4v1715000000000!5m2!1spt-BR!2sbr" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-6 mt-14">
                <button onclick="goToForm('Entrega')" class="whatsapp-cta px-10 py-5 uppercase tracking-[0.1em] text-[10px] font-bold inline-flex items-center justify-center gap-3 focus-accent w-full sm:w-auto transition-all">
                    <i class="ph-fill ph-whatsapp-logo text-lg"></i> Agendar Visita pelo WhatsApp
                </button>
                <a href="https://www.google.com/maps/place/Indy/@-15.9018262,-47.7712024,950m/data=!3m2!1e3!4b1!4m6!3m5!1s0x935a21507c8cda3d:0x6456afc1b11f6379!8m2!3d-15.9018262!4d-47.7686221!16s%2Fg%2F11x_rqh9v9?entry=ttu&g_ep=EgoyMDI2MDUyMC4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="luxury-cta px-10 py-5 uppercase tracking-[0.1em] text-[10px] font-bold inline-flex items-center justify-center gap-3 focus-accent w-full sm:w-auto transition-all">
                    <i class="ph-fill ph-star text-lg"></i> Avaliar no Google Maps
                </a>
            </div>
        </div>
    </section>

    <!-- CONTATO / FORMULÁRIO -->
    <section class="py-32 bg-brand-900 border-t-4 border-brand-950 reveal-up section-mobile-tight" id="contato" data-reveal>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row gap-12 items-center">
            <div class="md:w-1/2 text-white">
                <span class="text-accent text-[12px] font-bold uppercase tracking-[0.1em] block mb-4 border-2 border-accent inline-block px-3 py-1">Orçamento Sem Compromisso</span>
                <h2 class="font-retro text-4xl md:text-5xl mb-6 london-title text-brand-50" style="text-shadow: 4px 4px 0px #111010;">Conta pra gente a sua ideia</h2>
                <p class="text-brand-100 font-bold text-sm md:text-base leading-relaxed mb-6">
                    Preencha o formulário e a gente entra em contato pelo WhatsApp para alinhar todos os detalhes do seu tapete. Rápido, fácil e sem enrolação.
                </p>
                <div class="flex items-center gap-4 text-accent mb-4">
                    <i class="ph-bold ph-check text-xl"></i>
                    <span class="text-sm font-bold text-brand-50">Orçamento gratuito e sem compromisso</span>
                </div>
                <div class="flex items-center gap-4 text-accent mb-4">
                    <i class="ph-bold ph-check text-xl"></i>
                    <span class="text-sm font-bold text-brand-50">Fotos do processo e aprovação antes da entrega</span>
                </div>
                <div class="flex items-center gap-4 text-accent">
                    <i class="ph-bold ph-check text-xl"></i>
                    <span class="text-sm font-bold text-brand-50">Envio seguro para todo o Brasil</span>
                </div>
            </div>

            <div class="md:w-1/2 w-full bg-brand-50 border-4 border-brand-950 p-8 md:p-12 shadow-[8px_8px_0px_#111010] relative">
                <form id="formulario-contato" onsubmit="submitWaForm(event)" class="space-y-6">
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.1em] text-brand-900 font-bold mb-2">Seu Nome</label>
                        <input type="text" id="nome" required class="w-full border-b-2 border-brand-900 py-2 focus:outline-none focus:border-accent bg-transparent text-brand-900 font-bold transition-colors">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.1em] text-brand-900 font-bold mb-2">Lugar no Distrito Federal (RA)</label>
                        <select id="lugar_df" required class="w-full border-b-2 border-brand-900 py-2 focus:outline-none focus:border-accent bg-transparent text-brand-900 font-bold transition-colors">
                            <option value="">Selecione sua região</option>
                            <option value="Plano Piloto">Plano Piloto</option>
                            <option value="Águas Claras">Águas Claras</option>
                            <option value="Taguatinga">Taguatinga</option>
                            <option value="Guará">Guará</option>
                            <option value="Ceilândia">Ceilândia</option>
                            <option value="Samambaia">Samambaia</option>
                            <option value="Sobradinho">Sobradinho</option>
                            <option value="Lago Sul / Lago Norte">Lago Sul / Lago Norte</option>
                            <option value="Sudoeste / Noroeste">Sudoeste / Noroeste</option>
                            <option value="Outra RA">Outra Região Administrativa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.1em] text-brand-900 font-bold mb-2">Tamanho do Tapete</label>
                        <select id="tamanho_tapete" required class="w-full border-b-2 border-brand-900 py-2 focus:outline-none focus:border-accent bg-transparent text-brand-900 font-bold transition-colors">
                            <option value="">Qual o tamanho desejado?</option>
                            <option value="P">P - Pequeno (Até 50cm)</option>
                            <option value="M">M - Médio (50cm a 100cm)</option>
                            <option value="G">G - Grande (Acima de 100cm)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.1em] text-brand-900 font-bold mb-2">Qual a sua ideia? (Personagem, Logo, etc)</label>
                        <textarea id="mensagem" rows="2" required class="w-full border-b-2 border-brand-900 py-2 focus:outline-none focus:border-accent bg-transparent text-brand-900 font-bold resize-none transition-colors"></textarea>
                    </div>

                    <button type="submit" class="w-full py-4 uppercase tracking-[0.1em] text-[12px] font-bold luxury-cta flex items-center justify-center gap-3 mt-4">
                        Enviar e Receber Orçamento <i class="ph-fill ph-paper-plane-right text-lg"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="bg-brand-900 border-y-4 border-brand-950 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-brand-50 text-xs uppercase tracking-[0.1em] font-bold text-center md:text-left">
                Respondemos em até 24h. Produção sob encomenda.
            </p>
            <button onclick="goToForm('Falar com a curadoria')" class="whatsapp-cta px-8 py-3 uppercase tracking-[0.1em] text-[10px] font-bold inline-flex items-center gap-2 focus-accent">
                <i class="ph-fill ph-whatsapp-logo text-base"></i> Falar com a Indy agora
            </button>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-brand-900 text-brand-50 py-20 border-t-4 border-brand-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-16 text-center md:text-left">
            <div class="flex flex-col items-center">
                <img src="images/logoo.webp" alt="Indy Tufting Gun" class="h-[50px] w-auto mb-4" loading="lazy" decoding="async">
                <p class="text-sm font-bold max-w-sm mx-auto leading-relaxed text-center">
                    Tapetes artesanais feitos à mão, ponto a ponto, com a sua identidade. Brasília — DF.
                </p>
            </div>

            <div class="flex flex-col items-center md:items-start">
                <h4 class="text-accent font-bold uppercase tracking-[0.1em] text-[14px] mb-6">Fale com a Indy</h4>
                <p class="text-sm font-bold mb-2">Brasília DF</p>
                <p class="text-sm font-bold mb-2">Seg - Sáb: 9h às 18h</p>
                <p class="text-sm text-accent font-bold mb-2">
                    <a href="https://wa.me/556196011812" target="_blank" onclick="return gtag_report_conversion('https://wa.me/556196011812');" class="hover:text-brand-50 transition-colors">(61) 9601-1812</a>
                </p>
                <a href="#contato" class="text-accent hover:text-brand-50 transition-colors text-xs uppercase tracking-[0.1em] font-bold">
                    Pedir Orçamento
                </a>
            </div>

            <div class="flex flex-col items-center md:items-start">
                <h4 class="text-accent font-bold uppercase tracking-[0.1em] text-[14px] mb-6">Redes Indy</h4>
                <div class="flex gap-4">
                    <a href="https://www.instagram.com/indy.tufting" target="_blank" class="w-10 h-10 rounded-full border-2 border-brand-50 flex items-center justify-center text-brand-50 hover:text-accent hover:border-accent transition-colors">
                        <i class="ph ph-instagram-logo text-xl"></i>
                    </a>
                    <a href="mailto:contato@indytufting.com.br" class="w-10 h-10 rounded-full border-2 border-brand-50 flex items-center justify-center text-brand-50 hover:text-accent hover:border-accent transition-colors">
                        <i class="ph ph-envelope-simple text-xl"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-brand-900/50 text-center">
            <p class="text-xs font-bold">© <?php echo date('Y'); ?> Indy Tufting Gun. Todos os direitos reservados.</p>
            <p class="text-xs mt-1"><a href="politica-privacidade.php" class="hover:text-accent transition-colors">Política de Privacidade</a></p>
        </div>
    </footer>

    <script src="https://unpkg.com/@phosphor-icons/web" defer></script>

    <script>
        const WA_NUMBER = "556196011812";
        const produtos = <?php echo json_encode($produtos_carrossel); ?>;

        function generateProductCardHTML(p) {
            return `
                <div class="group cursor-pointer bg-brand-50 border-2 border-brand-900 shadow-[6px_6px_0px_#221F20] hover:-translate-y-1 hover:-translate-x-1 hover:shadow-[8px_8px_0px_#221F20] transition-all duration-200 fade-in flex flex-col h-full relative" onclick="window.location.href='produto.php?id=' + ${p.id}">
                    <div class="absolute top-3 right-3 z-10 bg-accent text-brand-50 border-2 border-brand-900 px-2 py-1 text-[10px] uppercase tracking-[0.1em] font-bold shadow-sm">
                        ${p.escassez}
                    </div>
                    <div class="relative overflow-hidden aspect-[4/5] bg-brand-100 border-b-2 border-brand-900 london-pattern">
                        ${p.imagem 
                            ? `<img src="${p.imagem}" alt="${p.nome}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                               <div class="absolute inset-0 hidden items-center justify-center text-brand-200">
                                   <i class="ph-thin ph-yarn text-7xl"></i>
                               </div>`
                            : `<div class="absolute inset-0 flex items-center justify-center text-brand-200">
                                   <i class="ph-thin ph-yarn text-7xl group-hover:scale-110 transition-transform duration-700"></i>
                               </div>`
                        }
                        <div class="absolute inset-0 bg-brand-950/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center z-10">
                            <button class="luxury-cta px-6 py-3 uppercase tracking-[0.1em] text-[10px] font-bold flex items-center gap-2">
                                Ver Detalhes <i class="ph ph-magnifying-glass-plus text-lg"></i>
                            </button>
                        </div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col text-center bg-brand-50">
                        <span class="text-accent text-[10px] uppercase tracking-[0.2em] font-bold mb-2">${p.origem}</span>
                        <h3 class="font-retro text-xl mb-3 text-brand-900 group-hover:text-accent transition-colors flex-1">${p.nome}</h3>
                        <p class="text-accent font-bold text-sm border-t-2 border-brand-900 border-dotted pt-3 uppercase tracking-[0.1em]">Cotação Personalizada</p>
                    </div>
                </div>
            `;
        }

        let carouselState = { posX: 0, isVisible: false, track: null, frameId: null };

        function animateCarousel() {
            if (!carouselState.isVisible) {
                carouselState.frameId = requestAnimationFrame(animateCarousel);
                return;
            }
            const speed = window.innerWidth < 768 ? 1.5 : 1.0; 
            carouselState.posX -= speed;
            const halfWidth = carouselState.track.scrollWidth / 2;
            if (Math.abs(carouselState.posX) >= halfWidth) {
                carouselState.posX = 0;
            }
            carouselState.track.style.transform = `translate3d(${carouselState.posX}px, 0, 0)`;
            carouselState.frameId = requestAnimationFrame(animateCarousel);
        }

        function initHomeCarousel() {
            const track = document.getElementById('home-carousel-track');
            const wrapper = document.querySelector('.carousel-wrapper');
            if (!track || !wrapper) return;
            carouselState.track = track;

            if (produtos && produtos.length > 0) {
                let copies = [...produtos, ...produtos];
                if (produtos.length < 4) copies = [...copies, ...copies, ...copies];
                track.innerHTML = copies.map(p => `<div class="carousel-item">${generateProductCardHTML(p)}</div>`).join('');
            } else {
                track.innerHTML = '<p class="text-brand-900 font-bold text-center w-full py-10">Novas artes em breve...</p>';
            }

            const observer = new IntersectionObserver((entries) => {
                carouselState.isVisible = entries[0].isIntersecting;
            }, { threshold: 0.05 });
            observer.observe(wrapper);
            carouselState.frameId = requestAnimationFrame(animateCarousel);
        }

        function goToForm() {
            document.getElementById('contato').scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => document.getElementById('nome').focus(), 600);
        }

        function submitWaForm(e) {
            e.preventDefault();
            const name = document.getElementById('nome').value;
            const lugar = document.getElementById('lugar_df').value;
            const tamanho = document.getElementById('tamanho_tapete').value;
            const userMessage = document.getElementById('mensagem').value;
            const msg = `*Indy Tapetes - Pedido Personalizado* 🧶\n\n*Cliente:* ${name}\n*Região (DF):* ${lugar}\n*Tamanho:* ${tamanho}\n\n*Ideia da Arte:*\n"${userMessage}"`;
            if (typeof fbq !== 'undefined') { fbq('track', 'Contact'); }
            window.open(`https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(msg)}`, '_blank');
        }

        function initTimeline() {
            const items = document.querySelectorAll('.timeline-item');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        const number = entry.target.querySelector('.timeline-number');
                        if (number) {
                            number.classList.remove('pulse');
                            void number.offsetWidth;
                            number.classList.add('pulse');
                        }
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2, rootMargin: '0px 0px -50px 0px' });
            items.forEach(item => observer.observe(item));
        }

        function initSectionReveal() {
            const sections = document.querySelectorAll('[data-reveal]');
            if (!sections.length) return;
            if (!('IntersectionObserver' in window)) {
                sections.forEach(section => section.classList.add('visible'));
                return;
            }
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('visible');
                    const vid = entry.target.querySelector('video');
                    if (vid) vid.play().catch(() => {});
                    obs.unobserve(entry.target);
                });
            }, { threshold: 0.14, rootMargin: '0px 0px -40px 0px' });
            sections.forEach(section => observer.observe(section));
        }

        document.addEventListener('DOMContentLoaded', () => {
            initHomeCarousel();
            initTimeline();
            initSectionReveal();
        });
    </script>
</body>
</html>