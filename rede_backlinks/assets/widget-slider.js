(function() {
    // Evita executar mais de uma vez se o script for incluído em duplicidade
    if (window.__redeBacklinksWidgetLoaded) return;
    window.__redeBacklinksWidgetLoaded = true;

    var container = document.getElementById("rede-widget-container");
    if (!container) return;

    // Descobre automaticamente a URL base do plugin (funciona em qualquer site cliente)
    var scripts = document.getElementsByTagName("script");
    var baseUrl = "";
    for (var i = 0; i < scripts.length; i++) {
        if (scripts[i].src && scripts[i].src.indexOf("widget-slider.js") !== -1) {
            baseUrl = scripts[i].src.replace("widget-slider.js", "");
            break;
        }
    }
    if (!baseUrl) {
        console.log("Rede Backlinks: não foi possível determinar a URL do plugin.");
        return;
    }

    var qtdExibir = 5;     // Quantos links aparecem por vez
    var intervalo = 1000;  // 1 segundo (1000 ms)

    fetch(baseUrl + "widget-json.php")
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.status !== "ok" || !data.sites || data.sites.length === 0) return;

        var todosSites = data.sites;

        function embaralhar(array) {
            var arr = array.slice();
            for (var i = arr.length - 1; i > 0; i--) {
                var j = Math.floor(Math.random() * (i + 1));
                var temp = arr[i];
                arr[i] = arr[j];
                arr[j] = temp;
            }
            return arr;
        }

        function renderizar() {
            var selecionados = embaralhar(todosSites).slice(0, qtdExibir);
            var html = '<div style="background:#f9f9f9;padding:20px;border-radius:8px;border:1px solid #e0e0e0;margin-bottom:20px;">';
            html += '<h4 style="margin:0 0 15px 0;color:#333;font-size:15px;font-weight:600;text-align:center;padding-bottom:10px;border-bottom:1px solid #e0e0e0;">🌐 Parceiros da Rede</h4>';
            html += '<ul style="list-style:none;padding:0;margin:0;">';
            selecionados.forEach(function(site) {
                html += '<li style="margin-bottom:10px;"><a href="' + site.url + '" target="_blank" rel="nofollow" style="display:block;padding:10px 15px;background:#fff;color:#0066cc;text-decoration:none;font-size:13px;font-weight:500;border-radius:6px;border:1px solid #e0e0e0;text-align:center;">' + site.titulo + '</a></li>';
            });
            html += '</ul></div>';
            container.innerHTML = html;
        }

        renderizar();
        setInterval(renderizar, intervalo);
    })
    .catch(function(e) { console.log("Rede Backlinks:", e); });
})();
