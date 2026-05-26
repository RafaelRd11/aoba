<?php
/**
 * FUNÇÕES AUXILIARES - Sistema CRUD
 * 
 * Funções de segurança e utilidades comuns
 */

// ============================================
// SEGURANÇA - PROTEÇÃO CONTRA XSS
// ============================================

/**
 * Sanitiza string para prevenir XSS
 * @param string $dado - Dado a ser sanitizado
 * @return string - Dado limpo
 */
function limparEntrada($dado) {
    $dado = trim($dado);
    $dado = stripslashes($dado);
    $dado = htmlspecialchars($dado, ENT_QUOTES, 'UTF-8');
    return $dado;
}

/**
 * Formata preço para exibição
 * @param float $preco - Valor numérico
 * @return string - Preço formatado
 */
function formatarPreco($preco) {
    if (empty($preco) || $preco == 0) {
        return 'Sob consulta';
    }
    return 'R$ ' . number_format($preco, 2, ',', '.');
}

/**
 * Valida e processa upload de imagem com compressão automática
 * @param array $arquivo - $_FILES['imagem']
 * @param string $pastaDestino - Caminho da pasta uploads
 * @param int $larguraMaxima - Largura máxima da imagem (padrão: 1200px)
 * @param int $qualidade - Qualidade da compressão JPG (padrão: 80)
 * @return array - ['sucesso' => bool, 'caminho' => string, 'erro' => string]
 */
function processarUploadImagem($arquivo, $pastaDestino = 'uploads/', $larguraMaxima = 1200, $qualidade = 80) {
    $resultado = ['sucesso' => false, 'caminho' => '', 'erro' => ''];

    // Verifica se houve erro no upload
    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        $resultado['erro'] = 'Erro no upload do arquivo.';
        return $resultado;
    }

    // Tipos de imagem permitidos
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $tipoReal = mime_content_type($arquivo['tmp_name']);

    if (!in_array($tipoReal, $tiposPermitidos)) {
        $resultado['erro'] = 'Tipo de arquivo não permitido. Use JPG, PNG, WEBP ou GIF.';
        return $resultado;
    }

    // Tamanho máximo reduzido (2MB)
    $tamanhoMaximo = 2 * 1024 * 1024;
    if ($arquivo['size'] > $tamanhoMaximo) {
        $resultado['erro'] = 'Imagem muito grande. Tamanho máximo: 2MB. Use ferramentas como tinypng.com para comprimir.';
        return $resultado;
    }

    // Cria pasta se não existir
    if (!is_dir($pastaDestino)) {
        mkdir($pastaDestino, 0755, true);
    }

    // Gera nome único WebP (melhor compressão)
    $nomeUnico = uniqid('produto_', true) . '.webp';
    $caminhoCompleto = $pastaDestino . $nomeUnico;

    // Comprime e redimensiona a imagem
    $compressao = comprimirImagem($arquivo['tmp_name'], $caminhoCompleto, $tipoReal, $larguraMaxima, $qualidade);

    if ($compressao['sucesso']) {
        $resultado['sucesso'] = true;
        $resultado['caminho'] = $caminhoCompleto;
        // Gera miniatura para cards/listagens, reduzindo consumo de banda
        gerarThumbnailImagem($arquivo['tmp_name'], $caminhoCompleto, $tipoReal);
    } else {
        $resultado['erro'] = $compressao['erro'] ?? 'Erro ao processar imagem.';
    }

    return $resultado;
}

/**
 * Gera miniatura em uploads/thumbs usando o mesmo nome-base do arquivo original.
 * @param string $origemTmp
 * @param string $caminhoOriginal
 * @param string $tipoOriginal
 * @return bool
 */
function gerarThumbnailImagem($origemTmp, $caminhoOriginal, $tipoOriginal) {
    $thumbPath = obterCaminhoThumbnail($caminhoOriginal);
    $thumbDir = dirname($thumbPath);

    if (!is_dir($thumbDir)) {
        mkdir($thumbDir, 0755, true);
    }

    $thumb = comprimirImagem($origemTmp, $thumbPath, $tipoOriginal, 420, 72);
    return !empty($thumb['sucesso']);
}

/**
 * Retorna caminho esperado da miniatura para uma imagem em uploads/.
 * Ex.: uploads/a.webp => uploads/thumbs/a.webp
 * @param string $caminhoImagem
 * @return string
 */
