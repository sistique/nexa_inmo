<?php

namespace gamboamartin\inmuebles\html;

use gamboamartin\errores\errores;
use gamboamartin\inmuebles\models\inm_conf_comision_empleado;
use gamboamartin\system\html_controler;
use PDO;

class inm_conf_comision_empleado_html extends html_controler
{
    public function select_inm_conf_comision_empleado_id(int $cols, bool $con_registros, int $id_selected, PDO $link,
                                                         bool $disabled = false, array $filtro = array()): array|string
    {
        $modelo = new inm_conf_comision_empleado(link: $link);
        $select = $this->select_catalogo(cols: $cols, con_registros: $con_registros, id_selected: $id_selected,
            modelo: $modelo, disabled: $disabled, filtro: $filtro,
            label: 'Configuracion de Comision y Empleado', required: true);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al generar select', data: $select);
        }
        return $select;
    }
}
