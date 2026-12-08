<?php
namespace gamboamartin\inmuebles\controllers;

use gamboamartin\comercial\models\com_agente;
use gamboamartin\direccion_postal\models\dp_pais;
use gamboamartin\errores\errores;
use gamboamartin\inmuebles\html\inm_co_acreditado_html;
use gamboamartin\inmuebles\html\inm_concepto_html;
use gamboamartin\inmuebles\html\inm_ubicacion_html;
use gamboamartin\inmuebles\models\inm_prospecto;
use gamboamartin\inmuebles\models\inm_prospecto_ubicacion;
use gamboamartin\inmuebles\models\inm_ubicacion;
use stdClass;

class _ubicacion{

    private errores  $error;

    public function __construct(){
        $this->error = new errores();
    }

    private function aplica_seccion_co_acreditado(array $inm_ubicacion): bool
    {
        $aplica_seccion_co_acreditado = true;

        if((int)$inm_ubicacion['inm_tipo_credito_muestra_conyuge']=== 'activo') {
            $aplica_seccion_co_acreditado = false;
        }
        return $aplica_seccion_co_acreditado;
    }

    /**
     * Ejecuta los elementos base de una actualizacion view front
     * @param controlador_inm_ubicacion $controler Controlador en ejecucion
     * @return array|stdClass
     * @version 2.155.1
     */
    final public function base_upd(controlador_inm_ubicacion $controler): array|stdClass
    {
        if($controler->registro_id<=0){
            return $this->error->error(mensaje: 'Error registro_id debe ser mayor a 0', data: $controler->registro_id);
        }

        $r_modifica = $controler->init_modifica();
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al generar salida de template',data:  $r_modifica);
        }

