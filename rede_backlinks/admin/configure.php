<?php
if (!defined('ABS_PATH')) {
    exit('ABS_PATH is not loaded.');
}

// Garante que a chave mestra está carregada
if (!defined('REDE_BACKLINKS_MASTER_KEY')) {
    require_once dirname(dirname(__FILE__)) . '/config.php';
}

$acao = Params::getParam('acao');
$id_excluir = Params::getParam('id');

if ($acao == 'excluir_site' && !empty($id_excluir)) {
    try {
        $conn = DBConnectionClass::newInstance();
        $c_db = $conn->getOsclassDb();
        $comm = new DBCommandClass($c_db);

        $result = $comm->query("SELECT chave_api FROM " . DB_TABLE_PREFIX . "rede_backlinks WHERE id = " . (int)$id_excluir);
        $row = $result->row();

        if (!empty($row['chave_api'])) {
            $chave_mestra = REDE_BACKLINKS_MASTER_KEY;
            $api_url = 'https://classificados-totalh.com.br/api/remover.php';

            $dados = [
                'chave_api' => $row['chave_api'],
                'chave_mestra' => $chave_mestra
            ];

            $ch = curl_init($api_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($dados));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_exec($ch);
            curl_close($ch);
        }

        $comm->query("DELETE FROM " . DB_TABLE_PREFIX . "rede_backlinks WHERE id = " . (int)$id_excluir);

        header('Location: ' . osc_admin_render_plugin_url('rede_backlinks/admin/configure.php') . '?msg=excluido');
        exit;
    } catch (Exception $e) {}
}

// Sincronização
$sites_cadastrados = [];
$tem_site_banido = false;
try {
    $conn = DBConnectionClass::newInstance();
    $c_db = $conn->getOsclassDb();
    $comm = new DBCommandClass($c_db);

    $result = $comm->query("SELECT id, url, titulo, descricao, chave_api FROM " . DB_TABLE_PREFIX . "rede_backlinks ORDER BY id ASC");

    if ($result) {
        $rows = $result->result();
        if (is_array($rows)) {
            $sites_cadastrados = $rows;
        }
    }

    $chave_mestra = REDE_BACKLINKS_MASTER_KEY;
    $sites_validos = [];

    foreach ($sites_cadastrados as $site) {
        $api_url = 'https://classificados-totalh.com.br/api/listar.php?chave=' . urlencode($site['chave_api']) . '&limite=1&chave_mestra=' . urlencode($chave_mestra);

        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        $resposta = curl_exec($ch);
        curl_close($ch);

        if ($resposta !== false) {
            $dados = json_decode($resposta, true);

            if (isset($dados['status']) && $dados['status'] === 'erro') {
                $tem_site_banido = true;
                $comm->query("DELETE FROM " . DB_TABLE_PREFIX . "rede_backlinks WHERE id = " . (int)$site['id']);
            } else {
                $sites_validos[] = $site;
            }
        } else {
            $sites_validos[] = $site;
        }
    }

    $sites_cadastrados = $sites_validos;

} catch (Exception $e) {}

$limite_sites = 3;
$total_cadastrados = count($sites_cadastrados);
$limite_atingido = ($total_cadastrados >= $limite_sites);

$msg_html = null;
if (Params::getParam('sucesso') == '1') {
    $msg_html = '<div style="background:#d4edda; color:#155724; padding:15px; border-radius:5px; margin-bottom:20px; border:1px solid #c3e6cb;">✅ <strong>Site registrado com sucesso!</strong></div>';
} elseif (Params::getParam('erro') == 'duplicado') {
    $msg_html = '<div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:5px; margin-bottom:20px; border:1px solid #f5c6cb;">⚠️ <strong>Atenção:</strong> Este site já está cadastrado na sua lista!</div>';
} elseif (Params::getParam('msg') == 'excluido') {
    $msg_html = '<div style="background:#d1ecf1; color:#0c5460; padding:15px; border-radius:5px; margin-bottom:20px; border:1px solid #bee5eb;">🗑️ <strong>Site removido com sucesso da sua lista!</strong></div>';
}

