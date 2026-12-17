<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Productos tienda</title><style>
body{margin:0;background:#10151e;color:#edf1f7;font:16px system-ui}main{max-width:1000px;margin:32px auto;padding:0 20px}.card{background:#1b2431;border:1px solid #354255;border-radius:12px;padding:18px;margin:12px 0}a{color:#e4bd70}button,.btn{padding:9px 14px;border:0;border-radius:7px;background:#c69b48;color:#171717;font-weight:700}table{width:100%;border-collapse:collapse}td,th{padding:10px;border-bottom:1px solid #354255;text-align:left}.muted{color:#aab6c8}
</style></head><body><main><a href="<?= site_url('admin') ?>">← Administración</a><h1>Productos de la tienda</h1><p><a class="btn" href="<?= site_url('admin/store/products/create') ?>">Añadir producto</a> · <a href="<?= site_url('admin/store/orders') ?>">Pedidos</a></p>
<?php if ($message=session()->getFlashdata('success')): ?><p><?= esc($message) ?></p><?php endif ?>
<div class="card"><table><thead><tr><th>Producto</th><th>Item ID</th><th>DP</th><th>VP</th><th>Estado</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr><td><?= esc($p->name) ?></td><td><?= (int)$p->item_entry ?></td><td><?= (int)$p->dp_price ?></td><td><?= (int)$p->vp_price ?></td><td><?= $p->enabled ? 'Activo' : 'Oculto' ?></td></tr><?php endforeach ?>
<?php if(empty($products)): ?><tr><td colspan="5" class="muted">No hay productos cargados.</td></tr><?php endif ?>
</tbody></table></div></main></body></html>
