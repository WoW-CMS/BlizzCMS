<!doctype html>
<html lang="<?= esc(session('locale') ?? 'es') ?>">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($appName ?? 'BlizzCMS') ?></title>
<style>
:root{color-scheme:dark;font-family:system-ui,-apple-system,Segoe UI,sans-serif;background:#10151e;color:#edf1f7}
*{box-sizing:border-box}body{margin:0}a{color:#e4bd70;text-decoration:none}a:hover{text-decoration:underline}
header{background:#171f2b;border-bottom:1px solid #303b4a;padding:16px max(20px,calc((100% - 1120px)/2));display:flex;gap:20px;align-items:center;justify-content:space-between}
.brand{font-weight:800;font-size:22px;color:#e7bd68}.nav{display:flex;gap:16px;align-items:center;flex-wrap:wrap}
main{max-width:1120px;margin:0 auto;padding:28px 20px}.hero{border:1px solid #38475b;border-radius:16px;padding:44px 32px;background:linear-gradient(120deg,#26364a,#18212d);margin-bottom:28px}
.hero h1{font-size:clamp(30px,5vw,48px);margin:0 0 10px}.muted{color:#aab6c8}.grid{display:grid;grid-template-columns:minmax(0,2fr) minmax(250px,1fr);gap:24px}
.cards{display:grid;gap:16px}.card{background:#1b2431;border:1px solid #354255;border-radius:12px;padding:20px}.card h3{margin:0 0 8px}.meta{font-size:13px;color:#aab6c8}.status{display:inline-block;width:9px;height:9px;border-radius:50%;margin-right:8px;background:#d45c5c}.online{background:#4bc17b}
.slide{border-radius:12px;overflow:hidden;margin-bottom:12px}.slide img{width:100%;max-height:220px;object-fit:cover}.slide h2{margin:10px 0}.btn{display:inline-block;padding:9px 14px;background:#c69b48;color:#151515;border-radius:7px;font-weight:700}
footer{border-top:1px solid #303b4a;padding:24px;text-align:center;color:#8794a6;margin-top:32px}
@media(max-width:760px){.grid{grid-template-columns:1fr}header{align-items:flex-start;flex-direction:column}.hero{padding:30px 22px}}
</style>
</head>
<body>
<header>
<a class="brand" href="<?= site_url('/') ?>"><?= esc($appName ?? 'BlizzCMS') ?></a>
<nav class="nav">
<a href="<?= site_url('/') ?>">Inicio</a><a href="<?= site_url('news') ?>">Noticias</a>
<?php if (session('logged_in')): ?><span class="muted"><?= esc(session('nickname')) ?></span><a href="<?= site_url('logout') ?>">Salir</a>
<?php else: ?><a href="<?= site_url('login') ?>">Entrar</a><a href="<?= site_url('register') ?>">Crear cuenta</a><?php endif ?>
<a href="<?= site_url('lang/es') ?>">ES</a><a href="<?= site_url('lang/en') ?>">EN</a>
</nav>
</header>
<main>
<section class="hero">
<h1>Bienvenido a <?= esc($appName ?? 'BlizzCMS') ?></h1>
<p class="muted">Tu comunidad de World of Warcraft. Crea tu cuenta, descubre las novedades y consulta el estado de los reinos.</p>
<?php if (! session('logged_in')): ?><a class="btn" href="<?= site_url('register') ?>">Crear cuenta</a><?php endif ?>
</section>
<?php if (! empty($slides)): ?>
<section class="cards" style="margin-bottom:28px">
<?php foreach ($slides as $slide): ?>
<article class="card slide">
<?php if (($slide->type ?? '') === 'image' && ! empty($slide->path)): ?><img src="<?= base_url('uploads/' . ltrim($slide->path, '/')) ?>" alt="<?= esc($slide->title ?? '') ?>"><?php endif ?>
<h2><?= esc($slide->title ?? '') ?></h2><p class="muted"><?= esc($slide->description ?? '') ?></p>
</article>
<?php endforeach ?>
</section>
<?php endif ?>
<div class="grid">
<section>
<h2>Últimas noticias</h2>
<div class="cards">
<?php if (empty($articles)): ?><article class="card"><p class="muted">Todavía no hay noticias publicadas.</p></article><?php endif ?>
<?php foreach ($articles as $article): ?>
<article class="card">
<h3><?= esc($article->title ?? '') ?></h3>
<p class="meta"><?= esc($article->created_at ?? '') ?></p>
<p><?= esc($article->summary ?? '') ?></p>
<?php if (! empty($article->slug)): ?><a href="<?= site_url('news/' . (int) $article->id . '/' . rawurlencode($article->slug)) ?>">Leer noticia →</a><?php endif ?>
</article>
<?php endforeach ?>
</div>
</section>
<aside>
<h2>Estado de los reinos</h2>
<div class="cards">
<?php if (empty($realms)): ?><article class="card"><p class="muted">Los reinos aún no están configurados.</p></article><?php endif ?>
<?php foreach ($realms as $realm): $online = (new \App\Models\Realm())->isOnline($realm); ?>
<article class="card"><h3><?= esc($realm->realm_name ?? 'Realm') ?></h3><span class="status <?= $online ? 'online' : '' ?>"></span><?= $online ? 'En línea' : 'Desconectado' ?></article>
<?php endforeach ?>
</div>
</aside>
</div>
</main>
<footer>BlizzCMS · CodeIgniter 4</footer>
</body></html>
