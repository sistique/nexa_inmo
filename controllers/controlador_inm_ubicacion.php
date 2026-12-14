<?php
/**
 * @author Martin Gamboa Vazquez
 * @version 1.0.0
 * @created 2022-05-14
 * @final En proceso
 *
 */
namespace gamboamartin\inmuebles\controllers;

use gamboamartin\comercial\models\com_agente;

use base\controller\init;
use config\generales;
use gamboamartin\banco\models\bn_cuenta;
use gamboamartin\cat_sat\models\cat_sat_forma_pago;
use gamboamartin\compresor\compresor;
use gamboamartin\direccion_postal\models\dp_colonia_postal;
use gamboamartin\direccion_postal\models\dp_cp;
use gamboamartin\direccion_postal\models\dp_estado;
use gamboamartin\direccion_postal\models\dp_municipio;
use gamboamartin\documento\models\doc_tipo_documento;
use gamboamartin\errores\errores;
use gamboamartin\inmuebles\html\inm_comprador_html;
use gamboamartin\inmuebles\html\inm_status_ubicacion_html;
use gamboamartin\inmuebles\html\inm_ubicacion_html;
use gamboamartin\inmuebles\html\inm_valuador_html;
use gamboamartin\inmuebles\models\_dropbox;
use gamboamartin\inmuebles\models\_inm_ubicacion;
use gamboamartin\inmuebles\models\inm_bitacora_status_ubicacion;
use gamboamartin\inmuebles\models\inm_cheque;
use gamboamartin\inmuebles\models\inm_concepto;
use gamboamartin\inmuebles\models\inm_conf_docs_ubicacion;
use gamboamartin\inmuebles\models\inm_conf_presupuesto_costo;
use gamboamartin\inmuebles\models\inm_costo;
use gamboamartin\inmuebles\models\inm_detalle_factura_compra;
use gamboamartin\inmuebles\models\inm_doc_ubicacion;
use gamboamartin\inmuebles\models\inm_efectivo;
use gamboamartin\inmuebles\models\inm_factura_compra;
use gamboamartin\inmuebles\models\inm_movimiento_consumo;
use gamboamartin\inmuebles\models\inm_nacionalidad;
use gamboamartin\inmuebles\models\inm_ocupacion;
use gamboamartin\inmuebles\models\inm_pago_costo;
use gamboamartin\inmuebles\models\inm_poder;
use gamboamartin\inmuebles\models\inm_presupuesto_costo;
use gamboamartin\inmuebles\models\inm_rel_cheque_ubicacion;
use gamboamartin\inmuebles\models\inm_rel_co_acred_ubi;
use gamboamartin\inmuebles\models\inm_rel_doc_cheque_ubicacion;
use gamboamartin\inmuebles\models\inm_rel_doc_efectivo_ubicacion;
use gamboamartin\inmuebles\models\inm_rel_doc_transferencia_ubicacion;
use gamboamartin\inmuebles\models\inm_rel_efectivo_ubicacion;
use gamboamartin\inmuebles\models\inm_rel_transferencia_ubicacion;
use gamboamartin\inmuebles\models\inm_comision;
use gamboamartin\inmuebles\models\inm_rel_comision_ubicacion;
use gamboamartin\inmuebles\models\inm_rel_ubi_comp;
use gamboamartin\inmuebles\models\inm_reparacion;
use gamboamartin\inmuebles\models\inm_status_ubicacion;
use gamboamartin\inmuebles\models\inm_tipo_cheque;
use gamboamartin\inmuebles\models\inm_transferencia;
use gamboamartin\inmuebles\models\inm_ubicacion;
use gamboamartin\inmuebles\models\inm_llave;
use gamboamartin\inmuebles\models\inm_llave_control;
use gamboamartin\inmuebles\html\inm_responsable_html;
use gamboamartin\gastos\models\gt_proveedor;
use gamboamartin\plugins\exportador;
use NumberFormatter;
use PhpOffice\PhpWord\TemplateProcessor;
use gamboamartin\system\_ctl_base;
use gamboamartin\system\links_menu;
use gamboamartin\template\html;
use html\doc_tipo_documento_html;
use PDO;
use stdClass;
use Throwable;

class controlador_inm_ubicacion extends _ctl_base
{

    use _registro_proceso;

    public stdClass $header_frontend;
    public inm_ubicacion_html $html_entidad;

    public string $link_exportar_xls = '';
    public string $link_rel_ubi_comp_alta_bd = '';
    public string $link_alta_bitacora = '';
    public string $link_opinion_valor_alta_bd = '';
    public string $link_costo_alta_bd = '';
    public string $link_presupuesto_costo_alta_bd = '';
    public string $link_validacion_bd = '';
    public string $link_solicitud_de_recurso_bd = '';
    public string $link_emision_de_recurso_bd = '';
    public string $link_por_firmar_bd = '';
    public string $link_firmado_por_aprobar_bd = '';
    public string $link_firmado_bd = '';
    public string $link_inm_doc_ubicacion_alta_bd = '';
    public string $link_asigna_insumos_gastos_bd = '';
    public string $link_alta_reparacion = '';
    public string $link_alta_llave = '';
    public string $link_alta_llave_control = '';

    /*  */
    public string $button_inm_doc_ubicacion_descarga = '';
    public string $button_inm_doc_ubicacion_descarga_zip = '';
    public string $button_inm_doc_ubicacion_vista_previa = '';
    public string $button_inm_doc_ubicacion_elimina_bd = '';

    /**/
    public string $button_inm_doc_ubicacion_descarga_firmado_por_aprobar = '';
    public string $button_inm_doc_ubicacion_descarga_zip_firmado_por_aprobar = '';
    public string $button_inm_doc_ubicacion_vista_previa_firmado_por_aprobar = '';
    public string $button_inm_doc_ubicacion_elimina_bd_firmado_por_aprobar = '';

    /**/
    public string $descripcion_poliza_firmada = '';
    public string $button_inm_doc_ubicacion_descarga_firmado = '';
    public string $button_inm_doc_ubicacion_descarga_zip_firmado = '';
    public string $button_inm_doc_ubicacion_vista_previa_firmado = '';
    public string $button_inm_doc_ubicacion_elimina_bd_firmado = '';

    public string $descripcion_poliza_comision_firmada = '';
    public string $button_inm_doc_ubicacion_descarga_firmado_comision = '';
    public string $button_inm_doc_ubicacion_descarga_zip_firmado_comision = '';
    public string $button_inm_doc_ubicacion_vista_previa_firmado_comision = '';
    public string $button_inm_doc_ubicacion_elimina_bd_firmado_comision = '';


    public string $descripcion_comprobante_transferencia_firmada = '';
    public string $button_inm_doc_ubicacion_descarga_transferencia_firmada = '';
    public string $button_inm_doc_ubicacion_descarga_zip_transferencia_firmada = '';
    public string $button_inm_doc_ubicacion_vista_previa_transferencia_firmada = '';
    public string $button_inm_doc_ubicacion_elimina_bd_transferencia_firmada = '';


    public string $descripcion_poliza_secundaria_firmada = '';
    public string $button_inm_doc_ubicacion_descarga_firmado_poliza_secundaria = '';
    public string $button_inm_doc_ubicacion_vista_previa_firmado_poliza_secundaria = '';
    public string $button_inm_doc_ubicacion_descarga_zip_firmado_poliza_secundaria = '';
    public string $button_inm_doc_ubicacion_elimina_bd_firmado_poliza_secundaria = '';

    public string $button_descarga_expediente = '';
    public string $button_descarga_fotos = '';

    public string $link_fotografia_bd = '';
    public string $link_documento_bd = '';
    public array $imp_compradores = array();
    public array $buttons_proceso_cliente = array();
    public array $cheques = array();
    public array $inm_comisiones = array();
    public array $transferencias = array();
    public array $efectivos = array();
    public array $fotos = array();
    public array $etapas = array();
    public array $llaves = array();
    public array $inm_opiniones_valor = array();
    public int $n_opiniones_valor = 0;
    public float $monto_opinion_promedio = 0.0;

    public array $inm_costos = array();
    public array $status_ubicacion = array();
    public array $acciones_headers = array();
    public array $inm_conf_docs_ubicacion = array();
    public array $presupuestos = array();

    public string $costo = '0.0';

    public bool $aplica_seccion_co_acreditado = false;

    public array $movimientos_consumo = array();
    public array $facturas_movimiento_consumo = array();
    public float $total_asignado_ubicacion = 0.0;
    public string $fecha_desde_filtro = '';
    public string $fecha_hasta_filtro = '';
    public string $gt_proveedor_id_filtro = '';

    public string $ruta_docs = '';

    public bool $ver_descripcion = false;

    public function __construct(PDO      $link, html $html = new \gamboamartin\template_1\html(),
                                stdClass $paths_conf = new stdClass())
    {
        $modelo = new inm_ubicacion(link: $link);
        $html_ = new inm_ubicacion_html(html: $html);
        $obj_link = new links_menu(link: $link, registro_id: $this->registro_id);

        $datatables = $this->init_datatable();
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al inicializar datatable', data: $datatables);
            print_r($error);
            die('Error');
        }

        parent::__construct(html: $html_, link: $link, modelo: $modelo, obj_link: $obj_link, datatables: $datatables,
            paths_conf: $paths_conf);
        $this->html_entidad = $html_;

        $this->header_frontend = new stdClass();
        $this->lista_get_data = true;

