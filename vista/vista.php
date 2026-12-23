<?php 
/**
 * @var int $mesSeleccionado
 */
 ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="vista/css/main-style.css">
    <title>Inicio</title>
</head>
<body>
    <header class="menu">
        <h1>Pagina principal</h1>
        <a href="?accion=salir">Cerrar sesion</a>
    </header>
    <div class="main-container">
        <div class="filtros">
            <form action="" method="POST">
                <label for="base">Base de datos</label>
                <select name="base" id="base">
                    <option value="" disabled selected>Seleccione una base de datos...</option>
                    <option value="com" <?php echo (isset($base) && $base === 'com') ? ' selected' : ''; ?> >COMANDO</option>
                    <option value="cdc" <?php echo (isset($base) && $base === 'cdc') ? ' selected' : ''; ?> >CDC</option>
                    <option value="vtl" <?php echo (isset($base) && $base === 'vtl') ? ' selected' : ''; ?> >VTL</option>
                </select>
    
                <label for="clave">Clave de analogía</label>
                <input type="text" name="clave" id="clave" placeholder="Clave..." value="<?php echo isset($clave) ? htmlspecialchars($clave) : ''; ?>">
                
                <label for="mes">Mes</label>
                <select name="mes" id="mes">
                    <?php for ($i = 1; $i <= 12; $i++) { ?> 
                        <option value="<?php echo $i; ?>" <?php echo ($i === $mesSeleccionado) ? ' selected' : ''; ?>>
                            <?php echo $i; ?>
                        </option>
                    <?php } ?>
                </select>
    
                <button type="submit">Buscar</button>
            </form>
        </div>
        <div class="inventario-actual">
            <h3>Inventario actual</h3>

            <?php 
            /**
             * @var array|null $resultado
             * @var string $base
             * @var array $columnas
             */
            if ($resultado === null) { ?>
                <span>Seleccione una base y una clave para consultar.</span>
            <?php } elseif (empty($resultado)) { ?>
                <span>Sin resultados para esa búsqueda.</span>
            <?php } else { ?>
                <span>
                    Existencias del mes: <?php echo (int) $mesSeleccionado; ?>
                    en <?php echo htmlspecialchars($base); ?>
                </span>

                <table class="tabla-inventario-actual">
                    <thead>
                        <tr>
                            <th class="encabezados">MES</th>
                            <?php foreach ($columnas as $col) { ?>
                                <th class="encabezados"><?php echo htmlspecialchars(strtoupper($col)); ?></th>
                            <?php } ?>
                            <th class="encabezados">FECHA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultado as $fila) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fila['mes']); ?></td>
                                <?php foreach ($columnas as $col) { ?>
                                    <td>
                                        <?php echo isset($fila[$col]) ? htmlspecialchars($fila[$col]) : '-'; ?>
                                    </td>
                                <?php } ?>
                                <td><?php echo htmlspecialchars($fila['fecha']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>
    </div>
</body>
</html>