<?php 
class Modelo 
{
    /**
     * @param string $alias
     */
    protected function db($alias)
    {
        return Conexion::obtener($alias);
    }

    /**
     * @param string $base
     * @param string $clave
     * @param string $mes
     */
    public function inventarioActual($base, $clave, $mes) {

        // Convertir a clave BIN
        $claveBin = mb_convert_encoding($clave, 'Windows-1252', 'UTF-8');

        $claveBin = str_pad($claveBin, 12, "\0");

        $sql = 'SELECT * FROM CIERREPT03
                WHERE clave12 = :clave AND mes = :mes AND almacen = 2';
        $stmt = $this->db($base)->prepare($sql);
        $stmt->execute(array(
            ':clave' => $claveBin,
            ':mes'   => $mes,
        ));

        return $stmt->fetchAll();
    }
}
 ?>