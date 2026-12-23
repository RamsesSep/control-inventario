<?php 
class Conexion 
{
    private static $conexiones = array();

    private static function bases()
    {
        return array(
            'com' => DB_NAME1,
            'cdc' => DB_NAME2,
            'vtl' => DB_NAME3,
        );
    }

    /**
     * @param string $alias
     */
    public static function obtener($alias) 
    {
        $bases = self::bases();

        if (!isset($bases[$alias])) {
            throw new InvalidArgumentException('Base de datos desconocida: ' . $alias);
        }

        // si ya se abrió esa conexión en esta petición, reutilizarla
        if (!isset(self::$conexiones[$alias])) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . $bases[$alias] . ';charset=utf8';
            try {
                self::$conexiones[$alias] = new PDO($dsn, DB_USER, DB_PASS, array(
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ));
            } catch (PDOException $e) {
                error_log('Error de conexión (' . $alias . '): ' . $e->getMessage());
                throw new Exception('No se pudo conectar a la base de datos');
            }
        }

        return self::$conexiones[$alias];
    }
}
 ?>