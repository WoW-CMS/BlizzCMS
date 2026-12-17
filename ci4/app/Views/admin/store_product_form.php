<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Nuevo producto</title><style>
body{margin:0;background:#10151e;color:#edf1f7;font:16px system-ui}main{max-width:650px;margin:32px auto;padding:0 20px}.card{background:#1b2431;border:1px solid #354255;border-radius:12px;padding:22px}a{color:#e4bd70}input,textarea{box-sizing:border-box;width:100%;padding:10px;margin:5px 0 14px;background:#111923;color:#fff;border:1px solid #536176;border-radius:7px}button{padding:11px 16px;border:0;border-radius:7px;background:#c69b48;color:#171717;font-weight:700}
</style></head><body><main><a href="<?= site_url('admin/store/products') ?>">← Productos</a><h1>Crear producto</h1><form class="card" method="post"><?= csrf_field() ?>
<?php if(isset($validation)): ?><?= $validation->listErrors() ?><?php endif ?>
<label>Nombre</label><input name="name" required maxlength="120" value="<?= esc(old('name')) ?>">
<label>Descripción</label><textarea name="description"><?= esc(old('description')) ?></textarea>
<label>Item ID del juego (0 para producto/servicio no basado en item)</label><input type="number" min="0" name="item_entry" value="<?= esc(old('item_entry','0')) ?>" required>
<label>Precio DP</label><input type="number" min="0" name="dp_price" value="<?= esc(old('dp_price','0')) ?>" required>
<label>Precio VP</label><input type="number" min="0" name="vp_price" value="<?= esc(old('vp_price','0')) ?>" required>
<label>Ruta de imagen (opcional)</label><input name="image" maxlength="255" value="<?= esc(old('image')) ?>">
<label><input type="checkbox" name="enabled" value="1" checked style="width:auto"> Publicar producto</label><button type="submit">Guardar producto</button></form></main></body></html>
