<?php
// AcheLinks — biblioteca da área administrativa (pedido 235)
declare(strict_types=1);
session_set_cookie_params(['lifetime'=>0,'path'=>'/admin/','secure'=>true,'httponly'=>true,'samesite'=>'Lax']);
session_start();

function al_root(): string { return dirname(__DIR__); }
function al_data_dir(): string { $d = al_root() . '/data'; if (!is_dir($d)) mkdir($d, 0755, true); return $d; }
function al_admin_data(): string { $d = __DIR__ . '/data'; if (!is_dir($d)) mkdir($d, 0755, true); return $d; }
function al_hash_file(): string { return al_admin_data() . '/password_hash.txt'; }
function al_has_password(): bool { return is_file(al_hash_file()) && trim((string)file_get_contents(al_hash_file())) !== ''; }
function al_set_password(string $p): void { file_put_contents(al_hash_file(), password_hash($p, PASSWORD_DEFAULT)); @chmod(al_hash_file(), 0600); }
function al_check_password(string $p): bool { return al_has_password() && password_verify($p, trim((string)file_get_contents(al_hash_file()))); }
function al_logged(): bool { return !empty($_SESSION['al_admin']); }
function al_csrf(): string { if (empty($_SESSION['al_csrf'])) $_SESSION['al_csrf'] = bin2hex(random_bytes(16)); return $_SESSION['al_csrf']; }
function al_csrf_ok(): bool { return isset($_POST['csrf']) && hash_equals($_SESSION['al_csrf'] ?? '', (string)$_POST['csrf']); }
function al_h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function al_read_json(string $file, array $fallback): array {
    $path = al_data_dir() . '/' . $file;
    if (!is_file($path)) { al_write_json($file, $fallback); return $fallback; }
    $d = json_decode((string)file_get_contents($path), true);
    return is_array($d) ? $d : $fallback;
}
function al_write_json(string $file, array $data): void {
    file_put_contents(al_data_dir() . '/' . $file, json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
}
function al_default_sites(): array {
    return [['id'=>'grupos-whatsapp','name'=>'Grupos WhatsApp','desc'=>'Links atualizados todos os dias','url'=>'https://gruposwhatsapp.achelinks.com.br/','color'=>'#0f9d4c','status'=>'ativo','icon'=>'whatsapp','logo'=>'']];
}
function al_sites(): array { return al_read_json('sites.json', al_default_sites()); }
function al_banners(): array { return al_read_json('banners.json', []); }
function al_valid_url(string $u): bool { return $u === '' || (bool)preg_match('#^https?://#i', $u); }
function al_valid_color(string $c): bool { return (bool)preg_match('/^#[0-9a-fA-F]{6}$/', $c); }
function al_upload_image(array $file, string $subdir): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? 1) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > 5 * 1024 * 1024) return '__error__';
    $info = @getimagesize($file['tmp_name']);
    if (!$info) return '__error__';
    $map = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp', IMAGETYPE_GIF=>'gif'];
    if (!isset($map[$info[2]])) return '__error__';
    $dir = al_root() . '/' . $subdir; if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = $subdir . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $map[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) return '__error__';
    return '/' . $subdir . '/' . $name;
}
function al_delete_public_file(string $url): void {
    if (preg_match('#^/(banners|logos)/[A-Za-z0-9._-]+$#', $url)) { $p = al_root() . $url; if (is_file($p)) @unlink($p); }
}
function al_move(array $items, string $id, int $dir): array {
    foreach ($items as $i => $it) {
        if (($it['id'] ?? '') === $id) {
            $j = $i + $dir; if ($j < 0 || $j >= count($items)) return $items;
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]]; return $items;
        }
    }
    return $items;
}