        $data_row = $controler->modelo->registro(registro_id: $controler->registro_id,retorno_obj: true);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener registro',data:  $data_row);
        }

        $data = new stdClass();
        $data->r_modifica = $r_modifica;
        $data->data_row = $data_row;
        return $data;
    }

    /**
     * Obtiene los datos de una vista para acciones de ubicacion
     * @param controlador_inm_ubicacion $controler Controlador en ejecucion
     * @param array $disableds Agrega el attr disabled al campo seleccionado
     * @return array|stdClass
     * @version 2.145.0
     */
    private function base_view_accion(controlador_inm_ubicacion $controler, array $disableds): array|stdClass
    {
        if($controler->registro_id<=0){
            return $this->error->error(mensaje: 'Error registro_id debe ser mayor a 0', data: $controler->registro_id);
        }

        $data_front = $this->base_upd(controler: $controler);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener datos',data:  $data_front);
        }

        $keys_selects = $this->keys_selects_view(controler: $controler,data_row:  $data_front->data_row,
            disableds: $disableds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener keys_selects', data:  $keys_selects);
        }

        $datas = new stdClass();
        $datas->r_modifica = $data_front->r_modifica;
        $datas->data_row = $data_front->data_row;
        $datas->keys_selects = $keys_selects;
        return $datas;
    }

    /**
     * Genera los datos necesarios para una vista de ubicacion
     * @param controlador_inm_ubicacion $controler Controlador en proceso
     * @param array $disableds Anexa attr disabled
     * @param string $funcion Funcion de retorno
     * @return array|stdClass
     */
    final public function base_view_accion_data(controlador_inm_ubicacion $controler, array $disableds,
                                                string $funcion): array|stdClass
    {
        if($controler->registro_id<=0){
            return $this->error->error(mensaje: 'Error registro_id debe ser mayor a 0', data: $controler->registro_id);
        }
        $funcion = trim($funcion);
        if($funcion === ''){
            return $this->error->error(mensaje: 'Error funcion esta vacio',data:  $funcion);
        }
        if(is_array($controler->inputs)){
            return $this->error->error(mensaje: 'Error $controler->inputs no esta inicializado',
                data: $controler->inputs);
        }

        $base_html = $this->base_view_accion(controler: $controler,disableds: $disableds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener base_html', data:  $base_html);
        }

        $base = $controler->base_upd(keys_selects: $base_html->keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar base',data:  $base);
        }

        $html = new inm_ubicacion_html(html: $controler->html_base);

        $inputs = $html->inputs_base_ubicacion(controler: $controler,funcion: $funcion);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar inputs',data:  $inputs);
        }


        $data = new stdClass();
        $data->base_html = $base_html;
        $data->base = $base;
        $data->inputs = $inputs;

        return $data;
    }

    /**
     * Obtiene los identificadores preferidos de una ubicacion
     * @param inm_ubicacion $modelo_preferido Modelo de tipo ubicacion
     * @return array|stdClass
     * @version 2.134.1
     *
     */
    private function ids_pref_dp(inm_ubicacion $modelo_preferido): array|stdClass
    {

        $entidades = $this->entidades_dp();
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener entidades',data:  $entidades);
        }
        $data = $this->integra_ids_preferidos(data: new stdClass(),entidades:  $entidades,
            modelo_preferido:  $modelo_preferido);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener id',data:  $data);
        }

        return $data;
    }

    private function data_co_acreditado(controlador_inm_ubicacion $controler, int $n_apartado, string $tag_header,
                                        stdClass $row_upd = new stdClass()): array|stdClass
    {

        $header_apartado = $this->header_apartado(html_entidad: $controler->html_entidad,n_apartado:  $n_apartado,
            tag_header: $tag_header);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al generar header',data:  $header_apartado);
        }

        $param = $this->param_header(n_apartado: $n_apartado);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al generar parametros',data:  $param);
        }

        $key_header = $param->key_header;
        $controler->header_frontend->$key_header = $header_apartado;

        $inm_co_acreditado_inputs = (new inm_co_acreditado_html(html: $controler->html_base))->inputs(
            entidad: 'inm_co_acreditado', integra_prefijo: true, row_upd: $row_upd);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al generar inputs',data:  $inm_co_acreditado_inputs);
        }

        $controler->inputs->inm_co_acreditado = $inm_co_acreditado_inputs;
        return $controler->inputs;
    }

    /**
     * Obtiene los datos para maquetacion de selects
     * @param inm_ubicacion $modelo_preferido Modelo para obtener defaults
     * @return array|stdClass
     * @version 2.134.0
     */
    PUBLIC function data_row_alta(inm_ubicacion $modelo_preferido): array|stdClass
    {
        $data_row = $this->ids_pref_dp(modelo_preferido: $modelo_preferido);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener ids', data:  $data_row);
        }
        $inm_tipo_ubicacion_id = $modelo_preferido->id_preferido_detalle(entidad_preferida: 'inm_tipo_ubicacion');
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener inm_tipo_ubicacion_id', data:  $inm_tipo_ubicacion_id);
        }
        $data_row->inm_tipo_ubicacion_id = $inm_tipo_ubicacion_id;

        $inm_tipo_credito_id = $modelo_preferido->id_preferido_detalle(entidad_preferida: 'inm_tipo_credito');
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener inm_tipo_credito_id', data:  $inm_tipo_credito_id);
        }
        $data_row->inm_tipo_credito_id = $inm_tipo_credito_id;

        $inm_tipo_vivienda_id = $modelo_preferido->id_preferido_detalle(entidad_preferida: 'inm_tipo_vivienda');
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener inm_tipo_vivienda_id', data:  $inm_tipo_vivienda_id);
        }
        $data_row->inm_tipo_vivienda_id = $inm_tipo_vivienda_id;

        $org_sucursal_id = $modelo_preferido->id_preferido_detalle(entidad_preferida: 'org_sucursal');
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener org_sucursal_id', data:  $org_sucursal_id);
        }
        $data_row->org_sucursal_id = $org_sucursal_id;
        
        $inm_tipo_compra_id = $modelo_preferido->id_preferido_detalle(entidad_preferida: 'inm_tipo_compra');
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener inm_tipo_compra_id', data:  $inm_tipo_compra_id);
        }
        $data_row->inm_tipo_compra_id = $inm_tipo_compra_id;

        return $data_row;
    }

    /**
     * Obtiene las entidades de tipo direccion postal
     * @return string[]
     * @version 2.130.0
     */
    private function entidades_dp(): array
    {
        return array('dp_pais','dp_estado','dp_municipio','dp_cp','dp_colonia_postal','com_agente',
            'inm_estado_vivienda','inm_prototipo','inm_complemento');
    }

    final public function frontend_co_acreditado(controlador_inm_ubicacion $controler, stdClass $row_upd = new stdClass()){
        $aplica_seccion_co_acreditado = $this->aplica_seccion_co_acreditado(inm_ubicacion: $controler->registro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar co_acreditado',data:  $aplica_seccion_co_acreditado);
        }
        $controler->aplica_seccion_co_acreditado = $aplica_seccion_co_acreditado;


        $headers = $this->get_headers(inm_ubicacion: $controler->registro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar headers',data:  $headers);
        }

        foreach ($headers as $n_apartado=>$tag_header){

            $inputs = $this->data_co_acreditado(controler: $controler,n_apartado:  $n_apartado,tag_header:  $tag_header,
                row_upd: $row_upd);

            if(errores::$error){
                return $this->error->error(mensaje: 'Error al generar inputs co acreditado',data:  $inputs);
            }
        }
        return $headers;
    }

    /**
     * Integra el id preferido a un data
     * @param stdClass $data Data previo cargado
     * @param string $entidad Entidad
     * @param inm_ubicacion|inm_prospecto|inm_prospecto_ubicacion $modelo_preferido modelo de ejecucion
     * @return array|stdClass
     * @version 2.127.0
     */
    private function get_id_preferido(
        stdClass $data, string $entidad, inm_ubicacion|inm_prospecto|inm_prospecto_ubicacion $modelo_preferido): array|stdClass
    {
        $entidad = trim($entidad);
        if($entidad === ''){
            return $this->error->error(mensaje: 'Error entidad esta vacia',data:  $entidad);
        }

        $key_id = $entidad.'_id';
        $id = $modelo_preferido->id_preferido_detalle(entidad_preferida: $entidad);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener id',data:  $id);
        }
        $data->$key_id = $id;

        return $data;
    }

    private function get_headers(array $inm_ubicacion){
        $headers = $this->headers_ubicacion();
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar headers',data:  $headers);
        }


        $aplica_seccion_co_acreditado = $this->aplica_seccion_co_acreditado(inm_ubicacion: $inm_ubicacion);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar co_acreditado',data:  $headers);
        }

        if($aplica_seccion_co_acreditado) {
            $headers = $this->header_co_acreditado(headers: $headers);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al generar header',data:  $headers);
            }
        }
        return $headers;
    }

    private function header_apartado(inm_ubicacion_html $html_entidad, int $n_apartado, string $tag_header){
        $param = $this->param_header(n_apartado: $n_apartado);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al generar parametros',data:  $param);
        }

        $header_apartado = $html_entidad->header_collapsible(id_css_button: $param->id_css_button,
            style_button: 'primary', tag_button: 'Ver/Ocultar',tag_header:  $tag_header);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al generar header',data:  $header_apartado);
        }
        return $header_apartado;
    }

    final public function headers_front(controlador_inm_ubicacion $controlador): array
    {
        $headers = $this->headers_ubicacion();
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al generar headers',data:  $headers);
        }

        $headers = (new \gamboamartin\inmuebles\html\_base(html: $controlador->html_base))->genera_headers(
            controler: $controlador,headers:  $headers, acciones_headers: $controlador->acciones_headers);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al generar headers',data:  $headers);
        }
        return $headers;
    }

    private function headers_ubicacion(): array
    {
        $headers = array();
        $headers['1'] = '1. IDENTIFICACIÓN';
        $headers['2'] = '2. VIVIENDA';
        $headers['3'] = '3. CREDITO';
        $headers['4'] = '4. DATOS PERSONALES';
        $headers['5'] = '5. ADEUDO';
        $headers['6'] = '6. CO ACREDITADO';
        $headers['7'] = '7. CO ACREDITADO LABORAL';
        $headers['8'] = '8. CONYUGE';
        $headers['9'] = '9. FISCAL';

        return $headers;
    }

    private function header_co_acreditado(array $headers): array
    {
        //$headers['7'] = '7. DATOS DE IDENTIFICACIÓN QUE SERÁN VALIDADOS (OBLIGATORIOS EN CRÉDITO CONYUGAL, FAMILIAR O CORRESIDENCIAL)';
        //$headers['8'] = '8. DATOS DE LA EMPRESA O PATRÓN CO ACREDITADO';
        return $headers;
    }

    /**
     * Inicializa los elementos para un alta
     * @param controlador_inm_ubicacion $controler Controlador en ejecucion
     * @param array $disableds Atributo disabled
     * @return array
     */
    final public function init_alta(controlador_inm_ubicacion $controler, array $disableds): array
    {

        $modelo_preferido = new inm_ubicacion(link: $controler->link);


        $data_row = $this->data_row_alta(modelo_preferido: $modelo_preferido);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener ids', data:  $data_row);
        }

        if($data_row->dp_pais_id === -1){
            $filtro_pais_default['dp_pais.descripcion'] = 'Mexico';
            $dp_pais = (new dp_pais(link: $controler->link))->filtro_and(filtro: $filtro_pais_default);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al obtener datos de filtro default', data:  $data_row);
            }

            if($dp_pais->n_registros > 0){
                $data_row->dp_pais_id = $dp_pais->registros[0]['dp_pais_id'];
            }
        }

        $keys_selects = $this->keys_selects_base(controler: $controler,data_row:  $data_row, disableds: $disableds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener keys_selects', data:  $keys_selects);
        }

        $inm_ubicacion_id_ultimo = $controler->modelo->ultimo_registro_id();
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener inm_ubicacion_id_ultimo',
                data:  $inm_ubicacion_id_ultimo);
        }

        $codigo = $inm_ubicacion_id_ultimo+1;

        $controler->row_upd->costo_directo = 0;
        $controler->row_upd->codigo = $codigo;
        return $keys_selects;
    }

    /**
     * Integra los inputs de costeo
     * @param controlador_inm_ubicacion $controler Controlador en ejecucion
     * @return array|stdClass
     * @version 2.176.1
     */
    final public function inputs_costo(controlador_inm_ubicacion $controler): array|stdClass
    {
        if(is_array($controler->inputs)){
            return $this->error->error(mensaje: 'Error $controler->inputs no esta inicializado',
                data:  $controler->inputs);
        }
        $inm_concepto_id = (new inm_concepto_html(html: $controler->html_base))->select_inm_concepto_id(
            cols: 12,con_registros: true, id_selected: -1,link:  $controler->link);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar inm_concepto_id',data:  $inm_concepto_id);
        }

        $controler->inputs->inm_concepto_id = $inm_concepto_id;

        $referencia = (new inm_concepto_html(html: $controler->html_base))->input_text_required(cols: 12,disabled: false,
            name: 'referencia',place_holder: 'Referencia',row_upd: new stdClass(),value_vacio: false);

        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar referencia',data:  $referencia);
        }

        $controler->inputs->referencia = $referencia;

        $fecha = (new inm_concepto_html(html: $controler->html_base))->input_fecha(cols: 12,row_upd: new stdClass(),
            value_vacio: false, value: date('Y-m-d'));

        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar fecha',data:  $fecha);
        }

        $controler->inputs->fecha = $fecha;


        $monto = (new inm_concepto_html(html: $controler->html_base))->input_monto(cols: 12,row_upd: new stdClass(),
            value_vacio: false);

        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar monto',data:  $monto);
        }

        $controler->inputs->monto = $monto;


        $inm_costo_descripcion = (new inm_concepto_html(html: $controler->html_base))->input_descripcion(
            cols: 12,row_upd: new stdClass(),value_vacio: false);

        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar inm_costo_descripcion',
                data:  $inm_costo_descripcion);
        }

        $controler->inputs->inm_costo_descripcion = $inm_costo_descripcion;

        return $controler->inputs;
    }

    /**
     * Integra los ids preferidos de una entidad
     * @param stdClass $data datos previos cargados
     * @param array $entidades Entidades preferidas a integrar
     * @param inm_ubicacion|inm_prospecto|inm_prospecto_ubicacion $modelo_preferido Modelo de ejecucion
     * @return array|stdClass
     * @version 2.133.1
     */
    final public function integra_ids_preferidos(stdClass $data, array $entidades,
                                            inm_ubicacion|inm_prospecto|inm_prospecto_ubicacion $modelo_preferido): array|stdClass
    {
        foreach ($entidades as $entidad){
            $entidad = trim($entidad);
            if($entidad === ''){
                return $this->error->error(mensaje: 'Error entidad esta vacia',data:  $entidad);
            }

            $data = $this->get_id_preferido(data: $data,entidad:  $entidad,modelo_preferido:  $modelo_preferido);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al obtener id',data:  $data);
            }
        }
        return $data;
    }

    /**
     * Integra el key select de tipo de ubicacion
     * @param controlador_inm_ubicacion $controler Controlador en ejecucion
     * @param int $inm_tipo_ubicacion_id Tipo de ubicacion
     * @param array $keys_selects Keys previos cargados
     * @return array
     * @version 2.138.1
     */
    private function key_select_inm_tipo_ubicacion(controlador_inm_ubicacion $controler, int $inm_tipo_ubicacion_id,
                                                   array $keys_selects): array
    {

        $columns_ds = array('inm_tipo_ubicacion_descripcion');
        $keys_selects = $controler->key_select(cols:12, con_registros: true,filtro:  array(),
            key: 'inm_tipo_ubicacion_id', keys_selects: $keys_selects, id_selected: $inm_tipo_ubicacion_id,
            label: 'Tipo de Ubicacion', columns_ds: $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        return $keys_selects;
    }

    /**
     * Integra los selectores con elementos precargados de ids
     * @param controlador_inm_ubicacion $controler Controlador en ejecucion
     * @param stdClass $data_row Datos previos cargados de registro en proceso
     * @param array $disableds Entidades disabled
     * @return array
     * @version 2.135.0
     */
    private function keys_selects(controlador_inm_ubicacion $controler, stdClass $data_row, array $disableds): array
    {


        $entidades_dp = $this->entidades_dp();
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener entidades_dp',data:  $entidades_dp);
        }

        foreach ($entidades_dp as $entidad){
            $key_id = $entidad.'_id';
            if(!isset($data_row->$key_id)){
                $data_row->$key_id = -1;
            }
        }

        $columns_ds = array('dp_pais_descripcion');
        $keys_selects = $controler->key_select(cols:3, con_registros: true,filtro:  array(), key: 'dp_pais_id',
            keys_selects: array(), id_selected: $data_row->dp_pais_id, label: 'Pais', columns_ds : $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $filtro = array();
        $filtro['dp_pais.id'] = $data_row->dp_pais_id;

        $columns_ds = array('dp_estado_descripcion');

        $keys_selects = $controler->key_select(cols:3, con_registros: true,filtro:  $filtro, key: 'dp_estado_id',
            keys_selects: $keys_selects, id_selected: $data_row->dp_estado_id, label: 'Estado',
            columns_ds: $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $filtro = array();
        $filtro['dp_estado.id'] = $data_row->dp_estado_id;

        $columns_ds = array('dp_municipio_descripcion');

        $keys_selects = $controler->key_select(cols:3, con_registros: true,filtro:  $filtro, key: 'dp_municipio_id',
            keys_selects: $keys_selects, id_selected: $data_row->dp_municipio_id, label: 'Municipio',
            columns_ds: $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $columns_ds = array('dp_cp_descripcion');
        $filtro = array();
        $filtro['dp_municipio.id'] = $data_row->dp_municipio_id;

        $keys_selects = $controler->key_select(cols:3, con_registros: true,filtro:  $filtro, key: 'dp_cp_id',
            keys_selects: $keys_selects, id_selected:$data_row->dp_cp_id, label: 'CP', columns_ds: $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $columns_ds = array('dp_colonia_descripcion');
        $filtro = array();
        $filtro['dp_cp.id'] = $data_row->dp_cp_id;
        $keys_selects = $controler->key_select(cols:3, con_registros: true,filtro:  $filtro,
            key: 'dp_colonia_postal_id', keys_selects: $keys_selects, id_selected: $data_row->dp_colonia_postal_id,
            label: 'Colonia', columns_ds: $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $columns_ds = array();
        $columns_ds[] = 'org_sucursal_descripcion';
        $keys_selects = $controler->key_select(cols: 3, con_registros: true,filtro:  array(),
            key: 'org_sucursal_id', keys_selects: $keys_selects,
            id_selected: $data_row->org_sucursal_id, label: 'Empresa',
            columns_ds: $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $com_agente = (new com_agente($controler->link))->filtro_and(
            filtro: array('adm_usuario.id'=>$_SESSION['usuario_id']));
        if(errores::$error){
            $error = (new errores())->error(mensaje: 'Error al obtener adm_usuario ',data:  $com_agente);
            print_r($error);
            exit;
        }

        $filtro_agente = array();
        if($com_agente->n_registros > 0){
            $agente = $com_agente->registros[0];

            $tipos_agente = ['PREDETERMINADO','COMPRADOR', 'PROSPECTADOR', 'GERENTE PROSPECCION'];
            if (in_array($agente['com_tipo_agente_descripcion'], $tipos_agente, true)) {
                $filtro_agente['com_agente.id'] =  $controler->registro['com_agente_id'];
            }
        }

        $columns_ds = array('com_agente_descripcion');
        $in = array('llave'=>'com_tipo_agente.descripcion',
            'values'=>array('PREDETERMINADO','COMPRADOR', 'PROSPECTADOR', 'GERENTE PROSPECCION'));
        $keys_selects = $controler->key_select(cols: 3, con_registros: true,filtro: $filtro_agente,
            key: 'com_agente_id', keys_selects: $keys_selects, id_selected: $data_row->com_agente_id, label: 'Agente',
            columns_ds: $columns_ds, in: $in, required: false);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }


        $columns_ds = array('inm_tipo_compra_descripcion');
        $keys_selects = $controler->key_select(cols: 3, con_registros: true,filtro:  array(), key: 'inm_tipo_compra_id',
            keys_selects: $keys_selects, id_selected: $data_row->inm_tipo_compra_id, label: 'Tipo de Compra',
            columns_ds : $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects['inm_tipo_compra_id']->required = false;


        $columns_ds = array('inm_estado_vivienda_descripcion');
        $keys_selects = $controler->key_select(cols: 3, con_registros: true,filtro:  array(), key: 'inm_estado_vivienda_id',
            keys_selects: $keys_selects, id_selected: $data_row->inm_estado_vivienda_id, label: 'Estado Vivienda', columns_ds : $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects['inm_estado_vivienda_id']->required = false;
        
        $columns_ds = array('inm_tipo_vivienda_descripcion');
        $keys_selects = $controler->key_select(cols: 3, con_registros: true,filtro:  array(), key: 'inm_tipo_vivienda_id',
            keys_selects: $keys_selects, id_selected: $data_row->inm_tipo_vivienda_id, label: 'Tipo Vivienda',
            columns_ds : $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects['inm_tipo_vivienda_id']->required = false;

        $columns_ds = array('inm_prototipo_descripcion');
        $keys_selects = $controler->key_select(cols: 3, con_registros: true,filtro:  array(), key: 'inm_prototipo_id',
            keys_selects: $keys_selects, id_selected: $data_row->inm_prototipo_id, label: 'Prototipo', columns_ds : $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects['inm_prototipo_id']->required = false;

        $columns_ds = array('inm_complemento_descripcion');
        $keys_selects = $controler->key_select(cols: 3, con_registros: true,filtro:  array(), key: 'inm_complemento_id',
            keys_selects: $keys_selects, id_selected: $data_row->inm_complemento_id, label: 'Complemento',
            columns_ds : $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects['inm_complemento_id']->required = false;

        $columns_ds = array('inm_tipo_credito_descripcion');
        $keys_selects = $controler->key_select(cols: 2, con_registros: true,filtro:  array(),
            key: 'inm_tipo_credito_id', keys_selects: $keys_selects,
            id_selected: $data_row->inm_tipo_credito_id, label: 'Tipo Credito', columns_ds : $columns_ds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects['inm_tipo_credito_id']->required = false;

        foreach ($disableds as $campo_id){
            $keys_selects[$campo_id]->disabled = true;
        }

        return $keys_selects;
    }

    /**
     * Obtiene los parametros de selectores
     * @param controlador_inm_ubicacion $controler Controlador en ejecucion
     * @param stdClass $data_row Datos previos cargados
     * @param array $disableds Selectores para integrar disabled
     * @return array
     * @version 2.139.1
     */
    final public function keys_selects_base(controlador_inm_ubicacion $controler, stdClass $data_row,
                                            array $disableds): array
    {
        $keys_selects = $this->keys_selects(controler: $controler,data_row:  $data_row, disableds: $disableds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener keys_selects', data:  $keys_selects);
        }
        if(!isset($data_row->inm_tipo_ubicacion_id)){
            $data_row->inm_tipo_ubicacion_id = -1;
        }

        $keys_selects = $this->key_select_inm_tipo_ubicacion(controler: $controler,
            inm_tipo_ubicacion_id:  $data_row->inm_tipo_ubicacion_id,keys_selects:  $keys_selects);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener keys_selects', data:  $keys_selects);
        }
        return $keys_selects;
    }

    /**
     * Integra los parametros para la generacion de selectores de una ubicacion
     * @param controlador_inm_ubicacion $controler Controlador en ejecucion
     * @param stdClass $data_row Datos de ubicacion
     * @param array $disableds
     * @return array
     * @version 2.144.0
     */
    private function keys_selects_view(controlador_inm_ubicacion $controler, stdClass $data_row,
                                       array $disableds): array
    {
        $keys_selects = $this->keys_selects_base(controler: $controler,data_row:  $data_row, disableds: $disableds);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener keys_selects', data:  $keys_selects);
        }

        $html = new inm_ubicacion_html(html: $controler->html_base);

        $keys_selects = $html->keys_select_dom(keys_selects: $keys_selects);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al integrar keys_selects disabled',data:  $keys_selects);
        }

        return $keys_selects;
    }

    private function param_header(int $n_apartado): stdClass
    {
        $id_css_button = "collapse_a$n_apartado";
        $key_header = "apartado_$n_apartado";

        $data = new stdClass();

        $data->id_css_button = $id_css_button;
        $data->key_header = $key_header;

        return $data;
    }
}
