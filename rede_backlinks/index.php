<?php
/*
Plugin Name: Rede de Backlinks
Plugin URI: https://classificados-totalh.com.br/
Description: Participa de uma rede de backlinks automatizada.
Version: 1.8
Author: Amilton Silva
*/

if (!defined('ABS_PATH')) {
    exit('Acesso direto não permitido.');
}

if (!defined('REDE_BACKLINKS_PATH')) {
    define('REDE_BACKLINKS_PATH', osc_plugin_path(dirname(__FILE__)) . '/');
}
if (!defined('REDE_BACKLINKS_URL')) {
    define('REDE_BACKLINKS_URL', osc_plugin_url(dirname(__FILE__)) . '/');
}

// Carrega a chave mestra centralizada (único lugar que a define)
require_once REDE_BACKLINKS_PATH . 'config.php';

// ============================================================
// INSTALAÇÃO E DESINSTALAÇÃO
// ============================================================
function rede_backlinks_install() {
    $conn = DBConnectionClass::newInstance();
    $c_db = $conn->getOsclassDb();
    $comm = new DBCommandClass($c_db);

    $sql = "CREATE TABLE IF NOT EXISTS `" . DB_TABLE_PREFIX . "rede_backlinks` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `url` VARCHAR(255) DEFAULT NULL,
        `titulo` VARCHAR(255) DEFAULT NULL,
        `descricao` TEXT DEFAULT NULL,
        `chave_api` VARCHAR(64) DEFAULT NULL,
        `cache_links` TEXT DEFAULT NULL,
        `ultima_atualizacao` DATETIME DEFAULT NULL
    );";

    $comm->query($sql);
}

function rede_backlinks_uninstall() {
    // Não apaga a tabela para não perder configurações
}

osc_register_plugin(osc_plugin_path(__FILE__), 'rede_backlinks_install');
osc_add_hook(osc_plugin_path(__FILE__) . '_uninstall', 'rede_backlinks_uninstall');

// ============================================================
// MENU NO ADMIN
// ============================================================
function rede_backlinks_admin_menu() {
    if (function_exists('osc_add_admin_menu_page')) {
        osc_add_admin_menu_page(
            'Rede de Backlinks',
            osc_admin_render_plugin_url('rede_backlinks/admin/configure.php'),
            'rede_backlinks',
            'administrator',
            'fa-link'
        );
    } else {
        echo '<div style="display:none;"><a href="' . osc_admin_render_plugin_url('rede_backlinks/admin/configure.php') . '">&raquo; Rede de Backlinks</a></div>';
    }
}
osc_add_hook('admin_menu', 'rede_backlinks_admin_menu');

// ============================================================
// EXIBE OS LINKS NO FOOTER DO SITE
// ============================================================
function rede_backlinks_render_header() {
    if (defined('OC_ADMIN') && OC_ADMIN) {
        return;
    }
    require_once REDE_BACKLINKS_PATH . 'render.php';
}
osc_add_hook('footer', 'rede_backlinks_render_header');

// ============================================================
// BOTÃO "CONFIGURE" NA LISTA DE PLUGINS
// ============================================================
function rede_backlinks_admin_scripts() {
    if (Params::getParam('page') != 'plugins') {
        return;
    }
    require_once REDE_BACKLINKS_PATH . 'admin/plugins-button.php';
}
osc_add_hook('admin_footer', 'rede_backlinks_admin_scripts');
?>