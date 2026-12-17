<!doctype html><html lang="<?= esc(session('locale') ?? 'es') ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Tienda · BlizzCMS</title><style>
body{margin:0;background:#10151e;color:#edf1f7;font:16px system-ui}main{max-width:1100px;margin:36px auto;padding:0 20px}a{color:#e4bd70;text-decoration:none}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:16px}.card{background:#1b2431;border:1px solid #354255;border-radius:12px;padding:20px}.muted{color:#aab6c8}button,.btn{display:inline-block;border:0;border-radius:7px;padding:10px 14px;background:#c69b48;color:#171717;font-weight:700;cursor:pointer}.notice{padding:12px;border-radius:8px;background:#294333;margin:12px 0}
</style></head><body><main><a href="<?= site_url('/') ?>">← Inicio</a><h1>Tienda</h1><p class="muted">Catálogo de productos de la comunidad.</p>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif ?>
<?php if ($message = session()->getFlashdata('error')): ?><p class="notice"><?= esc($message) ?></p><?php endif ?>
<p><a class="btn" href="<?= site_url('store/cart') ?>">Ver carrito (<?= (int) $cartCount ?>)</a></p>
<?php if (empty($products)): ?><article class="card"><p class="muted">La tienda todavía no tiene productos publicados. Añade productos desde el panel de administración cuando el módulo de gestión esté migrado.</p></article><?php else: ?>
<div class="grid"><?php foreach ($products as $product): ?><article class="card">
<?php if (! empty($product->image)): ?><img src="<?= base_url('uploads/' . ltrim($product->image, '/')) ?>" alt="<?= esc($product->name) ?>" style="width:100%;max-height:150px;object-fit:cover"><?php endif ?>
<h2><?= esc($product->name) ?></h2><p><?= esc($product->description ?? '') ?></p><p class="muted">DP: <?= (int) $product->dp_price ?> · VP: <?= (int) $product->vp_price ?></p>
<form method="post" action="<?= site_url('store/add/' . (int) $product->id) ?>"><?= csrf_field() ?><button type="submit">Añadir al carrito</button></form>
</article><?php endforeach ?></div><?php endif ?>
</main></body></html>
