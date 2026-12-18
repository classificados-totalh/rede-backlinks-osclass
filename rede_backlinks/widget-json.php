<?php
// widget-json.php
define('ABS_PATH', dirname(dirname(dirname(dirname(__FILE__)))) . '/');
require_once ABS_PATH . 'oc-load.php';
require_once ABS_PATH . 'oc-content/plugins/rede_backlinks/index.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$cache_tempo = 3600;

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
} catch (Exception $e) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro no banco.']);
    exit;
}

if (empty($chave)) {
    echo json_encode(['status' => 'vazio']);
    exit;
}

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
    // A constante já foi definida pelo config.php (carregado via index.php)
    $chave_mestra = REDE_BACKLINKS_MASTER_KEY;
    $api_url = 'https://classificados-totalh.com.br/api/listar.php?chave=' . urlencode($chave) . '&limite=5&chave_mestra=' . urlencode($chave_mestra);

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $resposta = curl_exec($ch);
    curl_close($ch);

    if ($resposta !== false) {
        $sites_api = json_decode($resposta, true);

        if (isset($sites_api['status']) && $sites_api['status'] === 'erro') {
            // Se a API retornar erro (ex: chave inválida porque foi deletada), limpa a tabela do cliente
            $comm->query("DELETE FROM " . DB_TABLE_PREFIX . "rede_backlinks WHERE id = " . (int)$id_registro);
            echo json_encode(['status' => 'vazio']);
            exit;
        } elseif (!empty($sites_api['sites'])) {
            $sites = $sites_api;
            $cache_json = json_encode($sites);
            $comm->query("UPDATE " . DB_TABLE_PREFIX . "rede_backlinks
                          SET cache_links = '" . $comm->escape($cache_json) . "',
                              ultima_atualizacao = NOW()
                          WHERE id = " . (int)$id_registro);
        }
    } else {
        if (!empty($cache_links)) {
            $sites = json_decode($cache_links, true);
        }
    }
}

if (empty($sites['sites'])) {
    echo json_encode(['status' => 'vazio']);
    exit;
}

echo json_encode(['status' => 'ok', 'sites' => $sites['sites']]);
?>