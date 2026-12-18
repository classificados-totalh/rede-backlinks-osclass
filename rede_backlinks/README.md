# 🔗 Rede de Backlinks para Osclass

Um sistema completo de **troca automática de backlinks** entre sites Osclass.

## 📖 O que é?

O **Rede de Backlinks** permite que sites Osclass se conectem em uma rede e exibam links uns dos outros automaticamente. É uma forma inteligente de:

- ✅ Aumentar a visibilidade do seu site
- ✅ Gerar tráfego de outros sites parceiros
- ✅ Melhorar o SEO através de menções cruzadas
- ✅ Participar de uma comunidade de sites de classificados

## 🎯 Como funciona?


1. Cada site se registra na **API Central** com sua URL, título e descrição.
2. A API retorna uma **chave única** para o site.
3. Os sites exibem os links uns dos outros automaticamente (rodapé ou sidebar).
4. **Todos ganham tráfego** e **menções cruzadas**.

## 🚀 Funcionalidades

- ✅ Registro automático na rede
- ✅ Chave de API única por site
- ✅ Exibição no rodapé (slider animado)
- ✅ Widget para sidebar (via HTML personalizado)
- ✅ Cache inteligente (evita sobrecarga da API)
- ✅ Painel admin para o dono da rede
- ✅ Sistema de banimento de sites suspeitos
- ✅ Suporte a sites VIP (para futuros backlinks `dofollow`)

## 📦 O que está incluído?

📦 Pacote:
├── plugin-cliente/ → Plugin para instalar no Osclass
├── api-central/ → API para hospedar no seu servidor
├── README.md → Este documento
├── INSTALL.md → Guia de instalação passo a passo
└── CHANGELOG.md → Histórico de versões


## 🔧 Requisitos

- **Osclass 3.x ou superior** (testado no 8.x)
- **PHP 7.0 ou superior**
- **MySQL 5.6 ou superior**
- **cURL habilitado** no PHP
- Acesso ao **painel de hospedagem** (cPanel, etc.)

## 📥 Instalação

Veja o arquivo **[INSTALL.md](INSTALL.md)** para instruções detalhadas.

## 🎨 Como usar

### Para o dono do site (cliente):

1. Instale o plugin no Osclass dele.
2. Configure a URL, Título e Descrição.
3. Salve — o site já está na rede.
4. Os links aparecem automaticamente no rodapé.

### Para o dono da rede (você):

1. Hospede a API no seu servidor.
2. Divulgue o plugin gratuitamente.
3. Gerencie os sites pelo painel admin.

## 🔒 Segurança

- Chave mestra para proteger a API
- Chave única por site (para banir individualmente)
- Cache para evitar sobrecarga
- Painel admin com autenticação

## 💡 Roadmap (Próximas versões)

- [ ] Plugin de artigos com backlinks `dofollow`
- [ ] Sistema VIP com assinatura
- [ ] Estatísticas de cliques
- [ ] Verificação automática de sites online
- [ ] Múltiplos idiomas

## 🤝 Contribuindo

Este é um projeto open-source. Contribuições são bem-vindas!

- Reporte bugs
- Sugira melhorias
- Envie pull requests

## 📄 Licença

GPL v3 — veja o arquivo [LICENSE.md](LICENSE.md) para mais detalhes.

## 🙏 Agradecimentos

- À comunidade Osclass
- A todos que testaram e ajudaram a melhorar

## 📞 Suporte

- **Documentação:** [INSTALL.md](INSTALL.md)
- **FAQ:** Veja abaixo
- **Issues:** Reporte no GitHub

---

## ❓ FAQ

### O plugin é realmente grátis?

Sim! O plugin da **Rede de Backlinks** é 100% gratuito. No futuro, teremos um **plugin de artigos com backlinks `dofollow`** (pago).

### Preciso ter conhecimento técnico?

Para instalar o plugin, não. Basta seguir o guia de instalação. Mas para hospedar a **API central**, é recomendado ter conhecimentos básicos de hospedagem.

### Quantos sites posso ter na minha rede?

Não há limite! Você pode ter 10, 100 ou 1000 sites na rede.

### Os links são `dofollow`?

Os links do rodapé são **`nofollow`** por segurança (evita penalidades do Google). Para links **`dofollow`**, será necessário o plugin de artigos (em desenvolvimento).

### Como ganho dinheiro com isso?

Você pode:
1. **Criar sua própria rede** e cobrar para outros sites participarem.
2. **Vender o plugin de artigos** com backlinks `dofollow`.
3. **Oferecer serviços de SEO** usando a rede.

### O que acontece se um site sair da rede?

Os links dele deixam de aparecer automaticamente. Você pode removê-lo pelo painel admin.

### Posso usar em vários sites meus?

Sim! Cada site seu é um membro da rede, como qualquer outro.