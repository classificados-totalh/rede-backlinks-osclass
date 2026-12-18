# 📥 Guia de Instalação

Este guia mostra como instalar o **Rede de Backlinks** no seu Osclass.

## 📋 Pré-requisitos

- Osclass instalado e funcionando
- Acesso ao painel de hospedagem (cPanel) ou FTP
- Acesso ao admin do Osclass

**⚠️ IMPORTANTE:** Você **NÃO precisa** mexer no banco de dados. O plugin cria a tabela automaticamente.

---

## 🎯 Visão Geral

A instalação é dividida em **2 partes simples**:

1. **Enviar os arquivos do plugin** para o seu servidor.
2. **Ativar e configurar** o plugin no admin do Osclass.

**Tempo estimado:** 5 minutos.

---

## Parte 1: Enviar os arquivos

### Passo 1.1: Acessar o servidor

Acesse o **Gerenciador de Arquivos do cPanel** ou conecte via **FTP**.

### Passo 1.2: Navegar até a pasta de plugins

Vá até: /oc-content/plugins/


> **Dica:** Essa pasta fica dentro da instalação do seu Osclass.

### Passo 1.3: Enviar a pasta do plugin

Envie a pasta **`rede_backlinks/`** para dentro de `plugins/`.

**A estrutura deve ficar assim:**
/oc-content/plugins/
└── rede_backlinks/
├── index.php
├── render.php
├── salvar.php
├── widget-json.php
└── admin/
├── configure.php
└── plugins-button.php

text

---

## Parte 2: Ativar o plugin

### Passo 2.1: Acessar o admin do Osclass

Entre no painel admin do seu Osclass:
https://seusite.com/oc-admin/

text

### Passo 2.2: Ir para Plugins

No menu lateral, clique em **Plugins → Gerenciar Plugins**.

### Passo 2.3: Ativar o plugin

Procure por **"Rede de Backlinks"** na lista.

- Clique em **Instalar**.
- Depois clique em **Ativar**.

**O que acontece automaticamente:**
- ✅ A tabela `osd2_rede_backlinks` é criada no seu banco de dados.
- ✅ O menu "Rede de Backlinks" aparece na barra lateral.
- ✅ O botão "Configure" aparece na lista de plugins.

**Você NÃO precisa fazer nada no banco de dados.** 🙌

---

## Parte 3: Configurar o plugin

### Passo 3.1: Acessar as configurações

No admin do Osclass:

- Clique em **Rede de Backlinks** na barra lateral.
- Ou clique em **Configure** na lista de plugins.

### Passo 3.2: Preencher os dados

Preencha os 3 campos:

| Campo | Exemplo | Descrição |
|-------|---------|-----------|
| **URL do seu site** | `https://seusite.com` | O endereço do seu Osclass |
| **Título do seu site** | `Meu Site de Classificados` | O nome do seu site |
| **Descrição do seu site** | `O melhor site de classificados do Brasil` | Uma breve descrição |

### Passo 3.3: Salvar

Clique em **"Salvar e Registrar na Rede"**.

**O que acontece automaticamente:**
- ✅ O plugin envia seus dados para a API da rede.
- ✅ Você recebe uma **chave de API** única.
- ✅ A chave é salva no seu banco de dados.
- ✅ Seu site já está na rede!

**A chave de API aparece na tela** (uma caixa azul com um código longo). **Guarde-a!** Ela identifica seu site na rede.

### Passo 3.4: Verificar o rodapé

Acesse a página inicial do seu site:
https://seusite.com

text

Role até o rodapé. Os links dos parceiros devem aparecer em um **slider animado**. 🎉

---

## 🎨 Opcional: Widget na Sidebar

Se você quer exibir os links na **sidebar** (barra lateral) em vez do rodapé:

### Passo 1: Copiar o código

1. Volte para **Rede de Backlinks → Configurações**.
2. Role até a seção **"Onde Exibir os Links"**.
3. Copie o código da **"Barra Lateral"** (clique em "📋 Copiar").

### Passo 2: Colar no widget

1. No admin do Osclass, vá em **Aparência → Widgets**.
2. Procure por **"Custom HTML"** (ou "HTML Personalizado").
3. Cole o código no campo de texto.
4. Selecione **Footer** ou **Header** no hook.
5. Clique em **Salvar**.

### Passo 3: Verificar

Acesse o site. O widget deve aparecer na sidebar. 🎉

---

## ⚙️ Configurações Avançadas (Opcional)

### Alterar o tempo de cache

No arquivo `rede_backlinks/render.php`, edite:

```php
$cache_tempo = 3600; // 1 hora (em segundos)
Sugestões:

1800 = 30 minutos

3600 = 1 hora (padrão)

7200 = 2 horas

21600 = 6 horas

Alterar a velocidade do slider
No arquivo rede_backlinks/render.php:

php
$velocidade_slider = 3000; // 3 segundos
Alterar a quantidade de sites por slide
php
$sites_por_vez = 3; // Quantidade de sites exibidos por vez
🐛 Problemas Comuns
❌ O plugin não aparece na lista
Causa: Arquivos no lugar errado.

Solução: Verifique se a pasta rede_backlinks/ está em /oc-content/plugins/.

❌ O botão "Configure" não aparece
Causa: Arquivo plugins-button.php não está sendo carregado.

Solução: Verifique se o arquivo está em rede_backlinks/admin/.

❌ Erro "Acesso negado. Chave mestra inválida."
Causa: A chave mestra do plugin está diferente da chave da API.

Solução: Verifique com o dono da rede se a chave mestra está correta nos arquivos salvar.php, render.php e widget-json.php.

❌ Os links não aparecem no rodapé
Causa: Cache ou chave inválida.

Solução:

Verifique se a chave de API está salva no banco (tabela osd2_rede_backlinks).

Limpe o cache (recarregue a página com Ctrl+F5).

Se persistir, contate o suporte.

❌ Erro 500 ao salvar
Causa: cURL desabilitado no PHP ou erro de conexão.

Solução:

Verifique se o cURL está habilitado no PHP.

Contate o suporte da rede.

📞 Suporte
Se tiver problemas:

Leia este guia novamente.

Veja o README.md (documentação principal).

Contate o suporte da rede.

✅ Checklist Final
Após a instalação, verifique:

□ A pasta rede_backlinks/ está em oc-content/plugins/.
□ O plugin está ativo no admin do Osclass.
□ O menu "Rede de Backlinks" aparece na barra lateral.
□ Os dados do site foram salvos (URL, Título, Descrição).
□ A chave de API foi gerada.
□ Os links aparecem no rodapé do site.
□ (Opcional) O widget aparece na sidebar.
Se todos os itens acima estiverem OK, a instalação foi bem-sucedida! 🎉

Bem-vindo à Rede de Backlinks! 🚀

text

---

## 📄 E o INSTALL_API.md (só para VOCÊ):

Crie um **documento separado** só para você (o dono da rede). Esse documento **não vai no pacote do cliente**.

```markdown
# 📥 Guia de Instalação da API Central

**⚠️ Este documento é apenas para o DONO DA REDE.**

## 📋 Pré-requisitos

- Osclass instalado e funcionando (na sua hospedagem)
- Acesso ao painel de hospedagem (cPanel)
- Acesso ao phpMyAdmin
- Acesso ao gerenciador de arquivos (FTP ou cPanel)

---

## Passo 1: Criar a pasta `api`

Na raiz do seu site Osclass, crie uma pasta chamada `api`.

## Passo 2: Enviar os arquivos da API

Envie os arquivos para dentro de `/api/`:
/api/
├── config.php
├── registrar.php
├── listar.php
└── admin.php

text

## Passo 3: Criar a tabela no banco

Acesse o **phpMyAdmin**, selecione o banco do seu Osclass e execute:

```sql
CREATE TABLE IF NOT EXISTS `rede_sites` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `url` VARCHAR(255) NOT NULL,
    `titulo` VARCHAR(255) NOT NULL,
    `descricao` TEXT,
    `chave_api` VARCHAR(64) NOT NULL,
    `status` TINYINT(1) DEFAULT 1,
    `vip` TINYINT(1) DEFAULT 0,
    `data_cadastro` DATETIME DEFAULT CURRENT_TIMESTAMP
);
Passo 4: Configurar a chave mestra
Abra o arquivo api/config.php e edite:

php
define('REDE_BACKLINKS_MASTER_KEY', 'SUA_CHAVE_MESTRA_AQUI');
Gere uma chave forte em: https://www.random.org/strings/

Use a mesma chave nos 3 arquivos do plugin cliente:

rede_backlinks/salvar.php

rede_backlinks/render.php

rede_backlinks/widget-json.php

Passo 5: Testar a API
Acesse no navegador:

text
https://seusite.com/api/listar.php
Esperado: {"status":"erro","mensagem":"Acesso negado. Chave mestra inválida."}

Passo 6: Acessar o painel admin
text
https://seusite.com/api/admin.php?chave_mestra=SUA_CHAVE
Você verá o painel com todos os sites da rede.

Passo 7: Distribuir o plugin
Agora você pode distribuir o plugin cliente (rede_backlinks/) gratuitamente para outros donos de sites Osclass.

text

---

## 🎯 O que mudou:

| Antes | Agora |
|-------|-------|
| Um `INSTALL.md` só | **Dois documentos separados** |
| Misturava API + Plugin | Cada um tem seu público |
| Cliente confuso | Cliente só vê o que precisa |
| Você com a parte da API | Você tem um guia exclusivo |

---

## 📦 Estrutura final do pacote de distribuição:
📦 rede-backlinks-v1.0/
├── 📄 README.md ← Para o cliente
├── 📄 INSTALL.md ← Para o cliente
├── 📄 CHANGELOG.md ← Para o cliente
├── 📄 LICENSE.md ← Para o cliente
│
├── 📁 plugin-cliente/ ← O que o cliente baixa
│ └── rede_backlinks/
│ ├── index.php
│ ├── render.php
│ ├── salvar.php
│ ├── widget-json.php
│ └── admin/
│ ├── configure.php
│ └── plugins-button.php
│
└── 📄 INSTALL_API.md ← SÓ PARA VOCÊ (não distribuir!)

text

---

## ⚠️ Importante:

O arquivo **`INSTALL_API.md`** **NÃO vai no pacote de distribuição**. É só para você usar como referência pessoal.

O pacote que o cliente baixa deve conter apenas:
- `README.md`
- `INSTALL.md`
- `CHANGELOG.md`
- `LICENSE.md`
- `plugin-cliente/`

---

**Agora sim está correto!** 🎯

**Quer que eu continue com os outros documentos?** Já temos:
- ✅ `README.md`
- ✅ `INSTALL.md` (corrigido)
- ✅ `INSTALL_API.md` (só para você)
- ⏳ `CHANGELOG.md`
- ⏳ `LICENSE.md`
- ⏳ `CONTRIBUTING.md` (opcional)

**Me diga se quer que eu continue ou se quer ajustar algo!** 🚀