if ($tem_site_banido) {
    $msg_html .= '<div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:5px; margin-bottom:20px; border:1px solid #f5c6cb;">
        🚫 <strong>Atenção:</strong> Um ou mais sites cadastrados foram <strong>excluídos ou banidos</strong> da rede por descumprir as regras. Leia as regras para mais informações.
    </div>';
}

$valor_url = Params::getParam('url');
$valor_titulo = Params::getParam('titulo');
$valor_descricao = Params::getParam('descricao');
?>

<div style="max-width: 800px; margin: 20px auto; font-family: sans-serif;">
    
    
    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h1 style="margin:0; color: #1a3bb3;">🔗 Rede de Backlinks</h1>
            <p style="color: #555; margin: 5px 0 0 0;">Configure seu site para participar da rede de backlinks automatizada.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="<?php echo osc_admin_render_plugin_url('rede_backlinks/admin/diagnostico.php'); ?>" style="background: #17a2b8; color: #fff; border: none; padding: 10px 15px; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-decoration: none;">
                🩺 Diagnóstico
            </a>
            <button onclick="document.getElementById('modal-regras').style.display='flex';" style="background: #ff9800; color: #fff; border: none; padding: 10px 15px; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                📜 Ler as Regras
            </button>
        </div>
    </div>
    
    <?php echo $msg_html ?? ''; ?>

    <div id="modal-regras" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:99999; justify-content:center; align-items:center; padding: 20px;">
        <div style="background:#fff; width:100%; max-width:600px; height:80vh; border-radius:8px; box-shadow:0 5px 15px rgba(0,0,0,0.3); position:relative; display:flex; flex-direction:column; overflow:hidden;">
            <div style="padding: 15px 20px; border-bottom: 1px solid #eee; display:flex; justify-content:space-between; align-items:center; background:#f9f9f9;">
                <strong style="font-size:16px; color:#333;">Regras da Rede</strong>
                <button onclick="document.getElementById('modal-regras').style.display='none';" style="background:none; border:none; font-size:24px; cursor:pointer; color:#999; line-height:1;">&times;</button>
            </div>
            <div style="flex:1; overflow:hidden;">
                <iframe src="<?php echo osc_admin_render_plugin_url('rede_backlinks/admin/regras.php'); ?>" style="width:100%; height:100%; border:none;"></iframe>
            </div>
        </div>
    </div>

    <?php if ($total_cadastrados > 0): ?>
    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h2 style="margin-top:0; border-bottom: 1px solid #eee; padding-bottom: 10px;">📋 Seus Sites Cadastrados (<?php echo $total_cadastrados; ?>/<?php echo $limite_sites; ?>)</h2>

        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align:left; padding: 10px; border-bottom: 2px solid #eee;">Título</th>
                    <th style="text-align:left; padding: 10px; border-bottom: 2px solid #eee;">URL</th>
                    <th style="text-align:center; padding: 10px; border-bottom: 2px solid #eee;">Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sites_cadastrados as $site): ?>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo osc_esc_html($site['titulo']); ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><a href="<?php echo osc_esc_html($site['url']); ?>" target="_blank"><?php echo osc_esc_html($site['url']); ?></a></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee; text-align:center;">
                        <a href="?page=plugins&action=renderplugin&file=rede_backlinks/admin/configure.php&acao=excluir_site&id=<?php echo $site['id']; ?>"
                           onclick="return confirm('Tem certeza que deseja remover este site da sua lista?');"
                           style="background:#dc3545; color:#fff; text-decoration:none; padding:5px 10px; border-radius:4px; font-size:12px;">Excluir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($limite_atingido): ?>
            <div style="margin-top: 15px; background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; border: 1px solid #ffeeba;">
                ⚠️ <strong>Atenção:</strong> Você atingiu o limite máximo de <?php echo $limite_sites; ?> sites.
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h2 style="margin-top:0; border-bottom: 1px solid #eee; padding-bottom: 10px;">📝 Adicionar Novo Site</h2>

        <?php if ($limite_atingido): ?>
            <p style="color: #dc3545; font-weight: bold;">Você já cadastrou o número máximo de sites permitidos.</p>
        <?php else: ?>
            <form method="post" action="<?php echo osc_plugins_url(); ?>rede_backlinks/salvar.php">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">URL do seu site</label>
                    <input type="text" name="url" value="<?php echo osc_esc_html($valor_url); ?>" placeholder="https://seusite.com" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;" />
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Título do seu site</label>
                    <input type="text" name="titulo" value="<?php echo osc_esc_html($valor_titulo); ?>" placeholder="Nome do seu site" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;" />
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Descrição do seu site</label>
                    <textarea name="descricao" rows="4" placeholder="Uma breve descrição do seu site..." required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;"><?php echo osc_esc_html($valor_descricao); ?></textarea>
                </div>
                <div style="text-align: center;">
                    <button type="submit" style="background:#1a3bb3; color:#fff; border:none; padding:10px 20px; font-size:16px; border-radius:4px; cursor:pointer;">💾 Salvar e Registrar na Rede</button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h2 style="margin-top:0; border-bottom: 1px solid #eee; padding-bottom: 10px;">🎨 Onde Exibir os Links</h2>

        <div style="background: #e8f5e9; border-left: 4px solid #4caf50; padding: 15px; margin-bottom: 15px;">
            <h4 style="margin-top:0;">✅ Opção 1: Rodapé Automático (Já Ativo)</h4>
            <p style="margin-bottom:0;">Os links já aparecem automaticamente no <strong>rodapé</strong> do seu site.</p>
        </div>

        <div style="background: #f5f5f5; border-left: 4px solid #9e9e9e; padding: 15px;">
            <h4 style="margin-top:0;">🎨 Opção 2: HTML Personalizado (Opcional)</h4>
            <p>Para exibir os links em <strong>outro lugar</strong> (sidebar, banner, topo), copie o código abaixo e cole na seção de <strong>HTML Personalizado</strong> do Osclass.</p>

            <?php
            $widget_js = '<div id="rede-widget-container"></div>
