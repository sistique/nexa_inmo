<?php

namespace gamboamartin\inmuebles\controllers;

use base\controller\init;
use gamboamartin\errores\errores;
use gamboamartin\inmuebles\html\inm_conf_comision_empleado_html;
use gamboamartin\inmuebles\models\inm_conf_comision_empleado;
use gamboamartin\system\_ctl_base;
use gamboamartin\system\links_menu;
use gamboamartin\template\html;
use PDO;
use stdClass;

class controlador_inm_conf_comision_empleado extends _ctl_base
{
    public function __construct(PDO $link, html $html = new \gamboamartin\template_1\html(),
                                stdClass $paths_conf = new stdClass())
    {
        $modelo = new inm_conf_comision_empleado(link: $link);
        $html_ = new inm_conf_comision_empleado_html(html: $html);
        $obj_link = new links_menu(link: $link, registro_id: $this->registro_id);

        $datatables = new stdClass();
        $datatables->columns = array(
            'inm_conf_comision_empleado_id' => array('titulo' => 'Id'),
            'em_empleado_descripcion' => array('titulo' => 'Empleado'),
            'inm_conf_comision_descripcion' => array('titulo' => 'Configuracion de Comision'),
            'inm_conf_comision_empleado_cadena_cliente' => array('titulo' => 'Cadena Cliente'),
            'inm_conf_comision_empleado_cadena_ubicacion' => array('titulo' => 'Cadena Ubicacion')
        );
        $datatables->filtro = array(
            'inm_conf_comision_empleado.id',
            'em_empleado.descripcion',
            'inm_conf_comision.descripcion',
            'inm_conf_comision_empleado.cadena_cliente',
            'inm_conf_comision_empleado.cadena_ubicacion'
        );

        parent::__construct(html: $html_, link: $link, modelo: $modelo, obj_link: $obj_link,
            datatables: $datatables, paths_conf: $paths_conf);
        $this->lista_get_data = true;
    }

    protected function campos_view(): array
    {
        $keys = new stdClass();
        $keys->inputs = array('cadena_cliente', 'cadena_ubicacion');
        $keys->selects = array();
        $campos = $this->campos_view_base(init_data: array(
            'em_empleado' => 'gamboamartin\\empleado',
            'inm_conf_comision' => 'gamboamartin\\inmuebles'
        ), keys: $keys);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al inicializar campos', data: $campos);
        }
        return $campos;
    }

    protected function key_selects_txt(array $keys_selects): array
    {
        foreach (array('cadena_cliente' => 'Cadena Cliente', 'cadena_ubicacion' => 'Cadena Ubicacion') as $key => $label) {
            $keys_selects = (new init())->key_select_txt(cols: 6, key: $key, keys_selects: $keys_selects,
                place_holder: $label, required: false);
            if (errores::$error) {
                return $this->errores->error(mensaje: 'Error al maquetar ' . $key, data: $keys_selects);
            }
        }
        return $keys_selects;
    }

    private function selects(bool $modifica): array
    {
        $keys_selects = array();
        foreach (array('em_empleado_id' => 'Empleado', 'inm_conf_comision_id' => 'Configuracion de Comision')
                 as $key => $label) {
            $id_selected = $modifica ? (int)$this->row_upd->$key : -1;
            $keys_selects = $this->key_select(cols: 6, con_registros: true, filtro: array(), key: $key,
                keys_selects: $keys_selects, id_selected: $id_selected, label: $label);
            if (errores::$error) {
                return $this->errores->error(mensaje: 'Error al configurar select', data: $keys_selects);
            }
        }
        return $keys_selects;
    }

    public function alta(bool $header, bool $ws = false): array|string
    {
        $alta = $this->init_alta();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al inicializar alta', data: $alta, header: $header, ws: $ws);
        }
        $selects = $this->selects(modifica: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al configurar selects', data: $selects, header: $header,
                ws: $ws);
        }
        $inputs = $this->inputs(keys_selects: $selects);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar inputs', data: $inputs, header: $header, ws: $ws);
        }
        return $alta;
    }

    public function modifica(bool $header, bool $ws = false): array|stdClass
    {
        $modifica = $this->init_modifica();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al inicializar modifica', data: $modifica, header: $header,
                ws: $ws);
        }
        $selects = $this->selects(modifica: true);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al configurar selects', data: $selects, header: $header,
                ws: $ws);
        }
        $base = $this->base_upd(keys_selects: $selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar formulario', data: $base, header: $header,
                ws: $ws);
        }
        return $modifica;
    }
}
