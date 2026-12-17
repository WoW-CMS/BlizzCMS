<!doctype html><html lang="<?= esc(session('locale') ?? 'es') ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Carrito · BlizzCMS</title><style>
body{margin:0;background:#10151e;color:#edf1f7;font:16px system-ui}main{max-width:900px;margin:36px auto;padding:0 20px}a{color:#e4bd70;text-decoration:none}.card{background:#1b2431;border:1px solid #354255;border-radius:12px;padding:20px;margin:12px 0}.muted{color:#aab6c8}button,.btn{border:0;border-radius:7px;padding:10px 14px;background:#c69b48;color:#171717;font-weight:700;cursor:pointer}.notice{padding:12px;background:#482d30;border-radius:8px}
</style></head><body><main><a href="<?= site_url('store') ?>">← Seguir comprando</a><h1>Tu carrito</h1>
<?php if ($message = session()->getFlashdata('error')): ?><p class="notice"><?= esc($message) ?></p><?php endif ?>
<?php if (empty($products)): ?><article class="card"><p class="muted">Tu carrito está vacío.</p></article><?php else: ?>
<?php foreach ($products as $line): ?><article class="card"><h2><?= esc($line['product']->name) ?> × <?= (int) $line['qty'] ?></h2><p class="muted">DP: <?= (int) $line['product']->dp_price * $line['qty'] ?> · VP: <?= (int) $line['product']->vp_price * $line['qty'] ?></p>
<form method="post" action="<?= site_url('store/remove/' . (int) $line['product']->id) ?>"><?= csrf_field() ?><button type="submit">Quitar</button></form></article><?php endforeach ?>
<article class="card"><h2>Total</h2><p>DP: <?= (int) $totalDp ?> · VP: <?= (int) $totalVp ?></p>
<p class="muted">El pedido quedará pendiente de revisión. No se descontarán puntos hasta que esté conectado y verificado el proceso de entrega al personaje.</p>
<form method="post" action="<?= site_url('store/checkout') ?>"><?= csrf_field() ?><button type="submit">Enviar pedido</button></form></article>
<?php endif ?></main></body></html>
