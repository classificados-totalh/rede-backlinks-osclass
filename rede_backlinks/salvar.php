<?php
// salvar.php - Processa o formulário de registo na rede

define('ABS_PATH', dirname(dirname(dirname(dirname(__FILE__)))) . '/');
require_once ABS_PATH . 'oc-load.php';
require_once ABS_PATH . 'oc-content/plugins/rede_backlinks/index.php';

if (!osc_is_admin_user_logged_in()) {
    die('Acesso negado.');
}

$url = isset($_POST['url']) ? trim($_POST['url']) : '';
$titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
$descricao = isset($_POST['descricao']) ? trim($_POST['descricao']) : '';

if (empty($url) || empty($titulo)) {
    die('URL e Título são obrigatórios.');
}

// ============================================================
// VERIFICA SE O SITE JÁ ESTÁ CADASTRADO NO BANCO LOCAL
// ============================================================
$conn = DBConnectionClass::newInstance();
$c_db = $conn->getOsclassDb();
$comm = new DBCommandClass($c_db);

$result_check = $comm->query("SELECT id FROM " . DB_TABLE_PREFIX . "rede_backlinks WHERE url = '" . $comm->escape($url) . "'");
if ($result_check && $result_check->numRows() > 0) {
    header('Location: ' . osc_admin_render_plugin_url('rede_backlinks/admin/configure.php') . '?erro=duplicado');
    exit;
}

// ============================================================
// CONFIGURAÇÕES DA API CENTRAL
// ============================================================
$api_url = 'https://classificados-totalh.com.br/api/registrar.php';
$chave_mestra = REDE_BACKLINKS_MASTER_KEY;

$dados = [
    'url' => $url,
    'titulo' => $titulo,
    'descricao' => $descricao,
    'chave_mestra' => $chave_mestra
];

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($dados));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$resposta = curl_exec($ch);
$erro_curl = curl_error($ch);
curl_close($ch);

if ($resposta === false) {
    die('Erro de conexão com a API Central: ' . $erro_curl);
}

$resultado = json_decode($resposta, true);

if (!$resultado || $resultado['status'] !== 'ok') {
    $mensagem = isset($resultado['mensagem']) ? $resultado['mensagem'] : 'Erro desconhecido na API.';

    if (strpos($mensagem, 'banido') !== false) {
        header('Location: ' . osc_admin_render_plugin_url('rede_backlinks/admin/configure.php') . '?erro=banido');
        exit;
    }

    die('Erro ao registrar: ' . $mensagem);
}

$chave_api = $resultado['chave_api'];

// ============================================================
// INSERE O NOVO SITE NO BANCO LOCAL
// ============================================================
$comm->insert(DB_TABLE_PREFIX . 'rede_backlinks', [
    'url' => $url,
    'titulo' => $titulo,
    'descricao' => $descricao,
    'chave_api' => $chave_api
]);

// Redireciona de volta para o painel com sucesso
header('Location: ' . osc_admin_render_plugin_url('rede_backlinks/admin/configure.php') .
    '?sucesso=1' .
    '&chave=' . urlencode($chave_api) .
    '&url=' . urlencode($url) .
    '&titulo=' . urlencode($titulo) .
    '&descricao=' . urlencode($descricao));
exit;
?>