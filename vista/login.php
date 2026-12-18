<?php /** 
 * @var string|null $error
 */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<body>
    <div class="login-conteiner">
        <div class="login-message">
            <h2>Bienvenido</h2>
            <span>Sistema de gestion de inventario</span>
        </div>
        <div class="login-card">
            <form method="POST" action="">
                <input type="text" name="user" id="user" placeholder="Usuario...">
                <input type="password" name="password" id="password" autocomplete="current-password" placeholder="Contraseña...">
                <button type="submit">Entrar</button>

                <?php if ($error) { ?>
                    <div class="error">
                        <?php 
                        echo htmlspecialchars($error);
                         ?>
                    </div>
                <?php } ?>
            </form>
        </div>
    </div>
</body>
</html>