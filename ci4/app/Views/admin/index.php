<!doctype html><html lang="<?= esc(session('locale') ?? 'es') ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administración · BlizzCMS</title><style>
body{margin:0;background:#10151e;color:#edf1f7;font:16px system-ui}main{max-width:1100px;margin:36px auto;padding:0 20px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px}.card{background:#1b2431;border:1px solid #354255;border-radius:12px;padding:22px}.value{font-size:32px;color:#e7bd68;font-weight:800}.muted{color:#aab6c8}a{color:#e4bd70}
</style></head><body><main><a href="<?= site_url('/') ?>">← Inicio</a><h1>Panel de administración</h1><div class="grid">
<article class="card"><div class="value"><?= (int) $users ?></div><div class="muted">Usuarios</div></article>
<article class="card"><div class="value"><?= (int) $news ?></div><div class="muted">Noticias</div></article>
<article class="card"><div class="value"><?= (int) $realms ?></div><div class="muted">Reinos</div></article>
<article class="card"><div class="value"><?= (int) $pendingOrders ?></div><div class="muted">Pedidos pendientes</div></article>
</div><p><a href="<?= site_url('admin/store/products') ?>">Gestionar tienda</a></p></main></body></html>
