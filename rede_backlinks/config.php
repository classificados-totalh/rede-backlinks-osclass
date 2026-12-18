<?php
/**
 * Configuração central do plugin Rede de Backlinks.
 *
 * ⚠️ A chave mestra abaixo é usada para autenticar este site
 * na API Central. Se você trocar a chave na API, atualize apenas aqui.
 */
if (!defined('ABS_PATH')) {
    exit('Acesso direto não permitido.');
}

if (!defined('REDE_BACKLINKS_MASTER_KEY')) {
    define('REDE_BACKLINKS_MASTER_KEY', 'REDE_BACKLINKS_2026_x8KpL2mN9qR5tW7yZ3aB6cD4eF1gH0j');
}