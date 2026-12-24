# Blog AcheLinks — rotina diária (pedido nº 203, dono, 2026-12-24)

A raiz achelinks.com.br é um BLOG: página principal em formato de blog, categorias por assunto e página própria para cada artigo.

## Rotina diária automática
Todo dia, sem o dono precisar pedir:
1. Pesquisar na internet o que está mais em alta nos assuntos do blog (frente ativa no momento: WhatsApp).
2. Escrever um artigo NOVO e completo (título, texto útil de verdade, fontes consultadas citadas no artigo; nada de página vazia).
3. Gerar as imagens do artigo (capa + imagem interna).
4. Publicar sozinho: página do artigo em /blog/, card na página principal e em /blog.html, e URL nova no sitemap.xml.
5. Avisar no chat principal e na conversa Criador de Sites quando sair o artigo do dia.

## Regras fixas
- Frente ativa por enquanto: SÓ WhatsApp. Achadinhos Shopee, Mundo Tech e próximos sites entram na página só quando o dono pedir, conforme os sites forem criados.
- Código do AdSense (ca-pub-8984384230879265) fica no head de todas as páginas, como está; NENHUM bloco de anúncio nas páginas.
- ads.txt da raiz: não mexer.
- Publicação pelo caminho combinado: código no GitHub roohpaulino555-commits/achelinks + hospedagem na Hostinger (Gerenciador de Arquivos).

## Reforço do pedido nº 234 (dono, 2026-12-24 19:18) — "é muito importante"
- Atualização DIÁRIA e 100% AUTOMÁTICA, sempre com as MAIORES novidades do momento no assunto ativo (por enquanto só WhatsApp). Nenhum passo manual: pesquisar, escrever o artigo completo e útil, gerar/aplicar as imagens (regra do nº 207: imagens geradas na conversa Criador de Sites e aplicadas pelo espaço; artigo sem imagem NÃO publica) e publicar sozinho no mesmo ciclo.
- Agendamento ativo: ciclo diário automático às 08:00 (America/Fortaleza), job `achelinks-blog-diario` na Central/Muse, com nova tentativa automática em caso de falha.
- Se um ciclo falhar: a Central tenta de novo e se corrige sozinha (autonomia do nº 154), registrando a falha e a correção no `CICLO-DIARIO-LOG.md`. Só chama o dono no que só ele resolve (ex.: login/captcha, confirmação no aparelho, pagamento).
- Ao fim de cada ciclo, RELATAR ao dono quantos artigos novos entraram naquele ciclo (número + títulos), no chat principal e na conversa Criador de Sites, e registrar a mesma contagem no `CICLO-DIARIO-LOG.md`.
- Antes de escrever, conferir os artigos já publicados para nunca repetir tema; se a maior novidade do dia já tiver artigo, o ciclo cobre a maior novidade seguinte ainda não publicada.

## Primeiro artigo do ciclo
- 24/12/2026 — "Mensagens programadas no WhatsApp: como agendar e não esquecer mais ninguém" (/blog/mensagens-programadas-no-whatsapp.html), tema em alta segundo a pesquisa do dia (Canaltech, 20/12/2026), com 2 imagens geradas.

## Formato do blog + regra de imagem (pedido nº 207, dono, 2026-12-24)
- Formato do blog = Blog KaBuM! adaptado (ver `achelinks-blog-referencia-kabum.md`): destaques grandes no topo (imagem + etiqueta da categoria + título forte), "Últimas" em grade de cartões com capa, "Mais lidas" numerada e seções por assunto com matéria grande + cartões menores. Visual "imagem primeiro".
- REGRA DURA: todo artigo tem imagem (capa obrigatória + imagens no texto). Artigo sem imagem NÃO publica.
- As imagens são geradas pelo Salem na conversa Criador de Sites e enviadas pro espaço aplicar (o espaço não gera imagem sozinho). No ciclo diário, quando um artigo precisar de imagem, o sistema pede na conversa Criador de Sites e aplica a que voltar, amarrada ao artigo.
- Em 2026-12-24 os 6 artigos que estavam sem imagem receberam capa + imagem interna geradas, e os 7 artigos passaram a aparecer com capa em todas as listagens.
