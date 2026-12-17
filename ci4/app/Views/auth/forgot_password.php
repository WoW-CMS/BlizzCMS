<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Recuperar contraseña</title>
<style>body{min-height:100vh;margin:0;display:grid;place-items:center;background:#10151e;color:#e9edf5;font:16px system-ui}.auth{width:min(420px,calc(100% - 32px));padding:30px;background:#1b2431;border:1px solid #354255;border-radius:14px}input{box-sizing:border-box;width:100%;padding:12px;border-radius:8px;border:1px solid #536176;background:#111923;color:#fff}button{width:100%;padding:12px;border:0;border-radius:8px;background:#c69b48;font-weight:700;margin-top:18px}a{color:#e3bd70}.notice{padding:10px;background:#482d30}</style></head>
<body><main class="auth"><h1>Recuperar contraseña</h1><p>Introduce el correo asociado a tu cuenta.</p>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif ?>
<?php if (isset($validation)): ?><p class="notice"><?= $validation->listErrors() ?></p><?php endif ?>
<form method="post" action="<?= site_url('forgot-password') ?>"><?= csrf_field() ?><label for="email">Correo electrónico</label><input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" required><button type="submit">Enviar instrucciones</button></form>
<p><a href="<?= site_url('login') ?>">Volver al inicio de sesión</a></p></main></body></html>