        $link_exportar_xls = $this->obj_link->link_con_id(accion: 'exportar_xls', link: $this->link,
            registro_id: $this->registro_id, seccion: $this->tabla);
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al generar link', data: $link_exportar_xls);
            print_r($error);
            die('Error');
        }

        $this->link_exportar_xls = $link_exportar_xls;
    }

    /**
     * Genera un formulario de alta de una ubicacion
     * @param bool $header If header muestra result en web
     * @param bool $ws If ws muestra result json
     * @return array|string
     */
    public function alta(bool $header, bool $ws = false): array|string
    {
        // Restaura row_upd y pre-pobla keys_selects desde sesión antes de construir los inputs
        $this->init_row_upd_desde_proceso();

        $r_alta = $this->init_alta();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al inicializar alta', data: $r_alta, header: $header, ws: $ws);
        }

        $keys_selects = (new _ubicacion())->init_alta(controler: $this, disableds: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener keys_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        // Aplica valores pre-guardados en sesión sobre los keys_selects
        // (respeta cualquier id_selected ya asignado por la lógica de _ubicacion)
        $keys_selects = $this->init_keys_selects_desde_proceso(keys_selects: $keys_selects);

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'cuenta_predial', keys_selects: $keys_selects,
            place_holder: 'Cuenta Predial', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $inputs = $this->inputs(keys_selects: $keys_selects);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs', data: $inputs, header: $header, ws: $ws);
        }

        $modelo = new com_agente(link: $this->link);
        $columns_ds = array('com_agente_descripcion');
        $in = array();
        $in['llave'] = 'com_tipo_agente.descripcion';
        $in['values'] = array('COMPRADOR','PREDETERMINADO');
        $com_agente_cerrador_id = $this->html->select_catalogo(cols: 3, con_registros: true,
            id_selected: $this->row_upd->com_agente_cerrador_id ?? -1, modelo: $modelo, columns_ds: $columns_ds,
            id_css: 'com_agente_cerrador_id', label: 'Cerrador', name: 'com_agente_cerrador_id', in: $in);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $com_agente_cerrador_id,
                header: $header, ws: $ws);
        }

        $this->inputs->com_agente_cerrador_id = $com_agente_cerrador_id;

        return $r_alta;
    }


    /**
     * Integra una vista para la asignacion de un comprador a una vivienda
     * @param bool $header Retorna datos via WEB
     * @param bool $ws Retorna datos vis JSON
     * @return array|stdClass
     */
    final public function asigna_comprador(bool $header, bool $ws = false): array|stdClass
    {
        $this->inputs = new stdClass();
        $disableds = array('dp_pais_id', 'dp_estado_id', 'dp_municipio_id', 'dp_cp_id', 'dp_colonia_postal_id');
        $base_data = (new _ubicacion())->base_view_accion_data(controler: $this, disableds: $disableds,
            funcion: __FUNCTION__);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener base_data', data: $base_data,
                header: $header, ws: $ws);
        }

        $data_compra = (new inm_ubicacion_html(html: $this->html_base))->data_comprador(controler: $this);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener data_compra', data: $data_compra,
                header: $header, ws: $ws);
        }

        return $base_data->base_html->r_modifica;
    }


    final public function asigna_insumos_gastos(bool $header, bool $ws = false): array|stdClass
    {
        if (isset($_GET['accion']) && $_GET['accion'] == 'asigna_insumos_gastos') {
            $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
            if (errores::$error) {
                return $this->retorno_error(
                    mensaje: 'Error al generar salida de template', data: $r_modifica, header: $header, ws: $ws);
            }
        }

        $fecha_desde = isset($_GET['fecha_desde']) ? trim((string)$_GET['fecha_desde']) : '';
        $fecha_hasta = isset($_GET['fecha_hasta']) ? trim((string)$_GET['fecha_hasta']) : '';
        $gt_proveedor_id = isset($_GET['gt_proveedor_id']) ? (int)$_GET['gt_proveedor_id'] : -1;
        $this->fecha_desde_filtro = $fecha_desde;
        $this->fecha_hasta_filtro = $fecha_hasta;
        $this->gt_proveedor_id_filtro = $gt_proveedor_id > 0 ? (string)$gt_proveedor_id : '';

        $params_filtro_retorno = array();
        if ($fecha_desde !== '') {
            $params_filtro_retorno['fecha_desde'] = $fecha_desde;
        }
        if ($fecha_hasta !== '') {
            $params_filtro_retorno['fecha_hasta'] = $fecha_hasta;
        }
        if ($gt_proveedor_id > 0) {
            $params_filtro_retorno['gt_proveedor_id'] = $gt_proveedor_id;
        }

        $keys_selects = array();

        $filtro_fact['inm_factura_compra.asignado_completo'] = 'inactivo';
        $columns_ds = array('inm_factura_compra_id', 'inm_factura_compra_descripcion');
        $keys_selects = $this->key_select(cols: 4, con_registros: true, filtro: $filtro_fact, key: 'inm_factura_compra_id',
            keys_selects: $keys_selects, id_selected: -1, label: 'Factura Compra',
            columns_ds: $columns_ds, disabled: false, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $filtro_deta_fac['inm_detalle_factura_compra.asignado_completo'] = 'inactivo';
        $keys_selects = $this->key_select(cols: 4, con_registros: false, filtro: $filtro_deta_fac,
            key: 'inm_detalle_factura_compra_id', keys_selects: $keys_selects, id_selected: -1, label: 'Insumo Factura',
            columns_ds: $columns_ds, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $columns_ds = array('gt_proveedor_id', 'gt_proveedor_descripcion');
        $keys_selects = $this->key_select(cols: 4, con_registros: true, filtro: array(),
            key: 'gt_proveedor_id', keys_selects: $keys_selects, id_selected: $gt_proveedor_id, label: 'Proveedor',
            columns_ds: $columns_ds, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $columns_ds = array('inm_ubicacion_id', 'inm_ubicacion_ubicacion');
        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $inm_prospecto_id = (new inm_ubicacion_html(html: $this->html_base))->select_inm_ubicacion_id(
            cols: 4, con_registros: true, id_selected: $this->registro_id, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_ubicacion_seleccionado_id = $inm_prospecto_id;


        $params = array('accion_retorno' => 'asigna_insumos_gastos', 'seccion_retorno' => 'inm_ubicacion',
            'id_retorno' => $this->registro_id);
        $params = array_merge($params, $params_filtro_retorno);
        $link_asigna_insumos_gastos_bd = $this->obj_link->link_con_id(accion: 'asigna_insumos_gastos_bd',
            link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_asigna_insumos_gastos_bd,
                header: $header, ws: $ws);
        }

        $this->link_asigna_insumos_gastos_bd = $link_asigna_insumos_gastos_bd;

        $filtro_deta['inm_ubicacion.id'] = $this->registro_id;
        if ($gt_proveedor_id > 0) {
            $filtro_deta['gt_proveedor.id'] = $gt_proveedor_id;
        }
        $filtro_rango = array();
        if ($fecha_desde !== '') {
            $filtro_rango['inm_factura_compra.fecha']['valor1'] = $fecha_desde;
        }
        if ($fecha_hasta !== '') {
            $filtro_rango['inm_factura_compra.fecha']['valor2'] = $fecha_hasta;
        }

        $r_inm_movimiento_consumo = (new inm_movimiento_consumo(link: $this->link))->filtro_and(filtro: $filtro_deta,
            filtro_rango: $filtro_rango);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener factura compra', data: $r_inm_movimiento_consumo,
                header: $header, ws: $ws);
        }

        $params = array();
        if (isset($_GET['accion']) && $_GET['accion'] == 'asigna_insumos_gastos') {
            $params = array('accion_retorno' => 'asigna_insumos_gastos', 'seccion_retorno' => 'inm_ubicacion',
                'id_retorno' => $this->registro_id,);
            $params = array_merge($params, $params_filtro_retorno);
        }

        $detalle = [];
        $facturas_movimiento_consumo = array();
        $total_asignado_ubicacion = 0.0;
        foreach ($r_inm_movimiento_consumo->registros as $inm_movimiento_consumo) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_movimiento_consumo['inm_movimiento_consumo_id'],
                seccion: 'inm_movimiento_consumo', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }

            $inm_movimiento_consumo['elimina_bd'] = $button;
            $detalle[] = $inm_movimiento_consumo;

            $inm_factura_compra_id = $inm_movimiento_consumo['inm_factura_compra_id'];
            if (!isset($facturas_movimiento_consumo[$inm_factura_compra_id])) {
                $facturas_movimiento_consumo[$inm_factura_compra_id] = array(
                    'inm_factura_compra_id' => $inm_factura_compra_id,
                    'inm_factura_compra_descripcion' => $inm_movimiento_consumo['inm_factura_compra_descripcion'],
                    'inm_factura_compra_fecha' => $inm_movimiento_consumo['inm_factura_compra_fecha'],
                    'n_detalles' => 0,
                    'cantidad_asignada' => 0,
                    'total_asignado' => 0,
                    'detalles' => array()
                );
            }

            $facturas_movimiento_consumo[$inm_factura_compra_id]['n_detalles']++;
            $facturas_movimiento_consumo[$inm_factura_compra_id]['cantidad_asignada'] +=
                (float)$inm_movimiento_consumo['inm_movimiento_consumo_cantidad'];
            $facturas_movimiento_consumo[$inm_factura_compra_id]['total_asignado'] +=
                (float)$inm_movimiento_consumo['inm_movimiento_consumo_total'];
            $total_asignado_ubicacion += (float)$inm_movimiento_consumo['inm_movimiento_consumo_total'];
            $facturas_movimiento_consumo[$inm_factura_compra_id]['detalles'][] = $inm_movimiento_consumo;
        }

        $this->movimientos_consumo = $detalle;
        $facturas_movimiento_consumo = array_values($facturas_movimiento_consumo);
        usort($facturas_movimiento_consumo, function (array $a, array $b) {
            $fecha_a = strtotime((string)$a['inm_factura_compra_fecha']);
            $fecha_b = strtotime((string)$b['inm_factura_compra_fecha']);

            if ($fecha_a === false && $fecha_b === false) {
                return (int)$a['inm_factura_compra_id'] <=> (int)$b['inm_factura_compra_id'];
            }
            if ($fecha_a === false) {
                return 1;
            }
            if ($fecha_b === false) {
                return -1;
            }

            if ($fecha_a === $fecha_b) {
                return (int)$a['inm_factura_compra_id'] <=> (int)$b['inm_factura_compra_id'];
            }

            return $fecha_b <=> $fecha_a;
        });

        $this->facturas_movimiento_consumo = $facturas_movimiento_consumo;
        $this->total_asignado_ubicacion = $total_asignado_ubicacion;

        $retorno = 'asigna_insumos_gastos';
        $btn_action_next = $this->html->hidden('btn_action_next', value: $retorno);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;

        return $this->registro;
    }

    public function asigna_insumos_gastos_bd(bool $header, bool $ws = false): array|stdClass
    {
        $this->link->beginTransaction();

        if (!isset($_POST['inm_factura_compra_id']) || trim($_POST['inm_factura_compra_id']) === '') {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error no se selecciono ninguna factura'
                , data: $_POST, header: $header, ws: $ws);
        }

        if (!isset($_POST['inm_ubicacion_id']) || trim($_POST['inm_ubicacion_id']) === '') {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error no se selecciono ninguna ubicacion'
                , data: $_POST, header: $header, ws: $ws);
        }

        if (isset($_POST['factura_completa']) && trim($_POST['factura_completa']) !== '') {
            $filtro_detalle['inm_factura_compra.id'] = $_POST['inm_factura_compra_id'];
            $r_inm_detalle_factura_compra = (new inm_detalle_factura_compra(link: $this->link))->filtro_and(
                filtro: $filtro_detalle);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al generar link', data: $r_inm_detalle_factura_compra,
                    header: $header, ws: $ws);
            }

            if ($r_inm_detalle_factura_compra->n_registros <= 0) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error no se selecciono ninguna factura'
                    , data: $r_inm_detalle_factura_compra, header: $header, ws: $ws);
            }

            foreach ($r_inm_detalle_factura_compra->registros as $registro_fac) {
                $filtro_mov['inm_detalle_factura_compra.id'] = $registro_fac['inm_detalle_factura_compra_id'];
                $r_inm_movimiento_consumo = (new inm_movimiento_consumo(link: $this->link))->filtro_and(
                    filtro: $filtro_mov);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al generar link', data: $r_inm_movimiento_consumo,
                        header: $header, ws: $ws);
                }

                if ($r_inm_movimiento_consumo->n_registros > 0) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error un elemento de la factura ya esta asignado a otra factura'
                        , data: $r_inm_movimiento_consumo, header: $header, ws: $ws);
                }

                $registro['inm_ubicacion_id'] = $_POST['inm_ubicacion_id'];
                $registro['inm_producto_id'] = $registro_fac['inm_producto_id'];
                $registro['inm_detalle_factura_compra_id'] = $registro_fac['inm_detalle_factura_compra_id'];
                $registro['fecha'] = date('Y-m-d');
                $registro['cantidad'] = $registro_fac['inm_detalle_factura_compra_cantidad'];
                $registro['valor_unitario'] = $registro_fac['inm_detalle_factura_compra_valor_unitario'];
                $registro['total'] = $registro_fac['inm_detalle_factura_compra_total'];
                $r_inm_movimiento_consumo = (new inm_movimiento_consumo(link: $this->link))->alta_registro(
                    registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al generar link', data: $r_inm_movimiento_consumo,
                        header: $header, ws: $ws);
                }
            }
        }

        if (isset($_POST['asigna_insumo']) && trim($_POST['asigna_insumo']) !== '') {
            $r_inm_detalle_factura_compra = (new inm_detalle_factura_compra(link: $this->link))->registro(
                registro_id: $_POST['inm_detalle_factura_compra_id']);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al generar link', data: $r_inm_detalle_factura_compra,
                    header: $header, ws: $ws);
            }

            $valor_unitario_con_imp = $r_inm_detalle_factura_compra['inm_detalle_factura_compra_total'] /
                $r_inm_detalle_factura_compra['inm_detalle_factura_compra_cantidad'];

            $total = $valor_unitario_con_imp * $_POST['cantidad_consumo'];

            $registro['inm_ubicacion_id'] = $_POST['inm_ubicacion_id'];
            $registro['inm_producto_id'] = $r_inm_detalle_factura_compra['inm_producto_id'];
            $registro['inm_detalle_factura_compra_id'] = $_POST['inm_detalle_factura_compra_id'];
            $registro['fecha'] = date('Y-m-d');
            $registro['cantidad'] = $_POST['cantidad_consumo'];
            $registro['valor_unitario'] = $valor_unitario_con_imp;
            $registro['total'] = $total;
            $r_inm_movimiento_consumo = (new inm_movimiento_consumo(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al generar link', data: $r_inm_movimiento_consumo,
                    header: $header, ws: $ws);
            }
        }

        $this->link->commit();

        if ($header) {
            $retorno = $_SERVER['HTTP_REFERER'];
            header('Location:' . $retorno);
            exit;
        }
        if ($ws) {
            header('Content-Type: application/json');
            try {
                echo json_encode($r_inm_movimiento_consumo, JSON_THROW_ON_ERROR);
            } catch (Throwable $e) {
                return $this->retorno_error(mensaje: 'Error al maquetar estados', data: $e, header: $header, ws: $ws);
            }
            exit;
        }


        return $r_inm_movimiento_consumo;
    }


    /**
     * Vista para asignacion de costo
     * @param bool $header Retorna datos via WEB
     * @param bool $ws Retorna datos vis JSON
     * @return array|stdClass
     */
    public function asigna_costo(bool $header, bool $ws = false): array|stdClass
    {

        $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $r_modifica, header: $header, ws: $ws);
        }

        $keys_selects = array();
        $columns_ds = array('inm_concepto_id', 'inm_concepto_descripcion');
        $keys_selects = $this->key_select(cols: 6, con_registros: true, filtro: array(),
            key: 'inm_concepto_id', keys_selects: $keys_selects, id_selected: -1, label: 'Concepto',
            columns_ds: $columns_ds, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_presupuesto', keys_selects: $keys_selects,
            place_holder: 'Monto Presupuesto', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $columns_ds = array('inm_ubicacion_ubicacion');
        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $inm_ubicacion_id = (new inm_ubicacion_html(html: $this->html_base))->select_inm_ubicacion_id(
            cols: 6, con_registros: true, id_selected: $this->registro_id, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_ubicacion_id, header: $header, ws: $ws);
        }

        $this->inputs->inm_ubicacion_seleccionado_id = $inm_ubicacion_id;

        $filtro_presupuesto = [
            'inm_ubicacion.id' => $this->registro_id,
        ];
        $r_presupuestos = (new inm_presupuesto_costo(link: $this->link))->filtro_and(filtro: $filtro_presupuesto);
        if (errores::$error) {
            $this->link->rollBack();
            $this->retorno_error(mensaje: 'Error al validar si existe registro de presupuesto', data: $r_presupuestos,
                header: $header, ws: $ws);
        }

        $presupuestos_con_detalle = [];
        $modelo_proveedor = new gt_proveedor(link: $this->link);
        $modelo_forma_pago = new cat_sat_forma_pago(link: $this->link);
        $modelo_concepto = new inm_concepto(link: $this->link);
        $grupos_tipo_concepto = [];
        foreach ($r_presupuestos->registros as $presupuesto) {
            $filtro_costo = [
                'inm_ubicacion.id' => $this->registro_id,
                'inm_concepto.id' => $presupuesto['inm_concepto_id']
            ];
            $r_costos = (new inm_costo(link: $this->link))->filtro_and(filtro: $filtro_costo);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener input', data: $r_costos, header: $header,
                    ws: $ws);
            }

            $costos_con_pagos = [];
            $total_gastado = 0;
            foreach ($r_costos->registros as $costo) {
                $filtro_pago = ['inm_costo.id' => $costo['inm_costo_id']];
                $r_pagos = (new inm_pago_costo(link: $this->link))->filtro_and(filtro: $filtro_pago);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener input', data: $r_pagos, header: $header,
                        ws: $ws);
                }

                $pagos_registrados = [];
                foreach ($r_pagos->registros as $pago) {

                    $name = 'gt_proveedor_id[' . $pago['inm_pago_costo_id'] . ']';
                    $gt_proveedor_id = $this->html->select_catalogo(cols: 12, con_registros: true,
                        id_selected: $pago['gt_proveedor_id'], modelo: $modelo_proveedor, id_css: $name,
                        label: 'Proveedor', name: $name, oculta_label: true);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al obtener input', data: $gt_proveedor_id, header: $header,
                            ws: $ws);
                    }

                    $pago['gt_proveedor_id'] = $gt_proveedor_id;
                    
                    $name = 'cat_sat_forma_pago_id[' . $pago['inm_pago_costo_id'] . ']';
                    $cat_sat_forma_pago_id = $this->html->select_catalogo(cols: 12, con_registros: true,
                        id_selected: $pago['cat_sat_forma_pago_id'], modelo: $modelo_forma_pago,
                        columns_ds: ['cat_sat_forma_pago_descripcion'], id_css: $name, label: 'Forma de Pago',
                        name: $name, oculta_label: true);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al obtener input', data: $cat_sat_forma_pago_id, header: $header,
                            ws: $ws);
                    }

                    $pago['cat_sat_forma_pago_id'] = $cat_sat_forma_pago_id;

                    $button = $this->html->button_para_java(id_css: 'modifica_'.$pago['inm_pago_costo_id'],
                        style: 'info', tag:  'Modifica', css_extra: 'col-sm-6 modifica_pago_costo',
                        data_value: $pago['inm_pago_costo_id']);
                    if(errores::$error){
                        return $this->retorno_error(
                            mensaje: 'Error al btn_collapse_all',data:  $button, header: $header,ws:  $ws);
                    }

                    $pago['modifica'] = $button;

                    $params = array('accion_retorno' => 'asigna_costo', 'seccion_retorno' => 'inm_ubicacion',
                        'id_retorno' => $this->registro_id);
                    $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                        registro_id: $pago['inm_pago_costo_id'], seccion: 'inm_pago_costo',
                        style: 'info', css_extra: 'botones', cols: 6, params: $params);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                            ws: $ws);
                    }

                    $pago['elimina_bd'] = $button;


                    $total_gastado += (float)$pago['inm_pago_costo_monto'];
                    $pagos_registrados[] = $pago;
                }

                $costo['pagos'] = $pagos_registrados;
                $costos_con_pagos[] = $costo;
            }

            /*$gt_proveedor_id = -1;
            if(isset($r_costos->registros[0]['gt_proveedor_id'])){
                $gt_proveedor_id = $r_costos->registros[0]['gt_proveedor_id'];
            }*/

            $name = 'gt_proveedor_id[' . $presupuesto['inm_presupuesto_costo_id'] . ']';
            $gt_proveedor_id = $this->html->select_catalogo(cols: 12, con_registros: true, id_selected: -1,
                modelo: $modelo_proveedor, id_css: 'gt_proveedor_id', label: 'Proveedor', name: $name,
                oculta_label: true);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener input', data: $gt_proveedor_id, header: $header,
                    ws: $ws);
            }

            $presupuesto['gt_proveedor_id'] = $gt_proveedor_id;

            $name = 'cat_sat_forma_pago_id[' . $presupuesto['inm_presupuesto_costo_id'] . ']';
            $cat_sat_forma_pago_id = $this->html->select_catalogo(cols: 12, con_registros: true, id_selected: -1,
                modelo: $modelo_forma_pago, columns_ds: ['cat_sat_forma_pago_descripcion'],
                id_css: 'cat_sat_forma_pago_id', label: 'Forma de Pago', name: $name, oculta_label: true);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener input', data: $cat_sat_forma_pago_id, header: $header, ws: $ws);
            }

            $presupuesto['cat_sat_forma_pago_id'] = $cat_sat_forma_pago_id;

            $presupuesto['costos'] = $costos_con_pagos;
            $presupuesto['total_gastado'] = $total_gastado;


            $button = $this->html->button_para_java(id_css: 'modifica_presupuesto_'.$presupuesto['inm_presupuesto_costo_id'],
                style: 'info', tag:  'Modifica', css_extra: 'col-sm-6 modifica_presupuesto',
                data_value: $presupuesto['inm_presupuesto_costo_id']);
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al btn_collapse_all',data:  $button, header: $header,ws:  $ws);
            }

            $presupuesto['modifica'] = $button;


            $params = array('accion_retorno' => 'asigna_costo', 'seccion_retorno' => 'inm_ubicacion',
                'id_retorno' => $this->registro_id);
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $presupuesto['inm_presupuesto_costo_id'], seccion: 'inm_presupuesto_costo',
                style: 'danger', css_extra: 'botones', cols: 6, params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }

            $presupuesto['elimina_bd'] = $button;

            $inm_tipo_concepto_id = $presupuesto['inm_tipo_concepto_id'] ?? null;
            $inm_tipo_concepto_descripcion = $presupuesto['inm_tipo_concepto_descripcion'] ?? null;

            if ($inm_tipo_concepto_id === null) {
                $r_concepto = $modelo_concepto->registro(registro_id: $presupuesto['inm_concepto_id']);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener concepto', data: $r_concepto,
                        header: $header, ws: $ws);
                }
                $inm_tipo_concepto_id = $r_concepto['inm_tipo_concepto_id'] ?? 0;
                $inm_tipo_concepto_descripcion = $r_concepto['inm_tipo_concepto_descripcion'] ?? 'SIN TIPO';
            }

            if (!isset($grupos_tipo_concepto[$inm_tipo_concepto_id])) {
                $grupos_tipo_concepto[$inm_tipo_concepto_id] = [
                    'inm_tipo_concepto_id' => $inm_tipo_concepto_id,
                    'inm_tipo_concepto_descripcion' => $inm_tipo_concepto_descripcion,
                    'total_presupuesto' => 0,
                    'total_gastado' => 0,
                    'presupuestos' => [],
                ];
            }

            $grupos_tipo_concepto[$inm_tipo_concepto_id]['total_presupuesto'] +=
                (float)($presupuesto['inm_presupuesto_costo_monto_presupuesto'] ?? 0);
            $grupos_tipo_concepto[$inm_tipo_concepto_id]['total_gastado'] +=
                (float)($presupuesto['total_gastado'] ?? 0);

            $grupos_tipo_concepto[$inm_tipo_concepto_id]['presupuestos'][] = $presupuesto;
        }

        uasort($grupos_tipo_concepto, fn($a, $b) => $a['inm_tipo_concepto_id'] <=> $b['inm_tipo_concepto_id']);

        $this->presupuestos = array_values($grupos_tipo_concepto);

        $inm_ubicacion_id = $this->html->hidden(name: 'inm_ubicacion_id', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_ubicacion_id, header: $header, ws: $ws);
        }

        $this->inputs->inm_ubicacion_id = $inm_ubicacion_id;

        $link_presupuesto_costo_alta_bd = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_presupuesto_costo');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener link_presupuesto_costo_alta_bd', data: $link_presupuesto_costo_alta_bd,
                header: $header, ws: $ws);
        }
        $this->link_presupuesto_costo_alta_bd = $link_presupuesto_costo_alta_bd;

        $link_costo_alta_bd = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_costo');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener link_costo_alta_bd', data: $link_costo_alta_bd,
                header: $header, ws: $ws);
        }
        $this->link_costo_alta_bd = $link_costo_alta_bd;

        $retorno = 'asigna_costo';
        $btn_action_next = $this->html->hidden('btn_action_next', value: $retorno);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;

        return $r_modifica;
    }

    public function asigna_validacion(bool $header, bool $ws = false): array|stdClass
    {

        $documento_rppc = $this->html->input_file(cols: 12, name: 'rppc', row_upd: new stdClass(), value_vacio: false,
            place_holder: 'RPPC', required: false);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs', data: $documento_rppc, header: $header, ws: $ws);
        }

        $this->inputs->documento_rppc = $documento_rppc;

        $data_row = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener registro', data: $data_row, header: $header, ws: $ws);
        }

        $keys_selects = (new _ubicacion())->keys_selects_base(controler: $this, data_row: $data_row, disableds: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener keys_selects', data: $keys_selects, header: $header, ws: $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana2');
        $link_validacion_bd = $this->obj_link->link_con_id(accion: 'validacion_bd',
            link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_validacion_bd,
                header: $header, ws: $ws);
        }

        $this->link_validacion_bd = $link_validacion_bd;
        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        $filtro_inm_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 34;
        $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar doc', data: $r_inm_doc_ubicacion,
                header: $header, ws: $ws);
        }

        if ($r_inm_doc_ubicacion->n_registros > 0) {
            $button_inm_doc_ubicacion_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga = $button_inm_doc_ubicacion_descarga;

            $button_inm_doc_ubicacion_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_vista_previa = $button_inm_doc_ubicacion_vista_previa;

            $button_inm_doc_ubicacion_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_zip = $button_inm_doc_ubicacion_descarga_zip;

            $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana2');
            $button_inm_doc_ubicacion_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_ubicacion_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_elimina_bd = $button_inm_doc_ubicacion_elimina_bd;
        }

        return $base;
    }

    public function asigna_firmado_por_aprobar(bool $header, bool $ws = false): array|stdClass
    {
        $documento_poder = $this->html->input_file(cols: 12, name: 'poder', row_upd: new stdClass(), value_vacio: false,
            place_holder: 'Poder', required: false);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs', data: $documento_poder, header: $header, ws: $ws);
        }

        $this->inputs->documento_poder = $documento_poder;

        $filtro_poder['inm_ubicacion.id'] = $this->registro_id;
        $r_inm_poder = (new inm_poder(link: $this->link))->filtro_and(filtro: $filtro_poder);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_inm_poder,
                header: $header, ws: $ws);
        }

        $this->row_upd->inm_notaria_id = -1;
        $this->row_upd->numero_escritura_poder = '';
        $this->row_upd->fecha_poder = '';
        if ($r_inm_poder->n_registros > 0) {
            $this->row_upd->inm_notaria_id = $r_inm_poder->registros[0]['inm_poder_inm_notaria_id'];
            $this->row_upd->numero_escritura_poder = $r_inm_poder->registros[0]['inm_poder_numero_escritura_poder'];
            $this->row_upd->fecha_poder = $r_inm_poder->registros[0]['inm_poder_fecha_poder'];
        }

        $data_row = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener registro', data: $data_row, header: $header, ws: $ws);
        }

        $keys_selects = (new _ubicacion())->keys_selects_base(controler: $this, data_row: $data_row, disableds: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener keys_selects', data: $keys_selects, header: $header, ws: $ws);
        }

        $columns_ds = array('inm_notaria_id', 'inm_notaria_descripcion');
        $keys_selects = $this->key_select(cols: 12, con_registros: true, filtro: array(), key: 'inm_notaria_id',
            keys_selects: $keys_selects, id_selected: $this->row_upd->inm_notaria_id, label: 'Notaria',
            columns_ds: $columns_ds, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'numero_escritura_poder', keys_selects: $keys_selects,
            place_holder: 'No. Escritura Poder', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $fecha = $this->html->input_fecha(cols: 6, row_upd: $this->row_upd, value_vacio: false,
            name: 'fecha_poder', place_holder: 'Fecha Poder', required: false, value: $this->row_upd->fecha_poder);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar fecha',
                data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha_poder = $fecha;

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana6');
        $link_firmado_por_aprobar_bd = $this->obj_link->link_con_id(accion: 'firmado_por_aprobar_bd',
            link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_firmado_por_aprobar_bd,
                header: $header, ws: $ws);
        }

        $this->link_firmado_por_aprobar_bd = $link_firmado_por_aprobar_bd;
        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        $filtro_inm_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 35;
        $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar doc', data: $r_inm_doc_ubicacion,
                header: $header, ws: $ws);
        }

        if ($r_inm_doc_ubicacion->n_registros > 0) {
            $button_inm_doc_ubicacion_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_firmado_por_aprobar = $button_inm_doc_ubicacion_descarga;

            $button_inm_doc_ubicacion_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_vista_previa_firmado_por_aprobar = $button_inm_doc_ubicacion_vista_previa;

            $button_inm_doc_ubicacion_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_zip_firmado_por_aprobar = $button_inm_doc_ubicacion_descarga_zip;

            $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana5');
            $button_inm_doc_ubicacion_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_ubicacion_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_elimina_bd_firmado_por_aprobar = $button_inm_doc_ubicacion_elimina_bd;
        }

        return $base;
    }

    public function asigna_firmado(bool $header, bool $ws = false): array|stdClass
    {

        $filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 1;
        $r_cheque = (new inm_rel_cheque_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        $documento_poliza_firmada = "";
        if ($r_cheque->n_registros > 0) {
            $documento_poliza_firmada = $this->html->input_file(cols: 12, name: 'poliza_firmada', row_upd: new stdClass(),
                value_vacio: false, place_holder: 'Poliza Firmada', required: false);
            if (errores::$error) {
                return $this->retorno_error(
                    mensaje: 'Error al obtener inputs', data: $documento_poliza_firmada, header: $header, ws: $ws);
            }
        }

        $this->inputs->documento_poliza_firmada = $documento_poliza_firmada;

        $filtro_transfer['inm_ubicacion.id'] = $this->registro_id;
        $r_transferencia = (new inm_rel_transferencia_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_transfer);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_transferencia,
                header: $header, ws: $ws);
        }

        $documento_transferencia = "";
        if ($r_transferencia->n_registros > 0) {
            $documento_transferencia = $this->html->input_file(cols: 12, name: 'transferencia', row_upd: new stdClass(),
                value_vacio: false, place_holder: 'Comprobante Transferencia', required: false);
            if (errores::$error) {
                return $this->retorno_error(
                    mensaje: 'Error al obtener inputs', data: $documento_transferencia, header: $header, ws: $ws);
            }
        }

        $this->inputs->documento_transferencia = $documento_transferencia;

        $filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 2;
        $r_cheque = (new inm_rel_cheque_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        $documento_poliza_comision_firmada = "";
        if ($r_cheque->n_registros > 0) {
            $documento_poliza_comision_firmada = $this->html->input_file(cols: 12, name: 'poliza_comision_firmada', row_upd: new stdClass(),
                value_vacio: false, place_holder: 'Poliza Comision Firmada', required: false);
            if (errores::$error) {
                return $this->retorno_error(
                    mensaje: 'Error al obtener inputs', data: $documento_poliza_firmada, header: $header, ws: $ws);
            }
        }

        $this->inputs->documento_poliza_comision_firmada = $documento_poliza_comision_firmada;

        $filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 3;
        $r_cheque = (new inm_rel_cheque_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        $documento_poliza_secundaria_firmada = "";
        if ($r_cheque->n_registros > 0) {
            $documento_poliza_secundaria_firmada = $this->html->input_file(cols: 12, name: 'poliza_secundaria_firmada', row_upd: new stdClass(),
                value_vacio: false, place_holder: 'Poliza Secundaria Firmada', required: false);
            if (errores::$error) {
                return $this->retorno_error(
                    mensaje: 'Error al obtener inputs', data: $documento_poliza_firmada, header: $header, ws: $ws);
            }
        }
        $this->inputs->documento_poliza_secundaria_firmada = $documento_poliza_secundaria_firmada;

        $data_row = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener registro', data: $data_row, header: $header, ws: $ws);
        }


        $keys_selects = (new _ubicacion())->keys_selects_base(controler: $this, data_row: $data_row, disableds: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener keys_selects', data: $keys_selects, header: $header, ws: $ws);
        }


        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana7');
        $link_firmado_bd = $this->obj_link->link_con_id(accion: 'firmado_bd',
            link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_firmado_bd,
                header: $header, ws: $ws);
        }

        $this->link_firmado_bd = $link_firmado_bd;
        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        $filtro_inm_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 36;
        $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar doc', data: $r_inm_doc_ubicacion,
                header: $header, ws: $ws);
        }

        if ($r_inm_doc_ubicacion->n_registros > 0) {
            $this->descripcion_poliza_firmada = 'Poliza Firmada';
            $button_inm_doc_ubicacion_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_firmado = $button_inm_doc_ubicacion_descarga;

            $button_inm_doc_ubicacion_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_vista_previa_firmado = $button_inm_doc_ubicacion_vista_previa;

            $button_inm_doc_ubicacion_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_zip_firmado = $button_inm_doc_ubicacion_descarga_zip;

            $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana6');
            $button_inm_doc_ubicacion_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_ubicacion_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_elimina_bd_firmado = $button_inm_doc_ubicacion_elimina_bd;
        }

        $filtro_inm_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 48;
        $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar doc', data: $r_inm_doc_ubicacion,
                header: $header, ws: $ws);
        }

        if ($r_inm_doc_ubicacion->n_registros > 0) {
            $this->descripcion_poliza_comision_firmada = 'Poliza Comision Firmada';
            $button_inm_doc_ubicacion_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_firmado_comision = $button_inm_doc_ubicacion_descarga;

            $button_inm_doc_ubicacion_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_vista_previa_firmado_comision = $button_inm_doc_ubicacion_vista_previa;

            $button_inm_doc_ubicacion_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_zip_firmado_comision = $button_inm_doc_ubicacion_descarga_zip;

            $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana6');
            $button_inm_doc_ubicacion_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_ubicacion_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_elimina_bd_firmado_comision = $button_inm_doc_ubicacion_elimina_bd;
        }

        $filtro_inm_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 49;
        $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar doc', data: $r_inm_doc_ubicacion,
                header: $header, ws: $ws);
        }

        if ($r_inm_doc_ubicacion->n_registros > 0) {
            $this->descripcion_comprobante_transferencia_firmada = 'Comprobante Transferencia';
            $button_inm_doc_ubicacion_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_transferencia_firmada = $button_inm_doc_ubicacion_descarga;

            $button_inm_doc_ubicacion_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_vista_previa_transferencia_firmada = $button_inm_doc_ubicacion_vista_previa;

            $button_inm_doc_ubicacion_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_zip_transferencia_firmada = $button_inm_doc_ubicacion_descarga_zip;

            $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana6');
            $button_inm_doc_ubicacion_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_ubicacion_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_elimina_bd_transferencia_firmada = $button_inm_doc_ubicacion_elimina_bd;
        }

        $filtro_inm_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 50;
        $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar doc', data: $r_inm_doc_ubicacion,
                header: $header, ws: $ws);
        }

        if ($r_inm_doc_ubicacion->n_registros > 0) {
            $this->descripcion_poliza_secundaria_firmada = 'Poliza Secundaria';
            $button_inm_doc_ubicacion_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_firmado_poliza_secundaria = $button_inm_doc_ubicacion_descarga;

            $button_inm_doc_ubicacion_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_vista_previa_firmado_poliza_secundaria = $button_inm_doc_ubicacion_vista_previa;

            $button_inm_doc_ubicacion_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_ubicacion_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_descarga_zip_firmado_poliza_secundaria = $button_inm_doc_ubicacion_descarga_zip;

            $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana6');
            $button_inm_doc_ubicacion_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_ubicacion->registros[0]['inm_doc_ubicacion_id'],
                seccion: 'inm_doc_ubicacion', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_ubicacion_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_ubicacion_elimina_bd_firmado_poliza_secundaria = $button_inm_doc_ubicacion_elimina_bd;
        }
        return $base;
    }

    public function asigna_solicitud_de_recurso(bool $header, bool $ws = false): array|stdClass
    {

        $data_row = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener registro', data: $data_row, header: $header, ws: $ws);
        }

        if (!isset($this->row_upd->nombre_beneficiario) || $this->row_upd->nombre_beneficiario === '') {
            $this->row_upd->nombre_beneficiario = $data_row->inm_ubicacion_razon_social;
        }

        /*$filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 1;
        $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        if($r_cheque->n_registros > 0) {
            $this->row_upd->nombre_beneficiario = $r_cheque->registros[0]['inm_cheque_nombre_beneficiario'];
            $this->row_upd->monto = $r_cheque->registros[0]['inm_cheque_monto'];
        }

        $filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 2;
        $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        if($r_cheque->n_registros > 0) {
            $this->row_upd->monto_comision = $r_cheque->registros[0]['inm_cheque_monto'];
        }

        $filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 3;
        $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        if($r_cheque->n_registros > 0) {
            $this->row_upd->monto_cheque_secundario = $r_cheque->registros[0]['inm_cheque_monto'];
        }
        
        $filtro_transfe['inm_ubicacion.id'] = $this->registro_id;
        $r_transferencia = (new inm_transferencia(link: $this->link))->filtro_and(filtro: $filtro_transfe);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_transferencia,
                header: $header, ws: $ws);
        }

        if($r_transferencia->n_registros > 0) {
            $this->row_upd->monto_transferencia = $r_transferencia->registros[0]['inm_transferencia_monto'];
        }

        
        $filtro_efec['inm_ubicacion.id'] = $this->registro_id;
        $r_efectivo = (new inm_efectivo(link: $this->link))->filtro_and(filtro: $filtro_efec);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_efectivo,
                header: $header, ws: $ws);
        }

        if($r_efectivo->n_registros > 0) {
            $this->row_upd->efectivo = $r_efectivo->registros[0]['inm_efectivo_monto'];
        }*/

        $keys_selects = (new _ubicacion())->keys_selects_base(controler: $this, data_row: $data_row, disableds: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener keys_selects', data: $keys_selects, header: $header, ws: $ws);
        }

        $columns_ds = array('inm_tipo_gasto_id', 'inm_tipo_gasto_descripcion');
        $keys_selects = $this->key_select(cols: 12, con_registros: true, filtro: array(), key: 'inm_tipo_gasto_id',
            keys_selects: $keys_selects, id_selected: -1, label: 'Tipo Gasto',
            columns_ds: $columns_ds, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $columns_ds = array('inm_tipo_cheque_id', 'inm_tipo_cheque_descripcion');
        $keys_selects = $this->key_select(cols: 6, con_registros: true, filtro: array(), key: 'inm_tipo_cheque_id',
            keys_selects: $keys_selects, id_selected: -1, label: 'Tipo Cheque',
            columns_ds: $columns_ds, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $columns_ds = array('bn_cuenta_id', 'bn_cuenta_descripcion');
        $keys_selects = $this->key_select(cols: 6, con_registros: true, filtro: array(), key: 'bn_cuenta_id',
            keys_selects: $keys_selects, id_selected: -1, label: 'Cuenta',
            columns_ds: $columns_ds, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'nombre_beneficiario', keys_selects: $keys_selects,
            place_holder: 'Nombre Beneficiario', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'monto', keys_selects: $keys_selects,
            place_holder: 'Monto', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_cheque_secundario', keys_selects: $keys_selects,
            place_holder: 'Monto Secundario', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_transferencia', keys_selects: $keys_selects,
            place_holder: 'Monto Transferencia', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_comision', keys_selects: $keys_selects,
            place_holder: 'Monto Comision', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'efectivo', keys_selects: $keys_selects,
            place_holder: 'Efectivo', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $order = array('inm_cheque.fecha_alta' => 'DESC');
        $r_inm_cheque = (new inm_rel_cheque_ubicacion(link: $this->link))->filtro_and(filtro: $filtro, order: $order);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_cheque, header: $header,
                ws: $ws);
        }

        $registros = array();
        $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => $this->seccion,
            'id_retorno' => $this->registro_id);

        if (isset($_GET['pestana_general_actual'])) {
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana3';
        }
        foreach ($r_inm_cheque->registros as $inm_cheque) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_cheque['inm_cheque_id'], seccion: 'inm_cheque', style: 'danger',
                params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_cheque['elimina_bd'] = $button;

            $button = $this->html->button_href(accion: 'solicitud_gasto', etiqueta: 'Solicitud de Gasto',
                registro_id: $inm_cheque['inm_cheque_id'], seccion: 'inm_cheque', style: 'info',
                params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_cheque['solicitud_gasto'] = $button;

            $filtro_rel_doc_che['inm_cheque.id'] = $inm_cheque['inm_cheque_id'];
            $r_rel_doc_cheque = (new inm_rel_doc_cheque_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_rel_doc_che);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $r_rel_doc_cheque, header: $header,
                    ws: $ws);
            }

            if ($r_rel_doc_cheque->n_registros > 0) {
                $button_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga, header: $header, ws: $ws);
                }

                $button_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_vista_previa, header: $header, ws: $ws);
                }

                $button_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga_zip, header: $header, ws: $ws);
                }

                $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                    'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana2');
                $button_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $r_rel_doc_cheque->registros[0]['inm_rel_doc_cheque_ubicacion_id'],
                    seccion: 'inm_rel_doc_cheque_ubicacion', style: 'danger', params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_elimina_bd,
                        header: $header, ws: $ws);
                }

                $res = "<tr>
                    <td>$button_descarga</td>
                    <td>$button_vista_previa</td>
                    <td>$button_descarga_zip</td>
                    <td>$button_elimina_bd</td>
                    </tr>";
            } else {
                $button = $this->html->input_file(cols: 12, name: 'documentos[36][]', row_upd: new stdClass(),
                    value_vacio: false, place_holder: 'Subir Documento', required: false, con_label: false);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $button, header: $header,
                        ws: $ws);
                }
                $res = "<tr>
                <td colspan='6'>$button</td>
                </tr>";
            }

            $inm_cheque['documento'] = $res;

            $registros[] = $inm_cheque;
        }

        $this->cheques = $registros;

        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $order = array('inm_transferencia.fecha_alta' => 'DESC');
        $r_inm_transferencia = (new inm_rel_transferencia_ubicacion(link: $this->link))->filtro_and(filtro: $filtro, order: $order);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_transferencia, header: $header,
                ws: $ws);
        }

        $registros = array();
        $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => $this->seccion,
            'id_retorno' => $this->registro_id);

        if (isset($_GET['pestana_general_actual'])) {
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana3';
        }
        foreach ($r_inm_transferencia->registros as $inm_transferencia) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_transferencia['inm_transferencia_id'], seccion: 'inm_transferencia', style: 'danger',
                params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_transferencia['elimina_bd'] = $button;

            $filtro_rel_doc_trns['inm_transferencia.id'] = $inm_transferencia['inm_transferencia_id'];
            $r_rel_doc_transferencia = (new inm_rel_doc_transferencia_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_rel_doc_trns);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $r_rel_doc_transferencia, header: $header,
                    ws: $ws);
            }

            if ($r_rel_doc_transferencia->n_registros > 0) {
                $button_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga, header: $header, ws: $ws);
                }

                $button_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_vista_previa, header: $header, ws: $ws);
                }

                $button_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga_zip, header: $header, ws: $ws);
                }

                $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                    'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana2');
                $button_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $r_rel_doc_transferencia->registros[0]['inm_rel_doc_transferencia_ubicacion_id'],
                    seccion: 'inm_rel_doc_transferencia_ubicacion', style: 'danger', params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_elimina_bd,
                        header: $header, ws: $ws);
                }

                $res = "<tr>
                    <td>$button_descarga</td>
                    <td>$button_vista_previa</td>
                    <td>$button_descarga_zip</td>
                    <td>$button_elimina_bd</td>
                    </tr>";
            } else {
                $button = $this->html->input_file(cols: 12, name: 'documentos[36][]', row_upd: new stdClass(),
                    value_vacio: false, place_holder: 'Subir Documento', required: false, con_label: false);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $button, header: $header,
                        ws: $ws);
                }
                $res = "<tr>
                <td colspan='6'>$button</td>
                </tr>";
            }

            $inm_transferencia['documento'] = $res;

            $registros[] = $inm_transferencia;
        }


        $this->transferencias = $registros;

        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $order = array('inm_efectivo.fecha_alta' => 'DESC');
        $r_inm_efectivo = (new inm_rel_efectivo_ubicacion(link: $this->link))->filtro_and(filtro: $filtro, order: $order);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_efectivo, header: $header,
                ws: $ws);
        }

        $registros = array();
        $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => $this->seccion,
            'id_retorno' => $this->registro_id);

        if (isset($_GET['pestana_general_actual'])) {
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana3';
        }
        foreach ($r_inm_efectivo->registros as $inm_efectivo) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_efectivo['inm_efectivo_id'], seccion: 'inm_efectivo', style: 'danger',
                params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_efectivo['elimina_bd'] = $button;

            $registros[] = $inm_efectivo;
        }

        $this->efectivos = $registros;

        $params_retorno = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana3');
        $link_solicitud_de_recurso_bd = $this->obj_link->link_con_id(accion: 'solicitud_de_recurso_bd',
            link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params_retorno);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_solicitud_de_recurso_bd,
                header: $header, ws: $ws);
        }

        $this->link_solicitud_de_recurso_bd = $link_solicitud_de_recurso_bd;
        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        return $base;
    }

    public function asigna_emision_de_recurso(bool $header, bool $ws = false): array|stdClass
    {

        $data_row = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener registro', data: $data_row, header: $header, ws: $ws);
        }

        /*$filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 1;
        $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        if($r_cheque->n_registros > 0) {
            $this->row_upd->nombre_beneficiario = $r_cheque->registros[0]['inm_cheque_nombre_beneficiario'];
            $this->row_upd->numero_cheque = $r_cheque->registros[0]['inm_cheque_numero_cheque'];
            $this->row_upd->monto = $r_cheque->registros[0]['inm_cheque_monto'];
        }

        $filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 2;
        $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        if($r_cheque->n_registros > 0) {
            $this->row_upd->numero_cheque_comision = $r_cheque->registros[0]['inm_cheque_numero_cheque'];
            $this->row_upd->monto_comision = $r_cheque->registros[0]['inm_cheque_monto'];
        }

        $filtro_che['inm_ubicacion.id'] = $this->registro_id;
        $filtro_che['inm_tipo_cheque.id'] = 3;
        $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                header: $header, ws: $ws);
        }

        if($r_cheque->n_registros > 0) {
            $this->row_upd->numero_cheque_secundario = $r_cheque->registros[0]['inm_cheque_numero_cheque'];
            $this->row_upd->monto_cheque_secundario = $r_cheque->registros[0]['inm_cheque_monto'];
        }

        $filtro_transfe['inm_ubicacion.id'] = $this->registro_id;
        $r_transferencia = (new inm_transferencia(link: $this->link))->filtro_and(filtro: $filtro_transfe);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_transferencia,
                header: $header, ws: $ws);
        }

        if($r_transferencia->n_registros > 0) {
            $this->row_upd->transferencia = $r_transferencia->registros[0]['inm_transferencia_transferencia'];
            $this->row_upd->monto_transferencia = $r_transferencia->registros[0]['inm_transferencia_monto'];
        }


        $filtro_efec['inm_ubicacion.id'] = $this->registro_id;
        $r_efectivo = (new inm_efectivo(link: $this->link))->filtro_and(filtro: $filtro_efec);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_efectivo,
                header: $header, ws: $ws);
        }

        if($r_efectivo->n_registros > 0) {
            $this->row_upd->efectivo = $r_efectivo->registros[0]['inm_efectivo_monto'];
        }*/

        $keys_selects = (new _ubicacion())->keys_selects_base(controler: $this, data_row: $data_row, disableds: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener keys_selects', data: $keys_selects, header: $header, ws: $ws);
        }

        $modelo = new inm_tipo_cheque(link: $this->link);
        $inm_tipo_cheque_id = $this->html->select_catalogo(cols: 6, con_registros: true,
            id_selected: -1, modelo: $modelo, disabled: true,
            id_css: 'inm_tipo_cheque_sl_id', label: 'Tipo Cheque', name: 'inm_tipo_cheque_sl_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_tipo_cheque_id, header: $header, ws: $ws);
        }

        $this->inputs->inm_tipo_cheque_sl_id = $inm_tipo_cheque_id;

        $modelo = new bn_cuenta(link: $this->link);
        $bn_cuenta_id = $this->html->select_catalogo(cols: 6, con_registros: true, id_selected: -1, modelo: $modelo,
            id_css: 'bn_cuenta_sl_id', label: 'Cuenta', name: 'bn_cuenta_sl_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $bn_cuenta_id, header: $header, ws: $ws);
        }

        $this->inputs->bn_cuenta_sl_id = $bn_cuenta_id;

        $bn_cuenta_id = $this->html->select_catalogo(cols: 6, con_registros: true, id_selected: -1, modelo: $modelo,
            id_css: 'bn_cuenta_sl_trs_id', label: 'Cuenta', name: 'bn_cuenta_sl_trs_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $bn_cuenta_id, header: $header, ws: $ws);
        }

        $this->inputs->bn_cuenta_sl_trs_id = $bn_cuenta_id;

        $inm_tipo_gasto_sl_id = $this->html->hidden(name: 'inm_tipo_gasto_sl_id', value: "");
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_tipo_gasto_sl_id, header: $header,
                ws: $ws);
        }

        $this->inputs->inm_tipo_gasto_sl_id = $inm_tipo_gasto_sl_id;

        $registro_ajustar_id = $this->html->hidden(name: 'registro_ajustar_id', value: "");
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $registro_ajustar_id, header: $header,
                ws: $ws);
        }

        $this->inputs->registro_ajustar_id = $registro_ajustar_id;

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'nombre_beneficiario_emision', keys_selects: $keys_selects,
            place_holder: 'Nombre Beneficiario', required: false, disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'numero_cheque', keys_selects: $keys_selects,
            place_holder: 'No. Cheque', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_emision', keys_selects: $keys_selects,
            place_holder: 'Monto', required: false, disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'numero_cheque_secundario',
            keys_selects: $keys_selects, place_holder: 'No. Cheque Sec', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_cheque_secundario',
            keys_selects: $keys_selects, place_holder: 'Monto Secundario', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'transferencia', keys_selects: $keys_selects,
            place_holder: 'Concepto Transferencia', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_transferencia_emision',
            keys_selects: $keys_selects, place_holder: 'Monto Transferencia', required: false, disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'numero_cheque_comision', keys_selects: $keys_selects,
            place_holder: 'No. Cheque Comision', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_comision', keys_selects: $keys_selects,
            place_holder: 'Monto Comision', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'efectivo_emision', keys_selects: $keys_selects,
            place_holder: 'Efectivo', required: false, disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $order = array('inm_cheque.fecha_alta' => 'DESC');
        $r_inm_cheque = (new inm_rel_cheque_ubicacion(link: $this->link))->filtro_and(filtro: $filtro, order: $order);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_cheque, header: $header,
                ws: $ws);
        }

        $registros = array();
        $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => $this->seccion,
            'id_retorno' => $this->registro_id);

        if (isset($_GET['pestana_general_actual'])) {
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana3';
        }
        foreach ($r_inm_cheque->registros as $inm_cheque) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_cheque['inm_rel_cheque_ubicacion_id'], seccion: 'inm_rel_cheque_ubicacion',
                style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_cheque['elimina_bd'] = $button;

            $button = $this->html->button_href(accion: 'solicitud_gasto', etiqueta: 'Solicitud de Gasto',
                registro_id: $inm_cheque['inm_cheque_id'], seccion: 'inm_cheque', style: 'info  ',
                params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_cheque['solicitud_gasto'] = $button;

            $check = "<input type='checkbox'  class='checkbox_reg' 
                        data-movimiento = 'cheque'
                        data-nombre_beneficiario = '$inm_cheque[inm_cheque_nombre_beneficiario]'
                        data-numero_cheque = '$inm_cheque[inm_cheque_numero_cheque]'
                        data-monto = '$inm_cheque[inm_cheque_monto]'
                        data-inm_tipo_cheque_id = '$inm_cheque[inm_tipo_cheque_id]'
                        data-bn_cuenta_id = '$inm_cheque[bn_cuenta_id]'
                        data-inm_tipo_gasto_id = '1'
                        name='cheque_id' value='$inm_cheque[inm_cheque_id]'>";
            $inm_cheque['checkbox'] = $check;

            $filtro_rel_doc_che['inm_cheque.id'] = $inm_cheque['inm_cheque_id'];
            $r_rel_doc_cheque = (new inm_rel_doc_cheque_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_rel_doc_che);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $r_rel_doc_cheque, header: $header,
                    ws: $ws);
            }

            if ($r_rel_doc_cheque->n_registros > 0) {
                $button_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga, header: $header, ws: $ws);
                }

                $button_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_vista_previa, header: $header, ws: $ws);
                }

                $button_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga_zip, header: $header, ws: $ws);
                }

                $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                    'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana7');
                $button_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $r_rel_doc_cheque->registros[0]['inm_rel_doc_cheque_ubicacion_id'],
                    seccion: 'inm_rel_doc_cheque_ubicacion', style: 'danger', params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_elimina_bd,
                        header: $header, ws: $ws);
                }

                $res = "<tr>
                            <td colspan='6'>
                                <div class='content_btns'>
                                    <div class='content_btn'>
                                        $button_descarga
                                    </div>
                                    <div class='content_btn'>
                                        $button_vista_previa
                                    </div>
                                    <div class='content_btn'>
                                        $button_descarga_zip
                                    </div>
                                    <div class='content_btn'>
                                        $button_elimina_bd
                                    </div>
                                </div>
                            </td>
                        </tr>";
            } else {
                $name = "documentos_cheques[$inm_cheque[inm_cheque_id]][36][]";

                $button = $this->html->input_file(cols: 12, name: $name, row_upd: $this->row_upd,
                    value_vacio: false, place_holder: 'Subir Documento', required: false, con_label: false);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $button, header: $header,
                        ws: $ws);
                }
                $res = "<tr>
                <td colspan='6'>$button</td>
                </tr>";
            }

            $inm_cheque['documento'] = $res;

            $registros[] = $inm_cheque;
        }

        $this->cheques = $registros;

        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $order = array('inm_transferencia.fecha_alta' => 'DESC');
        $r_inm_transferencia = (new inm_rel_transferencia_ubicacion(link: $this->link))->filtro_and(filtro: $filtro,
            order: $order);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_transferencia, header: $header,
                ws: $ws);
        }

        $registros = array();
        $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => $this->seccion,
            'id_retorno' => $this->registro_id);

        if (isset($_GET['pestana_general_actual'])) {
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana3';
        }
        foreach ($r_inm_transferencia->registros as $inm_transferencia) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_transferencia['inm_rel_transferencia_ubicacion_id'],
                seccion: 'inm_rel_transferencia_ubicacion', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_transferencia['elimina_bd'] = $button;

            $button = $this->html->button_href(accion: 'solicitud_gasto', etiqueta: 'Solicitud de Gasto',
                registro_id: $inm_transferencia['inm_transferencia_id'], seccion: 'inm_transferencia', style: 'info  ',
                params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_transferencia['solicitud_gasto'] = $button;

            $check = "<input type='checkbox'  class='checkbox_reg' 
                        data-movimiento = 'transferencia'
                        data-nombre_beneficiario = '$inm_transferencia[inm_transferencia_nombre_beneficiario]'
                        data-transferencia = '$inm_transferencia[inm_transferencia_transferencia]'
                        data-monto_transferencia = '$inm_transferencia[inm_transferencia_monto]'
                        data-bn_cuenta_id = '$inm_transferencia[bn_cuenta_id]'
                        data-inm_tipo_gasto_id = '2'
                        name='transferencia_id' value='$inm_transferencia[inm_transferencia_id]'>";
            $inm_transferencia['checkbox'] = $check;

            $filtro_rel_doc_trns['inm_transferencia.id'] = $inm_transferencia['inm_transferencia_id'];
            $r_rel_doc_transferencia = (new inm_rel_doc_transferencia_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_rel_doc_trns);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $r_rel_doc_transferencia, header: $header,
                    ws: $ws);
            }

            if ($r_rel_doc_transferencia->n_registros > 0) {
                $button_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga, header: $header, ws: $ws);
                }

                $button_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_vista_previa, header: $header, ws: $ws);
                }

                $button_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga_zip, header: $header, ws: $ws);
                }

                $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                    'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana7');
                $button_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $r_rel_doc_transferencia->registros[0]['inm_rel_doc_transferencia_ubicacion_id'],
                    seccion: 'inm_rel_doc_transferencia_ubicacion', style: 'danger', params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_elimina_bd,
                        header: $header, ws: $ws);
                }

                $res = "<tr>
                            <td colspan='6'>
                                <div class='content_btns'>
                                    <div class='content_btn'>
                                        $button_descarga
                                    </div>
                                    <div class='content_btn'>
                                        $button_vista_previa
                                    </div>
                                    <div class='content_btn'>
                                        $button_descarga_zip
                                    </div>
                                    <div class='content_btn'>
                                        $button_elimina_bd
                                    </div>
                                </div>
                            </td>
                        </tr>";
            } else {
                $name = "documentos_transferencias[$inm_transferencia[inm_transferencia_id]][49][]";
                $button = $this->html->input_file(cols: 12, name: $name, row_upd: $this->row_upd,
                    value_vacio: false, place_holder: 'Subir Documento', required: false, con_label: false);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $button, header: $header,
                        ws: $ws);
                }
                $res = "<tr>
                <td colspan='6'>$button</td>
                </tr>";
            }

            $inm_transferencia['documento'] = $res;

            $registros[] = $inm_transferencia;
        }


        $this->transferencias = $registros;

        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $order = array('inm_efectivo.fecha_alta' => 'DESC');
        $r_inm_efectivo = (new inm_rel_efectivo_ubicacion(link: $this->link))->filtro_and(filtro: $filtro, order: $order);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_efectivo, header: $header,
                ws: $ws);
        }

        $registros = array();
        $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => $this->seccion,
            'id_retorno' => $this->registro_id);

        if (isset($_GET['pestana_general_actual'])) {
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana3';
        }
        foreach ($r_inm_efectivo->registros as $inm_efectivo) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_efectivo['inm_rel_efectivo_ubicacion_id'], seccion: 'inm_rel_efectivo_ubicacion',
                style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_efectivo['elimina_bd'] = $button;

            $button = $this->html->button_href(accion: 'solicitud_gasto', etiqueta: 'Solicitud de Gasto',
                registro_id: $inm_efectivo['inm_efectivo_id'], seccion: 'inm_efectivo', style: 'info  ',
                params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_efectivo['solicitud_gasto'] = $button;

            $check = "<input type='checkbox' class='checkbox_reg'
                        data-movimiento = 'efectivo'
                        data-nombre_beneficiario = '$inm_efectivo[inm_efectivo_nombre_beneficiario]'
                        data-monto = '$inm_efectivo[inm_efectivo_monto]'
                        data-inm_tipo_gasto_id = '3'
                        name='efectivo_id' value='$inm_efectivo[inm_efectivo_id]'>";
            $inm_efectivo['checkbox'] = $check;

            $filtro_rel_doc_efec['inm_efectivo.id'] = $inm_efectivo['inm_efectivo_id'];
            $r_rel_doc_efectivo = (new inm_rel_doc_efectivo_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_rel_doc_efec);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $r_rel_doc_efectivo, header: $header,
                    ws: $ws);
            }

            if ($r_rel_doc_efectivo->n_registros > 0) {
                $button_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $r_rel_doc_efectivo->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga, header: $header, ws: $ws);
                }

                $button_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $r_rel_doc_efectivo->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_vista_previa, header: $header, ws: $ws);
                }

                $button_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $r_rel_doc_efectivo->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga_zip, header: $header, ws: $ws);
                }

                $params = array('accion_retorno' => 'proceso_ubicacion', 'seccion_retorno' => 'inm_ubicacion',
                    'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana7');
                $button_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $r_rel_doc_efectivo->registros[0]['inm_rel_doc_efectivo_ubicacion_id'],
                    seccion: 'inm_rel_doc_efectivo_ubicacion', style: 'danger', params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_elimina_bd,
                        header: $header, ws: $ws);
                }

                $res = "<tr>
                            <td colspan='6'>
                                <div class='content_btns'>
                                    <div class='content_btn'>
                                        $button_descarga
                                    </div>
                                    <div class='content_btn'>
                                        $button_vista_previa
                                    </div>
                                    <div class='content_btn'>
                                        $button_descarga_zip
                                    </div>
                                    <div class='content_btn'>
                                        $button_elimina_bd
                                    </div>
                                </div>
                            </td>
                        </tr>";
            } else {
                $name = "documentos_efectivos[$inm_efectivo[inm_efectivo_id]][78][]";
                $button = $this->html->input_file(cols: 12, name: $name, row_upd: $this->row_upd,
                    value_vacio: false, place_holder: 'Subir Documento', required: false, con_label: false);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $button, header: $header,
                        ws: $ws);
                }
                $res = "<tr>
                <td colspan='6'>$button</td>
                </tr>";
            }

            $inm_efectivo['documento'] = $res;

            $registros[] = $inm_efectivo;
        }

        $this->efectivos = $registros;

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana4');
        $link_emision_de_recurso_bd = $this->obj_link->link_con_id(accion: 'emision_de_recurso_bd',
            link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_emision_de_recurso_bd,
                header: $header, ws: $ws);
        }

        $this->link_emision_de_recurso_bd = $link_emision_de_recurso_bd;
        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        return $base;
    }

    public function asigna_por_firmar(bool $header, bool $ws = false): array|stdClass
    {

        $data_row = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener registro', data: $data_row, header: $header, ws: $ws);
        }

        $keys_selects = (new _ubicacion())->keys_selects_base(controler: $this, data_row: $data_row, disableds: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener keys_selects', data: $keys_selects, header: $header, ws: $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana5');
        $link_por_firmar_bd = $this->obj_link->link_con_id(accion: 'por_firmar_bd',
            link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_por_firmar_bd,
                header: $header, ws: $ws);
        }

        $this->link_por_firmar_bd = $link_por_firmar_bd;
        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        return $base;
    }

    public function cancelado(bool $header, bool $ws = false): array|stdClass
    {
        $template = parent::modifica(header: false); // TODO: Change the autogenerated stub
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar template', data: $template, header: $header, ws: $ws);
        }

        $filtro_status['inm_status_ubicacion.es_cancelado'] = 'activo';
        $r_inm_status_ubicacion = (new inm_status_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_status);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $r_inm_status_ubicacion,
                header: $header, ws: $ws);
        }

        $id_selected = -1;
        if ($r_inm_status_ubicacion->n_registros > 0) {
            $id_selected = $r_inm_status_ubicacion->registros[0]['inm_status_ubicacion_id'];
        }
        $columns_ds[] = 'inm_status_ubicacion_descripcion';

        $inm_status_ubicacion_id = (new inm_status_ubicacion_html(html: $this->html_base))->select_inm_status_ubicacion_id(
            cols: 6, con_registros: true, id_selected: $id_selected, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro_status, label: 'Status Ubicacion');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $inm_status_ubicacion_id,
                header: $header, ws: $ws);
        }
        $this->inputs->inm_status_ubicacion_id = $inm_status_ubicacion_id;

        $filtro_status['inm_ubicacion.id'] = $this->registro_id;
        $r_inm_bitacora = (new inm_bitacora_status_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_status);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $r_inm_bitacora,
                header: $header, ws: $ws);
        }

        $hoy = date('Y-m-d\TH:i:s');
        $observaciones = "";
        if ($r_inm_bitacora->n_registros) {
            $hoy = $r_inm_bitacora->registros[0]['inm_bitacora_status_ubicacion_fecha_status'];
            $observaciones = $r_inm_bitacora->registros[0]['inm_bitacora_status_ubicacion_observaciones'];
        }
        $fecha = $this->html->input_fecha(cols: 6, row_upd: new stdClass(), value_vacio: false, name: 'fecha_status',
            value: $hoy, value_hora: true);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar input fecha', data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha = $fecha;

        $input_observaciones = $this->html->input_text(cols: 12, disabled: false, name: 'observaciones', place_holder: 'Observaciones',
            row_upd: new stdClass(), value_vacio: false, required: false, value: $observaciones);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $input_observaciones, header: $header, ws: $ws);
        }

        $this->inputs->observaciones = $input_observaciones;

        $inm_ubicacion_id = $this->html->hidden(name: 'inm_ubicacion_id', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_ubicacion_id, header: $header, ws: $ws);
        }

        $this->inputs->inm_ubicacion_id = $inm_ubicacion_id;


        $link_alta_bitacora = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_bitacora_status_ubicacion');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_alta_bitacora, header: $header, ws: $ws);
        }

        $this->link_alta_bitacora = $link_alta_bitacora;

        return $template;
    }


    protected function campos_view(): array
    {
        $keys = new stdClass();
        $keys->inputs = array('descripcion', 'manzana', 'lote', 'costo_directo', 'numero_exterior', 'numero_interior',
            'calle', 'cuenta_predial', 'codigo', 'nombre_beneficiario', 'nombre_beneficiario_emision', 'numero_cheque',
            'monto', 'numero_cheque_comision', 'monto_comision', 'numero_escritura_poder', 'nombre', 'apellido_paterno',
            'apellido_materno', 'nss', 'curp', 'rfc', 'lada_com', 'numero_com', 'cel_com', 'correo_com', 'razon_social',
            'nivel', 'recamaras', 'metros_terreno', 'metros_construccion', 'adeudo_hipoteca', 'adeudo_predial',
            'cuenta_agua', 'adeudo_agua', 'adeudo_luz', 'monto_devolucion', 'transferencia', 'monto_transferencia',
            'efectivo', 'numero_cheque_secundario', 'monto_cheque_secundario', 'numero_credito',
            'correo_mi_cuenta_infonavit', 'password_mi_cuenta_infonavit', 'monto_emision', 'monto_transferencia_emision',
            'efectivo_emision', 'numero_exterior_domicilio', 'numero_interior_domicilio', 'calle_domicilio',
            'numero_notaria', 'nombre_notario', 'plaza_notaria', 'numero_escritura', 'libro', 'volumen', 'entre_calle_1',
            'entre_calle_2', 'entrada', 'supermanzana', 'edificio', 'condominio', 'etapa', 'cantidad_detalle',
            'valor_unitario', 'total_con_impuesto', 'subtotal', 'trasladado', 'retenido', 'cantidad_consumo',
            'cuenta_luz', 'calle_fiscal', 'numero_exterior_fiscal', 'numero_interior_fiscal', 'folio_registro_publico',
            'monto_credito', 'mensualidad', 'estimacion_avaluo', 'url', 'baños', 'estacionamientos', 'longitud', 'latitud',
            'unidad_privativa','monto_presupuesto');
        $keys->selects = array();


        $init_data = array();
        $init_data['dp_pais'] = "gamboamartin\\direccion_postal";
        $init_data['dp_estado'] = "gamboamartin\\direccion_postal";
        $init_data['dp_municipio'] = "gamboamartin\\direccion_postal";
        $init_data['dp_cp'] = "gamboamartin\\direccion_postal";
        $init_data['dp_colonia_postal'] = "gamboamartin\\direccion_postal";
        $init_data['dp_calle_pertenece'] = "gamboamartin\\direccion_postal";

        $init_data['bn_cuenta'] = "gamboamartin\\banco";

        $init_data['inm_tipo_ubicacion'] = "gamboamartin\\inmuebles";
        $init_data['inm_notaria'] = "gamboamartin\\inmuebles";
        $init_data['com_agente'] = "gamboamartin\\comercial";
        $init_data['inm_estado_vivienda'] = "gamboamartin\\inmuebles";
        $init_data['inm_prototipo'] = "gamboamartin\\inmuebles";
        $init_data['inm_complemento'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_credito'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_cheque'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_gasto'] = "gamboamartin\\inmuebles";
        $init_data['inm_factura_compra'] = "gamboamartin\\inmuebles";
        $init_data['inm_detalle_factura_compra'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_vivienda'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_compra'] = "gamboamartin\\inmuebles";
        $init_data['org_sucursal'] = "gamboamartin\\organigrama";
        $init_data['gt_proveedor'] = "gamboamartin\\gastos";

        $init_data['inm_concepto'] = "gamboamartin\\inmuebles";

        $campos_view = $this->campos_view_base(init_data: $init_data, keys: $keys);

        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al inicializar campo view', data: $campos_view);
        }


        return $campos_view;
    }

    public function descarga_expediente(bool $header, bool $ws = false)
    {
        $comprime = $this->descarga_archivos(es_foto: 'inactivo', prefijo_zip: 'EXPEDIENTE', header: $header, ws: $ws);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener documento', data: $comprime, header: $header,
                ws: $ws);
        }

        return $comprime;
    }

    public function descarga_fotos(bool $header, bool $ws = false)
    {
        $comprime = $this->descarga_archivos(es_foto: 'activo', prefijo_zip: 'FOTOS', header: $header, ws: $ws);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener documento', data: $comprime, header: $header,
                ws: $ws);
        }

        return $comprime;
    }

    public function descarga_archivos(string $es_foto, string $prefijo_zip, bool $header, bool $ws = false)
    {
        $registro = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener documento', data: $registro, header: $header,
                ws: $ws);
        }

        $filtro['inm_conf_docs_ubicacion.es_foto'] = $es_foto;
        $inm_conf_docs_prospecto = (new inm_conf_docs_ubicacion(link: $this->link))->filtro_and(
            filtro: $filtro);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                data: $inm_conf_docs_prospecto, header: $header, ws: $ws);
        }

        $archivos = array();
        foreach ($inm_conf_docs_prospecto->registros as $conf_doc) {
            $filtro_doc['doc_tipo_documento.id'] = $conf_doc['doc_tipo_documento_id'];
            $filtro_doc['inm_ubicacion.id'] = $this->registro_id;
            $docs = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_doc);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener documento', data: $docs, header: $header,
                    ws: $ws);
            }

            $cont = 0;
            foreach ($docs->registros_obj as $doc) {

                $ruta_doc = $this->path_base . "$doc->doc_documento_ruta_relativa";

                if ((new generales())->guarda_archivo_dropbox) {
                    $guarda = (new _dropbox(link: $this->link))->preview(dropbox_id: $doc->inm_dropbox_ruta_id_dropbox,
                        extencion: $doc->doc_extension_descripcion);
                    if (errores::$error) {
                        return $this->retorno_error('Error al guardar archivo', $guarda, header: $header,
                            ws: $ws);
                    }

                    $ruta_doc = $this->path_base . $guarda->ruta_archivo;
                }
                $archivos[$ruta_doc] = $doc->doc_tipo_documento_descripcion . '.' . $doc->doc_extension_descripcion;

                if (count($docs->registros_obj) > 1) {
                    $archivos[$ruta_doc] = $doc->doc_tipo_documento_descripcion . ' (' . ++$cont . ')' . '.' . $doc->doc_extension_descripcion;
                }
            }
        }

        $name = $registro->inm_ubicacion_id . "." . $registro->inm_ubicacion_nombre;
        $name .= " " . $registro->inm_ubicacion_apellido_paterno;
        $name .= " " . $registro->inm_ubicacion_apellido_materno;

        $comprime = compresor::descarga_zip_multiple(archivos: $archivos, name_zip: $prefijo_zip . ' ' . $name);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al comprimir file', data: $comprime, header: $header,
                ws: $ws);
        }

        return $comprime;
    }

    /**
     * Obtiene una vista de detalle de costo por ubicacion
     * @param bool $header retorna datos en html
     * @param bool $ws Retorna datos en ws
     * @param string $funcion Funcion para retorno de links
     * @return array|stdClass
     * @version 2.181.0
     *
     */
    public function detalle_costo(bool $header, bool $ws = false, string $funcion = 'detalle_costo'): array|stdClass
    {

        $params_get = (new inm_ubicacion_html(html: $this->html_base))->params_get_data(accion_retorno: $funcion,
            id_retorno: $this->registro_id, seccion_retorno: $this->tabla);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar params_get', data: $params_get,
                header: $header, ws: $ws);
        }

        $base = (new inm_ubicacion_html(html: $this->html_base))->base_costos(controler: $this, funcion: $funcion,
            params_get: $params_get);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }


        return $base->base->r_modifica;
    }

    final public function documentos(bool $header, bool $ws = false): array|stdClass
    {
        if (isset($_GET['accion']) && $_GET['accion'] == 'documentos') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $result_docs = (new _inm_ubicacion())->integra_inm_documentos(controler: $this);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar buttons', data: $result_docs,
                header: $header, ws: $ws);
        }

        $ver_descripcion = false;
        $temp = array();
        $ruta_docs = array();
        foreach ($result_docs as $docs) {
            $cont = count($docs['documentos']) + 1;
            $res = "<tr class='tr-documento-top'>
                        <td class='td-doc' rowspan='$cont'><div class='descripcion-doc'>$docs[doc_tipo_documento_descripcion]</div></td>
                        <td colspan='4'>$docs[subir_documento]</td>
                    </tr>";

            $doc_temp = array();
            foreach ($docs['documentos'] as $doc) {
                $res .= "<tr>
                            <td>$doc[descarga]</td>
                            <td>$doc[vista_previa]</td>
                            <td>$doc[descarga_zip]</td>
                            <td>$doc[elimina_bd]</td>
                         </tr>";
                $doc_temp['inm_doc_id'] = $doc['inm_doc_id'];
                $doc_temp['ruta_doc'] = $doc['ruta_doc'];
                $ruta_docs[] = $doc_temp;
            }

            /*$res = "<tr>
            <td class='td-doc'><div class='descripcion-doc'>$docs[doc_tipo_documento_descripcion]</div></td>
            <td>$docs[descarga]</td>
            <td>$docs[vista_previa]</td>
            <td>$docs[descarga_zip]</td>
            <td>$docs[elimina_bd]</td>
            </tr>";
            if (isset($docs['subir_documento'])) {
                $res = "<tr>
                <td class='td-doc'><div class='descripcion-doc'>$docs[doc_tipo_documento_descripcion]</div></td>
                <td colspan='4'>$docs[subir_documento]</td>
                </tr>";
            } else {
                $ver_descripcion = true;
                $doc_temp = array();
                $doc_temp['inm_doc_id'] = $docs['inm_doc_id'];
                $doc_temp['ruta_doc'] = $docs['ruta_doc'];
                $ruta_docs[] = $doc_temp;
            }*/

            $temp[] = $res;
        }

        $this->ver_descripcion = $ver_descripcion;
        $this->ruta_docs = '<div id="ruta-docs" hidden>' . json_encode($ruta_docs) . '</div>';
        $this->inm_conf_docs_ubicacion = $temp;

        $params = array();
        if (isset($_GET['accion']) && $_GET['accion'] === 'proceso_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion2');
        }
        $link_documento_bd = $this->obj_link->link_con_id(
            accion: 'documentos_bd', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_documento_bd, header: $header, ws: $ws);
        }

        $this->link_documento_bd = $link_documento_bd;

        $button_descarga_expediente = $this->html->button_href(accion: 'descarga_expediente',
            etiqueta: 'Expediente', registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            style: 'success');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar button',
                data: $button_descarga_expediente, header: $header, ws: $ws);
        }

        $this->button_descarga_expediente = $button_descarga_expediente;

        //$keys_selects['com_tipo_ubicacion_id']->id_selected = $this->registro['com_tipo_ubicacion_id'];

        /*$base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $this->row_upd->asunto = "TU MENSAJE";
        $this->row_upd->mensaje = "TU MENSAJE";
        $this->inm_conf_docs_ubicacion = $inm_conf_docs_ubicacion;
*/
        //print_r($this->row_upd);

        return $this->inputs;
    }

    public function documentos_bd(bool $header, bool $ws = false): array|stdClass
    {
        $inm_doc_ubicacion = new inm_doc_ubicacion(link: $this->link);

        $names = array();
        foreach ($_FILES['documentos']['name'] as $key => $foto) {
            $names[$key]['name'] = $foto;
        }

        foreach ($_FILES['documentos']['tmp_name'] as $key => $foto) {
            $names[$key]['tmp_name'] = $foto;
        }

        $result = array();
        foreach ($names as $key => $name) {
            $valor = array();
            foreach ($name['name'] as $item => $value) {

                $valor['name'] = $name['name'][$item];
                $valor['tmp_name'] = $name['tmp_name'][$item];

                if ($name['name'][$item] !== '' && $name['tmp_name'][$item] !== '') {
                    $registro['doc_tipo_documento_id'] = $key;
                    $registro['inm_ubicacion_id'] = $this->registro_id;
                    $_FILES['documento'] = $valor;
                    $result = $inm_doc_ubicacion->alta_registro(registro: $registro);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header, ws: $ws);
                    }
                }
            }
        }

        $accion = 'documentos';
        if (isset($_POST['btn_action_next'])) {
            $accion = $_POST['btn_action_next'];
        }

        $params = array();
        if (isset($_GET['pestana_general_actual'])) {
            $params = array('pestana_general_actual' => 'pestanageneral1', 'pestana_actual' => $_GET['pestana_actual']);
        }
        $link_proceso_ubicacion = $this->obj_link->link_con_id(
            accion: $accion, link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_ubicacion, header: $header, ws: $ws);
        }
        if ($header) {
            header('Location:' . $link_proceso_ubicacion);
            exit;
        }

        return $result;
    }

    public function emision_de_recurso_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $modelo_cheque = new inm_cheque(link: $this->link);
        $modelo_transferencia = new inm_transferencia(link: $this->link);
        if (isset($_POST['inm_tipo_gasto_sl_id']) && trim($_POST['inm_tipo_gasto_sl_id']) === '1') {
            $r_cheque = $modelo_cheque->registro(registro_id: $_POST['registro_ajustar_id']);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                    header: $header, ws: $ws);
            }

            if (count($r_cheque) > 0) {
                $registro = array();
                $registro['bn_cuenta_id'] = $_POST['bn_cuenta_sl_id'];
                $registro['numero_cheque'] = $_POST['numero_cheque'];
                $r_inm_cheque = $modelo_cheque->modifica_bd(
                    registro: $registro, id: $_POST['registro_ajustar_id']);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                        header: $header, ws: $ws);
                }
            }
        }
        /*
                if(isset($_POST['numero_cheque_comision']) && trim($_POST['numero_cheque_comision']) !== '') {
                    $filtro_che['inm_ubicacion.id'] = $this->registro_id;
                    $filtro_che['inm_tipo_cheque.id'] = 2;
                    $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
                    if (errores::$error) {
                        $this->link->rollBack();
                        return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                            header: $header, ws: $ws);
                    }
        
                    if ($r_cheque->n_registros <= 0) {
                        $registro = array();
                        $registro['inm_ubicacion_id'] = $this->registro_id;
                        $registro['numero_cheque'] = $_POST['numero_cheque_comision'];
                        $registro['monto'] = $_POST['monto_comision'];
                        $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
                        $registro['inm_tipo_cheque_id'] = 2;
                        $r_inm_cheque = (new inm_cheque(link: $this->link))->alta_registro(
                            registro: $registro);
                        if (errores::$error) {
                            $this->link->rollBack();
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                                header: $header, ws: $ws);
                        }
                    } else {
                        $registro = array();
                        $registro['numero_cheque'] = $_POST['numero_cheque_comision'];
                        $registro['monto'] = $_POST['monto_comision'];
                        $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
                        $registro['inm_tipo_cheque_id'] = 2;
                        $r_inm_cheque = (new inm_cheque(link: $this->link))->modifica_bd(
                            registro: $registro, id: $r_cheque->registros[0]['inm_cheque_id']);
                        if (errores::$error) {
                            $this->link->rollBack();
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                                header: $header, ws: $ws);
                        }
                    }
                }
        
                if(isset($_POST['numero_cheque_secundario']) && trim($_POST['numero_cheque_secundario']) !== '') {
                    $filtro_che['inm_ubicacion.id'] = $this->registro_id;
                    $filtro_che['inm_tipo_cheque.id'] = 3;
                    $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
                    if (errores::$error) {
                        $this->link->rollBack();
                        return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                            header: $header, ws: $ws);
                    }
        
                    if ($r_cheque->n_registros <= 0) {
                        $registro = array();
                        $registro['inm_ubicacion_id'] = $this->registro_id;
                        $registro['numero_cheque'] = $_POST['numero_cheque_secundario'];
                        $registro['monto'] = $_POST['monto_cheque_secundario'];
                        $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
                        $registro['inm_tipo_cheque_id'] = 3;
                        $r_inm_cheque = (new inm_cheque(link: $this->link))->alta_registro(
                            registro: $registro);
                        if (errores::$error) {
                            $this->link->rollBack();
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                                header: $header, ws: $ws);
                        }
                    } else {
                        $registro = array();
                        $registro['numero_cheque'] = $_POST['numero_cheque_secundario'];
                        $registro['monto'] = $_POST['monto_cheque_secundario'];
                        $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
                        $registro['inm_tipo_cheque_id'] = 3;
                        $r_inm_cheque = (new inm_cheque(link: $this->link))->modifica_bd(
                            registro: $registro, id: $r_cheque->registros[0]['inm_cheque_id']);
                        if (errores::$error) {
                            $this->link->rollBack();
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                                header: $header, ws: $ws);
                        }
                    }
                }*/

        if (isset($_POST['inm_tipo_gasto_sl_id']) && trim($_POST['inm_tipo_gasto_sl_id']) === '2') {
            $r_transferencia = $modelo_transferencia->registro(
                registro_id: $_POST['registro_ajustar_id']);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_transferencia,
                    header: $header, ws: $ws);
            }

            if (count($r_transferencia) > 0) {
                $registro = array();
                $registro['transferencia'] = $_POST['transferencia'];
                $registro['bn_cuenta_id'] = $_POST['bn_cuenta_sl_trs_id'];
                $r_inm_transferencia = $modelo_transferencia->modifica_bd(
                    registro: $registro, id: $_POST['registro_ajustar_id']);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_transferencia,
                        header: $header, ws: $ws);
                }
            }
        }

        /*if(isset($_POST['inm_tipo_gasto_sl_id']) && trim($_POST['inm_tipo_gasto_sl_id']) === '3') {
            $r_efectivo = (new inm_efectivo(link: $this->link))->registro(
                registro_id: $_POST['registro_ajustar_id']);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_efectivo,
                    header: $header, ws: $ws);
            }

            if (count($r_efectivo) > 0) {
                $registro = array();
                $registro['monto'] = $_POST['efectivo_emision'];
                $r_inm_efectivo = (new inm_efectivo(link: $this->link))->modifica_bd(
                    registro: $registro, id: $_POST['registro_ajustar_id']);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_efectivo,
                        header: $header, ws: $ws);
                }
            }
        }*/

        if (isset($_POST['avanza_etapa']) && trim($_POST['avanza_etapa']) !== '') {
            $filtro_val['inm_ubicacion.id'] = $this->registro_id;
            $r_cheques = (new inm_rel_cheque_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_val);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheques,
                    header: $header, ws: $ws);
            }

            foreach ($r_cheques->registros as $cheque) {
                if ((int)$cheque['inm_tipo_cheque_id'] === 3) {
                    continue;
                }

                if (empty($cheque['inm_cheque_numero_cheque']) || empty($cheque['inm_cheque_bn_cuenta_id']) ||
                    (int)$cheque['inm_cheque_bn_cuenta_id'] === 1) {
                    $this->link->rollBack();
                    return $this->retorno_error(
                        mensaje: 'Error: hace falta especificar el número de cheque o la cuenta del cheque con id: ' .
                        $cheque['inm_cheque_id'], data: $cheque, header: $header, ws: $ws);
                }
            }

            $r_transferencias = (new inm_rel_transferencia_ubicacion(link: $this->link))->filtro_and(
                filtro: $filtro_val);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_transferencias,
                    header: $header, ws: $ws);
            }

            foreach ($r_transferencias->registros as $transferencia) {
                if (!isset($transferencia['inm_transferencia_transferencia']) ||
                    trim($transferencia['inm_transferencia_transferencia']) === '' ||
                    !isset($transferencia['inm_transferencia_bn_cuenta_id']) ||
                    trim($transferencia['inm_transferencia_bn_cuenta_id']) === '1') {
                    $this->link->rollBack();
                    return $this->retorno_error(
                        mensaje: 'Error hace falta especificar el concepto de transferencia  o la cuenta de la 
                        transferencia con id:' . $transferencia['inm_transferencia_id'], data: $transferencia,
                        header: $header, ws: $ws);
                }
            }

            $filtro_exi['inm_ubicacion.id'] = $this->registro_id;
            $filtro_exi['inm_status_ubicacion.id'] = 4;
            $existe = (new inm_bitacora_status_ubicacion(link: $this->link))->existe(filtro: $filtro_exi);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                    header: $header, ws: $ws);
            }

            if (!$existe) {
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['inm_status_ubicacion_id'] = 4;
                $registro['fecha_status'] = date('Y-m-d\TH:i:s');
                $r_inm_bitacora_status_ubicacion = (new inm_bitacora_status_ubicacion(link: $this->link))->alta_registro(
                    registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_ubicacion,
                        header: $header, ws: $ws);
                }
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana4');
        $link_proceso_ubicacion = $this->obj_link->link_con_id(
            accion: 'proceso_ubicacion', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_ubicacion, header: $header, ws: $ws);
        }

        if ($header) {
            header('Location:' . $link_proceso_ubicacion);
            exit;
        }

        return $this->registro_id;
    }

    public function etapa(bool $header, bool $ws = false): array|stdClass
    {
        if (isset($_GET['accion']) && $_GET['accion'] == 'etapa') {
            $template = parent::modifica(header: false); // TODO: Change the autogenerated stub
            if (errores::$error) {
                $this->retorno_error(mensaje: 'Error al generar template', data: $template, header: $header, ws: $ws);
            }
        }

        $columns_ds[] = 'inm_status_ubicacion_descripcion';

        $inm_status_ubicacion_id = (new inm_status_ubicacion_html(html: $this->html_base))->
        select_inm_status_ubicacion_id(cols: 6, con_registros: true, id_selected: -1, link: $this->link,
            columns_ds: $columns_ds,
            filtro: array('inm_status_ubicacion.es_cancelado' => 'inactivo'), label: 'Status Ubicacion');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $inm_status_ubicacion_id,
                header: $header, ws: $ws);
        }
        $this->inputs->inm_status_ubicacion_id = $inm_status_ubicacion_id;

        $hoy = date('Y-m-d\TH:i:s');
        $fecha = $this->html->input_fecha(cols: 6, row_upd: new stdClass(), value_vacio: false, name: 'fecha_status',
            value: $hoy, value_hora: true);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar input fecha', data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha = $fecha;

        $observaciones = $this->html->input_text(cols: 12, disabled: false, name: 'observaciones',
            place_holder: 'Observaciones', row_upd: new stdClass(), value_vacio: false, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $observaciones, header: $header,
                ws: $ws);
        }

        $this->inputs->observaciones = $observaciones;

        $inm_ubicacion_id = $this->html->hidden(name: 'inm_ubicacion_id', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_ubicacion_id, header: $header,
                ws: $ws);
        }

        $this->inputs->inm_ubicacion_id = $inm_ubicacion_id;

        $params = array();
        if (isset($_GET['accion']) && $_GET['accion'] === 'proceso_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion5');
        }
        $link_alta_bitacora = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_bitacora_status_ubicacion',
            params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_alta_bitacora, header: $header,
                ws: $ws);
        }

        $this->link_alta_bitacora = $link_alta_bitacora;

        $etapas = (new inm_ubicacion(link: $this->link))->status_ubicacion(inm_ubicacion_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $etapas, header: $header, ws: $ws);
        }

        $this->etapas = $etapas;

        $retorno = 'etapa';
        $btn_action_next = $this->html->hidden('btn_action_next', value: $retorno);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;

        return $this->inputs;
    }


    public function reparacion(bool $header, bool $ws = false): array|stdClass
    {
        if (isset($_GET['accion']) && $_GET['accion'] == 'etapa') {
            $template = parent::modifica(header: false); // TODO: Change the autogenerated stub
            if (errores::$error) {
                $this->retorno_error(mensaje: 'Error al generar template', data: $template, header: $header, ws: $ws);
            }
        }

        $filtro_status['inm_ubicacion.id'] = $this->registro_id;
        $order['inm_reparacion.id'] = "DESC";
        $r_inm_reparacion = (new inm_reparacion(link: $this->link))->filtro_and(filtro: $filtro_status, limit: 1,
            order: $order);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $r_inm_reparacion,
                header: $header, ws: $ws);
        }

        $hoy = date('Y-m-d\TH:i:s');
        $observaciones = "";
        $inm_responsable_id = -1;
        if ($r_inm_reparacion->n_registros > 0) {
            $hoy = $r_inm_reparacion->registros[0]['inm_reparacion_fecha_inicio'];
            $inm_responsable_id = $r_inm_reparacion->registros[0]['inm_responsable_id'];
            $observaciones = $r_inm_reparacion->registros[0]['inm_reparacion_observaciones'];
        }

        $columns_ds[] = 'inm_responsable_descripcion';
        $filtro_resp['inm_responsable.repara'] = 'activo';
        $inm_responsable = (new inm_responsable_html(html: $this->html_base))->
        select_inm_responsable_id(cols: 6, con_registros: true, id_selected: $inm_responsable_id, link: $this->link,
            columns_ds: $columns_ds, filtro: $filtro_resp);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $inm_responsable,
                header: $header, ws: $ws);
        }

        $this->inputs->inm_responsable_id = $inm_responsable;

        $fecha = $this->html->input_fecha(cols: 6, row_upd: new stdClass(), value_vacio: false, name: 'fecha_inicio',
            place_holder: 'Fecha Inicio', value: $hoy, value_hora: true);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar input fecha', data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha_reparacion = $fecha;

        $input_observaciones = $this->html->input_text(cols: 12, disabled: false, name: 'observaciones', place_holder: 'Observaciones',
            row_upd: new stdClass(), value_vacio: false, required: false, value: $observaciones);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $input_observaciones, header: $header, ws: $ws);
        }

        $this->inputs->observaciones_reparacion = $input_observaciones;

        $inm_ubicacion_id = $this->html->hidden(name: 'inm_ubicacion_id', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_ubicacion_id, header: $header,
                ws: $ws);
        }

        $this->inputs->inm_ubicacion_id = $inm_ubicacion_id;

        $params = array();
        if (isset($_GET['accion']) && $_GET['accion'] === 'proceso_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion4');
        }

        $link_alta_reparacion = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_reparacion',
            params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_alta_reparacion, header: $header,
                ws: $ws);
        }

        $this->link_alta_reparacion = $link_alta_reparacion;

        $retorno = 'reparacion';
        $btn_action_next = $this->html->hidden('btn_action_next', value: $retorno);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;

        return $this->inputs;
    }

    public function llaves(bool $header, bool $ws = false): array|stdClass
    {
        if (isset($_GET['accion']) && $_GET['accion'] == 'etapa') {
            $template = parent::modifica(header: false); // TODO: Change the autogenerated stub
            if (errores::$error) {
                $this->retorno_error(mensaje: 'Error al generar template', data: $template, header: $header, ws: $ws);
            }
        }

        $columns_ds[] = 'inm_responsable_descripcion';
        $inm_responsable = (new inm_responsable_html(html: $this->html_base))->
        select_inm_responsable_id(cols: 6, con_registros: true, id_selected: -1, link: $this->link,
            columns_ds: $columns_ds);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $inm_responsable,
                header: $header, ws: $ws);
        }
        $this->inputs->inm_responsable_llaves_id = $inm_responsable;

        $input_descripcion = $this->html->input_text(cols: 12, disabled: false, name: 'descripcion',
            place_holder: 'Descripcion', row_upd: new stdClass(), value_vacio: false, required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $input_descripcion, header: $header, ws: $ws);
        }

        $this->inputs->descripcion_llave = $input_descripcion;

        $fecha = $this->html->input_fecha(cols: 6, row_upd: new stdClass(), value_vacio: false, name: 'fecha_entrega',
            place_holder: 'Fecha Inicio', value: date('Y-m-d\TH:i:s'), value_hora: true);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar input fecha', data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha_entrega = $fecha;

        $input_observaciones = $this->html->input_text(cols: 12, disabled: false, name: 'observaciones', place_holder: 'Observaciones',
            row_upd: new stdClass(), value_vacio: false, required: false, value: "");
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $input_observaciones, header: $header, ws: $ws);
        }

        $this->inputs->observaciones_control = $input_observaciones;

        $inm_ubicacion_id = $this->html->hidden(name: 'inm_ubicacion_id', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_ubicacion_id, header: $header,
                ws: $ws);
        }

        $this->inputs->inm_ubicacion_id = $inm_ubicacion_id;

        $inm_llave_id = $this->html->hidden(name: 'inm_llave_id', value: "");
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_llave_id, header: $header,
                ws: $ws);
        }

        $this->inputs->inm_llave_id = $inm_llave_id;

        $params = array();
        if (isset($_GET['accion']) && $_GET['accion'] === 'proceso_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion4');
        }

        $filtro_status['inm_ubicacion.id'] = $this->registro_id;
        $r_inm_llave = (new inm_llave(link: $this->link))->filtro_and(filtro: $filtro_status);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $r_inm_llave,
                header: $header, ws: $ws);
        }

        $registros = array();
        foreach ($r_inm_llave->registros as $inm_llave) {
            $filtro_llave['inm_llave.id'] = $inm_llave['inm_llave_id'];
            $limit = 1;
            $order = array('inm_llave_control.fecha_entrega' => 'DESC');
            $r_inm_llave_control = (new inm_llave_control(link: $this->link))->filtro_and(filtro: $filtro_llave,
                limit: $limit, order: $order);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $r_inm_llave_control,
                    header: $header, ws: $ws);
            }

            $responsable = "";
            $fecha_entrega = "";
            $observaciones = "";
            if ($r_inm_llave_control->n_registros > 0) {
                $responsable = $r_inm_llave_control->registros[0]['inm_responsable_descripcion'];
                $fecha_entrega = $r_inm_llave_control->registros[0]['inm_llave_control_fecha_entrega'];
                $observaciones = $r_inm_llave_control->registros[0]['inm_llave_control_observaciones'];
            }

            $inm_llave['inm_responsable_descripcion'] = $responsable;
            $inm_llave['inm_llave_control_fecha_entrega'] = $fecha_entrega;
            $inm_llave['inm_llave_control_observaciones'] = $observaciones;

            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_llave['inm_llave_id'], seccion: 'inm_llave', style: 'danger', params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button, header: $header,
                    ws: $ws);
            }
            $inm_llave['elimina_bd'] = $button;

            $check = "<input type='checkbox'  class='checkbox_llave' 
                        data-movimiento = 'llave'
                        name='llave_id' value='$inm_llave[inm_llave_id]'>";
            $inm_llave['checkbox'] = $check;

            $registros[] = $inm_llave;
        }

        $this->llaves = $registros;

        $link_alta_llave = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_llave',
            params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_alta_llave, header: $header,
                ws: $ws);
        }

        $this->link_alta_llave = $link_alta_llave;

        $link_alta_llave_control = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_llave_control',
            params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_alta_llave_control, header: $header,
                ws: $ws);
        }

        $this->link_alta_llave_control = $link_alta_llave_control;

        $retorno = 'reparacion';
        $btn_action_next = $this->html->hidden('btn_action_next', value: $retorno);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;

        return $this->inputs;
    }

    public function exportar_xls(bool $header, bool $ws = false)
    {
        $nombre_hojas = array('Ubicaciones');
        $keys_hojas = array();

        $registros = $this->result_inm_prosp();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_ubicacion', data: $registros, header: $header,
                ws: $ws);
        }

        $ths[] = array('etiqueta' => 'ID', 'campo' => 'inm_ubicacion_id');
        $ths[] = array('etiqueta' => 'Ubicacion', 'campo' => 'inm_ubicacion_ubicacion');
        $ths[] = array('etiqueta' => 'Nombre', 'campo' => 'inm_ubicacion_razon_social');
        $ths[] = array('etiqueta' => 'Cuenta Predial', 'campo' => 'inm_ubicacion_cuenta_predial');
        $ths[] = array('etiqueta' => 'Adeudo Predial', 'campo' => 'inm_ubicacion_adeudo_predial');
        $ths[] = array('etiqueta' => 'Cuenta Agua', 'campo' => 'inm_ubicacion_cuenta_agua');
        $ths[] = array('etiqueta' => 'Adeudo Agua', 'campo' => 'inm_ubicacion_adeudo_agua');
        $ths[] = array('etiqueta' => 'Agente', 'campo' => 'com_agente_descripcion');
        $ths[] = array('etiqueta' => 'Status ubicacion', 'campo' => 'inm_status_ubicacion_descripcion');

        /*$keys = array();
        foreach ($ths as $data_th) {
            $keys[] = $data_th['campo'];
        }*/

        $keys_hojas['Ubicaciones'] = new stdClass();
        $keys_hojas['Ubicaciones']->keys = $ths;
        $keys_hojas['Ubicaciones']->registros = $registros->registros;


        $moneda = array();
        $totales_hoja = new stdClass();
        //$totales_hoja->ubicacions = (array)$registros->totales;
        $xls = (new exportador())->genera_xls(header: $header, name: 'Ubicaciones', nombre_hojas: $nombre_hojas,
            keys_hojas: $keys_hojas, path_base: $this->path_base, moneda: $moneda/*, totales_hoja: $totales_hoja*/);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener xls', data: $xls, header: $header, ws: $ws);
        }

    }

    public function firmado_por_aprobar_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $filtro_exi['inm_ubicacion.id'] = $this->registro_id;
        $filtro_exi['inm_status_ubicacion.id'] = 6;
        $existe = (new inm_bitacora_status_ubicacion(link: $this->link))->existe(filtro: $filtro_exi);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            $registro = array();
            $registro['inm_ubicacion_id'] = $this->registro_id;
            $registro['inm_status_ubicacion_id'] = 6;
            $registro['fecha_status'] = date('Y-m-d\TH:i:s');
            $r_inm_bitacora_status_ubicacion = (new inm_bitacora_status_ubicacion(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_ubicacion,
                    header: $header, ws: $ws);
            }
        }

        $filtro_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 35;
        $r_inm_doc_ubicacion_reg = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_inm_doc_ubicacion_reg,
                header: $header, ws: $ws);
        }

        if (isset($_FILES['poder']) && $_FILES['poder']['error'] === UPLOAD_ERR_OK) {
            if ($r_inm_doc_ubicacion_reg->n_registros <= 0) {
                $_FILES['documento'] = $_FILES['poder'];
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 35;
                $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_ubicacion,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_poder['inm_ubicacion.id'] = $this->registro_id;
        $r_inm_poder = (new inm_poder(link: $this->link))->filtro_and(filtro: $filtro_poder);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_inm_poder,
                header: $header, ws: $ws);
        }

        $keys = array('numero_escritura_poder', 'fecha_poder', 'inm_notaria_id');
        $sin_valor = false;
        foreach ($keys as $key) {
            if (!isset($_POST[$key]) || trim($_POST[$key]) === '') {
                $sin_valor = true;
            }
        }

        if (!$sin_valor) {
            if ($r_inm_poder->n_registros <= 0) {
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['numero_escritura_poder'] = $_POST['numero_escritura_poder'];
                $registro['fecha_poder'] = $_POST['fecha_poder'];
                $registro['inm_notaria_id'] = $_POST['inm_notaria_id'];
                $result_inm_poder = (new inm_poder(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result_inm_poder,
                        header: $header, ws: $ws);
                }
            } else {
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['numero_escritura_poder'] = $_POST['numero_escritura_poder'];
                $registro['fecha_poder'] = $_POST['fecha_poder'];
                $registro['inm_notaria_id'] = $_POST['inm_notaria_id'];
                $result_inm_poder = (new inm_poder(link: $this->link))->modifica_bd(registro: $registro,
                    id: $r_inm_poder->registros[0]['inm_poder_id']);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result_inm_poder,
                        header: $header, ws: $ws);
                }
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana6');
        $link_proceso_ubicacion = $this->obj_link->link_con_id(
            accion: 'proceso_ubicacion', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_ubicacion, header: $header, ws: $ws);
        }

        if ($header) {
            header('Location:' . $link_proceso_ubicacion);
            exit;
        }

        return $this->registro_id;
    }

    public function firmado_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $filtro_exi['inm_ubicacion.id'] = $this->registro_id;
        $filtro_exi['inm_status_ubicacion.id'] = 7;
        $existe = (new inm_bitacora_status_ubicacion(link: $this->link))->existe(filtro: $filtro_exi);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            $registro = array();
            $registro['inm_ubicacion_id'] = $this->registro_id;
            $registro['inm_status_ubicacion_id'] = 7;
            $registro['fecha_status'] = date('Y-m-d\TH:i:s');
            $r_inm_bitacora_status_ubicacion = (new inm_bitacora_status_ubicacion(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_ubicacion,
                    header: $header, ws: $ws);
            }
        }

        $filtro_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 36;
        $existe = (new inm_doc_ubicacion(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        $inm_doc_ubicacion = new inm_doc_ubicacion(link: $this->link);

        $tipos_documento_cheque = array();
        if (isset($_FILES['documentos_cheques'])) {
            foreach ($_FILES['documentos_cheques']['name'] as $costo => $tipo_documento) {
                foreach ($tipo_documento as $key => $value) {
                    foreach ($value as $nombre_documento) {
                        $tipos_documento_cheque[$costo][$key]['name'] = $nombre_documento;
                    }
                }
            }

            foreach ($_FILES['documentos_cheques']['tmp_name'] as $costo => $tipo_documento) {
                foreach ($tipo_documento as $key => $value) {
                    foreach ($value as $nombre_documento) {
                        $tipos_documento_cheque[$costo][$key]['tmp_name'] = $nombre_documento;
                    }
                }
            }
        }

        $tipos_documento_transferencia = array();
        if (isset($_FILES['documentos_transferencias'])) {
            foreach ($_FILES['documentos_transferencias']['name'] as $costo => $tipo_documento) {
                foreach ($tipo_documento as $key => $value) {
                    foreach ($value as $nombre_documento) {
                        $tipos_documento_transferencia[$costo][$key]['name'] = $nombre_documento;
                    }
                }
            }

            foreach ($_FILES['documentos_transferencias']['tmp_name'] as $costo => $tipo_documento) {
                foreach ($tipo_documento as $key => $value) {
                    foreach ($value as $nombre_documento) {
                        $tipos_documento_transferencia[$costo][$key]['tmp_name'] = $nombre_documento;
                    }
                }
            }
        }

        $tipos_documento_efectivo = array();
        if (isset($_FILES['documentos_efectivos'])) {
            foreach ($_FILES['documentos_efectivos']['name'] as $costo => $tipo_documento) {
                foreach ($tipo_documento as $key => $value) {
                    foreach ($value as $nombre_documento) {
                        $tipos_documento_efectivo[$costo][$key]['name'] = $nombre_documento;
                    }
                }
            }

            foreach ($_FILES['documentos_efectivos']['tmp_name'] as $costo => $tipo_documento) {
                foreach ($tipo_documento as $key => $value) {
                    foreach ($value as $nombre_documento) {
                        $tipos_documento_efectivo[$costo][$key]['tmp_name'] = $nombre_documento;
                    }
                }
            }
        }

        $r_rel_doc_ubi_che = array();
        foreach ($tipos_documento_cheque as $cheque_id => $doc) {
            $valor_documento = array();
            foreach ($doc as $tipo_documento_id => $value) {
                $valor_documento['name'] = $value['name'];
                $valor_documento['tmp_name'] = $value['tmp_name'];

                if ($valor_documento['name'] !== '' && $valor_documento['tmp_name'] !== '') {
                    $registro = array();
                    $registro['doc_tipo_documento_id'] = $tipo_documento_id;
                    $registro['inm_ubicacion_id'] = $this->registro_id;

                    $_FILES = array();
                    $_FILES['documento'] = $valor_documento;
                    $result = $inm_doc_ubicacion->alta_registro(registro: $registro);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header,
                            ws: $ws);
                    }

                    $registro_rel = array();
                    $registro_rel['inm_cheque_id'] = $cheque_id;
                    $registro_rel['inm_doc_ubicacion_id'] = $result->registro_id;
                    $r_rel_doc_ubi_che = (new inm_rel_doc_cheque_ubicacion(link: $this->link))->alta_registro(registro: $registro_rel);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_rel_doc_ubi_che,
                            header: $header, ws: $ws);
                    }
                }
            }
        }

        $r_rel_doc_ubi_trs = array();
        foreach ($tipos_documento_transferencia as $transferencia_id => $doc) {
            $valor_documento = array();
            foreach ($doc as $tipo_documento_id => $value) {
                $valor_documento['name'] = $value['name'];
                $valor_documento['tmp_name'] = $value['tmp_name'];

                if ($valor_documento['name'] !== '' && $valor_documento['tmp_name'] !== '') {
                    $registro = array();
                    $registro['doc_tipo_documento_id'] = $tipo_documento_id;
                    $registro['inm_ubicacion_id'] = $this->registro_id;

                    $_FILES = array();
                    $_FILES['documento'] = $valor_documento;
                    $result = $inm_doc_ubicacion->alta_registro(registro: $registro);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header,
                            ws: $ws);
                    }

                    $registro_rel = array();
                    $registro_rel['inm_transferencia_id'] = $transferencia_id;
                    $registro_rel['inm_doc_ubicacion_id'] = $result->registro_id;
                    $r_rel_doc_ubi_trs = (new inm_rel_doc_transferencia_ubicacion(link: $this->link))->alta_registro(registro: $registro_rel);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_rel_doc_ubi_trs,
                            header: $header, ws: $ws);
                    }
                }
            }
        }

        $r_rel_doc_ubi_efe = array();
        foreach ($tipos_documento_efectivo as $efectivo_id => $doc) {
            $valor_documento = array();
            foreach ($doc as $tipo_documento_id => $value) {
                $valor_documento['name'] = $value['name'];
                $valor_documento['tmp_name'] = $value['tmp_name'];

                if ($valor_documento['name'] !== '' && $valor_documento['tmp_name'] !== '') {
                    $registro = array();
                    $registro['doc_tipo_documento_id'] = $tipo_documento_id;
                    $registro['inm_ubicacion_id'] = $this->registro_id;

                    $_FILES = array();
                    $_FILES['documento'] = $valor_documento;
                    $result = $inm_doc_ubicacion->alta_registro(registro: $registro);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header,
                            ws: $ws);
                    }

                    $registro_rel = array();
                    $registro_rel['inm_efectivo_id'] = $efectivo_id;
                    $registro_rel['inm_doc_ubicacion_id'] = $result->registro_id;
                    $r_rel_doc_ubi_efe = (new inm_rel_doc_efectivo_ubicacion(link: $this->link))->alta_registro(registro: $registro_rel);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_rel_doc_ubi_efe,
                            header: $header, ws: $ws);
                    }
                }
            }
        }


        /*if(!$existe) {
            if(trim($_FILES['poliza_firmada']['name']) !== '') {
                $_FILES['documento'] = $_FILES['poliza_firmada'];
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 36;
                $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_ubicacion,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 48;
        $existe = (new inm_doc_ubicacion(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            if(trim($_FILES['poliza_comision_firmada']['name']) !== '') {
                $_FILES['documento'] = $_FILES['poliza_comision_firmada'];
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 48;
                $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_ubicacion,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 49;
        $existe = (new inm_doc_ubicacion(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            if(trim($_FILES['transferencia']['name']) !== '') {
                $_FILES['documento'] = $_FILES['transferencia'];
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 49;
                $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_ubicacion,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 50;
        $existe = (new inm_doc_ubicacion(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            if(trim($_FILES['poliza_secundaria_firmada']['name']) !== '') {
                $_FILES['documento'] = $_FILES['poliza_secundaria_firmada'];
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 50;
                $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_ubicacion,
                        header: $header, ws: $ws);
                }
            }
        }*/

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana7');
        $link_proceso_ubicacion = $this->obj_link->link_con_id(
            accion: 'proceso_ubicacion', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_ubicacion, header: $header, ws: $ws);
        }

        if ($header) {
            header('Location:' . $link_proceso_ubicacion);
            exit;
        }


        return $this->registro_id;
    }

    public function formato_excel(bool $header, bool $ws = false): array|stdClass
    {
        $template = parent::modifica(header: false); // TODO: Change the autogenerated stub
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar template', data: $template, header: $header, ws: $ws);
        }

        return $this->inputs;
    }

    final public function fotografias(bool $header, bool $ws = false): array|stdClass
    {
        if (isset($_GET['accion']) && $_GET['accion'] == 'fotografias') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $filtro['inm_conf_docs_ubicacion.es_foto'] = 'activo';
        $inm_conf_docs_ubicacion = (new inm_conf_docs_ubicacion(link: $this->link))->filtro_and(
            columnas: ['doc_tipo_documento_id', 'doc_tipo_documento_descripcion'], filtro: $filtro);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                data: $inm_conf_docs_ubicacion, header: $header, ws: $ws);
        }

        $inputs_fotos = array();
        foreach ($inm_conf_docs_ubicacion->registros as $registro) {
            $filtro_foto['inm_doc_ubicacion.es_foto'] = 'activo';
            $filtro_foto['doc_tipo_documento.id'] = $registro['doc_tipo_documento_id'];
            $filtro_foto['inm_ubicacion.id'] = $this->registro_id;
            $inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->filtro_and(
                filtro: $filtro_foto);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                    data: $inm_doc_ubicacion, header: $header, ws: $ws);
            }

            $fotos = array();
            foreach ($inm_doc_ubicacion->registros as $reg) {
                $src = $reg['doc_documento_ruta_relativa'];
                if ((new generales())->guarda_archivo_dropbox) {
                    $guarda = (new _dropbox(link: $this->link))->preview(
                        dropbox_id: $reg['inm_dropbox_ruta_id_dropbox'], extencion: $reg['doc_extension_descripcion']);
                    if (errores::$error) {
                        return $this->retorno_error('Error al guardar archivo', $guarda, header: $header,
                            ws: $ws);
                    }

                    //print_r($guarda);Exit;
                    $src = $guarda->ruta_mostrar;
                    //$ruta_doc = $this->path_base.$guarda->ruta_archivo;
                }
                $foto = $this->img_btn_modal(src: $src,
                    css_id: $registro['doc_tipo_documento_id'], class_css: ['imagen']);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                        data: $foto, header: $header, ws: $ws);
                }

                $link_elimina_foto_bd = $this->obj_link->link_con_id(
                    accion: 'elimina_bd', link: $this->link, registro_id: $reg['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion');
                if (errores::$error) {
                    $this->retorno_error(mensaje: 'Error al generar link', data: $link_elimina_foto_bd, header: $header, ws: $ws);
                }

                $contenedor = array();
                $contenedor['doc_documento_id'] = $reg['doc_documento_id'];
                $contenedor['input'] = $foto;
                $contenedor['inm_doc_ubicacion_id'] = $reg['inm_doc_ubicacion_id'];
                $fotos[$registro['doc_tipo_documento_id']][] = $contenedor;
            }

            $documento = $this->html->input_file_sec(cols: 12, name: "fotos[$registro[doc_tipo_documento_id]][]",
                row_upd: new stdClass(), value_vacio: false, place_holder: $registro['doc_tipo_documento_descripcion'],
                required: false, multiple: true);
            if (errores::$error) {
                return $this->retorno_error(
                    mensaje: 'Error al obtener inputs', data: $documento, header: $header, ws: $ws);
            }

            $inputs_fotos[$registro['doc_tipo_documento_id']]['doc_tipo_documento_id'] = $registro['doc_tipo_documento_id'];
            $inputs_fotos[$registro['doc_tipo_documento_id']]['input'] = $documento;
            $inputs_fotos[$registro['doc_tipo_documento_id']]['fotos'] = $fotos;
        }

        $this->fotos = $inputs_fotos;

        $params = array();
        if (isset($_GET['accion']) && $_GET['accion'] === 'proceso_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion3');
        }
        $link_fotografia_bd = $this->obj_link->link_con_id(
            accion: 'fotografias_bd', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_fotografia_bd, header: $header, ws: $ws);
        }

        $this->link_fotografia_bd = $link_fotografia_bd;

        $button_descarga_fotos = $this->html->button_href(accion: 'descarga_fotos',
            etiqueta: 'Fotos', registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            style: 'success');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar button',
                data: $button_descarga_fotos, header: $header, ws: $ws);
        }

        $this->button_descarga_fotos = $button_descarga_fotos;

        $retorno = 'fotografias';
        $btn_action_next = $this->html->hidden('btn_action_next', value: $retorno);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;

        return $this->inputs;
    }

    public function fotografias_bd(bool $header, bool $ws = false): array|stdClass
    {
        $inm_doc_ubicacion = new inm_doc_ubicacion(link: $this->link);

        $names = array();
        foreach ($_FILES['fotos']['name'] as $key => $foto) {
            $names[$key]['name'] = $foto;
        }

        foreach ($_FILES['fotos']['tmp_name'] as $key => $foto) {
            $names[$key]['tmp_name'] = $foto;
        }

        $result = array();
        foreach ($names as $key => $name) {
            $valor = array();
            foreach ($name['name'] as $item => $value) {

                $valor['name'] = $name['name'][$item];
                $valor['tmp_name'] = $name['tmp_name'][$item];

                if ($name['name'][$item] !== '' && $name['tmp_name'][$item] !== '') {
                    $registro['doc_tipo_documento_id'] = $key;
                    $registro['inm_ubicacion_id'] = $this->registro_id;
                    $registro['es_foto'] = 'activo';
                    $_FILES['documento'] = $valor;
                    $result = $inm_doc_ubicacion->alta_registro(registro: $registro);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header, ws: $ws);
                    }
                }
            }
        }

        $accion = 'fotografias';
        if (isset($_POST['btn_action_next'])) {
            $accion = $_POST['btn_action_next'];
        }

        $params = array();
        if (isset($_GET['pestana_general_actual'])) {
            $params = array('pestana_general_actual' => 'pestanageneral1', 'pestana_actual' => $_GET['pestana_actual']);
        }
        $link_proceso_ubicacion = $this->obj_link->link_con_id(
            accion: $accion, link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion', params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_ubicacion, header: $header, ws: $ws);
        }
        if ($header) {
            header('Location:' . $link_proceso_ubicacion);
            exit;
        }

        return $result;
    }

    public function comisiones(bool $header, bool $ws = false): array|stdClass
    {
        $template = $this->modifica(header: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
        }

        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $columns_ds = [
            'inm_ubicacion_ubicacion_completa'
        ];
        $inm_ubicacion_id = (new inm_ubicacion_html(html: $this->html_base))->select_inm_ubicacion_id(
            cols: 12, con_registros: true, id_selected: $this->registro_id, link: $this->link, columns_ds: $columns_ds, filtro: $filtro);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_ubicacion_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_ubicacion_id = $inm_ubicacion_id;
        
        $rels = (new inm_rel_comision_ubicacion(link: $this->link))->filtro_and(
            filtro: array('inm_rel_comision_ubicacion.inm_ubicacion_id' => $this->registro_id));
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener comisiones', data: $rels, header: $header,
                ws: $ws);
        }

        $modelo_comision = new inm_comision(link: $this->link);
        $comisiones = array();
        foreach ($rels->registros as $rel) {
            $comision = $modelo_comision->registro(registro_id: $rel['inm_comision_id']);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener comision', data: $comision, header: $header,
                    ws: $ws);
            }
            $link_recibo = $this->obj_link->link_con_id(accion: 'genera_recibo_comision', link: $this->link,
                registro_id: $rel['inm_rel_comision_ubicacion_id'], seccion: 'inm_rel_comision_ubicacion');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar link', data: $link_recibo, header: $header,
                    ws: $ws);
            }
            $comision['link_recibo'] = $link_recibo;
            $comisiones[] = $comision;
        }

        $this->inm_comisiones = $comisiones;

        return $this->inputs;
    }

    public function genera_presupuesto(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $r_altas_presupuesto = (new inm_ubicacion(link: $this->link))
            ->genera_presupuesto(
                inm_ubicacion_id: $this->registro_id
            );

        if (errores::$error) {
            $this->link->rollBack();
            $this->retorno_error(
                mensaje: 'Error al obtener registro de configuraciones',
                data: $r_altas_presupuesto,
                header: $header,
                ws: $ws
            );
        }

        $this->link->commit();

        $link_lista = $this->obj_link->link_sin_id(accion: 'lista', link: $this->link, seccion: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link lista', data: $link_lista,
                header: $header, ws: $ws);
        }

        if ($header) {
            header('Location:' . $link_lista);
            exit;
        }

        return $r_altas_presupuesto;
    }

    public function get_etapa_actual(bool $header, bool $ws = false)
    {
        $pestanas = array("ALTA" => "pestana1", "VALIDACION" => "pestana2", "SOLICITUD DE RECURSO" => "pestana3",
            "EMISION DE RECURSO" => "pestana4", "POR FIRMAR" => "pestana5", "FIRMADO POR APROBAR" => "pestana6",
            "FIRMADO" => "pestana7", "CANCELADO" => "sin_pestana");

        $r_ubicacion = (new inm_ubicacion(link: $this->link))->registro(registro_id: $_POST['id']);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al obtener registro de ubicacion', data: $r_ubicacion,
                header: $header, ws: $ws);
        }

        $pestana_actual = '';
        foreach ($pestanas as $key => $value) {
            if ($key === $r_ubicacion['inm_status_ubicacion_descripcion']) {
                $pestana_actual = $value;
            }
        }

        return $pestana_actual;
    }

    /**
     * Inicializa el objeto Datatables con las columnas y filtros necesarios para visualizar la ubicación de los inmuebles.
     * La funcion consigue los datos para un tabla que debe mostrar la información sobre el id, código,
     * tipo de ubicación, municipio, CP, colonia, calle, número exterior, número interior, manzana, lote, etapa,
     * cuenta predial, número de opiniones de valor, valor estimado y costo de una ubicación de inmueble.
     * @return stdClass Objeto con la configuración de Datatables.
     */
    private function init_datatable(): stdClass
    {
        // Definir los títulos de las columnas para el datatable
        $columns["inm_ubicacion_id"]["titulo"] = "Id";
        $columns["inm_tipo_ubicacion_descripcion"]["titulo"] = "Tipo de Ubicacion";
        $columns["inm_ubicacion_ubicacion"]["titulo"] = "Ubicacion";

        $columns["inm_ubicacion_nss"]["titulo"] = "Nss Titular";
        $columns["inm_ubicacion_razon_social"]["titulo"] = "Titular";
        $columns["inm_co_acreditado_razon_social"]["titulo"] = "Co-Acreditado";

        $columns["com_agente_descripcion"]["titulo"] = "Prospectador";
        $columns["inm_ubicacion_fecha_alta"]["titulo"] = "Fecha Alta";
        $columns["inm_status_ubicacion_descripcion"]["titulo"] = "Status Ubicacion";

        // Definir los filtros para el datatable
        $filtro = array("inm_ubicacion.id",  'inm_tipo_ubicacion.descripcion', "inm_ubicacion_ubicacion",
            'com_agente.descripcion', 'inm_status_ubicacion.descripcion');

        // Crear el objeto Datatables y asignarle las columnas y filtros definidos
        $datatables = new stdClass();
        $datatables->columns = $columns;
        $datatables->filtro = $filtro;
        $datatables->menu_active = true;
        $datatables->order_sec = array('inm_status_ubicacion.id' => 'ASC', 'inm_ubicacion.id' => 'DESC');
        $datatables->dom = "<'row'<'col-md-12'tr>><'row mt-2'<'col-md-4'l><'col-md-4'i><'col-md-4'p>>";

        return $datatables;
    }

    public function inputs_conyuge(bool $header, controlador_inm_ubicacion $controler, bool $ws = false)
    {

        $conyuge = new stdClass();

        $existe_conyuge = false;
        if ($controler->registro_id > 0) {
            $existe_conyuge = $controler->modelo->existe_conyuge(
                inm_prospecto_id: $controler->registro_id);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al validar si existe conyuge', data: $existe_conyuge,
                    header: $header, ws: $ws);
            }
        }

        $row_upd = new stdClass();
        $row_upd->nombre = '';
        $row_upd->apellido_paterno = '';
        $row_upd->apellido_materno = '';
        $row_upd->fecha_nacimiento = '';
        $row_upd->curp = '';
        $row_upd->rfc = '';
        $row_upd->numero_credito = '';
        $row_upd->adeudo_hipoteca = '';
        $row_upd->telefono_casa = '';
        $row_upd->telefono_celular = '';
        $row_upd->dp_estado_id = -1;
        $row_upd->dp_municipio_id = -1;
        $row_upd->inm_nacionalidad_id = -1;
        $row_upd->inm_ocupacion_id = -1;
        if ($existe_conyuge) {
            $row_upd = $controler->modelo->inm_conyuge(columnas_en_bruto: true,
                inm_ubicacion_id: $controler->registro_id, link: $controler->link, retorno_obj: true);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener datos de conyuge', data: $row_upd,
                    header: $header, ws: $ws);
            }

            $dp_municipio_data = (new dp_municipio(link: $controler->link))->registro(
                registro_id: $row_upd->dp_municipio_id, columnas_en_bruto: true, retorno_obj: true);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener datos  dp_municipio_data',
                    data: $dp_municipio_data, header: $header, ws: $ws);
            }
            $row_upd->dp_estado_id = $dp_municipio_data->dp_estado_id;

        }

        $nombre = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[nombre]',
            place_holder: 'Nombre', row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_nombre'),
            required: false, value: $row_upd->nombre);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $nombre, header: $header, ws: $ws);
        }

        $conyuge->nombre = $nombre;

        $apellido_paterno = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[apellido_paterno]',
            place_holder: 'Apellido Pat', row_upd: $row_upd, value_vacio: false,
            class_css: array('conyuge_apellido_paterno'), required: false, value: $row_upd->apellido_paterno);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $apellido_paterno, header: $header,
                ws: $ws);
        }

        $conyuge->apellido_paterno = $apellido_paterno;

        $apellido_materno = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[apellido_materno]',
            place_holder: 'Apellido Mat', row_upd: $row_upd, value_vacio: false,
            class_css: array('conyuge_apellido_materno'), required: false, value: $row_upd->apellido_materno);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $apellido_materno, header: $header,
                ws: $ws);
        }

        $conyuge->apellido_materno = $apellido_materno;

        $curp = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[curp]', place_holder: 'CURP',
            row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_curp'), required: false,
            value: $row_upd->curp);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $curp, header: $header, ws: $ws);
        }

        $conyuge->curp = $curp;

        $rfc = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[rfc]', place_holder: 'RFC',
            row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_rfc'), required: false,
            value: $row_upd->rfc);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $rfc, header: $header, ws: $ws);
        }

        $conyuge->rfc = $rfc;

        $numero_credito = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[numero_credito]',
            place_holder: 'Numero Credito', row_upd: $row_upd, value_vacio: false,
            class_css: array('conyuge_numero_credito'), required: false, value: $row_upd->numero_credito);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $numero_credito, header: $header, ws: $ws);
        }

        $conyuge->numero_credito = $numero_credito;

        $adeudo_hipoteca = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[adeudo_hipoteca]',
            place_holder: 'Adeudo Hipoteca', row_upd: $row_upd, value_vacio: false,
            class_css: array('conyuge_adeudo_hipoteca'), required: false, value: $row_upd->adeudo_hipoteca);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $adeudo_hipoteca, header: $header, ws: $ws);
        }

        $conyuge->adeudo_hipoteca = $adeudo_hipoteca;

        $telefono_casa = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[telefono_casa]',
            place_holder: 'Tel Casa', row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_telefono_casa'),
            required: false, value: $row_upd->telefono_casa);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $telefono_casa, header: $header,
                ws: $ws);
        }

        $conyuge->telefono_casa = $telefono_casa;

        $telefono_celular = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[telefono_celular]',
            place_holder: 'Cel', row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_telefono_celular'),
            required: false, value: $row_upd->telefono_celular);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $telefono_celular, header: $header,
                ws: $ws);
        }

        $conyuge->telefono_celular = $telefono_celular;

        $modelo = new dp_estado(link: $controler->link);
        $dp_estado_id = $controler->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $row_upd->dp_estado_id, modelo: $modelo, id_css: 'conyuge_dp_estado_id',
            label: 'Estado Nac', name: 'conyuge[dp_estado_id]');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_estado_id, header: $header, ws: $ws);
        }

        $conyuge->dp_estado_id = $dp_estado_id;

        //print_r($dp_estado_id);exit;
        $modelo = new dp_municipio(link: $controler->link);
        $dp_municipio_id = $controler->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $row_upd->dp_municipio_id, modelo: $modelo,
            filtro: array('dp_estado.id' => $row_upd->dp_estado_id), id_css: 'conyuge_dp_municipio_id',
            label: 'Municipio Nac', name: 'conyuge[dp_municipio_id]');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_municipio_id, header: $header,
                ws: $ws);
        }

        $conyuge->dp_municipio_id = $dp_municipio_id;

        $modelo = new inm_nacionalidad(link: $controler->link);
        $inm_nacionalidad_id = $controler->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $row_upd->inm_nacionalidad_id, modelo: $modelo, label: 'Nacionalidad',
            name: 'conyuge[inm_nacionalidad_id]');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_nacionalidad_id, header: $header,
                ws: $ws);
        }

        $conyuge->inm_nacionalidad_id = $inm_nacionalidad_id;

        $modelo = new inm_ocupacion(link: $controler->link);
        $inm_ocupacion_id = $controler->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $row_upd->inm_ocupacion_id, modelo: $modelo, label: 'Ocupacion',
            name: 'conyuge[inm_ocupacion_id]');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $inm_ocupacion_id, header: $header,
                ws: $ws);
        }

        $conyuge->inm_ocupacion_id = $inm_ocupacion_id;

        $fecha_nacimiento = $controler->html->input_fecha(cols: 2, row_upd: $row_upd,
            value_vacio: false, name: 'conyuge[fecha_nacimiento]', place_holder: 'Fecha Nac', required: false,
            value: $row_upd->fecha_nacimiento);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener fecha_nacimiento', data: $fecha_nacimiento,
                header: $header, ws: $ws);
        }

        $conyuge->fecha_nacimiento = $fecha_nacimiento;

        return $conyuge;
    }

    public function img_btn_modal(string $src, int $css_id, array $class_css = array()): string|array
    {
        if ($css_id <= 0) {
            return $this->errores->error('Error $css_id debe ser mayor a 0', $css_id);
        }

        $class_html = '';
        foreach ($class_css as $class) {
            $class_html .= ' ' . $class;
        }

        $img = '<img class="img-thumbnail ' . $class_html . '" src="' . $src . '" ';
        $img .= ' role="button" data-toggle="modal" data-target="#img_' . $css_id . '">';
        return $img;
    }


    public function modifica(bool $header, bool $ws = false): array|stdClass
    {

        $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $r_modifica, header: $header, ws: $ws);
        }

        $headers = (new _ubicacion())->headers_front(controlador: $this);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar headers', data: $headers, header: $header, ws: $ws);
        }

        $filtro_ubi['inm_ubicacion.id'] = $this->registro_id;

        $extra_join['dp_colonia_postal'] = array(
            'key' => 'id',
            'enlace' => 'inm_ubicacion',
            'key_enlace' => 'dp_colonia_postal_domicilio_id',
            'renombre' => 'dp_colonia_postal_domicilio');

        $extra_join['dp_cp'] = array(
            'key' => 'id',
            'enlace' => 'dp_colonia_postal_domicilio',
            'key_enlace' => 'dp_cp_id',
            'renombre' => 'dp_cp_domicilio');

        $extra_join['dp_colonia'] = array(
            'key' => 'id',
            'enlace' => 'dp_colonia_postal_domicilio',
            'key_enlace' => 'dp_colonia_id',
            'renombre' => 'dp_colonia_domicilio');

        $extra_join['dp_municipio'] = array(
            'key' => 'id',
            'enlace' => 'dp_cp_domicilio',
            'key_enlace' => 'dp_municipio_id',
            'renombre' => 'dp_municipio_domicilio');

        $extra_join['dp_estado'] = array(
            'key' => 'id',
            'enlace' => 'dp_municipio_domicilio',
            'key_enlace' => 'dp_estado_id',
            'renombre' => 'dp_estado_domicilio');

        $extra_join['dp_pais'] = array(
            'key' => 'id',
            'enlace' => 'dp_estado_domicilio',
            'key_enlace' => 'dp_pais_id',
            'renombre' => 'dp_pais_domicilio');

        $data_row = $this->modelo->filtro_and(extra_join: $extra_join, filtro: $filtro_ubi,);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener registro', data: $data_row, header: $header, ws: $ws);
        }

        $data_row = $data_row->registros_obj[0];

        $keys_selects = (new _ubicacion())->keys_selects_base(controler: $this, data_row: $data_row, disableds: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener keys_selects', data: $keys_selects, header: $header, ws: $ws);
        }

        $modelo = new dp_estado(link: $this->link);
        $columns_ds = array('dp_estado_descripcion');
        $dp_estado_domicilio_id = $this->html->select_catalogo(cols: 3, con_registros: true,
            id_selected: $data_row->dp_estado_domicilio_id, modelo: $modelo,
            columns_ds: $columns_ds, id_css: 'dp_estado_domicilio_id',
            label: 'Estado Domicilio', name: 'dp_estado_domicilio_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_estado_domicilio_id, header: $header,
                ws: $ws);
        }

        $this->inputs->dp_estado_domicilio_id = $dp_estado_domicilio_id;

        $modelo = new dp_municipio(link: $this->link);
        $columns_ds = array('dp_municipio_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if ($data_row->dp_estado_domicilio_id) {
            $filtro_select['dp_estado.id'] = $data_row->dp_estado_domicilio_id;
            $con_registro = true;
        }
        $dp_municipio_domicilio_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_municipio_domicilio_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_municipio_domicilio_id', label: 'Municipio Domicilio', name: 'dp_municipio_domicilio_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_municipio_domicilio_id, header: $header,
                ws: $ws);
        }

        $this->inputs->dp_municipio_domicilio_id = $dp_municipio_domicilio_id;

        $modelo = new dp_cp(link: $this->link);
        $columns_ds = array('dp_cp_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if ($data_row->dp_municipio_domicilio_id) {
            $filtro_select['dp_municipio.id'] = $data_row->dp_municipio_domicilio_id;
            $con_registro = true;
        }
        $dp_cp_domicilio_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_cp_domicilio_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_cp_domicilio_id', label: 'CP Domicilio', name: 'dp_cp_domicilio_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_cp_domicilio_id, header: $header,
                ws: $ws);
        }

        $this->inputs->dp_cp_domicilio_id = $dp_cp_domicilio_id;

        $modelo = new dp_colonia_postal(link: $this->link);
        $columns_ds = array('dp_colonia_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if ($data_row->dp_cp_domicilio_id) {
            $filtro_select['dp_cp.id'] = $data_row->dp_cp_domicilio_id;
            $con_registro = true;
        }
        $dp_colonia_postal_domicilio_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_colonia_postal_domicilio_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_colonia_postal_domicilio_id', label: 'Colonia Domicilio', name: 'dp_colonia_postal_domicilio_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_colonia_postal_domicilio_id, header: $header,
                ws: $ws);
        }

        $this->inputs->dp_colonia_postal_domicilio_id = $dp_colonia_postal_domicilio_id;

        $modelo = new com_agente(link: $this->link);
        $columns_ds = array('com_agente_descripcion');
        $in = array();
        $in['llave'] = 'com_tipo_agente.descripcion';
        $in['values'] = array('COMPRADOR','PREDETERMINADO');
        $com_agente_cerrador_id = $this->html->select_catalogo(cols: 3, con_registros: true,
            id_selected: $this->row_upd->com_agente_cerrador_id, modelo: $modelo, columns_ds: $columns_ds,
            id_css: 'com_agente_cerrador_id', label: 'Cerrador', name: 'com_agente_cerrador_id', in: $in);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $com_agente_cerrador_id,
                header: $header, ws: $ws);
        }

        $this->inputs->com_agente_cerrador_id = $com_agente_cerrador_id;

        $filtro_ubi['inm_ubicacion.id'] = $this->registro_id;
        $extra_join['dp_colonia_postal'] = array(
            'key' => 'id',
            'enlace' => 'inm_ubicacion',
            'key_enlace' => 'dp_colonia_postal_fiscal_id',
            'renombre' => 'dp_colonia_postal_fiscal');

        $extra_join['dp_cp'] = array(
            'key' => 'id',
            'enlace' => 'dp_colonia_postal_fiscal',
            'key_enlace' => 'dp_cp_id',
            'renombre' => 'dp_cp_fiscal');

        $extra_join['dp_colonia'] = array(
            'key' => 'id',
            'enlace' => 'dp_colonia_postal_fiscal',
            'key_enlace' => 'dp_colonia_id',
            'renombre' => 'dp_colonia_fiscal');

        $extra_join['dp_municipio'] = array(
            'key' => 'id',
            'enlace' => 'dp_cp_fiscal',
            'key_enlace' => 'dp_municipio_id',
            'renombre' => 'dp_municipio_fiscal');

        $extra_join['dp_estado'] = array(
            'key' => 'id',
            'enlace' => 'dp_municipio_fiscal',
            'key_enlace' => 'dp_estado_id',
            'renombre' => 'dp_estado_fiscal');

        $extra_join['dp_pais'] = array(
            'key' => 'id',
            'enlace' => 'dp_estado_fiscal',
            'key_enlace' => 'dp_pais_id',
            'renombre' => 'dp_pais_fiscal');

        $data_row = $this->modelo->filtro_and(extra_join: $extra_join, filtro: $filtro_ubi,);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener registro', data: $data_row, header: $header, ws: $ws);
        }

        $data_row = $data_row->registros_obj[0];

        $modelo = new dp_estado(link: $this->link);
        $columns_ds = array('dp_estado_descripcion');
        $dp_estado_fiscal_id = $this->html->select_catalogo(cols: 3, con_registros: true,
            id_selected: $data_row->dp_estado_fiscal_id, modelo: $modelo,
            columns_ds: $columns_ds, id_css: 'dp_estado_fiscal_id',
            label: 'Estado fiscal', name: 'dp_estado_fiscal_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_estado_fiscal_id, header: $header,
                ws: $ws);
        }

        $this->inputs->dp_estado_fiscal_id = $dp_estado_fiscal_id;

        $modelo = new dp_municipio(link: $this->link);
        $columns_ds = array('dp_municipio_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if ($data_row->dp_estado_fiscal_id) {
            $filtro_select['dp_estado.id'] = $data_row->dp_estado_fiscal_id;
            $con_registro = true;
        }
        $dp_municipio_fiscal_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_municipio_fiscal_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_municipio_fiscal_id', label: 'Municipio fiscal', name: 'dp_municipio_fiscal_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_municipio_fiscal_id, header: $header,
                ws: $ws);
        }

        $this->inputs->dp_municipio_fiscal_id = $dp_municipio_fiscal_id;

        $modelo = new dp_cp(link: $this->link);
        $columns_ds = array('dp_cp_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if ($data_row->dp_municipio_fiscal_id) {
            $filtro_select['dp_municipio.id'] = $data_row->dp_municipio_fiscal_id;
            $con_registro = true;
        }
        $dp_cp_fiscal_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_cp_fiscal_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_cp_fiscal_id', label: 'CP fiscal', name: 'dp_cp_fiscal_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_cp_fiscal_id, header: $header,
                ws: $ws);
        }

        $this->inputs->dp_cp_fiscal_id = $dp_cp_fiscal_id;

        $modelo = new dp_colonia_postal(link: $this->link);
        $columns_ds = array('dp_colonia_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if ($data_row->dp_cp_fiscal_id) {
            $filtro_select['dp_cp.id'] = $data_row->dp_cp_fiscal_id;
            $con_registro = true;
        }
        $dp_colonia_postal_fiscal_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_colonia_postal_fiscal_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_colonia_postal_fiscal_id', label: 'Colonia fiscal', name: 'dp_colonia_postal_fiscal_id');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $dp_colonia_postal_fiscal_id, header: $header,
                ws: $ws);
        }

        $this->inputs->dp_colonia_postal_fiscal_id = $dp_colonia_postal_fiscal_id;

        $conyuge = $this->inputs_conyuge(header: $header, controler: $this, ws: $ws);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener conyuge', data: $conyuge,
                header: $header, ws: $ws);
        }

        $this->inputs->conyuge = $conyuge;

        $co_acreditados = (new inm_ubicacion(link: $this->link))->get_co_acreditados(inm_ubicacion_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener co_acreditados', data: $co_acreditados, header: $header, ws: $ws);
        }

        $inm_co_acreditado = new stdClass();
        $inm_co_acreditado->genero_co_acreditado = 'M';
        if (count($co_acreditados) === 1) {
            foreach ($co_acreditados[0] as $co_acred => $value) {
                $key_co_acred = "co_acreditado[$co_acred]";
                $inm_co_acreditado->$key_co_acred = $value;

                if ($co_acred === 'genero') {
                    $inm_co_acreditado->genero_co_acreditado = $value;
                }
            }
        }

        $headers = (new _ubicacion())->frontend_co_acreditado(controler: $this, row_upd: $inm_co_acreditado);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al integrar headers', data: $headers, header: $header, ws: $ws);
        }

        $fecha_otorgamiento_credito = $this->html->input_fecha(cols: 2, row_upd: $this->row_upd, value_vacio: false,
            name: 'fecha_otorgamiento_credito', place_holder: 'Fecha Otorgamiento Credito',
            required: false, value: $this->row_upd->fecha_otorgamiento_credito);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $fecha_otorgamiento_credito, header: $header,
                ws: $ws);
        }

        $this->inputs->fecha_otorgamiento_credito = $fecha_otorgamiento_credito;

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $btn_collapse_all = $this->html->button_para_java(id_css: 'collapse_all', style: 'primary',
            tag: 'Ver/Ocultar Todo');
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al btn_collapse_all', data: $btn_collapse_all, header: $header, ws: $ws);
        }

        $this->buttons['btn_collapse_all'] = $btn_collapse_all;

        $retorno = 'modifica';
        $btn_action_next = $this->html->hidden('btn_action_next', value: $retorno);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;

        return $r_modifica;
    }

    public function modifica_bd(bool $header, bool $ws): array|stdClass
    {
        $this->link->beginTransaction();

        $result_conyuge = $this->modelo->transacciona_conyuge(inm_ubicacion_id: $this->registro_id, link: $this->link);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al modificar inm_prospecto', data: $result_conyuge,
                header: $header, ws: $ws);
        }

        $result_co_acreditado = $this->modelo->transacciona_co_acreditado(inm_ubicacion_id: $this->registro_id,
            link: $this->link);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al modificar inm_prospecto', data: $result_co_acreditado,
                header: $header, ws: $ws);
        }

        if (isset($_POST['conyuge']) || isset($_POST['co_acreditado'])) {
            unset($_POST['conyuge'], $_POST['co_acreditado']);
        }

        $datos_retorno = (new _retorno_modifica())->captura(registro_id: $this->registro_id, tabla: $this->tabla);
        $r_modifica = parent::modifica_bd(header: false, ws: false);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al modificar inm_prospecto', data: $r_modifica,
                header: $header, ws: $ws);
        }

        $retorno = '';
        if ($header && $datos_retorno->ancla !== '') {
            $retorno = (new _retorno_modifica())->link(link: $this->link, retorno: $datos_retorno);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al generar retorno', data: $retorno,
                    header: $header, ws: $ws);
            }
        }
        $this->link->commit();
        $this->header_out(result: $r_modifica, header: $header, ws: $ws, retorno_sig: $retorno);

        return $r_modifica;
    }

    public function lista(bool $header, bool $ws = false): array
    {
        $r_lista = parent::lista($header, $ws); // TODO: Change the autogenerated stub
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar datos', data: $r_lista, header: $header, ws: $ws);
        }

        $status_ubicacion = (new inm_status_ubicacion(link: $this->link))->registros();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener regitros de status', data: $status_ubicacion,
                header: $header, ws: $ws);
        }

        $this->status_ubicacion = $status_ubicacion;

        return $r_lista;
    }

    protected function key_selects_txt(array $keys_selects): array
    {

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'descripcion', keys_selects: $keys_selects,
            place_holder: 'Descripcion');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'cantidad_detalle', keys_selects: $keys_selects,
            place_holder: 'Cantidad', disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'cantidad_consumo', keys_selects: $keys_selects,
            place_holder: 'Cantidad Consumo', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'valor_unitario', keys_selects: $keys_selects,
            place_holder: 'Valor Unitario', disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'subtotal', keys_selects: $keys_selects,
            place_holder: 'Subtotal', disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'trasladado', keys_selects: $keys_selects,
            place_holder: 'Trasladado', disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'retenido', keys_selects: $keys_selects,
            place_holder: 'Retenido', disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'total_con_impuesto', keys_selects: $keys_selects,
            place_holder: 'Total Con Impuesto', disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'nombre',
            keys_selects: $keys_selects, place_holder: 'Nombre', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'apellido_paterno',
            keys_selects: $keys_selects, place_holder: 'Apellido Paterno', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'apellido_materno',
            keys_selects: $keys_selects, place_holder: 'Apellido Materno', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'nss',
            keys_selects: $keys_selects, place_holder: 'NSS', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'curp',
            keys_selects: $keys_selects, place_holder: 'CURP', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'rfc',
            keys_selects: $keys_selects, place_holder: 'RFC', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'calle_domicilio',
            keys_selects: $keys_selects, place_holder: 'Calle Domicilio', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'numero_exterior_domicilio',
            keys_selects: $keys_selects, place_holder: 'Numero Exterior Domicilio', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'numero_interior_domicilio',
            keys_selects: $keys_selects, place_holder: 'Numero Interior Domicilio', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'nombre_notario',
            keys_selects: $keys_selects, place_holder: 'Nombre Notario', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'numero_notaria',
            keys_selects: $keys_selects, place_holder: 'Numero Notaria', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'plaza_notaria',
            keys_selects: $keys_selects, place_holder: 'Plaza Notaria', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'numero_escritura',
            keys_selects: $keys_selects, place_holder: 'Numero Escritura', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'libro',
            keys_selects: $keys_selects, place_holder: 'Libro', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'volumen',
            keys_selects: $keys_selects, place_holder: 'Volumen', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'entre_calle_1',
            keys_selects: $keys_selects, place_holder: 'Entre Calle 1', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'entre_calle_2',
            keys_selects: $keys_selects, place_holder: 'Entre Calle 2', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'entrada',
            keys_selects: $keys_selects, place_holder: 'Entrada', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'supermanzana',
            keys_selects: $keys_selects, place_holder: 'Supermanzana', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'edificio',
            keys_selects: $keys_selects, place_holder: 'Edificio', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'condominio',
            keys_selects: $keys_selects, place_holder: 'Condominio', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'etapa',
            keys_selects: $keys_selects, place_holder: 'Etapa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'lada_com',
            keys_selects: $keys_selects, place_holder: 'Lada', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects['lada_com']->regex = $this->validacion->patterns['lada_html'];

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'numero_com',
            keys_selects: $keys_selects, place_holder: 'Numero', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects['numero_com']->regex = $this->validacion->patterns['telefono_mx_html'];

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'cel_com',
            keys_selects: $keys_selects, place_holder: 'Cel', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects['cel_com']->regex = $this->validacion->patterns['telefono_mx_html'];

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'correo_com',
            keys_selects: $keys_selects, place_holder: 'Correo', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects['correo_com']->regex = $this->validacion->patterns['correo_html5'];

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'razon_social',
            keys_selects: $keys_selects, place_holder: 'Razon Social', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'manzana', keys_selects: $keys_selects,
            place_holder: 'Manzana', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'lote', keys_selects: $keys_selects,
            place_holder: 'Lote', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'nivel',
            keys_selects: $keys_selects, place_holder: 'Nivel', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'folio_registro_publico',
            keys_selects: $keys_selects, place_holder: 'Folio Reg. Pub.', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'recamaras',
            keys_selects: $keys_selects, place_holder: 'Recamaras', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'metros_terreno',
            keys_selects: $keys_selects, place_holder: 'Metros Terreno', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'metros_construccion',
            keys_selects: $keys_selects, place_holder: 'Metros Construccion', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'adeudo_hipoteca',
            keys_selects: $keys_selects, place_holder: 'Adeudo Hipoteca', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'calle_fiscal',
            keys_selects: $keys_selects, place_holder: 'Calle Fiscal', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'numero_exterior_fiscal',
            keys_selects: $keys_selects, place_holder: 'No. Ext Fiscal', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'numero_interior_fiscal',
            keys_selects: $keys_selects, place_holder: 'No. Int Fiscal', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'costo_directo', keys_selects: $keys_selects,
            place_holder: 'Costo Directo', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects['value'] = 0.0;

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'adeudo_predial',
            keys_selects: $keys_selects, place_holder: 'Adeudo Predial', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'cuenta_predial',
            keys_selects: $keys_selects, place_holder: 'Cuenta Predial', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'cuenta_agua',
            keys_selects: $keys_selects, place_holder: 'Cuenta Agua', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'adeudo_agua',
            keys_selects: $keys_selects, place_holder: 'Adeudo Agua', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'cuenta_luz',
            keys_selects: $keys_selects, place_holder: 'Cuente Luz', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'adeudo_luz',
            keys_selects: $keys_selects, place_holder: 'Adeudo Luz', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'monto_devolucion',
            keys_selects: $keys_selects, place_holder: 'Monto Devolucion', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 1, key: 'numero_exterior', keys_selects: $keys_selects,
            place_holder: 'Exterior', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 1, key: 'numero_interior', keys_selects: $keys_selects,
            place_holder: 'Interior', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'calle', keys_selects: $keys_selects,
            place_holder: 'Calle', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'numero_credito', keys_selects: $keys_selects,
            place_holder: 'Numero Credito', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'monto_credito', keys_selects: $keys_selects,
            place_holder: 'Montro Credito', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'correo_mi_cuenta_infonavit', keys_selects: $keys_selects,
            place_holder: 'Correo Infonavit', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'password_mi_cuenta_infonavit', keys_selects: $keys_selects,
            place_holder: 'Contraseña Infonavit', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'mensualidad', keys_selects: $keys_selects,
            place_holder: 'Mensualidad', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'estimacion_avaluo',
            keys_selects: $keys_selects, place_holder: 'Estimación de Avaluo', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'url',
            keys_selects: $keys_selects, place_holder: 'URL Mapa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'baños', keys_selects: $keys_selects,
            place_holder: 'Baños', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        
        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'estacionamientos', keys_selects: $keys_selects,
            place_holder: 'Estacionamientos', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        
        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'latitud', keys_selects: $keys_selects,
            place_holder: 'Latitud', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'longitud', keys_selects: $keys_selects,
            place_holder: 'Longitud', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'unidad_privativa', keys_selects: $keys_selects,
            place_holder: 'Unidad Privativa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        return $keys_selects;
    }

    public function opinion_valor_alta(bool $header, bool $ws = false): array|stdClass
    {


        $base_data = (new _ubicacion())->base_view_accion_data(controler: $this, disableds: array(),
            funcion: __FUNCTION__);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener base_data', data: $base_data, header: $header, ws: $ws);
        }


        $inm_valuador_id = (new inm_valuador_html(html: $this->html_base))->select_inm_valuador_id(cols: 12,
            con_registros: true, id_selected: -1, link: $this->link);

        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_valuador_id', data: $inm_valuador_id, header: $header, ws: $ws);
        }

        $this->inputs->inm_valuador_id = $inm_valuador_id;

        $monto_resultado = $this->html->input_monto(cols: 12, row_upd: new stdClass(), value_vacio: false,
            name: 'monto_resultado', place_holder: 'Monto Resultado');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener monto_resultado', data: $monto_resultado, header: $header, ws: $ws);
        }

        $this->inputs->monto_resultado = $monto_resultado;

        $fecha = $this->html->input_fecha(cols: 12, row_upd: new stdClass(), value_vacio: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener fecha', data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha = $fecha;

        $costo = $this->html->input_monto(cols: 12, row_upd: new stdClass(), value_vacio: false, name: 'costo',
            place_holder: 'Costo de opinion');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener monto_resultado', data: $monto_resultado, header: $header, ws: $ws);
        }

        $this->inputs->costo = $costo;


        $link_opinion_valor_alta_bd = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_opinion_valor');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener link_opinion_valor_lata_bd',
                data: $link_opinion_valor_alta_bd, header: $header, ws: $ws);
        }
        $this->link_opinion_valor_alta_bd = $link_opinion_valor_alta_bd;

        $inm_opiniones_valor = (new inm_ubicacion(link: $this->link))->opiniones_valor(inm_ubicacion_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_opiniones_valor', data: $inm_opiniones_valor,
                header: $header, ws: $ws);
        }
        $this->inm_opiniones_valor = $inm_opiniones_valor;

        $this->n_opiniones_valor = count($this->inm_opiniones_valor);

        $monto_opinion_promedio = (new inm_ubicacion(link: $this->link))->monto_opinion_promedio(inm_ubicacion_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener promedio', data: $monto_opinion_promedio,
                header: $header, ws: $ws);
        }

        $this->monto_opinion_promedio = $monto_opinion_promedio;


        return $base_data->base_html->r_modifica;
    }

    public function solicitud_de_recurso_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        if (isset($_POST['inm_tipo_gasto_id']) && trim($_POST['inm_tipo_gasto_id']) === '1') {
            $registro = array();
            $registro['inm_ubicacion_id'] = $this->registro_id;
            $registro['monto'] = $_POST['monto'];
            $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
            $registro['inm_tipo_cheque_id'] = $_POST['inm_tipo_cheque_id'];
            $registro['numero_cheque'] = '';

            if (isset($_POST['numero_cheque'])) {
                $registro['numero_cheque'] = $_POST['numero_cheque'];
            }

            $r_inm_cheque = (new inm_rel_cheque_ubicacion(link: $this->link))->alta_registro(registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                    header: $header, ws: $ws);
            }
        }

        /*
                if(isset($_POST['monto_comision']) && trim($_POST['monto_comision']) !== '') {
                    $filtro_che['inm_ubicacion.id'] = $this->registro_id;
                    $filtro_che['inm_tipo_cheque.id'] = $_POST['inm_tipo_cheque_id'];
                    $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
                    if (errores::$error) {
                        $this->link->rollBack();
                        return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                            header: $header, ws: $ws);
                    }
        
                    if ($r_cheque->n_registros <= 0) {
                        $registro = array();
                        $registro['inm_ubicacion_id'] = $this->registro_id;
                        $registro['monto'] = $_POST['monto_comision'];
                        $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
                        $registro['inm_tipo_cheque_id'] = $_POST['inm_tipo_cheque_id'];
                        $r_inm_cheque = (new inm_cheque(link: $this->link))->alta_registro(
                            registro: $registro);
                        if (errores::$error) {
                            $this->link->rollBack();
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                                header: $header, ws: $ws);
                        }
                    } else {
                        $registro = array();
                        $registro['monto'] = $_POST['monto_comision'];
                        $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
                        $registro['inm_tipo_cheque_id'] = $_POST['inm_tipo_cheque_id'];
                        $r_inm_cheque = (new inm_cheque(link: $this->link))->modifica_bd(
                            registro: $registro, id: $r_cheque->registros[0]['inm_cheque_id']);
                        if (errores::$error) {
                            $this->link->rollBack();
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                                header: $header, ws: $ws);
                        }
                    }
                }
                if(isset($_POST['monto_cheque_secundario']) && trim($_POST['monto_cheque_secundario']) !== '') {
                    $filtro_che['inm_ubicacion.id'] = $this->registro_id;
                    $filtro_che['inm_tipo_cheque.id'] = $_POST['inm_tipo_cheque_id'];
                    $r_cheque = (new inm_cheque(link: $this->link))->filtro_and(filtro: $filtro_che);
                    if (errores::$error) {
                        $this->link->rollBack();
                        return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_cheque,
                            header: $header, ws: $ws);
                    }
        
                    if ($r_cheque->n_registros <= 0) {
                        $registro = array();
                        $registro['inm_ubicacion_id'] = $this->registro_id;
                        $registro['monto'] = $_POST['monto_cheque_secundario'];
                        $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
                        $registro['inm_tipo_cheque_id'] = $_POST['inm_tipo_cheque_id'];
                        $r_inm_cheque = (new inm_cheque(link: $this->link))->alta_registro(
                            registro: $registro);
                        if (errores::$error) {
                            $this->link->rollBack();
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                                header: $header, ws: $ws);
                        }
                    } else {
                        $registro = array();
                        $registro['monto'] = $_POST['monto_cheque_secundario'];
                        $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
                        $registro['inm_tipo_cheque_id'] = $_POST['inm_tipo_cheque_id'];
                        $r_inm_cheque = (new inm_cheque(link: $this->link))->modifica_bd(
                            registro: $registro, id: $r_cheque->registros[0]['inm_cheque_id']);
                        if (errores::$error) {
                            $this->link->rollBack();
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                                header: $header, ws: $ws);
                        }
                    }
                }
        */
        if (isset($_POST['inm_tipo_gasto_id']) && trim($_POST['inm_tipo_gasto_id']) === '2') {
            $registro = array();
            $registro['inm_ubicacion_id'] = $this->registro_id;
            $registro['monto'] = $_POST['monto_transferencia'];
            $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];

            $registro['numero_transferencia'] = '';

            if (isset($_POST['transferencia'])) {
                $registro['numero_transferencia'] = $_POST['transferencia'];
            }
            $r_inm_transferencia = (new inm_rel_transferencia_ubicacion(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_transferencia,
                    header: $header, ws: $ws);
            }
        }

        if (isset($_POST['inm_tipo_gasto_id']) && trim($_POST['inm_tipo_gasto_id']) === '3') {
            $registro = array();
            $registro['inm_ubicacion_id'] = $this->registro_id;
            $registro['monto'] = $_POST['efectivo'];
            $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
            $r_inm_efectivo = (new inm_rel_efectivo_ubicacion(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_efectivo,
                    header: $header, ws: $ws);
            }
        }

        if (isset($_POST['avanza_etapa']) && trim($_POST['avanza_etapa']) !== '') {
            $filtro_exi['inm_ubicacion.id'] = $this->registro_id;
            $filtro_exi['inm_status_ubicacion.id'] = 3;
            $existe = (new inm_bitacora_status_ubicacion(link: $this->link))->existe(filtro: $filtro_exi);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                    header: $header, ws: $ws);
            }

            if (!$existe) {
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['inm_status_ubicacion_id'] = 3;
                $registro['fecha_status'] = date('Y-m-d\TH:i:s');
                $r_inm_bitacora_status_ubicacion = (new inm_bitacora_status_ubicacion(link: $this->link))->alta_registro(
                    registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_ubicacion,
                        header: $header, ws: $ws);
                }
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana3');
        $link_proceso_ubicacion = $this->obj_link->link_con_id(
            accion: 'proceso_ubicacion', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_ubicacion, header: $header, ws: $ws);
        }

        if ($header) {
            header('Location:' . $link_proceso_ubicacion);
            exit;
        }

        return $this->registro_id;
    }

    public function proceso_ubicacion(bool $header, bool $ws = false): array|stdClass
    {
        $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $r_modifica, header: $header, ws: $ws);
        }

        $modifica = $this->modifica($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $modifica, header: $header, ws: $ws);
        }

        $documentos = $this->documentos($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $documentos, header: $header, ws: $ws);
        }

        $fotografias = $this->fotografias($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $fotografias, header: $header, ws: $ws);
        }

        $reparacion = $this->reparacion($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $reparacion, header: $header, ws: $ws);
        }

        $llaves = $this->llaves($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $llaves, header: $header, ws: $ws);
        }

        $etapa = $this->etapa($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $etapa, header: $header, ws: $ws);
        }

        $asigna_validacion = $this->asigna_validacion($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $asigna_validacion, header: $header, ws: $ws);
        }

        $asigna_solicitud_recurso = $this->asigna_solicitud_de_recurso($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $asigna_solicitud_recurso, header: $header, ws: $ws);
        }

        $asigna_emision_recurso = $this->asigna_emision_de_recurso($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $asigna_emision_recurso, header: $header, ws: $ws);
        }

        $asigna_por_firmar = $this->asigna_por_firmar($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $asigna_por_firmar, header: $header, ws: $ws);
        }

        $asigna_firmado_por_aprobar = $this->asigna_firmado_por_aprobar($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $asigna_firmado_por_aprobar, header: $header, ws: $ws);
        }

        $asigna_firmado = $this->asigna_firmado($header);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $asigna_firmado, header: $header, ws: $ws);
        }

        $base = $this->base_upd(keys_selects: $this->keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $columns_ds = array('inm_ubicacion_id', 'inm_ubicacion_ubicacion');
        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $inm_prospecto_id = (new inm_ubicacion_html(html: $this->html_base))->select_inm_ubicacion_id(
            cols: 6, con_registros: true, id_selected: $this->registro_id, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_ubicacion_seleccionado_id = $inm_prospecto_id;

        $columns_ds = array('inm_status_ubicacion_descripcion');
        $filtro_status['inm_status_ubicacion.id'] = $this->registro['inm_status_ubicacion_id'];
        $inm_status_ubicacion_id = (new inm_status_ubicacion_html(html: $this->html_base))->
        select_inm_status_ubicacion_id(cols: 6, con_registros: true,
            id_selected: $this->registro['inm_status_ubicacion_id'], link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro_status, label: "Status Actual");
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_status_ubicacion_id, header: $header, ws: $ws);
        }
        $this->inputs->actual_inm_status_ubicacion_id = $inm_status_ubicacion_id;

        $filtro_relacion = array('inm_ubicacion.id' => $this->registro_id, 'inm_rel_ubi_comp.status' => 'activo');
        $relaciones = (new inm_rel_ubi_comp(link: $this->link))->filtro_and(filtro: $filtro_relacion);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener clientes relacionados', data: $relaciones,
                header: $header, ws: $ws);
        }

        $this->buttons_proceso_cliente = array();
        foreach ($relaciones->registros as $relacion) {
            $comprador_id = (int)$relacion['inm_comprador_id'];
            if (isset($this->buttons_proceso_cliente[$comprador_id])) {
                continue;
            }
            $button = $this->html->button_href(accion: 'proceso_cliente',
                etiqueta: 'Ver cliente', registro_id: $comprador_id,
                seccion: 'inm_comprador', style: 'primary',  css_extra: 'item-br', cols: 12);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar boton de cliente', data: $button,
                    header: $header, ws: $ws);
            }
            $this->buttons_proceso_cliente[$comprador_id] = $button;
        }

        $btn_action_next = $this->html->hidden('btn_action_next', value: 'proceso_ubicacion');
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;

        return $r_modifica;
    }

    public function por_firmar_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $filtro_exi['inm_ubicacion.id'] = $this->registro_id;
        $filtro_exi['inm_status_ubicacion.id'] = 5;
        $existe = (new inm_bitacora_status_ubicacion(link: $this->link))->existe(filtro: $filtro_exi);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            $registro = array();
            $registro['inm_ubicacion_id'] = $this->registro_id;
            $registro['inm_status_ubicacion_id'] = 5;
            $registro['fecha_status'] = date('Y-m-d\TH:i:s');
            $r_inm_bitacora_status_ubicacion = (new inm_bitacora_status_ubicacion(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_ubicacion,
                    header: $header, ws: $ws);
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana5');
        $link_proceso_ubicacion = $this->obj_link->link_con_id(
            accion: 'proceso_ubicacion', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_ubicacion, header: $header, ws: $ws);
        }

        if ($header) {
            header('Location:' . $link_proceso_ubicacion);
            exit;
        }


        return $this->registro_id;
    }

    private function result_inm_prosp(): array|stdClass
    {
        $result = new stdClass();
        $result->registros = array();
        $result->totales = array();

        $table = 'inm_ubicacion';

        $filtro_rango = array();
        if (!empty($_POST['fecha_inicio'])) {
            $filtro_rango[$table . '.fecha_alta']['valor1'] = $_POST['fecha_inicio'];
        }
        if (!empty($_POST['fecha_fin'])) {
            $filtro_rango[$table . '.fecha_alta']['valor2'] = $_POST['fecha_fin'];
        }

        $filtro_especial = array();
        $filtros = array();

        if(!empty($_POST['id'])){
            $filtro_especial[0]['inm_prospecto_ubicacion.id']['operador'] = '=';
            $filtro_especial[0]['inm_prospecto_ubicacion.id']['valor'] = $_POST['id'];
            $filtro_especial[0]['inm_prospecto_ubicacion.id']['comparacion'] = 'AND';

            //$filtro_text[$table.'.razon_social'] = $_POST['nombre_prospecto_ubicacion'];
        }

        if (!empty($_POST['ubicacion'])) {
            $filtro_especial[1][$table . '.inm_ubicacion_ubicacion']['operador'] = 'LIKE';
            $filtro_especial[1][$table . '.inm_ubicacion_ubicacion']['valor'] = '%' . $_POST['ubicacion'] . '%';
            $filtro_especial[1][$table . '.inm_ubicacion_ubicacion']['comparacion'] = 'AND';

            //$filtro_text[$table.'.razon_social'] = $_POST['nombre_ubicacion'];
        }

        if(!empty($_POST['nss'])){
            $filtro_especial[2][$table.'.nss']['operador'] = 'LIKE';
            $filtro_especial[2][$table.'.nss']['valor'] = '%'.$_POST['nss'].'%';
            $filtro_especial[2][$table.'.nss']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        if(!empty($_POST['nombre_ubicacion'])){
            $filtro_especial[3][$table.'.nss']['operador'] = 'LIKE';
            $filtro_especial[3][$table.'.nss']['valor'] = '%'.$_POST['nombre_ubicacion'].'%';
            $filtro_especial[3][$table.'.nss']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        if(!empty($_POST['nombre_co_acreditado_ubicacion'])){
            $filtro_especial[4]['inm_co_acreditado_razon_social']['operador'] = 'LIKE';
            $filtro_especial[4]['inm_co_acreditado_razon_social']['valor'] = '%'.$_POST['nombre_co_acreditado_ubicacion'].'%';
            $filtro_especial[4]['inm_co_acreditado_razon_social']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        if (!empty($_POST['agente'])) {
            $filtro_especial[5]['com_agente.descripcion']['operador'] = 'LIKE';
            $filtro_especial[5]['com_agente.descripcion']['valor'] = '%' . $_POST['agente'] . '%';
            $filtro_especial[5]['com_agente.descripcion']['comparacion'] = 'AND';

            //$filtro_text['com_agente.descripcion'] = $_POST['agente'];
        }

        $in = array();
        if (!empty($_POST['inm_status_ubicacion'])) {
            $array = explode(",", $_POST['inm_status_ubicacion']);
            $in['llave'] = 'inm_status_ubicacion.descripcion';
            $in['values'] = $array;
        }

        $result = (new inm_ubicacion(link: $this->link))->filtro_and(filtro: $filtros, filtro_especial: $filtro_especial,
            filtro_rango: $filtro_rango, in: $in);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al obtener ubicacions', data: $result);
        }

        return $result;
    }

    final public function subir_documento(bool $header, bool $ws = false)
    {
        $inm_prospecto = (new inm_ubicacion(link: $this->link))->registro(registro_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_prospecto', data: $inm_prospecto,
                header: $header, ws: $ws);
        }

        $inm_conf_docs_prospecto = (new inm_conf_docs_ubicacion(link: $this->link))->filtro_and(
            columnas: ['doc_tipo_documento_id'],
            filtro: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto', data: $inm_conf_docs_prospecto,
                header: $header, ws: $ws);
        }

        $this->inputs = new stdClass();

        $filtro['inm_ubicacion.id'] = $this->registro_id;
        $inm_prospecto_id = (new inm_ubicacion_html(html: $this->html_base))->select_inm_ubicacion_id(
            cols: 12, con_registros: true, id_selected: $this->registro_id, link: $this->link, filtro: $filtro);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_ubicacion_id = $inm_prospecto_id;

        $doc_ids = array_map(function ($registro) {
            return $registro['doc_tipo_documento_id'];
        }, $inm_conf_docs_prospecto->registros);

        $doc_tipos_documentos = array();

        if (count($doc_ids) > 0) {
            $in = array();
            if (count($doc_ids) > 0) {
                $in['llave'] = 'doc_tipo_documento.id';
                $in['values'] = $doc_ids;
            }

            $r_doc_tipo_documento = (new doc_tipo_documento(link: $this->link))->filtro_and(in: $in);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al Obtener tipos de documento', data: $r_doc_tipo_documento,
                    header: $header, ws: $ws);
            }
            $doc_tipos_documentos = $r_doc_tipo_documento->registros;
        }

        $_doc_tipo_documento_id = -1;
        $filtro = array();
        if (isset($_GET['doc_tipo_documento_id'])) {
            $_doc_tipo_documento_id = $_GET['doc_tipo_documento_id'];
            $filtro['doc_tipo_documento.id'] = $_GET['doc_tipo_documento_id'];
        }

        $doc_tipo_documento_id = (new doc_tipo_documento_html(html: $this->html_base))->select_doc_tipo_documento_id(
            cols: 12, con_registros: true, id_selected: $_doc_tipo_documento_id, link: $this->link, filtro: $filtro,
            registros: $doc_tipos_documentos);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }
        $this->inputs->doc_tipo_documento_id = $doc_tipo_documento_id;

        $documento = $this->html->input_file(cols: 12, name: 'documento', row_upd: new stdClass(), value_vacio: false);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs', data: $documento, header: $header, ws: $ws);
        }

        $this->inputs->documento = $documento;

        $params = array();
        if (isset($_GET['pestana_general_actual'])) {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => $_GET['pestana_actual']);
        }
        $link_alta_doc = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_doc_ubicacion',
            params: $params);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar link', data: $link_alta_doc, header: $header, ws: $ws);
        }

        $this->link_inm_doc_ubicacion_alta_bd = $link_alta_doc;

        $retorno = 'documentos';
        if (isset($_GET['pestana_general_actual'])) {
            $retorno = 'proceso_ubicacion';
        }

        $btn_action_next = $this->html->hidden('btn_action_next', value: $retorno);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno', value: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno', value: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next', data: $btn_action_next, header: $header, ws: $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;
    }

    public function tipos_documentos(bool $header, bool $ws = false): array
    {
        $inm_conf_docs_ubicacion = (new _inm_ubicacion())->integra_inm_documentos(controler: $this);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar buttons', data: $inm_conf_docs_ubicacion,
                header: $header, ws: $ws);
        }

        $salida['draw'] = count($inm_conf_docs_ubicacion);
        $salida['recordsTotal'] = count($inm_conf_docs_ubicacion);
        $salida['recordsFiltered'] = count($inm_conf_docs_ubicacion);
        $salida['data'] = $inm_conf_docs_ubicacion;

        header('Content-Type: application/json');
        echo json_encode($salida);
        exit;
    }

    public function validacion_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $filtro_exi['inm_ubicacion.id'] = $this->registro_id;
        $filtro_exi['inm_status_ubicacion.id'] = 2;
        $existe = (new inm_bitacora_status_ubicacion(link: $this->link))->existe(filtro: $filtro_exi);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            $registro = array();
            $registro['inm_ubicacion_id'] = $this->registro_id;
            $registro['inm_status_ubicacion_id'] = 2;
            $registro['fecha_status'] = date('Y-m-d\TH:i:s');
            $r_inm_bitacora_status_ubicacion = (new inm_bitacora_status_ubicacion(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_ubicacion,
                    header: $header, ws: $ws);
            }
        }

        $filtro_doc['inm_ubicacion.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 34;
        $existe = (new inm_doc_ubicacion(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            if (isset($_FILES['rppc']) && trim($_FILES['rppc']['name']) !== '') {
                $_FILES['documento'] = $_FILES['rppc'];
                $registro = array();
                $registro['inm_ubicacion_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 34;
                $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_ubicacion,
                        header: $header, ws: $ws);
                }
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana2');
        $link_proceso_ubicacion = $this->obj_link->link_con_id(
            accion: 'proceso_ubicacion', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_ubicacion',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_ubicacion, header: $header, ws: $ws);
        }

        if ($header) {
            header('Location:' . $link_proceso_ubicacion);
            exit;
        }

        return $this->registro_id;
    }

    public function genera_contrato_individual(bool $header, bool $ws = false): array|string
    {
        if((int)$this->registro_id <= 0) {
            return $this->retorno_error(
                mensaje: 'Error registro_id es requerido para generar el documento Word',
                data: $this->registro_id,
                header: $header,
                ws: $ws
            );
        }

        $registro = (new inm_ubicacion(link: $this->link))->registro(registro_id: $this->registro_id);
        if(errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener el registro de inm_ubicacion', data: $registro,
                header: $header, ws: $ws);
        }

        $meses = ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre",
            "noviembre", "diciembre"];
        $mesActual = $meses[date('n') - 1];
        $diaActual = date('d');
        $anioActual = date('Y');

        $razon_social = $registro['inm_ubicacion_razon_social'];
        $ts = date('Ymd_His');

        // ──────────────────────────────────────────────────────────────────
        // Determinar si existe co-acreditado para elegir el tipo de machote
        // ──────────────────────────────────────────────────────────────────
        $registro_co_acred = (new inm_rel_co_acred_ubi(link: $this->link))->filtro_and(
            filtro: array('inm_ubicacion.id' => $this->registro_id));
        if(errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener co-acreditado', data: $registro_co_acred,
                header: $header, ws: $ws);
        }

        $tiene_co_acred = $registro_co_acred->n_registros > 0;
        if($tiene_co_acred) {
            $registro = array_merge($registro, $registro_co_acred->registros[0]);
        }

        // Acumulador de rutas: clave = nombre dentro del ZIP, valor = ruta en disco
        $archivos = [];

        $tiene_devolucion = isset($registro['inm_ubicacion_monto_devolucion'])
            && (float)$registro['inm_ubicacion_monto_devolucion'] > 0;

        if($tiene_co_acred) {
            // ──────────────────────────────────────────────────────────────────
            // CORRESIDENCIAL
            // ──────────────────────────────────────────────────────────────────
            $registro['fecha_texto'] = "$diaActual de $mesActual de $anioActual";

            // --- Contrato Corresidencial ---
            $file_plantilla = 'templates/CONTRATOS ARZEK/CORRESIDENCIAL/CONTRATO ARZEK CORRESIDENCIAL.docx';
            $ruta_plantilla = trim($this->path_base . $file_plantilla);
            $nombre_archivo = "CONTRATO ARZEK {$razon_social}_{$ts}.docx";
            $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

            $keys = ['inm_ubicacion_razon_social','inm_estado_civil_descripcion','inm_ubicacion_ubicacion_completa',
                'inm_ubicacion_domicilio_completo', 'inm_ubicacion_cel_com', 'inm_co_acreditado_celular',
                'inm_ubicacion_correo_com', 'inm_co_acreditado_correo','inm_co_acreditado_razon_social','fecha_texto'];
            $contrato_co = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                inm_ubicacion_id: $this->registro_id,
                keys: $keys,
                nombre_archivo: $nombre_archivo,
                reg_ubicacion: $registro,
                ruta_plantilla: $ruta_plantilla,
                ruta_salida: $ruta_salida,
                solo_generar: true
            );
            if(errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar contrato corresidencial', data: $contrato_co,
                    header: $header, ws: $ws);
            }
            $archivos['CONTRATO ARZEK.docx'] = $contrato_co;

            // --- Anexo A Corresidencial ---
            $registro['suma_adeudo'] = ($registro['inm_ubicacion_adeudo_agua'] ?? 0) +
                ($registro['inm_ubicacion_adeudo_predial'] ?? 0);
            $pesos    = floor($registro['suma_adeudo']);
            $centavos = round(($registro['suma_adeudo'] - $pesos) * 100);
            $formatter = new NumberFormatter("es", NumberFormatter::SPELLOUT);
            $texto = ucfirst($formatter->format($pesos));
            $registro['suma_adeudo_texto'] = sprintf("%s pesos %02d/100 M.N.", $texto, $centavos);
            $registro['fecha_texto'] = strtoupper("$diaActual de $mesActual de $anioActual");

            $file_plantilla = 'templates/CONTRATOS ARZEK/CORRESIDENCIAL/CLIENTE/ANEXO A.docx';
            $ruta_plantilla = trim($this->path_base . $file_plantilla);
            $nombre_archivo = "ANEXO A {$razon_social}_{$ts}.docx";
            $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

            $keys = ['inm_ubicacion_id','inm_ubicacion_razon_social', 'inm_ubicacion_rfc','inm_ubicacion_curp',
                'inm_ubicacion_ubicacion_completa', 'inm_ubicacion_folio_registro_publico',
                'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria', 'inm_ubicacion_nombre_notario',
                'inm_ubicacion_valor_adquisicion','inm_ubicacion_fecha_otorgamiento_credito','inm_ubicacion_numero_credito',
                'inm_ubicacion_cuenta_predial','inm_prototipo_descripcion','inm_ubicacion_adeudo_agua',
                'inm_ubicacion_adeudo_predial','suma_adeudo','suma_adeudo_texto','fecha_texto',
                'inm_co_acreditado_razon_social','inm_estado_civil_descripcion'];
            $anexo_a_co = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                inm_ubicacion_id: $this->registro_id,
                keys: $keys,
                nombre_archivo: $nombre_archivo,
                reg_ubicacion: $registro,
                ruta_plantilla: $ruta_plantilla,
                ruta_salida: $ruta_salida,
                solo_generar: true
            );
            if(errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar Anexo A corresidencial', data: $anexo_a_co,
                    header: $header, ws: $ws);
            }
            $archivos['ANEXO A.docx'] = $anexo_a_co;

            // --- Anexo B Corresidencial ---
            $pesos    = floor($registro['inm_ubicacion_adeudo_hipoteca']);
            $centavos = round(($registro['inm_ubicacion_adeudo_hipoteca'] - $pesos) * 100);
            $formatter = new NumberFormatter("es", NumberFormatter::SPELLOUT);
            $texto = ucfirst($formatter->format($pesos));
            $registro['adeudo_hipoteca_texto'] = sprintf("%s pesos %02d/100 M.N.", $texto, $centavos);
            $registro['fecha_texto'] = "$diaActual de $mesActual de $anioActual";

            $file_plantilla = 'templates/CONTRATOS ARZEK/CORRESIDENCIAL/CLIENTE/ANEXO B.docx';
            $ruta_plantilla = trim($this->path_base . $file_plantilla);
            $nombre_archivo = "ANEXO B {$razon_social}_{$ts}.docx";
            $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

            $keys = ['inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria',
                'inm_ubicacion_nombre_notario', 'inm_ubicacion_plaza_notaria','inm_ubicacion_fecha_otorgamiento_credito',
                'inm_ubicacion_numero_credito', 'inm_ubicacion_cuenta_predial', 'inm_ubicacion_cel_com',
                'inm_ubicacion_correo_com', 'inm_ubicacion_domicilio_completo','inm_ubicacion_adeudo_hipoteca',
                'adeudo_hipoteca_texto', 'fecha_texto','inm_co_acreditado_celular', 'inm_co_acreditado_correo',
                'inm_co_acreditado_razon_social','inm_estado_civil_descripcion'];
            $anexo_b_co = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                inm_ubicacion_id: $this->registro_id,
                keys: $keys,
                nombre_archivo: $nombre_archivo,
                reg_ubicacion: $registro,
                ruta_plantilla: $ruta_plantilla,
                ruta_salida: $ruta_salida,
                solo_generar: true
            );
            if(errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar Anexo B corresidencial', data: $anexo_b_co,
                    header: $header, ws: $ws);
            }
            $archivos['ANEXO B.docx'] = $anexo_b_co;

            // --- Anexo C Corresidencial (con o sin devolución según corresponda) ---
            $registro['fecha_texto']  = strtoupper("$diaActual de $mesActual de $anioActual");
            $registro['fecha_actual'] = "$diaActual de $mesActual de $anioActual";

            if($tiene_devolucion) {
                $pesos    = floor($registro['inm_ubicacion_monto_devolucion']);
                $centavos = round(($registro['inm_ubicacion_monto_devolucion'] - $pesos) * 100);
                $formatter = new NumberFormatter("es", NumberFormatter::SPELLOUT);
                $texto = ucfirst($formatter->format($pesos));
                $registro['monto_devolucion_texto'] = sprintf("%s pesos %02d/100 M.N.", $texto, $centavos);

                $file_plantilla = 'templates/CONTRATOS ARZEK/CORRESIDENCIAL/CLIENTE/ANEXO C.docx';
                $ruta_plantilla = trim($this->path_base . $file_plantilla);
                $nombre_archivo = "ANEXO C {$razon_social}_{$ts}.docx";
                $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

                $keys = ['inm_ubicacion_id', 'inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                    'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria',
                    'inm_ubicacion_nombre_notario', 'inm_ubicacion_cuenta_predial', 'fecha_texto', 'fecha_actual',
                    'inm_ubicacion_monto_devolucion', 'monto_devolucion_texto', 'bn_cuenta_cuenta', 'bn_sucursal_descripcion',
                    'inm_transferencia_transferencia','inm_co_acreditado_razon_social','inm_estado_civil_descripcion'];
                $anexo_c_co = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                    inm_ubicacion_id: $this->registro_id,
                    keys: $keys,
                    nombre_archivo: $nombre_archivo,
                    reg_ubicacion: $registro,
                    ruta_plantilla: $ruta_plantilla,
                    ruta_salida: $ruta_salida,
                    solo_generar: true
                );
                if(errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al generar Anexo C corresidencial', data: $anexo_c_co,
                        header: $header, ws: $ws);
                }
                $archivos['ANEXO C.docx'] = $anexo_c_co;
            } else {
                $file_plantilla = 'templates/CONTRATOS ARZEK/CORRESIDENCIAL/CLIENTE/ANEXO C SIN DEVOLUCION.docx';
                $ruta_plantilla = trim($this->path_base . $file_plantilla);
                $nombre_archivo = "ANEXO C SIN DEVOLUCION {$razon_social}_{$ts}.docx";
                $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

                $keys = ['inm_ubicacion_id', 'inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                    'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria',
                    'inm_ubicacion_nombre_notario', 'inm_ubicacion_cuenta_predial', 'fecha_texto',
                    'inm_co_acreditado_razon_social','inm_estado_civil_descripcion'];
                $anexo_c_sd_co = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                    inm_ubicacion_id: $this->registro_id,
                    keys: $keys,
                    nombre_archivo: $nombre_archivo,
                    reg_ubicacion: $registro,
                    ruta_plantilla: $ruta_plantilla,
                    ruta_salida: $ruta_salida,
                    solo_generar: true
                );
                if(errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al generar Anexo C Sin Devolución corresidencial',
                        data: $anexo_c_sd_co, header: $header, ws: $ws);
                }
                $archivos['ANEXO C SIN DEVOLUCION.docx'] = $anexo_c_sd_co;
            }
        } else {
            // ──────────────────────────────────────────────────────────────────
            // INDIVIDUAL
            // ──────────────────────────────────────────────────────────────────
            $registro['fecha_texto'] = "$diaActual de $mesActual de $anioActual";

            // --- Contrato Individual ---
            $file_plantilla = 'templates/CONTRATOS ARZEK/INDIVIDUAL/CONTRATO ARZEK INDIVIDUAL.docx';
            $ruta_plantilla = trim($this->path_base . $file_plantilla);
            $nombre_archivo = "CONTRATO ARZEK {$razon_social}_{$ts}.docx";
            $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

            $keys = ['inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa', 'inm_ubicacion_cel_com',
                'inm_ubicacion_correo_com', 'fecha_texto'];
            $contrato = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                inm_ubicacion_id: $this->registro_id,
                keys: $keys,
                nombre_archivo: $nombre_archivo,
                reg_ubicacion: $registro,
                ruta_plantilla: $ruta_plantilla,
                ruta_salida: $ruta_salida,
                solo_generar: true
            );
            if(errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar contrato individual', data: $contrato,
                    header: $header, ws: $ws);
            }
            $archivos['CONTRATO ARZEK.docx'] = $contrato;

            // --- Anexo A Individual ---
            $registro['suma_adeudo'] = ($registro['inm_ubicacion_adeudo_agua'] ?? 0) +
                ($registro['inm_ubicacion_adeudo_predial'] ?? 0);
            $pesos    = floor($registro['suma_adeudo']);
            $centavos = round(($registro['suma_adeudo'] - $pesos) * 100);
            $formatter = new NumberFormatter("es", NumberFormatter::SPELLOUT);
            $texto = ucfirst($formatter->format($pesos));
            $registro['suma_adeudo_texto'] = sprintf("%s pesos %02d/100 M.N.", $texto, $centavos);
            $registro['fecha_texto'] = strtoupper("$diaActual de $mesActual de $anioActual");

            $file_plantilla = 'templates/CONTRATOS ARZEK/INDIVIDUAL/CLIENTE/ANEXO A.docx';
            $ruta_plantilla = trim($this->path_base . $file_plantilla);
            $nombre_archivo = "ANEXO A {$razon_social}_{$ts}.docx";
            $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

            $keys = ['inm_ubicacion_id','inm_ubicacion_razon_social', 'inm_ubicacion_rfc','inm_ubicacion_curp',
                'inm_ubicacion_ubicacion_completa', 'inm_ubicacion_folio_registro_publico',
                'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria', 'inm_ubicacion_nombre_notario',
                'inm_ubicacion_valor_adquisicion','inm_ubicacion_fecha_otorgamiento_credito','inm_ubicacion_numero_credito',
                'inm_ubicacion_cuenta_predial','inm_prototipo_descripcion','inm_ubicacion_adeudo_agua',
                'inm_ubicacion_adeudo_predial','suma_adeudo','suma_adeudo_texto','fecha_texto'];
            $anexo_a_ind = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                inm_ubicacion_id: $this->registro_id,
                keys: $keys,
                nombre_archivo: $nombre_archivo,
                reg_ubicacion: $registro,
                ruta_plantilla: $ruta_plantilla,
                ruta_salida: $ruta_salida,
                solo_generar: true
            );
            if(errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar Anexo A individual', data: $anexo_a_ind,
                    header: $header, ws: $ws);
            }
            $archivos['ANEXO A.docx'] = $anexo_a_ind;

            // --- Anexo B Individual ---
            $pesos    = floor($registro['inm_ubicacion_adeudo_hipoteca']);
            $centavos = round(($registro['inm_ubicacion_adeudo_hipoteca'] - $pesos) * 100);
            $formatter = new NumberFormatter("es", NumberFormatter::SPELLOUT);
            $texto = ucfirst($formatter->format($pesos));
            $registro['adeudo_hipoteca_texto'] = sprintf("%s pesos %02d/100 M.N.", $texto, $centavos);
            $registro['fecha_texto'] = "$diaActual de $mesActual de $anioActual";

            $file_plantilla = 'templates/CONTRATOS ARZEK/INDIVIDUAL/CLIENTE/ANEXO B.docx';
            $ruta_plantilla = trim($this->path_base . $file_plantilla);
            $nombre_archivo = "ANEXO B {$razon_social}_{$ts}.docx";
            $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

            $keys = ['inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria',
                'inm_ubicacion_nombre_notario', 'inm_ubicacion_plaza_notaria','inm_ubicacion_fecha_otorgamiento_credito',
                'inm_ubicacion_numero_credito', 'inm_ubicacion_cuenta_predial', 'inm_ubicacion_cel_com',
                'inm_ubicacion_correo_com', 'inm_ubicacion_domicilio_completo','inm_ubicacion_adeudo_hipoteca',
                'adeudo_hipoteca_texto', 'fecha_texto'];
            $anexo_b_ind = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                inm_ubicacion_id: $this->registro_id,
                keys: $keys,
                nombre_archivo: $nombre_archivo,
                reg_ubicacion: $registro,
                ruta_plantilla: $ruta_plantilla,
                ruta_salida: $ruta_salida,
                solo_generar: true
            );
            if(errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar Anexo B individual', data: $anexo_b_ind,
                    header: $header, ws: $ws);
            }
            $archivos['ANEXO B.docx'] = $anexo_b_ind;

            // --- Anexo C Individual (con o sin devolución según corresponda) ---
            $registro['fecha_texto']  = strtoupper("$diaActual de $mesActual de $anioActual");
            $registro['fecha_actual'] = "$diaActual de $mesActual de $anioActual";

            if($tiene_devolucion) {
                $pesos    = floor($registro['inm_ubicacion_monto_devolucion']);
                $centavos = round(($registro['inm_ubicacion_monto_devolucion'] - $pesos) * 100);
                $formatter = new NumberFormatter("es", NumberFormatter::SPELLOUT);
                $texto = ucfirst($formatter->format($pesos));
                $registro['monto_devolucion_texto'] = sprintf("%s pesos %02d/100 M.N.", $texto, $centavos);

                $file_plantilla = 'templates/CONTRATOS ARZEK/INDIVIDUAL/CLIENTE/ANEXO C.docx';
                $ruta_plantilla = trim($this->path_base . $file_plantilla);
                $nombre_archivo = "ANEXO C {$razon_social}_{$ts}.docx";
                $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

                $keys = ['inm_ubicacion_id', 'inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                    'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria',
                    'inm_ubicacion_nombre_notario', 'inm_ubicacion_cuenta_predial', 'fecha_texto', 'fecha_actual',
                    'inm_ubicacion_monto_devolucion', 'monto_devolucion_texto', 'bn_cuenta_cuenta', 'bn_sucursal_descripcion',
                    'inm_transferencia_transferencia'];
                $anexo_c_ind = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                    inm_ubicacion_id: $this->registro_id,
                    keys: $keys,
                    nombre_archivo: $nombre_archivo,
                    reg_ubicacion: $registro,
                    ruta_plantilla: $ruta_plantilla,
                    ruta_salida: $ruta_salida,
                    solo_generar: true
                );
                if(errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al generar Anexo C individual', data: $anexo_c_ind,
                        header: $header, ws: $ws);
                }
                $archivos['ANEXO C.docx'] = $anexo_c_ind;
            } else {
                $file_plantilla = 'templates/CONTRATOS ARZEK/INDIVIDUAL/CLIENTE/ANEXO C SIN DEVOLUCION.docx';
                $ruta_plantilla = trim($this->path_base . $file_plantilla);
                $nombre_archivo = "ANEXO C SIN DEVOLUCION {$razon_social}_{$ts}.docx";
                $ruta_salida    = trim($this->path_base . 'archivos/temporales/' . $nombre_archivo);

                $keys = ['inm_ubicacion_id', 'inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                    'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria',
                    'inm_ubicacion_nombre_notario', 'inm_ubicacion_cuenta_predial', 'fecha_texto'];
                $anexo_c_sd_ind = (new inm_ubicacion(link: $this->link))->descarga_contrato(
                    inm_ubicacion_id: $this->registro_id,
                    keys: $keys,
                    nombre_archivo: $nombre_archivo,
                    reg_ubicacion: $registro,
                    ruta_plantilla: $ruta_plantilla,
                    ruta_salida: $ruta_salida,
                    solo_generar: true
                );
                if(errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al generar Anexo C Sin Devolución individual',
                        data: $anexo_c_sd_ind, header: $header, ws: $ws);
                }
                $archivos['ANEXO C SIN DEVOLUCION.docx'] = $anexo_c_sd_ind;
            }
        }

        // ──────────────────────────────────────────────────────────────────
        // Empaquetado en ZIP
        // ──────────────────────────────────────────────────────────────────
        $tipo_zip   = $tiene_co_acred ? 'corresidencial' : 'individual';
        $zip_nombre = "CONTRATO {$razon_social} ({$tipo_zip}).zip";
        $zip_ruta   = trim($this->path_base . 'archivos/temporales/' . $zip_nombre);

        $zip = new \ZipArchive();
        if($zip->open($zip_ruta, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return $this->retorno_error(
                mensaje: 'Error al crear el archivo ZIP en: ' . $zip_ruta,
                data: $zip_ruta, header: $header, ws: $ws);
        }

        foreach($archivos as $nombre_interno => $ruta_archivo) {
            $zip->addFile($ruta_archivo,  $nombre_interno);
        }

        $zip->close();

        // Descargar el ZIP al cliente
        header('Content-Description: File Transfer');
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zip_nombre . '"');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($zip_ruta));
        ob_clean();
        flush();
        readfile($zip_ruta);

        // Limpieza de archivos temporales
        @unlink($zip_ruta);
        foreach($archivos as $ruta_archivo) {
            @unlink($ruta_archivo);
        }

        exit;
    }
}
