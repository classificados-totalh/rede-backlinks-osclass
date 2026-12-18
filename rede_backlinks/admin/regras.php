<?php
// Como este arquivo é carregado dentro de um iframe, não precisamos do cabeçalho do Osclass.
// Mas precisamos garantir que o ABS_PATH esteja definido para o Osclass não bloquear.
if (!defined('ABS_PATH')) {
    define('ABS_PATH', dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/');
}

// Limpa qualquer buffer de saída que o Osclass possa ter iniciado
while (ob_get_level()) {
    ob_end_clean();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Regras da Rede</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif; 
            padding: 20px; 
            color: #333; 
            line-height: 1.6; 
            margin: 0;
            background: #fff;
        }
        h1 { color: #1a3bb3; font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        h2 { font-size: 16px; margin-top: 25px; color: #222; }
        ul { padding-left: 20px; }
        li { margin-bottom: 8px; }
        .alert { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border-left: 4px solid #dc3545; margin: 20px 0; font-weight: bold; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; border-left: 4px solid #28a745; margin: 20px 0; }
        /* Esconde barras de rolagem horizontais indesejadas */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
    </style>
</head>
<body>

    <h1>📜 Regras e Termos da Rede de Backlinks</h1>
    
    <div class="success">
        ✅ <strong>Objetivo da Rede:</strong> Esta é uma rede exclusiva para sites <strong>Osclass</strong>. O objetivo é criar uma teia de links mútuos para gerar tráfego e melhorar o SEO dos classificados participantes.
    </div>

    <h2>✅ O que é PERMITIDO:</h2>
    <ul>
        <li>Sites de classificados rodando na plataforma Osclass (qualquer tema ou versão).</li>
        <li>Sites com conteúdo legal, original e que estejam online.</li>
        <li>Sites que respeitem as diretrizes de SEO do Google (White Hat).</li>
    </ul>

    <h2>❌ O que NÃO é PERMITIDO (Motivos para Banimento Imediato):</h2>
    <ul>
        <li><strong>Fuga do Nicho:</strong> Cadastrar sites que <strong>não</strong> sejam Osclass (blogs, e-commerce, landing pages, etc.).</li>
        <li><strong>Conteúdo Ilegal:</strong> Pornografia, pirataria, drogas, armas, jogos de azar ilegais ou qualquer conteúdo que viole as leis.</li>
        <li><strong>Spam e Black Hat SEO:</strong> Sites criados apenas para manipular o Google, PBNs, link farms ou conteúdo duplicado.</li>
        <li><strong>Malware e Phishing:</strong> Sites que distribuem vírus ou tentam roubar dados de usuários.</li>
        <li><strong>Sites Inativos:</strong> Sites que saírem do ar por longos períodos ou que apresentem erros de carregamento frequentes.</li>
        <li><strong>Abuso do Limite:</strong> Tentar burlar o sistema criando múltiplas contas ou usando IPs diferentes para cadastrar mais sites do que o limite permitido.</li>
    </ul>

    <div class="alert">
        ⚠️ <strong>Atenção:</strong> O descumprimento de qualquer uma destas regras resultará na <strong>exclusão imediata</strong> do seu site da rede. O link do seu site deixará de aparecer em todos os outros classificados parceiros, e sua chave de API será invalidada.
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <button onclick="window.parent.document.getElementById('modal-regras').style.display='none';" style="background:#1a3bb3; color:#fff; border:none; padding:12px 25px; border-radius:4px; cursor:pointer; font-size:15px; font-weight:bold;">Entendi as Regras e Concordo</button>
    </div>

</body>
</html>