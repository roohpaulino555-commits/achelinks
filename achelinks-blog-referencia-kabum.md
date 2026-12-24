# Blog AcheLinks — referência: Blog KaBuM! (pedido nº 207, dono, 2026-12-24)

Análise de https://blog.kabum.com.br/ (conferida em 2026-12-24) e como o formato foi adaptado para o Blog AcheLinks:

## Estrutura do Blog KaBuM!
1. **Destaques grandes no topo** — matéria principal com imagem grande, etiqueta da categoria sobre a imagem e título forte; ao lado, destaques menores no mesmo formato.
2. **Últimas notícias** — grade de cartões, sempre com capa, etiqueta da categoria e título.
3. **Mais lidas** — lista numerada (1, 2, 3, 4) com miniatura, etiqueta e título.
4. **Seções por assunto** (Hardware, Playstation, Nintendo, GTA, Reviews…) — cada seção abre com uma matéria grande e continua com cartões menores do mesmo assunto.
5. **Visual "imagem primeiro"** — nenhum cartão sem imagem; a imagem vem antes do título em tudo.

## Adaptação para a AcheLinks
- Assuntos atuais: **WhatsApp** (frente ativa), **Achadinhos** e **Tecnologia** (artigos já publicados).
- Aplicado na página inicial (seção Blog) e em `/blog.html`: Destaques → Últimas → Mais lidas → seções por assunto.
- Paleta e identidade próprias da AcheLinks (verde WhatsApp) mantidas; só o formato/estrutura segue a referência.

## REGRA DURA — imagem em todo artigo (dono, 2026-12-24)
- **TODO artigo tem imagem: capa obrigatória + imagem(ns) no texto. Artigo sem imagem NÃO publica.**
- As imagens são geradas pelo Salem na conversa **Criador de Sites** e enviadas para o espaço aplicar — o espaço não gera imagem sozinho (fluxo de mídia já combinado).
- No ciclo diário: quando um artigo precisar de imagem, o sistema pede na conversa Criador de Sites e aplica a imagem que voltar, amarrada àquele artigo (capa em `/imagens/<artigo>-capa.webp` e interna em `/imagens/<artigo>-interna.webp`).
- Antes de publicar qualquer artigo, conferir: capa existe, imagem interna existe e os dois arquivos estão em `/imagens/`. Se faltar imagem, o artigo espera — não publica sem.
