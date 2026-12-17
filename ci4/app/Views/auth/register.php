<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro · <?= esc(env('app.name', 'BlizzCMS')) ?></title>
    <style>
        body{min-height:100vh;margin:0;display:grid;place-items:center;background:#10151e;color:#e9edf5;font:16px system-ui}
        .auth{width:min(470px,calc(100% - 32px));padding:30px;background:#1b2431;border:1px solid #354255;border-radius:14px;box-sizing:border-box}
        h1{margin:0 0 8px}.muted{color:#aab6c8}.field{display:block;margin:15px 0 6px}
        input:not([type=checkbox]){box-sizing:border-box;width:100%;padding:12px;border-radius:8px;border:1px solid #536176;background:#111923;color:#fff}
        button{width:100%;padding:12px;border:0;border-radius:8px;background:#c69b48;color:#161616;font-weight:700;cursor:pointer;margin-top:18px}
        a{color:#e3bd70}.notice{padding:10px;border-radius:8px;background:#482d30;margin:14px 0}
    </style>
</head>
<body><main class="auth">
    <h1>Crear cuenta</h1><p class="muted">El registro crea la cuenta del juego y el perfil web.</p>
    <?php if ($message = session()->getFlashdata('error')): ?><div class="notice"><?= esc($message) ?></div><?php endif ?>
    <?php if (isset($validation)): ?><div class="notice"><?= $validation->listErrors() ?></div><?php endif ?>
    <form method="post" action="<?= site_url('register') ?>">
        <?= csrf_field() ?>
        <label class="field" for="nickname">Nombre público</label><input id="nickname" name="nickname" value="<?= esc(old('nickname')) ?>" required maxlength="15">
        <label class="field" for="username">Usuario del juego</label><input id="username" name="username" value="<?= esc(old('username')) ?>" autocomplete="username" required minlength="4" maxlength="15">
        <label class="field" for="email">Correo electrónico</label><input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" autocomplete="email" required maxlength="255">
        <label class="field" for="password">Contraseña (mínimo 8 caracteres)</label><input id="password" type="password" name="password" autocomplete="new-password" required minlength="8" maxlength="72">
        <label class="field" for="confirm_password">Confirmar contraseña</label><input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" required>
        <label class="field"><input type="checkbox" name="terms" value="1" required> Acepto las condiciones del servidor.</label>
        <button type="submit">Crear cuenta</button>
    </form>
    <p class="muted">¿Ya tienes cuenta? <a href="<?= site_url('login') ?>">Iniciar sesión</a></p>
</main></body></html>
