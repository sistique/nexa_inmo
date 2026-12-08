<?php
/**
 * @author Martin Gamboa Vazquez
 * @version 1.0.0
 * @created 2022-05-14
 * @final En proceso
 *
 */

namespace gamboamartin\inmuebles\controllers;

use base\controller\init;
use config\generales;
use gamboamartin\calculo\calculo;
use gamboamartin\comercial\models\com_agente;
use gamboamartin\comercial\models\com_direccion;
use gamboamartin\comercial\models\com_prospecto;
use gamboamartin\comercial\models\com_rel_agente;
use gamboamartin\comercial\models\com_tipo_prospecto;
use gamboamartin\compresor\compresor;
use gamboamartin\direccion_postal\models\dp_colonia;
use gamboamartin\direccion_postal\models\dp_colonia_postal;
use gamboamartin\direccion_postal\models\dp_cp;
use gamboamartin\direccion_postal\models\dp_estado;
use gamboamartin\direccion_postal\models\dp_municipio;
use gamboamartin\direccion_postal\models\dp_pais;
use gamboamartin\documento\models\doc_documento;
use gamboamartin\errores\errores;
use gamboamartin\inmuebles\html\inm_prospecto_ubicacion_html;
use gamboamartin\inmuebles\html\inm_status_prospecto_ubicacion_html;
use gamboamartin\inmuebles\models\_base_paquete;
use gamboamartin\inmuebles\models\_dropbox;
use gamboamartin\inmuebles\models\_email;
use gamboamartin\inmuebles\models\_inm_prospecto;
use gamboamartin\inmuebles\models\_upd_prospecto;
use gamboamartin\inmuebles\models\inm_beneficiario;
use gamboamartin\inmuebles\models\inm_complemento;
use gamboamartin\inmuebles\models\inm_conf_docs_prospecto;
use gamboamartin\inmuebles\models\_inm_prospecto_ubicacion;
use gamboamartin\inmuebles\models\inm_conf_docs_prospecto_ubicacion;
use gamboamartin\inmuebles\models\inm_doc_prospecto;
use gamboamartin\inmuebles\models\inm_doc_prospecto_ubicacion;
use gamboamartin\inmuebles\models\inm_doc_ubicacion;
use gamboamartin\inmuebles\models\inm_estado_vivienda;
use gamboamartin\inmuebles\models\inm_prospecto;
use gamboamartin\inmuebles\models\inm_prospecto_ubicacion;
use gamboamartin\inmuebles\models\inm_prototipo;
use gamboamartin\inmuebles\models\inm_rel_referencia_prospecto;
use gamboamartin\inmuebles\models\inm_rel_ubicacion_prospecto_ubicacion;
use gamboamartin\inmuebles\models\inm_status_prospecto_ubicacion;
use gamboamartin\inmuebles\models\inm_tipo_beneficiario;
use gamboamartin\inmuebles\models\inm_tipo_compra;
use gamboamartin\inmuebles\models\inm_tipo_credito;
use gamboamartin\inmuebles\models\inm_ubicacion;
use gamboamartin\plugins\exportador;
use gamboamartin\plugins\files;
use gamboamartin\plugins\Importador;
use gamboamartin\proceso\html\pr_etapa_proceso_html;
use gamboamartin\system\_importador\_importa;
use gamboamartin\system\_importador\_xls;
use gamboamartin\system\actions;
use gamboamartin\system\links_menu;
use gamboamartin\template\html;
use html\doc_tipo_documento_html;
use PDO;
use PhpOffice\PhpWord\TemplateProcessor;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader\PdfReader;
use setasign\Fpdi\PdfReader\PdfReaderException;
use stdClass;
use Throwable;
use Tomsgu\PdfMerger\Exception\FileNotFoundException;
use Tomsgu\PdfMerger\Exception\InvalidArgumentException;
use Tomsgu\PdfMerger\PdfCollection;
use Tomsgu\PdfMerger\PdfFile;
use Tomsgu\PdfMerger\PdfMerger;

class controlador_inm_prospecto_ubicacion extends _ctl_formato
{

    public stdClass $header_frontend;
    public inm_prospecto_ubicacion_html $html_entidad;

    public string $link_documento_bd ='';
    public string $link_exportar_xls ='';
    public string $link_alta_etapa = '';
    public array $etapas = array();
    public string $link_inm_doc_prospecto_alta_bd = '';
    public string $link_modifica_direccion = '';
    public string $link_agrupa_documentos = '';
    public string $link_verifica_documentos = '';
    public string $link_envia_documentos = '';

    public string $link_fotografia_bd = '';
    public string $link_alta_bitacora = '';

    public string $link_alta_integra_relacion_bd = '';
    public string $button_descarga_expediente = '';
    public string $button_descarga_fotos = '';
    public string $button_convierte_ubicacion = '';

    public array $inm_conf_docs_prospecto = array();

    public array $direcciones = array();
    public array $beneficiarios = array();
    public array $referencias = array();
    public array $relaciones = array();
    public array $acciones_headers = array();
    public array $fotos = array();
    public array $status_prospecto_ubicacion = array();

    public string $ruta_docs = '';
    public bool $es_agente = false;

    public bool $ver_descripcion = false;


    public function __construct(PDO $link, html $html = new \gamboamartin\template_1\html(),
                                stdClass $paths_conf = new stdClass())
    {
        $modelo = new inm_prospecto_ubicacion(link: $link);
        $html_ = new inm_prospecto_ubicacion_html(html: $html);
        $obj_link = new links_menu(link: $link, registro_id: $this->registro_id);

        $datatables = $this->init_datatable(link: $link);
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

        $this->acciones_headers = array();

        $init_links = $this->init_links();
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al inicializar links', data: $init_links);
            print_r($error);
            die('Error');
        }

