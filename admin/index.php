<?php
// AcheLinks — Área administrativa do blog (pedido 235)
// Só o dono: define a própria senha aqui no site na primeira vez.
require __DIR__ . '/lib.php';
$msg = ''; $err = '';

if (isset($_GET['sair'])) { $_SESSION = []; session_destroy(); header('Location: /admin/'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!al_csrf_ok()) { $err = 'Sessão expirada. Tente de novo.'; }
    else {
        $act = $_POST['act'] ?? '';
        if ($act === 'setup' && !al_has_password()) {
            $p = (string)($_POST['password'] ?? ''); $p2 = (string)($_POST['password2'] ?? '');
            if (strlen($p) < 8) $err = 'A senha precisa ter pelo menos 8 caracteres.';
            elseif ($p !== $p2) $err = 'As senhas não conferem.';
            else { al_set_password($p); $_SESSION['al_admin'] = true; $msg = 'Senha criada e área liberada. Guarde bem a sua senha.'; }
        } elseif ($act === 'login' && al_has_password()) {
            if (al_check_password((string)($_POST['password'] ?? ''))) { session_regenerate_id(true); $_SESSION['al_admin'] = true; header('Location: /admin/'); exit; }
            $err = 'Senha incorreta.';
        } elseif (!al_logged()) { $err = 'Faça login primeiro.'; }
        elseif ($act === 'change_password') {
            if (!al_check_password((string)($_POST['current'] ?? ''))) $err = 'Senha atual incorreta.';
            elseif (strlen((string)($_POST['newpass'] ?? '')) < 8) $err = 'A nova senha precisa ter pelo menos 8 caracteres.';
            elseif (($_POST['newpass'] ?? '') !== ($_POST['newpass2'] ?? '')) $err = 'As novas senhas não conferem.';
            else { al_set_password((string)$_POST['newpass']); $msg = 'Senha alterada.'; }
        } elseif ($act === 'site_add' || $act === 'site_save') {
            $name = trim((string)($_POST['name'] ?? '')); $url = trim((string)($_POST['url'] ?? ''));
            $color = trim((string)($_POST['color'] ?? '#2563eb')); $status = ($_POST['status'] ?? 'ativo') === 'breve' ? 'breve' : 'ativo';
            if ($name === '') $err = 'Dê um nome ao site.';
            elseif (!al_valid_url($url)) $err = 'Link inválido: use um endereço começando com https://';
            elseif (!al_valid_color($color)) $err = 'Cor inválida.';
            else {
                $sites = al_sites();
                $logo = null;
                if (isset($_FILES['logo'])) { $logo = al_upload_image($_FILES['logo'], 'logos'); if ($logo === '__error__') $err = 'Logo inválida: use JPG, PNG, WebP ou GIF de até 5 MB.'; }
                if (!$err) {
                    if ($act === 'site_add') {
                        $sites[] = ['id'=>bin2hex(random_bytes(6)),'name'=>$name,'desc'=>trim((string)($_POST['desc'] ?? '')),'url'=>$url,'color'=>$color,'status'=>$status,'icon'=>'','logo'=>$logo ?: ''];
                        $msg = 'Site cadastrado na faixa Nossos sites.';
                    } else {
                        foreach ($sites as &$s) if (($s['id'] ?? '') === ($_POST['id'] ?? '')) {
                            $s['name']=$name; $s['desc']=trim((string)($_POST['desc'] ?? '')); $s['url']=$url; $s['color']=$color; $s['status']=$status;
                            if ($logo) { al_delete_public_file((string)($s['logo'] ?? '')); $s['logo']=$logo; }
                        } unset($s); $msg = 'Site atualizado.';
                    }
                    al_write_json('sites.json', $sites);
                }
            }
        } elseif ($act === 'site_delete') {
            $sites = al_sites(); $id = $_POST['id'] ?? '';
            foreach ($sites as $s) if (($s['id'] ?? '') === $id) al_delete_public_file((string)($s['logo'] ?? ''));
            $sites = array_filter($sites, fn($s) => ($s['id'] ?? '') !== $id);
            al_write_json('sites.json', $sites); $msg = 'Site removido da faixa.';
        } elseif ($act === 'site_move') {
            al_write_json('sites.json', al_move(al_sites(), (string)($_POST['id'] ?? ''), (int)($_POST['dir'] ?? 0)));
            header('Location: /admin/#sites'); exit;
        } elseif ($act === 'banner_add') {
            $up = isset($_FILES['image']) ? al_upload_image($_FILES['image'], 'banners') : null;
            $link = trim((string)($_POST['link'] ?? ''));
            if (!$up || $up === '__error__') $err = 'Envie uma imagem de banner válida (JPG, PNG, WebP ou GIF, até 5 MB). Recomendado: 1200×400.';
            elseif (!al_valid_url($link)) $err = 'Link do banner inválido: use https:// ou deixe vazio.';
            else { $b = al_banners(); $b[] = ['id'=>bin2hex(random_bytes(6)),'image'=>$up,'title'=>trim((string)($_POST['title'] ?? '')),'link'=>$link,'active'=>isset($_POST['active'])]; al_write_json('banners.json', $b); $msg = 'Banner publicado no slide do topo do blog.'; }
        } elseif ($act === 'banner_delete') {
            $banners = al_banners(); $id = $_POST['id'] ?? '';
            foreach ($banners as $b) if (($b['id'] ?? '') === $id) al_delete_public_file((string)($b['image'] ?? ''));
            al_write_json('banners.json', array_filter($banners, fn($b) => ($b['id'] ?? '') !== $id)); $msg = 'Banner removido.';
        } elseif ($act === 'banner_toggle') {
            $banners = al_banners(); foreach ($banners as &$b) if (($b['id'] ?? '') === ($_POST['id'] ?? '')) $b['active'] = empty($b['active']); unset($b);
            al_write_json('banners.json', $banners); header('Location: /admin/#banners'); exit;
        } elseif ($act === 'banner_move') {
            al_write_json('banners.json', al_move(al_banners(), (string)($_POST['id'] ?? ''), (int)($_POST['dir'] ?? 0)));
            header('Location: /admin/#banners'); exit;
        }
    }
}
$sites = al_logged() ? al_sites() : [];
$banners = al_logged() ? al_banners() : [];
?><!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — Blog AcheLinks</title><meta name="robots" content="noindex,nofollow">
<style>
*{box-sizing:border-box}body{margin:0;font-family:'Segoe UI',system-ui,Arial,sans-serif;background:#f6f8fb;color:#0f1e33}
.top{background:#fff;border-bottom:1px solid #e6ebf2;padding:14px 20px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.top strong{font-size:20px}.top a{margin-left:auto;color:#2563eb;font-weight:700;text-decoration:none}
.wrap{max-width:980px;margin:0 auto;padding:22px 16px 48px}
.card{background:#fff;border-radius:16px;padding:20px;box-shadow:0 3px 14px rgba(15,30,51,.07);margin-bottom:18px}
h1{font-size:26px;margin:4px 0 14px}h2{font-size:21px;margin:0 0 6px}.sub{color:#5b6b82;margin:0 0 16px;line-height:1.5}
label{display:block;font-weight:700;font-size:14px;margin:12px 0 5px}input,select{width:100%;padding:11px 12px;border:1px solid #ccd6e4;border-radius:10px;font-size:15px;background:#fff}
input[type=color]{height:46px;padding:4px}input[type=checkbox]{width:auto}
.btn{background:#2563eb;color:#fff;border:0;font-weight:800;padding:11px 20px;border-radius:999px;cursor:pointer;font-size:15px}
.btn.green{background:#0f9d4c}.btn.ghost{background:#eef4ff;color:#2563eb}.btn.red{background:#dc2626}.btn.small{padding:7px 13px;font-size:13.5px}
.msg{background:#e7f8ee;border:1px solid #9fe3b6;padding:12px 14px;border-radius:10px;margin-bottom:14px}.err{background:#fdecec;border:1px solid #f5b5b5;padding:12px 14px;border-radius:10px;margin-bottom:14px}
.row{border:1px solid #e6ebf2;border-radius:14px;padding:16px;margin-bottom:14px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;align-items:center}
.banner-thumb{width:100%;aspect-ratio:3/1;object-fit:cover;border-radius:10px;display:block;background:#edf2f7}
.badge{font-size:12px;font-weight:800;padding:4px 9px;border-radius:999px;background:#e7f8ee;color:#0f7a3c}.badge.soon{background:#fff4d6;color:#8a6d00}
@media(max-width:640px){.grid{grid-template-columns:1fr}}
</style></head><body>
<header class="top"><strong>Ache<span style="color:#2563eb">Links</span> — Admin do Blog</strong>
<?php if (al_logged()): ?><a href="/">Ver o blog</a><a href="/admin/?sair=1" style="margin-left:0">Sair</a><?php endif; ?></header>
<main class="wrap">
<?php if ($msg): ?><div class="msg"><?=al_h($msg)?></div><?php endif; ?>
<?php if ($err): ?><div class="err"><?=al_h($err)?></div><?php endif; ?>

<?php if (!al_has_password()): ?>
<section class="card"><h1>Criar a sua senha de dono</h1><p class="sub">Primeiro acesso: defina aqui, neste site, a senha da área administrativa. Ela fica guardada de forma protegida no servidor e só você entra com ela.</p>
<form method="post"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="setup">
<label>Nova senha (mínimo 8 caracteres)<input type="password" name="password" required autocomplete="new-password"></label>
<label>Repita a senha<input type="password" name="password2" required autocomplete="new-password"></label>
<div class="actions"><button class="btn" type="submit">Criar senha e entrar</button></div></form></section>

<?php elseif (!al_logged()): ?>
<section class="card"><h1>Entrar na área administrativa</h1><p class="sub">Área só do dono do AcheLinks: sites da faixa “Nossos sites” e banners em slide no topo do blog.</p>
<form method="post"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="login">
<label>Senha do dono<input type="password" name="password" required autocomplete="current-password"></label>
<div class="actions"><button class="btn" type="submit">Entrar</button></div></form></section>

<?php else: ?>
<h1>Organize o seu blog</h1>
<p class="sub">Tudo que você salvar aqui aparece na hora em <a href="/">achelinks.com.br</a>: os sites na faixa “Nossos sites” (logo abaixo do slide) e os banners em slide no topo.</p>

<section class="card" id="banners"><h2>Banners em slide — topo do blog</h2>
<p class="sub">Suba os banners dos sites e eles passam sozinhos em slide no topo do blog (também dá pra deslizar no celular). Sem nenhum banner ativo, o slide não aparece e o blog fica como está. Recomendado: imagem larga, 1200×400.</p>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="banner_add">
<label>Imagem do banner<input type="file" name="image" accept="image/*" required></label>
<div class="grid"><div><label>Título (opcional)<input name="title" placeholder="Ex.: Grupos de WhatsApp"></label></div>
<div><label>Link ao tocar (opcional)<input name="link" placeholder="https://…"></label></div></div>
<label style="font-weight:400"><input type="checkbox" name="active" checked> Mostrar no slide</label>
<div class="actions"><button class="btn green" type="submit">Adicionar banner ao slide</button></div></form>
<?php foreach ($banners as $b): ?>
<div class="row"><img class="banner-thumb" src="<?=al_h($b['image'] ?? '')?>" alt="<?=al_h($b['title'] ?? 'Banner')?>">
<div class="actions"><span class="badge <?=!empty($b['active'])?'':'soon'?>"><?=!empty($b['active'])?'No slide':'Pausado'?></span><strong><?=al_h($b['title'] ?? '')?></strong><span><?=al_h($b['link'] ?? '')?></span></div>
<div class="actions">
<form method="post"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="banner_move"><input type="hidden" name="id" value="<?=al_h($b['id'] ?? '')?>"><input type="hidden" name="dir" value="-1"><button class="btn ghost small">↑ Antes</button></form>
<form method="post"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="banner_move"><input type="hidden" name="id" value="<?=al_h($b['id'] ?? '')?>"><input type="hidden" name="dir" value="1"><button class="btn ghost small">↓ Depois</button></form>
<form method="post"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="banner_toggle"><input type="hidden" name="id" value="<?=al_h($b['id'] ?? '')?>"><button class="btn ghost small"><?=!empty($b['active'])?'Pausar':'Mostrar'?></button></form>
<form method="post" onsubmit="return confirm('Remover este banner do slide?')"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="banner_delete"><input type="hidden" name="id" value="<?=al_h($b['id'] ?? '')?>"><button class="btn red small">Excluir</button></form>
</div></div><?php endforeach; ?>
<?php if (!$banners): ?><p class="sub">Nenhum banner ainda. Adicione o primeiro acima para o slide aparecer no topo do blog.</p><?php endif; ?>
</section>

<section class="card" id="sites"><h2>Sites da faixa “Nossos sites”</h2>
<p class="sub">Cadastre, edite, ordene e tire os sites da família. “Ativo” mostra o botão Acessar com o link; “Em breve” aparece sem link, só com o selo.</p>
<?php foreach ($sites as $s): ?>
<div class="row"><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="site_save"><input type="hidden" name="id" value="<?=al_h($s['id'] ?? '')?>">
<div class="actions" style="margin:0 0 6px"><span class="badge <?=($s['status'] ?? 'ativo')==='breve'?'soon':''?>"><?=($s['status'] ?? 'ativo')==='breve'?'Em breve':'Ativo'?></span><strong><?=al_h($s['name'] ?? '')?></strong></div>
<div class="grid"><div><label>Nome<input name="name" value="<?=al_h($s['name'] ?? '')?>" required></label></div>
<div><label>Texto curto<input name="desc" value="<?=al_h($s['desc'] ?? '')?>"></label></div>
<div><label>Link<input name="url" value="<?=al_h($s['url'] ?? '')?>" placeholder="https://…"></label></div>
<div><label>Cor do cartão<input type="color" name="color" value="<?=al_h(al_valid_color((string)($s['color'] ?? '')) ? $s['color'] : '#2563eb')?>"></label></div>
<div><label>Situação<select name="status"><option value="ativo" <?=($s['status'] ?? '')!=='breve'?'selected':''?>>Ativo (no ar)</option><option value="breve" <?=($s['status'] ?? '')==='breve'?'selected':''?>>Em breve</option></select></label></div>
<div><label>Logo (opcional, troca a atual)<?php if (!empty($s['logo'])): ?><br><img src="<?=al_h($s['logo'])?>" alt="" style="width:52px;height:52px;object-fit:cover;border-radius:10px"><?php endif; ?><input type="file" name="logo" accept="image/*"></label></div></div>
<div class="actions"><button class="btn small" type="submit">Salvar</button></div></form>
<div class="actions">
<form method="post"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="site_move"><input type="hidden" name="id" value="<?=al_h($s['id'] ?? '')?>"><input type="hidden" name="dir" value="-1"><button class="btn ghost small">↑ Antes</button></form>
<form method="post"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="site_move"><input type="hidden" name="id" value="<?=al_h($s['id'] ?? '')?>"><input type="hidden" name="dir" value="1"><button class="btn ghost small">↓ Depois</button></form>
<form method="post" onsubmit="return confirm('Tirar este site da faixa?')"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="site_delete"><input type="hidden" name="id" value="<?=al_h($s['id'] ?? '')?>"><button class="btn red small">Tirar da faixa</button></form>
</div></div><?php endforeach; ?>
<h2 style="margin-top:22px">Cadastrar site novo</h2>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="site_add">
<div class="grid"><div><label>Nome<input name="name" required placeholder="Ex.: Grupos Telegram"></label></div>
<div><label>Texto curto<input name="desc" placeholder="Ex.: Canais e grupos no Telegram"></label></div>
<div><label>Link<input name="url" placeholder="https://…"></label></div>
<div><label>Cor do cartão<input type="color" name="color" value="#2563eb"></label></div>
<div><label>Situação<select name="status"><option value="ativo">Ativo (no ar)</option><option value="breve">Em breve</option></select></label></div>
<div><label>Logo (opcional)<input type="file" name="logo" accept="image/*"></label></div></div>
<div class="actions"><button class="btn green" type="submit">Cadastrar site</button></div></form>
</section>

<section class="card"><h2>Trocar a senha</h2>
<form method="post"><input type="hidden" name="csrf" value="<?=al_h(al_csrf())?>"><input type="hidden" name="act" value="change_password">
<div class="grid"><div><label>Senha atual<input type="password" name="current" required></label></div>
<div><label>Nova senha<input type="password" name="newpass" required></label></div>
<div><label>Repita a nova senha<input type="password" name="newpass2" required></label></div></div>
<div class="actions"><button class="btn ghost" type="submit">Trocar senha</button></div></form></section>
<?php endif; ?>
</main></body></html>