<script>
(function() {
    fetch("' . osc_plugins_url() . 'rede_backlinks/widget-json.php")
    .then(r => r.json())
    .then(data => {
        if (data.status !== "ok" || !data.sites) return;
        var html = \'<div style="background:#f9f9f9;padding:20px;border-radius:8px;border:1px solid #e0e0e0;margin-bottom:20px;">\';
        html += \'<h4 style="margin:0 0 15px 0;color:#333;font-size:15px;font-weight:600;text-align:center;padding-bottom:10px;border-bottom:1px solid #e0e0e0;">🌐 Parceiros da Rede</h4>\';
        html += \'<ul style="list-style:none;padding:0;margin:0;">\';
        data.sites.forEach(function(site) {
            html += \'<li style="margin-bottom:10px;"><a href="\' + site.url + \'" target="_blank" rel="nofollow" style="display:block;padding:10px 15px;background:#fff;color:#0066cc;text-decoration:none;font-size:13px;font-weight:500;border-radius:6px;border:1px solid #e0e0e0;text-align:center;">\' + site.titulo + \'</a></li>\';
        });
        html += \'</ul></div>\';
        document.getElementById("rede-widget-container").innerHTML = html;
    })
    .catch(e => console.log("Rede Backlinks:", e));
})();
</script>';
            ?>
            <div style="margin-top: 10px;">
                <textarea readonly onclick="this.select();" rows="6" style="width:100%; font-family:monospace; font-size:12px; padding:10px; border:1px solid #ccc; border-radius:4px;"><?php echo htmlspecialchars($widget_js); ?></textarea>
                <button type="button" onclick="this.previousElementSibling.select(); document.execCommand('copy'); this.textContent='✅ Copiado!'; setTimeout(()=>this.textContent='📋 Copiar Código', 2000);" style="margin-top:5px; background:#666; color:#fff; border:none; padding:5px 10px; border-radius:3px; cursor:pointer;">📋 Copiar Código</button>
            </div>
        </div>
    </div>
</div>