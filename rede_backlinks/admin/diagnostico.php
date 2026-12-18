<?php
if (!defined('ABS_PATH')) {
    exit('ABS_PATH não está definido.');
}

// Garante que a chave mestra está carregada
if (!defined('REDE_BACKLINKS_MASTER_KEY')) {
    require_once dirname(dirname(__FILE__)) . '/config.php';
}

$chave_mestra = REDE_BACKLINKS_MASTER_KEY;
$api_base     = 'https://classificados-totalh.com.br/api/';

$conn = DBConnectionClass::newInstance();
$c_db = $conn->getOsclassDb();
$comm = new DBCommandClass($c_db);

$logs = [];
$corrigidos = 0;
$erros = 0;

$result = $comm->query("SELECT id, url, titulo, descricao, chave_api, cache_links, ultima_atualizacao
                        FROM " . DB_TABLE_PREFIX . "rede_backlinks
                        ORDER BY id ASC");

$registros = [];
if ($result) {
    $rows = $result->result();
    if (is_array($rows)) {
        $registros = $rows;
    }
}

$logs[] = "📊 Total de registros locais encontrados: " . count($registros);

if (count($registros) === 0) {
    $logs[] = "⚠️ Nenhum site cadastrado localmente. Nada para corrigir.";
}

foreach ($registros as $reg) {
    $id       = (int)$reg['id'];
    $url      = $reg['url'];
    $titulo   = $reg['titulo'];
    $descricao = $reg['descricao'];
    $chave    = $reg['chave_api'];
    $cache    = $reg['cache_links'];
    $ultima   = $reg['ultima_atualizacao'];

    $logs[] = "---";
    $logs[] = "🔎 Analisando ID #{$id} — {$titulo} ({$url})";

    // CASO A: chave_api vazia/NULL → RE-REGISTRAR NA API
    if (empty($chave)) {
        $logs[] = "❌ chave_api está VAZIA. Tentando re-registrar na API central...";

        $dados = [
            'url'          => $url,
            'titulo'       => $titulo,
            'descricao'    => $descricao,
            'chave_mestra' => $chave_mestra
        ];

        $ch = curl_init($api_base . 'registrar.php');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($dados));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $resposta = curl_exec($ch);
        $erro_curl = curl_error($ch);
        curl_close($ch);

        if ($resposta === false) {
            $logs[] = "❌ Falha de conexão com a API: {$erro_curl}";
            $erros++;
            continue;
        }

        $resultado = json_decode($resposta, true);

        if (!$resultado || ($resultado['status'] ?? '') !== 'ok') {
            $mensagem = $resultado['mensagem'] ?? 'Erro desconhecido';
            $logs[] = "❌ API recusou o registro: {$mensagem}";

            if (!empty($resultado['chave_api'])) {
                $nova_chave = $resultado['chave_api'];
                $comm->query("UPDATE " . DB_TABLE_PREFIX . "rede_backlinks
                              SET chave_api = '" . $comm->escape($nova_chave) . "'
                              WHERE id = {$id}");
                $logs[] = "✅ Chave recuperada da API e gravada no banco local.";
                $corrigidos++;
            } else {
                $erros++;
            }
            continue;
        }

        $nova_chave = $resultado['chave_api'] ?? '';
        if (empty($nova_chave)) {
            $logs[] = "❌ API retornou status ok mas sem chave_api.";
            $erros++;
            continue;
        }

        $comm->query("UPDATE " . DB_TABLE_PREFIX . "rede_backlinks
                      SET chave_api = '" . $comm->escape($nova_chave) . "',
                          cache_links = NULL,
                          ultima_atualizacao = NULL
                      WHERE id = {$id}");
        $logs[] = "✅ Site re-registrado! Nova chave_api gravada: " . substr($nova_chave, 0, 12) . "...";
        $corrigidos++;
        $chave = $nova_chave;
    } else {
        $logs[] = "✅ chave_api presente: " . substr($chave, 0, 12) . "...";
    }

    // CASO B: TESTA A CHAVE NA API (listar.php)
    $api_url = $api_base . 'listar.php?chave=' . urlencode($chave)
             . '&limite=1&chave_mestra=' . urlencode($chave_mestra);

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $resposta = curl_exec($ch);
    $erro_curl = curl_error($ch);
    curl_close($ch);

    if ($resposta === false) {
        $logs[] = "❌ API listar.php inacessível: {$erro_curl}";
        $erros++;
        continue;
    }

    $dados_api = json_decode($resposta, true);

    if (isset($dados_api['status']) && $dados_api['status'] === 'erro') {
        $mensagem = $dados_api['mensagem'] ?? 'Erro desconhecido';
        $logs[] = "⚠️ API rejeitou a chave: {$mensagem}";

        if (stripos($mensagem, 'banido') !== false ||
            stripos($mensagem, 'inválid') !== false ||
            stripos($mensagem, 'nao encontrad') !== false ||
            stripos($mensagem, 'não encontrad') !== false) {

            $logs[] = "🔄 Chave inválida/banida. Tentando re-registrar com nova chave...";

            $dados = [
                'url'          => $url,
                'titulo'       => $titulo,
                'descricao'    => $descricao,
                'chave_mestra' => $chave_mestra
            ];

            $ch2 = curl_init($api_base . 'registrar.php');
            curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch2, CURLOPT_POST, true);
            curl_setopt($ch2, CURLOPT_POSTFIELDS, http_build_query($dados));
            curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch2, CURLOPT_TIMEOUT, 15);
            $resp2 = curl_exec($ch2);
            curl_close($ch2);

            $res2 = json_decode($resp2, true);
            if ($res2 && ($res2['status'] ?? '') === 'ok' && !empty($res2['chave_api'])) {
                $nova_chave = $res2['chave_api'];
                $comm->query("UPDATE " . DB_TABLE_PREFIX . "rede_backlinks
                              SET chave_api = '" . $comm->escape($nova_chave) . "',
                                  cache_links = NULL,
                                  ultima_atualizacao = NULL
                              WHERE id = {$id}");
                $logs[] = "✅ Re-registrado com nova chave: " . substr($nova_chave, 0, 12) . "...";
                $corrigidos++;
            } else {
                $logs[] = "❌ Re-registro falhou: " . ($res2['mensagem'] ?? 'sem resposta');
                $erros++;
            }
        }
        continue;
    }

    // CASO C: CHAVE VÁLIDA → FORÇA ATUALIZAÇÃO DO CACHE
    $sites_retornados = $dados_api['sites'] ?? [];
    $logs[] = "✅ Chave válida. API retornou " . count($sites_retornados) . " site(s).";

    if (!empty($sites_retornados)) {
        $cache_json = json_encode($dados_api);
        $comm->query("UPDATE " . DB_TABLE_PREFIX . "rede_backlinks
                      SET cache_links = '" . $comm->escape($cache_json) . "',
                          ultima_atualizacao = NOW()
                      WHERE id = {$id}");
        $logs[] = "✅ Cache atualizado com sucesso.";
    } else {
        $logs[] = "⚠️ API retornou lista vazia (pode ser que só exista este site na rede).";
    }
}
?>
<div style="max-width: 800px; margin: 20px auto; font-family: sans-serif;">
    <div style="background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
        <h1 style="margin-top:0; color:#1a3bb3;">🩺 Diagnóstico e Autocorreção</h1>
        <p style="color:#555;">Este script verificou todos os sites cadastrados e corrigiu automaticamente os problemas encontrados.</p>

        <div style="background:#f8f9fa; padding:15px; border-radius:6px; margin:20px 0; border-left:4px solid #1a3bb3;">
            <strong>Resumo:</strong><br>
            ✅ Corrigidos: <?php echo $corrigidos; ?><br>
            ❌ Erros: <?php echo $erros; ?>
        </div>

        <div style="background:#1e1e1e; color:#d4d4d4; padding:15px; border-radius:6px; font-family:monospace; font-size:12px; line-height:1.7; max-height:500px; overflow-y:auto;">
            <?php foreach ($logs as $linha): ?>
                <div><?php echo htmlspecialchars($linha); ?></div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:20px;">
            <a href="<?php echo osc_admin_render_plugin_url('rede_backlinks/admin/configure.php'); ?>"
               style="display:inline-block; background:#1a3bb3; color:#fff; padding:10px 20px; border-radius:5px; text-decoration:none; font-weight:bold;">
                ← Voltar para Configurações
            </a>
        </div>
    </div>
</div>