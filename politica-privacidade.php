<?php
require_once 'includes/config.php';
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
      return false;
    }
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Política de Privacidade | <?php echo htmlspecialchars($site_tagline); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Política de Privacidade do Antiquário Vigente. Saiba como protegemos seus dados pessoais.">
    <meta name="keywords" content="política de privacidade, LGPD, proteção de dados, privacidade">
    <meta name="author" content="Antiquário Vigente">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0A0A0A">
    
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
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web" defer></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        playfair: ['"Playfair Display"', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#F5F5F5',
                            100: '#E8E1D9',
                            700: '#2F3E34',
                            900: '#0F0F0F',
                            950: '#0A0A0A',
                        },
                        gold: {
                            DEFAULT: '#C6A96B',
                            light: '#D4BC8B',
                            dark: '#A88B4A',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .glass-nav {
            background-color: rgba(10, 10, 10, 0.98);
            backdrop-filter: blur(12px);
        }
        .luxury-cta {
            background: linear-gradient(135deg, #C6A96B 0%, #A88B4A 100%);
            color: #0A0A0A;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .luxury-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(198, 169, 107, 0.35);
        }
    </style>
</head>
<body class="font-sans text-brand-900 bg-white">

    <!-- Faixa Dourada -->
    <div class="fixed top-0 left-0 w-full h-1 bg-gradient-to-r from-gold-dark via-gold-light to-gold-dark z-50" aria-hidden="true"></div>

    <nav class="fixed w-full z-40 glass-nav transition-all duration-300 top-1 border-b border-brand-800/50" role="navigation" aria-label="Navegação principal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="index.php" class="flex-shrink-0 flex items-center" aria-label="Voltar para página inicial">
                    <img src="images/logoo.webp" 
                         alt="Logo Antiquário Vigente" 
                         class="h-[50px] sm:h-[50px] w-auto"
                         width="150"
                         height="50"
                         fetchpriority="high">
                </a>
                
                <div class="hidden sm:flex items-center gap-8">
                    <a href="index.php" class="text-[10px] font-bold uppercase tracking-[0.2em] text-gold hover:text-white transition-colors">Início</a>
                    <a href="colecao.php" class="text-[10px] font-bold uppercase tracking-[0.2em] text-white hover:text-gold transition-colors">Coleção</a>
                    <button onclick="goToForm('Atendimento Política')" class="flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] font-bold px-6 py-3 luxury-cta rounded-sm">
                        <i class="ph-fill ph-whatsapp-logo text-lg"></i>
                        <span>Contactar Especialista</span>
                    </button>
                </div>
                
                <div class="sm:hidden flex items-center gap-4">
                    <a href="index.php" class="text-gold text-[10px] font-bold uppercase tracking-[0.2em]">Início</a>
                    <button onclick="goToForm('Atendimento Política')" class="p-2 text-brand-900 luxury-cta rounded-sm">
                        <i class="ph-fill ph-whatsapp-logo text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="relative bg-brand-950 pt-32 pb-20">
        <div class="absolute inset-0 bg-gradient-to-b from-brand-950 via-brand-900/50 to-brand-950"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-4 text-center">
            <span class="block text-gold text-xs font-semibold tracking-[0.3em] uppercase mb-4">Informações Legais</span>
            <h1 class="font-playfair text-4xl sm:text-5xl text-white font-semibold mb-6">
                Política de Privacidade
            </h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Última atualização: <?php echo date('d/m/Y'); ?>
            </p>
        </div>
    </header>

    <!-- CONTEÚDO -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <div class="prose prose-lg max-w-none text-gray-700">
            
            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">1. Introdução</h2>
                <p class="mb-4">
                    O Antiquário Vigente ("nós", "nosso" ou "empresa"), inscrito no CNPJ 60.785.993/0001-86, valoriza a privacidade de seus usuários e está comprometido em proteger as informações pessoais coletadas. Esta Política de Privacidade descreve como coletamos, usamos, armazenamos e protegemos seus dados, em conformidade com a Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018).
                </p>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">2. Dados Coletados</h2>
                <p class="mb-4">Podemos coletar as seguintes informações pessoais:</p>
                <ul class="list-disc pl-6 mb-4 space-y-2">
                    <li><strong>Dados de identificação:</strong> nome completo, CPF (quando necessário para transações).</li>
                    <li><strong>Contato:</strong> endereço de e-mail, número de telefone/WhatsApp.</li>
                    <li><strong>Endereço:</strong> para entrega de produtos adquiridos.</li>
                    <li><strong>Dados de navegação:</strong> endereço IP, tipo de navegador, páginas visitadas, tempo de permanência.</li>
                    <li><strong>Comunicações:</strong> mensagens e conversas trocadas via WhatsApp, e-mail ou formulários.</li>
                </ul>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">3. Como Coletamos os Dados</h2>
                <p class="mb-4">Os dados são coletados quando você:</p>
                <ul class="list-disc pl-6 mb-4 space-y-2">
                    <li>Entra em contato conosco via WhatsApp, e-mail ou formulários;</li>
                    <li>Realiza uma compra ou solicita orçamento;</li>
                    <li>Navega em nosso website (cookies e tecnologias similares);</li>
                    <li>Interage com nossas publicações nas redes sociais.</li>
                </ul>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">4. Finalidade do Uso dos Dados</h2>
                <p class="mb-4">Utilizamos seus dados para:</p>
                <ul class="list-disc pl-6 mb-4 space-y-2">
                    <li>Processar pedidos e entregas de produtos;</li>
                    <li>Responder consultas e fornecer atendimento personalizado;</li>
                    <li>Enviar informações sobre produtos, promoções e novidades (com seu consentimento);</li>
                    <li>Melhorar nossos serviços e experiência do usuário;</li>
                    <li>Cumprir obrigações legais e fiscais.</li>
                </ul>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">5. Compartilhamento de Dados</h2>
                <p class="mb-4">
                    Não vendemos seus dados pessoais. Compartilhamos informações apenas quando necessário para:
                </p>
                <ul class="list-disc pl-6 mb-4 space-y-2">
                    <li><strong>Prestadores de serviço:</strong> empresas de entrega, transportadoras e serviços de pagamento;</li>
                    <li><strong>Obrigações legais:</strong> quando exigido por lei ou autoridades competentes;</li>
                    <li><strong>Proteção de direitos:</strong> para defender nossos direitos e interesses legítimos.</li>
                </ul>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">6. Segurança dos Dados</h2>
                <p class="mb-4">
                    Implementamos medidas técnicas e organizacionais para proteger seus dados contra acesso não autorizado, alteração, divulgação ou destruição. Isso inclui criptografia, firewalls e controle de acesso restrito.
                </p>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">7. Cookies e Tecnologias Similares</h2>
                <p class="mb-4">
                    Utilizamos cookies para melhorar sua experiência de navegação, analisar tráfego e personalizar conteúdo. Você pode desativar cookies nas configurações do seu navegador, mas isso pode afetar a funcionalidade do site.
                </p>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">8. Seus Direitos (LGPD)</h2>
                <p class="mb-4">Conforme a LGPD, você tem os seguintes direitos:</p>
                <ul class="list-disc pl-6 mb-4 space-y-2">
                    <li>Acesso aos seus dados pessoais;</li>
                    <li>Correção de dados incompletos ou inexatos;</li>
                    <li>Exclusão dos dados (direito ao esquecimento);</li>
                    <li>Portabilidade dos dados;</li>
                    <li>Revogação do consentimento;</li>
                    <li>Informação sobre o compartilhamento de dados.</li>
                </ul>
                <p>Para exercer seus direitos, entre em contato pelo e-mail: <a href="mailto:antiguariovigente@gmail.com" class="text-gold hover:underline">antiguariovigente@gmail.com</a></p>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">9. Retenção de Dados</h2>
                <p class="mb-4">
                    Mantemos seus dados pessoais pelo tempo necessário para cumprir as finalidades descritas nesta política ou conforme exigido por lei. Após esse período, os dados são anonimizados ou excluídos de forma segura.
                </p>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">10. Alterações nesta Política</h2>
                <p class="mb-4">
                    Podemos atualizar esta Política de Privacidade periodicamente. A data da última revisão será sempre indicada no topo da página. Recomendamos que você revise esta política regularmente.
                </p>
            </section>

            <section class="mb-12">
                <h2 class="font-playfair text-2xl text-brand-900 mb-4">11. Contato</h2>
                <p class="mb-4">
                    Se tiver dúvidas sobre esta Política de Privacidade ou sobre como tratamos seus dados, entre em contato:
                </p>
                <div class="bg-brand-50 p-6 rounded-sm border-l-4 border-gold">
                    <p class="mb-2"><strong>Antiquário Vigente</strong></p>
                    <p class="mb-1">CNPJ: 60.785.993/0001-86</p>
                    <p class="mb-1">E-mail: <a href="mailto:antiguariovigente@gmail.com" class="text-gold hover:underline">antiguariovigente@gmail.com</a></p>
                    <p>Instagram: <a href="https://www.instagram.com/antiquario_vigente" target="_blank" class="text-gold hover:underline">@antiquario_vigente</a></p>
                </div>
            </section>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-brand-950 text-gray-400 py-20 border-t border-brand-900" role="contentinfo">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-16 text-center md:text-left">
            
            <div class="flex flex-col items-center">
                <img src="images/logoo.webp" alt="Antiquário Vigente" class="h-12 w-auto mb-4 opacity-80">
                <p class="text-[10px] uppercase tracking-[0.2em] text-gray-500">Curadoria de alto padrão</p>
            </div>

            <div class="flex flex-col items-center md:items-start">
                <h4 class="text-white font-bold uppercase tracking-[0.3em] text-[9px] mb-6">Contato</h4>
                <p class="text-sm text-gray-400 mb-2">E-mail: antiguariovigente@gmail.com</p>
                <p class="text-sm text-gray-400">CNPJ: 60.785.993/0001-86</p>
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
            <p class="text-xs text-gray-500 mt-1">CNPJ: 60.785.993/0001-86 | <a href="politica-privacidade.php" class="text-gold">Política de Privacidade</a></p>
        </div>
    </footer>

    <script>
        const WA_NUMBER = "<?php echo $whatsapp_number; ?>";
        
        function goToForm(contexto) {
            const messages = {
                'Atendimento Política': 'Olá! Estou na página de Política de Privacidade e gostaria de falar com um especialista.',
            };
            const message = encodeURIComponent(messages[contexto] || 'Olá! Gostaria de falar com um especialista.');
            const waUrl = `https://wa.me/${WA_NUMBER}?text=${message}`;
            
            // Evento de conversão Google Ads
            if (typeof gtag_report_conversion !== 'undefined') {
                gtag_report_conversion(waUrl);
            } else if (typeof gtag !== 'undefined') {
                gtag('event', 'conversion', {
                    'send_to': 'AW-18087516309/3EVeCLfsu6gcEJWx5rBD',
                    'value': 1.0,
                    'currency': 'BRL'
                });
                window.open(waUrl, '_blank');
            } else {
                window.open(waUrl, '_blank');
            }
        }
    </script>

</body>
</html>
