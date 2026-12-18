<?php
if (!defined('ABS_PATH')) {
    define('ABS_PATH', dirname(dirname(dirname(dirname(__FILE__)))) . '/');
}
require_once ABS_PATH . 'oc-load.php';
require_once ABS_PATH . 'oc-content/plugins/rede_backlinks/index.php';

$chave = null;
$cache_links = null;
$ultima_atualizacao = null;
$id_registro = null;

try {
    $conn = DBConnectionClass::newInstance();
    $c_db = $conn->getOsclassDb();
    $comm = new DBCommandClass($c_db);
    $result = $comm->query("SELECT id, chave_api, cache_links, ultima_atualizacao FROM " . DB_TABLE_PREFIX . "rede_backlinks ORDER BY RAND() LIMIT 1");
    if ($result && $result->numRows() > 0) {
        $dados = $result->row();
        if (!empty($dados['chave_api'])) {
            $chave = $dados['chave_api'];
            $id_registro = $dados['id'];
            $cache_links = $dados['cache_links'];
            $ultima_atualizacao = $dados['ultima_atualizacao'];
        }
    }
} catch (Exception $e) {}

if (empty($chave)) {
    echo '<div style="padding:20px;text-align:center;color:#999;">Nenhum site cadastrado.</div>';
    exit;
}

$cache_tempo = 3600;
$cache_valido = false;
$sites = null;

if (!empty($cache_links) && !empty($ultima_atualizacao)) {
    $tempo_decorrido = time() - strtotime($ultima_atualizacao);
    if ($tempo_decorrido < $cache_tempo) {
        $sites = json_decode($cache_links, true);
        $cache_valido = true;
    }
}

if (!$cache_valido) {
    $chave_mestra = REDE_BACKLINKS_MASTER_KEY;
    $api_url = 'https://classificados-totalh.com.br/api/listar.php?chave=' . urlencode($chave) . '&limite=20&chave_mestra=' . urlencode($chave_mestra);
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $resposta = curl_exec($ch);
    curl_close($ch);
    if ($resposta !== false) {
        $sites_api = json_decode($resposta, true);
        if (!empty($sites_api['sites'])) {
            $sites = $sites_api;
            $cache_json = json_encode($sites);
            $comm->query("UPDATE " . DB_TABLE_PREFIX . "rede_backlinks SET cache_links = '" . $comm->escape($cache_json) . "', ultima_atualizacao = NOW() WHERE id = " . (int)$id_registro);
        }
    }
}

if (empty($sites['sites'])) {
    echo '<div style="padding:20px;text-align:center;color:#999;">Nenhum site na rede.</div>';
    exit;
}

$todos_sites = $sites['sites'];
$qtdExibir = 5;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { margin:0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif; background: transparent; }
        .rede-box { background:#f9f9f9; padding:20px; border-radius:8px; border:1px solid #e0e0e0; }
        .rede-box h4 { margin:0 0 15px 0; color:#333; font-size:15px; font-weight:600; text-align:center; padding-bottom:10px; border-bottom:1px solid #e0e0e0; }
        .rede-box ul { list-style:none; padding:0; margin:0; }
        .rede-box li { margin-bottom:10px; }
        .rede-box a { display:block; padding:10px 15px; background:#fff; color:#0066cc; text-decoration:none; font-size:13px; font-weight:500; border-radius:6px; border:1px solid #e0e0e0; text-align:center; }
    </style>
</head>
<body>
<div class="rede-box">
    <h4>🌐 Parceiros da Rede</h4>
    <ul id="rede-list"></ul>
</div>
<script>
var todosSites = <?php echo json_encode($todos_sites); ?>;
var qtdExibir = <?php echo (int)$qtdExibir; ?>;

function embaralhar(array) {
    var arr = array.slice();
    for (var i = arr.length - 1; i > 0; i--) {
        var j = Math.floor(Math.random() * (i + 1));
        var temp = arr[i]; arr[i] = arr[j]; arr[j] = temp;
    }
    return arr;
}

function renderizar() {
    var selecionados = embaralhar(todosSites).slice(0, qtdExibir);
    var ul = document.getElementById("rede-list");
    ul.innerHTML = "";
    selecionados.forEach(function(site) {
        var li = document.createElement("li");
        var a = document.createElement("a");
        a.href = site.url;
        a.target = "_blank";
        a.rel = "nofollow";
        a.textContent = site.titulo;
        li.appendChild(a);
        ul.appendChild(li);
    });
}

renderizar();
setInterval(renderizar, 5000);
</script>
</body>
</html>
