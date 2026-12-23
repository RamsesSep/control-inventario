<?php 
class Fechas 
{
    /* RETORNA EL MES ANTERIOR AL QUE ESTAMOS
     * es nos servira para el filtro principal para buscar 
     * las analogias por mes.
       $mesActual = (int) date('n');
       $mesAnterior = ($mesActual + 10) % 12 + 1;
       // respetar filtro si no, usar mes anterior
       $mesSeleccionado = isset($_GET['mes']) ? (int) $_GET['mes'] : $mesAnterior;
     */
    public static function mesAnterior($mes = null) 
    {
        if ($mes == null) {
            $mes = (int) date('n');
        }
        return ($mes == 1) ? 12 : $mes - 1;
    }
}
 ?>