        $link_exportar_xls = $this->obj_link->link_con_id(accion: 'exportar_xls',link: $this->link,
            registro_id:  $this->registro_id,seccion:  $this->tabla);
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al generar link', data: $link_exportar_xls);
            print_r($error);
            die('Error');
        }

        $this->link_exportar_xls = $link_exportar_xls;

        $this->modelo_doc_documento = new doc_documento(link: $link);
    }

    /**
     * Genera un formulario de alta
     * @param bool $header Muestra resultado en web
     * @param bool $ws Muestra resultado a nivel ws
     * @return array|string
     */
    public function alta(bool $header, bool $ws = false): array|string
    {
        $r_alta = $this->init_alta();
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al inicializar alta', data: $r_alta, header: $header, ws: $ws);
        }

        // Pre-pobla $keys_selects con id_selected desde sesión para restaurar selects tras error
        $keys_selects = $this->init_keys_selects_desde_proceso();

        $filtro_estado['dp_estado.descripcion'] = 'Jalisco';
        $r_dp_estado = (new dp_estado(link: $this->link))->filtro_and(filtro: $filtro_estado);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener estado', data: $r_dp_estado,
                header: $header, ws: $ws);
        }

        $this->registro['dp_estado_id'] = $r_dp_estado->registros[0]['dp_estado_id'];
        $this->registro['dp_pais_id'] = $r_dp_estado->registros[0]['dp_pais_id'];

        $keys_selects = (new \gamboamartin\inmuebles\controllers\_inm_prospecto_ubicacion())->keys_selects_dp(
            controlador: $this, keys_selects:  $keys_selects);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al insertar prospecto',data:  $keys_selects,
                header: $header, ws: $ws);
        }

        $filtro_agente['adm_usuario.id'] = $_SESSION['usuario_id'];
        $r_agente = (new com_agente(link: $this->link))->filtro_and(filtro: $filtro_agente);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al insertar prospecto',data:  $r_agente,
                header: $header, ws: $ws);
        }

        $filtro_agente_sel = array();
        $com_agente_id = -1;
        $con_registros = false;

        if($r_agente->n_registros > 0){
            $filtro_agente_sel['com_agente.id'] = $r_agente->registros[0]['com_agente_id'];
            $com_agente_id = $r_agente->registros[0]['com_agente_id'];

            $con_registros = true;
        }

        $keys_selects = $this->key_select(cols:4, con_registros: $con_registros,filtro: $filtro_agente_sel,
            key: 'com_agente_id', keys_selects:$keys_selects, id_selected: $com_agente_id, label: 'Agente');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }


        $filtro_sucursal_sel = array();
        $org_sucursal_id = -1;
        if($r_agente->n_registros > 0){
            $filtro_sucursal_sel['org_sucursal.id'] = $r_agente->registros[0]['org_sucursal_id'];
            $org_sucursal_id = $r_agente->registros[0]['org_sucursal_id'];
        }

        $keys_selects = $this->key_select(cols:4, con_registros: true,filtro: $filtro_sucursal_sel, key: 'org_sucursal_id',
            keys_selects:$keys_selects, id_selected: $org_sucursal_id, label: 'Empresa');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }


        $filtro_tipo['com_tipo_prospecto.descripcion'] = 'COMPRA VIVIENDA';
        $com_tipo_prospecto_reg = (new com_tipo_prospecto(link: $this->link))->filtro_and(filtro: $filtro_tipo);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $com_tipo_prospecto_id = -1;
        if($com_tipo_prospecto_reg->n_registros > 0){
            $com_tipo_prospecto_id = $com_tipo_prospecto_reg->registros[0]['com_tipo_prospecto_id'];
        }
        $keys_selects = $this->key_select(cols:4, con_registros: true,filtro: $filtro_tipo,
            key: 'com_tipo_prospecto_id', keys_selects:$keys_selects, id_selected: $com_tipo_prospecto_id,
            label: 'Tipo de prospecto');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'liga_red_social',
            keys_selects: $keys_selects, place_holder: 'Liga Red Social', required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }
        $keys_selects['liga_red_social']->disabled = true;

        $keys_selects = $this->key_select(cols: 12, con_registros: true, filtro: array(),
            key: 'com_medio_prospeccion_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Medio de Prospeccion');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }
        $extra_params_keys[] = 'com_medio_prospeccion_id';
        $extra_params_keys[] = 'com_medio_prospeccion_es_red_social';
        $keys_selects['com_medio_prospeccion_id']->extra_params_keys = $extra_params_keys;

        $keys_selects = $this->key_select(cols: 3, con_registros: true, filtro: array(),
            key: 'inm_estado_vivienda_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Estado Vivienda', columns_ds:  array('inm_estado_vivienda_descripcion'), required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $keys_selects = $this->key_select(cols: 3, con_registros: true, filtro: array(),
            key: 'inm_prototipo_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Prototipo',columns_ds: array('inm_prototipo_descripcion'),  required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $keys_selects = $this->key_select(cols: 2, con_registros: true, filtro: array(),
            key: 'inm_complemento_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Complemento', columns_ds: array('inm_complemento_descripcion'), required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $keys_selects = $this->key_select(cols: 2, con_registros: true, filtro: array(),
            key: 'inm_tipo_credito_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Tipo Credito', columns_ds: array('inm_tipo_credito_descripcion'), required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'metros_terreno',
            keys_selects: $keys_selects, place_holder: 'Metros Terreno', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'metros_construccion',
            keys_selects: $keys_selects, place_holder: 'Metros Construccion', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }


        $inputs = $this->inputs(keys_selects: $keys_selects);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs', data: $inputs, header: $header, ws: $ws);
        }

        $fecha_otorgamiento_credito = $this->html->input_fecha(cols: 2, row_upd: $this->row_upd, value_vacio: false,
            name: 'fecha_otorgamiento_credito', place_holder: 'Fecha Credito',
            required: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $fecha_otorgamiento_credito, header: $header,
                ws: $ws);
        }

        $this->inputs->fecha_otorgamiento_credito = $fecha_otorgamiento_credito;

        return $r_alta;
    }

    private function id_selected_agente(PDO $link): int|array
    {
        $com_agentes = (new com_agente(link: $link))->com_agentes_session();
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs', data: $com_agentes, header: false, ws: false);
        }
        $id_selected = -1;
        if(count($com_agentes) > 0){
            $id_selected = (int)$com_agentes[0]['com_agente_id'];
        }
        return $id_selected;
    }


    /**
     * Inicializa los campos view para frontend
     * @return array
     * @version 2.250.2
     */
    protected function campos_view(): array
    {
        $keys = new stdClass();
        $keys->textareas = array('direccion_empresa');
        $keys->inputs = array('nombre', 'apellido_paterno', 'apellido_materno', 'telefono', 'correo_com', 'razon_social',
            'lada_com', 'numero_com', 'cel_com', 'descuento_pension_alimenticia_dh', 'descuento_pension_alimenticia_fc',
            'monto_credito_solicitado_dh', 'monto_ahorro_voluntario', 'nombre_empresa_patron', 'nrp_nep', 'lada_nep',
            'numero_nep', 'extension_nep', 'nss', 'curp', 'rfc', 'numero_exterior', 'numero_interior', 'observaciones',
            'fecha_nacimiento', 'sub_cuenta', 'monto_final', 'descuento', 'puntos', 'telefono_casa', 'correo_empresa',
            'correo_mi_cuenta_infonavit', 'password_mi_cuenta_infonavit', 'nss_extra', 'liga_red_social', 'area_empresa',
            'texto_exterior', 'texto_interior', 'documentos', 'receptor', 'asunto', 'mensaje','manzana','lote',
            'cuenta_predial', 'adeudo_hipoteca', 'monto_credito','adeudo_predial', 'cuenta_agua', 'adeudo_agua',
            'adeudo_luz','monto_devolucion', 'nivel','recamaras','metros_terreno', 'metros_construccion','cp','colonia',
            'calle','correo_mi_cuenta_infonavit','password_mi_cuenta_infonavit','numero_credito','entre_calle_1',
            'entre_calle_2','entrada','supermanzana','edificio','condominio','numero_notaria','nombre_notario',
            'plaza_notaria','numero_escritura','libro','volumen','calle_domicilio','numero_exterior_domicilio',
            'numero_interior_domicilio','etapa','mensualidad','cuenta_luz', 'calle_fiscal','numero_exterior_fiscal',
            'numero_interior_fiscal','folio_registro_publico','url','estimacion_avaluo', 'baños', 'estacionamientos',
            'longitud', 'latitud','unidad_privativa');

        $keys->selects = array();

        $init_data = array();
        $init_data['com_agente'] = "gamboamartin\\comercial";
        $init_data['com_tipo_prospecto'] = "gamboamartin\\comercial";
        $init_data['com_medio_prospeccion'] = "gamboamartin\\comercial";
        $init_data['com_prospecto'] = "gamboamartin\\comercial";

        $init_data['inm_institucion_hipotecaria'] = "gamboamartin\\inmuebles";
        $init_data['inm_producto_infonavit'] = "gamboamartin\\inmuebles";
        $init_data['com_tipo_direccion'] = "gamboamartin\\comercial";
        $init_data['inm_prototipo'] = "gamboamartin\\inmuebles";
        $init_data['inm_complemento'] = "gamboamartin\\inmuebles";
        $init_data['inm_estado_vivienda'] = "gamboamartin\\inmuebles";
        $init_data['dp_pais'] = "gamboamartin\\direccion_postal";
        $init_data['dp_estado'] = "gamboamartin\\direccion_postal";
        $init_data['dp_municipio'] = "gamboamartin\\direccion_postal";
        $init_data['inm_tipo_credito'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_vivienda'] = "gamboamartin\\inmuebles";
        $init_data['org_sucursal'] = "gamboamartin\\organigrama";
        $init_data['inm_tipo_compra'] = "gamboamartin\\inmuebles";
        $init_data['inm_estado_civil'] = "gamboamartin\\inmuebles";

        $init_data = (new _base_paquete())->init_data_domicilio(init_data: $init_data);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al inicializar campo view', data: $init_data);
        }

        $init_data['inm_nacionalidad'] = "gamboamartin\\inmuebles";
        $campos_view = $this->campos_view_base(init_data: $init_data, keys: $keys);

        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al inicializar campo view', data: $campos_view);
        }


        return $campos_view;
    }

    public function convierte_ubicacion(bool $header, bool $ws = false): array|string
    {
        $this->link->beginTransaction();

        if ($this->registro_id <= 0) {
            $this->link->rollBack();
            return $this->retorno_error(
                mensaje: 'Error registro_id debe ser mayor a 0',
                data: $this->registro_id,
                header: $header,
                ws: $ws
            );
        }

        $conversion = (new inm_prospecto_ubicacion(link: $this->link))
            ->convierte_ubicacion(
                inm_prospecto_ubicacion_id: $this->registro_id
            );

        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(
                mensaje: 'Error al convertir en ubicacion',
                data: $conversion,
                header: $header,
                ws: $ws
            );
        }

        $filtro_prosp['inm_prospecto_ubicacion.id'] = $this->registro_id;
        $r_doc_prospecto_ubicacion = (new inm_doc_prospecto_ubicacion(link:$this->link))
            ->filtro_and(
                filtro: $filtro_prosp
            );

        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(
                mensaje: 'Error al convertir en cliente',
                data: $r_doc_prospecto_ubicacion,
                header: $header,
                ws: $ws
            );
        }

        if($r_doc_prospecto_ubicacion->n_registros > 0){
            foreach ($r_doc_prospecto_ubicacion->registros as $registro) {
                $ruta = $registro['doc_documento_ruta_absoluta'];

                if((new generales())->guarda_archivo_dropbox &&
                    trim((string)$registro['inm_dropbox_ruta_id_dropbox']) !== '') {

                    $guarda = (new _dropbox(link: $this->link))
                        ->preview(
                            dropbox_id: $registro['inm_dropbox_ruta_id_dropbox'],
                            extencion: $registro['doc_extension_descripcion']
                        );

                    if (errores::$error) {
                        return $this->retorno_error(
                            mensaje:'Error al guardar archivo',
                            data: $guarda,
                            header: $header,
                            ws: $ws);
                    }

                    $ruta = $this->path_base.$guarda->ruta_archivo;
                }

                $_FILES['documento'] = [
                    'name' => basename($ruta),
                    'type' => mime_content_type($ruta),
                    'tmp_name' => $ruta,
                    'error' => 0,
                    'size' => filesize($ruta)
                ];

                $registro_doc['inm_ubicacion_id'] = $conversion->r_alta_ubicacion->registro_id;
                $registro_doc['doc_tipo_documento_id'] = $registro['doc_tipo_documento_id'];
                $registro_doc['es_foto'] = $registro['inm_doc_prospecto_ubicacion_es_foto'];

                $r_inm_doc_ubicacion = (new inm_doc_ubicacion(link:$this->link))
                    ->alta_registro(
                        registro: $registro_doc
                    );

                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(
                        mensaje: 'Error al convertir en cliente',
                        data: $r_inm_doc_ubicacion,
                        header: $header,
                        ws: $ws
                    );
                }
            }
        }

        $r_altas_presupuesto = (new inm_ubicacion(link: $this->link))
            ->genera_presupuesto(
                inm_ubicacion_id: $conversion->r_alta_ubicacion->registro_id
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

        $retorno = new stdClass();

        if($conversion->r_alta_ubicacion !== null){
            $retorno->id_retorno = $conversion->r_alta_ubicacion->registro_id;
            $retorno->siguiente_view = 'modifica';
        }

        $controlador_ubicacion =  new controlador_inm_ubicacion(link: $this->link);
        if($header){
            $controlador_ubicacion
                ->retorno_base(
                    registro_id:$retorno->id_retorno,
                    result: $conversion,
                    siguiente_view: $retorno->siguiente_view,
                    ws:  $ws,
                    seccion_retorno: 'inm_ubicacion',
                    valida_permiso: true
                );
        }

        return $conversion;
    }

    public function descarga_expediente(bool $header, bool $ws = false){
        $comprime = $this->descarga_archivos(es_foto: 'inactivo', prefijo_zip: 'EXPEDIENTE', header: $header, ws: $ws);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener documento',data:  $comprime,header:  $header,
                ws:  $ws);
        }

        return $comprime;
    }

    public function descarga_fotos(bool $header, bool $ws = false){
        $comprime = $this->descarga_archivos(es_foto: 'activo', prefijo_zip: 'FOTOS', header: $header, ws: $ws);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener documento',data:  $comprime,header:  $header,
                ws:  $ws);
        }

        return $comprime;
    }

    public function descarga_archivos(string $es_foto, string $prefijo_zip, bool $header, bool $ws = false){
        $registro = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener documento',data:  $registro,header:  $header,
                ws:  $ws);
        }

        $filtro['inm_conf_docs_prospecto_ubicacion.es_foto'] = $es_foto;
        $inm_conf_docs_prospecto = (new inm_conf_docs_prospecto_ubicacion(link: $this->link))->filtro_and(
            filtro: $filtro);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                data:  $inm_conf_docs_prospecto,header:  $header, ws:  $ws);
        }

        $archivos = array();
        foreach ($inm_conf_docs_prospecto->registros as $conf_doc) {
            $filtro_doc['doc_tipo_documento.id'] = $conf_doc['doc_tipo_documento_id'];
            $filtro_doc['inm_prospecto_ubicacion.id'] = $this->registro_id;
            $docs = (new inm_doc_prospecto_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_doc);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al obtener documento',data:  $docs,header:  $header,
                    ws:  $ws);
            }

            $cont = 0;
            foreach ($docs->registros_obj as $doc){

                $ruta_doc = $this->path_base."$doc->doc_documento_ruta_relativa";

                if((new generales())->guarda_archivo_dropbox) {
                    $guarda = (new _dropbox(link: $this->link))->preview(dropbox_id: $doc->inm_dropbox_ruta_id_dropbox,
                        extencion: $doc->doc_extension_descripcion);
                    if (errores::$error) {
                        return $this->retorno_error('Error al guardar archivo', $guarda, header: $header,
                            ws: $ws);
                    }

                    $ruta_doc = $this->path_base.$guarda->ruta_archivo;
                }
                $archivos[$ruta_doc] = $doc->doc_tipo_documento_descripcion . '.' . $doc->doc_extension_descripcion;
                
                if(count($docs->registros_obj) > 1){
                    $archivos[$ruta_doc] = $doc->doc_tipo_documento_descripcion . ' (' . ++$cont . ')' . '.' . $doc->doc_extension_descripcion;
                }
            }
        }

        $name = $registro->inm_prospecto_ubicacion_id.".".$registro->inm_prospecto_ubicacion_nombre;
        $name .= " ".$registro->inm_prospecto_ubicacion_apellido_paterno;
        $name .= " ".$registro->inm_prospecto_ubicacion_apellido_materno;

        $comprime = compresor::descarga_zip_multiple(archivos: $archivos, name_zip: $prefijo_zip.' '.$name);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al comprimir file',data:  $comprime,header:  $header,
                ws:  $ws);
        }

        return $comprime;
    }

    final public function documentos(bool $header, bool $ws = false): array|stdClass
    {
        if(isset($_GET['accion']) && $_GET['accion'] == 'documentos') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $result_docs = (new _inm_prospecto_ubicacion())->integra_inm_documentos(controler: $this);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar buttons', data: $result_docs, header: $header, ws: $ws);
        }

        $ver_descripcion = false;
        $temp = array();
        $ruta_docs = array();
        foreach ($result_docs as $docs){
            $cont = count($docs['documentos']) + 1;
            $res = "<tr class='tr-documento-top'>
                        <td class='td-doc' rowspan='$cont'><div class='descripcion-doc'>$docs[doc_tipo_documento_descripcion]</div></td>
                        <td colspan='4'>$docs[subir_documento]</td>
                    </tr>";

            foreach ($docs['documentos'] as $doc) {
                $res .= "<tr>
                            <td>$doc[descarga]</td>
                            <td>$doc[vista_previa]</td>
                            <td>$doc[descarga_zip]</td>
                            <td>$doc[elimina_bd]</td>
                         </tr>";
                $ver_descripcion = true;
                $doc_temp = array(
                    'inm_doc_id' => $doc['inm_doc_id'],
                    'ruta_doc' => $doc['ruta_doc']
                );
                $ruta_docs[] = $doc_temp;
            }

            $temp[] = $res;
        }

        $this->ver_descripcion = $ver_descripcion;
        $this->ruta_docs = '<div id="ruta-docs" hidden>' . json_encode($ruta_docs) . '</div>';
        $this->inm_conf_docs_prospecto = $temp;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] === 'proceso_prospecto_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion2');
        }
        $link_documento_bd = $this->obj_link->link_con_id(
            accion: 'documentos_bd', link: $this->link, registro_id: $this->registro_id,
            seccion: 'inm_prospecto_ubicacion', params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_documento_bd, header: $header, ws: $ws);
        }

        $this->link_documento_bd = $link_documento_bd;

        $button_descarga_expediente = $this->html->button_href(accion: 'descarga_expediente',
            etiqueta: 'Expediente', registro_id: $this->registro_id, seccion: 'inm_prospecto_ubicacion',
            style: 'success');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar button',
                data: $button_descarga_expediente, header: $header, ws: $ws);
        }

        $this->button_descarga_expediente = $button_descarga_expediente;


        /*$keys_selects = $this->init_selects_inputs();
        if (errores::$error) {return $this->errores->error(mensaje: 'Error al inicializar selects', data: $keys_selects);
        }

        $keys_selects['com_tipo_prospecto_id']->id_selected = $this->registro['com_tipo_prospecto_id'];

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $this->row_upd->asunto = "TU MENSAJE";
        $this->row_upd->mensaje = "TU MENSAJE";
        $this->inm_conf_docs_prospecto = $inm_conf_docs_prospecto;
*/
        //print_r($this->row_upd);

        return $this->inputs;
    }

    public function documentos_bd(bool $header, bool $ws = false): array|stdClass{
        $inm_doc_prospecto_ubicacion =  new inm_doc_prospecto_ubicacion(link: $this->link);

        $names = array();
        foreach ($_FILES['documentos']['name'] as $key => $foto){
            $names[$key]['name'] = $foto;
        }

        foreach ($_FILES['documentos']['tmp_name'] as $key => $foto){
            $names[$key]['tmp_name'] = $foto;
        }

        $result = array();
        foreach ($names as $key => $name){
            $valor = array();
            foreach ($name['name'] as $item => $value){

                $valor['name'] = $name['name'][$item];
                $valor['tmp_name'] = $name['tmp_name'][$item];

                if($name['name'][$item] !== '' && $name['tmp_name'][$item] !== '') {
                    $registro['doc_tipo_documento_id'] = $key;
                    $registro['inm_prospecto_ubicacion_id'] = $this->registro_id;
                    $_FILES['documento'] = $valor;
                    $result = $inm_doc_prospecto_ubicacion->alta_registro(registro: $registro);
                    if (errores::$error) {
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header, ws: $ws);
                    }
                }
            }
        }

        $accion = 'documentos';
        if(isset($_POST['btn_action_next'])){
            $accion = $_POST['btn_action_next'];
        }

        $params = array();
        if (isset($_GET['pestana_general_actual'])) {
            $params = array('pestana_general_actual' => 'pestanageneral1', 'pestana_actual' => $_GET['pestana_actual']);
        }        $link_proceso_prospecto_ubicacion = $this->obj_link->link_con_id(
            accion: $accion, link: $this->link, registro_id: $this->registro_id, seccion: 'inm_prospecto_ubicacion',params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_prospecto_ubicacion, header: $header, ws: $ws);
        }
        if($header) {
            header('Location:' . $link_proceso_prospecto_ubicacion);
            exit;
        }

        return $result;
    }

    final public function fotografias(bool $header, bool $ws = false): array|stdClass
    {
        if(isset($_GET['accion']) && $_GET['accion'] == 'fotografias') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $filtro['inm_conf_docs_prospecto_ubicacion.es_foto'] = 'activo';
        $inm_conf_docs_prospecto_ubicacion = (new inm_conf_docs_prospecto_ubicacion(link: $this->link))->filtro_and(
            columnas: ['doc_tipo_documento_id','doc_tipo_documento_descripcion'], filtro: $filtro);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                data:  $inm_conf_docs_prospecto_ubicacion,header: $header, ws: $ws);
        }

        $inputs_fotos = array();
        foreach ($inm_conf_docs_prospecto_ubicacion->registros as $registro){
            $filtro_foto['inm_doc_prospecto_ubicacion.es_foto'] = 'activo';
            $filtro_foto['doc_tipo_documento.id'] = $registro['doc_tipo_documento_id'];
            $filtro_foto['inm_prospecto_ubicacion.id'] = $this->registro_id;
            $inm_doc_prospecto_ubicacion = (new inm_doc_prospecto_ubicacion(link: $this->link))->filtro_and(
                filtro: $filtro_foto);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                    data:  $inm_doc_prospecto_ubicacion,header: $header, ws: $ws);
            }

            $fotos = array();
            foreach ($inm_doc_prospecto_ubicacion->registros as $reg){
                $src = $reg['doc_documento_ruta_relativa'];
                if((new generales())->guarda_archivo_dropbox) {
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
                    css_id: $registro['doc_tipo_documento_id'],class_css: ['imagen']);
                if(errores::$error){
                    return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                        data:  $foto,header: $header, ws: $ws);
                }

                $link_elimina_foto_bd = $this->obj_link->link_con_id(
                    accion: 'elimina_bd', link: $this->link, registro_id: $reg['inm_doc_prospecto_ubicacion_id'],
                    seccion: 'inm_doc_prospecto_ubicacion');
                if (errores::$error) {
                    $this->retorno_error(mensaje: 'Error al generar link', data: $link_elimina_foto_bd, header: $header,
                                ws: $ws);
                }

                $contenedor = array();
                $contenedor['doc_documento_id'] = $reg['doc_documento_id'];
                $contenedor['input'] = $foto;
                $contenedor['inm_doc_prospecto_ubicacion_id'] = $reg['inm_doc_prospecto_ubicacion_id'];
                $fotos[$registro['doc_tipo_documento_id']][] = $contenedor;
            }

            $documento = $this->html->input_file_sec(cols: 12, name: "fotos[$registro[doc_tipo_documento_id]][]",
                row_upd: new stdClass(), value_vacio: false, place_holder: $registro['doc_tipo_documento_descripcion'],
                required: false, multiple: true);
            if (errores::$error) {
                return $this->retorno_error(
                    mensaje: 'Error al obtener inputs', data: $documento, header: $header, ws: $ws);
            }

            $inputs_fotos[$registro['doc_tipo_documento_id']]['doc_tipo_documento_id'] =
                $registro['doc_tipo_documento_id'];
            $inputs_fotos[$registro['doc_tipo_documento_id']]['input'] = $documento;
            $inputs_fotos[$registro['doc_tipo_documento_id']]['fotos'] = $fotos;
        }

        $this->fotos = $inputs_fotos;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] === 'proceso_prospecto_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion3');
        }
        $link_fotografia_bd = $this->obj_link->link_con_id(
            accion: 'fotografias_bd', link: $this->link, registro_id: $this->registro_id,
            seccion: 'inm_prospecto_ubicacion',params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_fotografia_bd, header: $header, ws: $ws);
        }

        $this->link_fotografia_bd = $link_fotografia_bd;

        $button_descarga_fotos = $this->html->button_href(accion: 'descarga_fotos',
            etiqueta: 'Fotos', registro_id: $this->registro_id, seccion: 'inm_prospecto_ubicacion',
            style: 'success');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar button',
                data: $button_descarga_fotos, header: $header, ws: $ws);
        }

        $this->button_descarga_fotos = $button_descarga_fotos;

        return $this->inputs;
    }

    public function fotografias_bd(bool $header, bool $ws = false): array|stdClass{
        $this->link->beginTransaction();

        $inm_doc_prospecto_ubicacion =  new inm_doc_prospecto_ubicacion(link: $this->link);

        $names = array();
        foreach ($_FILES['fotos']['name'] as $key => $foto){
            $names[$key]['name'] = $foto;
        }

        foreach ($_FILES['fotos']['tmp_name'] as $key => $foto){
            $names[$key]['tmp_name'] = $foto;
        }

        $result = array();
        foreach ($names as $key => $name){
            $valor = array();
            foreach ($name['name'] as $item => $value){

                $valor['name'] = $name['name'][$item];
                $valor['tmp_name'] = $name['tmp_name'][$item];

                if($name['name'][$item] !== '' && $name['tmp_name'][$item] !== '') {
                    $registro['doc_tipo_documento_id'] = $key;
                    $registro['inm_prospecto_ubicacion_id'] = $this->registro_id;
                    $registro['es_foto'] = 'activo';
                    $_FILES['documento'] = $valor;
                    $result = $inm_doc_prospecto_ubicacion->alta_registro(registro: $registro);
                    if (errores::$error) {
                        $this->link->rollBack();
                        return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header, ws: $ws);
                    }
                }
            }
        }

        $this->link->commit();

        $accion = 'fotografias';
        if(isset($_POST['btn_action_next'])){
            $accion = $_POST['btn_action_next'];
        }

        $params = array();
        if (isset($_GET['pestana_general_actual'])) {
            $params = array('pestana_general_actual' => 'pestanageneral1', 'pestana_actual' => $_GET['pestana_actual']);
        }
        $link_fotografia_bd = $this->obj_link->link_con_id(
            accion: $accion, link: $this->link, registro_id: $this->registro_id,
            seccion: 'inm_prospecto_ubicacion',params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_fotografia_bd, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_fotografia_bd);
            exit;
        }

        return $result;
    }

    public function elimina_foto_bd(){

    }

    public function importa_previo(bool $header = true, bool $ws = false): array|stdClass
    {
        unset(
            $_SESSION['registros_procesados'],
            $_SESSION['datos_xls']
        );

        $ruta_absoluta_directorio = (new generales())->path_base.'archivos/temporales/';

        if(!is_dir($ruta_absoluta_directorio) && !mkdir($ruta_absoluta_directorio) &&
            !is_dir($ruta_absoluta_directorio)) {
            return $this->retorno_error(mensaje: 'Error crear directorio', data: $ruta_absoluta_directorio,
                header: $header, ws: $ws);
        }

        if ($_FILES['doc_origen']['error'] !== UPLOAD_ERR_OK) {
            die('Error al subir el archivo.');
        }

        $extensionesPermitidas = ['xls', 'xlsx', 'csv'];
        $extensionArchivo = pathinfo($_FILES['doc_origen']['name'], PATHINFO_EXTENSION);

        if (!in_array(strtolower($extensionArchivo), $extensionesPermitidas)) {
            die('Extensión no válida. Solo se permiten archivos de Excel.');
        }

        $mimesPermitidas = [
            'application/vnd.ms-excel', // .xls
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
            'text/csv', // .csv
            'application/csv'
        ];

        if (!in_array($_FILES['doc_origen']['type'], $mimesPermitidas)) {
            die('El tipo MIME del archivo no es válido.');
        }

        $ruta_absoluta_directorio .= strtolower($_FILES['doc_origen']['name']);

        $guarda = (new files())->guarda_archivo_fisico(
            contenido_file: file_get_contents($_FILES['doc_origen']['tmp_name']), ruta_file: $ruta_absoluta_directorio);
        if (errores::$error) {
            return $this->retorno_error('Error al guardar archivo', $guarda, header: $header, ws: $ws);
        }

        $datos_xls = (new Importador())->leer(ruta_absoluta: $ruta_absoluta_directorio);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener datos',data:  $datos_xls, header: $header, ws: $ws);
        }

        $_SESSION['datos_xls'] = $datos_xls;

        $campos_formulario = ['nss', 'nombre', 'apellido_paterno', 'apellido_materno', 'numero_com',
            'cel_com', 'correo_com', 'estado','municipio','cp','colonia','calle','numero_exterior','numero_interior',
            'rfc','curp', 'entre_calle_1','entre_calle_2', 'tipo_compra', 'tipo_credito', 'numero_credito',
            'monto_credito', 'adeudo_hipoteca', 'mensualidad','fecha_otorgamiento_credito', 'cuenta_predial',
            'adeudo_predial', 'cuenta_agua','adeudo_agua', 'cuenta_luz','adeudo_luz','estado_vivienda', 'prototipo',
            'complemento', 'metros_terreno', 'metros_construccion','observaciones','nss_co_acreditado',
            'nombre_co_acreditado', 'apellido_paterno_co_acreditado', 'apellido_materno_co_acreditado',
            'numero_co_acreditado', 'celular_co_acreditado', 'correo_co_acreditado', 'numero_credito_co_acreditado',
            'monto_credito_co_acreditado', 'adeudo_hipoteca_co_acreditado', 'descuento_co_acreditado'];

        $campos_por_columna = [
            'Telefono' => 'numero_com',
            'Celular' => 'cel_com',
            'Correo' => 'correo_com',
            'Saldo Credito' => 'adeudo_hipoteca',
            'Fecha Credito' => 'fecha_otorgamiento_credito',
            'NSS Co Acreditado' => 'nss_co_acreditado',
            'Nombre Co Acreditado' => 'nombre_co_acreditado',
            'Apellido Paterno Co Acreditado' => 'apellido_paterno_co_acreditado',
            'Apellido Materno Co Acreditado' => 'apellido_materno_co_acreditado',
            'Telefono Co Acreditado' => 'numero_co_acreditado',
            'Celular Co Acreditado' => 'celular_co_acreditado',
            'Correo Co Acreditado' => 'correo_co_acreditado',
            'Numero Credito Co Acreditado' => 'numero_credito_co_acreditado',
            'Monto Credito Co Acreditado' => 'monto_credito_co_acreditado',
            'Saldo Credito Co Acreditado' => 'adeudo_hipoteca_co_acreditado',
            'Descuento Co Acreditado' => 'descuento_co_acreditado',
        ];

        $html_mapeo = '';

        foreach ($campos_formulario as $campo) {
            $name        = "$campo";
            $name_input  = "input_$campo";
            $placeholder = implode(' ', array_map('ucfirst', explode('_', $campo)));

            $select  = '<select name="' . htmlspecialchars($name) . '" id="' . htmlspecialchars($name)
                . '" class="select-mapeo" data-target="' . htmlspecialchars($name_input) . '">';
            $select .= '<option value="">Selecciona una opcion</option>';

            $sugerida = $this->buscar_columna_sugerida($campo, $datos_xls->columns);

            foreach ($datos_xls->columns as $col) {
                $selected = ($col === $sugerida) ? ' selected' : '';

                if (isset($campos_por_columna[$col])
                    && $campos_por_columna[$col] === $campo) {
                    $selected = ' selected';
                }

                $valor_preview = '';
                if (count($datos_xls->rows) > 0) {
                    $valor_preview = $datos_xls->rows[0]->$col ?? '';
                }

                $select .= '<option value="' . htmlspecialchars($col) . '" '. $selected .' data-preview="'
                    . htmlspecialchars($valor_preview) . '">' . htmlspecialchars($col) . '</option>';
            }

            $select .= '</select>';

            $input = '<input type="text" name="' . htmlspecialchars($name_input) . '" class="form-control" '
                . 'id="' . htmlspecialchars($name_input) . '" placeholder="' . htmlspecialchars($placeholder) . '" '
                . 'title="' . htmlspecialchars($placeholder) . '" value="" disabled>';

            $html_mapeo .= '<tr>';
            $html_mapeo .= '<td>' . htmlspecialchars($placeholder) . '</td>';
            $html_mapeo .= '<td>' . $select . '</td>';
            $html_mapeo .= '<td>' . $input . '</td>';
            $html_mapeo .= '</tr>';
        }

        $this->html_mapeo = $html_mapeo;

        return $datos_xls;
    }

    public function importa_previo_muestra(bool $header = true, bool $ws = false): array|stdClass
    {
        $datosXls = $_SESSION['datos_xls'];
        $mapeo = $_POST;

        unset($mapeo['btn_action_next']);

        if(!isset($_SESSION['registros_procesados'])) {
            $registrosProcesados = $this->procesarImportacion(link: $this->link, datosXls: $datosXls, post: $mapeo,
                header: $header, ws: $ws);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener datos', data: $registrosProcesados, header: $header,
                    ws: $ws);
            }

            $_SESSION['registros_procesados'] = $registrosProcesados;
        }

        $totales = [
            'total'        => count($_SESSION['registros_procesados']),
            'validos'      => 0,
            'con_errores'  => 0,
            'duplicados'   => 0,
        ];

        $campos_co_acred = ['nss_co_acreditado', 'nombre_co_acreditado', 'apellido_paterno_co_acreditado',
            'apellido_materno_co_acreditado', 'numero_co_acreditado', 'celular_co_acreditado', 'correo_co_acreditado',
            'numero_credito_co_acreditado', 'monto_credito_co_acreditado', 'adeudo_hipoteca_co_acreditado',
            'descuento_co_acreditado'];

        $campos_formulario = ['nss','nombre', 'apellido_paterno', 'apellido_materno', 'numero_com',
            'cel_com', 'correo_com', 'estado','municipio','cp','colonia','calle','numero_exterior','numero_interior',
            'rfc','curp', 'entre_calle_1','entre_calle_2', 'tipo_compra', 'tipo_credito', 'numero_credito',
            'monto_credito', 'adeudo_hipoteca', 'mensualidad','fecha_otorgamiento_credito', 'cuenta_predial',
            'adeudo_predial', 'cuenta_agua','adeudo_agua', 'cuenta_luz','adeudo_luz','estado_vivienda', 'prototipo',
            'complemento', 'metros_terreno', 'metros_construccion','observaciones'];


        $campos_completos = array_merge($campos_formulario, $campos_co_acred);

        $ths = array();
        $ths[] = 'Fila';
        $ths[] = 'Estado';
        foreach ($campos_completos as $campo) {
            $placeholder = implode(' ', array_map('ucfirst', explode('_', $campo)));

            $ths[] = htmlspecialchars($placeholder);
        }
        $this->ths = $ths;

        $campos_index = ['dp_estado_id', 'dp_municipio_id','dp_cp_id','dp_colonia_id',
            'dp_colonia_postal_id','inm_tipo_credito_id','inm_estado_vivienda_id','inm_prototipo_id',
            'inm_complemento_id'];

        $html_mapeo = '';
        foreach ($_SESSION['registros_procesados'] as $registro) {

            if (!empty($registro['valido'])) {
                $totales['validos']++;
            }
            if (!empty($registro['errores'])) {
                $totales['con_errores']++;
            }
            if (!empty($registro['duplicados'])) {
                $totales['duplicados']++;
            }

            $html_mapeo .= '<tr>';

            $html_mapeo .= '<td>' . $registro['fila'] . '</td>';

            $html_mapeo .= '<td class="celda-estatus">';
            if (!empty($registro['errores'])) {
                $titulo = htmlspecialchars(implode(' | ', $registro['errores']));
                $html_mapeo .= "<span class=\"icono ico-error\" title=\"{$titulo}\">❌</span> ";
            }
            if (!empty($registro['advertencias'])) {
                $titulo = htmlspecialchars(implode(' | ', $registro['advertencias']));
                $html_mapeo .= "<span class=\"icono ico-advertencia\" title=\"{$titulo}\">⚠️</span> ";
            }
            if (!empty($registro['duplicados'])) {
                $titulo = htmlspecialchars(implode(' | ', $registro['duplicados']));
                $html_mapeo .= "<span class=\"icono ico-duplicado\" title=\"{$titulo}\">🔁</span> ";
            }
            if (empty($registro['errores']) && empty($registro['advertencias']) && empty($registro['duplicados'])) {
                $html_mapeo .= '<span class="icono ico-ok" title="Sin observaciones">✅</span>';
            }
            $html_mapeo .= '</td>';

            foreach ($campos_formulario as $campo) {
                $valor = htmlspecialchars($registro['datos'][$campo] ?? '');
                $placeholder = implode(' ', array_map('ucfirst', explode('_', $campo)));

                $html_mapeo .= '<td>';
                $html_mapeo .= "<input type=\"text\" name=\"correccion[{$registro['fila']}][{$campo}]\" placeholder=\"{$placeholder}\" value=\"{$valor}\">";
                $html_mapeo .= '</td>';
            }

            foreach ($campos_co_acred as $campo) {
                $valor = htmlspecialchars($registro['co_acreditado'][$campo] ?? '');
                $placeholder = implode(' ', array_map('ucfirst', explode('_', $campo)));

                $html_mapeo .= '<td>';
                $html_mapeo .= "<input type=\"text\" name=\"correccion[{$registro['fila']}][{$campo}]\" placeholder=\"{$placeholder}\" value=\"{$valor}\">";
                $html_mapeo .= '</td>';
            }

            foreach ($campos_index as $campo) {
                $valor = htmlspecialchars($registro['datos'][$campo] ?? '');
                $placeholder = implode(' ', array_map('ucfirst', explode('_', $campo)));

                $html_mapeo .= "<input type=\"hidden\" name=\"correccion[{$registro['fila']}][{$campo}]\" placeholder=\"{$placeholder}\" value=\"{$valor}\">";
            }

            $html_mapeo .= '</tr>';
        }

        $this->html_mapeo = $html_mapeo;
        $this->totales = $totales;

        return $_SESSION['registros_procesados'];
    }

    public function importa_duplicado(bool $header = true, bool $ws = false)
    {
        if($_POST['btn_action_next'] === 'Validar') {
            $registrosClasificados = $_POST['correccion'];

            foreach ($registrosClasificados as $indiceFila => $fila) {
                $registrosClasificados[$indiceFila] = $this->normalizarRegistro(registro: $fila);
            }

            $ocurrenciasNss = [];
            foreach ($registrosClasificados as $indiceFila => $registro) {
                $nss = $registro['nss'] ?? '';
                if ($nss === '') {
                    continue;
                }
                $ocurrenciasNss[$nss][] = $indiceFila;
            }

            $primeraAparicion = array_map(function ($filas) {
                return min($filas);
            }, $ocurrenciasNss);

            $resultado = [];
            foreach ($registrosClasificados as $indiceFila => $registro) {
                $nss = $registro['nss'] ?? '';
                $filasConMismoNss = $ocurrenciasNss[$nss] ?? [];
                $duplicadoEnArchivo = count($filasConMismoNss) > 1;
                $esPrimeraAparicion = $primeraAparicion[$nss] === $indiceFila;

                $validacion = $this->validarRegistro(link: $this->link, registro: $registro,
                    duplicadoEnArchivo: $duplicadoEnArchivo, esPrimeraAparicion: $esPrimeraAparicion,
                    otrasFilasConMismoNss: array_diff($filasConMismoNss, [$indiceFila]));

                $keys = array('dp_estado_id', 'dp_municipio_id', 'dp_cp_id', 'dp_colonia_id', 'dp_colonia_postal_id',
                    'inm_tipo_credito_id', 'inm_tipo_compra_id','inm_estado_vivienda_id', 'inm_prototipo_id',
                    'inm_complemento_id');
                foreach ($keys as $key) {
                    $registro[$key] = $validacion[$key];
                }

                $keys_co_acred = ['nss_co_acreditado', 'nombre_co_acreditado', 'apellido_paterno_co_acreditado',
                    'apellido_materno_co_acreditado', 'numero_co_acreditado', 'celular_co_acreditado',
                    'correo_co_acreditado', 'numero_credito_co_acreditado', 'monto_credito_co_acreditado',
                    'adeudo_hipoteca_co_acreditado', 'descuento_co_acreditado'];
                $co_acreditado = array();
                foreach ($keys_co_acred as $key) {
                    $co_acreditado[$key] = $registro[$key];
                    unset($registro[$key]);
                }

                $resultado[] = [
                    'fila'       => $indiceFila + 1,
                    'datos'      => $registro,
                    'advertencias' => $validacion['advertencias'],
                    'errores'    => $validacion['errores'],
                    'valido'     => $validacion['valido'],
                    'duplicados' => $validacion['duplicados'],
                    'duplicado'  => $validacion['duplicado'],
                    'co_acreditado'  => $co_acreditado,
                    'inm_prospecto_ubicacion_id'  => $validacion['inm_prospecto_ubicacion_id']
                ];
            }

            $_SESSION['registros_procesados'] = $resultado;

            $link_importa_previo_muestra = $this->obj_link->link_sin_id(accion: 'importa_previo_muestra',
                link: $this->link, seccion: $this->seccion);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error crear directorio', data: $link_importa_previo_muestra,
                    header: $header, ws: $ws);
            }

            if($header) {
                header('Location:' . $link_importa_previo_muestra);
                exit;
            }
        }

        return $header;
    }

    public function importa_previo_muestra_bd(bool $header = true, bool $ws = false): array|stdClass
    {
        $this->link->beginTransaction();

        $campos_por_columna = [
            'nss_co_acreditado' => 'nss',
            'nombre_co_acreditado' => 'nombre',
            'apellido_paterno_co_acreditado' => 'apellido_paterno',
            'apellido_materno_co_acreditado' => 'apellido_materno',
            'numero_co_acreditado' => 'numero',
            'celular_co_acreditado' => 'celular',
            'correo_co_acreditado' => 'correo',
            'numero_credito_co_acreditado' => 'numero_credito',
            'monto_credito_co_acreditado' => 'monto_credito',
            'adeudo_hipoteca_co_acreditado' => 'adeudo_hipoteca',
            'descuento_co_acreditado' => 'descuento',
        ];
        $altas = [];
        foreach ($_SESSION['registros_procesados'] as $row){
            $registro = $row['datos'];
            $_POST['co_acreditado'] = $row['co_acreditado'];
            $tiene_dato = false;

            foreach ($registro as $key => $val){
                if($val === null || $val === ''){
                    unset($registro[$key]);
                }
            }

            $temp = array();
            foreach ($campos_por_columna as $key => $val){
                if(isset($_POST['co_acreditado'][$key])){
                    $temp[$val] = $_POST['co_acreditado'][$key];
                    unset($_POST['co_acreditado'][$key]);
                }
            }

            foreach ($temp as $key => $val){
                if($val === null || $val === ''){
                    unset($temp[$key]);
                }else{
                    $tiene_dato = true;
                }
            }
            $_POST['co_acreditado'] = $temp;

            if(!empty($row['errores'])){
                continue;
            }

            if($_POST['estrategia'] === 'omitir' && $row['duplicado']){
                continue;
            }else if ($_POST['estrategia'] === 'actualizar' && $row['duplicado']){

                $inm_prospecto_ubicacion_id =  $row['inm_prospecto_ubicacion_id'];
                if(empty($row['inm_prospecto_ubicacion_id'])) {
                    $inm_prospecto_ubicacion = (new inm_prospecto_ubicacion(link: $this->link))->existe_nss(nss: $registro['nss']);
                    if(errores::$error){
                        $this->link->rollBack();
                        return $this->retorno_error(mensaje: 'Error al validar prospecto',
                            data: $inm_prospecto_ubicacion, header: $header, ws: $ws);
                    }
                    if($inm_prospecto_ubicacion->n_registros > 0){
                        $inm_prospecto_ubicacion_id = $inm_prospecto_ubicacion->registros[0]['inm_prospecto_ubicacion_id'];
                    }
                }

                $r_update = (new inm_prospecto_ubicacion(link: $this->link))->modifica_bd(registro: $registro,
                    id: $inm_prospecto_ubicacion_id);
                if(errores::$error){
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al obtener documento', data: $r_update, header: $header,
                        ws: $ws);
                }

            } else {
                $r_alta = (new inm_prospecto_ubicacion(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al obtener documento', data: $r_alta, header: $header,
                        ws: $ws);
                }
                $inm_prospecto_ubicacion_id = $r_alta->registro_id;

                $altas[] = $r_alta;
            }

            if($tiene_dato) {
                $result_co_acreditado = (new inm_prospecto_ubicacion(link: $this->link))->transacciona_co_acreditado(
                    inm_prospecto_ubicacion_id: $inm_prospecto_ubicacion_id,
                    link: $this->link
                );
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al modificar co acreditado',
                        data: $result_co_acreditado, header: $header, ws: $ws);
                }
            }
        }

        $this->link->commit();

        unset($_SESSION['registros_procesados'], $_SESSION['datos_xls']);

        $link_lista = $this->obj_link->link_sin_id(accion: 'lista', link: $this->link, seccion: $this->seccion);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error crear directorio', data: $link_lista,
                header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_lista);
            exit;
        }

        return $altas;
    }

    function normalizar(string $texto): string
    {
        $texto = mb_strtolower($texto, 'UTF-8');
        $texto = str_replace(['_', '-', ' '], '', $texto);
        $texto = strtr($texto, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n']);
        return $texto;
    }

    function buscar_columna_sugerida(string $campo, array $columnas): ?string
    {
        $campo_normalizado = $this->normalizar($campo);
        foreach ($columnas as $col) {
            if ($this->normalizar($col) === $campo_normalizado) {
                return $col;
            }
        }

        foreach ($columnas as $col) {
            $col_normalizada = $this->normalizar($col);
            if (str_contains($col_normalizada, $campo_normalizado) || str_contains($campo_normalizado, $col_normalizada)) {
                return $col;
            }
        }

        return null;
    }

    function normalizarMayusculas(?string $valor): string
    {
        $valor = trim((string)$valor);
        return mb_strtoupper($valor, 'UTF-8');
    }

    function limpiar(?string $valor): string
    {
        return trim((string)$valor);
    }

    function normalizarRegistro(array $registro): array
    {
        $camposMayusculas = [
            'nombre',
            'apellido_paterno',
            'apellido_materno',
            'estado',
            'municipio',
            'colonia',
            'calle',
            'entre_calle_1',
            'entre_calle_2',
        ];

        foreach ($camposMayusculas as $campo) {
            if (array_key_exists($campo, $registro)) {
                $registro[$campo] = $this->normalizarMayusculas($registro[$campo]);
            }
        }

        if (array_key_exists('correo_com', $registro)) {
            $registro['correo_com'] = strtolower($this->limpiar($registro['correo_com']));
        }

        $camposLimpieza = ['nss', 'numero_com', 'cel_com', 'cp', 'numero_exterior', 'numero_interior'];
        foreach ($camposLimpieza as $campo) {
            if (array_key_exists($campo, $registro)) {
                $registro[$campo] = $this->limpiar($registro[$campo]);
            }
        }

        if (array_key_exists('fecha_otorgamiento_credito', $registro)) {
            $registro['fecha_otorgamiento_credito'] = $this->normalizarFecha($registro['fecha_otorgamiento_credito']);
        }

        return $registro;
    }

    private function normalizarFecha($valor): ?string
    {
        $valor = trim((string) $valor);

        if ($valor === '') {
            return null;
        }

        $valor = preg_split('/[T\s]/', $valor)[0];
        $valor = preg_replace('/[\/\.\-]+/', '-', $valor);
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $valor, $m)) {
            [$anio, $mes, $dia] = [$m[1], $m[2], $m[3]];
        } elseif (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $valor, $m)) {
            [$dia, $mes, $anio] = [$m[1], $m[2], $m[3]];
        } else {
            return null;
        }

        if (!checkdate((int) $mes, (int) $dia, (int) $anio)) {
            return null;
        }

        return sprintf('%04d-%02d-%02d', $anio, $mes, $dia);
    }

    function validarRegistro(PDO $link, array $registro, bool $duplicadoEnArchivo = false,
                             bool $esPrimeraAparicion = false, array $otrasFilasConMismoNss = []): array {
        $errores = [];
        $advertencias = [];
        $duplicados = [];

        if (empty($registro['nss'])) {
            $errores[] = 'El NSS es obligatorio.';
        }

        $duplicado = false;
        $inm_prospecto_ubicacion_id = null;
        if (!empty($registro['nss'])) {
            $inm_prospecto_ubicacion = (new inm_prospecto_ubicacion(link: $link))->existe_nss(nss: $registro['nss']);

            if($inm_prospecto_ubicacion->n_registros > 0){
                $duplicado = true;
                $duplicados[] = "El NSS {$registro['nss']} ya existe en la base de datos (no se insertará de nuevo).";
                $inm_prospecto_ubicacion_id = $inm_prospecto_ubicacion->registros[0]['inm_prospecto_ubicacion_id'];
            }
        }

        if ($duplicadoEnArchivo && !$esPrimeraAparicion) {
            $duplicado = true;
            $filasHumanas = array_map(fn($i) => $i + 1, $otrasFilasConMismoNss);
            $duplicados[] = "El NSS {$registro['nss']} está repetido en el mismo archivo (filas: " . implode(', ', $filasHumanas) . "). Solo debe insertarse una vez.";
        }

        if (empty($registro['nombre'])) {
            $errores[] = 'El nombre es obligatorio.';
        }
        if (empty($registro['apellido_paterno'])) {
            $errores[] = 'El apellido paterno es obligatorio.';
        }

        $dp_estado_id = null;
        $dp_municipio_id = null;
        $dp_cp_id = null;
        $dp_colonia_id = null;
        $dp_colonia_postal_id = null;

        if (empty($registro['cp'])) {
            $errores[] = 'El CP no fue proporcionado.';
        } else {
            $r_cp = (new dp_cp($link))->get_cp_id(nombre_cp: $registro['cp']);

            if ($r_cp === null) {
                $errores[] = "El CP \"{$registro['cp']}\" no existe en el catálogo y no se dará de alta.";
            } else {
                $dp_cp_id = $r_cp['dp_cp_id'];
                $dp_municipio_id = $r_cp['dp_municipio_id'];
                $dp_estado_id    = $r_cp['dp_estado_id'];
            }
        }

        if (empty($registro['colonia'])) {
            $errores[] = 'La colonia no fue proporcionada.';
        } else {
            $dp_colonia_id = (new dp_colonia($link))->get_colonia_id(nombre_colonia: $registro['colonia']);
            if ($dp_colonia_id === null) {
                $errores[] = "La colonia \"{$registro['colonia']}\" no existe en el catálogo y no se dará de alta.";
            }
        }

        if ($dp_cp_id !== null && $dp_colonia_id !== null) {
            $dp_colonia_postal_id = (new dp_colonia_postal($link))->get_colonia_postal_id(dp_cp_id: $dp_cp_id,
                dp_colonia_id: $dp_colonia_id);
            if ($dp_colonia_postal_id === null) {
                $errores[] = "La combinación CP \"{$registro['cp']}\" + colonia \"{$registro['colonia']}\" no está registrado y no se dará de alta.";
            }
        } elseif (!empty($registro['colonia']) && !empty($registro['cp'])) {
            $errores[] = 'No se puede validar dp_colonia_postal porque el CP o la colonia no se encontraron de forma individual.';
        }

        if (!empty($registro['estado']) && $dp_estado_id !== null) {
            $dp_estado_id_excel = (new dp_estado($link))->get_estado_id(nombre_estado: $registro['estado']);
            if ($dp_estado_id_excel !== null && (int)$dp_estado_id_excel !== (int)$dp_estado_id) {
                $advertencias[] = "El estado \"{$registro['estado']}\" no coincide con el estado correspondiente al CP {$registro['cp']}.";
            }
        }

        if (!empty($registro['municipio']) && $dp_municipio_id !== null) {
            $dp_municipio_id_excel = (new dp_municipio($link))->get_municipio_id(nombre_municipio: $registro['municipio'], dp_estado_id: $dp_estado_id);
            if ($dp_municipio_id_excel !== null && (int)$dp_municipio_id_excel !== (int)$dp_municipio_id) {
                $advertencias[] = "El municipio \"{$registro['municipio']}\" no coincide con el municipio correspondiente al CP {$registro['cp']}.";
            }
        }

        // Validación de campos relacionados con catálogos

        $inm_tipo_credito_id = null;
        if (!empty($registro['tipo_credito'])) {
            $inm_tipo_credito_id = (new inm_tipo_credito($link))->get_tipo_credito_id(nombre_tipo_credito: $registro['tipo_credito']);
            if ($inm_tipo_credito_id === null) {
                $advertencias[] = "El tipo de crédito \"{$registro['tipo_credito']}\" no existe en el catálogo";
            }
        }

        $inm_tipo_compra_id = null;
        if (!empty($registro['tipo_compra'])) {
            $inm_tipo_compra_id = (new inm_tipo_compra($link))->get_tipo_compra_id(nombre_tipo_compra: $registro['tipo_compra']);
            if ($inm_tipo_compra_id === null) {
                $advertencias[] = "El tipo de crédito \"{$registro['tipo_compra']}\" no existe en el catálogo";
            }
        }

        $inm_estado_vivienda_id = null;
        if (!empty($registro['estado_vivienda'])) {
            $inm_estado_vivienda_id = (new inm_estado_vivienda($link))->get_estado_vivienda_id(nombre_estado_vivienda: $registro['estado_vivienda']);
            if ($inm_estado_vivienda_id === null) {
                $advertencias[] = "El estado de vivienda \"{$registro['estado_vivienda']}\" no existe en el catálogo";
            }
        }

        $inm_prototipo_id = null;
        if (!empty($registro['prototipo'])) {
            $inm_prototipo_id = (new inm_prototipo($link))->get_prototipo_id(nombre_prototipo: $registro['prototipo']);
            if ($inm_prototipo_id === null) {
                $advertencias[] = "El prototipo \"{$registro['prototipo']}\" no existe en el catálogo";
            }
        }

        $inm_complemento_id = null;
        if (!empty($registro['complemento'])) {
            $inm_complemento_id = (new inm_complemento($link))->get_complemento_id(nombre_complemento: $registro['complemento']);
            if ($inm_complemento_id === null) {
                $advertencias[] = "El complemento \"{$registro['complemento']}\" no existe en el catálogo";
            }
        }

        return [
            'errores'                   => $errores,
            'advertencias'              => $advertencias,
            'duplicados'                => $duplicados,
            'valido'                    => (empty($errores) && empty($duplicados)),
            'dp_estado_id'              => $dp_estado_id,
            'dp_municipio_id'           => $dp_municipio_id,
            'dp_cp_id'                  => $dp_cp_id,
            'dp_colonia_id'             => $dp_colonia_id,
            'dp_colonia_postal_id'      => $dp_colonia_postal_id,
            'inm_tipo_credito_id'       => $inm_tipo_credito_id,
            'inm_tipo_compra_id'       => $inm_tipo_compra_id,
            'inm_estado_vivienda_id'    => $inm_estado_vivienda_id,
            'inm_prototipo_id'          => $inm_prototipo_id,
            'inm_complemento_id'        => $inm_complemento_id,
            'inm_prospecto_ubicacion_id'=> $inm_prospecto_ubicacion_id,
            'duplicado'                 => $duplicado,
        ];
    }
    function construirMapeo(array $post): array
    {
        $mapeo = $post;
        $camposControl = ['btn_action_next', 'csrf_token'];
        foreach ($camposControl as $campo) {
            unset($mapeo[$campo]);
        }

        return $mapeo;
    }

    function procesarImportacion(PDO $link, $datosXls, array $post, bool $header = true, bool $ws = false): array
    {
        $mapeo = $this->construirMapeo($post);

        $registrosClasificados = [];
        foreach ($datosXls->rows as $indiceFila => $fila) {
            $registro = array_map(function ($columnaExcel) use ($fila) {
                return $fila->$columnaExcel ?? '';
            }, $mapeo);
            $registrosClasificados[$indiceFila] = $this->normalizarRegistro(registro: $registro);
        }

        $ocurrenciasNss = [];
        foreach ($registrosClasificados as $indiceFila => $registro) {
            $nss = $registro['nss'] ?? '';
            if ($nss === '') {
                continue;
            }
            $ocurrenciasNss[$nss][] = $indiceFila;
        }

        $primeraAparicion = array_map(function ($filas) {
            return min($filas);
        }, $ocurrenciasNss);

        $resultado = [];
        foreach ($registrosClasificados as $indiceFila => $registro) {
            $nss = $registro['nss'] ?? '';
            $filasConMismoNss = $ocurrenciasNss[$nss] ?? [];
            $duplicadoEnArchivo = count($filasConMismoNss) > 1;
            $esPrimeraAparicion = $primeraAparicion[$nss] === $indiceFila;

            $validacion = $this->validarRegistro(link: $link, registro: $registro, duplicadoEnArchivo: $duplicadoEnArchivo,
                esPrimeraAparicion: $esPrimeraAparicion, otrasFilasConMismoNss: array_diff($filasConMismoNss, [$indiceFila]));

            $keys = array('dp_estado_id', 'dp_municipio_id', 'dp_cp_id', 'dp_colonia_id', 'dp_colonia_postal_id',
                'inm_tipo_credito_id','inm_tipo_compra_id', 'inm_estado_vivienda_id', 'inm_prototipo_id',
                'inm_complemento_id');
            foreach ($keys as $key) {
                $registro[$key] = $validacion[$key];
            }

            $keys_co_acred = ['nss_co_acreditado', 'nombre_co_acreditado', 'apellido_paterno_co_acreditado',
                'apellido_materno_co_acreditado', 'numero_co_acreditado', 'celular_co_acreditado',
                'correo_co_acreditado', 'numero_credito_co_acreditado', 'monto_credito_co_acreditado',
                'adeudo_hipoteca_co_acreditado', 'descuento_co_acreditado'];
            $co_acreditado = array();
            foreach ($keys_co_acred as $key) {
                $co_acreditado[$key] = $registro[$key];
                unset($registro[$key]);
            }

            $resultado[] = [
                'fila'       => $indiceFila + 1,
                'datos'      => $registro,
                'advertencias' => $validacion['advertencias'],
                'errores'    => $validacion['errores'],
                'valido'     => $validacion['valido'],
                'duplicados' => $validacion['duplicados'],
                'duplicado'  => $validacion['duplicado'],
                'co_acreditado'  => $co_acreditado,
                'inm_prospecto_ubicacion_id'  => $validacion['inm_prospecto_ubicacion_id']
            ];
        }

        return $resultado;
    }


    public function img_btn_modal(string $src, int $css_id, array $class_css = array()): string|array
    {
        if($css_id<=0){
            return $this->errores->error('Error $css_id debe ser mayor a 0',$css_id);
        }

        $class_html = '';
        foreach ($class_css as $class){
            $class_html.=' '.$class;
        }

        $img = '<img class="img-thumbnail '.$class_html.'" src="'.$src.'" ';
        $img.= ' role="button" data-toggle="modal" data-target="#img_'.$css_id.'">';
        return $img;
    }

    public function etapa(bool $header, bool $ws = false): array|stdClass
    {
        if(isset($_GET['accion']) && $_GET['accion'] == 'etapa') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $filtro_agente['adm_usuario.id'] = $_SESSION['usuario_id'];
        $existe = (new com_agente(link: $this->link))->existe(filtro: $filtro_agente);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al insertar prospecto',data:  $existe, header: $header,
                ws:$ws);
        }

        if($existe){
            $this->es_agente = true;
        }

        $columns_ds[] = 'inm_status_prospecto_ubicacion_descripcion';

        $inm_status_prospecto_ubicacion_id = (new inm_status_prospecto_ubicacion_html(html: $this->html_base))->
        select_inm_status_prospecto_ubicacion_id(cols: 6, con_registros: true, id_selected: -1, link: $this->link,
            columns_ds: $columns_ds, label: 'Status Prospecto Ubicacion');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa',
                data: $inm_status_prospecto_ubicacion_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_status_prospecto_ubicacion_id = $inm_status_prospecto_ubicacion_id;

        $hoy = date('Y-m-d\TH:i:s');
        $fecha = $this->html->input_fecha(cols: 6, row_upd: new stdClass(), value_vacio: false, name: 'fecha_status',
            value: $hoy, value_hora: true);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar input fecha', data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha = $fecha;

        $observaciones = $this->html->input_text(cols: 12, disabled: false, name: 'observaciones',
            place_holder: 'Observaciones', row_upd: new stdClass(), value_vacio: false, required: false);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $observaciones,  header: $header,
                ws: $ws);
        }

        $this->inputs->observaciones_etapa = $observaciones;

        $inm_prospecto_ubicacion_id = $this->html->hidden(name:'inm_prospecto_ubicacion_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $inm_prospecto_ubicacion_id,
                header: $header, ws: $ws);
        }

        $this->inputs->inm_prospecto_ubicacion_id = $inm_prospecto_ubicacion_id;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] === 'proceso_prospecto_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion5');
        }
        $link_alta_bitacora= $this->obj_link->link_alta_bd(link: $this->link,
            seccion:  'inm_bitacora_status_prospecto_ubicacion',params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_alta_bitacora, header: $header,
                ws: $ws);
        }

        $this->link_alta_bitacora = $link_alta_bitacora;

        $etapas = (new inm_prospecto_ubicacion(link: $this->link))->status_prospecto_ubicacion(
            inm_prospecto_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $etapas, header: $header, ws: $ws);
        }

        $this->etapas = $etapas;


        return $this->inputs;
    }

    public function exportar_xls(bool $header, bool $ws = false)
    {

        $filtro_agente['adm_usuario.id'] = $_SESSION['usuario_id'];
        $filtro_agente['com_agente.base_completa'] = 'inactivo';
        $existe = (new com_agente(link: $this->link))->existe(filtro: $filtro_agente);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al insertar prospecto',data:  $existe);
        }

        $nombre_hojas = array('Prospecto Ubicaciones');
        $keys_hojas = array();

        $registros = $this->result_inm_prosp();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_prospecto_ubicacion', data: $registros, header: $header,
                ws: $ws);
        }

        $ths[] = array('etiqueta'=>'ID', 'campo'=>'inm_prospecto_ubicacion_id');
        $ths[] = array('etiqueta'=>'Nss', 'campo'=>'inm_prospecto_ubicacion_nss');
        $ths[] = array('etiqueta'=>'Numero de Credito', 'campo'=>'inm_prospecto_ubicacion_numero_credito');
        $ths[] = array('etiqueta'=>'Nombre', 'campo'=>'com_prospecto_razon_social');
        $ths[] = array('etiqueta'=>'Celular', 'campo'=>'inm_prospecto_ubicacion_cel_com');

        $ths[] = array('etiqueta'=>'Monto Credito', 'campo'=>'inm_prospecto_ubicacion_monto_credito');
        $ths[] = array('etiqueta'=>'Saldo Credito', 'campo'=>'inm_prospecto_ubicacion_adeudo_hipoteca');
        $ths[] = array('etiqueta'=>'Descuento', 'campo'=>'inm_prospecto_ubicacion_mensualidad');
        $ths[] = array('etiqueta'=>'Fecha Credito', 'campo'=>'inm_prospecto_ubicacion_fecha_otorgamiento_credito');

        $ths[] = array('etiqueta'=>'Direccion', 'campo'=>'inm_prospecto_ubicacion_ubicacion');
        $ths[] = array('etiqueta'=>'RFC', 'campo'=>'inm_prospecto_ubicacion_rfc');
        $ths[] = array('etiqueta'=>'CURP', 'campo'=>'inm_prospecto_ubicacion_curp');
        $ths[] = array('etiqueta'=>'Telefono', 'campo'=>'inm_prospecto_ubicacion_numero_com');

        $ths[] = array('etiqueta'=>'Fecha Alta', 'campo'=>'inm_prospecto_ubicacion_fecha_alta');
        if(!$existe) {
            $ths[] = array('etiqueta' => 'Agente', 'campo' => 'com_agente_descripcion');
        }
        $ths[] = array('etiqueta'=>'Status', 'campo'=>'inm_status_prospecto_ubicacion_descripcion');
        $ths[] = array('etiqueta'=>'Observaciones Generales', 'campo'=>'inm_prospecto_ubicacion_observaciones');
        $ths[] = array('etiqueta'=>'URL', 'campo'=>'inm_prospecto_ubicacion_url');

        /*$keys = array();
        foreach ($ths as $data_th) {
            $keys[] = $data_th['campo'];
        }*/

        $keys_hojas['Prospecto Ubicaciones'] = new stdClass();
        $keys_hojas['Prospecto Ubicaciones']->keys = $ths;
        $keys_hojas['Prospecto Ubicaciones']->registros = $registros->registros;

        $moneda = array();
        $totales_hoja = new stdClass();
        //$totales_hoja->prospecto_ubicacions = (array)$registros->totales;
        $xls = (new exportador())->genera_xls(header: $header, name: 'Prospecto Ubicaciones', nombre_hojas: $nombre_hojas,
            keys_hojas: $keys_hojas, path_base: $this->path_base, moneda: $moneda/*, totales_hoja: $totales_hoja*/);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener xls', data: $xls, header: $header, ws: $ws);
        }

    }


    public function integra_relacion(bool $header, bool $ws = false): array|stdClass
    {
        if(isset($_GET['accion']) && $_GET['accion'] == 'integra_relacion') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $keys_selects = array();
        $keys_selects = $this->init_selects(keys_selects: $keys_selects, key: "com_agente_id", label: "Agente",cols: 12);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al integrar selector',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'razon_social',
            keys_selects: $keys_selects, place_holder: 'Razon Social',disabled: true);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }


        $inm_prospecto_ubicacion_ubicacion = $this->html->input_text(cols: 12, disabled: true,
            name: 'inm_prospecto_ubicacion_ubicacion', place_holder: 'Ubicacion', row_upd: $this->row_upd,
            value_vacio: false, required: false);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $inm_prospecto_ubicacion_ubicacion,
                header: $header, ws: $ws);
        }

        $this->inputs->inm_prospecto_ubicacion_ubicacion = $inm_prospecto_ubicacion_ubicacion;

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        $inm_prospecto_ubicacion = (new inm_prospecto_ubicacion($this->link))->registro(registro_id: $this->registro_id);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $inm_prospecto_ubicacion, header: $header, ws: $ws);
        }

        $filtro['com_prospecto.id'] = $inm_prospecto_ubicacion['com_prospecto_id'];
        $order = array('com_rel_agente.id'=>'DESC');
        $relaciones = (new com_rel_agente(link: $this->link))->filtro_and(filtro: $filtro,order: $order);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al obtener etapas', data: $relaciones, header: $header, ws: $ws);
        }

        $this->relaciones = $relaciones->registros;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] === 'proceso_prospecto_ubicacion') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanaubicacion4');
        }
        $link_integra_relacion_bd = $this->obj_link->link_con_id(
            accion: 'integra_relacion_bd', link: $this->link, registro_id: $this->registro_id,
            seccion: 'inm_prospecto_ubicacion',params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_integra_relacion_bd, header: $header, ws: $ws);
        }

        $this->link_alta_integra_relacion_bd = $link_integra_relacion_bd;

        return $this->inputs;
    }

    public function integra_relacion_bd(bool $header, bool $ws = false): array|stdClass
    {

        $this->link->beginTransaction();

        $modelo_inm_prospecto_ubicacion = new inm_prospecto_ubicacion($this->link);
        $inm_prospecto_ubicacion = $modelo_inm_prospecto_ubicacion->registro(registro_id: $this->registro_id);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $inm_prospecto_ubicacion, header: $header, ws: $ws);
        }

        $con_rel_agente = new com_rel_agente($this->link);

        $registro['com_agente_id'] = $_POST['com_agente_id'];
        $registro['com_prospecto_id'] = $inm_prospecto_ubicacion['com_prospecto_id'];
        $result = $con_rel_agente->alta_registro(registro: $registro);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header, ws: $ws);
        }


        $registros_prosp['com_agente_id'] = $_POST['com_agente_id'];
        $r_modifica = (new com_prospecto(link: $this->link))->modifica_bd(registro: $registros_prosp,
            id: $inm_prospecto_ubicacion['com_prospecto_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_modifica, header: $header, ws: $ws);
        }

        $registros_prosp['com_agente_id'] = $_POST['com_agente_id'];
        $r_modifica = (new inm_prospecto_ubicacion(link: $this->link))->modifica_bd(registro: $registros_prosp,
            id: $this->registro_id);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_modifica, header: $header, ws: $ws);
        }

        $this->link->commit();

        $accion = 'integra_relacion';
        if(isset($_POST['btn_action_next'])){
            $accion = $_POST['btn_action_next'];
        }

        $params = array();
        if (isset($_GET['pestana_general_actual'])) {
            $params = array('pestana_general_actual' => 'pestanageneral1', 'pestana_actual' => $_GET['pestana_actual']);
        }

        $link_integra_relacion_bd = $this->obj_link->link_con_id(
            accion: $accion, link: $this->link, registro_id: $this->registro_id,
            seccion: 'inm_prospecto_ubicacion',params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_integra_relacion_bd, header: $header,
                ws: $ws);
        }

        if($header) {
            header('Location:' . $link_integra_relacion_bd);
            exit;
        }

        return $result;
    }

    private function init_selects(array $keys_selects, string $key, string $label, int|null $id_selected = -1, int $cols = 6,
                                  bool  $con_registros = true, array $filtro = array(), $disabled = false): array
    {
        $keys_selects = $this->key_select(cols: $cols, con_registros: $con_registros, filtro: $filtro, key: $key,
            keys_selects: $keys_selects, id_selected: $id_selected, label: $label,disabled: $disabled);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        return $keys_selects;
    }

    public function init_selects_inputs(): array{

        $keys_selects = $this->init_selects(keys_selects: array(), key: "com_tipo_prospecto_id", label: "Tipo de Prospecto");
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al integrar selector',data:  $keys_selects);
        }

        $keys_selects = $this->init_selects(keys_selects: $keys_selects, key: "inm_prospecto_ubicacion_id ", label: "Prospecto Ubicacion");
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al integrar selector',data:  $keys_selects);
        }

        return $keys_selects;
    }


    /**
     * @throws FileNotFoundException
     * @throws PdfReaderException
     * @throws InvalidArgumentException
     */
    final public function agrupa_documentos(bool $header, bool $ws = false): array|string
    {
        $documentos = explode(',', $_POST['documentos']);
        $pdfCollection = new PdfCollection();

        foreach ($documentos as $documento) {
            $registro = (new inm_doc_prospecto($this->link))->registro(registro_id: $documento, retorno_obj: true);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener documento', data: $registro, header: $header, ws: $ws);
            }
            $ruta_doc = $this->path_base . "$registro->doc_documento_ruta_relativa";
            $pdfCollection->addPdf($ruta_doc);
        }

        $fpdi = new Fpdi();
        $pdfMerger = new PdfMerger($fpdi);

        $outputPath = 'documentos.pdf';
        $pdfMerger->merge($pdfCollection, $outputPath, PdfMerger::MODE_DOWNLOAD);

        return $documentos;
    }

    public function valida_campos(array $campos): array
    {
        $campos_validos = array('documentos', 'receptor', 'asunto', 'mensaje');
        $campos_faltantes = array_diff($campos_validos, array_keys($campos));
        if (!empty($campos_faltantes)) {
            $mensaje_error = 'Faltan los siguientes campos: ' . implode(', ', $campos_faltantes);
            return $this->errores->error(mensaje: $mensaje_error, data: $campos_faltantes);
        }

        return $campos;
    }

    final public function envia_documentos(bool $header, bool $ws = false): array|string
    {
        $campos_necesarios = $this->valida_campos($_POST);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al validar campos', data: $campos_necesarios,
                header: $header, ws: $ws);
        }

        $validacion = (new _email($this->link))->validar_correo(correo: $campos_necesarios['receptor']);
        if (!$validacion) {
            $mensaje_error = sprintf(_email::ERROR_CORREO_NO_VALIDO, $campos_necesarios['receptor']);
            return $this->retorno_error(mensaje: $mensaje_error, data: $campos_necesarios,
                header: $header, ws: $ws);
        }

        $this->link->beginTransaction();

        $siguiente_view = (new actions())->init_alta_bd();
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener siguiente view', data: $siguiente_view,
                header: $header, ws: $ws);
        }

        $receptor = (new _email($this->link))->receptor(correo: $campos_necesarios['receptor']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener receptor', data: $receptor,
                header: $header, ws: $ws);
        }

        $emisor = (new _email($this->link))->emisor(correo: 'test@ivitec.mx');
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener emisor', data: $emisor,
                header: $header, ws: $ws);
        }

        $mensaje = (new _email($this->link))->mensaje(asunto: $campos_necesarios['asunto'],
            mensaje: $campos_necesarios['mensaje'], emisor: $emisor['not_emisor_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener mensaje', data: $mensaje,
                header: $header, ws: $ws);
        }

        $mensaje_receptor = (new _email($this->link))->mensaje_receptor(mensaje: $mensaje['not_mensaje_id'],
            receptor: $receptor['not_receptor_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener mensaje receptor', data: $mensaje_receptor,
                header: $header, ws: $ws);
        }

        $documentos = explode(',', $campos_necesarios);
        $r_alta_doc_etapa = new stdClass();

        $mensaje_adjuntos = (new _email($this->link))->adjuntos(mensaje: $mensaje['not_mensaje_id'],
            documentos: $documentos);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener adjuntos', data: $mensaje_adjuntos,
                header: $header, ws: $ws);
        }

        print_r($mensaje_adjuntos);
        exit();

        $this->link->commit();

        if ($header) {
            $this->retorno_base(registro_id: $this->registro_id, result: $r_alta_doc_etapa,
                siguiente_view: "documentos", ws: $ws);
        }
        if ($ws) {
            header('Content-Type: application/json');
            echo json_encode($r_alta_doc_etapa, JSON_THROW_ON_ERROR);
            exit;
        }
        $r_alta_doc_etapa->siguiente_view = "documentos";

        return $r_alta_doc_etapa;
    }

    final public function verifica_documentos(bool $header, bool $ws = false): array|string
    {
        $this->link->beginTransaction();

        $siguiente_view = (new actions())->init_alta_bd();
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener siguiente view', data: $siguiente_view,
                header: $header, ws: $ws);
        }

        $documentos = explode(',', $_POST['documentos']);
        $r_alta_doc_etapa = new stdClass();

        foreach ($documentos as $documento) {
            $prospecto = (new inm_prospecto($this->link))->registro(registro_id: $this->registro_id);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener prospecto', data: $prospecto, header: $header, ws: $ws);
            }

            if ($prospecto['inm_prospecto_etapa'] != "VERIFICADO") {
                $registro = (new inm_doc_prospecto($this->link))->registro(registro_id: $documento, retorno_obj: true);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener documento', data: $registro, header: $header, ws: $ws);
                }

                $r_alta_doc_etapa = (new inm_doc_prospecto($this->link))->
                genera_documento_etapa(doc_documento_id: $registro->doc_documento_id, etapa: "VERIFICADO");
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al generar documento etapa',
                        data: $r_alta_doc_etapa, header: $header, ws: $ws);
                }

                $accion = (new inm_prospecto($this->link))->actualiza_etapa(com_prospecto_id: $this->registro_id,
                    etapa: "VERIFICADO");
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al actualizar etapa', data: $accion, header: $header, ws: $ws);
                }
            }

        }

        $this->link->commit();

        if ($header) {
            $this->retorno_base(registro_id: $this->registro_id, result: $r_alta_doc_etapa,
                siguiente_view: "documentos", ws: $ws);
        }
        if ($ws) {
            header('Content-Type: application/json');
            echo json_encode($r_alta_doc_etapa, JSON_THROW_ON_ERROR);
            exit;
        }
        $r_alta_doc_etapa->siguiente_view = "documentos";

        return $r_alta_doc_etapa;
    }


    public function tipos_documentos(bool $header, bool $ws = false): array
    {
        $inm_conf_docs_prospecto = (new _inm_prospecto())->integra_inm_documentos_ubicacion(controler: $this);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar buttons', data: $inm_conf_docs_prospecto, header: $header, ws: $ws);
        }

        $salida['draw'] = count($inm_conf_docs_prospecto);
        $salida['recordsTotal'] = count($inm_conf_docs_prospecto);
        $salida['recordsFiltered'] = count($inm_conf_docs_prospecto);
        $salida['data'] = $inm_conf_docs_prospecto;

        header('Content-Type: application/json');
        echo json_encode($salida);
        exit;
    }

    public function load_html(bool $header, bool $ws = false): array
    {
        $r_modifica = $this->init_modifica();
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $r_modifica, header: $header, ws: $ws);
        }

        $data = (new \gamboamartin\inmuebles\controllers\_inm_prospecto())->inputs_base(controlador: $this);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar datos para front', data: $data,
                header: $header, ws: $ws);
        }

        $base = $this->base_upd(keys_selects: $data->keys_selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $base, header: $header, ws: $ws);
        }

        echo $this->inputs->inm_producto_infonavit_id;
        echo $this->inputs->inm_attr_tipo_credito_id;
        echo $this->inputs->inm_destino_credito_id;
        echo $this->inputs->es_segundo_credito;
        echo $this->inputs->inm_plazo_credito_sc_id;

        exit;
    }

    public function generales(bool $header, bool $ws = false): array|stdClass
    {

        $inm_prospecto = (new _generales())->inm_prospecto(inm_prospecto_id: $this->registro_id, link: $this->link);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al ajusta prospecto', data: $inm_prospecto, header: $header, ws: $ws);
        }


        $this->registro = new stdClass();
        $this->registro->inm_prospecto = $inm_prospecto;


        $inm_conyuge = (new _generales())->inm_conyuge_init();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al al inicializar inm_conyuge', data: $inm_conyuge, header: $header, ws: $ws);
        }

        $existe_conyuge = (new inm_prospecto(link: $this->link))->existe_conyuge(inm_prospecto_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al validar si existe inm_conyuge', data: $existe_conyuge, header: $header, ws: $ws);
        }

        if ($existe_conyuge) {
            $inm_conyuge = (new inm_prospecto(link: $this->link))->inm_conyuge(inm_prospecto_id: $this->registro_id);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inm_conyuge', data: $inm_conyuge, header: $header, ws: $ws);
            }
            $edad = (new calculo())->edad_hoy(fecha_nacimiento: $inm_conyuge->inm_conyuge_fecha_nacimiento);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener edad', data: $edad, header: $header, ws: $ws);
            }
            $inm_conyuge->inm_conyuge_edad = $edad;
            $inm_conyuge->inm_conyuge_edad .= ' AÑOS';

            $inm_conyuge->inm_conyuge_estado_civil = $inm_prospecto->inm_estado_civil_descripcion;
        }


        $nombre_completo = (new _generales())->nombre_completo(name_entidad: 'inm_conyuge', row: $inm_conyuge);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener nombre_completo', data: $nombre_completo, header: $header, ws: $ws);
        }

        $inm_conyuge->inm_conyuge_nombre_completo = $nombre_completo;


        $lugar_fecha_nac = (new _generales())->data_nacimiento(entidad_edo: 'dp_estado', entidad_mun: 'dp_municipio', entidad_name: 'inm_conyuge', row: $inm_conyuge);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener lugar_fecha_nac', data: $lugar_fecha_nac, header: $header, ws: $ws);
        }

        $inm_conyuge->inm_conyuge_lugar_fecha_nac = $lugar_fecha_nac;


        $inm_tipo_beneficiarios = (new inm_tipo_beneficiario(link: $this->link))->registros_activos(retorno_obj: true);

        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_tipo_beneficiarios', data: $inm_tipo_beneficiarios,
                header: $header, ws: $ws);
        }

        $inm_beneficiarios = (new inm_prospecto(link: $this->link))->inm_beneficiarios(inm_prospecto_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_beneficiarios', data: $inm_beneficiarios,
                header: $header, ws: $ws);
        }

        foreach ($inm_tipo_beneficiarios as $indice => $inm_tipo_beneficiario) {
            if (!isset($inm_tipo_beneficiario->inm_beneficiarios)) {
                $inm_tipo_beneficiario->inm_beneficiarios = array();
            }
            foreach ($inm_beneficiarios as $inm_beneficiario) {

                $nombre_completo = (new _generales())->nombre_completo(name_entidad: 'inm_beneficiario', row: $inm_beneficiario);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener nombre_completo', data: $nombre_completo, header: $header, ws: $ws);
                }
                $inm_beneficiario->inm_beneficiario_nombre_completo = $nombre_completo;

                if ((int)$inm_beneficiario->inm_tipo_beneficiario_id === (int)$inm_tipo_beneficiario->inm_tipo_beneficiario_id) {
                    $inm_tipo_beneficiario->inm_beneficiarios[] = $inm_beneficiario;
                }
                $inm_tipo_beneficiarios[$indice] = $inm_tipo_beneficiario;
            }
        }
        $this->registro->inm_conyuge = $inm_conyuge;
        $this->registro->inm_tipo_beneficiarios = $inm_tipo_beneficiarios;


        $inm_referencias = (new inm_prospecto(link: $this->link))->inm_referencias(inm_prospecto_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_referencias', data: $inm_referencias,
                header: $header, ws: $ws);
        }

        foreach ($inm_referencias as $indice => $inm_referencia) {
            $nombre_completo = (new _generales())->nombre_completo(name_entidad: 'inm_referencia_prospecto', row: $inm_referencia);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener nombre_completo', data: $nombre_completo, header: $header, ws: $ws);
            }
            $inm_referencia->inm_referencia_prospecto_nombre_completo = $nombre_completo;
            $inm_referencia->inm_referencia_prospecto_telefono = $inm_referencia->inm_referencia_prospecto_lada;
            $inm_referencia->inm_referencia_prospecto_telefono .= $inm_referencia->inm_referencia_prospecto_numero;

            $inm_referencias[$indice] = $inm_referencia;
        }

        $this->registro->inm_referencias = $inm_referencias;

        return new stdClass();
    }


    /**
     * POR DOCUMENTAR EN WIKI
     * Inicializa el objeto de datos 'datatables' con cinco columnas - Id, Nombre, NSS, RFC y CURP.
     * También establece el filtro en estas columnas para buscar y filtrar en la tabla de datos.
     *
     * @return array Un objeto con dos propiedades 'columns' y 'filtro', que definen las columnas que se mostrarán
     *  en la tabla de datos y los campos a filtrar respectivamente.
     * @version 2.347.3
     *
     */
    private function init_datatable(PDO $link): array|stdClass
    {

        $filtro_agente['adm_usuario.id'] = $_SESSION['usuario_id'];
        $filtro_agente['com_agente.base_completa'] = 'inactivo';
        $existe = (new com_agente(link: $link))->existe(filtro: $filtro_agente);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al insertar prospecto',data:  $existe);
        }

        $columns["inm_prospecto_ubicacion_id"]["titulo"] = "Id";
        $columns["inm_prospecto_ubicacion_ubicacion"]["titulo"] = "Ubicacion";
        $columns["inm_prospecto_ubicacion_nss"]["titulo"] = "NSS Titutal";
        $columns["com_prospecto_razon_social"]["titulo"] = "Titular";
        $columns["inm_co_acreditado_razon_social"]["titulo"] = "Co-Acreditado";

        if(!$existe){
            $columns["com_agente_descripcion"]["titulo"] = "Prospectador";
        }

        $columns["inm_prospecto_ubicacion_fecha_alta"]["titulo"] = "Fecha Alta";
        $columns["inm_status_prospecto_ubicacion_descripcion"]["titulo"] = "Status Prospecto";


        $filtro = array("inm_prospecto_ubicacion.id", "inm_prospecto_ubicacion_ubicacion","com_prospecto.razon_social",
            'inm_prospecto_ubicacion.nss', 'inm_prospecto_ubicacion.fecha_alta', 'com_agente.descripcion',
            'inm_status_prospecto_ubicacion.descripcion');

        $datatables = new stdClass();
        $datatables->columns = $columns;
        $datatables->filtro = $filtro;
        $datatables->menu_active = true;
        $datatables->order_sec = array('inm_status_prospecto_ubicacion.id' => 'ASC','inm_prospecto_ubicacion.id' => 'DESC');

        $datatables->dom = "<'row'<'col-md-12'tr>><'row mt-2'<'col-md-4'l><'col-md-4'i><'col-md-4'p>>";

        return $datatables;
    }

    protected function init_links(): array|string
    {
        $links = $this->obj_link->genera_links(controler: $this);
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al generar links', data: $links);
            print_r($error);
            exit;
        }

        $link = $this->obj_link->get_link(seccion: "inm_prospecto", accion: "modifica_direccion");
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al recuperar link modifica_direccion', data: $link);
            print_r($error);
            exit;
        }
        $this->link_modifica_direccion = $link;

        $link = $this->obj_link->get_link(seccion: "inm_prospecto", accion: "agrupa_documentos");
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al recuperar link agrupa_documentos', data: $link);
            print_r($error);
            exit;
        }
        $this->link_agrupa_documentos = $link;

        $link = $this->obj_link->get_link(seccion: "inm_prospecto", accion: "verifica_documentos");
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al recuperar link verifica_documentos', data: $link);
            print_r($error);
            exit;
        }
        $this->link_verifica_documentos = $link;

        $link = $this->obj_link->get_link(seccion: "inm_prospecto", accion: "envia_documentos");
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al recuperar link envia_documentos', data: $link);
            print_r($error);
            exit;
        }
        $this->link_envia_documentos = $link;

        return $link;
    }

    public function inserta_domicilio(bool $header, bool $ws): array|stdClass
    {
        $domicilio = (new inm_prospecto_ubicacion(link: $this->link))->inserta_domicilio(domicilio: $_POST,
            inm_prospecto_ubicacion_id: $this->registro_id, link: $this->link);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al insertar domicilio', data: $domicilio,
                header: $header, ws: $ws);
        }

        if ($ws) {
            header('Content-Type: application/json');
            echo json_encode($domicilio, JSON_THROW_ON_ERROR);
            exit;
        }

        return $domicilio;
    }

    protected function key_selects_txt(array $keys_selects, int $cols_descripcion = 12): array
    {

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'nombre',
            keys_selects: $keys_selects, place_holder: 'Nombre');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'apellido_paterno',
            keys_selects: $keys_selects, place_holder: 'Apellido Paterno');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'apellido_materno',
            keys_selects: $keys_selects, place_holder: 'Apellido Materno', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'lada_com',
            keys_selects: $keys_selects, place_holder: 'Lada', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'documentos',
            keys_selects: $keys_selects, place_holder: 'Documentos');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'receptor',
            keys_selects: $keys_selects, place_holder: 'Receptor');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'asunto',
            keys_selects: $keys_selects, place_holder: 'Asunto');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'mensaje',
            keys_selects: $keys_selects, place_holder: 'Mensaje');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects['lada_com']->regex = $this->validacion->patterns['lada_html'];

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'numero_com',
            keys_selects: $keys_selects, place_holder: 'Numero Telefono', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects['numero_com']->regex = $this->validacion->patterns['telefono_mx_html'];

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'cel_com',
            keys_selects: $keys_selects, place_holder: 'Celular', required: false);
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

        $keys_selects = (new init())->key_select_txt(cols: 9, key: 'razon_social',
            keys_selects: $keys_selects, place_holder: 'Razon Social');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'nombre_empresa_patron',
            keys_selects: $keys_selects, place_holder: 'Nombre Empresa Patron', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'nrp_nep',
            keys_selects: $keys_selects, place_holder: 'Numero de Registro Patronal', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'lada_nep',
            keys_selects: $keys_selects, place_holder: 'Lada Tel Empresa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'numero_nep',
            keys_selects: $keys_selects, place_holder: 'Numero Tel Empresa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'extension_nep',
            keys_selects: $keys_selects, place_holder: 'Extension Empresa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'rfc',
            keys_selects: $keys_selects, place_holder: 'RFC', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'cp',
            keys_selects: $keys_selects, place_holder: 'CP', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'colonia',
            keys_selects: $keys_selects, place_holder: 'Colonia', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'calle',
            keys_selects: $keys_selects, place_holder: 'Calle', required: false);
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

        $keys_selects = (new init())->key_select_txt(cols: 1, key: 'numero_exterior',
            keys_selects: $keys_selects, place_holder: 'Ext', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 1, key: 'numero_interior',
            keys_selects: $keys_selects, place_holder: 'Int', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'calle_domicilio',
            keys_selects: $keys_selects, place_holder: 'Calle Domicilio', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'numero_exterior_domicilio',
            keys_selects: $keys_selects, place_holder: 'No. Ext Domicilio', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'numero_interior_domicilio',
            keys_selects: $keys_selects, place_holder: 'No. Int Domicilio', required: false);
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

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'etapa',
            keys_selects: $keys_selects, place_holder: 'Etapa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'texto_exterior',
            keys_selects: $keys_selects, place_holder: 'Numero Ext', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }


        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'texto_interior',
            keys_selects: $keys_selects, place_holder: 'Numero Int', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'nss',
            keys_selects: $keys_selects, place_holder: 'NSS');
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'curp',
            keys_selects: $keys_selects, place_holder: 'CURP', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'descuento_pension_alimenticia_dh',
            keys_selects: $keys_selects, place_holder: 'Desc Pension Alimenticia Derecho Habiente', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'descuento_pension_alimenticia_fc',
            keys_selects: $keys_selects, place_holder: 'Desc Pension Alimenticia Co Acreditado', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_credito_solicitado_dh',
            keys_selects: $keys_selects, place_holder: 'Monto Precalificacion ', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'monto_ahorro_voluntario',
            keys_selects: $keys_selects, place_holder: 'Monto Ahorro Voluntario ', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'observaciones',
            keys_selects: $keys_selects, place_holder: 'Observaciones',required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'sub_cuenta',
            keys_selects: $keys_selects, place_holder: 'Sub Cuenta', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'monto_final',
            keys_selects: $keys_selects, place_holder: 'Monto Final', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'folio_registro_publico',
            keys_selects: $keys_selects, place_holder: 'Folio Reg. Pub.', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'descuento',
            keys_selects: $keys_selects, place_holder: 'Descuento', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'puntos',
            keys_selects: $keys_selects, place_holder: 'Puntos', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'adeudo_hipoteca',
            keys_selects: $keys_selects, place_holder: 'Saldo Credito', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'monto_credito',
            keys_selects: $keys_selects, place_holder: 'Monto Credito', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'cuenta_predial',
            keys_selects: $keys_selects, place_holder: 'Cuenta Predial', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'adeudo_predial',
            keys_selects: $keys_selects, place_holder: 'Adeudo Predial', required: false);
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
            keys_selects: $keys_selects, place_holder: 'Cuenta Luz', required: false);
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

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'nivel',
            keys_selects: $keys_selects, place_holder: 'Nivel', required: false);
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

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'numero_notaria',
            keys_selects: $keys_selects, place_holder: 'No. Notaria', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'nombre_notario',
            keys_selects: $keys_selects, place_holder: 'Nombre Notario', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'plaza_notaria',
            keys_selects: $keys_selects, place_holder: 'Plaza Notaria', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4, key: 'numero_escritura',
            keys_selects: $keys_selects, place_holder: 'No. Escritura', required: false);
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

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'telefono_casa',
            keys_selects: $keys_selects, place_holder: 'Telefono de Casa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects['telefono_casa']->regex = $this->validacion->patterns['telefono_mx_html'];

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'correo_empresa',
            keys_selects: $keys_selects, place_holder: 'Correo Empresa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects['correo_empresa']->regex = $this->validacion->patterns['correo_html5'];

        $keys_selects = (new init())->key_select_txt(cols: 2,key: 'numero_credito', keys_selects: $keys_selects,
            place_holder: 'Numero Credito',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2,key: 'mensualidad', keys_selects: $keys_selects,
            place_holder: 'Mensualidad',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'correo_mi_cuenta_infonavit',
            keys_selects: $keys_selects, place_holder: 'Correo Infonavit',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'password_mi_cuenta_infonavit',
            keys_selects: $keys_selects, place_holder: 'Contraseña Infonavit',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12, key: 'liga_red_social',
            keys_selects: $keys_selects, place_holder: 'Liga Red Social', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }
        $keys_selects['liga_red_social']->disabled = true;

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'rfc',
            keys_selects: $keys_selects, place_holder: 'RFC', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'manzana',
            keys_selects: $keys_selects, place_holder: 'Manzana', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 2, key: 'lote',
            keys_selects: $keys_selects, place_holder: 'Lote', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'cuenta_predial',
            keys_selects: $keys_selects, place_holder: 'Cuenta Predial', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'url',
            keys_selects: $keys_selects, place_holder: 'URL Mapa', required: false);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3, key: 'estimacion_avaluo',
            keys_selects: $keys_selects, place_holder: 'Estimación de Avaluo', required: false);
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

    public function modifica(bool $header, bool $ws = false): array|stdClass
    {

        $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template', data: $r_modifica, header: $header, ws: $ws);
        }

        $keys_selects = array();
        $keys_selects = (new \gamboamartin\inmuebles\controllers\_inm_prospecto_ubicacion())->integra_keys_selects_comercial(
            controlador: $this, keys_selects: $keys_selects);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener registro prospecto', data: $keys_selects,
                header: $header, ws: $ws);
        }

        $registro_prospecto = (new inm_prospecto_ubicacion(link: $this->link))->registro(registro_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener registro prospecto', data: $registro_prospecto,
                header: $header, ws: $ws);
        }

        $keys_selects = $this->key_selects_txt(keys_selects: $keys_selects);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al maquetar key_selects', data: $keys_selects);
        }

        $inputs = $this->genera_inputs(keys_selects: $keys_selects);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al obtener inputs', data: $inputs);
        }

        $btn_collapse_all = $this->html->button_para_java(id_css: 'collapse_all', style: 'primary',
            tag: 'Ver/Ocultar Todo');
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al btn_collapse_all', data: $btn_collapse_all, header: $header, ws: $ws);
        }

        $this->buttons['btn_collapse_all'] = $btn_collapse_all;

        $headers = (new \gamboamartin\inmuebles\controllers\_inm_prospecto_ubicacion())->headers_front(controlador: $this);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar headers', data: $headers, header: $header, ws: $ws);
        }

        $fecha_otorgamiento_credito = $this->html->input_fecha(cols: 2, row_upd: $this->row_upd, value_vacio: false,
            name: 'fecha_otorgamiento_credito', place_holder: 'Fecha Credito',
            required: false, value: $this->row_upd->fecha_otorgamiento_credito);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener input', data: $fecha_otorgamiento_credito, header: $header,
                ws: $ws);
        }

        $this->inputs->fecha_otorgamiento_credito = $fecha_otorgamiento_credito;

        $modelo = new com_agente(link: $this->link);
        $columns_ds = array('com_agente_descripcion');
        $in = array();
        $in['llave'] = 'com_tipo_agente.descripcion';
        $in['values'] = array('VENDEDOR','GERENTE VENTAS','PREDETERMINADO');
        $com_agente_cerrador_id = $this->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $this->row_upd->com_agente_cerrador_id, modelo: $modelo, columns_ds: $columns_ds,
            id_css: 'com_agente_cerrador_id', label: 'Cerrador', name: 'com_agente_cerrador_id', in: $in);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $com_agente_cerrador_id,
                header: $header, ws: $ws);
        }

        $this->inputs->com_agente_cerrador_id = $com_agente_cerrador_id;

        $co_acreditados = (new inm_prospecto_ubicacion(link: $this->link))->get_co_acreditados(
            inm_prospecto_ubicacion_id: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener co_acreditados',data:  $co_acreditados, header: $header,ws:  $ws);
        }

        $inm_co_acreditado = new stdClass();
        $inm_co_acreditado->genero_co_acreditado = 'M';
        if(count($co_acreditados) === 1){
            foreach ($co_acreditados[0] AS $co_acred => $value){
                $key_co_acred = "co_acreditado[$co_acred]";
                $inm_co_acreditado->$key_co_acred = $value;

                if($co_acred === 'genero'){
                    $inm_co_acreditado->genero_co_acreditado = $value;
                }
            }
        }

        $headers = (new \gamboamartin\inmuebles\controllers\_inm_prospecto_ubicacion())->frontend_co_acreditado(
            controler: $this, row_upd: $inm_co_acreditado);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al integrar headers',data:  $headers, header: $header,ws:  $ws);
        }

        $class_upd = '_upd_prospecto_ubicacion';
        $conyuge = (new _conyuge())->inputs_conyuge(controler: $this, class_upd: $class_upd);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al integrar inputs de conyuge', data: $conyuge, header: $header, ws: $ws);
        }

        $this->inputs->conyuge = $conyuge;

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);


        $filtro_ubi['inm_prospecto_ubicacion.id'] = $this->registro_id;

        $extra_join['dp_colonia_postal'] = array(
            'key' => 'id',
            'enlace' => 'inm_prospecto_ubicacion',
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

        $data_row = $this->modelo->filtro_and(extra_join: $extra_join, filtro: $filtro_ubi);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $data_row,header: $header,ws: $ws);
        }

        $data_row = $data_row->registros_obj[0];

        $modelo = new dp_estado(link: $this->link);
        $columns_ds = array('dp_estado_descripcion');
        $dp_estado_domicilio_id = $this->html->select_catalogo(cols: 3, con_registros: true,
            id_selected: $data_row->dp_estado_domicilio_id, modelo: $modelo,
            columns_ds: $columns_ds, id_css: 'dp_estado_domicilio_id',
            label: 'Estado Domicilio', name: 'dp_estado_domicilio_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_estado_domicilio_id,header: $header,
                ws:$ws);
        }

        $this->inputs->dp_estado_domicilio_id = $dp_estado_domicilio_id;

        $modelo = new dp_municipio(link: $this->link);
        $columns_ds = array('dp_municipio_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if($data_row->dp_estado_domicilio_id){
            $filtro_select['dp_estado.id'] = $data_row->dp_estado_domicilio_id;
            $con_registro = true;
        }
        $dp_municipio_domicilio_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_municipio_domicilio_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_municipio_domicilio_id', label: 'Municipio Domicilio', name: 'dp_municipio_domicilio_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_municipio_domicilio_id,header: $header,
                ws:$ws);
        }

        $this->inputs->dp_municipio_domicilio_id = $dp_municipio_domicilio_id;

        $modelo = new dp_cp(link: $this->link);
        $columns_ds = array('dp_cp_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if($data_row->dp_municipio_domicilio_id){
            $filtro_select['dp_municipio.id'] = $data_row->dp_municipio_domicilio_id;
            $con_registro = true;
        }
        $dp_cp_domicilio_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_cp_domicilio_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_cp_domicilio_id', label: 'CP Domicilio', name: 'dp_cp_domicilio_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_cp_domicilio_id,header: $header,
                ws:$ws);
        }

        $this->inputs->dp_cp_domicilio_id = $dp_cp_domicilio_id;

        $modelo = new dp_colonia_postal(link: $this->link);
        $columns_ds = array('dp_colonia_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if($data_row->dp_cp_domicilio_id){
            $filtro_select['dp_cp.id'] = $data_row->dp_cp_domicilio_id;
            $con_registro = true;
        }
        $dp_colonia_postal_domicilio_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_colonia_postal_domicilio_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_colonia_postal_domicilio_id', label: 'Colonia Domicilio', name: 'dp_colonia_postal_domicilio_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_colonia_postal_domicilio_id,header: $header,
                ws:$ws);
        }

        $this->inputs->dp_colonia_postal_domicilio_id = $dp_colonia_postal_domicilio_id;

        $filtro_ubi['inm_prospecto_ubicacion.id'] = $this->registro_id;
        $extra_join['dp_colonia_postal'] = array(
            'key' => 'id',
            'enlace' => 'inm_prospecto_ubicacion',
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

        $data_row = $this->modelo->filtro_and(extra_join: $extra_join, filtro: $filtro_ubi);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $data_row,header: $header,ws: $ws);
        }

        $data_row = $data_row->registros_obj[0];

        $modelo = new dp_estado(link: $this->link);
        $columns_ds = array('dp_estado_descripcion');
        $dp_estado_fiscal_id = $this->html->select_catalogo(cols: 3, con_registros: true,
            id_selected: $data_row->dp_estado_fiscal_id, modelo: $modelo,
            columns_ds: $columns_ds, id_css: 'dp_estado_fiscal_id',
            label: 'Estado fiscal', name: 'dp_estado_fiscal_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_estado_fiscal_id,header: $header,
                ws:$ws);
        }

        $this->inputs->dp_estado_fiscal_id = $dp_estado_fiscal_id;

        $modelo = new dp_municipio(link: $this->link);
        $columns_ds = array('dp_municipio_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if($data_row->dp_estado_fiscal_id){
            $filtro_select['dp_estado.id'] = $data_row->dp_estado_fiscal_id;
            $con_registro = true;
        }
        $dp_municipio_fiscal_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_municipio_fiscal_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_municipio_fiscal_id', label: 'Municipio fiscal', name: 'dp_municipio_fiscal_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_municipio_fiscal_id,header: $header,
                ws:$ws);
        }

        $this->inputs->dp_municipio_fiscal_id = $dp_municipio_fiscal_id;

        $modelo = new dp_cp(link: $this->link);
        $columns_ds = array('dp_cp_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if($data_row->dp_municipio_fiscal_id){
            $filtro_select['dp_municipio.id'] = $data_row->dp_municipio_fiscal_id;
            $con_registro = true;
        }
        $dp_cp_fiscal_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_cp_fiscal_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_cp_fiscal_id', label: 'CP fiscal', name: 'dp_cp_fiscal_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_cp_fiscal_id,header: $header,
                ws:$ws);
        }

        $this->inputs->dp_cp_fiscal_id = $dp_cp_fiscal_id;

        $modelo = new dp_colonia_postal(link: $this->link);
        $columns_ds = array('dp_colonia_descripcion');

        $filtro_select = array();
        $con_registro = false;
        if($data_row->dp_cp_fiscal_id){
            $filtro_select['dp_cp.id'] = $data_row->dp_cp_fiscal_id;
            $con_registro = true;
        }
        $dp_colonia_postal_fiscal_id = $this->html->select_catalogo(cols: 3, con_registros: $con_registro,
            id_selected: $data_row->dp_colonia_postal_fiscal_id, modelo: $modelo,
            columns_ds: $columns_ds, filtro: $filtro_select,
            id_css: 'dp_colonia_postal_fiscal_id', label: 'Colonia fiscal', name: 'dp_colonia_postal_fiscal_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_colonia_postal_fiscal_id,header: $header,
                ws:$ws);
        }

        $this->inputs->dp_colonia_postal_fiscal_id = $dp_colonia_postal_fiscal_id;

        $button_convierte_ubicacion = $this->html->button_href(accion: 'convierte_ubicacion',
            etiqueta: 'Convierte Ubicacion', registro_id: $this->registro_id, seccion: 'inm_prospecto_ubicacion',
            style: 'success', styles: array("margin-bottom"=> "10px"));
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar button',
                data: $button_convierte_ubicacion, header: $header, ws: $ws);
        }

        $this->button_convierte_ubicacion = $button_convierte_ubicacion;


        return $r_modifica;
    }

    public function modifica_bd(bool $header, bool $ws): array|stdClass
    {
        //print_r($_POST);exit;
        $this->link->beginTransaction();

        $result_transacciones = (new inm_prospecto_ubicacion(link: $this->link))->transacciones_upd(
            inm_prospecto_ubicacion_id: $this->registro_id);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al ejecutar result_transacciones', data: $result_transacciones,
                header: $header, ws: $ws);
        }

        $result_co_acreditado = $this->modelo->transacciona_co_acreditado(inm_prospecto_ubicacion_id: $this->registro_id,
            link: $this->link);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al modificar inm_prospecto',data:  $result_co_acreditado,
                header: $header,ws:  $ws);
        }

        $datos_retorno = (new _retorno_modifica())->captura(registro_id: $this->registro_id, tabla: $this->tabla);
        $r_modifica = parent::modifica_bd(header: false, ws: false);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al modificar inm_prospecto_ubicacion', data: $r_modifica,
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

    public function modifica_direccion(bool $header, bool $ws = false): array|stdClass
    {
        if (!isset($_POST['dp_calle_pertenece_id'])) {
            return $this->retorno_error(mensaje: 'Error no existe dp_calle_pertenece_id', data: $_POST, header: $header,
                ws: $ws);
        }

        $this->link->beginTransaction();

        $siguiente_view = (new actions())->init_alta_bd();
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener siguiente view', data: $siguiente_view,
                header: $header, ws: $ws);
        }

        if (isset($_POST['btn_action_next'])) {
            unset($_POST['btn_action_next']);
        }

        $modifica = array();
        $modifica['dp_calle_pertenece_id'] = $_POST['dp_calle_pertenece_id'];
        $modifica['texto_exterior'] = $_POST['texto_exterior'];
        $modifica['texto_interior'] = $_POST['texto_interior'];
        $modifica = (new com_direccion(link: $this->link))->modifica_bd(registro: $modifica, id: $_POST['com_direccion_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al modificar com_direccion', data: $modifica,
                header: $header, ws: $ws);
        }

        $this->link->commit();

        if ($header) {
            $this->retorno_base(registro_id: $this->registro_id, result: $modifica,
                siguiente_view: "modifica", ws: $ws);
        }
        if ($ws) {
            header('Content-Type: application/json');
            echo json_encode(array(), JSON_THROW_ON_ERROR);
            exit;
        }

        return $modifica;
    }

    public function lista(bool $header, bool $ws = false): array
    {

        $filtro_agente['adm_usuario.id'] = $_SESSION['usuario_id'];
        $filtro_agente['com_agente.base_completa'] = 'inactivo';
        $existe = (new com_agente(link: $this->link))->existe(filtro: $filtro_agente);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al insertar prospecto',data:  $existe, header: $header,
                ws:$ws);
        }

        if($existe){
            $this->es_agente = true;
        }

        $r_lista = parent::lista($header, $ws); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar datos',data:  $r_lista, header: $header,ws:$ws);
        }

        $status_prospecto_ubicacion = (new inm_status_prospecto_ubicacion(link:$this->link))->registros();
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener regitros de status', data:  $status_prospecto_ubicacion,
                header: $header,ws:$ws);
        }

        $this->status_prospecto_ubicacion = $status_prospecto_ubicacion;

        return $r_lista;
    }

    public function proceso_prospecto_ubicacion(bool $header, bool $ws = false): array|stdClass
    {
        $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $r_modifica,header: $header,ws: $ws);
        }

        $modifica = $this->modifica($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $modifica,header: $header,ws: $ws);
        }

        $documentos = $this->documentos($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $documentos,header: $header,ws: $ws);
        }

        $fotografias = $this->fotografias($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $fotografias,header: $header,ws: $ws);
        }
        
        $integra_relacion = $this->integra_relacion($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $integra_relacion,header: $header,ws: $ws);
        }

        $etapa = $this->etapa($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $etapa,header: $header,ws: $ws);
        }

        $base = $this->base_upd(keys_selects: $this->keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $btn_action_next = $this->html->hidden('btn_action_next', value: 'proceso_prospecto_ubicacion');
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

    public function regenera_curp(bool $header, bool $ws = false): array|string
    {
        $columnas[] = 'inm_prospecto_ubicacion_id';
        $columnas[] = 'inm_prospecto_ubicacion_curp';
        $registros = (new inm_prospecto_ubicacion(link: $this->link))->registros(columnas: $columnas);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener prospectos', data: $registros,
                header: $header, ws: $ws);
        }

        foreach ($registros as $inm_prospecto_ubicacion) {
            $this->link->beginTransaction();
            $nss = trim($inm_prospecto_ubicacion['inm_prospecto_ubicacion_curp']);
            if ($nss === '') {
                $inm_prospecto_ubicacion_upd['curp'] = 'XEXX010101HNEXXXA4';
                $upd = (new inm_prospecto_ubicacion(link: $this->link))->modifica_bd(registro: $inm_prospecto_ubicacion_upd,
                    id: $inm_prospecto_ubicacion['inm_prospecto_ubicacion_id']);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al upd prospecto', data: $upd,
                        header: $header, ws: $ws);
                }
                print_r($upd);

            }
            $this->link->commit();
        }
        exit;
    }

    public function regenera_nombre_completo_valida(bool $header, bool $ws = false): array|string
    {

        $this->link->beginTransaction();
        $regenera = (new inm_prospecto_ubicacion(link: $this->link))->regenera_nombre_completo_valida();
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al regenerar', data: $regenera,
                header: $header, ws: $ws);
        }
        $this->link->commit();
        print_r($regenera);

        exit;
    }

    public function regenera_nss(bool $header, bool $ws = false): array|string
    {
        $columnas[] = 'inm_prospecto_ubicacion_id';
        $columnas[] = 'inm_prospecto_ubicacion_nss';
        $registros = (new inm_prospecto_ubicacion(link: $this->link))->registros(columnas: $columnas);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener prospectos', data: $registros,
                header: $header, ws: $ws);
        }

        foreach ($registros as $inm_prospecto_ubicacion) {
            $this->link->beginTransaction();
            $nss = trim($inm_prospecto_ubicacion['inm_prospecto_ubicacion_nss']);
            if ($nss === '') {
                $inm_prospecto_ubicacion_upd['nss'] = '99999999999';
                $upd = (new inm_prospecto_ubicacion(link: $this->link))->modifica_bd(registro: $inm_prospecto_ubicacion_upd,
                    id: $inm_prospecto_ubicacion['inm_prospecto_ubicacion_id']);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al upd prospecto', data: $upd,
                        header: $header, ws: $ws);
                }
                print_r($upd);

            }
            $this->link->commit();
        }
        exit;
    }

    public function regenera_rel_com_agente(bool $header, bool $ws = false): array|string
    {

        $this->link->beginTransaction();
        $regenera = (new inm_prospecto_ubicacion(link: $this->link))->regenera_agentes_iniciales();
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al regenerar', data: $regenera,
                header: $header, ws: $ws);
        }
        $this->link->commit();
        print_r($regenera);

        exit;
    }

    private function result_inm_prosp(): array|stdClass
    {
        $result = new stdClass();
        $result->registros = array();
        $result->totales = array();

        $table = 'inm_prospecto_ubicacion';

        $filtro_rango = array();
        if(!empty($_POST['fecha_inicio'])){
            $filtro_rango[$table.'.fecha_alta']['valor1'] = $_POST['fecha_inicio'];
        }
        if(!empty($_POST['fecha_fin'])) {
            $filtro_rango[$table . '.fecha_alta']['valor2'] = $_POST['fecha_fin'];
        }

        $filtro_especial = array();

        if(!empty($_POST['id'])){
            $filtro_especial[0]['inm_prospecto_ubicacion.id']['operador'] = '=';
            $filtro_especial[0]['inm_prospecto_ubicacion.id']['valor'] = $_POST['id'];
            $filtro_especial[0]['inm_prospecto_ubicacion.id']['comparacion'] = 'AND';

            //$filtro_text[$table.'.razon_social'] = $_POST['nombre_prospecto_ubicacion'];
        }

        if(!empty($_POST['ubicacion'])){
            $filtro_especial[1]['inm_prospecto_ubicacion_ubicacion']['operador'] = 'LIKE';
            $filtro_especial[1]['inm_prospecto_ubicacion_ubicacion']['valor'] = '%'.$_POST['ubicacion'].'%';
            $filtro_especial[1]['inm_prospecto_ubicacion_ubicacion']['comparacion'] = 'AND';

            //$filtro_text[$table.'.razon_social'] = $_POST['nombre_prospecto_ubicacion'];
        }

        if(!empty($_POST['nss'])){
            $filtro_especial[2][$table.'.nss']['operador'] = 'LIKE';
            $filtro_especial[2][$table.'.nss']['valor'] = '%'.$_POST['nss'].'%';
            $filtro_especial[2][$table.'.nss']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        if(!empty($_POST['nombre_prospecto_ubicacion'])){
            $filtro_especial[3]['com_prospecto'.'.razon_social']['operador'] = 'LIKE';
            $filtro_especial[3]['com_prospecto'.'.razon_social']['valor'] = '%'.$_POST['nombre_prospecto_ubicacion'].'%';
            $filtro_especial[3]['com_prospecto'.'.razon_social']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        if(!empty($_POST['nombre_co_acreditado_prospecto_ubicacion'])){
            $filtro_especial[4]['inm_co_acreditado_razon_social']['operador'] = 'LIKE';
            $filtro_especial[4]['inm_co_acreditado_razon_social']['valor'] = '%'.$_POST['nombre_co_acreditado_prospecto_ubicacion'].'%';
            $filtro_especial[4]['inm_co_acreditado_razon_social']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        if(!empty($_POST['agente'])){
            $filtro_especial[5]['com_agente.descripcion']['operador'] = 'LIKE';
            $filtro_especial[5]['com_agente.descripcion']['valor'] = '%'.$_POST['agente'].'%';
            $filtro_especial[5]['com_agente.descripcion']['comparacion'] = 'AND';

            //$filtro_text['com_agente.descripcion'] = $_POST['agente'];
        }

        $in = array();
        if(!empty($_POST['inm_status_prospecto_ubicacion'])){
            $array = explode(",", $_POST['inm_status_prospecto_ubicacion']);
            $in['llave'] = 'inm_status_prospecto_ubicacion.descripcion';
            $in['values'] = $array;
        }

        /*$columnas_totales[] = 'inm_prospecto_ubicacion_sub_total_base';
        $columnas_totales[] = 'inm_prospecto_ubicacion_total_descuento';
        $columnas_totales[] = 'inm_prospecto_ubicacion_total_traslados';
        $columnas_totales[] = 'inm_prospecto_ubicacion_total_retenciones';
        $columnas_totales[] = 'inm_prospecto_ubicacion_total';*/

        $result = (new inm_prospecto_ubicacion(link: $this->link))->filtro_and(filtro_especial: $filtro_especial,
            filtro_rango: $filtro_rango, in: $in);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al obtener prospecto_ubicacions', data: $result);
        }

        return $result;
    }
    
    final public function subir_documento(bool $header, bool $ws = false)
    {
        $inm_prospecto = (new inm_prospecto_ubicacion(link: $this->link))->registro(registro_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_prospecto', data: $inm_prospecto,
                header: $header, ws: $ws);
        }

        $inm_conf_docs_prospecto = (new inm_conf_docs_prospecto_ubicacion(link: $this->link))->filtro_and(
            columnas: ['doc_tipo_documento_id'],
            filtro: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto', data: $inm_conf_docs_prospecto,
                header: $header, ws: $ws);
        }

        $this->inputs = new stdClass();

        $filtro['inm_prospecto_ubicacion.id'] = $this->registro_id;
        $inm_prospecto_id = (new inm_prospecto_ubicacion_html(html: $this->html_base))->select_inm_prospecto_ubicacion_id(
            cols: 12, con_registros: true, id_selected: $this->registro_id, link: $this->link, filtro: $filtro);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_prospecto_ubicacion_id  = $inm_prospecto_id;

        $doc_ids = array_map(function ($registro) {
            return $registro['doc_tipo_documento_id'];
        }, $inm_conf_docs_prospecto->registros);

        $doc_tipos_documentos = array();

        if (count($doc_ids) > 0) {
            $doc_tipos_documentos = (new _doctos())->documentos_de_prospecto_ubicacion(inm_prospecto_ubicacion_id: $this->registro_id,
                link: $this->link, todos: false, tipos_documentos: $doc_ids);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener tipos de documento', data: $doc_tipos_documentos,
                    header: $header, ws: $ws);
            }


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
        if(isset($_GET['pestana_general_actual'])) {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => $_GET['pestana_actual']);
        }
        $link_alta_doc = $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_doc_prospecto_ubicacion',
            params: $params);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al generar link', data: $link_alta_doc, header: $header, ws: $ws);
        }

        $this->link_inm_doc_prospecto_alta_bd = $link_alta_doc;

        $retorno = 'documentos';
        if(isset($_GET['pestana_general_actual'])){
            $retorno = 'proceso_prospecto_ubicacion';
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

    public function valida_prioridad(bool $header, bool $ws = false)
    {
        $inm_prospecto_ubicacion_id = (new inm_prospecto_ubicacion(link: $this->link))->valida_prioridad_campo($_GET);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_ubicacion_id, header: $header, ws: $ws);
        }

        if ($ws) {
            header('Content-Type: application/json');
            echo json_encode($inm_prospecto_ubicacion_id, JSON_THROW_ON_ERROR);
            exit;
        }

        return $inm_prospecto_ubicacion_id;
    }


    private function genera_archivo_contrato(array $registro, array $keys, string $ruta_plantilla,
                                               string $ruta_salida): string|array|stdClass
    {
        if (!file_exists($ruta_plantilla)) {
            return $this->error->error(mensaje: 'Error no existe la plantilla Word en: ' . $ruta_plantilla,
                data: $ruta_plantilla);
        }

        try {
            $template = new TemplateProcessor($ruta_plantilla);
            foreach ($keys as $key) {
                $value = trim((string)($registro[$key] ?? ''));
                if ($key === 'inm_ubicacion_ubicacion_completa') {
                    $value = ucwords(strtolower($value));
                }
                $template->setValue($key, $value);
            }
            $template->saveAs($ruta_salida);
        } catch (Throwable $e) {
            return $this->error->error(mensaje: 'Error al generar documento de contrato', data: $e->getMessage());
        }

        if (!file_exists($ruta_salida)) {
            return $this->error->error(mensaje: 'Error el documento de contrato generado no existe',
                data: $ruta_salida);
        }

        return $ruta_salida;
    }

    public function genera_contrato_individual(bool $header, bool $ws = false): array|string
    {
        if ((int)$this->registro_id <= 0) {
            return $this->retorno_error(mensaje: 'Error registro_id es requerido para generar el documento Word',
                data: $this->registro_id, header: $header, ws: $ws);
        }

        $modelo = new inm_prospecto_ubicacion(link: $this->link);
        $registro_prospecto = $modelo->registro(registro_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener el registro de inm_prospecto_ubicacion',
                data: $registro_prospecto, header: $header, ws: $ws);
        }

        $nombre_propietario = trim(implode(' ', array_filter([
            $registro_prospecto['inm_prospecto_ubicacion_nombre'] ?? '',
            $registro_prospecto['inm_prospecto_ubicacion_apellido_paterno'] ?? '',
            $registro_prospecto['inm_prospecto_ubicacion_apellido_materno'] ?? ''
        ])));
        $ubicacion = implode(' ', array_filter([
            $registro_prospecto['inm_prospecto_ubicacion_calle'] ?? '',
            $registro_prospecto['inm_prospecto_ubicacion_numero_exterior'] ?? '',
            $registro_prospecto['inm_prospecto_ubicacion_numero_interior'] ?? '',
            $registro_prospecto['dp_colonia_descripcion'] ?? '',
            $registro_prospecto['dp_cp_descripcion'] ?? '',
            $registro_prospecto['dp_municipio_descripcion'] ?? '',
            $registro_prospecto['dp_estado_descripcion'] ?? '',
            $registro_prospecto['dp_pais_descripcion'] ?? ''
        ]));
        $razon_social = trim((string)($registro_prospecto['inm_prospecto_ubicacion_razon_social'] ?? ''));
        if ($razon_social === '') {
            $razon_social = $nombre_propietario;
        }
        $celular = trim((string)($registro_prospecto['inm_prospecto_ubicacion_cel_com'] ?? ''));
        if ($celular === '') {
            $celular = $registro_prospecto['com_prospecto_telefono'] ?? '';
        }
        $correo = trim((string)($registro_prospecto['inm_prospecto_ubicacion_correo_com'] ?? ''));
        if ($correo === '') {
            $correo = $registro_prospecto['com_prospecto_correo'] ?? '';
        }
        $registro = [
            'inm_ubicacion_id' => $this->registro_id,
            'inm_ubicacion_razon_social' => $razon_social,
            'inm_ubicacion_rfc' => $registro_prospecto['inm_prospecto_ubicacion_rfc'] ?? '',
            'inm_ubicacion_curp' => $registro_prospecto['inm_prospecto_ubicacion_curp'] ?? '',
            'inm_ubicacion_ubicacion_completa' => $ubicacion,
            'inm_ubicacion_cel_com' => $celular,
            'inm_ubicacion_correo_com' => $correo,
            'inm_ubicacion_domicilio_completo' => '',
            'inm_ubicacion_folio_registro_publico' => '',
            'inm_ubicacion_numero_escritura' => '',
            'inm_ubicacion_numero_notaria' => '',
            'inm_ubicacion_nombre_notario' => '',
            'inm_ubicacion_plaza_notaria' => '',
            'inm_ubicacion_valor_adquisicion' => '',
            'inm_ubicacion_fecha_otorgamiento_credito' =>
                $registro_prospecto['inm_prospecto_ubicacion_fecha_otorgamiento_credito'] ?? '',
            'inm_ubicacion_numero_credito' => $registro_prospecto['inm_prospecto_ubicacion_numero_credito'] ?? '',
            'inm_ubicacion_cuenta_predial' => $registro_prospecto['inm_prospecto_ubicacion_cuenta_predial'] ?? '',
            'inm_prototipo_descripcion' => $registro_prospecto['inm_prototipo_descripcion'] ?? '',
            'inm_ubicacion_adeudo_agua' => $registro_prospecto['inm_prospecto_ubicacion_adeudo_agua'] ?? 0,
            'inm_ubicacion_adeudo_predial' => $registro_prospecto['inm_prospecto_ubicacion_adeudo_predial'] ?? 0,
            'inm_ubicacion_adeudo_hipoteca' => $registro_prospecto['inm_prospecto_ubicacion_adeudo_hipoteca'] ?? 0,
            'inm_ubicacion_monto_devolucion' => $registro_prospecto['inm_prospecto_ubicacion_monto_devolucion'] ?? 0,
            'inm_estado_civil_descripcion' => $registro_prospecto['inm_estado_civil_descripcion'] ?? '',
            'bn_cuenta_cuenta' => '',
            'bn_sucursal_descripcion' => '',
            'inm_transferencia_transferencia' => ''
        ];

        $co_acreditados = $modelo->get_co_acreditados(inm_prospecto_ubicacion_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener co-acreditados', data: $co_acreditados,
                header: $header, ws: $ws);
        }
        $tiene_co_acreditado = count($co_acreditados) > 0;
        if ($tiene_co_acreditado) {
            $co_acreditado = $co_acreditados[0];
            $registro['inm_co_acreditado_razon_social'] = trim(implode(' ', array_filter([
                $co_acreditado['nombre'] ?? '',
                $co_acreditado['apellido_paterno'] ?? '',
                $co_acreditado['apellido_materno'] ?? ''
            ])));
            $registro['inm_co_acreditado_celular'] = $co_acreditado['celular'] ?? '';
            $registro['inm_co_acreditado_correo'] = $co_acreditado['correo'] ?? '';
        }

        $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre',
            'octubre', 'noviembre', 'diciembre'];
        $dia = date('d');
        $mes = $meses[(int)date('n') - 1];
        $anio = date('Y');
        $fecha = "$dia de $mes de $anio";
        $ts = date('Ymd_His');
        $nombre_seguro = preg_replace('/[^A-Za-z0-9._-]+/u', '_', $razon_social) ?: 'prospecto';
        $tiene_devolucion = (float)$registro['inm_ubicacion_monto_devolucion'] > 0;
        $tipo = $tiene_co_acreditado ? 'CORRESIDENCIAL' : 'INDIVIDUAL';
        $base_plantilla = "templates/CONTRATOS ARZEK/$tipo/";
        $base_cliente = $base_plantilla . 'CLIENTE/';
        $archivos = [];
        $defs = [];

        $registro['fecha_texto'] = $fecha;
        $defs[] = [
            'plantilla' => $base_plantilla . "CONTRATO ARZEK $tipo.docx",
            'nombre' => "CONTRATO ARZEK {$nombre_seguro}_{$ts}.docx",
            'interno' => 'CONTRATO ARZEK.docx',
            'keys' => $tiene_co_acreditado
                ? ['inm_ubicacion_razon_social', 'inm_estado_civil_descripcion', 'inm_ubicacion_ubicacion_completa',
                    'inm_ubicacion_domicilio_completo', 'inm_ubicacion_cel_com', 'inm_co_acreditado_celular',
                    'inm_ubicacion_correo_com', 'inm_co_acreditado_correo', 'inm_co_acreditado_razon_social',
                    'fecha_texto']
                : ['inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa', 'inm_ubicacion_cel_com',
                    'inm_ubicacion_correo_com', 'fecha_texto']
        ];

        $registro['suma_adeudo'] = (float)$registro['inm_ubicacion_adeudo_agua']
            + (float)$registro['inm_ubicacion_adeudo_predial'];
        $formatter = new \NumberFormatter('es', \NumberFormatter::SPELLOUT);
        $pesos = floor($registro['suma_adeudo']);
        $centavos = round(($registro['suma_adeudo'] - $pesos) * 100);
        $registro['suma_adeudo_texto'] = sprintf('%s pesos %02d/100 M.N.',
            ucfirst($formatter->format($pesos)), $centavos);
        $registro['fecha_texto'] = strtoupper($fecha);
        $defs[] = [
            'plantilla' => $base_cliente . 'ANEXO A.docx',
            'nombre' => "ANEXO A {$nombre_seguro}_{$ts}.docx",
            'interno' => 'ANEXO A.docx',
            'keys' => array_merge(['inm_ubicacion_id', 'inm_ubicacion_razon_social', 'inm_ubicacion_rfc',
                'inm_ubicacion_curp', 'inm_ubicacion_ubicacion_completa', 'inm_ubicacion_folio_registro_publico',
                'inm_ubicacion_numero_escritura', 'inm_ubicacion_numero_notaria', 'inm_ubicacion_nombre_notario',
                'inm_ubicacion_valor_adquisicion', 'inm_ubicacion_fecha_otorgamiento_credito',
                'inm_ubicacion_numero_credito', 'inm_ubicacion_cuenta_predial', 'inm_prototipo_descripcion',
                'inm_ubicacion_adeudo_agua', 'inm_ubicacion_adeudo_predial', 'suma_adeudo', 'suma_adeudo_texto',
                'fecha_texto'], $tiene_co_acreditado
                ? ['inm_co_acreditado_razon_social', 'inm_estado_civil_descripcion'] : [])
        ];

        $registro['fecha_texto'] = $fecha;
        $monto = (float)$registro['inm_ubicacion_adeudo_hipoteca'];
        $pesos = floor($monto);
        $centavos = round(($monto - $pesos) * 100);
        $registro['adeudo_hipoteca_texto'] = sprintf('%s pesos %02d/100 M.N.',
            ucfirst($formatter->format($pesos)), $centavos);
        $defs[] = [
            'plantilla' => $base_cliente . 'ANEXO B.docx',
            'nombre' => "ANEXO B {$nombre_seguro}_{$ts}.docx",
            'interno' => 'ANEXO B.docx',
            'keys' => array_merge(['inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura',
                'inm_ubicacion_numero_notaria', 'inm_ubicacion_nombre_notario', 'inm_ubicacion_plaza_notaria',
                'inm_ubicacion_fecha_otorgamiento_credito', 'inm_ubicacion_numero_credito',
                'inm_ubicacion_cuenta_predial', 'inm_ubicacion_cel_com', 'inm_ubicacion_correo_com',
                'inm_ubicacion_domicilio_completo', 'inm_ubicacion_adeudo_hipoteca', 'adeudo_hipoteca_texto',
                'fecha_texto'], $tiene_co_acreditado
                ? ['inm_co_acreditado_celular', 'inm_co_acreditado_correo', 'inm_co_acreditado_razon_social',
                    'inm_estado_civil_descripcion'] : [])
        ];

        $registro['fecha_texto'] = strtoupper($fecha);
        $registro['fecha_actual'] = $fecha;
        if ($tiene_devolucion) {
            $monto = (float)$registro['inm_ubicacion_monto_devolucion'];
            $pesos = floor($monto);
            $centavos = round(($monto - $pesos) * 100);
            $registro['monto_devolucion_texto'] = sprintf('%s pesos %02d/100 M.N.',
                ucfirst($formatter->format($pesos)), $centavos);
            $plantilla_c = 'ANEXO C.docx';
            $nombre_c = "ANEXO C {$nombre_seguro}_{$ts}.docx";
            $keys_c = ['inm_ubicacion_id', 'inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura',
                'inm_ubicacion_numero_notaria', 'inm_ubicacion_nombre_notario', 'inm_ubicacion_cuenta_predial',
                'fecha_texto', 'fecha_actual', 'inm_ubicacion_monto_devolucion', 'monto_devolucion_texto',
                'bn_cuenta_cuenta', 'bn_sucursal_descripcion', 'inm_transferencia_transferencia'];
        } else {
            $plantilla_c = 'ANEXO C SIN DEVOLUCION.docx';
            $nombre_c = "ANEXO C SIN DEVOLUCION {$nombre_seguro}_{$ts}.docx";
            $keys_c = ['inm_ubicacion_id', 'inm_ubicacion_razon_social', 'inm_ubicacion_ubicacion_completa',
                'inm_ubicacion_folio_registro_publico', 'inm_ubicacion_numero_escritura',
                'inm_ubicacion_numero_notaria', 'inm_ubicacion_nombre_notario',
                'inm_ubicacion_cuenta_predial', 'fecha_texto'];
        }
        if ($tiene_co_acreditado) {
            $keys_c = array_merge($keys_c, ['inm_co_acreditado_razon_social', 'inm_estado_civil_descripcion']);
        }
        $defs[] = [
            'plantilla' => $base_cliente . $plantilla_c,
            'nombre' => $nombre_c,
            'interno' => $plantilla_c,
            'keys' => $keys_c
        ];

        foreach ($defs as $def) {
            $ruta_salida = trim($this->path_base . 'archivos/temporales/' . $def['nombre']);
            $archivo = $this->genera_archivo_contrato($registro, $def['keys'],
                trim($this->path_base . $def['plantilla']), $ruta_salida);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar documento de contrato', data: $archivo,
                    header: $header, ws: $ws);
            }
            $archivos[$def['interno']] = $archivo;
        }

        $zip_nombre = "CONTRATO {$nombre_seguro} (" . strtolower($tipo) . ').zip';
        $zip_ruta = trim($this->path_base . 'archivos/temporales/' . $zip_nombre);
        $zip = new \ZipArchive();
        if ($zip->open($zip_ruta, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return $this->retorno_error(mensaje: 'Error al crear el archivo ZIP en: ' . $zip_ruta,
                data: $zip_ruta, header: $header, ws: $ws);
        }
        foreach ($archivos as $nombre_interno => $ruta_archivo) {
            if (!$zip->addFile($ruta_archivo, $nombre_interno)) {
                $zip->close();
                return $this->retorno_error(mensaje: 'Error al agregar documento al archivo ZIP',
                    data: $ruta_archivo, header: $header, ws: $ws);
            }
        }
        if (!$zip->close() || !file_exists($zip_ruta)) {
            return $this->retorno_error(mensaje: 'Error al cerrar el archivo ZIP', data: $zip_ruta,
                header: $header, ws: $ws);
        }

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

        unlink($zip_ruta);
        foreach ($archivos as $ruta_archivo) {
            unlink($ruta_archivo);
        }

        exit;
    }
}