function obterCaminhoThumbnail($caminhoImagem) {
    $caminhoNormalizado = ltrim($caminhoImagem, './');

    if (strpos($caminhoNormalizado, 'uploads/') === 0) {
        return 'uploads/thumbs/' . basename($caminhoNormalizado);
    }

    return 'uploads/thumbs/' . basename($caminhoNormalizado);
}

/**
 * Comprime e converte imagem para WebP
 * @param string $origem - Caminho do arquivo temporário
 * @param string $destino - Caminho de destino
 * @param string $tipoOriginal - MIME type da imagem original
 * @param int $larguraMaxima - Largura máxima
 * @param int $qualidade - Qualidade WebP (0-100)
 * @return array - ['sucesso' => bool, 'erro' => string]
 */
function comprimirImagem($origem, $destino, $tipoOriginal, $larguraMaxima = 1200, $qualidade = 80) {
    $resultado = ['sucesso' => false, 'erro' => ''];

    try {
        // Cria imagem a partir do arquivo
        switch ($tipoOriginal) {
            case 'image/jpeg':
                $imagem = @imagecreatefromjpeg($origem);
                break;
            case 'image/png':
                $imagem = @imagecreatefrompng($origem);
                // Preserva transparência PNG
                imagealphablending($imagem, true);
                imagesavealpha($imagem, true);
                break;
            case 'image/webp':
                $imagem = @imagecreatefromwebp($origem);
                break;
            case 'image/gif':
                $imagem = @imagecreatefromgif($origem);
                break;
            default:
                $resultado['erro'] = 'Formato não suportado para compressão.';
                return $resultado;
        }

        if (!$imagem) {
            $resultado['erro'] = 'Não foi possível processar a imagem.';
            return $resultado;
        }

        // Obtém dimensões originais
        $larguraOriginal = imagesx($imagem);
        $alturaOriginal = imagesy($imagem);

        // Calcula novas dimensões mantendo proporção
        if ($larguraOriginal > $larguraMaxima) {
            $novaLargura = $larguraMaxima;
            $novaAltura = intval($alturaOriginal * $larguraMaxima / $larguraOriginal);
        } else {
            $novaLargura = $larguraOriginal;
            $novaAltura = $alturaOriginal;
        }

        // Cria imagem redimensionada
        $imagemRedimensionada = imagecreatetruecolor($novaLargura, $novaAltura);

        // Preserva transparência
        imagealphablending($imagemRedimensionada, false);
        imagesavealpha($imagemRedimensionada, true);

        // Redimensiona
        imagecopyresampled(
            $imagemRedimensionada,
            $imagem,
            0, 0, 0, 0,
            $novaLargura, $novaAltura,
            $larguraOriginal, $alturaOriginal
        );

        // Salva como WebP
        if (function_exists('imagewebp')) {
            $salvou = imagewebp($imagemRedimensionada, $destino, $qualidade);
        } else {
            // Fallback para JPEG se WebP não disponível
            $destino = str_replace('.webp', '.jpg', $destino);
            $salvou = imagejpeg($imagemRedimensionada, $destino, $qualidade);
        }

        // Libera memória
        imagedestroy($imagem);
        imagedestroy($imagemRedimensionada);

        if ($salvou) {
            $resultado['sucesso'] = true;
            $resultado['caminho'] = $destino;
        } else {
            $resultado['erro'] = 'Erro ao salvar imagem comprimida.';
        }

    } catch (Exception $e) {
        $resultado['erro'] = 'Erro no processamento: ' . $e->getMessage();
    }

    return $resultado;
}

/**
 * Exibe mensagem de alerta
 * @param string $mensagem - Texto da mensagem
 * @param string $tipo - 'sucesso', 'erro', 'aviso'
 */
function exibirAlerta($mensagem, $tipo = 'sucesso') {
    $cores = [
        'sucesso' => 'bg-green-100 border-green-400 text-green-700',
        'erro' => 'bg-red-100 border-red-400 text-red-700',
        'aviso' => 'bg-yellow-100 border-yellow-400 text-yellow-700'
    ];
    
    $classe = $cores[$tipo] ?? $cores['sucesso'];
    
    echo '<div class="' . $classe . ' border px-4 py-3 rounded mb-4" role="alert">';
    echo '<span class="block sm:inline">' . htmlspecialchars($mensagem) . '</span>';
    echo '</div>';
}
?>
