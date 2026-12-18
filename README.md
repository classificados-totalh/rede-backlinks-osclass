# 🔗 Rede de Backlinks - Classificados TotalH

Um sistema completo e gratuito de **troca automática de backlinks** para sites de classificados e projetos digitais, mantido pelo [Classificados TotalH](https://classificados-totalh.com.br/).

[![License: GPL v3](https://img.shields.io/badge/License-GPLv3-blue.svg)](https://www.gnu.org/licenses/gpl-3.0)
[![Osclass](https://img.shields.io/badge/Osclass-3.x%20--%208.x-green.svg)](https://osclass-classifieds.com/)
[![Status](https://img.shields.io/badge/Status-Ativo-success.svg)]()

## 📖 O que é a Rede de Backlinks?

A **Rede de Backlinks** é uma iniciativa open-source que permite que sites se conectem em uma rede mútua para exibir links uns dos outros automaticamente. É uma forma inteligente, segura e gratuita de:

- ✅ Aumentar a visibilidade do seu site
- ✅ Gerar tráfego qualificado de sites parceiros
- ✅ Melhorar o SEO através de menções cruzadas (`nofollow` por padrão)
- ✅ Participar de uma comunidade de sites de classificados e conteúdo

## 🌐 Compatibilidade de Plataformas

**O plugin oficial foi desenvolvido e é mantido exclusivamente para a plataforma Osclass.** No entanto, a rede aceita sites de outras plataformas, desde que cumpram as [regras da rede](REGRAS.md):

| Plataforma | Suporte ao Plugin | Participação na Rede |
|------------|-------------------|----------------------|
| **Osclass** (3.x até 8.x) | ✅ Plugin Nativo | ✅ Sim |
| **WordPress** | ❌ (em desenvolvimento) | ✅ Sim (via API/Widget) |
| **Joomla** | ❌ (em desenvolvimento) | ✅ Sim (via API/Widget) |
| **Laravel** | ❌ (em desenvolvimento) | ✅ Sim (via API/Widget) |
| Outros CMS | ❌ | ✅ Sim (via API/Widget) |

> **Nota:** Sites de outras plataformas podem se cadastrar manualmente na rede usando os endpoints da API ou o código de widget gerado no painel. O plugin nativo para WordPress/Joomla/Laravel está no roadmap para futuras versões.

## 🚀 Funcionalidades

- ✅ Registro automático na rede
- ✅ Chave de API única por site (segurança e banimento individual)
- ✅ Exibição no rodapé (slider animado)
- ✅ Widget para sidebar (via HTML/JSON)
- ✅ Cache inteligente (evita sobrecarga da API)
- ✅ Painel admin para o cliente gerenciar seus sites
- ✅ Sistema de banimento de sites suspeitos
- ✅ Diagnóstico e autocorreção automática de chaves
- ✅ Limite de 3 sites por conta (configurável)
- ✅ Suporte a sites VIP (para futuros backlinks `dofollow`)

## 📦 Estrutura do Repositório

```text
rede-backlinks/
├── plugin-cliente/          # Código do plugin Osclass (para distribuição)
│   └── rede_backlinks/
│       ├── index.php        # Registro do plugin e hooks
│       ├── config.php       # Configuração central (chave mestra)
│       ├── render.php       # Renderização do banner no rodapé
│       ├── salvar.php       # Cadastro de sites na API
│       ├── widget-json.php  # Endpoint JSON para widgets
│       └── admin/
│           ├── configure.php    # Painel do cliente
│           ├── diagnostico.php  # Diagnóstico e autocorreção
│           ├── regras.php       # Modal de regras
│           └── plugins-button.php
├── api-central/             # Código da API central (servidor)
├── README.md                # Este documento
├── INSTALL.md               # Guia de instalação do plugin
├── INSTALL_API.md           # Guia de instalação da API (apenas mantenedor)
├── CONTRIBUTING.md          # Guia de contribuição
├── FAQ.md                   # Perguntas frequentes
├── REGRAS.md                # Regras e termos de participação
├── LICENSE.md               # Licença GPL v3
└── CHANGELOG.md             # Histórico de versões

## ❤️ Apoie o Projeto

O **Rede de Backlinks** é 100% gratuito e open-source. Se ele te ajudou, considere apoiar o Classificados TotalH de alguma forma:

- 🌟 **Divulgue nosso site:** [Classificados TotalH](https://classificados-totalh.com.br/)
- 📰 **Seja Blogueiro Parceiro:** [Publique artigos no nosso blog](https://classificados-totalh.com.br/blogueiro-parceiro-p34)
- 💰 **Faça uma doação voluntária:** [Vakinha - Ajude o Classificados TotalH a Decolar](https://www.vakinha.com.br/vaquinha/preciso-de-ajuda-para-divulgacao-do-meu-site)
- 📖 **Leia e compartilhe nosso artigo:** [Ajude o Classificados TotalH a Decolar](https://classificados-totalh.com.br/blog/article/ajude-o-classificados-totalh-a-decolar-b5)
- 🚀 **Página de Apoio:** [Apoie o Nosso Projeto](https://classificados-totalh.com.br/apoie-o-nosso-projeto-p36)

> *O projeto continuará gratuito para todos, independentemente de doações. Muito obrigado pelo apoio!* 🙏

## 🤝 Contribuindo

Este é um projeto open-source. Contribuições são muito bem-vindas!

- Reporte bugs abrindo uma [Issue](https://github.com/classificados-totalh/rede-backlinks/issues)
- Sugira melhorias com a tag `enhancement`
- Envie Pull Requests seguindo o guia em [CONTRIBUTING.md](CONTRIBUTING.md)

## 📄 Licença

GPL v3 — veja o arquivo [LICENSE.md](LICENSE.md) para mais detalhes.

## 🙏 Agradecimentos

- À comunidade Osclass
- A todos que testaram, ajudaram a melhorar e apoiam o projeto
- Aos sites parceiros que fazem a rede acontecer

## 📞 Suporte

- **Documentação:** [INSTALL.md](INSTALL.md) e [FAQ.md](FAQ.md)
- **Regras da Rede:** [REGRAS.md](REGRAS.md)
- **Issues:** [Abra uma issue no GitHub](https://github.com/classificados-totalh/rede-backlinks/issues)
