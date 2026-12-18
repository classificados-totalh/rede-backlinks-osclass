<?php
if (!defined('ABS_PATH')) {
    exit('ABS_PATH não está definido.');
}
?>
<script>
window.addEventListener('load', function() {
    setTimeout(function() {
        var linhas = document.querySelectorAll('table tr');
        linhas.forEach(function(linha) {
            if (linha.innerHTML.indexOf('Rede de Backlinks') !== -1) {
                var celulaConfigure = linha.querySelector('td.col-configure');
                
                if (celulaConfigure && celulaConfigure.innerHTML.indexOf('Configure') === -1) {
                    var botao = document.createElement('a');
                    botao.href = '<?php echo osc_admin_render_plugin_url('rede_backlinks/admin/configure.php'); ?>';
                    botao.textContent = 'Configure';
                    
                    celulaConfigure.innerHTML = '';
                    celulaConfigure.appendChild(botao);
                }
            }
        });
    }, 100);
});
</script>