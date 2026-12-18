<?php
if (!defined('ABS_PATH')) {
    exit('ABS_PATH não está definido.');
}

if (defined('OC_ADMIN') && OC_ADMIN) {
    return;
}

// ============================================================
// CONFIGURAÇÕES
// ============================================================
$cache_tempo = 3600;
$sites_por_vez = 7;
$velocidade_slider = 3000;

// ============================================================
// BUSCA A CHAVE E O CACHE NO BANCO (OSCLASS DO CLIENTE)
// ============================================================
$chave = null;
$cache_links = null;
$ultima_atualizacao = null;

try {
    $conn = DBConnectionClass::newInstance();
    $c_db = $conn->getOsclassDb();
    $comm = new DBCommandClass($c_db);
    $result = $comm->query("SELECT chave_api, cache_links, ultima_atualizacao FROM " . DB_TABLE_PREFIX . "rede_backlinks ORDER BY RAND() LIMIT 1");

    if ($result && $result->numRows() > 0) {
        $dados = $result->row();
        if (!empty($dados['chave_api'])) {
            $chave = $dados['chave_api'];
            $cache_links = $dados['cache_links'];
            $ultima_atualizacao = $dados['ultima_atualizacao'];
        }
    }
} catch (Exception $e) {
    return;
}

if (empty($chave)) {
    return;
}

// ============================================================
// VERIFICA SE O CACHE AINDA É VÁLIDO
// ============================================================
$cache_valido = false;
$sites = null;

if (!empty($cache_links) && !empty($ultima_atualizacao)) {
    $tempo_decorrido = time() - strtotime($ultima_atualizacao);
    if ($tempo_decorrido < $cache_tempo) {
        $sites = json_decode($cache_links, true);
        $cache_valido = true;
    }
}

// ============================================================
// SE O CACHE NÃO FOR VÁLIDO, LIGA À API CENTRAL VIA CURL
// ============================================================
if (!$cache_valido) {
    // A constante já foi definida pelo config.php (carregado via index.php)
    $chave_mestra = REDE_BACKLINKS_MASTER_KEY;
    $api_url = 'https://classificados-totalh.com.br/api/listar.php?chave=' . urlencode($chave) . '&limite=10&chave_mestra=' . urlencode($chave_mestra);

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

            // Atualiza o cache no banco do cliente
            $cache_json = json_encode($sites);
            $comm->query("UPDATE " . DB_TABLE_PREFIX . "rede_backlinks
                          SET cache_links = '" . $comm->escape($cache_json) . "',
                              ultima_atualizacao = NOW()
                          WHERE id = (SELECT id FROM (SELECT id FROM " . DB_TABLE_PREFIX . "rede_backlinks LIMIT 1) AS temp)");
        }
    } else {
        // Se falhar a conexão e houver cache antigo, usa o cache antigo
        if (!empty($cache_links)) {
            $sites = json_decode($cache_links, true);
        }
    }
}

if (empty($sites['sites'])) {
    return;
}

// ============================================================
// AGRUPA OS SITES EM GRUPOS DE 3
// ============================================================
$todos_sites = $sites['sites'];
$grupos = array_chunk($todos_sites, $sites_por_vez);
$total_grupos = count($grupos);
$slider_id = 'rede-slider-' . uniqid();
?>

<!-- BANNER REDE DE BACKLINKS -->
<div class="rede-backlinks-wrapper" style="width: 100%; padding: 8px 0; margin: 0; background: #e63946; border-bottom: 2px solid #c1121f; clear: both;">

    <div style="display:flex; align-items:center; justify-content:flex-start; gap:20px; max-width: 1000px; margin:0 auto; padding: 0 15px;">

        <div style="flex-shrink:0;">
            <span style="font-size:13px; font-weight:700; color:#ffffff; text-transform:uppercase; letter-spacing:0.5px; text-shadow: 1px 1px 2px rgba(0,0,0,0.1);">
                🌐 Sites Parceiros
            </span>
        </div>

        <div style="flex-grow:1; overflow:hidden; position:relative; height: 32px;">
            <div id="<?php echo $slider_id; ?>" style="display:flex; transition:transform 0.8s ease-in-out; height: 100%;">
                <?php foreach ($grupos as $grupo): ?>
                    <div class="rede-slide" style="min-width:100%; display:flex; justify-content:flex-start; align-items:center; gap:12px; padding:0 5px; flex-shrink: 0;">
                        <?php foreach ($grupo as $site): ?>
                            <a href="<?php echo osc_esc_html($site['url']); ?>"
                               target="_blank" rel="nofollow" title="<?php echo osc_esc_html($site['descricao']); ?>"
                               style="display:inline-block; padding:5px 12px; background:#ffffff; color:#e63946; text-decoration:none; font-size:11px; font-weight:600; border-radius:20px; border:1px solid #ffffff; white-space:nowrap; transition:all 0.3s; max-width: 220px; overflow: hidden; text-overflow: ellipsis;"
                               onmouseover="this.style.background='#c1121f'; this.style.color='#ffffff'; this.style.borderColor='#c1121f';"
                               onmouseout="this.style.background='#ffffff'; this.style.color='#e63946'; this.style.borderColor='#ffffff';">
                                <?php echo osc_esc_html($site['titulo']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($total_grupos > 1): ?>
        <div style="display:flex; gap:4px; flex-shrink:0; margin-left: 10px;">
            <?php for ($i = 0; $i < $total_grupos; $i++): ?>
                <span class="rede-dot-<?php echo $slider_id; ?>" data-index="<?php echo $i; ?>"
                      style="width:6px; height:6px; border-radius:50%; background:<?php echo $i === 0 ? '#ffffff' : 'rgba(255,255,255,0.4)'; ?>; cursor:pointer; transition:background 0.3s;"></span>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

    </div>
</div>

<script>
(function() {
    var slider = document.getElementById('<?php echo $slider_id; ?>');
    if (!slider) return;

    var slides = slider.querySelectorAll('.rede-slide');
    var total = slides.length;
    if (total <= 1) return;

    var atual = 0;
    var dots = document.querySelectorAll('.rede-dot-<?php echo $slider_id; ?>');

    function irPara(index) {
        atual = index;
        slider.style.transform = 'translateX(-' + (index * 100) + '%)';
        dots.forEach(function(dot, i) {
            dot.style.background = (i === index) ? '#ffffff' : 'rgba(255,255,255,0.4)';
        });
    }

    setInterval(function() { irPara((atual + 1) % total); }, <?php echo $velocidade_slider; ?>);

    dots.forEach(function(dot) {
        dot.addEventListener('click', function() { irPara(parseInt(this.getAttribute('data-index'))); });
    });
})();
</script>
