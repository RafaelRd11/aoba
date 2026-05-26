/**
 * ANTIQUÁRIO VIGENTE - JavaScript Principal
 * Elegância Londrina Atemporal
 */

// Número de WhatsApp (deve ser atualizado no PHP)
const WA_NUMBER = "556196011812";

/**
 * Gera link do WhatsApp com mensagem
 */
function getWaLink(message) {
    return `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(message)}`;
}

/**
 * Conversão Direta por Produto
 */
function buyProduct(productName) {
    const waUrl = getWaLink(`Olá, curador! Vi a peça *"${productName}"* no site e gostaria de saber mais detalhes (disponibilidade, valores e envio).`);
    
    if (typeof fbq !== 'undefined') { fbq('track', 'Contact'); }

    // Evento de conversão Google Ads
    if (typeof gtag_report_conversion !== 'undefined') {
        gtag_report_conversion(waUrl);
    } else if (typeof gtag !== 'undefined') {
        // Fallback: dispara evento de conversão manualmente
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

/**
 * Redireciona ao formulário de contato
 */
function goToForm(context) {
    const formSection = document.getElementById('contato');
    if (formSection) {
        formSection.scrollIntoView({ behavior: 'smooth' });
    }
    
    // Preenche campos se houver contexto
    if (context) {
        const select = document.getElementById('interesse');
        const textarea = document.getElementById('mensagem');
        
        if (context.includes('Cadeira') || context.includes('Poltrona') || 
            context.includes('Mesa') || context.includes('Lustre') || 
            context.includes('Aparador') || context.includes('Relógio') ||
            context.includes('Sofá') || context.includes('Cômoda')) {
            if (select) select.value = 'Comprar peça do acervo';
            if (textarea) textarea.value = `Olá! Tenho interesse na peça: ${context}. Gostaria de mais informações.`;
        } else if (context.includes('Assessoria')) {
            if (select) select.value = 'Assessoria para projeto';
        }
        
        // Foca no campo nome
        setTimeout(() => {
            const nome = document.getElementById('nome');
            if (nome) nome.focus();
        }, 600);
    }
}

/**
 * Contato geral via WhatsApp
 */
function contactGeneral(context) {
    let msg = "Olá! Gostaria de falar com 
        msg += ` Meu interesse principal no momento é: *${context}*.`;
    }
    const waUrl = getWaLink(msg);
    
    if (typeof fbq !== 'undefined') { fbq('track', 'Contact'); }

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

/**
 * Envio do formulário para WhatsApp
 */
function submitWaForm(e) {
    e.preventDefault();
    
    const name = document.getElementById('nome')?.value || '';
    const phone = document.getElementById('telefone')?.value || '';
    const interest = document.getElementById('interesse')?.value || '';
    const userMessage = document.getElementById('mensagem')?.value || '';

    const msg = `*Contato Exclusivo - Antiquário Vigente* 🏛️\n\n` +
                `*Nome do Cliente:* ${name}\n` +
                `*Telefone inf.:* ${phone}\n` +
                `*Tipo de Interesse:* ${interest}\n\n` +
                `*Mensagem do Cliente:*\n"${userMessage}"\n\n` +
                `---\n*Aguardando atendimento do curador.*`;
    
    const waUrl = getWaLink(msg);
    
    if (typeof fbq !== 'undefined') { fbq('track', 'Contact'); }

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
    
    const form = document.getElementById('wa-form');
    if (form) form.reset();
}

/**
 * CARROSSEL DE DEPOIMENTOS
 */
let currentTestimonial = 0;
const totalTestimonials = 3;

function updateTestimonials() {
    const track = document.getElementById('testimonialsTrack');
    const dots = document.querySelectorAll('.testimonial-dot');
    
    if (track) {
        track.style.transform = `translateX(-${currentTestimonial * 100}%)`;
    }
    
    dots.forEach((dot, index) => {
        dot?.classList.toggle('active', index === currentTestimonial);
    });
}

function nextTestimonial() {
    currentTestimonial = (currentTestimonial + 1) % totalTestimonials;
    updateTestimonials();
}

function prevTestimonial() {
    currentTestimonial = (currentTestimonial - 1 + totalTestimonials) % totalTestimonials;
    updateTestimonials();
}

function goToTestimonial(index) {
    currentTestimonial = index;
    updateTestimonials();
}

// Auto-play dos depoimentos
setInterval(nextTestimonial, 6000);

/**
 * Inicialização quando DOM estiver pronto
 */
document.addEventListener('DOMContentLoaded', function() {
    // Inicializa depoimentos
    updateTestimonials();
    
    // Adiciona smooth scroll para links âncora
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
