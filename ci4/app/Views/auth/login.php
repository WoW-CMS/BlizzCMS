<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · <?= esc(env('app.name', 'BlizzCMS')) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/uikit.min.css') ?>">
    <style>
        body{min-height:100vh;margin:0;display:grid;place-items:center;background:#10151e;color:#e9edf5;font:16px system-ui}
        .auth{width:min(430px,calc(100% - 32px));padding:32px;background:#1b2431;border:1px solid #354255;border-radius:14px;box-sizing:border-box}
        h1{margin:0 0 8px}.muted{color:#aab6c8}.field{display:block;margin:18px 0 6px}
        input{box-sizing:border-box;width:100%;padding:12px;border-radius:8px;border:1px solid #536176;background:#111923;color:#fff}
        button{width:100%;padding:12px;border:0;border-radius:8px;background:#c69b48;color:#161616;font-weight:700;cursor:pointer;margin-top:20px}
        a{color:#e3bd70}.notice{padding:10px;border-radius:8px;background:#482d30;margin:14px 0}
    </style>
</head>
<body>
<main class="auth">
    <h1>Iniciar sesión</h1><p class="muted">Accede a tu cuenta de juego y comunidad.</p>
    <?php if ($message = session()->getFlashdata('error')): ?><div class="notice"><?= esc($message) ?></div><?php endif ?>
    <?php if ($message = session()->getFlashdata('success')): ?><div class="notice"><?= esc($message) ?></div><?php endif ?>
    <?php if (isset($validation)): ?><div class="notice"><?= $validation->listErrors() ?></div><?php endif ?>
    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <label class="field" for="username">Usuario o correo</label>
        <input id="username" name="username" value="<?= esc(old('username')) ?>" autocomplete="username" required maxlength="255">
        <label class="field" for="password">Contraseña</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>
        <label class="field"><input type="checkbox" name="remember" value="1" style="width:auto"> Recordarme durante 7 días</label>
        <button type="submit">Entrar</button>
    </form>
    <p class="muted"><a href="<?= site_url('register') ?>">Crear cuenta</a> · <a href="<?= site_url('forgot-password') ?>">¿Olvidaste tu contraseña?</a></p>
</main>
</body>
</html>
