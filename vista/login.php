<?php /** 
 * @var string|null $error
 */
$baseDir = __DIR__ . '/img/';
$baseURL = 'vista/img/';

$logoFile = 'logo.png';
$logoSrc = $baseURL . $logoFile;

if (!is_file($baseDir . $logoFile)) {
    $logoSrc = $baseURL . 'default/default.png';
}
 ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="vista/css/login-style.css">
    <title>Inicio</title>
</head>
<body>
    <div class="login-container">
        <div class="login-message">
            <img 
                src="<?php echo htmlspecialchars($logoSrc, ENT_QUOTES, 'UTF-8'); ?>" 
                alt="Logo del sistema"
                class="login-logo"
            >
            <h2>Bienvenido</h2>
            <span>Sistema de gestion de inventario</span>
        </div>
        <div class="login-card">
            <form method="POST" action="">
                <input type="text" name="user" id="user" placeholder="Usuario...">
                <input type="password" name="password" id="password" autocomplete="current-password" placeholder="Contraseña...">
                <button type="submit">Entrar</button>

                <?php if ($error) { ?>
                    <div class="error" role="alert">
                        <span class="error__icon" aria-hidden="true">!</span>
                        <span class="error__text">
                            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>
                <?php } ?>
            </form>
        </div>
    </div>
</body>
</html>