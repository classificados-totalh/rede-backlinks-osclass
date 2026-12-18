# ❓ Perguntas Frequentes

## Geral

### O plugin é grátis?
Sim! O plugin da Rede de Backlinks é 100% gratuito e open-source.

### Preciso saber programar?
Não. Basta seguir o guia de instalação. Mas para hospedar a API, é bom ter conhecimentos básicos de hospedagem.

### Funciona em qualquer versão do Osclass?
Testado no Osclass 3.x até 8.x. Deve funcionar em versões futuras.

## Rede de Backlinks

### Quantos sites posso ter na rede?
Ilimitado.

### Os links são `dofollow`?
Os links do rodapé são `nofollow` (para segurança). Para `dofollow`, use o plugin de artigos (em desenvolvimento).

### O que acontece se um site sair da rede?
Os links dele deixam de aparecer automaticamente.

### Posso banir um site?
Sim, pelo painel admin da rede.

## Segurança

### O que é a chave mestra?
É uma chave secreta que protege a API. Só quem tem essa chave pode cadastrar sites.

### E se alguém descobrir a chave?
Você pode trocá-la em todos os arquivos. Os sites continuarão funcionando se você atualizar a chave no plugin também.

### Como banir um site?
Acesse o painel admin da rede (`/api/admin.php?chave_mestra=...`) e clique em "Banir".

## SEO

### Isso melhora meu SEO?
Sim, indiretamente. Os links `nofollow` geram tráfego e menções cruzadas.

### Vou ser penalizado pelo Google?
Não, porque usamos `nofollow` no rodapé. É uma prática segura.

### Quando terei links `dofollow`?
No futuro, com o plugin de artigos (pago).