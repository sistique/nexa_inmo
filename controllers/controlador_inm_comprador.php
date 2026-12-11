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
use gamboamartin\banco\models\bn_cuenta;
use gamboamartin\cat_sat\models\cat_sat_moneda;
use gamboamartin\cat_sat\models\cat_sat_tipo_de_comprobante;
use gamboamartin\cat_sat\models\cat_sat_tipo_relacion;
use gamboamartin\cat_sat\models\cat_sat_uso_cfdi;
use gamboamartin\comercial\models\com_agente;
use gamboamartin\comercial\models\com_producto;
use gamboamartin\comercial\models\com_sucursal;
use gamboamartin\comercial\models\com_tipo_cambio;
use gamboamartin\compresor\compresor;
use gamboamartin\direccion_postal\models\dp_estado;
use gamboamartin\direccion_postal\models\dp_municipio;
use gamboamartin\administrador\models\adm_usuario;
use gamboamartin\errores\errores;
use gamboamartin\facturacion\models\fc_complemento_pago;
use gamboamartin\facturacion\models\fc_csd;
use gamboamartin\documento\models\doc_documento;
use gamboamartin\facturacion\models\fc_docto_relacionado;
use gamboamartin\facturacion\models\fc_factura;
use gamboamartin\facturacion\models\fc_nc_rel;
use gamboamartin\facturacion\models\fc_nota_credito;
use gamboamartin\facturacion\models\fc_pago;
use gamboamartin\facturacion\models\fc_pago_pago;
use gamboamartin\facturacion\models\fc_partida;
use gamboamartin\facturacion\models\fc_partida_cp;
use gamboamartin\facturacion\models\fc_partida_nc;
use gamboamartin\facturacion\models\fc_relacion_nc;
use gamboamartin\inmuebles\html\_base;
use gamboamartin\inmuebles\html\inm_comprador_html;
use gamboamartin\inmuebles\html\inm_notaria_html;
use gamboamartin\inmuebles\html\inm_referencia_html;
use gamboamartin\inmuebles\html\inm_status_comprador_html;
use gamboamartin\inmuebles\models\_base_paquete;
use gamboamartin\inmuebles\models\_dropbox;
use gamboamartin\inmuebles\models\_email;
use gamboamartin\inmuebles\models\_inm_comprador;
use gamboamartin\inmuebles\models\_inm_prospecto;
use gamboamartin\inmuebles\models\_upd_prospecto;
use gamboamartin\inmuebles\models\inm_avaluo;
use gamboamartin\inmuebles\models\inm_beneficiario;
use gamboamartin\inmuebles\models\inm_bitacora_status_comprador;
use gamboamartin\inmuebles\models\inm_comision;
use gamboamartin\inmuebles\models\inm_comprador;
use gamboamartin\inmuebles\models\inm_conf_docs_comprador;
use gamboamartin\inmuebles\models\inm_conf_docs_ubicacion;
use gamboamartin\inmuebles\models\inm_doc_comprador;
use gamboamartin\inmuebles\models\inm_doc_ubicacion;
use gamboamartin\inmuebles\models\inm_co_acreditado;
use gamboamartin\inmuebles\models\inm_escritura;
use gamboamartin\inmuebles\models\inm_firma;
use gamboamartin\inmuebles\models\inm_nacionalidad;
use gamboamartin\inmuebles\models\inm_ocupacion;
use gamboamartin\inmuebles\models\inm_referencia;
use gamboamartin\inmuebles\models\inm_rel_beneficiario_comprador;
use gamboamartin\inmuebles\models\inm_rel_cheque_comprador;
use gamboamartin\inmuebles\models\inm_rel_doc_cheque;
use gamboamartin\inmuebles\models\inm_rel_doc_transferencia;
use gamboamartin\inmuebles\models\inm_rel_efectivo_comprador;
use gamboamartin\inmuebles\models\inm_rel_referencia_comprador;
use gamboamartin\inmuebles\models\inm_rel_referencia_prospecto;
use gamboamartin\inmuebles\models\inm_rel_cliente_valuador;
use gamboamartin\inmuebles\models\inm_rel_comision_comprador;
use gamboamartin\inmuebles\models\inm_rel_comprador_com_cliente;
use gamboamartin\inmuebles\models\inm_rel_transferencia_comprador;
use gamboamartin\inmuebles\models\inm_rel_ubi_comp;
use gamboamartin\inmuebles\models\inm_rel_usuario_emisor;
use gamboamartin\inmuebles\models\inm_status_comprador;
use gamboamartin\inmuebles\models\inm_status_prospecto;
use gamboamartin\inmuebles\models\inm_tipo_beneficiario;
use gamboamartin\inmuebles\models\inm_ubicacion;
use gamboamartin\notificaciones\models\not_emisor;
use gamboamartin\notificaciones\models\not_mensaje;
use gamboamartin\notificaciones\models\not_receptor;
use gamboamartin\notificaciones\models\not_rel_mensaje;
use gamboamartin\plugins\exportador;
use gamboamartin\system\_ctl_base;
use gamboamartin\system\links_menu;
use gamboamartin\template\html;
use gamboamartin\validacion\validacion;
use html\com_agente_html;
use html\doc_tipo_documento_html;
use html\dp_estado_html;
use html\dp_municipio_html;
use NumberFormatter;
use PDO;
use setasign\Fpdi\Fpdi;
use stdClass;

class controlador_inm_comprador extends _ctl_base {

    use _registro_proceso;

    public array $comprobante_exento = array();
    public array $xml_exento = array();
    public array $inm_ubicaciones = array();
    public array $buttons_proceso_ubicacion = array();
    public array $inm_clientes_valuadores = array();
    public array $inm_co_acreditados = array();
    public array $inm_comisiones = array();
    public array $inm_conf_docs_comprador = array();
    public array $etapas = array();

    public array $cheques = array();
    public array $transferencias = array();
    public array $efectivos = array();
    public bool $existe_valuador = false;

    public string $buttons_base = '';
    public string $receptor = '';
    public string $asunto_avaluo = '';
    public string $mensaje_avaluo = '';

    public string $button_descarga_expediente = '';
    public string $link_documento_bd ='';
    public string $link_exportar_xls ='';
    public string $link_envia_correo_bd ='';
    public string $link_inm_doc_comprador_alta_bd = '';
    public string $link_alta_bitacora = '';

    public string $link_rel_ubi_comp_alta_bd = '';
    public string $link_inm_firma_alta_bd = '';
    public string $link_genera_factura_bd = '';

    /**/
    public string $link_ingresado_bd = '';
    public string $link_autorizado_bd = '';
    public string $link_por_firmar_bd = '';
    public string $link_escriturado_bd = '';
    public string $link_cotejado_bd = '';
    public string $link_cobrado_bd = '';
    public string $link_cancelado_bd = '';
    public string $link_nota_credito_bd = '';
    public string $link_complemento_pago_bd = '';

    /**/
    public string $link_inm_avaluo_alta_bd = '';
    public string $link_inm_escritura_alta_bd = '';
    public string $link_inm_rel_cliente_valuador_alta_bd = '';
    public string $link_inm_rel_co_acred_alta_bd = '';
    public string $link_asigna_nuevo_co_acreditado_bd = '';
    
    /* DOCUMENTO AVALUO */
    public string $descripcion_doc_comprador = '';
    public string $button_inm_doc_comprador_descarga = '';
    public string $button_inm_doc_comprador_descarga_zip = '';
    public string $button_inm_doc_comprador_vista_previa = '';
    public string $button_inm_doc_comprador_elimina_bd = '';

    public string $descripcion_doc_ubicacion_escritura = '';
    public string $button_inm_doc_ubicacion_escritura_descarga = '';
    public string $button_inm_doc_ubicacion_escritura_descarga_zip = '';
    public string $button_inm_doc_ubicacion_escritura_vista_previa = '';
    public string $button_inm_doc_ubicacion_escritura_elimina_bd = '';

    /* DOCUMENTO AUTORIZADO */
    public string $descripcion_sic = '';
    public string $button_inm_doc_comprador_descarga_sic = '';
    public string $button_inm_doc_comprador_descarga_zip_sic = '';
    public string $button_inm_doc_comprador_vista_previa_sic = '';
    public string $button_inm_doc_comprador_elimina_bd_sic = '';


    public string $descripcion_constancia_credito = '';
    public string $button_inm_doc_comprador_descarga_constancia_credito = '';
    public string $button_inm_doc_comprador_descarga_zip_constancia_credito = '';
    public string $button_inm_doc_comprador_vista_previa_constancia_credito = '';
    public string $button_inm_doc_comprador_elimina_bd_constancia_credito = '';

    /* DOCUMENTO POR FIRMAR */
    public string $descripcion_anexos = '';
    public string $button_inm_doc_comprador_descarga_anexos = '';
    public string $button_inm_doc_comprador_descarga_zip_anexos = '';
    public string $button_inm_doc_comprador_vista_previa_anexos = '';
    public string $button_inm_doc_comprador_elimina_bd_anexos = '';


    public string $descripcion_instruccion_credito = '';
    public string $button_inm_doc_comprador_descarga_instruccion_credito = '';
    public string $button_inm_doc_comprador_descarga_zip_instruccion_credito = '';
    public string $button_inm_doc_comprador_vista_previa_instruccion_credito = '';
    public string $button_inm_doc_comprador_elimina_bd_instruccion_credito = '';

    
    public string $descripcion_notificacion_descuento = '';
    public string $button_inm_doc_comprador_descarga_notificacion_descuento = '';
    public string $button_inm_doc_comprador_descarga_zip_notificacion_descuento = '';
    public string $button_inm_doc_comprador_vista_previa_notificacion_descuento = '';
    public string $button_inm_doc_comprador_elimina_bd_notificacion_descuento = '';

    public string $descripcion_notificacion_descuento_sec = '';
    public string $button_inm_doc_comprador_descarga_notificacion_descuento_sec = '';
    public string $button_inm_doc_comprador_descarga_zip_notificacion_descuento_sec = '';
    public string $button_inm_doc_comprador_vista_previa_notificacion_descuento_sec = '';
    public string $button_inm_doc_comprador_elimina_bd_notificacion_descuento_sec = '';

    
    public string $descripcion_isr_notaria = '';
    public string $button_inm_doc_comprador_descarga_isr_notaria = '';
    public string $button_inm_doc_comprador_descarga_zip_isr_notaria = '';
    public string $button_inm_doc_comprador_vista_previa_isr_notaria = '';
    public string $button_inm_doc_comprador_elimina_bd_isr_notaria = '';
    
    
    public string $descripcion_isr = '';
    public string $button_inm_doc_comprador_descarga_isr = '';
    public string $button_inm_doc_comprador_descarga_zip_isr = '';
    public string $button_inm_doc_comprador_vista_previa_isr = '';
    public string $button_inm_doc_comprador_elimina_bd_isr = '';



    /* DOCUMENTO ESCRITURADO */
    public string $descripcion_validacion_poder = '';
    public string $button_inm_doc_comprador_descarga_validacion_poder = '';
    public string $button_inm_doc_comprador_descarga_zip_validacion_poder = '';
    public string $button_inm_doc_comprador_vista_previa_validacion_poder = '';
    public string $button_inm_doc_comprador_elimina_bd_validacion_poder = '';


    public string $descripcion_acuse_patron = '';
    public string $button_inm_doc_comprador_descarga_acuse_patron = '';
    public string $button_inm_doc_comprador_descarga_zip_acuse_patron = '';
    public string $button_inm_doc_comprador_vista_previa_acuse_patron = '';
    public string $button_inm_doc_comprador_elimina_bd_acuse_patron = '';


    public string $descripcion_escritura = '';
    public string $button_inm_doc_comprador_descarga_escritura = '';
    public string $button_inm_doc_comprador_descarga_zip_escritura = '';
    public string $button_inm_doc_comprador_vista_previa_escritura = '';
    public string $button_inm_doc_comprador_elimina_bd_escritura = '';

    /* DOCUMENTO COTEJADO */
    public string $descripcion_confirmacion_cotejo = '';
    public string $button_inm_doc_comprador_descarga_confirmacion_cotejo = '';
    public string $button_inm_doc_comprador_descarga_zip_confirmacion_cotejo = '';
    public string $button_inm_doc_comprador_vista_previa_confirmacion_cotejo = '';
    public string $button_inm_doc_comprador_elimina_bd_confirmacion_cotejo = '';
    
    /* BOTON DE DESCARGA SOLICITUD INFONAVIT */
    public string $button_solicitud_infonavit = '';

    /* BOTON DE DESCARGA SOLICITUD AVALUO */
    public string $button_solicitud_avaluo = '';
    public string $button_envia_correo = '';

    public inm_comprador_html $html_entidad;

    public stdClass $header_frontend;

    public bool $aplica_seccion_co_acreditado = false;

    public array $inm_referencias = array();
    public array $beneficiarios = array();
    public array $referencias = array();
    public array $status_comprador = array();
    public bool $ver_ubicaciones_clientes = false;
    public array $notas_credito = array();
    public array $complementos_pago = array();

    public string $ruta_docs = '';
    public array $documentos_cliente = array();
    public array $documentos_ubicacion = array();

    public bool $ver_descripcion = false;


    public function __construct(PDO      $link, html $html = new \gamboamartin\template_1\html(),
                                stdClass $paths_conf = new stdClass())
    {
        $modelo = new inm_comprador(link: $link);
        $html_ = new inm_comprador_html(html: $html);
        $obj_link = new links_menu(link: $link, registro_id:  $this->registro_id);

        $datatables = $this->init_datatable();
        if(errores::$error){
            $error = $this->errores->error(mensaje: 'Error al inicializar datatable',data: $datatables);
            print_r($error);
            die('Error');
        }

        parent::__construct(html:$html_, link: $link,modelo:  $modelo, obj_link: $obj_link, datatables: $datatables,
            paths_conf: $paths_conf);

        $this->html_entidad = $html_;

        $this->header_frontend = new stdClass();

        $this->lista_get_data = true;

        $link_exportar_xls = $this->obj_link->link_con_id(accion: 'exportar_xls',link: $this->link,
            registro_id:  $this->registro_id,seccion:  $this->tabla);
        if (errores::$error) {
            $error = $this->errores->error(mensaje: 'Error al generar link', data: $link_exportar_xls);
            print_r($error);
            die('Error');
        }

        $this->link_exportar_xls = $link_exportar_xls;
    }

    public function generales(bool $header, bool $ws = false): array|stdClass
    {
        $inm_comprador = (new inm_comprador(link: $this->link))->registro(
            registro_id: $this->registro_id, retorno_obj: true
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos del comprador',
                data: $inm_comprador, header: $header, ws: $ws);
        }

        $nombre_completo = (new _generales())->nombre_completo(
            name_entidad: 'inm_comprador', row: $inm_comprador
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener nombre completo del comprador',
                data: $nombre_completo, header: $header, ws: $ws);
        }
        $inm_comprador->inm_comprador_nombre_completo = $nombre_completo;

        $lugar_fecha_nac = (new _generales())->data_nacimiento(
            entidad_edo: 'dp_estado_nacimiento', entidad_mun: 'dp_municipio_nacimiento',
            entidad_name: 'inm_comprador', row: $inm_comprador
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener lugar y fecha de nacimiento',
                data: $lugar_fecha_nac, header: $header, ws: $ws);
        }
        $inm_comprador->inm_comprador_lugar_fecha_nac = $lugar_fecha_nac;

        $edad = (new calculo())->edad_hoy(fecha_nacimiento: $inm_comprador->inm_comprador_fecha_nacimiento);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al calcular edad del comprador',
                data: $edad, header: $header, ws: $ws);
        }
        $inm_comprador->inm_comprador_edad = $edad;

        $this->registro = new stdClass();
        $this->registro->inm_comprador = $inm_comprador;

        $inm_co_acreditados = (new inm_co_acreditado(link: $this->link))->inm_co_acreditados(
            inm_comprador_id: $this->registro_id
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener co-acreditados',
                data: $inm_co_acreditados, header: $header, ws: $ws);
        }
        $this->registro->inm_co_acreditados = array_map(
            static fn(array|stdClass $row): array => is_array($row) ? $row : (array)$row,
            $inm_co_acreditados
        );

        $inm_conyuge = $this->init_conyuge_comprador(header: $header, ws: $ws);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al inicializar cónyuge',
                data: $inm_conyuge, header: $header, ws: $ws);
        }
        $this->registro->inm_conyuge = $inm_conyuge;

        $inm_tipo_beneficiarios = $this->init_beneficiarios_comprador(header: $header, ws: $ws);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al inicializar beneficiarios',
                data: $inm_tipo_beneficiarios, header: $header, ws: $ws);
        }
        $this->registro->inm_tipo_beneficiarios = $inm_tipo_beneficiarios;

        $inm_referencias = $this->init_referencias_comprador(header: $header, ws: $ws);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al inicializar referencias',
                data: $inm_referencias, header: $header, ws: $ws);
        }
        $this->registro->inm_referencias = $inm_referencias;

        return new stdClass();
    }

    private function init_conyuge_comprador(bool $header, bool $ws): array|stdClass
    {
        $inm_conyuge = (new _generales())->inm_conyuge_init();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al inicializar cónyuge',
                data: $inm_conyuge, header: $header, ws: $ws);
        }
        $inm_conyuge->inm_conyuge_lugar_fecha_nac = '';

        $existe_conyuge = (new inm_comprador(link: $this->link))->existe_conyuge(
            inm_comprador_id: $this->registro_id
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al validar existencia de cónyuge',
                data: $existe_conyuge, header: $header, ws: $ws);
        }
        if (!$existe_conyuge) {
            return $inm_conyuge;
        }

        $inm_conyuge = (new inm_comprador(link: $this->link))->inm_conyuge(
            columnas_en_bruto: false, inm_comprador_id: $this->registro_id,
            link: $this->link, retorno_obj: true
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener datos del cónyuge',
                data: $inm_conyuge, header: $header, ws: $ws);
        }

        $nombre_completo = (new _generales())->nombre_completo(
            name_entidad: 'inm_conyuge', row: $inm_conyuge
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener nombre completo del cónyuge',
                data: $nombre_completo, header: $header, ws: $ws);
        }
        $inm_conyuge->inm_conyuge_nombre_completo = $nombre_completo;

        $lugar_fecha_nac = (new _generales())->data_nacimiento(
            entidad_edo: 'dp_estado', entidad_mun: 'dp_municipio',
            entidad_name: 'inm_conyuge', row: $inm_conyuge
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener lugar y fecha de nacimiento del cónyuge',
                data: $lugar_fecha_nac, header: $header, ws: $ws);
        }
        $inm_conyuge->inm_conyuge_lugar_fecha_nac = $lugar_fecha_nac;

        $edad = (new calculo())->edad_hoy(fecha_nacimiento: $inm_conyuge->inm_conyuge_fecha_nacimiento);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al calcular edad del cónyuge',
                data: $edad, header: $header, ws: $ws);
        }
        $inm_conyuge->inm_conyuge_edad = $edad . ' AÑOS';
        $inm_conyuge->inm_conyuge_estado_civil = $this->registro->inm_comprador->inm_estado_civil_descripcion;

        return $inm_conyuge;
    }

    private function init_beneficiarios_comprador(bool $header, bool $ws): array|stdClass
    {
        $inm_tipo_beneficiarios = (new inm_tipo_beneficiario(link: $this->link))->registros_activos(
            retorno_obj: true
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener tipos de beneficiario',
                data: $inm_tipo_beneficiarios, header: $header, ws: $ws);
        }

        $r_beneficiarios = (new inm_rel_beneficiario_comprador(link: $this->link))->filtro_and(
            filtro: array('inm_comprador.id' => $this->registro_id)
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener beneficiarios del comprador',
                data: $r_beneficiarios, header: $header, ws: $ws);
        }

        foreach ($inm_tipo_beneficiarios as $inm_tipo_beneficiario) {
            $inm_tipo_beneficiario->inm_beneficiarios = array();
            foreach ($r_beneficiarios->registros as $row) {
                $inm_beneficiario = is_array($row) ? (object)$row : $row;
                if (($inm_beneficiario->inm_tipo_beneficiario_descripcion ?? null)
                    !== $inm_tipo_beneficiario->inm_tipo_beneficiario_descripcion
                ) {
                    continue;
                }

                $nombre_completo = (new _generales())->nombre_completo(
                    name_entidad: 'inm_beneficiario', row: $inm_beneficiario
                );
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener nombre del beneficiario',
                        data: $nombre_completo, header: $header, ws: $ws);
                }
                $inm_beneficiario->inm_beneficiario_nombre_completo = $nombre_completo;
                $inm_tipo_beneficiario->inm_beneficiarios[] = $inm_beneficiario;
            }
        }

        return $inm_tipo_beneficiarios;
    }

    private function init_referencias_comprador(bool $header, bool $ws): array|stdClass
    {
        $inm_referencias = (new inm_referencia(link: $this->link))->inm_referencias(
            inm_comprador_id: $this->registro_id
        );
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener referencias del comprador',
                data: $inm_referencias, header: $header, ws: $ws);
        }

        foreach ($inm_referencias as $indice => $row) {
            $inm_referencia = is_array($row) ? (object)$row : $row;
            $nombre_completo = (new _generales())->nombre_completo(
                name_entidad: 'inm_referencia', row: $inm_referencia
            );
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener nombre completo de la referencia',
                    data: $nombre_completo, header: $header, ws: $ws);
            }

            $inm_referencia->inm_referencia_comprador_nombre_completo = $nombre_completo;
            $inm_referencia->inm_referencia_comprador_telefono = $inm_referencia->inm_referencia_numero ?? '';
            $inm_referencia->inm_referencia_comprador_celular = $inm_referencia->inm_referencia_celular ?? '';
            $inm_referencias[$indice] = $inm_referencia;
        }

        return $inm_referencias;
    }

    /**
     * Integra formulario de alta
     * @param bool $header Si header retorna resultado en web
     * @param bool $ws Si ws muestra resultado en json
     * @return array|string
     */
    public function alta(bool $header, bool $ws = false): array|string
    {
        // Restaura $this->row_upd desde sesión antes de init_alta() para que
        // tanto los inputs de texto como los selects muestren los valores previos
        // cuando el formulario se re-renderiza tras un error en alta_bd.
        $this->init_row_upd_desde_proceso();

        $r_alta = $this->init_alta();
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al inicializar alta',data:  $r_alta, header: $header,ws:  $ws);
        }

        $inputs = (new _base(html: $this->html_base))->data_front_alta(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $inputs, header: $header,ws:  $ws);
        }

        return $r_alta;
    }

    /**
     * Formulario para la integracion de un co acreditado
     * @param bool $header Si header retorna resultado en web
     * @param bool $ws Si ws muestra resultado en json
     * @return array|stdClass
     * @version 1.150.1
     */
    public function asigna_co_acreditado(bool $header, bool $ws = false): array|stdClass
    {

        $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $r_modifica,header: $header,ws: $ws);
        }


        $inputs = (new _keys_selects())->base_plantilla(controler: $this,function: __FUNCTION__);

        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,
                ws:  $ws);
        }

        $link_inm_rel_co_acred_alta_bd = $this->obj_link->link_alta_bd(link: $this->link,seccion: 'inm_rel_co_acred');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_inm_rel_co_acred_alta_bd,
                header: $header,ws:  $ws);
        }

        $this->link_inm_rel_co_acred_alta_bd = $link_inm_rel_co_acred_alta_bd;

        $inm_co_acreditados = (new _inm_comprador())->inm_co_acreditados(inm_comprador_id: $this->registro_id,
            link:  $this->link);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener compradores',data:  $inm_co_acreditados,
                header: $header,ws:  $ws);
        }

        $this->inm_co_acreditados = $inm_co_acreditados;

        return $r_modifica;
    }

    public function asigna_nuevo_co_acreditado(bool $header, bool $ws = false): array|stdClass
    {

        $r_modifica = (new _keys_selects())->base_co_acreditado(controler: $this,function: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $r_modifica,header: $header,ws: $ws);
        }


        return $r_modifica;
    }

    final public function asigna_nuevo_co_acreditado_bd(bool $header, bool $ws = false): array|stdClass{

        $this->link->beginTransaction();

        $retorno = (new \gamboamartin\inmuebles\controllers\_base())->init_retorno();
        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de retorno', data: $retorno,
                header: true, ws: false);
        }

        $inm_comprador_id = $this->registro_id;
        $inm_co_acreditado_ins['nss'] = $_POST['nss'];
        $inm_co_acreditado_ins['curp'] = $_POST['curp'];
        $inm_co_acreditado_ins['rfc'] = $_POST['rfc'];
        $inm_co_acreditado_ins['apellido_paterno'] = $_POST['apellido_paterno'];
        $inm_co_acreditado_ins['apellido_materno'] = $_POST['apellido_materno'];
        $inm_co_acreditado_ins['nombre'] = $_POST['nombre'];
        $inm_co_acreditado_ins['lada'] = $_POST['lada'];
        $inm_co_acreditado_ins['numero'] = $_POST['numero'];
        $inm_co_acreditado_ins['celular'] = $_POST['celular'];
        $inm_co_acreditado_ins['genero'] = $_POST['genero'];
        $inm_co_acreditado_ins['correo'] = $_POST['correo'];
        $inm_co_acreditado_ins['nombre_empresa_patron'] = $_POST['nombre_empresa_patron'];
        $inm_co_acreditado_ins['nrp'] = $_POST['nrp'];
        $inm_co_acreditado_ins['lada_nep'] = $_POST['lada_nep'];
        $inm_co_acreditado_ins['numero_nep'] = $_POST['numero_nep'];
        $inm_co_acreditado_ins['extension_nep'] = $_POST['extension_nep'];

        $result = (new inm_comprador(link: $this->link))->asigna_nuevo_co_acreditado_bd(
            inm_comprador_id: $inm_comprador_id, inm_co_acreditado: $inm_co_acreditado_ins);

        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos',data:  $result,header:  $header,ws:  $ws);
        }
        $this->link->commit();


        $out = (new \gamboamartin\inmuebles\controllers\_base())->out(controlador: $this,header:  $header,
            result:  $result,retorno:  $retorno, ws: $ws);
        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al dar salida', data: $out,
                header: true, ws: false);
        }

        $result->siguiente_view = $retorno->siguiente_view;


        return $result;
    }

    /**
     * Integra un formulario para la asignacion de una ubicacion
     * @param bool $header Si header retorna resultado en web
     * @param bool $ws Si ws muestra resultado en json
     * @return array|stdClass
     * @version 1.105.1
     */
    public function asigna_ubicacion(bool $header, bool $ws = false): array|stdClass
    {

        if(isset($_GET['accion']) && $_GET['accion'] == 'asigna_ubicacion') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }

        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }

        /*
        $filtro_ubi['inm_ubicacion.status'] = 'activo';

        $in_ubi = array();
        $in_ubi['llave'] = 'inm_status_ubicacion.id';
        $in_ubi['values'] = array('6','7');

        $r_ubicacion_etapa = (new inm_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_ubi, in: $in_ubi);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener ubicacones firmadas',data:  $r_ubicacion_etapa,
                header: $header,ws:  $ws);
        }

        $rel_ubis_fir = array();
        foreach ($r_ubicacion_etapa->registros as $registro){
            $rel_ubis_fir[] = $registro['inm_ubicacion_id'];
        }

        $filtro_rel_ubi['inm_rel_ubi_comp.status'] = 'activo';

        $in_ubi = array();
        if(!empty($rel_ubis_fir)){
            $in_ubi['llave'] = 'inm_ubicacion.id';
            $in_ubi['values'] = $rel_ubis_fir;
        }

        $r_inm_rel_ubi_comp = (new inm_rel_ubi_comp(link: $this->link))->filtro_and(filtro: $filtro_rel_ubi, in: $in_ubi);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }

        $temporal = array();
        foreach ($r_inm_rel_ubi_comp->registros as $registro){
            $temporal[] = $registro['inm_ubicacion_id'];
        }

        $not_in = array();
        if(!empty($temporal)){
            $not_in['llave'] = 'inm_ubicacion.id';
            $not_in['values'] = $temporal;
        }

        $inm_ubicacion_id = (new _inm_comprador())->inm_ubicacion_id_input(controler: $this, in: $in_ubi,
            not_in: $not_in);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al inm_ubicacion_id',data:  $inm_ubicacion_id,
                header: $header,ws:  $ws);
        }
        */

        $ganancia_esperada = 120000.0;
        if(isset($_GET['ganancia_esperada']) && is_numeric($_GET['ganancia_esperada'])){
            $ganancia_esperada = (float)$_GET['ganancia_esperada'];
        }

        if($ganancia_esperada < 0){
            return $this->retorno_error(mensaje: 'Error ganancia_esperada no puede ser negativa',
                data: $ganancia_esperada, header: $header, ws: $ws);
        }

        $registros_disponibles = (new inm_ubicacion(link: $this->link))->mejores_ubicaciones_por_ganancia(
            inm_comprador_id: $this->registro_id,
            ganancia_esperada: $ganancia_esperada
        );
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener ubicaciones sugeridas por ganancia',
                data: $registros_disponibles, header: $header, ws: $ws);
        }

        $con_registros = false;
        if(count($registros_disponibles) > 0) {
            $con_registros = true;
        }

        $inm_ubicacion_id = (new _inm_comprador())->inm_ubicacion_id_input(controler: $this,
            con_registros: $con_registros, registros: $registros_disponibles);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar input inm_ubicacion_id con sugerencias',
                data:  $inm_ubicacion_id, header: $header, ws:  $ws);
        }

        $this->inputs->inm_ubicacion_util_id = $inm_ubicacion_id;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] == 'proceso_cliente') {
            $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana2');
        }
        $link_rel_ubi_comp_alta_bd = $this->obj_link->link_alta_bd(link: $this->link,seccion: 'inm_rel_ubi_comp',
            params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_rel_ubi_comp_alta_bd,
                header: $header,ws:  $ws);
        }

        $this->link_rel_ubi_comp_alta_bd = $link_rel_ubi_comp_alta_bd;

        $inm_ubicaciones = (new _inm_comprador())->inm_ubicaciones(inm_comprador_id: $this->registro_id,
            link:  $this->link);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener compradores',data:  $inm_ubicaciones,
                header: $header,ws:  $ws);
        }

        $this->inm_ubicaciones = $inm_ubicaciones;

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        return $base;
    }

    public function asigna_autorizado(bool $header, bool $ws = false): array|stdClass
    {
        $filtro['inm_comprador.id']= $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente(link: $this->link))->filtro_and(filtro:$filtro);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $documento_sic = $this->html->input_file(cols: 12,name: 'sic',row_upd:  new stdClass(),value_vacio:  false,
            place_holder: 'SIC', required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_sic, header: $header,ws:  $ws);
        }

        $this->inputs->documento_sic = $documento_sic;

        $documento_constancia_credito = $this->html->input_file(cols: 12,name: 'constancia_credito',
            row_upd:  new stdClass(),value_vacio:  false,place_holder: 'Constancia de Credito',  required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_constancia_credito, header: $header,ws:  $ws);
        }

        $this->inputs->documento_constancia_credito = $documento_constancia_credito;

        $columns_ds = array('com_cliente_rfc','com_cliente_razon_social');
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro:  array(), key: 'com_cliente_id',
            keys_selects:$keys_selects, id_selected: $registro->registros[0]['com_cliente_id'], label: 'Cliente',
            columns_ds : $columns_ds,disabled: true);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_notaria_descripcion');
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro:  array(), key: 'inm_notaria_id',
            keys_selects: $keys_selects, id_selected:  $this->registro['inm_notaria_id'], label: 'Notaria',
            columns_ds : $columns_ds);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_notaria_descripcion');
        $extra_params_keys[] = 'inm_notaria_select_id';
        $inm_notaria_id = (new inm_notaria_html(html: $this->html_base))->select_inm_notaria_id(
            cols: 12, con_registros: true, id_selected: $this->registro['inm_notaria_id'], link: $this->link,
            columns_ds: $columns_ds, disabled: true, extra_params_keys: $extra_params_keys);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al inm_notaria_id',data:  $inm_notaria_id,
                header: $header,ws:  $ws);
        }

        $this->inputs->inm_notaria_select_id = $inm_notaria_id;

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }

        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);

        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_autorizado_bd = $this->obj_link->link_con_id(accion:'autorizado_bd',
            link: $this->link,registro_id: $this->registro_id,seccion: 'inm_comprador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_autorizado_bd,
                header: $header,ws:  $ws);
        }

        $this->link_autorizado_bd = $link_autorizado_bd;

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 39;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_sic = 'SIC';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_sic = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_sic = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_sic = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana6');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_sic = $button_inm_doc_comprador_elimina_bd;
        }

        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 40;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_constancia_credito = 'Constancia de Credito';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_constancia_credito = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_constancia_credito = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_constancia_credito = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana4');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_constancia_credito = $button_inm_doc_comprador_elimina_bd;
        }


        return $base;
    }

    public function asigna_por_firma(bool $header, bool $ws = false): array|stdClass
    {
        $filtro['inm_comprador.id']= $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente(link: $this->link))->filtro_and(filtro:$filtro);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $filtro_che['inm_comprador.id'] = $this->registro_id;
        $r_firma = (new inm_firma(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_firma,
                header: $header, ws: $ws);
        }

        if($r_firma->n_registros > 0) {
            $this->row_upd->isr = $r_firma->registros[0]['inm_firma_isr'];
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $documento_anexos = $this->html->input_file(cols: 12,name: 'anexos',row_upd:  new stdClass(),value_vacio:  false,
            place_holder: 'Anexos',required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_anexos, header: $header,ws:  $ws);
        }

        $this->inputs->documento_anexos = $documento_anexos;

        $documento_instruccion_credito = $this->html->input_file(cols: 12,name: 'instruccion_credito',
            row_upd:  new stdClass(),value_vacio:  false,place_holder: 'Instruccion de Credito',required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_instruccion_credito, header: $header,ws:  $ws);
        }

        $this->inputs->documento_instruccion_credito = $documento_instruccion_credito;

        $documento_notificacion_descuento = $this->html->input_file(cols: 12,name: 'notificacion_descuento',
            row_upd:  new stdClass(),value_vacio:  false,place_holder: 'Notificacion de Descuento',required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_notificacion_descuento, header: $header,ws:  $ws);
        }

        $this->inputs->documento_notificacion_descuento = $documento_notificacion_descuento;

        $input_not_sec = '';
        $keys = array(2,3,4);
        if(in_array($this->registro['inm_tipo_credito_id'],$keys)) {
            $input_not_sec = $this->html->input_file(cols: 12,name: 'notificacion_descuento_sec',
                row_upd:  new stdClass(),value_vacio:  false,place_holder: 'Notificacion de Descuento Sec.',
                required: false);
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener inputs',data:  $input_not_sec, header: $header,
                    ws:  $ws);
            }
        }

        $this->inputs->documento_notificacion_descuento_sec = $input_not_sec;

        $documento_isr_notaria = $this->html->input_file(cols: 12,name: 'isr_notaria',
            row_upd:  new stdClass(),value_vacio:  false,place_holder: 'ISR Notaria',required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_isr_notaria, header: $header,ws:  $ws);
        }

        $this->inputs->documento_isr_notaria = $documento_isr_notaria;

        $documento_comprobante_exento = $this->html->input_file(cols: 12,name: 'comprobante_exento[]',
            row_upd:  new stdClass(),value_vacio:  false,place_holder: 'Comprobante Exento',required: false,
            multiple: true);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_comprobante_exento, header: $header,ws:  $ws);
        }

        $this->inputs->documento_comprobante_exento = $documento_comprobante_exento;

        $documento_xml_exento = $this->html->input_file(cols: 12,name: 'xml_exento[]',
            row_upd:  new stdClass(),value_vacio:  false,place_holder: 'XML Exento',required: false, multiple: true);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_xml_exento, header: $header,ws:  $ws);
        }

        $this->inputs->documento_xml_exento = $documento_xml_exento;

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'isr',
            keys_selects:$keys_selects, place_holder: 'ISR',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'numero_credito',
            keys_selects: $keys_selects, place_holder: 'Numero de Credito',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'pago_precio_compra_venta',
            keys_selects:$keys_selects, place_holder: 'Precio Compra-Venta',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'pago_parcial_precio_compra_venta',
            keys_selects:$keys_selects, place_holder: 'Parcial Compra-Venta',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'pago_propio_peculio',
            keys_selects:$keys_selects, place_holder: 'Pago Propio Peculio',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'pago_cuv',
            keys_selects:$keys_selects, place_holder: 'Pago CUV',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $columns_ds = array('inm_tipo_exento_descripcion');
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro:  array(), key: 'inm_tipo_exento_id',
            keys_selects: $keys_selects, id_selected:  $this->registro['inm_tipo_exento_id'], label: 'Exento',
            columns_ds : $columns_ds, required: false);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }

        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }

        $checked_default_isr = 1;
        if($this->row_upd->aplica_isr === 'NO'){
            $checked_default_isr = 2;
        }

        $aplica_isr = $this->html->directivas->input_radio_doble(campo: 'aplica_isr',
            checked_default: $checked_default_isr, tag: 'Aplica ISR', val_1: 'SI',val_2: 'NO', cols: 12);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener aplica_isr',data:  $aplica_isr, header: $header,
                ws:  $ws);
        }

        $this->inputs->aplica_isr = $aplica_isr;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] == 'proceso_cliente') {
            $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana7');
        }
        $link_inm_firma_alta_bd = $this->obj_link->link_alta_bd(link: $this->link,
            seccion: 'inm_firma',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_inm_firma_alta_bd,
                header: $header,ws:  $ws);
        }
        $this->link_inm_firma_alta_bd = $link_inm_firma_alta_bd;

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);


        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 41;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_anexos = 'Anexos';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_anexos = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_anexos = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_anexos = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana7');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_anexos = $button_inm_doc_comprador_elimina_bd;
        }

        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 42;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_instruccion_credito = 'Instruccion de Credito';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_instruccion_credito = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_instruccion_credito= $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_instruccion_credito = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana7');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_instruccion_credito = $button_inm_doc_comprador_elimina_bd;
        }
        
        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 43;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_notificacion_descuento = 'Notificacion de Descuento';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_notificacion_descuento = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_notificacion_descuento= $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_notificacion_descuento = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana7');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_notificacion_descuento = $button_inm_doc_comprador_elimina_bd;
        }
        
        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 44;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_isr_notaria = 'ISR Notaria';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_isr_notaria = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_isr_notaria= $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_isr_notaria = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana7');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_isr_notaria = $button_inm_doc_comprador_elimina_bd;
        }

        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 68;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_notificacion_descuento_sec = 'Notificacion de Descuento Sec.';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_notificacion_descuento_sec = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_notificacion_descuento_sec = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_notificacion_descuento_sec = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana7');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_notificacion_descuento_sec = $button_inm_doc_comprador_elimina_bd;
        }

        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 66;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        $comprobante_exento = array();
        if($r_inm_doc_comprador->n_registros > 0) {
            $cont = 1;
            foreach ($r_inm_doc_comprador->registros as $registro) {
                $temp = new stdClass();
                $temp->descripcion = ucwords(strtolower($registro['doc_tipo_documento_descripcion']))." ".$cont;

                $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $registro['inm_doc_comprador_id'], seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
                }

                $temp->button_inm_doc_comprador_descarga = $button_inm_doc_comprador_descarga;

                $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $registro['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
                }

                $temp->button_inm_doc_comprador_vista_previa = $button_inm_doc_comprador_vista_previa;

                $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $registro['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
                }

                $temp->button_inm_doc_comprador_descarga_zip = $button_inm_doc_comprador_descarga_zip;

                $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                    'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana7');
                $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $registro['inm_doc_comprador_id'], seccion: 'inm_doc_comprador',
                    style: 'danger',params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_comprador_elimina_bd, header: $header, ws: $ws);
                }

                $temp->button_inm_doc_comprador_elimina_bd = $button_inm_doc_comprador_elimina_bd;

                $comprobante_exento[] = $temp;
                $cont++;
            }
        }

        $this->comprobante_exento = $comprobante_exento;

        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 67;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        $xml_exento = array();
        if($r_inm_doc_comprador->n_registros > 0) {
            $cont = 1;
            foreach ($r_inm_doc_comprador->registros as $registro) {
                $temp = new stdClass();
                $temp->descripcion = ucwords(strtolower($registro['doc_tipo_documento_descripcion']))." ".$cont;

                $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $registro['inm_doc_comprador_id'], seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
                }

                $temp->button_inm_doc_comprador_descarga = $button_inm_doc_comprador_descarga;

                $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $registro['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
                }

                $temp->button_inm_doc_comprador_vista_previa = $button_inm_doc_comprador_vista_previa;

                $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $registro['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
                }

                $temp->button_inm_doc_comprador_descarga_zip = $button_inm_doc_comprador_descarga_zip;

                $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                    'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana7');
                $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $registro['inm_doc_comprador_id'], seccion: 'inm_doc_comprador',
                    style: 'danger',params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_comprador_elimina_bd, header: $header, ws: $ws);
                }

                $temp->button_inm_doc_comprador_elimina_bd = $button_inm_doc_comprador_elimina_bd;

                $xml_exento[] = $temp;
                $cont++;
            }
        }

        $this->xml_exento = $xml_exento;

        return $base;
    }

    public function asigna_escriturado(bool $header, bool $ws = false): array|stdClass
    {
        $filtro['inm_comprador.id']= $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente(link: $this->link))->filtro_and(filtro:$filtro);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $filtro_che['inm_comprador.id'] = $this->registro_id;
        $r_escritura = (new inm_escritura(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_escritura,
                header: $header, ws: $ws);
        }

        $hoy = date('Y-m-d');
        if($r_escritura->n_registros > 0) {
            $this->row_upd->numero_escritura = $r_escritura->registros[0]['inm_escritura_numero_escritura'];
            $hoy = $r_escritura->registros[0]['inm_escritura_fecha_escritura'];
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $documento_validacion_poder = $this->html->input_file(cols: 12,name: 'validacion_poder',
            row_upd:  new stdClass(),value_vacio:  false, place_holder: 'Validacion Poder',required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_validacion_poder, header: $header,ws:  $ws);
        }
        $this->inputs->documento_validacion_poder = $documento_validacion_poder;

        $documento_acuse_patron = $this->html->input_file(cols: 12,name: 'acuse_patron',
            row_upd:  new stdClass(),value_vacio:  false,place_holder: 'Acuse de Patron', required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_acuse_patron, header: $header,ws:  $ws);
        }
        $this->inputs->documento_acuse_patron = $documento_acuse_patron;

        $documento_escrituras = $this->html->input_file(cols: 12,name: 'escritura',
            row_upd:  new stdClass(),value_vacio:  false,place_holder: 'Escrituras', required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_escrituras, header: $header,ws:  $ws);
        }
        $this->inputs->documento_escrituras = $documento_escrituras;

        $fecha = $this->html->input_fecha(cols: 6, row_upd: $this->row_upd,value_vacio:  false,name: 'fecha_escritura',
            place_holder: 'Fecha Escritura',value: $hoy);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar fecha',
                data:  $fecha, header: $header,ws: $ws);
        }
        $this->inputs->fecha_escritura = $fecha;

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'numero_escritura',
            keys_selects: $keys_selects, place_holder: 'No. Escritura');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }

        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] == 'proceso_cliente') {
            $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana8');
        }
        $link_inm_escritura_alta_bd = $this->obj_link->link_alta_bd(link: $this->link,
            seccion: 'inm_escritura',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_inm_escritura_alta_bd,
                header: $header,ws:  $ws);
        }
        $this->link_inm_escritura_alta_bd = $link_inm_escritura_alta_bd;

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);
        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 46;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_validacion_poder = 'Validacion Poder';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_validacion_poder = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_validacion_poder = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_validacion_poder = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana8');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_validacion_poder = $button_inm_doc_comprador_elimina_bd;
        }

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);
        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 47;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_acuse_patron = 'Acuse de Patron';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_acuse_patron = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_acuse_patron = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_acuse_patron = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana8');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_acuse_patron = $button_inm_doc_comprador_elimina_bd;
        }

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);
        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 37;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_escritura = 'Escritura';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_escritura = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_escritura = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_escritura = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana8');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_escritura = $button_inm_doc_comprador_elimina_bd;
        }

        return $base;
    }

    public function asigna_cotejado(bool $header, bool $ws = false): array|stdClass
    {

        $filtro['inm_comprador.id']= $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente(link: $this->link))->filtro_and(filtro:$filtro);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $documento_confirmacion_cotejo = $this->html->input_file(cols: 12,name: 'confirmacion_cotejo',
            row_upd:  new stdClass(),value_vacio:  false, place_holder: 'Confirmacion Cotejo',required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento_confirmacion_cotejo, header: $header,ws:  $ws);
        }
        $this->inputs->documento_confirmacion_cotejo = $documento_confirmacion_cotejo;

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }

        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);

        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_cotejado_bd = $this->obj_link->link_con_id(accion:'cotejado_bd',
            link: $this->link,registro_id: $this->registro_id,seccion: 'inm_comprador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_cotejado_bd,
                header: $header,ws:  $ws);
        }

        $this->link_cotejado_bd = $link_cotejado_bd;

        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 87;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_confirmacion_cotejo = 'Confirmacion Cotejo';

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_confirmacion_cotejo = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa_confirmacion_cotejo = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip_confirmacion_cotejo = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana9');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd_confirmacion_cotejo = $button_inm_doc_comprador_elimina_bd;
        }

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        return $base;
    }

    public function asigna_cobrado(bool $header, bool $ws = false): array|stdClass
    {

        $filtro['inm_comprador.id']= $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente(link: $this->link))->filtro_and(filtro:$filtro);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        if(!isset($this->row_upd->nombre_beneficiario) || $this->row_upd->nombre_beneficiario === ''){
            $this->row_upd->nombre_beneficiario = $registro->registros[0]['com_cliente_razon_social'];
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_tipo_gasto_id','inm_tipo_gasto_descripcion');
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro:  array(), key: 'inm_tipo_gasto_id',
            keys_selects:$keys_selects, id_selected:-1, label: 'Tipo Gasto',
            columns_ds : $columns_ds,required: false);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_tipo_cheque_id','inm_tipo_cheque_descripcion');
        $keys_selects = $this->key_select(cols:6, con_registros: true,filtro:  array(), key: 'inm_tipo_cheque_id',
            keys_selects:$keys_selects, id_selected:-1, label: 'Tipo Cheque',
            columns_ds : $columns_ds,required: false);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_conf_cuenta_notaria_descripcion');
        $filtro_conf['inm_notaria.id'] = $this->registro['inm_notaria_id'];
        $extra_params_keys[] = 'inm_conf_cuenta_notaria_beneficiario';

        $keys_selects = $this->key_select(cols: 12, con_registros: true, filtro:  $filtro_conf,
            key: 'inm_conf_cuenta_notaria_id', keys_selects:$keys_selects, id_selected:-1, label: 'Cuenta Notaria',
            columns_ds : $columns_ds,required: false, extra_params_keys: $extra_params_keys);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'nombre_beneficiario', keys_selects:$keys_selects,
            place_holder: 'Nombre Beneficiario',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'monto', keys_selects:$keys_selects,
            place_holder: 'Monto',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'monto_cheque_secundario', keys_selects:$keys_selects,
            place_holder: 'Monto Secundario',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'monto_transferencia', keys_selects:$keys_selects,
            place_holder: 'Monto Transferencia',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'monto_comision', keys_selects:$keys_selects,
            place_holder: 'Monto Comision', required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'efectivo', keys_selects:$keys_selects,
            place_holder: 'Efectivo', required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'numero_cheque', keys_selects:$keys_selects,
            place_holder: 'Numero Cheque', required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'transferencia', keys_selects:$keys_selects,
            place_holder: 'Concepto Transferencia', required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $checked_default_gasto = 2;

        $genera_gasto = $this->html->directivas->input_radio_doble(campo: 'genera_gasto',
            checked_default: $checked_default_gasto, tag: 'Genera Gasto Notaria', val_1: 'SI',val_2: 'NO', cols: 12);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener genera_gasto',data:  $genera_gasto, header: $header,
                ws:  $ws);
        }

        $this->inputs->genera_gasto = $genera_gasto;

        $modelo = new bn_cuenta(link: $this->link);
        $bn_cuenta_id = $this->html->select_catalogo(cols: 6, con_registros: true, id_selected: -1, modelo: $modelo,
            id_css: 'bn_cuenta_sl_id', label: 'Cuenta', name: 'bn_cuenta_sl_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $bn_cuenta_id,header: $header, ws:$ws);
        }

        $this->inputs->bn_cuenta_sl_id = $bn_cuenta_id;

        $bn_cuenta_id = $this->html->select_catalogo(cols: 6, con_registros: true, id_selected: -1, modelo: $modelo,
            id_css: 'bn_cuenta_sl_trs_id', label: 'Cuenta', name: 'bn_cuenta_sl_trs_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $bn_cuenta_id,header: $header, ws:$ws);
        }

        $this->inputs->bn_cuenta_sl_trs_id = $bn_cuenta_id;

        $filtro['inm_comprador.id'] = $this->registro_id;
        $order = array('inm_cheque.fecha_alta'=>'DESC');
        $r_inm_cheque = (new inm_rel_cheque_comprador(link: $this->link))->filtro_and(filtro: $filtro,order: $order);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_cheque,header: $header,
                ws:  $ws);
        }

        $registros = array();
        $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>$this->seccion,
            'id_retorno'=>$this->registro_id);

        if(isset($_GET['pestana_general_actual'])){
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana10';
        }

        foreach ($r_inm_cheque->registros as $inm_cheque) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_cheque['inm_rel_cheque_comprador_id'], seccion: 'inm_rel_cheque_comprador',
                style: 'danger', params: $params);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al integrar button',data:  $button,header: $header,
                    ws:  $ws);
            }
            $inm_cheque['elimina_bd'] = $button;

            $button = $this->html->button_href(accion: 'solicitud_gasto', etiqueta: 'Solicitud de Gasto',
                registro_id: $inm_cheque['inm_cheque_id'], seccion: 'inm_cheque', style: 'info  ',
                params: $params);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al integrar button',data:  $button,header: $header,
                    ws:  $ws);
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
            $r_rel_doc_cheque = (new inm_rel_doc_cheque(link: $this->link))->filtro_and(filtro: $filtro_rel_doc_che);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $r_rel_doc_cheque,header: $header,
                    ws:  $ws);
            }

            if($r_rel_doc_cheque->n_registros > 0){
                $button_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga, header: $header, ws: $ws);
                }

                $button_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_vista_previa, header: $header, ws: $ws);
                }

                $button_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $r_rel_doc_cheque->registros[0]['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga_zip, header: $header, ws: $ws);
                }

                $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                    'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana10');
                $button_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $r_rel_doc_cheque->registros[0]['inm_rel_doc_cheque_id'],
                    seccion: 'inm_rel_doc_cheque', style: 'danger',params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_elimina_bd,
                        header: $header, ws: $ws);
                }

                $res = "<tr>
                            <td colspan='7'>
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
            }else{
                $name = "documentos_cheques[$inm_cheque[inm_cheque_id]][36][]";

                $button = $this->html->input_file(cols: 12, name: $name, row_upd: $this->row_upd,
                    value_vacio: false, place_holder: 'Subir Documento',required: false, con_label: false);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $button,header: $header,
                        ws:  $ws);
                }
                $res = "<tr>
                <td colspan='7'>$button</td>
                </tr>";
            }

            $inm_cheque['documento'] = $res;

            $registros[] = $inm_cheque;
        }

        $this->cheques = $registros;

        $filtro['inm_comprador.id'] = $this->registro_id;
        $order = array('inm_transferencia.fecha_alta'=>'DESC');
        $r_inm_transferencia = (new inm_rel_transferencia_comprador(link: $this->link))->filtro_and(filtro: $filtro,
            order: $order);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_transferencia,header: $header,
                ws:  $ws);
        }

        $registros = array();
        $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>$this->seccion,
            'id_retorno'=>$this->registro_id);

        if(isset($_GET['pestana_general_actual'])){
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana10';
        }
        foreach ($r_inm_transferencia->registros as $inm_transferencia) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_transferencia['inm_rel_transferencia_comprador_id'],
                seccion: 'inm_rel_transferencia_comprador', style: 'danger', params: $params);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al integrar button',data:  $button,header: $header,
                    ws:  $ws);
            }
            $inm_transferencia['elimina_bd'] = $button;

            $filtro_rel_doc_trns['inm_transferencia.id'] = $inm_transferencia['inm_transferencia_id'];
            $r_rel_doc_transferencia = (new inm_rel_doc_transferencia(link: $this->link))->filtro_and(
                filtro: $filtro_rel_doc_trns);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $r_rel_doc_transferencia,
                    header: $header, ws:  $ws);
            }

            if($r_rel_doc_transferencia->n_registros > 0){
                $button_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                    registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga, header: $header, ws: $ws);
                }

                $button_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_vista_previa, header: $header, ws: $ws);
                }

                $button_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $r_rel_doc_transferencia->registros[0]['inm_doc_comprador_id'],
                    seccion: 'inm_doc_comprador', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_descarga_zip, header: $header, ws: $ws);
                }

                $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                    'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana10');
                $button_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $r_rel_doc_transferencia->registros[0]['inm_rel_doc_transferencia_id'],
                    seccion: 'inm_rel_doc_transferencia', style: 'danger',params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_elimina_bd,
                        header: $header, ws: $ws);
                }

                $res = "<tr>
                            <td colspan='7'>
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
            }else{
                $name = "documentos_transferencias[$inm_transferencia[inm_transferencia_id]][49][]";

                $button = $this->html->input_file(cols: 12, name: $name, row_upd: new stdClass(),
                    value_vacio: false, place_holder: 'Subir Documento',required: false, con_label: false);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener inputs', data: $button,header: $header,
                        ws:  $ws);
                }
                $res = "<tr>
                <td colspan='7'>$button</td>
                </tr>";
            }

            $inm_transferencia['documento'] = $res;

            $registros[] = $inm_transferencia;
        }


        $this->transferencias = $registros;


        $filtro['inm_comprador.id'] = $this->registro_id;
        $order = array('inm_efectivo.fecha_alta'=>'DESC');
        $r_inm_efectivo = (new inm_rel_efectivo_comprador(link: $this->link))->filtro_and(filtro: $filtro,order: $order);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_efectivo,header: $header,
                ws:  $ws);
        }

        $registros = array();
        $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>$this->seccion,
            'id_retorno'=>$this->registro_id);

        if(isset($_GET['pestana_general_actual'])){
            $params['pestana_general_actual'] = 'pestanageneral2';
            $params['pestana_actual'] = 'pestana10';
        }
        foreach ($r_inm_efectivo->registros as $inm_efectivo) {
            $button = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $inm_efectivo['inm_rel_efectivo_comprador_id'], seccion: 'inm_rel_efectivo_comprador',
                style: 'danger', params: $params);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al integrar button',data:  $button,header: $header,
                    ws:  $ws);
            }
            $inm_efectivo['elimina_bd'] = $button;

            $registros[] = $inm_efectivo;
        }

        $this->efectivos = $registros;

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }

        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);

        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_cobrado_bd = $this->obj_link->link_con_id(accion:'cobrado_bd',
            link: $this->link,registro_id: $this->registro_id,seccion: 'inm_comprador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_cobrado_bd,
                header: $header,ws:  $ws);
        }

        $this->link_cobrado_bd = $link_cobrado_bd;

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        return $base;
    }

    public function proceso_cliente(bool $header, bool $ws = false): array|stdClass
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

        $etapa = $this->etapa($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $etapa,header: $header,ws: $ws);
        }

        $asigna_ubicacion = $this->asigna_ubicacion($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_ubicacion,header: $header,ws: $ws);
        }

        $asigna_en_avaluo = $this->asigna_en_avaluo($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_en_avaluo,header: $header,ws: $ws);
        }

        $asigna_por_ingresar = $this->asigna_por_ingresar($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_por_ingresar,header: $header,ws: $ws);
        }

        $asigna_ingresado = $this->asigna_ingresado($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_ingresado,header: $header,ws: $ws);
        }

        $asigna_autorizado = $this->asigna_autorizado($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_autorizado,header: $header,ws: $ws);
        }

        $asigna_por_firma = $this->asigna_por_firma($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_por_firma,header: $header,ws: $ws);
        }

        $asigna_escriturado = $this->asigna_escriturado($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_escriturado,header: $header,ws: $ws);
        }

        $asigna_cotejado = $this->asigna_cotejado($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_cotejado,header: $header,ws: $ws);
        }

        $asigna_cobrado = $this->asigna_cobrado($header);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $asigna_cobrado,header: $header,ws: $ws);
        }

        $base = $this->base_upd(keys_selects: $this->keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_comprador_nss','inm_comprador_razon_social');
        $filtro['inm_comprador.id'] = $this->registro_id;
        $inm_prospecto_id = (new inm_comprador_html(html: $this->html_base))->select_inm_comprador_id(
            cols: 6, con_registros: true, id_selected: $this->registro_id, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro,label: "Cliente");
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_comprador_seleccionado_id  = $inm_prospecto_id;

        $columns_ds = array('inm_status_comprador_descripcion');
        $filtro_status['inm_status_comprador.id'] = $this->registro['inm_status_comprador_id'];
        $inm_status_comprador_id = (new inm_status_comprador_html(html: $this->html_base))->
        select_inm_status_comprador_id(cols: 6, con_registros: true,
            id_selected: $this->registro['inm_status_comprador_id'], link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro_status, label: "Status Actual");
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_status_comprador_id, header: $header, ws: $ws);
        }
        $this->inputs->actual_inm_status_comprador_id  = $inm_status_comprador_id;

        $filtro_relacion = array('inm_comprador.id' => $this->registro_id, 'inm_rel_ubi_comp.status' => 'activo');
        $relaciones = (new inm_rel_ubi_comp(link: $this->link))->filtro_and(filtro: $filtro_relacion);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener ubicaciones relacionadas', data: $relaciones,
                header: $header, ws: $ws);
        }

        $this->buttons_proceso_ubicacion = array();
        foreach ($relaciones->registros as $relacion) {
            $ubicacion_id = (int)$relacion['inm_ubicacion_id'];
            if (isset($this->buttons_proceso_ubicacion[$ubicacion_id])) {
                continue;
            }
            $button = $this->html->button_href(accion: 'proceso_ubicacion',
                etiqueta: 'Ver ubicacion', registro_id: $ubicacion_id,
                seccion: 'inm_ubicacion', style: 'primary', css_extra: 'item-br', cols: 12);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar boton de ubicacion', data: $button,
                    header: $header, ws: $ws);
            }
            $this->buttons_proceso_ubicacion[$ubicacion_id] = $button;
        }

        $btn_action_next = $this->html->hidden('btn_action_next', value: 'proceso_cliente');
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


    public function asigna_por_ingresar(bool $header, bool $ws = false): array|stdClass
    {

        $filtro['inm_comprador.id']= $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente(link: $this->link))->filtro_and(filtro:$filtro);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $filtro_che['inm_comprador.id'] = $this->registro_id;
        $r_avaluo = (new inm_avaluo(link: $this->link))->filtro_and(filtro: $filtro_che);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $r_avaluo,
                header: $header, ws: $ws);
        }

        if($r_avaluo->n_registros > 0) {
            $this->row_upd->metros_terreno = $r_avaluo->registros[0]['inm_avaluo_metros_terreno'];
            $this->row_upd->metros_construidos = $r_avaluo->registros[0]['inm_avaluo_metros_construidos'];
            $this->row_upd->valor_avaluo = $r_avaluo->registros[0]['inm_avaluo_valor_avaluo'];
        }


        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'metros_terreno',
            keys_selects:$keys_selects, place_holder: 'Metros de Terreno');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'metros_construidos',
            keys_selects:$keys_selects, place_holder: 'Metros de Construidos');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'valor_avaluo',
            keys_selects:$keys_selects, place_holder: 'Valor Avaluo');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $documento = $this->html->input_file(cols: 12,name: 'avaluo',row_upd:  new stdClass(),value_vacio:  false,
            place_holder: 'Avaluo',required: false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento, header: $header,ws:  $ws);
        }
        $this->inputs->avaluo = $documento;

        $documento_poder = $this->html->input_file(cols: 12, name: 'poder', row_upd: new stdClass(), value_vacio: false,
            place_holder: 'Escritura Poder',required: false);
        if (errores::$error) {
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs', data: $documento_poder, header: $header, ws: $ws);
        }

        $this->inputs->documento_poder = $documento_poder;

        $columns_ds = array('com_cliente_rfc','com_cliente_razon_social');
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro:  array(), key: 'com_cliente_id',
            keys_selects:$keys_selects, id_selected: $registro->registros[0]['com_cliente_id'], label: 'Cliente',
            columns_ds : $columns_ds,disabled: true);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }

        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }
        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] == 'proceso_cliente') {
            $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana4');
        }
        $link_inm_avaluo_alta_bd = $this->obj_link->link_alta_bd(link: $this->link,
            seccion: 'inm_avaluo',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_inm_avaluo_alta_bd,
                header: $header,ws:  $ws);
        }
        $this->link_inm_avaluo_alta_bd = $link_inm_avaluo_alta_bd;

        $filtro_rel_ubi['inm_rel_ubi_comp.status'] = 'activo';
        $filtro_rel_ubi['inm_comprador.id'] = $this->registro['inm_comprador_id'];
        $r_inm_rel_ubi_comp = (new inm_rel_ubi_comp(link: $this->link))->filtro_and(filtro: $filtro_rel_ubi);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $r_inm_rel_ubi_comp,
                header: $header,ws:  $ws);
        }

        if($r_inm_rel_ubi_comp->n_registros > 0) {
            $filtro_doc['inm_ubicacion.id'] = $r_inm_rel_ubi_comp->registros[0]['inm_ubicacion_id'];
            $filtro_doc['doc_tipo_documento.id'] = 35;
            $r_inm_doc_ubicacion_reg = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_doc);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al generar link', data: $r_inm_doc_ubicacion_reg,
                    header: $header, ws: $ws);
            }

            if ($r_inm_doc_ubicacion_reg->n_registros > 0) {
                $this->descripcion_doc_ubicacion_escritura = "Escritura Poder";

                $button_inm_doc_ubicacion_escritura_descarga = $this->html->button_href(accion: 'descarga',
                    etiqueta: 'Descarga', registro_id: $r_inm_doc_ubicacion_reg->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_ubicacion_escritura_descarga, header: $header, ws: $ws);
                }

                $this->button_inm_doc_ubicacion_escritura_descarga = $button_inm_doc_ubicacion_escritura_descarga;

                $button_inm_doc_ubicacion_escritura_vista_previa = $this->html->button_href(accion: 'vista_previa',
                    etiqueta: 'Vista Previa', registro_id: $r_inm_doc_ubicacion_reg->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_ubicacion_escritura_vista_previa, header: $header, ws: $ws);
                }

                $this->button_inm_doc_ubicacion_escritura_vista_previa = $button_inm_doc_ubicacion_escritura_vista_previa;

                $button_inm_doc_ubicacion_escritura_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                    etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_ubicacion_reg->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'success');
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_ubicacion_escritura_descarga_zip, header: $header, ws: $ws);
                }

                $this->button_inm_doc_ubicacion_escritura_descarga_zip = $button_inm_doc_ubicacion_escritura_descarga_zip;

                $params = array('accion_retorno' => 'proceso_cliente', 'seccion_retorno' => 'inm_comprador',
                    'id_retorno' => $this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                    'pestana_actual' => 'pestana4');
                $button_inm_doc_ubicacion_escritura_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                    etiqueta: 'Elimina', registro_id: $r_inm_doc_ubicacion_reg->registros[0]['inm_doc_ubicacion_id'],
                    seccion: 'inm_doc_ubicacion', style: 'danger', params: $params);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al integrar button',
                        data: $button_inm_doc_ubicacion_escritura_elimina_bd, header: $header, ws: $ws);
                }

                $this->button_inm_doc_ubicacion_escritura_elimina_bd = $button_inm_doc_ubicacion_escritura_elimina_bd;
            }
        }

        $filtro_inm_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_inm_doc['doc_tipo_documento.id'] = 38;
        $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_inm_doc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar doc',data:  $r_inm_doc_comprador,
                header: $header,ws:  $ws);
        }

        if($r_inm_doc_comprador->n_registros > 0) {
            $this->descripcion_doc_comprador = "Avaluo";

            $button_inm_doc_comprador_descarga = $this->html->button_href(accion: 'descarga', etiqueta: 'Descarga',
                registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga = $button_inm_doc_comprador_descarga;

            $button_inm_doc_comprador_vista_previa = $this->html->button_href(accion: 'vista_previa',
                etiqueta: 'Vista Previa', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_vista_previa, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_vista_previa = $button_inm_doc_comprador_vista_previa;

            $button_inm_doc_comprador_descarga_zip = $this->html->button_href(accion: 'descarga_zip',
                etiqueta: 'Descarga ZIP', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'success');
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button',
                    data: $button_inm_doc_comprador_descarga_zip, header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_descarga_zip = $button_inm_doc_comprador_descarga_zip;

            $params = array('accion_retorno'=>'proceso_cliente','seccion_retorno'=>'inm_comprador',
                'id_retorno'=>$this->registro_id, 'pestana_general_actual' => 'pestanageneral2',
                'pestana_actual' => 'pestana4');
            $button_inm_doc_comprador_elimina_bd = $this->html->button_href(accion: 'elimina_bd',
                etiqueta: 'Elimina', registro_id: $r_inm_doc_comprador->registros[0]['inm_doc_comprador_id'],
                seccion: 'inm_doc_comprador', style: 'danger',params: $params);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar button', data: $button_inm_doc_comprador_elimina_bd,
                    header: $header, ws: $ws);
            }

            $this->button_inm_doc_comprador_elimina_bd = $button_inm_doc_comprador_elimina_bd;
        }

        return $base;
    }

    public function asigna_ingresado(bool $header, bool $ws = false): array|stdClass
    {

        $filtro['inm_comprador.id']= $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente(link: $this->link))->filtro_and(filtro:$filtro);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'mts_terrenos',
            keys_selects:$keys_selects, place_holder: 'Metros de Terreno');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'mts_construidos',
            keys_selects:$keys_selects, place_holder: 'Metros de Construidos');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'valor_avaluo',
            keys_selects:$keys_selects, place_holder: 'Valor Avaluo');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $documento = $this->html->input_file(cols: 12,name: 'avaluo',row_upd:  new stdClass(),value_vacio:  false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento, header: $header,ws:  $ws);
        }

        $this->inputs->documento = $documento;

        $columns_ds = array('com_cliente_rfc','com_cliente_razon_social');
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro:  array(), key: 'com_cliente_id',
            keys_selects:$keys_selects, id_selected: $registro->registros[0]['com_cliente_id'], label: 'Cliente',
            columns_ds : $columns_ds,disabled: true);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }

        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);

        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_ingresado_bd = $this->obj_link->link_con_id(accion:'ingresado_bd',
            link: $this->link,registro_id: $this->registro_id,seccion: 'inm_comprador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_ingresado_bd,
                header: $header,ws:  $ws);
        }

        $this->link_ingresado_bd = $link_ingresado_bd;

        $button_solicitud_infonavit = $this->html->button_href(accion: 'solicitud_infonavit',
            etiqueta: 'Solicitud Infonavit', registro_id: $this->registro_id, seccion: 'inm_comprador',
            style: 'success');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar button',
                data: $button_solicitud_infonavit, header: $header, ws: $ws);
        }

        $this->button_solicitud_infonavit = $button_solicitud_infonavit;

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        return $base;
    }

    final public function asigna_avaluo_bd(bool $header, bool $ws = false): array|stdClass{

        $this->link->beginTransaction();

        $retorno = (new \gamboamartin\inmuebles\controllers\_base())->init_retorno();
        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de retorno', data: $retorno,
                header: true, ws: false);
        }

        $inm_comprador_id = $this->registro_id;
        $inm_co_acreditado_ins['nss'] = $_POST['nss'];
        $inm_co_acreditado_ins['curp'] = $_POST['curp'];
        $inm_co_acreditado_ins['rfc'] = $_POST['rfc'];
        $inm_co_acreditado_ins['apellido_paterno'] = $_POST['apellido_paterno'];
        $inm_co_acreditado_ins['apellido_materno'] = $_POST['apellido_materno'];
        $inm_co_acreditado_ins['nombre'] = $_POST['nombre'];
        $inm_co_acreditado_ins['lada'] = $_POST['lada'];
        $inm_co_acreditado_ins['numero'] = $_POST['numero'];
        $inm_co_acreditado_ins['celular'] = $_POST['celular'];
        $inm_co_acreditado_ins['genero'] = $_POST['genero'];
        $inm_co_acreditado_ins['correo'] = $_POST['correo'];
        $inm_co_acreditado_ins['nombre_empresa_patron'] = $_POST['nombre_empresa_patron'];
        $inm_co_acreditado_ins['nrp'] = $_POST['nrp'];
        $inm_co_acreditado_ins['lada_nep'] = $_POST['lada_nep'];
        $inm_co_acreditado_ins['numero_nep'] = $_POST['numero_nep'];
        $inm_co_acreditado_ins['extension_nep'] = $_POST['extension_nep'];

        $result = (new inm_comprador(link: $this->link))->asigna_nuevo_co_acreditado_bd(
            inm_comprador_id: $inm_comprador_id, inm_co_acreditado: $inm_co_acreditado_ins);

        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos',data:  $result,header:  $header,ws:  $ws);
        }
        $this->link->commit();


        $out = (new \gamboamartin\inmuebles\controllers\_base())->out(controlador: $this,header:  $header,
            result:  $result,retorno:  $retorno, ws: $ws);
        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al dar salida', data: $out,
                header: true, ws: false);
        }

        $result->siguiente_view = $retorno->siguiente_view;


        return $result;
    }

    public function asigna_en_avaluo(bool $header, bool $ws = false): array|stdClass
    {

        $filtro_rel['inm_comprador.id'] = $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente($this->link))->filtro_and(filtro: $filtro_rel);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $registro_valuador = (new inm_rel_cliente_valuador($this->link))->filtro_and(filtro: $filtro_rel);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $inm_valuador_id = -1;
        if($registro_valuador->n_registros > 0){
            $inm_valuador_id = $registro_valuador->registros[0]['inm_valuador_id'];
            $this->existe_valuador = true;
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_valuador_descripcion');
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro:  array(), key: 'inm_valuador_id',
            keys_selects: $keys_selects, id_selected: $inm_valuador_id, label: 'Valuador', columns_ds : $columns_ds);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $columns_ds = array('com_cliente_rfc','com_cliente_razon_social');
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro:  array(), key: 'com_cliente_id',
            keys_selects:$keys_selects, id_selected: $registro->registros[0]['com_cliente_id'], label: 'Cliente',
            columns_ds : $columns_ds);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        /* Correo */
        $archivos_cliente = array();
        $archivos_ubicacion = array();
        if($registro_valuador->n_registros > 0) {
            $correo = $registro_valuador->registros[0]['gt_proveedor_correo'];

            $imp_rel_comprador_com_cliente = (new inm_rel_comprador_com_cliente(link: $this->link))
                ->imp_rel_comprador_com_cliente(inm_comprador_id: $this->registro_id);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener imp_rel_comprador_com_cliente',
                    data: $imp_rel_comprador_com_cliente, header: $header, ws: $ws);
            }

            $imp_rel_ubi_comp = (new inm_rel_ubi_comp(link: $this->link))->imp_rel_ubi_comp(
                inm_comprador_id: $this->registro_id);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener imp_rel_ubi_comp', data: $imp_rel_ubi_comp,
                    header: $header, ws: $ws);
            }

            $inm_co_acreditados = (new _inm_comprador())->inm_co_acreditados(inm_comprador_id: $this->registro_id,
                link: $this->link);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener compradores', data: $inm_co_acreditados,
                    header: $header, ws: $ws);
            }

            $co_acreditado_nombre_completo = '';
            if(count($inm_co_acreditados) > 0) {
                $co = $inm_co_acreditados[0];

                $partes = array_filter([
                    trim($co['inm_co_acreditado_nombre'] ?? ''),
                    trim($co['inm_co_acreditado_apellido_paterno'] ?? ''),
                    trim($co['inm_co_acreditado_apellido_materno'] ?? '')
                ]);

                if (!empty($partes)) {
                    $co_acreditado_nombre_completo = ' y ' . mb_strtoupper(implode(' ', $partes));
                }
            }

            $this->receptor = $correo;
            $this->asunto_avaluo = "DOCS PARA AVALUÓ: $imp_rel_ubi_comp[inm_ubicacion_ubicacion]";

            $this->mensaje_avaluo = "
                <div class='mmMenasajePred'>
                    <p>
                        Buen día, esperando se encuentren de la mejor manera, envío documentación requerida para la elaboración de avalúo, el inmueble está ubicado en <strong>{$imp_rel_ubi_comp['inm_ubicacion_ubicacion']}</strong>, de antemano gracias por su apoyo.
                    </p>
                    
                    <p>
                        <strong>VENDEDOR:</strong>
                        {$imp_rel_ubi_comp['inm_ubicacion_razon_social']}.
                        <br>
                        <strong>COMPRADOR:</strong>
                        {$imp_rel_ubi_comp['inm_comprador_razon_social']}{$co_acreditado_nombre_completo}.
                    
                    </p>
                    
                    <strong>DATOS DEL INMUEBLE:</strong>
                    
                    <ul>
                        <li>
                            PRECIO DE VENTA:
                            $" . number_format(
                                (float)$imp_rel_ubi_comp['inm_rel_ubi_comp_precio_operacion'],
                        2
                            ) . "
                        </li>
                        <li>
                            NÚMERO DE RECÁMARAS:
                            {$imp_rel_ubi_comp['inm_ubicacion_recamaras']}
                        </li>
                        <li>
                            NÚMERO DE BAÑOS:
                            {$imp_rel_ubi_comp['inm_ubicacion_baños']}
                        </li>
                        <li>
                            ESTACIONAMIENTOS:
                            {$imp_rel_ubi_comp['inm_ubicacion_estacionamientos']}
                        </li>
                        <li>
                            GEOLOCALIZACIÓN:
                            {$imp_rel_ubi_comp['inm_ubicacion_longitud']},
                            {$imp_rel_ubi_comp['inm_ubicacion_latitud']}
                        </li>
                        <li>
                            <a href=\"{$imp_rel_ubi_comp['inm_ubicacion_url']}\" target=\"_blank\">
                                {$imp_rel_ubi_comp['inm_ubicacion_url']}
                            </a>
                        </li>
                        <li>
                            ENTRE CALLES:
                            {$imp_rel_ubi_comp['inm_ubicacion_entre_calle_1']}
                            Y
                            {$imp_rel_ubi_comp['inm_ubicacion_entre_calle_2']}
                        </li>
                    </ul>
                    
                    <p>
                        Nos apoya en hacernos llegar el avaluó previo a cerrarlo, necesitamos saber el valor antes de cerrarlo.
                    </p>
                </div>
            ";

            $filtro['inm_conf_docs_comprador.es_foto'] = 'inactivo';
            $filtro['inm_conf_docs_comprador.con_conyuge'] = 'inactivo';
            $filtro['inm_conf_docs_comprador.con_co_acreditado'] = 'inactivo';
            $filtro['inm_conf_docs_comprador.con_beneficiario'] = '0';
            $filtro['inm_institucion_hipotecaria.id'] = $registro->registros[0]['inm_institucion_hipotecaria_id'];
            $filtro['inm_conf_docs_comprador.envio_avaluo'] = 'activo';
            /*$not_in = array();
            $not_in['llave'] = 'doc_tipo_documento.descripcion';
            $not_in['values'] = array('VIGENCIA INE', 'RELACIONES LABORALES', 'AFORE','ESCRITURA', 'AVALUO',
                'SIC', 'CONSTANCIA DE CREDITO', 'ANEXOS', 'INSTITUCION DE CREDITO', 'NOTIFICACION DE DESCUENTO',
                'ISR NOTARIA', 'VALIDACION PODER', 'ACUSE DEL PATRON', 'SOLICITUD AVALUO FIRMADA',
                'CONFIRMACION COTEJO');*/
            $inm_conf_docs_comprador = (new inm_conf_docs_comprador(link: $this->link))->filtro_and(
                filtro: $filtro/*, not_in: $not_in*/);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_comprador',
                    data:  $inm_conf_docs_comprador,header:  $header, ws:  $ws);
            }

            foreach ($inm_conf_docs_comprador->registros as $conf_doc) {
                $filtro_doc['doc_tipo_documento.id'] = $conf_doc['doc_tipo_documento_id'];
                $filtro_doc['inm_comprador.id'] = $this->registro_id;
                $docs = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_doc);
                if(errores::$error){
                    return $this->retorno_error(mensaje: 'Error al obtener documento',data:  $docs,header:  $header,
                        ws:  $ws);
                }

                $archivos_cliente[] = array(
                    'doc_tipo_documento_descripcion' => $conf_doc['doc_tipo_documento_descripcion'],
                    'doc_documento_id' => $docs->registros[0]['doc_documento_id'] ?? -1);
            }

            $filtro_ubi['inm_conf_docs_ubicacion.es_foto'] = 'inactivo';
            $filtro_ubi['inm_conf_docs_ubicacion.con_conyuge'] = 'inactivo';
            $filtro_ubi['inm_conf_docs_ubicacion.con_co_acreditado'] = 'inactivo';
            $filtro_ubi['inm_conf_docs_ubicacion.envio_avaluo'] = 'activo';

            /*$not_in = array();
            $not_in['llave'] = 'doc_tipo_documento.descripcion';
            $not_in['values'] = array('VIGENCIA INE', 'PODER ORIGINAL', 'CONTRATO PROMESA COMPRAVENTA',
                'CANCELACION HIPOTECA', 'ESTADO DE CUENTA HISTORICO', 'ISR EXENTO', 'CNA AGUA', 'CNA PREDIAL', 'RPPC',
                'COPIA PODER');*/
            $inm_conf_docs_prospecto = (new inm_conf_docs_ubicacion(link: $this->link))->filtro_and(
                filtro: $filtro_ubi/*, not_in: $not_in*/);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_prospecto',
                    data: $inm_conf_docs_prospecto, header: $header, ws: $ws);
            }

            foreach ($inm_conf_docs_prospecto->registros as $conf_doc) {
                $filtro_doc_ubi['doc_tipo_documento.id'] = $conf_doc['doc_tipo_documento_id'];
                $filtro_doc_ubi['inm_ubicacion.id'] = $imp_rel_ubi_comp['inm_ubicacion_id'];
                $docs = (new inm_doc_ubicacion(link: $this->link))->filtro_and(filtro: $filtro_doc_ubi);
                if (errores::$error) {
                    return $this->retorno_error(mensaje: 'Error al obtener documento', data: $docs, header: $header,
                        ws: $ws);
                }

                $archivos_ubicacion[] = array(
                    'doc_tipo_documento_descripcion' => $conf_doc['doc_tipo_documento_descripcion'],
                    'doc_documento_id' => $docs->registros[0]['doc_documento_id'] ?? -1);
            }
        }

        $this->documentos_cliente = $archivos_cliente;
        $this->documentos_ubicacion = $archivos_ubicacion;

        $documento = $this->html->input_file(cols: 12, name: 'solicitud_avaluo_firmada',
            row_upd: new stdClass(), value_vacio: false, place_holder: 'Solicitud Avaluo Firmada');
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento, header: $header,ws:  $ws);
        }

        $this->inputs->documento_avaluo = $documento;

        $params = array();
        if (isset($_GET['accion']) && $_GET['accion'] == 'proceso_cliente') {
            $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana3');
        }
        $link_inm_rel_cliente_valuador_alta_bd = $this->obj_link->link_alta_bd(link: $this->link,
            seccion: 'inm_rel_cliente_valuador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_inm_rel_cliente_valuador_alta_bd,
                header: $header,ws:  $ws);
        }
        $this->link_inm_rel_cliente_valuador_alta_bd = $link_inm_rel_cliente_valuador_alta_bd;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] === 'proceso_cliente') {
            $params = array('pestana_general_actual' => 'pestanageneral2', 'pestana_actual' => 'pestana3');
        }
        $link_envia_correo_bd = $this->obj_link->link_con_id(
            accion: 'envia_correo_bd', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_envia_correo_bd, header: $header, ws: $ws);
        }

        $this->link_envia_correo_bd = $link_envia_correo_bd;

        $button_solicitud_avaluo = $this->html->button_href(accion: 'solicitud_avaluo',
            etiqueta: 'Solicitud Avaluo', registro_id: $this->registro_id, seccion: 'inm_comprador',
            style: 'success', target: '_blank');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar button',
                data: $button_solicitud_avaluo, header: $header, ws: $ws);
        }

        $this->button_solicitud_avaluo = $button_solicitud_avaluo;

        $button_envia_correo = $this->html->button_para_java(id_css: 'envia_correo', style: 'success',
            tag:  'Enviar Correo', css_extra: 'col-sm-12');
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al btn_collapse_all',data:  $button_envia_correo, header: $header,ws:  $ws);
        }

        $this->button_envia_correo = $button_envia_correo;

        $this->keys_selects = array_merge($keys_selects, $this->keys_selects);

        return $base;
    }

    public function autorizado_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $inm_bit_comp = (new inm_bitacora_status_comprador(link: $this->link))->existe_status_comprador(
            inm_comprador_id: $this->registro_id, values: array('11'));
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener bitacora status comp', data: $inm_bit_comp,
                header: $header, ws: $ws);
        }

        if ($inm_bit_comp->n_registros > 0) {
            return $this->retorno_error(mensaje: 'Error el cliente ya esta cancelado', data: $inm_bit_comp,
                header: $header, ws: $ws);
        }

        $filtro_exi['inm_comprador.id'] = $this->registro_id;
        $filtro_exi['inm_status_comprador.id'] = 6;
        $existe = (new inm_bitacora_status_comprador(link: $this->link))->existe(filtro: $filtro_exi);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            $registro = array();
            $registro['inm_comprador_id'] = $this->registro_id;
            $registro['inm_status_comprador_id'] = 6;
            $registro['fecha_status'] = date('Y-m-d\TH:i:s');
            $r_inm_bitacora_status_comprador = (new inm_bitacora_status_comprador(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_comprador,
                    header: $header, ws: $ws);
            }
        }

        $filtro_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 39;
        $existe = (new inm_doc_comprador(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            if (trim($_FILES['sic']['name']) !== '') {
                $_FILES['documento'] = $_FILES['sic'];
                $registro = array();
                $registro['inm_comprador_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 39;
                $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_comprador,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 40;
        $existe = (new inm_doc_comprador(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            if (trim($_FILES['constancia_credito']['name']) !== '') {
                $_FILES['documento'] = $_FILES['constancia_credito'];
                $registro = array();
                $registro['inm_comprador_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 40;
                $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_comprador,
                        header: $header, ws: $ws);
                }
            }
        }

        $registro_mod = array();
        $registro_mod['inm_notaria_id'] = $_POST['inm_notaria_id'];
        $r_mod_comprador = (new inm_comprador(link: $this->link))->modifica_bd(
            registro: $registro_mod,id: $this->registro_id);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_mod_comprador,
                header: $header, ws: $ws);
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'proceso_cliente', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }


    /**
     * Integra los campos para las vistas de frontend base
     * @return array
     * @version 1.106.1
     */
    protected function campos_view(): array
    {
        $keys = new stdClass();
        $keys->inputs = array('descripcion', 'descuento_pension_alimenticia_dh',
            'descuento_pension_alimenticia_fc','monto_credito_solicitado_dh','monto_ahorro_voluntario','nss','curp',
            'rfc','apellido_paterno','apellido_materno','nombre','calle','numero_exterior','numero_interior','telefono',
            'nombre_empresa_patron','nrp_nep','lada_nep','numero_nep','extension_nep','lada_com','numero_com',
            'cel_com','correo_com','sub_cuenta','monto_final','descuento','puntos', 'telefono_casa',
            'correo_empresa','mts_construidos','mts_terrenos','metros_construidos','metros_terreno', 'valor_avaluo',
            'numero_escritura','isr','nombre_beneficiario','monto_transferencia','efectivo','monto','numero_cheque',
            'transferencia','serie','folio','exportacion','observaciones_factura','descripcion_factura','unidad',
            'cuenta_predial','cantidad','valor_unitario','subtotal','descuento_factura','total',
            'observaciones_nota_credito', 'valor_unitario_nota_credito','descripcion_nota_credito',
            'observaciones_complemento_pago', 'valor_unitario_complemento_pago','descripcion_complemento_pago',
            'numero_credito', 'pago_precio_compra_venta','pago_parcial_precio_compra_venta','pago_propio_peculio',
            'pago_cuv','uuid', 'etapa','area_empresa');
        $keys->selects = array();
        $keys->fechas = array('fecha_factura');
        $keys->textareas = array('direccion_empresa');

        $init_data = array();
        $init_data['inm_producto_infonavit'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_credito'] = "gamboamartin\\inmuebles";
        $init_data['inm_attr_tipo_credito'] = "gamboamartin\\inmuebles";
        $init_data['inm_destino_credito'] = "gamboamartin\\inmuebles";
        $init_data['inm_plazo_credito_sc'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_discapacidad'] = "gamboamartin\\inmuebles";
        $init_data['inm_persona_discapacidad'] = "gamboamartin\\inmuebles";
        $init_data['inm_estado_civil'] = "gamboamartin\\inmuebles";
        $init_data['inm_institucion_hipotecaria'] = "gamboamartin\\inmuebles";
        $init_data['inm_sindicato'] = "gamboamartin\\inmuebles";
        $init_data['inm_nacionalidad'] = "gamboamartin\\inmuebles";
        $init_data['inm_ocupacion'] = "gamboamartin\\inmuebles";
        $init_data['inm_valuador'] = "gamboamartin\\inmuebles";
        $init_data['com_cliente'] = "gamboamartin\\comercial";
        $init_data['adm_estado_civil'] = "gamboamartin\\administrador";
        $init_data['inm_tipo_cheque'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_gasto'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_exento'] = "gamboamartin\\inmuebles";
        $init_data['inm_notaria'] = "gamboamartin\\inmuebles";
        $init_data['inm_conf_cuenta_notaria'] = "gamboamartin\\inmuebles";

        $init_data['bn_cuenta'] = "gamboamartin\\banco";

        $init_data['com_sucursal'] = "gamboamartin\\comercial";
        $init_data['com_agente'] = "gamboamartin\\comercial";
        $init_data['fc_csd'] = "gamboamartin\\facturacion";
        $init_data['cat_sat_tipo_de_comprobante'] = "gamboamartin\\cat_sat";
        $init_data['com_tipo_cambio'] = "gamboamartin\\comercial";
        $init_data['com_producto'] = "gamboamartin\\comercial";
        $init_data['cat_sat_obj_imp'] = "gamboamartin\\cat_sat";
        $init_data['cat_sat_conf_imps'] = "gamboamartin\\cat_sat";
        $init_data['fc_factura'] = "gamboamartin\\facturacion";
        $init_data['org_sucursal'] = "gamboamartin\\organigrama";

        $init_data = (new _base_paquete())->init_data_domicilio(init_data: $init_data);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al inicializar campo view',data:  $init_data);
        }

        $init_data['cat_sat_regimen_fiscal'] = "gamboamartin\\cat_sat";
        $init_data['cat_sat_moneda'] = "gamboamartin\\cat_sat";
        $init_data['cat_sat_forma_pago'] = "gamboamartin\\cat_sat";
        $init_data['cat_sat_metodo_pago'] = "gamboamartin\\cat_sat";
        $init_data['cat_sat_uso_cfdi'] = "gamboamartin\\cat_sat";
        $init_data['com_tipo_cliente'] = "gamboamartin\\comercial";
        $init_data['cat_sat_tipo_persona'] = "gamboamartin\\cat_sat";
        $init_data['bn_cuenta'] = "gamboamartin\\banco";
        $init_data['adm_estado_civil'] = "gamboamartin\\administrador";
        $init_data['inm_tipo_credito'] = "gamboamartin\\inmuebles";
        $init_data['inm_tipo_venta'] = "gamboamartin\\inmuebles";

        $campos_view = $this->campos_view_base(init_data: $init_data,keys:  $keys);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al inicializar campo view',data:  $campos_view);
        }

        return $campos_view;
    }

    public function cancelado(bool $header, bool $ws = false): array|stdClass
    {
        $template = parent::modifica(header: false); // TODO: Change the autogenerated stub
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar template', data: $template, header: $header, ws: $ws);
        }

        $columns_ds = array('inm_comprador_nss', 'inm_comprador_nombre', 'inm_comprador_apellido_paterno',
            'inm_comprador_apellido_materno');

        foreach ($columns_ds as $index => $key){
            if(trim($this->registro[$key]) === ''){
                unset($columns_ds[$index]);
            }
        }

        $filtro['inm_comprador.id'] = $this->registro_id;
        $inm_prospecto_id = (new inm_comprador_html(html: $this->html_base))->select_inm_comprador_id(
            cols: 12, con_registros: true, id_selected: $this->registro_id, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_comprador_seleccionado_id  = $inm_prospecto_id;

        $filtro_status['inm_status_comprador.es_cancelado'] = 'activo';
        $r_inm_status_comprador = (new inm_status_comprador(link: $this->link))->filtro_and(filtro: $filtro_status);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $r_inm_status_comprador,
                header: $header, ws: $ws);
        }

        $id_selected = -1;
        if ($r_inm_status_comprador->n_registros > 0) {
            $id_selected = $r_inm_status_comprador->registros[0]['inm_status_comprador_id'];
        }
        $columns_ds = array();
        $columns_ds[] = 'inm_status_comprador_descripcion';

        $inm_status_comprador_id = (new inm_status_comprador_html(html: $this->html_base))->select_inm_status_comprador_id(
            cols: 6, con_registros: true, id_selected: $id_selected, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro_status, label: 'Status comprador');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $inm_status_comprador_id,
                header: $header, ws: $ws);
        }
        $this->inputs->inm_status_comprador_id = $inm_status_comprador_id;

        $filtro_status['inm_comprador.id'] = $this->registro_id;
        $r_inm_bitacora = (new inm_bitacora_status_comprador(link: $this->link))->filtro_and(filtro: $filtro_status);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $r_inm_bitacora,
                header: $header, ws: $ws);
        }

        $hoy = date('Y-m-d\TH:i:s');
        $observaciones = "";
        if($r_inm_bitacora->n_registros){
            $hoy = $r_inm_bitacora->registros[0]['inm_bitacora_status_comprador_fecha_status'];
            $observaciones = $r_inm_bitacora->registros[0]['inm_bitacora_status_comprador_observaciones'];
        }
        $fecha = $this->html->input_fecha(cols: 6, row_upd: new stdClass(), value_vacio: false, disabled: true,
            name: 'fecha_status', value: $hoy, value_hora: true);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar input fecha', data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha = $fecha;

        $input_observaciones = $this->html->input_text(cols: 12, disabled: false, name: 'observaciones', place_holder: 'Observaciones',
            row_upd: new stdClass(), value_vacio: false, required: false,value: $observaciones);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $input_observaciones,  header: $header, ws: $ws);
        }

        $this->inputs->observaciones = $input_observaciones;

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $inm_comprador_id,  header: $header, ws: $ws);
        }

        $this->inputs->inm_comprador_id = $inm_comprador_id;
        
        $params = array();
        $link_cancelado_bd = $this->obj_link->link_con_id(accion:'cancelado_bd',
            link: $this->link,registro_id: $this->registro_id,seccion: 'inm_comprador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_cancelado_bd,
                header: $header,ws:  $ws);
        }

        $this->link_cancelado_bd = $link_cancelado_bd;

        return $template;
    }

    public function cancelado_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $in_comp = array();
        $in_comp['llave'] = 'inm_status_comprador.id';
        $in_comp['values'] = array('9','10');

        $filtro_bit['inm_comprador.id'] = $_POST['inm_comprador_id'];
        $inm_bit_comp = (new inm_bitacora_status_comprador(link: $this->link))->filtro_and(filtro: $filtro_bit,
            in: $in_comp);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener etapas no validas', data: $inm_bit_comp,
                header: $header, ws: $ws);
        }

        if ($inm_bit_comp->n_registros > 0) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error esta en una etapa no habilitada para cancelar',
                data: $inm_bit_comp, header: $header, ws: $ws);
        }

        $imp_rel_ubi_comp = (new inm_rel_ubi_comp(link: $this->link))->existe_imp_rel_ubi_comp(
            inm_comprador_id: $_POST['inm_comprador_id']);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener imp_rel_ubi_comp', data: $imp_rel_ubi_comp,
                header: $header,ws: $ws);
        }

        if($imp_rel_ubi_comp['existe']){
            $registro_rel['status'] = 'inactivo';

            $imp_rel_ubi_comp = (new inm_rel_ubi_comp(link: $this->link))->modifica_bd(
                registro: $registro_rel, id: $imp_rel_ubi_comp['registro']['inm_rel_ubi_comp_id']);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al obtener imp_rel_ubi_comp', data: $imp_rel_ubi_comp,
                    header: $header,ws: $ws);
            }
        }

        $registro = array();
        $registro['inm_comprador_id'] = $_POST['inm_comprador_id'];
        $registro['inm_status_comprador_id'] = $_POST['inm_status_comprador_id'];
        $registro['fecha_status'] = date('Y-m-d\TH:i:s');
        $registro['observaciones'] = $_POST['observaciones'];
        $r_inm_bitacora_status_comprador = (new inm_bitacora_status_comprador(link: $this->link))->alta_registro(
            registro: $registro);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_comprador,
                header: $header, ws: $ws);
        }

        $this->link->commit();

        $params = array();
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'lista', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }


    public function co_acreditados(bool $header, bool $ws = false): array|stdClass
    {

        $r_modifica = (new _keys_selects())->base_co_acreditado(controler: $this,function: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $r_modifica,header: $header,ws: $ws);
        }


        return $r_modifica;
    }

    public function comisiones(bool $header, bool $ws = false): array|stdClass
    {
        $template = $this->modifica(header: false);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
        }

        $filtro['inm_comprador.id'] = $this->registro_id;
        $columns_ds = [
            'inm_comprador_nombre',
            'inm_comprador_apellido_paterno',
            'inm_comprador_apellido_materno',
            'inm_ubicacion_completa'
        ];
        $inm_comprador_id = (new inm_comprador_html(html: $this->html_base))->select_inm_comprador_id(
            cols: 12,con_registros:  true,id_selected:  $this->registro_id,link:  $this->link,filtro: $filtro, columns_ds: $columns_ds);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_comprador_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_comprador_id = $inm_comprador_id;

        $rels = (new inm_rel_comision_comprador(link: $this->link))->filtro_and(
            filtro: array('inm_rel_comision_comprador.inm_comprador_id' => $this->registro_id));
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
                registro_id: $rel['inm_rel_comision_comprador_id'], seccion: 'inm_rel_comision_comprador');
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

    public function cotejado_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $inm_bit_comp = (new inm_bitacora_status_comprador(link: $this->link))->existe_status_comprador(
            inm_comprador_id: $this->registro_id, values: array('11'));
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener bitacora status comp',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        if ($inm_bit_comp->n_registros > 0) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error el cliente ya esta cancelado',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        $filtro_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 87;
        $existe = (new inm_doc_comprador(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if (!$existe) {
            if (trim($_FILES['confirmacion_cotejo']['name']) !== '') {
                $_FILES['documento'] = $_FILES['confirmacion_cotejo'];
                $registro = array();
                $registro['inm_comprador_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 87;
                $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_comprador,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_exi['inm_comprador.id'] = $this->registro_id;
        $filtro_exi['inm_status_comprador.id'] = 9;
        $existe = (new inm_bitacora_status_comprador(link: $this->link))->existe(filtro: $filtro_exi);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            $registro = array();
            $registro['inm_comprador_id'] = $this->registro_id;
            $registro['inm_status_comprador_id'] = 9;
            $registro['fecha_status'] = date('Y-m-d\TH:i:s');
            $r_inm_bitacora_status_comprador = (new inm_bitacora_status_comprador(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_comprador,
                    header: $header, ws: $ws);
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'proceso_cliente', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }
    public function cobrado_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $inm_bit_comp = (new inm_bitacora_status_comprador(link: $this->link))->existe_status_comprador(
            inm_comprador_id: $this->registro_id, values: array('11'));
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener bitacora status comp',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        if ($inm_bit_comp->n_registros > 0) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error el cliente ya esta cancelado',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        if(isset($_POST['inm_tipo_gasto_id']) && trim($_POST['inm_tipo_gasto_id']) === '1') {
            $registro = array();
            $registro['inm_comprador_id'] = $this->registro_id;
            $registro['monto'] = $_POST['monto'];
            $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
            $registro['inm_tipo_cheque_id'] = $_POST['inm_tipo_cheque_id'];
            $registro['bn_cuenta_id'] = $_POST['bn_cuenta_sl_id'];
            $registro['numero_cheque'] = '';

            if(isset($_POST['numero_cheque'])){
                $registro['numero_cheque'] = $_POST['numero_cheque'];
            }

            $r_inm_cheque = (new inm_rel_cheque_comprador(link: $this->link))->alta_registro(registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_cheque,
                    header: $header, ws: $ws);
            }
        }

        if(isset($_POST['inm_tipo_gasto_id']) && trim($_POST['inm_tipo_gasto_id']) === '2') {
            $registro = array();
            $registro['inm_comprador_id'] = $this->registro_id;
            $registro['monto'] = $_POST['monto_transferencia'];
            $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
            $registro['bn_cuenta_id'] = $_POST['bn_cuenta_sl_trs_id'];

            $registro['transferencia'] = '';

            if(isset($_POST['transferencia'])){
                $registro['transferencia'] = $_POST['transferencia'];
            }
            $r_inm_transferencia = (new inm_rel_transferencia_comprador(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_transferencia,
                    header: $header, ws: $ws);
            }
        }

        if(isset($_POST['inm_tipo_gasto_id']) && trim($_POST['inm_tipo_gasto_id']) === '3') {
            $registro = array();
            $registro['inm_comprador_id'] = $this->registro_id;
            $registro['monto'] = $_POST['efectivo'];
            $registro['nombre_beneficiario'] = $_POST['nombre_beneficiario'];
            $r_inm_efectivo = (new inm_rel_efectivo_comprador(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_efectivo,
                    header: $header, ws: $ws);
            }
        }

        if(isset($_POST['alta_documento']) && trim($_POST['alta_documento']) !== '') {
            $inm_doc_comprador =  new inm_doc_comprador(link: $this->link);

            $tipos_documento_cheque = array();
            if(isset($_FILES['documentos_cheques'])) {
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
            if(isset($_FILES['documentos_transferencias'])) {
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

            $r_rel_doc_ubi_che = array();
            foreach ($tipos_documento_cheque AS $cheque_id => $doc) {
                $valor_documento = array();
                foreach ($doc AS $tipo_documento_id => $value) {
                    $valor_documento['name'] = $value['name'];
                    $valor_documento['tmp_name'] = $value['tmp_name'];

                    if ($valor_documento['name'] !== '' && $valor_documento['tmp_name'] !== '') {
                        $registro = array();
                        $registro['doc_tipo_documento_id'] = $tipo_documento_id;
                        $registro['inm_comprador_id'] = $this->registro_id;

                        $_FILES = array();
                        $_FILES['documento'] = $valor_documento;
                        $result = $inm_doc_comprador->alta_registro(registro: $registro);
                        if (errores::$error) {
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header,
                                ws: $ws);
                        }

                        $registro_rel = array();
                        $registro_rel['inm_cheque_id'] = $cheque_id;
                        $registro_rel['inm_doc_comprador_id'] = $result->registro_id;
                        $r_rel_doc_ubi_che = (new inm_rel_doc_cheque(link: $this->link))->alta_registro(registro: $registro_rel);
                        if (errores::$error) {
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_rel_doc_ubi_che,
                                header: $header, ws: $ws);
                        }
                    }
                }
            }

            $r_rel_doc_ubi_trs = array();
            foreach ($tipos_documento_transferencia AS $transferencia_id => $doc) {
                $valor_documento = array();
                foreach ($doc AS $tipo_documento_id => $value) {
                    $valor_documento['name'] = $value['name'];
                    $valor_documento['tmp_name'] = $value['tmp_name'];

                    if ($valor_documento['name'] !== '' && $valor_documento['tmp_name'] !== '') {
                        $registro = array();
                        $registro['doc_tipo_documento_id'] = $tipo_documento_id;
                        $registro['inm_comprador_id'] = $this->registro_id;

                        $_FILES = array();
                        $_FILES['documento'] = $valor_documento;
                        $result = $inm_doc_comprador->alta_registro(registro: $registro);
                        if (errores::$error) {
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $result, header: $header,
                                ws: $ws);
                        }

                        $registro_rel = array();
                        $registro_rel['inm_transferencia_id'] = $transferencia_id;
                        $registro_rel['inm_doc_comprador_id'] = $result->registro_id;
                        $r_rel_doc_ubi_trs = (new inm_rel_doc_transferencia(link: $this->link))->alta_registro(registro: $registro_rel);
                        if (errores::$error) {
                            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_rel_doc_ubi_trs,
                                header: $header, ws: $ws);
                        }
                    }
                }
            }
        }

        if(isset($_POST['avanza_etapa']) && trim($_POST['avanza_etapa']) !== '') {
            $filtro_exi['inm_comprador.id'] = $this->registro_id;
            $filtro_exi['inm_status_comprador.id'] = 10;
            $existe = (new inm_bitacora_status_comprador(link: $this->link))->existe(filtro: $filtro_exi);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                    header: $header, ws: $ws);
            }

            if (!$existe) {
                $registro = array();
                $registro['inm_comprador_id'] = $this->registro_id;
                $registro['inm_status_comprador_id'] = 10;
                $registro['fecha_status'] = date('Y-m-d\TH:i:s');
                $r_inm_bitacora_status_comprador = (new inm_bitacora_status_comprador(link: $this->link))->alta_registro(
                    registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_comprador,
                        header: $header, ws: $ws);
                }
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'proceso_cliente', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }

    public function descarga_expediente(bool $header, bool $ws = false){
        $comprime = $this->descarga_archivos(es_foto: 'inactivo', prefijo_zip: 'EXPEDIENTE', header: $header, ws: $ws);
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

        $filtro['inm_conf_docs_comprador.es_foto'] = $es_foto;
        $inm_conf_docs_comprador = (new inm_conf_docs_comprador(link: $this->link))->filtro_and(
            filtro: $filtro);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_comprador',
                data:  $inm_conf_docs_comprador,header:  $header, ws:  $ws);
        }

        $archivos = array();
        foreach ($inm_conf_docs_comprador->registros as $conf_doc) {
            $filtro_doc['doc_tipo_documento.id'] = $conf_doc['doc_tipo_documento_id'];
            $filtro_doc['inm_comprador.id'] = $this->registro_id;
            $docs = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_doc);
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

        $name = $registro->inm_comprador_id.".".$registro->inm_comprador_nombre;
        $name .= " ".$registro->inm_comprador_apellido_paterno;
        $name .= " ".$registro->inm_comprador_apellido_materno;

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

        $result_docs = (new _inm_comprador())->integra_inm_documentos(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar buttons',data:  $result_docs, header: $header,ws:  $ws);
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
        $this->inm_conf_docs_comprador = $temp;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] === 'proceso_cliente') {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => 'pestanacliente2');
        }
        $link_documento_bd = $this->obj_link->link_con_id(
            accion: 'documentos_bd', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_documento_bd, header: $header, ws: $ws);
        }

        $this->link_documento_bd = $link_documento_bd;

        $button_descarga_expediente = $this->html->button_href(accion: 'descarga_expediente',
            etiqueta: 'Expediente', registro_id: $this->registro_id, seccion: 'inm_comprador',
            style: 'success');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar button',
                data: $button_descarga_expediente, header: $header, ws: $ws);
        }

        $this->button_descarga_expediente = $button_descarga_expediente;

        return $this->inputs;

    }

    public function documentos_bd(bool $header, bool $ws = false): array|stdClass{

        $inm_bit_comp = (new inm_bitacora_status_comprador(link: $this->link))->existe_status_comprador(
            inm_comprador_id: $this->registro_id, values: array('11'));
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener bitacora status comp',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        if ($inm_bit_comp->n_registros > 0) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error el cliente ya esta cancelado',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        $inm_doc_comprador =  new inm_doc_comprador(link: $this->link);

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
                    $registro['inm_comprador_id'] = $this->registro_id;
                    $_FILES['documento'] = $valor;
                    $result = $inm_doc_comprador->alta_registro(registro: $registro);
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
        }        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: $accion, link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }
        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $result;
    }

    public function etapa(bool $header, bool $ws = false): array|stdClass
    {
        if(isset($_GET['accion']) && $_GET['accion'] == 'etapa') {
            $template = parent::modifica(header: false); // TODO: Change the autogenerated stub
            if (errores::$error) {
                $this->retorno_error(mensaje: 'Error al generar template', data: $template, header: $header, ws: $ws);
            }
        }

        $columns_ds[] = 'inm_status_comprador_descripcion';

        $inm_status_comprador_id = (new inm_status_comprador_html(html: $this->html_base))->select_inm_status_comprador_id(
            cols: 6, con_registros: true, id_selected: -1, link: $this->link, columns_ds: $columns_ds,
            filtro: array('inm_status_comprador.es_cancelado'=>'inactivo'), label: 'Status comprador');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener selector de etapa', data: $inm_status_comprador_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_status_comprador_id = $inm_status_comprador_id;

        $hoy = date('Y-m-d\TH:i:s');
        $fecha = $this->html->input_fecha(cols: 6, row_upd: new stdClass(), value_vacio: false, name: 'fecha_status',
            value: $hoy, value_hora: true);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar input fecha', data: $fecha, header: $header, ws: $ws);
        }

        $this->inputs->fecha_etapa = $fecha;

        $observaciones = $this->html->input_text(cols: 12, disabled: false, name: 'observaciones', place_holder: 'Observaciones',
            row_upd: new stdClass(), value_vacio: false, required: false);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $observaciones,  header: $header, ws: $ws);
        }

        $this->inputs->observaciones = $observaciones;

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $inm_comprador_id,  header: $header, ws: $ws);
        }

        $this->inputs->inm_comprador_id = $inm_comprador_id;

        $params = array();
        if(isset($_GET['accion']) && $_GET['accion'] == 'proceso_cliente') {
            $params = array('pestana_general_actual' => 'pestanageneral1', 'pestana_actual' => 'pestanacliente3');
        }
        $link_alta_bitacora= $this->obj_link->link_alta_bd(link: $this->link, seccion: 'inm_bitacora_status_comprador',
            params: $params);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar link', data: $link_alta_bitacora, header: $header,
                ws: $ws);
        }

        $this->link_alta_bitacora = $link_alta_bitacora;

        $etapas = (new inm_comprador(link: $this->link))->status_comprador(inm_comprador_id: $this->registro_id);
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

    public function exportar_xls(bool $header, bool $ws = false)
    {
        $nombre_hojas = array('Clientes');
        $keys_hojas = array();

        $registros = $this->result_inm_prosp();
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_prospecto_ubicacion', data: $registros, header: $header,
                ws: $ws);
        }

        $ths[] = array('etiqueta'=>'ID', 'campo'=>'inm_comprador_id');
        $ths[] = array('etiqueta'=>'Cliente', 'campo'=>'inm_comprador_razon_social');
        $ths[] = array('etiqueta'=>'Ubicacion', 'campo'=>'inm_ubicacion_completa');
        $ths[] = array('etiqueta'=>'Prospectador', 'campo'=>'com_agente_descripcion');
        $ths[] = array('etiqueta'=>'Cerrador', 'campo'=>'com_agente_cerrador_descripcion');
        $ths[] = array('etiqueta'=>'NSS', 'campo'=>'inm_comprador_nss');
        $ths[] = array('etiqueta'=>'Numero de Credito', 'campo'=>'inm_comprador_numero_credito');
        $ths[] = array('etiqueta'=>'Precalificación', 'campo'=>'inm_comprador_monto_credito_solicitado_dh');
        $ths[] = array('etiqueta'=>'Fecha de Alta', 'campo'=>'inm_comprador_fecha_alta');
        $ths[] = array('etiqueta'=>'Status Cliente', 'campo'=>'inm_status_comprador_descripcion');
        $ths[] = array('etiqueta'=>'Fecha Etapa', 'campo'=>'inm_fecha_status');
        $ths[] = array('etiqueta'=>'Mi Cuenta Infonavit', 'campo'=>'inm_comprador_password_mi_cuenta_infonavit');
        $ths[] = array('etiqueta'=>'Comentarios', 'campo'=>'inm_comprador_comentarios');

        /*$keys = array();
        foreach ($ths as $data_th) {
            $keys[] = $data_th['campo'];
        }*/

        $keys_hojas['Clientes'] = new stdClass();
        $keys_hojas['Clientes']->keys = $ths;
        $keys_hojas['Clientes']->registros = $registros->registros;

        $moneda = array();
        $totales_hoja = new stdClass();
        //$totales_hoja->prospecto_ubicacions = (array)$registros->totales;
        $xls = (new exportador())->genera_xls(header: $header, name: 'Clientes', nombre_hojas: $nombre_hojas,
            keys_hojas: $keys_hojas, path_base: $this->path_base, moneda: $moneda/*, totales_hoja: $totales_hoja*/);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener xls', data: $xls, header: $header, ws: $ws);
        }

    }

    private function archivos_post(string $campo): array
    {
        if (!isset($_FILES[$campo]['name'])) {
            return array();
        }

        $f = $_FILES[$campo];
        $nombres = (array)$f['name'];
        $archivos = array();
        foreach ($nombres as $i => $nombre) {
            $error = is_array($f['error']) ? $f['error'][$i] : $f['error'];
            if ($error === UPLOAD_ERR_NO_FILE || trim((string)$nombre) === '') {
                continue;
            }
            if ($error !== UPLOAD_ERR_OK) {
                return $this->errores->error(mensaje: 'Error al recibir el archivo ' . $nombre, data: $error);
            }
            $archivos[] = array(
                'name' => basename((string)$nombre),
                'tmp_name' => is_array($f['tmp_name']) ? $f['tmp_name'][$i] : $f['tmp_name'],
                'type' => is_array($f['type']) ? $f['type'][$i] : $f['type'],
                'size' => is_array($f['size']) ? $f['size'][$i] : $f['size'],
                'error' => $error);
        }

        return $archivos;
    }

    private function nombre_archivo_expediente(string $titular, string $respaldo): string
    {
        $titular = trim($titular);
        if ($titular === '' || strtoupper($titular) === 'POR ASIGNAR') {
            $titular = $respaldo;
        }

        $nombre_archivo = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $titular);
        if ($nombre_archivo === false) {
            $nombre_archivo = $titular;
        }
        $nombre_archivo = preg_replace('/[^A-Za-z0-9 ._-]/', '', $nombre_archivo) ?? '';
        $nombre_archivo = trim($nombre_archivo, " ._-");
        if ($nombre_archivo === '') {
            $nombre_archivo = $respaldo;
        }

        return 'EXPEDIENTE - ' . $nombre_archivo . '.pdf';
    }

    private function registra_expediente_correo(
        string $ruta,
        string $nombre,
        string $tipo_entidad,
        int $entidad_id
    ): array|stdClass|string {
        if (!is_file($ruta) || !is_readable($ruta)) {
            return $this->errores->error(
                mensaje: 'El PDF del expediente no existe o no puede leerse',
                data: $ruta
            );
        }

        $registro = array(
            'doc_tipo_documento_id' => 88,
            'name_out' => $nombre
        );

        $file = array(
            'name' => $nombre,
            'tmp_name' => $ruta,
            'type' => 'application/pdf',
            'size' => filesize($ruta),
            'error' => UPLOAD_ERR_OK
        );

        $_FILES['documento'] = $file;

        if ($tipo_entidad === 'comprador') {
            $moddelo = new inm_doc_comprador(link: $this->link);

            $registro['inm_comprador_id'] = $entidad_id;
            $moddelo->registro = $registro;

            $relacion = $moddelo->alta_bd();
        } elseif ($tipo_entidad === 'ubicacion') {
            $moddelo = new inm_doc_ubicacion(link: $this->link);

            $registro['inm_ubicacion_id'] = $entidad_id;
            $moddelo->registro = $registro;

            $relacion = $moddelo->alta_bd();
        } else {
            return $this->errores->error(
                mensaje: 'Tipo de entidad no válido para registrar expediente',
                data: $tipo_entidad
            );
        }
        if (errores::$error) {
            return $this->errores->error(
                mensaje: 'Error al vincular expediente con su entidad',
                data: $relacion
            );
        }

        return $relacion->registro['doc_documento_id'];
    }

    public function envia_correo_bd(bool $header, bool $ws = false)
    {

        $filtro_rel['inm_comprador.id'] = $this->registro_id;
        $registro_valuador = (new inm_rel_cliente_valuador($this->link))->filtro_and(filtro: $filtro_rel);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro_valuador,header: $header,ws: $ws);
        }

        $agrupar_documentos = false;
        if($registro_valuador->n_registros > 0) {
            if($registro_valuador->registros[0]['inm_valuador_expediente_agrupado'] === 'activo') {
                $agrupar_documentos = true;
            }
        }

        $orden_expediente_cliente = array('PRECALIFICACION INFONAVIT', 'INE', 'ACTA DE NACIMIENTO', 'CURP',
            'CONSTANCIA DE SITUACION FISCAL', 'TALLER', 'COMPROBANTE DE DOMICILIO');
        $orden_expediente_ubicacion = array('INE', 'ACTA DE NACIMIENTO', 'CURP', 'CONSTANCIA DE SITUACION FISCAL',
            'COMPROBANTE DE DOMICILIO', 'ESCRITURA', 'PREDIAL', 'AGUA');
        $this->link->beginTransaction();

        $filtro_rel_emisor['adm_usuario.id'] = $_SESSION['usuario_id'];
        $not_rel_emisor = (new inm_rel_usuario_emisor(link: $this->link))->filtro_and(filtro: $filtro_rel_emisor);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener emisor', data: $not_rel_emisor,
                header: $header, ws: $ws);
        }

        if($not_rel_emisor->n_registros > 0){
            $not_emisor = $not_rel_emisor->registros;
        }else{
            $filtro_emisor['not_emisor.predeterminado'] = 'activo';
            $not_emisor = (new not_emisor(link: $this->link))->filtro_and(filtro: $filtro_emisor);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener emisor', data: $not_emisor,
                    header: $header, ws: $ws);
            }

            $not_emisor = $not_emisor->registros;
        }

        $n_emisores = count($not_emisor);

        if ($n_emisores === 0) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error no existe emisor', data: $not_emisor, header: $header,
                ws: $ws);
        }

        $indice = mt_rand(0,$n_emisores-1);

        $not_mensaje_ins['asunto'] = $_POST['subject'];
        $not_mensaje_ins['mensaje'] = $_POST['message'];
        $not_mensaje_ins['not_emisor_id'] = $not_emisor[$indice]['not_emisor_id'];
        $r_not_mensaje = (new not_mensaje(link: $this->link))->alta_registro(registro: $not_mensaje_ins);
        if (errores::$error) {
            $this->link->rollBack();
            return (new errores())->error(mensaje: 'Error al insertar mensaje', data: $r_not_mensaje);
        }

        $modelo_receptor = new not_receptor(link: $this->link);
        $filtro_receptor['not_receptor.email'] = $_POST['to'];
        $r_receptor = $modelo_receptor->filtro_and(filtro: $filtro_receptor);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al validar existencia', data: $r_receptor,
                header: $header, ws: $ws);
        }

        if ($r_receptor->n_registros <= 0) {
            $modelo_receptor->registro['email'] = $_POST['to'];
            $not_receptor = $modelo_receptor->alta_bd();
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al generar receptor', data: $not_receptor,
                    header: $header, ws: $ws);
            }

            $not_receptor_id = $not_receptor->registro_id;
        }else{
            $not_receptor_id = $r_receptor->registros[0]['not_receptor_id'];
        }

        $registro_rel['not_mensaje_id'] =  $r_not_mensaje->registro_id;
        $registro_rel['not_receptor_id'] =$not_receptor_id;
        $r_not_rel_mensaje = (new not_rel_mensaje(link: $this->link))->alta_registro(registro: $registro_rel);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al generar relacion de mensaje y receptor',
                data: $r_not_rel_mensaje, header: $header, ws: $ws);
        }

        $cc = array();
        if(isset($_POST['cc']) && trim($_POST['cc']) !== '') {
            $cc = preg_split('/[;,]/', $_POST['cc']);
        }

        $cco = array();
        if(isset($_POST['bcc']) && trim($_POST['bcc']) !== '') {
            $cco = preg_split('/[;,]/', $_POST['bcc']);
        }

        $not_rel_mensaje = (new not_rel_mensaje(link: $this->link))->registro(
            registro_id: $r_not_rel_mensaje->registro_id);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error a obtener relacion de mensaje y receptor',
                data: $not_rel_mensaje, header: $header, ws: $ws);
        }

        $documentos_cliente_post = $_POST['documentos_cliente'] ?? array();
        $documentos_ubicacion_post = $_POST['documentos_ubicacion'] ?? array();
        if (!is_array($documentos_cliente_post) || !is_array($documentos_ubicacion_post)) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'La selección de documentos no es válida',
                data: array(), header: $header, ws: $ws);
        }

        $filtro_docs_cliente['inm_comprador.id'] = $this->registro_id;
        $docs_cliente = (new inm_doc_comprador(link: $this->link))->filtro_and(filtro: $filtro_docs_cliente);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al validar documentos del cliente',
                data: $docs_cliente, header: $header, ws: $ws);
        }

        $documentos_cliente_validos = array();
        foreach ($docs_cliente->registros as $documento) {
            $nombre_titular = trim(implode(' ', array_filter([
                $documento['inm_comprador_nombre'] ?? '',
                $documento['inm_comprador_apellido_paterno'] ?? '',
                $documento['inm_comprador_apellido_materno'] ?? ''
            ])));

            $documentos_cliente_validos[(int)$documento['doc_documento_id']] = array(
                'name_out' => $documento['doc_tipo_documento_descripcion'] . ' - ' . $nombre_titular
                    . '.' . $documento['doc_extension_descripcion'],
                'es_pdf' => strtolower((string)$documento['doc_extension_descripcion']) === 'pdf',
                'nombre_titular' => $nombre_titular
            );
        }

        $filtro_rel_ubicacion['inm_rel_ubi_comp.status'] = 'activo';
        $filtro_rel_ubicacion['inm_comprador.id'] = $this->registro_id;
        $order = array('inm_rel_ubi_comp.id' => 'DESC');
        $relaciones_ubicacion = (new inm_rel_ubi_comp(link: $this->link))->filtro_and(
            filtro: $filtro_rel_ubicacion, order: $order);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al validar la ubicación del cliente',
                data: $relaciones_ubicacion, header: $header, ws: $ws);
        }

        $ubicaciones_ids = array_values(array_unique(array_map(
            static fn(array $relacion): int => (int)$relacion['inm_ubicacion_id'],
            $relaciones_ubicacion->registros
        )));

        $documentos_ubicacion_validos = array();
        $ubicacion_por_documento = array();
        foreach ($ubicaciones_ids as $ubicacion_id) {
            $filtro_docs_ubicacion['inm_ubicacion.id'] = $ubicacion_id;
            $docs_ubicacion = (new inm_doc_ubicacion(link: $this->link))->filtro_and(
                filtro: $filtro_docs_ubicacion);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al validar documentos de la ubicación',
                    data: $docs_ubicacion, header: $header, ws: $ws);
            }
            foreach ($docs_ubicacion->registros as $documento) {
                $documento_id = (int)$documento['doc_documento_id'];
                $nombre_titular = trim((string)$documento['inm_ubicacion_razon_social']);
                if ($nombre_titular === '' || strtoupper($nombre_titular) === 'POR ASIGNAR') {
                    $nombre_titular = trim(implode(' ', array_filter([
                        $documento['inm_ubicacion_nombre'] ?? '',
                        $documento['inm_ubicacion_apellido_paterno'] ?? '',
                        $documento['inm_ubicacion_apellido_materno'] ?? ''
                    ])));
                }
                $documentos_ubicacion_validos[$documento_id] = array(
                    'name_out' => $documento['doc_tipo_documento_descripcion'] . ' - ' . $nombre_titular .
                        '.' . $documento['doc_extension_descripcion'],
                    'es_pdf' => strtolower((string)$documento['doc_extension_descripcion']) === 'pdf',
                    'nombre_titular' => $nombre_titular
                );
                $ubicacion_por_documento[$documento_id] = $ubicacion_id;
            }
        }

        $documentos_adjuntos = array();
        $documentos_cliente_pdf_ids = array();
        $documentos_cliente_nombre = '';
        $documentos_ubicacion_pdf_ids = array();
        $documentos_ubicacion_nombres = array();
        $documentos_por_origen = array(
            array(
                'tipo' => 'cliente',
                'seleccionados' => $documentos_cliente_post,
                'permitidos' => $documentos_cliente_validos
            ),
            array(
                'tipo' => 'ubicacion',
                'seleccionados' => $documentos_ubicacion_post,
                'permitidos' => $documentos_ubicacion_validos
            )
        );
        foreach ($documentos_por_origen as $origen) {
            foreach ($origen['seleccionados'] as $documento_id) {
                if (!is_scalar($documento_id)) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'La selección contiene un documento no válido',
                        data: array(), header: $header, ws: $ws);
                }

                $documento_id = filter_var($documento_id, FILTER_VALIDATE_INT);
                if ($documento_id === false || $documento_id <= 0 ||
                    !isset($origen['permitidos'][$documento_id])) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'La selección contiene un documento no disponible',
                        data: array('doc_documento_id' => $documento_id), header: $header, ws: $ws);
                }

                $documento = $origen['permitidos'][$documento_id];
                if (!$agrupar_documentos || !$documento['es_pdf']) {
                    $documentos_adjuntos[$documento_id] = array(
                        'doc_documento_id' => $documento_id,
                        'name_out' => $documento['name_out']
                    );
                    continue;
                }

                if ($origen['tipo'] === 'cliente') {
                    $documentos_cliente_pdf_ids[] = $documento_id;
                    $documentos_cliente_nombre = $documento['nombre_titular'];
                    continue;
                }

                $ubicacion_id = $ubicacion_por_documento[$documento_id];
                $documentos_ubicacion_pdf_ids[$ubicacion_id][] = $documento_id;
                $documentos_ubicacion_nombres[$ubicacion_id] = $documento['nombre_titular'];
            }
        }

        if (count($documentos_cliente_pdf_ids) > 0) {
            $ruta_expediente = tempnam(sys_get_temp_dir(), 'expediente_cliente_');
            if ($ruta_expediente === false) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al crear archivo temporal del expediente',
                    data: sys_get_temp_dir(), header: $header, ws: $ws);
            }

            $expediente = (new inm_comprador(link: $this->link))->agrupa_documentos(
                inm_comprador_id: $this->registro_id,
                doc_documento_ids: $documentos_cliente_pdf_ids,
                ruta_salida: $ruta_expediente,
                orden_tipos_documento: $orden_expediente_cliente
            );
            if (errores::$error) {
                unlink($ruta_expediente);
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al agrupar documentos del cliente',
                    data: $expediente, header: $header, ws: $ws);
            }
            if (!is_string($expediente) || !is_file($expediente) || filesize($expediente) === 0) {
                unlink($ruta_expediente);
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'No se pudo generar el PDF del expediente del cliente',
                    data: $expediente, header: $header, ws: $ws);
            }

            $nombre_expediente = $this->nombre_archivo_expediente(
                titular: $documentos_cliente_nombre,
                respaldo: 'Cliente ' . $this->registro_id
            );

            $documento_expediente_id = $this->registra_expediente_correo(
                ruta: $ruta_expediente,
                nombre: $nombre_expediente,
                tipo_entidad: 'comprador',
                entidad_id: $this->registro_id
            );

            unlink($ruta_expediente);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al registrar expediente del cliente',
                    data: $documento_expediente_id, header: $header, ws: $ws);
            }

            $documentos_adjuntos['expediente_cliente'] = array(
                'doc_documento_id' => (int)$documento_expediente_id,
                'name_out' => $nombre_expediente
            );
        }

        foreach ($documentos_ubicacion_pdf_ids as $ubicacion_id => $documento_ids) {
            $ruta_expediente = tempnam(sys_get_temp_dir(), 'expediente_ubicacion_');
            if ($ruta_expediente === false) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al crear archivo temporal del expediente',
                    data: sys_get_temp_dir(), header: $header, ws: $ws);
            }

            $expediente = (new inm_ubicacion(link: $this->link))->agrupa_documentos(
                inm_ubicacion_id: (int)$ubicacion_id,
                doc_documento_ids: $documento_ids,
                ruta_salida: $ruta_expediente,
                orden_tipos_documento: $orden_expediente_ubicacion
            );
            if (errores::$error) {
                unlink($ruta_expediente);
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al agrupar documentos de la ubicación',
                    data: $expediente, header: $header, ws: $ws);
            }
            if (!is_string($expediente) || !is_file($expediente) || filesize($expediente) === 0) {
                unlink($ruta_expediente);
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'No se pudo generar el PDF del expediente de la ubicación',
                    data: $expediente, header: $header, ws: $ws);
            }

            $nombre_expediente = $this->nombre_archivo_expediente(
                titular: $documentos_ubicacion_nombres[$ubicacion_id],
                respaldo: 'Propietario ' . $ubicacion_id
            );
            $documento_expediente_id = $this->registra_expediente_correo(
                ruta: $ruta_expediente,
                nombre: $nombre_expediente,
                tipo_entidad: 'ubicacion',
                entidad_id: (int)$ubicacion_id
            );
            unlink($ruta_expediente);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al registrar expediente de la ubicación',
                    data: $documento_expediente_id, header: $header, ws: $ws);
            }

            $documentos_adjuntos['expediente_ubicacion_' . $ubicacion_id] = array(
                'doc_documento_id' => (int)$documento_expediente_id,
                'name_out' => $nombre_expediente
            );
        }

        $archivos_subir = array();
        foreach (array(85 => 'solicitud_avaluo_firmada', 86 => 'adjuntos') as $tipo_documento_id => $campo) {
            $archivos = $this->archivos_post(campo: $campo);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al leer los archivos a adjuntar', data: $archivos,
                    header: $header, ws: $ws);
            }
            foreach ($archivos as $archivo) {
                $archivos_subir[] = array('tipo_documento_id' => $tipo_documento_id, 'file' => $archivo);
            }
        }

        $modelo_doc = new doc_documento(link: $this->link);
        foreach ($archivos_subir as $archivo_subir) {

            $_FILES['documento'] = $archivo_subir['file'];
            $registro = array();
            $registro['inm_comprador_id'] = $this->registro_id;
            $registro['doc_tipo_documento_id'] = $archivo_subir['tipo_documento_id'];
            $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->alta_registro(registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_comprador,
                    header: $header, ws: $ws);
            }

            $documentos_adjuntos['subido_' . $r_inm_doc_comprador->registro['doc_documento_id']] =
                array(
                    'doc_documento_id' => (int)$r_inm_doc_comprador->registro['doc_documento_id'],
                    'name_out' => $r_inm_doc_comprador->registro['doc_tipo_documento_descripcion'].'.'.
                        $r_inm_doc_comprador->registro['doc_extension_descripcion']
                );
        }

        $adjuntos = (new _email(link: $this->link))->adjuntos(mensaje: $r_not_mensaje->registro_id,
            documentos: array_values($documentos_adjuntos));
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al adjuntar documentos al correo',
                data: $adjuntos, header: $header, ws: $ws);
        }

        $envios = (new _email(link: $this->link))->notifica(not_mensaje: $not_rel_mensaje,link: $this->link,
            cc: $cc, cco: $cco, carpeta_sent: true);
        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar notificacion', data: $envios, header: $header,
                ws: $ws);
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'proceso_cliente', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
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

    public function get_etapa_actual(bool $header, bool $ws = false){
        $in_comp = array();
        $in_comp['llave'] = 'inm_status_comprador.id';
        $in_comp['values'] = array('1','2','3','4','5','6','7','8','9','10');

        $filtro_bit['inm_comprador.id'] = $_POST['id'];
        $order = array('inm_bitacora_status_comprador.fecha_status'=>'DESC');
        $inm_bit_comp = (new inm_bitacora_status_comprador(link: $this->link))->filtro_and(filtro: $filtro_bit,
            in: $in_comp, order: $order);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener etapas no validas', data: $inm_bit_comp,
                header: $header, ws: $ws);
        }

        $ultimo_etapa = 'DETENIDO';
        if ($inm_bit_comp->n_registros > 0) {
            $ultimo_etapa = $inm_bit_comp->registros[0]['inm_status_comprador_descripcion'];
        }

        $pestanas = array("DETENIDO" => "pestana1", "ASIGNADO" => "pestana2", "EN AVALUO" => "pestana3",
            "POR INGRESAR" => "pestana4", "INGRESADO" => "pestana5", "AUTORIZADO" => "pestana6",
            "POR FIRMAR" => "pestana7", "ESCRITURADO" => "pestana8", "COTEJADO" => "pestana9",
            "COBRADO" => "pestana10", "CANCELADO"=> "sin_pestana");

        $pestana_anterior = $pestanas[$ultimo_etapa] ?? 'pestana1';

        $r_comprador = (new inm_comprador(link: $this->link))->registro(registro_id: $_POST['id']);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al obtener registro de comprador', data: $r_comprador,
                header: $header, ws: $ws);
        }

        $pestana_actual = '';
        foreach ($pestanas as $key => $value) {
            if($key === $r_comprador['inm_status_comprador_descripcion']){
                $pestana_actual = $value;

                if($key === 'CANCELADO'){
                    $pestana_actual = $pestana_anterior;
                }
            }
        }

        return $pestana_actual;
    }

    /**
     * Inicializa los elementos mostrables para datatables
     * @return stdClass
     * @version 1.40.0
     */
    private function init_datatable(): stdClass
    {
        $columns["inm_comprador_id"]["titulo"] = "Id";
        $columns["inm_comprador_razon_social"]["titulo"] = "Nombre";
        $columns["inm_ubicacion_completa"]["titulo"] = "Ubicacion";
        $columns["com_agente_descripcion"]["titulo"] = "Prospectador";
        $columns["com_agente_cerrador_descripcion"]["titulo"] = "Cerrador";
        $columns["inm_comprador_nss"]["titulo"] = "NSS";
        $columns["inm_comprador_numero_credito"]["titulo"] = "Numero de Credito";
        $columns["inm_comprador_monto_credito_solicitado_dh"]["titulo"] = "Precalificacion";
        $columns["inm_comprador_fecha_alta"]["titulo"] = "Fecha Alta";
        $columns["inm_status_comprador_descripcion"]["titulo"] = "Etapa Actual";
        $columns["inm_fecha_status"]["titulo"] = "Fecha Etapa";
        $columns["inm_comprador_comentarios"]["titulo"] = "Comentarios";

        $filtro = array("inm_comprador.id", 'inm_comprador_razon_social', 'inm_ubicacion_completa',
            'com_agente.descripcion', 'inm_comprador.nss', 'inm_status_comprador.descripcion', 'inm_fecha_status');

        $datatables = new stdClass();
        $datatables->columns = $columns;
        $datatables->filtro = $filtro;
        $datatables->menu_active = true;
        $datatables->order_sec = array('inm_status_comprador.id' => 'ASC','inm_comprador.id' => 'DESC');

        return $datatables;
    }

    public function ingresado_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $inm_bit_comp = (new inm_bitacora_status_comprador(link: $this->link))->existe_status_comprador(
            inm_comprador_id: $this->registro_id, values: array('11'));
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener bitacora status comp',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        if ($inm_bit_comp->n_registros > 0) {
            return $this->retorno_error(mensaje: 'Error el cliente ya esta cancelado',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        $filtro_exi['inm_comprador.id'] = $this->registro_id;
        $filtro_exi['inm_status_comprador.id'] = 5;
        $existe = (new inm_bitacora_status_comprador(link: $this->link))->existe(filtro: $filtro_exi);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            $registro = array();
            $registro['inm_comprador_id'] = $this->registro_id;
            $registro['inm_status_comprador_id'] = 5;
            $registro['fecha_status'] = date('Y-m-d\TH:i:s');
            $r_inm_bitacora_status_comprador = (new inm_bitacora_status_comprador(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_comprador,
                    header: $header, ws: $ws);
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'proceso_cliente', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }

    public function inputs_conyuge(bool $header, controlador_inm_comprador $controler, bool $ws = false){

        $conyuge = new stdClass();

        $existe_conyuge = false;
        if($controler->registro_id > 0) {
            $existe_conyuge = $controler->modelo->existe_conyuge(
                inm_comprador_id: $controler->registro_id);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al validar si existe conyuge', data: $existe_conyuge,
                    header: $header, ws:$ws);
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
        if($existe_conyuge){
            $row_upd = $controler->modelo->inm_conyuge(columnas_en_bruto: true,
                inm_comprador_id: $controler->registro_id, link: $controler->link, retorno_obj: true);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al obtener datos de conyuge',data:  $row_upd,
                    header: $header, ws:$ws);
            }

            $dp_municipio_data = (new dp_municipio(link: $controler->link))->registro(
                registro_id: $row_upd->dp_municipio_id, columnas_en_bruto: true, retorno_obj: true);
            if(errores::$error){
                return $this->retorno_error(mensaje: 'Error al obtener datos  dp_municipio_data',
                    data: $dp_municipio_data, header: $header, ws:$ws);
            }
            $row_upd->dp_estado_id = $dp_municipio_data->dp_estado_id;

        }

        $nombre = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[nombre]',
            place_holder: 'Nombre', row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_nombre'),
            required: false, value: $row_upd->nombre);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $nombre,header: $header, ws:$ws);
        }

        $conyuge->nombre = $nombre;

        $apellido_paterno = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[apellido_paterno]',
            place_holder: 'Apellido Pat', row_upd: $row_upd, value_vacio: false,
            class_css: array('conyuge_apellido_paterno'), required: false, value: $row_upd->apellido_paterno);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $apellido_paterno,header: $header,
                ws:$ws);
        }

        $conyuge->apellido_paterno = $apellido_paterno;

        $apellido_materno = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[apellido_materno]',
            place_holder: 'Apellido Mat', row_upd: $row_upd, value_vacio: false,
            class_css: array('conyuge_apellido_materno'), required: false, value: $row_upd->apellido_materno);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $apellido_materno,header: $header,
                ws:$ws);
        }

        $conyuge->apellido_materno = $apellido_materno;

        $curp = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[curp]', place_holder: 'CURP',
            row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_curp'), required: false,
            value: $row_upd->curp);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $curp,header: $header, ws:$ws);
        }

        $conyuge->curp = $curp;

        $rfc = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[rfc]', place_holder: 'RFC',
            row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_rfc'), required: false,
            value: $row_upd->rfc);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $rfc,header: $header, ws:$ws);
        }

        $conyuge->rfc = $rfc;

        $numero_credito = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[numero_credito]',
            place_holder: 'Numero Credito', row_upd: $row_upd, value_vacio: false,
            class_css: array('conyuge_numero_credito'), required: false, value: $row_upd->numero_credito);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $numero_credito,header: $header, ws:$ws);
        }

        $conyuge->numero_credito = $numero_credito;

        $adeudo_hipoteca = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[adeudo_hipoteca]',
            place_holder: 'Adeudo Hipoteca', row_upd: $row_upd, value_vacio: false,
            class_css: array('conyuge_adeudo_hipoteca'), required: false, value: $row_upd->adeudo_hipoteca);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $adeudo_hipoteca,header: $header, ws:$ws);
        }

        $conyuge->adeudo_hipoteca = $adeudo_hipoteca;

        $telefono_casa = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[telefono_casa]',
            place_holder: 'Tel Casa', row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_telefono_casa'),
            required: false, value: $row_upd->telefono_casa);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $telefono_casa,header: $header,
                ws:$ws);
        }

        $conyuge->telefono_casa = $telefono_casa;

        $telefono_celular = $controler->html->input_text(cols: 2, disabled: false, name: 'conyuge[telefono_celular]',
            place_holder: 'Cel', row_upd: $row_upd, value_vacio: false, class_css: array('conyuge_telefono_celular'),
            required: false, value: $row_upd->telefono_celular);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $telefono_celular,header: $header,
                ws:$ws);
        }

        $conyuge->telefono_celular = $telefono_celular;

        $modelo = new dp_estado(link: $controler->link);
        $dp_estado_id = $controler->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $row_upd->dp_estado_id, modelo: $modelo, id_css: 'conyuge_dp_estado_id',
            label: 'Estado Nac', name: 'conyuge[dp_estado_id]');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_estado_id,header: $header, ws:$ws);
        }

        $conyuge->dp_estado_id = $dp_estado_id;

        //print_r($dp_estado_id);exit;
        $modelo = new dp_municipio(link: $controler->link);
        $dp_municipio_id = $controler->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $row_upd->dp_municipio_id, modelo: $modelo,
            filtro: array('dp_estado.id'=>$row_upd->dp_estado_id), id_css: 'conyuge_dp_municipio_id',
            label: 'Municipio Nac', name: 'conyuge[dp_municipio_id]');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $dp_municipio_id,header: $header,
                ws:$ws);
        }

        $conyuge->dp_municipio_id = $dp_municipio_id;

        $modelo = new inm_nacionalidad(link: $controler->link);
        $inm_nacionalidad_id = $controler->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $row_upd->inm_nacionalidad_id, modelo: $modelo, label: 'Nacionalidad',
            name: 'conyuge[inm_nacionalidad_id]');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $inm_nacionalidad_id,header: $header,
                ws:$ws);
        }

        $conyuge->inm_nacionalidad_id = $inm_nacionalidad_id;

        $modelo = new inm_ocupacion(link: $controler->link);
        $inm_ocupacion_id = $controler->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $row_upd->inm_ocupacion_id, modelo: $modelo, label: 'Ocupacion',
            name: 'conyuge[inm_ocupacion_id]');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $inm_ocupacion_id,header: $header,
                ws:$ws);
        }

        $conyuge->inm_ocupacion_id = $inm_ocupacion_id;

        $fecha_nacimiento = $controler->html->input_fecha(cols: 2, row_upd: $row_upd,
            value_vacio: false, name: 'conyuge[fecha_nacimiento]', place_holder: 'Fecha Nac', required: false,
            value: $row_upd->fecha_nacimiento);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener fecha_nacimiento',data:  $fecha_nacimiento,
                header: $header, ws:$ws);
        }

        $conyuge->fecha_nacimiento = $fecha_nacimiento;

        return $conyuge;
    }


    protected function key_selects_txt(array $keys_selects): array
    {
        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'descuento_pension_alimenticia_dh',
            keys_selects:$keys_selects, place_holder: 'Desc. Pension Alimenticia Derechohabiente');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'descuento_pension_alimenticia_fc',
            keys_selects:$keys_selects, place_holder: 'Desc. Pension Alimenticia Familiar/Corresidente');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'monto_credito_solicitado_dh',
            keys_selects:$keys_selects, place_holder: 'Monto Credito Solicitado Derechohabiente');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'monto_ahorro_voluntario',
            keys_selects:$keys_selects, place_holder: 'Monto Ahorro Voluntario');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new _keys_selects())->keys_base_cliente(keys_selects: $keys_selects);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'calle',
            keys_selects:$keys_selects, place_holder: 'Calle');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'numero_exterior',
            keys_selects:$keys_selects, place_holder: 'Exterior');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'numero_interior',
            keys_selects:$keys_selects, place_holder: 'Interior', required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'telefono',
            keys_selects:$keys_selects, place_holder: 'Telefono');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'lada_com', keys_selects:$keys_selects,
            place_holder: 'Lada',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects['lada_com']->regex = $this->validacion->patterns['lada_html'];

        $keys_selects = (new init())->key_select_txt(cols: 4,key: 'numero_com',
            keys_selects:$keys_selects, place_holder: 'Numero',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects['numero_com']->regex = $this->validacion->patterns['telefono_mx_html'];

        $keys_selects = (new init())->key_select_txt(cols: 4,key: 'cel_com',
            keys_selects:$keys_selects, place_holder: 'Celular',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects['cel_com']->regex = $this->validacion->patterns['telefono_mx_html'];

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'genero',
            keys_selects:$keys_selects, place_holder: 'Genero');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        $keys_selects = (new init())->key_select_txt(cols: 4,key: 'correo_com',
            keys_selects:$keys_selects, place_holder: 'Correo',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects['correo_com']->regex = $this->validacion->patterns['correo_html_base'];

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'sub_cuenta',
            keys_selects:$keys_selects, place_holder: 'Sub Cuenta');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'monto_final',
            keys_selects:$keys_selects, place_holder: 'Monto Final');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'descuento',
            keys_selects:$keys_selects, place_holder: 'Descuento');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 3,key: 'puntos',
            keys_selects:$keys_selects, place_holder: 'Puntos');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'serie',
            keys_selects:$keys_selects, place_holder: 'Serie', required: false, disabled: true);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'folio',
            keys_selects:$keys_selects, place_holder: 'Folio',required: false, disabled: true);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'exportacion',
            keys_selects:$keys_selects, place_holder: 'Exportacion');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'fecha_factura',
            keys_selects:$keys_selects, place_holder: 'Fecha Factura',disabled: true);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'observaciones_factura',
            keys_selects:$keys_selects, place_holder: 'Observaciones Factura',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'observaciones_nota_credito',
            keys_selects:$keys_selects, place_holder: 'Observaciones',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'observaciones_complemento_pago',
            keys_selects:$keys_selects, place_holder: 'Observaciones',required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6, key: 'unidad',
            keys_selects: $keys_selects, place_holder: 'Unidad', required: false, disabled: true);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'cantidad',
            keys_selects:$keys_selects, place_holder: 'Cantidad');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'valor_unitario',
            keys_selects:$keys_selects, place_holder: 'Valor Factura');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4,key: 'subtotal',
            keys_selects:$keys_selects, place_holder: 'Subtotal', disabled: true);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4,key: 'descuento_factura',
            keys_selects:$keys_selects, place_holder: 'Descuento');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 4,key: 'total',
            keys_selects:$keys_selects, place_holder: 'Total', disabled: true);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'valor_unitario_nota_credito',
            keys_selects:$keys_selects, place_holder: 'Valor Nota Credito');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'descripcion_nota_credito',
            keys_selects:$keys_selects, place_holder: 'Partida Nota Credito');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'valor_unitario_complemento_pago',
            keys_selects:$keys_selects, place_holder: 'Pago');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'descripcion_complemento_pago',
            keys_selects:$keys_selects, place_holder: 'Partida Pago');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        return $keys_selects;
    }

    public function lista(bool $header, bool $ws = false): array
    {
        $r_lista = parent::lista($header, $ws); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar datos',data:  $r_lista, header: $header,ws:$ws);
        }

        $status_comprador = (new inm_status_comprador(link:$this->link))->registros();
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener regitros de status', data:  $status_comprador,
                header: $header,ws:$ws);
        }

        $this->status_comprador = $status_comprador;

        $adm_usuario = (new adm_usuario(link: $this->link))->registro(registro_id: $_SESSION['usuario_id'],
            columnas: array('adm_grupo_ver_ubicaciones_clientes'));
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener permiso de ubicaciones', data:  $adm_usuario,
                header: $header,ws:$ws);
        }

        $this->ver_ubicaciones_clientes = $adm_usuario['adm_grupo_ver_ubicaciones_clientes'] === 'activo';

        return $r_lista;
    }

    /**
     * Genera la vista de modifica
     * @param bool $header Si header retorna resultado en web
     * @param bool $ws Si ws muestra resultado en json
     * @return array|stdClass
     */
    public function modifica(bool $header, bool $ws = false): array|stdClass
    {

        $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $r_modifica,header: $header,ws: $ws);
        }

        $data_row = $this->modelo->registro(registro_id: $this->registro_id,retorno_obj: true);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $data_row,header: $header,ws: $ws);
        }

        $filtro['inm_comprador.id']= $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente(link: $this->link))->filtro_and(filtro:$filtro);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        if(!isset($this->row_upd->inm_tipo_credito_id)){
            $this->row_upd->inm_tipo_credito_id = $data_row->inm_tipo_credito_id;
        }

        if(!isset($this->row_upd->adm_estado_civil_id)){
            $this->row_upd->adm_estado_civil_id = $data_row->adm_estado_civil_id;
        }

        $keys = array('dp_colonia_postal_id','dp_cp_id','dp_municipio_id','dp_estado_id','dp_pais_id',
            'cat_sat_regimen_fiscal_id','cat_sat_moneda_id','cat_sat_forma_pago_id','cat_sat_metodo_pago_id',
            'cat_sat_uso_cfdi_id','cat_sat_tipo_persona_id');
        foreach ($keys AS $key){
            $this->row_upd->$key = $registro->registros[0][$key];
        }

        $keys = array('com_cliente_calle','com_cliente_numero_exterior','com_cliente_numero_interior');
        foreach ($keys AS $key){
            $rename = str_replace('com_cliente_','',$key);
            $this->row_upd->$rename = $registro->registros[0][$key];
        }

        $keys_selects = (new _keys_selects())->key_selects_base(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $radios = (new _inm_comprador())->radios_chk(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar radios',data:  $radios, header: $header,ws:  $ws);
        }

        $sl_dp_estado_nacimiento_id = (new dp_estado_html(html: $this->html_base))->select_dp_estado_id(
            cols: 3,con_registros:  true,id_selected:  $this->registro['dp_estado_nacimiento_id'],
            link:  $this->link, label: 'Estado Nac', name: 'dp_estado_nacimiento_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar sl_dp_estado_nacimiento_id',
                data:  $sl_dp_estado_nacimiento_id,header: $header,ws: $ws);
        }

        $filtro = array('dp_estado.id'=>$this->registro['dp_estado_nacimiento_id']);
        $this->inputs->dp_estado_nacimiento_id = $sl_dp_estado_nacimiento_id;

        $sl_dp_municipio_nacimiento_id = (new dp_municipio_html(html: $this->html_base))->select_dp_municipio_id(
            cols: 3, con_registros: true, id_selected: $this->registro['dp_municipio_nacimiento_id'],
            link: $this->link, filtro: $filtro, label: 'Municipio Nac', name: 'dp_municipio_nacimiento_id');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar sl_dp_municipio_nacimiento_id',
                data:  $sl_dp_municipio_nacimiento_id, header: $header,ws: $ws);
        }

        $this->inputs->dp_municipio_nacimiento_id = $sl_dp_municipio_nacimiento_id;

        $fecha_nacimiento = $this->html->input_fecha(cols: 3, row_upd: $this->row_upd, value_vacio: false,
            name: 'fecha_nacimiento', place_holder: 'Fecha de Nacimiento', value: $this->row_upd->fecha_nacimiento);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar fecha_nacimiento',
                data:  $fecha_nacimiento, header: $header,ws: $ws);
        }

        $this->inputs->fecha_nacimiento = $fecha_nacimiento;

        $modelo = new com_agente(link: $this->link);

        $com_agente = $modelo->filtro_and(
            filtro: array('adm_usuario.id'=>$_SESSION['usuario_id']));
        if(errores::$error){
            $error = (new errores())->error(mensaje: 'Error al obtener adm_usuario ',data:  $com_agente);
            print_r($error);
            exit;
        }

        $filtro = array();
        /*if($com_agente->n_registros > 0){
            $agente = $com_agente->registros[0];
            if ($agente['adm_grupo_solo_mi_info'] === 'activo') {
                $filtro['adm_usuario.id'] = $_SESSION['usuario_id'];
            }

            $tipos_agente = ['VENDEDOR', 'PROSPECTADOR'];
            if (in_array($agente['com_tipo_agente_descripcion'], $tipos_agente, true) ) {
                $filtro['com_agente.id'] = $this->row_upd->com_agente_cerrador_id;
            }
        }*/

        $columns_ds = array('com_agente_descripcion');
        $in = array();
        $in['llave'] = 'com_tipo_agente.descripcion';
        $in['values'] = array('VENDEDOR','GERENTE VENTAS','PREDETERMINADO');
        $com_agente_cerrador_id = $this->html->select_catalogo(cols: 2, con_registros: true,
            id_selected: $this->row_upd->com_agente_cerrador_id, modelo: $modelo, columns_ds: $columns_ds,
            filtro: $filtro, id_css: 'com_agente_cerrador_id', label: 'Cerrador', name: 'com_agente_cerrador_id',
            in: $in);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener input',data:  $com_agente_cerrador_id,header: $header,
                ws:$ws);
        }

        $this->inputs->com_agente_cerrador_id = $com_agente_cerrador_id;

        $btn_collapse_all = $this->html->button_para_java(id_css: 'collapse_all',style:  'primary',
            tag:  'Ver/Ocultar Todo');
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al btn_collapse_all',data:  $btn_collapse_all, header: $header,ws:  $ws);
        }

        $this->buttons['btn_collapse_all'] = $btn_collapse_all;

        $co_acreditados = (new inm_comprador(link: $this->link))->get_co_acreditados(inm_comprador_id: $this->registro_id);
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

        $headers = (new \gamboamartin\inmuebles\controllers\_inm_comprador())->frontend_co_acreditado(controler: $this,
            row_upd: $inm_co_acreditado);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al integrar headers',data:  $headers, header: $header,ws:  $ws);
        }

        $button_upd = $this->html->boton_submit(class_button: 'modifica', class_control: 'btn-modifica',
            style: 'success', tag: 'Modifica', id_button: 'btn_modifica');
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar button_upd',data:  $button_upd, header: $header,ws:  $ws);
        }

        $this->btn = $button_upd;


        $boton_edit_1 = $this->html->button_para_java(id_css: 'edit_ref_1',style: 'success',tag: 'Edita');
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar boton_edit_1',data:  $boton_edit_1, header: $header,ws:  $ws);
        }

        $this->buttons['edita_ref_1'] = $boton_edit_1;

        $boton_edit_2 = $this->html->button_para_java(id_css: 'edit_ref_2',style: 'success',tag: 'Edita');
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar boton_edit_2',data:  $boton_edit_2, header: $header,ws:  $ws);
        }

        $this->buttons['edita_ref_2'] = $boton_edit_2;

        $inm_prospecto_id = -1;
        $tiene_prospecto = (new inm_comprador(link: $this->link))->tiene_prospecto(inm_comprador_id: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al validar tiene prospecto',data:  $tiene_prospecto, header: $header,ws:  $ws);
        }

        if($tiene_prospecto){
            $inm_prospecto = (new inm_comprador(link: $this->link))->inm_prospecto(inm_comprador_id: $this->registro_id);
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener prospecto',data:  $inm_prospecto, header: $header,ws:  $ws);
            }
            $inm_prospecto_id = $inm_prospecto->inm_prospecto_id;
        }


        $controlador_inm_prospecto = (new controlador_inm_prospecto(link: $this->link));
        $controlador_inm_prospecto->registro_id = $inm_prospecto_id;

        $conyuge = $this->inputs_conyuge(header: $header, controler: $this, ws: $ws);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener conyuge',data:  $conyuge,
                header: $header,ws:  $ws);
        }

        $this->inputs->conyuge = $conyuge;

        $beneficiario = (new _beneficiario())->inputs_beneficiario(controler: $controlador_inm_prospecto);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener beneficiario',data:  $beneficiario,
                header: $header,ws:  $ws);
        }

        $this->inputs->beneficiario = $beneficiario;

        $filtro_ben['inm_comprador.id'] = $this->registro_id;
        $r_inm_beneficiario = (new inm_rel_beneficiario_comprador(link: $this->link))->filtro_and(filtro: $filtro_ben);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener beneficiarios',data:  $r_inm_beneficiario,
                header: $header,ws:  $ws);
        }

        $accion_retorno = __FUNCTION__;
        if(isset($_GET['accion']) && $_GET['accion'] == 'proceso_cliente') {
            $accion_retorno = 'proceso_cliente';
        }

        $params = (new \gamboamartin\inmuebles\controllers\_inm_comprador())->params_btn(accion_retorno: $accion_retorno,
            registro_id:  $this->registro_id,seccion_retorno:  $this->tabla);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener params',data:  $params,
                header: $header,ws:  $ws);
        }

        $beneficiarios = $r_inm_beneficiario->registros;

        $beneficiarios = (new \gamboamartin\inmuebles\controllers\_inm_comprador())->rows(controlador: $controlador_inm_prospecto,
            datas: $beneficiarios,params:  $params, seccion_exe: 'inm_rel_beneficiario_comprador');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener beneficiarios link del',data:  $beneficiarios,
                header: $header,ws:  $ws);
        }

        $this->beneficiarios = $beneficiarios;

        $referencia = (new _referencia())->inputs_referencia(controler: $controlador_inm_prospecto);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener referencias',data:  $referencia,
                header: $header,ws:  $ws);
        }
        $this->inputs->referencia = $referencia;

        $r_inm_referencia_prospecto = (new inm_rel_referencia_comprador(link: $this->link))->filtro_and(filtro: $filtro_ben);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener referencia_prospectos',data:  $r_inm_referencia_prospecto,
                header: $header,ws:  $ws);
        }

        $params = (new \gamboamartin\inmuebles\controllers\_inm_comprador())->params_btn(accion_retorno: $accion_retorno,
            registro_id:  $this->registro_id,seccion_retorno:  $this->tabla);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener params',data:  $params,
                header: $header,ws:  $ws);
        }

        $referencia_prospectos = $r_inm_referencia_prospecto->registros;

        $referencia_prospectos = (new \gamboamartin\inmuebles\controllers\_inm_comprador())->rows(controlador: $controlador_inm_prospecto,
            datas: $referencia_prospectos,params:  $params, seccion_exe: 'inm_rel_referencia_comprador');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener beneficiarios link del',data:  $referencia_prospectos,
                header: $header,ws:  $ws);
        }

        $this->referencias = $referencia_prospectos;

        return $r_modifica;
    }

    public function modifica_bd(bool $header, bool $ws): array|stdClass
    {
        $this->link->beginTransaction();

        $inm_bit_comp = (new inm_bitacora_status_comprador(link: $this->link))->existe_status_comprador(
            inm_comprador_id: $this->registro_id, values: array('11'));
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener bitacora status comp',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        if ($inm_bit_comp->n_registros > 0) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error el cliente ya esta cancelado',data:  $inm_bit_comp,
                header: $header, ws: $ws);
        }

        $tiene_prospecto = (new inm_comprador(link: $this->link))->tiene_prospecto(inm_comprador_id: $this->registro_id);
        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al validar inm_prospecto',data:  $tiene_prospecto, header: $header,ws:  $ws);
        }

        if($tiene_prospecto) {
            $inm_prospecto = (new inm_comprador(link: $this->link))->inm_prospecto(inm_comprador_id: $this->registro_id);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al obtener inm_prospecto', data: $inm_prospecto, header: $header, ws: $ws);
            }

            $result_co_acreditado = $this->modelo->transacciona_co_acreditado(inm_comprador_id: $this->registro_id,
                link: $this->link);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al modificar inm_prospecto',data:  $result_co_acreditado,
                    header: $header,ws:  $ws);
            }

            $result_conyuge =  $this->modelo->transacciona_conyuge(inm_comprador_id: $this->registro_id,link: $this->link);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar conyuge', data: $result_conyuge,
                    header: $header, ws: $ws);
            }

            $result_beneficiario = $this->modelo->transacciona_beneficiario(inm_comprador_id: $this->registro_id,link: $this->link);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar beneficiario', data: $result_beneficiario,
                    header: $header, ws: $ws);
            }

            $result_referencia = $this->modelo->transacciona_referencia(inm_comprador_id: $this->registro_id,link: $this->link);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar referencia', data: $result_referencia,
                    header: $header, ws: $ws);
            }
        }
        if(isset($_POST['conyuge'])){
            unset($_POST['conyuge']);
        }
        if(isset($_POST['beneficiario'])){
            unset($_POST['beneficiario']);
        }
        if(isset($_POST['referencia'])){
            unset($_POST['referencia']);
        }
        if(isset($_POST['co_acreditado'])){
            unset($_POST['co_acreditado']);
        }

        $datos_retorno = (new _retorno_modifica())->captura(registro_id: $this->registro_id, tabla: $this->tabla);
        $r_modifica = parent::modifica_bd(header: false, ws: false);
        if(errores::$error){
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al modificar inm_prospecto',data:  $r_modifica,
                header: $header,ws:  $ws);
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

    public function por_firmar_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $filtro_exi['inm_comprador.id'] = $this->registro_id;
        $filtro_exi['inm_status_comprador.id'] = 7;
        $existe = (new inm_bitacora_status_comprador(link: $this->link))->existe(filtro: $filtro_exi);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            $registro = array();
            $registro['inm_comprador_id'] = $this->registro_id;
            $registro['inm_status_comprador_id'] = 7;
            $registro['fecha_status'] = date('Y-m-d\TH:i:s');
            $r_inm_bitacora_status_comprador = (new inm_bitacora_status_comprador(link: $this->link))->alta_registro(
                registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_bitacora_status_comprador,
                    header: $header, ws: $ws);
            }
        }

        $filtro_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 41;
        $existe = (new inm_doc_comprador(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            if(trim($_FILES['anexos']['name']) !== '') {
                $_FILES['documento'] = $_FILES['anexos'];
                $registro = array();
                $registro['inm_comprador_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 41;
                $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_comprador,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 42;
        $existe = (new inm_doc_comprador(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            if(trim($_FILES['instruccion_credito']['name']) !== '') {
                $_FILES['documento'] = $_FILES['instruccion_credito'];
                $registro = array();
                $registro['inm_comprador_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 42;
                $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_comprador,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 43;
        $existe = (new inm_doc_comprador(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            if(trim($_FILES['notificacion_descuento']['name']) !== '') {
                $_FILES['documento'] = $_FILES['notificacion_descuento'];
                $registro = array();
                $registro['inm_comprador_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 43;
                $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_comprador,
                        header: $header, ws: $ws);
                }
            }
        }

        $filtro_doc['inm_comprador.id'] = $this->registro_id;
        $filtro_doc['doc_tipo_documento.id'] = 44;
        $existe = (new inm_doc_comprador(link: $this->link))->existe(filtro: $filtro_doc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de bitacora', data: $existe,
                header: $header, ws: $ws);
        }

        if(!$existe) {
            if(trim($_FILES['isr_notaria']['name']) !== '') {
                $_FILES['documento'] = $_FILES['isr_notaria'];
                $registro = array();
                $registro['inm_comprador_id'] = $this->registro_id;
                $registro['doc_tipo_documento_id'] = 44;
                $r_inm_doc_comprador = (new inm_doc_comprador(link: $this->link))->alta_registro(registro: $registro);
                if (errores::$error) {
                    $this->link->rollBack();
                    return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_inm_doc_comprador,
                        header: $header, ws: $ws);
                }
            }
        }

        $this->link->commit();

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'proceso_cliente', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: $params);
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }

    public function tipos_documentos(bool $header, bool $ws = false): array
    {
        $inm_conf_docs_prospecto = (new _inm_comprador())->integra_inm_documentos_comprador(controler: $this);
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

    private function result_inm_prosp(): array|stdClass
    {
        $result = new stdClass();
        $result->registros = array();
        $result->totales = array();

        $table = 'inm_comprador';

        $filtro_rango = array();
        if(!empty($_POST['fecha_inicial'])){
            $filtro_rango[$table.'.fecha_alta']['valor1'] = $_POST['fecha_inicial'];
        }
        if(!empty($_POST['fecha_final'])) {
            $filtro_rango[$table . '.fecha_alta']['valor2'] = $_POST['fecha_final'];
        }

        $filtro_especial = array();

        if(!empty($_POST['id'])){
            $filtro_especial[0][$table.'.id']['operador'] = 'LIKE';
            $filtro_especial[0][$table.'.id']['valor'] = '%'.$_POST['id'].'%';
            $filtro_especial[0][$table.'.id']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        if(!empty($_POST['nombre_comprador'])){
            $filtro_especial[1][$table.'.inm_comprador_razon_social']['operador'] = 'LIKE';
            $filtro_especial[1][$table.'.inm_comprador_razon_social']['valor'] = '%'.$_POST['nombre_comprador'].'%';
            $filtro_especial[1][$table.'.inm_comprador_razon_social']['comparacion'] = 'AND';

            //$filtro_text[$table.'.razon_social'] = $_POST['nombre_prospecto_ubicacion'];
        }

        if(!empty($_POST['ubicacion'])){
            $filtro_especial[2]['inm_ubicacion_completa']['operador'] = 'LIKE';
            $filtro_especial[2]['inm_ubicacion_completa']['valor'] = '%'.$_POST['ubicacion'].'%';
            $filtro_especial[2]['inm_ubicacion_completa']['comparacion'] = 'AND';

            //$filtro_text['com_agente.descripcion'] = $_POST['agente'];
        }

        if(!empty($_POST['agente'])){
            $filtro_especial[3]['com_agente.descripcion']['operador'] = 'LIKE';
            $filtro_especial[3]['com_agente.descripcion']['valor'] = '%'.$_POST['agente'].'%';
            $filtro_especial[3]['com_agente.descripcion']['comparacion'] = 'AND';

            //$filtro_text['com_agente.descripcion'] = $_POST['agente'];
        }

        if(!empty($_POST['agente_cerrador'])){
            $filtro_especial[4]['com_agente_cerrador_descripcion']['operador'] = 'LIKE';
            $filtro_especial[4]['com_agente_cerrador_descripcion']['valor'] = '%'.$_POST['agente_cerrador'].'%';
            $filtro_especial[4]['com_agente_cerrador_descripcion']['comparacion'] = 'AND';

            //$filtro_text['com_agente_cerrador.descripcion'] = $_POST['agente_cerrador'];
        }

        if(!empty($_POST['nss'])){
            $filtro_especial[5][$table.'.nss']['operador'] = 'LIKE';
            $filtro_especial[5][$table.'.nss']['valor'] = '%'.$_POST['nss'].'%';
            $filtro_especial[5][$table.'.nss']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        if(!empty($_POST['numero_credito'])){
            $filtro_especial[6][$table.'.numero_credito']['operador'] = 'LIKE';
            $filtro_especial[6][$table.'.numero_credito']['valor'] = '%'.$_POST['numero_credito'].'%';
            $filtro_especial[6][$table.'.numero_credito']['comparacion'] = 'AND';

            //$filtro_text[$table.'.cuenta_predial'] = $_POST['cuenta_predial'];
        }

        $in = array();
        if(!empty($_POST['inm_status_comprador'])){
            $array = explode(",", $_POST['inm_status_comprador']);
            $in['llave'] = 'inm_status_comprador.descripcion';
            $in['values'] = $array;
        }

        /*$columnas_totales[] = 'inm_prospecto_ubicacion_sub_total_base';
        $columnas_totales[] = 'inm_prospecto_ubicacion_total_descuento';
        $columnas_totales[] = 'inm_prospecto_ubicacion_total_traslados';
        $columnas_totales[] = 'inm_prospecto_ubicacion_total_retenciones';
        $columnas_totales[] = 'inm_prospecto_ubicacion_total';*/

        $result = (new inm_comprador(link: $this->link))->filtro_and(filtro_especial: $filtro_especial,
            filtro_rango: $filtro_rango, in: $in);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al obtener prospecto_ubicacions', data: $result);
        }

        return $result;
    }

    public function solicitud_avaluo(bool $header, bool $ws = false)
    {
        $imp_rel_comprador_com_cliente = (new inm_rel_comprador_com_cliente(link: $this->link))
            ->imp_rel_comprador_com_cliente(inm_comprador_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener imp_rel_comprador_com_cliente',
                data: $imp_rel_comprador_com_cliente,header: $header,ws: $ws);
        }

        $imp_rel_ubi_comp = (new inm_rel_ubi_comp(link: $this->link))->imp_rel_ubi_comp(
            inm_comprador_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener imp_rel_ubi_comp', data: $imp_rel_ubi_comp,
                header: $header,ws: $ws);
        }

        $inm_rel_cliente_valuador = (new inm_rel_cliente_valuador(link: $this->link))
            ->inm_rel_cliente_valuador(inm_comprador_id:  $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_rel_cliente_valuador',
                data: $inm_rel_cliente_valuador, header: $header, ws: $ws);
        }

        if($inm_rel_cliente_valuador['inm_valuador_alias'] === 'fajardo'){
            $keys_cliente = array('inm_comprador_nss','com_cliente_razon_social','inm_comprador_curp',
                'com_cliente_rfc','dp_colonia_postal_id','com_cliente_calle');
            $valida = $this->validacion->valida_existencia_keys(keys: $keys_cliente,
                registro: $imp_rel_comprador_com_cliente);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error el registro de cliente con id '.
                    $imp_rel_comprador_com_cliente['inm_comprador_id'] .' y nombre '.
                    $imp_rel_comprador_com_cliente['com_cliente_razon_social'], data: $valida,
                    header: $header, ws: $ws);
            }

            $keys = array('dp_colonia_postal_domicilio_id','inm_ubicacion_calle_domicilio',
                'inm_ubicacion_numero_exterior_domicilio','inm_tipo_vivienda_id','inm_ubicacion_numero_notaria',
                'inm_ubicacion_nombre_notario', 'inm_ubicacion_plaza_notaria','inm_ubicacion_numero_escritura',
                'inm_ubicacion_volumen','inm_ubicacion_entre_calle_1', 'inm_ubicacion_entre_calle_2');
            $valida = $this->validacion->valida_existencia_keys(keys: $keys, registro: $imp_rel_ubi_comp);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error el registro de ubicacion con id '.
                    $imp_rel_ubi_comp['inm_ubicacion_id'] .' y domicilio '.$imp_rel_ubi_comp['inm_ubicacion_ubicacion'],
                    data: $valida, header: $header, ws: $ws);
            }
        }

        $pdf = new Fpdi();
        $_pdf = new _pdf(pdf: $pdf);

        $pdf_exe = $_pdf->solicitud_avaluo(inm_comprador_id: $this->registro_id,path_base:  $this->path_base,
            modelo:  $this->modelo);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al escribir en pdf', data: $pdf_exe, header: $header, ws: $ws);
        }

        exit;
    }


    public function solicitud_infonavit(bool $header, bool $ws = false)
    {

        $pdf = new Fpdi();
        $_pdf = new _pdf(pdf: $pdf);

        $pdf_exe = $_pdf->solicitud_infonavit(inm_comprador_id: $this->registro_id,path_base:  $this->path_base,
            modelo:  $this->modelo);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al escribir en pdf', data: $pdf_exe, header: $header, ws: $ws);
        }

        exit;
    }

    final public function subir_documento(bool $header, bool $ws = false){

        $inm_comprador = (new inm_comprador(link: $this->link))->registro(registro_id: $this->registro_id);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_comprador', data: $inm_comprador,
                header: $header, ws: $ws);
        }

        $inm_conf_docs_comprador = (new inm_conf_docs_comprador(link: $this->link))->filtro_and(
            columnas: ['doc_tipo_documento_id'],
            filtro: array('inm_attr_tipo_credito_id' => $inm_comprador['inm_attr_tipo_credito_id']));
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener inm_conf_docs_comprador', data: $inm_conf_docs_comprador,
                header: $header, ws: $ws);
        }

        $this->inputs = new stdClass();

        $filtro['inm_comprador.id'] = $this->registro_id;
        $inm_comprador_id = (new inm_comprador_html(html: $this->html_base))->select_inm_comprador_id(
            cols: 12,con_registros:  true,id_selected:  $this->registro_id,link:  $this->link,filtro: $filtro);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_comprador_id, header: $header, ws: $ws);
        }
        $this->inputs->inm_comprador_id = $inm_comprador_id;

        $doc_ids = array_map(function ($registro) {
            return $registro['doc_tipo_documento_id'];
        }, $inm_conf_docs_comprador->registros);

        $doc_tipos_documentos = array();

        if (count($doc_ids) > 0) {
            $doc_tipos_documentos = (new _doctos())->documentos_de_comprador(inm_comprador_id: $this->registro_id,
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
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_comprador_id, header: $header, ws: $ws);
        }
        $this->inputs->doc_tipo_documento_id = $doc_tipo_documento_id;

        $documento = $this->html->input_file(cols: 12,name:  'documento',row_upd:  new stdClass(),value_vacio:  false);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener inputs',data:  $documento, header: $header,ws:  $ws);
        }

        $this->inputs->documento = $documento;

        $params = array();
        if(isset($_GET['pestana_general_actual'])) {
            $params = array('pestana_general_actual' => 'pestanageneral1',
                'pestana_actual' => $_GET['pestana_actual']);
        }
        $link_alta_doc = $this->obj_link->link_alta_bd(link:  $this->link,seccion:  'inm_doc_comprador',
            params: $params);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar link',data:  $link_alta_doc, header: $header,ws:  $ws);
        }

        $this->link_inm_doc_comprador_alta_bd = $link_alta_doc;

        $retorno = 'documentos';
        if(isset($_GET['pestana_general_actual'])){
            $retorno = 'proceso_cliente';
        }

        $btn_action_next = $this->html->hidden('btn_action_next',value: $retorno);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next',data:  $btn_action_next, header: $header,ws:  $ws);
        }

        $id_retorno = $this->html->hidden('id_retorno',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next',data:  $btn_action_next, header: $header,ws:  $ws);
        }

        $seccion_retorno = $this->html->hidden('seccion_retorno',value: $this->seccion);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar btn_action_next',data:  $btn_action_next, header: $header,ws:  $ws);
        }

        $this->inputs->btn_action_next = $btn_action_next;
        $this->inputs->id_retorno = $id_retorno;
        $this->inputs->seccion_retorno = $seccion_retorno;
    }


    public function asigna_comision(bool $header, bool $ws = false): array|stdClass
    {

        $r_modifica = $this->init_modifica(); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al generar salida de template',data:  $r_modifica,header: $header,ws: $ws);
        }

        $registro = $this->modelo->registro(registro_id: $this->registro_id,retorno_obj: true);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $keys_selects = (new _keys_selects())->key_selects_asigna_ubicacion(controler: $this);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }


        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $inm_comprador_id = $this->html->hidden(name:'inm_comprador_id',value: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al in_registro_id',data:  $inm_comprador_id,
                header: $header,ws:  $ws);
        }


        $hiddens = (new _keys_selects())->hiddens(controler: $this,funcion: __FUNCTION__);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs',data:  $hiddens,
                header: $header,ws:  $ws);
        }

        $inputs = (new _keys_selects())->inputs_form_base(btn_action_next: $hiddens->btn_action_next,
            controler: $this, id_retorno: $hiddens->id_retorno, in_registro_id: $hiddens->in_registro_id,
            inm_comprador_id: $inm_comprador_id, inm_ubicacion_id: '', precio_operacion: $hiddens->precio_operacion,
            seccion_retorno: $hiddens->seccion_retorno);

        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener inputs_hidden',data:  $inputs, header: $header,ws:  $ws);
        }



        $extra_params_keys[] = 'inm_ubicacion_precio';
        $ubicaciones_con_precio = (new inm_ubicacion(link: $this->link))->ubicaciones_con_precio(etapa: 'ALTA',
            inm_comprador_id:  $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener ubicaciones con precio',data:  $ubicaciones_con_precio,
                header: $header,ws:  $ws);
        }

        $inm_ubicacion_id = (new _inm_comprador())->inm_ubicacion_id_input(controler: $this,
            extra_params_keys: $extra_params_keys, registros: $ubicaciones_con_precio);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al inm_ubicacion_id',data:  $inm_ubicacion_id,
                header: $header,ws:  $ws);
        }

        $this->inputs->inm_ubicacion_id = $inm_ubicacion_id;

        $link_rel_ubi_comp_alta_bd = $this->obj_link->link_alta_bd(link: $this->link,seccion: 'inm_rel_ubi_comp');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_rel_ubi_comp_alta_bd,
                header: $header,ws:  $ws);
        }

        $this->link_rel_ubi_comp_alta_bd = $link_rel_ubi_comp_alta_bd;

        $inm_ubicaciones = (new _inm_comprador())->inm_ubicaciones(inm_comprador_id: $this->registro_id,
            link:  $this->link);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener compradores',data:  $inm_ubicaciones,
                header: $header,ws:  $ws);
        }

        $this->inm_ubicaciones = $inm_ubicaciones;

        return $r_modifica;
    }


    public function genera_factura(bool $header, bool $ws = false): array|stdClass
    {
        $filtro_comp['inm_comprador.id'] = $this->registro_id;

        $in_comp = array();
        $in_comp['llave'] = 'inm_status_comprador.id';
        $in_comp['values'] = array('9','10');
        $r_comprador_etapa = (new inm_comprador(link: $this->link))->filtro_and(filtro: $filtro_comp, in: $in_comp);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener compradores firmadas',data:  $r_comprador_etapa,
                header: $header,ws:  $ws);
        }

        if($r_comprador_etapa->n_registros <= 0){
            return $this->retorno_error(mensaje: 'Error el cliente no esta COTEJADO', data: $r_comprador_etapa,
                header: $header, ws: $ws);
        }

        if(isset($_GET['accion']) && $_GET['accion'] == 'genera_factura') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $filtro_rel['inm_comprador.id'] = $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente($this->link))->filtro_and(filtro: $filtro_rel);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $filtro_sucursal['com_cliente.id'] = $registro->registros[0]['com_cliente_id'];
        $r_com_sucursal = (new com_sucursal(link: $this->link))->filtro_and(
            filtro: $filtro_sucursal);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_com_sucursal,header: $header,ws: $ws);
        }

        $filtro_fac['com_cliente.id'] =  $registro->registros[0]['com_cliente_id'];
        $r_fc_factura = (new fc_factura(link: $this->link))->filtro_and(
            filtro: $filtro_fac);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_fc_factura,header: $header,ws: $ws);
        }

        $this->row_upd->exportacion = '01';
        $this->row_upd->fecha_factura = date('Y-m-d');
        $this->row_upd->cantidad = '1';
        $this->row_upd->valor_unitario = $this->row_upd->pago_precio_compra_venta;
        $this->row_upd->subtotal = 0;
        $this->row_upd->descuento_factura = 0;
        $this->row_upd->total = 0;

        $fc_partida = new stdClass();
        $fc_partida->n_registros = 0;
        $fc_partida->registros = array();

        $fc_factura_id = -1;

        if($r_fc_factura->n_registros > 0){
            $this->row_upd->serie = $r_fc_factura->registros[0]['fc_factura_serie'];
            $this->row_upd->folio = $r_fc_factura->registros[0]['fc_factura_folio'];
            $this->row_upd->exportacion = $r_fc_factura->registros[0]['fc_factura_exportacion'];
            $this->row_upd->fecha_factura = $r_fc_factura->registros[0]['fc_factura_fecha'];
            $this->row_upd->observaciones_factura = $r_fc_factura->registros[0]['fc_factura_observaciones'];

            $filtro_par['fc_factura.id'] =  $r_fc_factura->registros[0]['fc_factura_id'];
            $fc_partida = (new fc_partida(link: $this->link))->filtro_and(
                filtro: $filtro_par);
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $fc_partida,header: $header,ws: $ws);
            }
            $this->row_upd->descripcion_factura = $fc_partida->registros[0]['fc_partida_descripcion'];
            $this->row_upd->cantidad = $fc_partida->registros[0]['fc_partida_cantidad'];
            $this->row_upd->valor_unitario = $fc_partida->registros[0]['fc_partida_valor_unitario'];
            $this->row_upd->subtotal = $fc_partida->registros[0]['fc_partida_sub_total'];
            $this->row_upd->descuento_factura = $fc_partida->registros[0]['fc_partida_descuento'];
            $this->row_upd->total = $fc_partida->registros[0]['fc_partida_total'];

            $fc_factura_id = $r_fc_factura->registros[0]['fc_factura_id'];
        }

        $keys_selects = array();
        $columns_ds = array('com_cliente_rfc','com_cliente_razon_social');
        $filtro['com_sucursal.id'] = $r_com_sucursal->registros[0]['com_sucursal_id'];
        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: $filtro, key: 'com_sucursal_id',
            keys_selects: $keys_selects, id_selected: $r_com_sucursal->registros[0]['com_sucursal_id'],
            label: 'Cliente', columns_ds : $columns_ds);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $fc_csds = (new fc_csd(link: $this->link))->registros_activos();
        if(errores::$error){
            $error = $this->errores->error(mensaje: 'Error al obtener fc_csds',data:  $fc_csds);
            print_r($error);
            die('Error');
        }

        $id_selected = -1;
        if(count($fc_csds) === 1){
            $id_selected = $fc_csds[0]['fc_csd_id'];
        }
        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: array(), key: 'fc_csd_id',
            keys_selects: $keys_selects, id_selected: $id_selected, label: 'Empresa');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $id_selected = -1;
        if(isset($registro->registros[0]['com_cliente_cat_sat_tipo_de_comprobante_id']) &&
            trim($registro->registros[0]['com_cliente_cat_sat_tipo_de_comprobante_id']) !== ''){
            $id_selected = $registro->registros[0]['com_cliente_cat_sat_tipo_de_comprobante_id'];
        }
        if($r_fc_factura->n_registros > 0) {
            $id_selected = $r_fc_factura->registros[0]['cat_sat_tipo_de_comprobante_id'];
        }
        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: array(),
            key: 'cat_sat_tipo_de_comprobante_id', keys_selects: $keys_selects, id_selected: $id_selected,
            label: 'Tipo de Comprobante');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $id_selected = -1;
        if(isset($registro->registros[0]['com_cliente_cat_sat_metodo_pago_id']) &&
            trim($registro->registros[0]['com_cliente_cat_sat_metodo_pago_id']) !== ''){
            $id_selected = $registro->registros[0]['com_cliente_cat_sat_metodo_pago_id'];
        }
        if($r_fc_factura->n_registros > 0) {
            $id_selected = $r_fc_factura->registros[0]['cat_sat_metodo_pago_id'];
        }
        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: array(),
            key: 'cat_sat_metodo_pago_id', keys_selects: $keys_selects, id_selected: $id_selected,
            label: 'Metodo de Pago');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $id_selected = -1;
        if(isset($registro->registros[0]['com_cliente_cat_sat_forma_pago_id']) &&
            trim($registro->registros[0]['com_cliente_cat_sat_forma_pago_id']) !== ''){
            $id_selected = $registro->registros[0]['com_cliente_cat_sat_forma_pago_id'];
        }
        if($r_fc_factura->n_registros > 0) {
            $id_selected = $r_fc_factura->registros[0]['cat_sat_forma_pago_id'];
        }
        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: array(),
            key: 'cat_sat_forma_pago_id', keys_selects: $keys_selects, id_selected: $id_selected,
            label: 'Forma de Pago');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $id_selected = -1;
        if(isset($registro->registros[0]['com_cliente_cat_sat_moneda_id']) &&
            trim($registro->registros[0]['com_cliente_cat_sat_moneda_id']) !== ''){
            $id_selected = $registro->registros[0]['com_cliente_cat_sat_moneda_id'];
        }
        if($r_fc_factura->n_registros > 0) {
            $id_selected = $r_fc_factura->registros[0]['cat_sat_moneda_id'];
        }
        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: array(),
            key: 'cat_sat_moneda_id', keys_selects: $keys_selects, id_selected: $id_selected,
            label: 'Moneda');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $filtro_cambio['cat_sat_moneda.id'] =  $registro->registros[0]['com_cliente_cat_sat_moneda_id'];
        $com_tipo_cambio = (new com_tipo_cambio(link: $this->link))->filtro_and(filtro: $filtro_cambio);
        if(errores::$error){
            $error = $this->errores->error(mensaje: 'Error al obtener fc_csds',data:  $com_tipo_cambio);
            print_r($error);
            die('Error');
        }

        $id_selected = -1;
        if($com_tipo_cambio->n_registros > 0){
            $id_selected = $com_tipo_cambio->registros[0]['com_tipo_cambio_id'];
        }
        if($r_fc_factura->n_registros > 0) {
            $id_selected = $r_fc_factura->registros[0]['com_tipo_cambio_id'];
        }
        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: array(),
            key: 'com_tipo_cambio_id', keys_selects: $keys_selects, id_selected: $id_selected,
            label: 'Tipo de Cambio');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $id_selected = -1;
        if(isset($registro->registros[0]['com_cliente_cat_sat_uso_cfdi_id']) &&
            trim($registro->registros[0]['com_cliente_cat_sat_uso_cfdi_id']) !== ''){
            $id_selected = $registro->registros[0]['com_cliente_cat_sat_uso_cfdi_id'];
        }
        if($r_fc_factura->n_registros > 0) {
            $id_selected = $r_fc_factura->registros[0]['cat_sat_uso_cfdi_id'];
        }
        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: array(),
            key: 'cat_sat_uso_cfdi_id', keys_selects: $keys_selects, id_selected: $id_selected,
            label: 'Uso CFDI');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $id_selected = -1;
        if($fc_partida->n_registros > 0){
            $id_selected = $fc_partida->registros[0]['com_producto_id'];
        }

        $filtro_prod['com_producto.codigo_sat'] = '95122101';
        $r_com_producto = (new com_producto(link: $this->link))->filtro_and(
            filtro: $filtro_prod);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_com_producto,header: $header,ws: $ws);
        }

        if($r_com_producto->n_registros > 0){
            $id_selected = $r_com_producto->registros[0]['com_producto_id'];
        }

        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: $filtro_prod,
            key: 'com_producto_id', keys_selects: $keys_selects, id_selected: $id_selected,
            label: 'Producto', extra_params_keys:  array("com_producto_aplica_predial","com_producto_descripcion"));
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $id_selected = -1;
        if($fc_partida->n_registros > 0){
            $id_selected = $fc_partida->registros[0]['cat_sat_obj_imp_id'];
        }
        $keys_selects = $this->key_select(cols: 12, con_registros: true,filtro: array(),
            key: 'cat_sat_obj_imp_id', keys_selects: $keys_selects, id_selected: $id_selected,
            label: 'Objeto de Impuesto');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = $this->key_select(cols: 12, con_registros: true,filtro: array(),
            key: 'cat_sat_conf_imps_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Configuracion de Impuestos');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $filtro = array();
        $filtro['inm_comprador.id'] = $this->registro_id;
        $order = array('inm_rel_ubi_comp.fecha_alta'=>'DESC');
        $r_inm_rel_ubi_comp = (new inm_rel_ubi_comp(link: $this->link))->filtro_and(filtro: $filtro, order: $order);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener compradores',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $registro = (new inm_comprador(link: $this->link))->registro(registro_id: $this->registro_id);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $keys_selects = (new init())->key_select_txt(cols: 12,key: 'descripcion_factura',
            keys_selects:$keys_selects, place_holder: 'Descripcion');
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $numero_notaria = trim($r_inm_rel_ubi_comp->registros[0]['inm_ubicacion_numero_escritura']);

        $enLetras = '';
        if (is_numeric($numero_notaria)) {
            $formatter = new NumberFormatter('es', NumberFormatter::SPELLOUT);
            $enLetras = $formatter->format($numero_notaria);
        }

        $enMayusculas = mb_strtoupper($enLetras, 'UTF-8');

        $this->row_upd->descripcion_factura = $registro['inm_ubicacion_completa'].' NUMERO ESCRITURA '.
            $r_inm_rel_ubi_comp->registros[0]['inm_ubicacion_numero_escritura'].' '.
            $enMayusculas. '  NOTARIA PÚBLICA NÚMERO '.
            $r_inm_rel_ubi_comp->registros[0]['inm_ubicacion_numero_notaria'].' DE '.
            $r_inm_rel_ubi_comp->registros[0]['inm_ubicacion_plaza_notaria'].' LIC. '.
            $r_inm_rel_ubi_comp->registros[0]['inm_ubicacion_nombre_notario'].' CUENTA PREDIAL '.
            $r_inm_rel_ubi_comp->registros[0]['inm_ubicacion_cuenta_predial'];

        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'cuenta_predial',
            keys_selects:$keys_selects, place_holder: 'Cuenta Predial', required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $this->row_upd->cuenta_predial = $r_inm_rel_ubi_comp->registros[0]['inm_ubicacion_cuenta_predial'];

        $this->row_upd->uuid = '';
        if(isset($r_fc_factura->registros[0]['fc_factura_folio_fiscal']) &&
            $r_fc_factura->registros[0]['fc_factura_folio_fiscal'] !== ''){
            $this->row_upd->uuid = $r_fc_factura->registros[0]['fc_factura_folio_fiscal'];
        }
        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'uuid', keys_selects:$keys_selects,
            place_holder: 'UUID', required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }
        
        $this->row_upd->etapa = '';
        if(isset($r_fc_factura->registros[0]['fc_factura_etapa']) &&
            $r_fc_factura->registros[0]['fc_factura_etapa'] !== ''){
            $this->row_upd->etapa = $r_fc_factura->registros[0]['fc_factura_etapa'];
        }
        $keys_selects = (new init())->key_select_txt(cols: 6,key: 'etapa', keys_selects:$keys_selects,
            place_holder: 'Etapa', required: false);
        if(errores::$error){
            return $this->errores->error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $buttons = $this->buttons_base(fc_factura_id: $fc_factura_id);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al obtener buttons', data: $buttons);
        }

        $this->buttons_base = $buttons;

        $params = array('pestana_general_actual' => 'pestanageneral2');
        $link_genera_factura_bd = $this->obj_link->link_con_id(accion:'genera_factura_bd',
            link: $this->link,registro_id: $this->registro_id,seccion: 'inm_comprador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_genera_factura_bd,
                header: $header,ws:  $ws);
        }

        $this->link_genera_factura_bd = $link_genera_factura_bd;

        return $base;
    }

    public function genera_factura_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $filtro_fac['com_sucursal.id'] = $_POST['com_sucursal_id'];
        $r_factura = (new fc_factura(link: $this->link))->filtro_and(filtro: $filtro_fac);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_factura,
                header: $header, ws: $ws);
        }

        $r_com_sucursal = (new com_sucursal(link: $this->link))->registro(registro_id: $_POST['com_sucursal_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_com_sucursal,
                header: $header, ws: $ws);
        }

        $filtro_tipo['cat_sat_moneda.id'] = $r_com_sucursal['cat_sat_moneda_id'];
        $r_moneda = (new com_tipo_cambio(link: $this->link))->filtro_and(filtro: $filtro_tipo);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_moneda,
                header: $header, ws: $ws);
        }

        $r_producto = (new com_producto(link: $this->link))->registro(registro_id: $_POST['com_producto_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_producto,
                header: $header, ws: $ws);
        }

        $filtro_comp['cat_sat_tipo_de_comprobante.descripcion'] = 'Ingreso';
        $r_comprobante = (new cat_sat_tipo_de_comprobante(link: $this->link))->filtro_and(filtro: $filtro_comp);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_comprobante,
                header: $header, ws: $ws);
        }

        if($r_factura->n_registros > 0) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error ya existe una factura para este cliente', data: $r_factura,
                header: $header, ws: $ws);
        }

        if($r_factura->n_registros <= 0) {
            $registro['fc_csd_id'] = $_POST['fc_csd_id'];
            $registro['com_sucursal_id'] = $_POST['com_sucursal_id'];
            $registro['exportacion'] = '01';
            $registro['cat_sat_tipo_de_comprobante_id'] = $r_comprobante->registros[0]['cat_sat_tipo_de_comprobante_id'];
            $registro['cat_sat_metodo_pago_id'] = $r_com_sucursal['cat_sat_metodo_pago_id'];
            $registro['cat_sat_forma_pago_id'] = $r_com_sucursal['cat_sat_forma_pago_id'];
            $registro['cat_sat_moneda_id'] = $r_com_sucursal['cat_sat_moneda_id'];
            $registro['com_tipo_cambio_id'] = $r_moneda->registros[0]['com_tipo_cambio_id'];
            $registro['cat_sat_uso_cfdi_id'] = $r_com_sucursal['cat_sat_uso_cfdi_id'];
            $registro['observaciones'] = $_POST['observaciones_factura'];
            $r_fc_factura = (new fc_factura(link: $this->link))->alta_registro(registro: $registro);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_factura,
                    header: $header, ws: $ws);
            }

            $cantidad = 1;
            if(isset($_POST['cantidad'])){
                $cantidad = $_POST['cantidad'];
            }

            $descuento = 0;
            if(isset($_POST['descuento'])){
                $descuento = $_POST['descuento'];
            }

            $registro_partida['fc_factura_id'] = $r_fc_factura->registro_id;
            $registro_partida['com_producto_id'] = $_POST['com_producto_id'];
            $registro_partida['cuenta_predial'] = $_POST['cuenta_predial'];
            $registro_partida['cat_sat_obj_imp_id'] = $r_producto['cat_sat_obj_imp_id'];
            $registro_partida['descripcion'] = $_POST['descripcion_factura'];
            $registro_partida['cantidad'] = $cantidad;
            $registro_partida['valor_unitario'] = $_POST['valor_unitario'];
            $registro_partida['descuento'] = $descuento;
            $registro_partida['cat_sat_conf_imps_id'] = $r_producto['cat_sat_conf_imps_id'];
            $r_fc_partida = (new fc_partida(link: $this->link))->alta_registro(registro: $registro_partida);
            if (errores::$error) {
                $this->link->rollBack();
                return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_partida,
                    header: $header, ws: $ws);
            }
        }
        $this->link->commit();

        //$params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'genera_factura', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: array());
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }

    public function buttons_base(int $fc_factura_id = -1): array|string
    {
        $button_fc_factura_modifica =  $this->html->button_href(accion: 'modifica', etiqueta: 'Detalle Factura',
            registro_id: $fc_factura_id, seccion: 'fc_factura', style: 'success', cols: 4, params: array());
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al generar link', data: $button_fc_factura_modifica);
        }

        $button_fc_factura_timbra =  $this->html->button_href(accion: 'timbra_xml', etiqueta: 'Timbrar',
            registro_id: $fc_factura_id, seccion: 'fc_factura', style: 'danger', cols: 6, params: array());
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al generar link', data: $button_fc_factura_timbra);
        }

        $button_fc_factura_nota_credito =  $this->html->button_href(accion: 'genera_nota_credito',
            etiqueta: 'Nota de Credito', registro_id: $this->registro_id, seccion: $this->seccion, style: 'warning',
            cols: 4, params: array());
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al generar link', data: $button_fc_factura_nota_credito);
        }

        $button_fc_factura_complemento_pago =  $this->html->button_href(accion: 'genera_complemento_pago',
            etiqueta: 'Complemento Pago', registro_id: $this->registro_id, seccion: $this->seccion, style: 'warning',
            cols: 4, params: array());
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al generar link', data: $button_fc_factura_complemento_pago);
        }

        $button_fc_factura_exportar_documentos =  $this->html->button_href(accion: 'exportar_documentos',
            etiqueta: 'Descargar Factura', registro_id: $fc_factura_id, seccion: 'fc_factura', style: 'success',
            cols: 6, params: array());
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al generar link', data: $button_fc_factura_exportar_documentos);
        }

        $buttons = $button_fc_factura_modifica.$button_fc_factura_nota_credito.
            $button_fc_factura_complemento_pago;

        $return =  "";
        if($fc_factura_id > 0) {
            $return = "<div class='col-md-12 buttons-form'>$button_fc_factura_timbra $button_fc_factura_exportar_documentos</div>
                <div class='col-md-12 buttons-form'>$buttons</div> ";
        }

        return $return;
    }

    public function genera_nota_credito(bool $header, bool $ws = false): array|stdClass
    {
        if(isset($_GET['accion']) && $_GET['accion'] == 'genera_nota_credito') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $filtro_rel['inm_comprador.id'] = $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente($this->link))->filtro_and(filtro: $filtro_rel);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $filtro_fac['com_cliente.id'] =  $registro->registros[0]['com_cliente_id'];
        $r_fc_factura = (new fc_factura(link: $this->link))->filtro_and(
            filtro: $filtro_fac);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_fc_factura,header: $header,ws: $ws);
        }

        if($r_fc_factura->n_registros <= 0){
            return $this->retorno_error(
                mensaje: 'Error no existe factura del cliente ID: ' .
                $this->registro_id ,data:  $r_fc_factura,header: $header,ws: $ws);
        }

        $this->row_upd->valor_unitario_nota_credito = 0;

        $filtro_sucursal['com_cliente.id'] = $registro->registros[0]['com_cliente_id'];
        $r_com_sucursal = (new com_sucursal(link: $this->link))->filtro_and(
            filtro: $filtro_sucursal);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_com_sucursal,header: $header,ws: $ws);
        }

        $keys_selects = array();
        $columns_ds = array('com_cliente_rfc','com_cliente_razon_social');
        $filtro_sucu['com_sucursal.id'] = $r_com_sucursal->registros[0]['com_sucursal_id'];
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro: $filtro_sucu, key: 'com_sucursal_id',
            keys_selects: $keys_selects, id_selected: $r_com_sucursal->registros[0]['com_sucursal_id'],
            label: 'Cliente', columns_ds : $columns_ds);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = $this->key_select(cols: 12, con_registros: true, filtro: $filtro_fac,
            key: 'fc_factura_id', keys_selects: $keys_selects,
            id_selected: $r_fc_factura->registros[0]['fc_factura_id'], label: 'Factura');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = $this->key_select(cols: 4, con_registros: true,filtro: array(),
            key: 'com_producto_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Producto', extra_params_keys: array('com_producto_descripcion'));
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = $this->key_select(cols: 4, con_registros: true,filtro: array(),
            key: 'cat_sat_metodo_pago_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Metodo de Pago');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = $this->key_select(cols: 4, con_registros: true,filtro: array(),
            key: 'cat_sat_forma_pago_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Forma de Pago');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_comprador_nss', 'inm_comprador_nombre', 'inm_comprador_apellido_paterno',
            'inm_comprador_apellido_materno');
        $filtro['inm_comprador.id'] = $this->registro_id;
        $inm_prospecto_id = (new inm_comprador_html(html: $this->html_base))->select_inm_comprador_id(
            cols: 12, con_registros: true, id_selected: $this->registro_id, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro,label: 'Cliente');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }

        $this->inputs->inm_comprador_id = $inm_prospecto_id;

        $buttons = $this->buttons_nota_credito();
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al obtener buttons', data: $buttons);
        }

        $this->buttons_base = $buttons;

        $params = array();
        $link_nota_credito_bd = $this->obj_link->link_con_id(accion:'genera_nota_credito_bd',
            link: $this->link,registro_id: $this->registro_id,seccion: 'inm_comprador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_nota_credito_bd,
                header: $header,ws:  $ws);
        }

        $this->link_nota_credito_bd = $link_nota_credito_bd;

        $filtro['inm_comprador.id'] = $this->registro_id;
        $order = array('inm_cheque.fecha_alta'=>'DESC');
        $r_inm_cheque = (new inm_rel_cheque_comprador(link: $this->link))->filtro_and(filtro: $filtro,order: $order);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener etapas', data: $r_inm_cheque,header: $header,
                ws:  $ws);
        }

        $r_nc = array();
        $cont = 1;
        foreach ($r_inm_cheque->registros as $cheque){
            $temp['monto'] = $cheque['inm_cheque_monto'];
            $temp['descripcion_select'] = $cheque['inm_tipo_cheque_descripcion'].' - '. $cheque['inm_cheque_monto'];

            $r_nc[$cont] = $temp;
            $cont++;
        }

        if($this->row_upd->pago_propio_peculio > 0){
            $cont++;

            $temp['monto'] = $this->row_upd->pago_propio_peculio;
            $temp['descripcion_select'] = 'PAGO PROPIO PECULIO - ' . $this->row_upd->pago_propio_peculio;
            $r_nc[$cont] = $temp;
        }

        if($this->row_upd->pago_cuv > 0){
            $cont++;

            $temp['monto'] = $this->row_upd->pago_cuv;
            $temp['descripcion_select'] = 'PAGO CUV - ' . $this->row_upd->pago_cuv;
            $r_nc[$cont] = $temp;
        }

        $filtro_nc['com_cliente.id'] =  $registro->registros[0]['com_cliente_id'];
        $r_fc_nota_credito = (new fc_nota_credito(link: $this->link))->filtro_and(
            filtro: $filtro_nc);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_fc_nota_credito,header: $header,ws: $ws);
        }

        $notas_credito = array();

        foreach ($r_fc_nota_credito->registros as $nota_credito){
            foreach ($r_nc as $key => $nc){
                if($nc['monto'] === $nota_credito['fc_nota_credito_total']){
                    unset($r_nc[$key]);
                }
            }

            $timbra_xml = $this->html->button_href(accion: 'modifica', etiqueta: 'Detalles',
                registro_id: $nota_credito['fc_nota_credito_id'], seccion: 'fc_nota_credito', style: 'warning');
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $timbra_xml,header: $header,ws: $ws);
            }
            $nota_credito['modifica'] = $timbra_xml;

            $timbra_xml = $this->html->button_href(accion: 'timbra_xml', etiqueta: 'Timbra XML',
                registro_id: $nota_credito['fc_nota_credito_id'], seccion: 'fc_nota_credito', style: 'danger');
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $timbra_xml,header: $header,ws: $ws);
            }
            $nota_credito['timbra_xml'] = $timbra_xml;

            $exportar_documentos = $this->html->button_href(accion: 'exportar_documentos', etiqueta: 'Descargar',
                registro_id: $nota_credito['fc_nota_credito_id'], seccion: 'fc_nota_credito', style: 'success');
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $exportar_documentos,header: $header,ws: $ws);
            }
            $nota_credito['exportar_documentos'] = $exportar_documentos;

            $elimina_documentos = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $nota_credito['fc_nota_credito_id'], seccion: 'fc_nota_credito', style: 'danger');
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $elimina_documentos,header: $header,ws: $ws);
            }
            $nota_credito['elimina_bd'] = $elimina_documentos;
+
            $notas_credito[] = $nota_credito;
        }

        $this->notas_credito = $notas_credito;

        $select = $this->html_base->select(cols: 6, id_selected: -1, label: 'Montos Nota Credito',
            name: 'monto_nota_credito', values: $r_nc, extra_params_key: array("monto"));
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar select', data: $select,header: $header,
                ws:  $ws);
        }

        $this->inputs->monto_nota_credito = $select;

        return $base;
    }

    public function buttons_nota_credito(): array|string
    {
        $button_fc_factura_nota_credito =  $this->html->button_href(accion: 'genera_factura',
            etiqueta: 'Regresa a Factura', registro_id: $this->registro_id, seccion: $this->seccion, style: 'warning',
            cols: 12, params: array('inm_comprador_id' => $this->registro_id));
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al generar link', data: $button_fc_factura_nota_credito);
        }

        $buttons = $button_fc_factura_nota_credito;

        return "<div class='col-md-12 buttons-form'>$buttons</div>";
    }

    public function genera_nota_credito_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $r_fc_factura = (new fc_factura(link: $this->link))->registro(registro_id: $_POST['fc_factura_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de nota_credito', data: $r_fc_factura,
                header: $header, ws: $ws);
        }

        $r_com_sucursal = (new com_sucursal(link: $this->link))->registro(registro_id: $_POST['com_sucursal_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_com_sucursal,
                header: $header, ws: $ws);
        }

        $filtro_tipo['cat_sat_moneda.id'] = $r_com_sucursal['cat_sat_moneda_id'];
        $r_moneda = (new com_tipo_cambio(link: $this->link))->filtro_and(filtro: $filtro_tipo);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_moneda,
                header: $header, ws: $ws);
        }

        $r_producto = (new com_producto(link: $this->link))->registro(registro_id: $_POST['com_producto_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_producto,
                header: $header, ws: $ws);
        }

        $filtro_comp['cat_sat_tipo_de_comprobante.descripcion'] = 'Egreso';
        $r_comprobante = (new cat_sat_tipo_de_comprobante(link: $this->link))->filtro_and(filtro: $filtro_comp);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_comprobante,
                header: $header, ws: $ws);
        }

        $filtro_uso['cat_sat_uso_cfdi.codigo'] = 'S01';
        $r_uso_cfdi = (new cat_sat_uso_cfdi(link: $this->link))->filtro_and(filtro: $filtro_uso);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_uso_cfdi,
                header: $header, ws: $ws);
        }

        $registro['fc_csd_id'] = $r_fc_factura['fc_csd_id'];
        $registro['com_sucursal_id'] = $_POST['com_sucursal_id'];
        $registro['exportacion'] = '01';
        $registro['cat_sat_tipo_de_comprobante_id'] = $r_comprobante->registros[0]['cat_sat_tipo_de_comprobante_id'];
        $registro['cat_sat_metodo_pago_id'] = $_POST['cat_sat_metodo_pago_id'];
        $registro['cat_sat_forma_pago_id'] = $_POST['cat_sat_forma_pago_id'];
        $registro['cat_sat_moneda_id'] = $r_com_sucursal['cat_sat_moneda_id'];
        $registro['com_tipo_cambio_id'] = $r_moneda->registros[0]['com_tipo_cambio_id'];
        $registro['cat_sat_uso_cfdi_id'] = $r_uso_cfdi->registros[0]['cat_sat_uso_cfdi_id'];
        $registro['observaciones'] = $_POST['observaciones_nota_credito'];
        $r_fc_nota_credito = (new fc_nota_credito(link: $this->link))->alta_registro(registro: $registro);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_nota_credito,
                header: $header, ws: $ws);
        }

        $cantidad = 1;
        if(isset($_POST['cantidad'])){
            $cantidad = $_POST['cantidad'];
        }

        $descuento = 0;
        if(isset($_POST['descuento'])){
            $descuento = $_POST['descuento'];
        }

        $registro_partida['fc_nota_credito_id'] = $r_fc_nota_credito->registro_id;
        $registro_partida['com_producto_id'] = $_POST['com_producto_id'];
        $registro_partida['cat_sat_obj_imp_id'] = $r_producto['cat_sat_obj_imp_id'];
        $registro_partida['descripcion'] = $_POST['descripcion_nota_credito'];
        $registro_partida['cantidad'] = $cantidad;
        $registro_partida['descuento'] = $descuento;
        $registro_partida['valor_unitario'] = $_POST['valor_unitario_nota_credito'];
        $registro_partida['cat_sat_conf_imps_id'] = $r_producto['cat_sat_conf_imps_id'];
        $r_fc_partida = (new fc_partida_nc(link: $this->link))->alta_registro(registro: $registro_partida);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_partida,
                header: $header, ws: $ws);
        }

        $filtro_relacion['cat_sat_tipo_relacion.codigo'] = '01';
        $r_tipo_relacion = (new cat_sat_tipo_relacion(link: $this->link))->filtro_and(filtro: $filtro_relacion);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_tipo_relacion,
                header: $header, ws: $ws);
        }

        $registro_relacion_nc['cat_sat_tipo_relacion_id'] = $r_tipo_relacion->registros[0]['cat_sat_tipo_relacion_id'];
        $registro_relacion_nc['fc_nota_credito_id'] = $r_fc_nota_credito->registro_id;
        $r_fc_relacion_nc = (new fc_relacion_nc(link: $this->link))->alta_registro(registro: $registro_relacion_nc);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_relacion_nc,
                header: $header, ws: $ws);
        }
        
        $registro_fc_nc_rel['fc_factura_id'] = $_POST['fc_factura_id'];
        $registro_fc_nc_rel['fc_relacion_nc_id'] = $r_fc_relacion_nc->registro_id;
        $registro_fc_nc_rel['monto_aplicado_factura'] = $cantidad;
        $r_fc_nc_rel = (new fc_nc_rel(link: $this->link))->alta_registro(registro: $registro_fc_nc_rel);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_nc_rel,
                header: $header, ws: $ws);
        }

        $this->link->commit();

        //$params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'genera_nota_credito', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: array());
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }


    public function genera_complemento_pago(bool $header, bool $ws = false): array|stdClass
    {
        if(isset($_GET['accion']) && $_GET['accion'] == 'genera_complemento_pago') {
            $template = $this->modifica(header: false);
            if (errores::$error) {
                return $this->retorno_error(mensaje: 'Error al integrar base', data: $template, header: $header, ws: $ws);
            }
        }

        $filtro_rel['inm_comprador.id'] = $this->registro_id;
        $registro = (new inm_rel_comprador_com_cliente($this->link))->filtro_and(filtro: $filtro_rel);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $registro,header: $header,ws: $ws);
        }

        $filtro_fac['com_cliente.id'] =  $registro->registros[0]['com_cliente_id'];
        $r_fc_factura = (new fc_factura(link: $this->link))->filtro_and(
            filtro: $filtro_fac);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_fc_factura,header: $header,ws: $ws);
        }

        if($r_fc_factura->n_registros <= 0){
            return $this->retorno_error(
                mensaje: 'Error no existe factura del cliente ID: ' .
                $this->registro_id ,data:  $r_fc_factura,header: $header,ws: $ws);
        }

        $this->row_upd->valor_unitario_complemento_pago = 0;

        $filtro_sucursal['com_cliente.id'] = $registro->registros[0]['com_cliente_id'];
        $r_com_sucursal = (new com_sucursal(link: $this->link))->filtro_and(
            filtro: $filtro_sucursal);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_com_sucursal,header: $header,ws: $ws);
        }

        $keys_selects = array();
        $columns_ds = array('com_cliente_rfc','com_cliente_razon_social');
        $filtro_sucu['com_sucursal.id'] = $r_com_sucursal->registros[0]['com_sucursal_id'];
        $keys_selects = $this->key_select(cols:12, con_registros: true,filtro: $filtro_sucu, key: 'com_sucursal_id',
            keys_selects: $keys_selects, id_selected: $r_com_sucursal->registros[0]['com_sucursal_id'],
            label: 'Cliente', columns_ds : $columns_ds);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = $this->key_select(cols: 12, con_registros: true, filtro: $filtro_fac,
            key: 'fc_factura_id', keys_selects: $keys_selects,
            id_selected: $r_fc_factura->registros[0]['fc_factura_id'], label: 'Factura');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $filtro_prod['com_producto.descripcion'] = 'Pago';
        $r_com_producto = (new com_producto(link: $this->link))->filtro_and(filtro: $filtro_prod);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $r_com_producto,
                header: $header,ws:  $ws);
        }

        $id_selected = -1;
        if($r_com_producto->n_registros > 0){
            $id_selected = $r_com_producto->registros[0]['com_producto_id'];
        }

        $keys_selects = $this->key_select(cols: 12, con_registros: true, filtro: $filtro_prod, key: 'com_producto_id',
            keys_selects: $keys_selects, id_selected: $id_selected, label: 'Producto',
            extra_params_keys: array('com_producto_descripcion'));
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $keys_selects = $this->key_select(cols: 6, con_registros: true,filtro: array(),
            key: 'cat_sat_forma_pago_id', keys_selects: $keys_selects, id_selected: -1,
            label: 'Forma de Pago');
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al maquetar key_selects',data:  $keys_selects,
                header: $header,ws:  $ws);
        }

        $base = $this->base_upd(keys_selects: $keys_selects, params: array(),params_ajustados: array());
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al integrar base',data:  $base, header: $header,ws:  $ws);
        }

        $columns_ds = array('inm_comprador_nss', 'inm_comprador_nombre', 'inm_comprador_apellido_paterno',
            'inm_comprador_apellido_materno');
        $filtro['inm_comprador.id'] = $this->registro_id;
        $inm_prospecto_id = (new inm_comprador_html(html: $this->html_base))->select_inm_comprador_id(
            cols: 12, con_registros: true, id_selected: $this->registro_id, link: $this->link, columns_ds: $columns_ds,
            filtro: $filtro,label: 'Cliente');
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al generar input', data: $inm_prospecto_id, header: $header, ws: $ws);
        }

        $this->inputs->inm_comprador_id = $inm_prospecto_id;

        $fecha_pago = $this->html->input_fecha(cols: 6, row_upd: $this->row_upd,
            value_vacio: false, name: 'fecha_pago', place_holder: 'Fecha Pago', required: false,
            value: date("Y-m-d H:i:s"),value_hora: true);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al obtener fecha_nacimiento',data:  $fecha_pago,
                header: $header, ws:$ws);
        }

        $this->inputs->fecha_pago = $fecha_pago;

        $buttons = $this->buttons_complemento_pago();
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al obtener buttons', data: $buttons);
        }

        $this->buttons_base = $buttons;

        $params = array();
        $link_complemento_pago_bd = $this->obj_link->link_con_id(accion:'genera_complemento_pago_bd',
            link: $this->link,registro_id: $this->registro_id,seccion: 'inm_comprador',params: $params);
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar link',data:  $link_complemento_pago_bd,
                header: $header,ws:  $ws);
        }

        $this->link_complemento_pago_bd = $link_complemento_pago_bd;

        $r_cp = array();
        if($this->row_upd->pago_parcial_precio_compra_venta > 0){
            $temp['monto'] = $this->row_upd->pago_parcial_precio_compra_venta;
            $temp['descripcion_select'] = 'PAGO PARCIAL COMPRA-VENTA - ' . $this->row_upd->pago_parcial_precio_compra_venta;
            $r_cp[1] = $temp;
        }

        $filtro_nc['com_cliente.id'] =  $registro->registros[0]['com_cliente_id'];
        $r_fc_complemento_pago = (new fc_complemento_pago(link: $this->link))->filtro_and(
            filtro: $filtro_nc);
        if(errores::$error){
            return $this->retorno_error(
                mensaje: 'Error al obtener registro',data:  $r_fc_complemento_pago,header: $header,ws: $ws);
        }

        $complementos_pago = array();

        foreach ($r_fc_complemento_pago->registros as $complemento_pago){
            $timbra_xml = $this->html->button_href(accion: 'modifica', etiqueta: 'Detalles',
                registro_id: $complemento_pago['fc_complemento_pago_id'], seccion: 'fc_complemento_pago', style: 'warning');
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $timbra_xml,header: $header,ws: $ws);
            }
            $complemento_pago['modifica'] = $timbra_xml;

            $timbra_xml = $this->html->button_href(accion: 'timbra_xml', etiqueta: 'Timbra XML',
                registro_id: $complemento_pago['fc_complemento_pago_id'], seccion: 'fc_complemento_pago', style: 'danger');
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $timbra_xml,header: $header,ws: $ws);
            }
            $complemento_pago['timbra_xml'] = $timbra_xml;

            $exporta_documentos = $this->html->button_href(accion: 'exporta_documentos', etiqueta: 'Descargar',
                registro_id: $complemento_pago['fc_complemento_pago_id'], seccion: 'fc_complemento_pago', style: 'success');
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $exporta_documentos,header: $header,ws: $ws);
            }
            $complemento_pago['exporta_documentos'] = $exporta_documentos;

            $elimina_bd = $this->html->button_href(accion: 'elimina_bd', etiqueta: 'Elimina',
                registro_id: $complemento_pago['fc_complemento_pago_id'], seccion: 'fc_complemento_pago',
                style: 'danger');
            if(errores::$error){
                return $this->retorno_error(
                    mensaje: 'Error al obtener registro',data:  $elimina_bd,header: $header,ws: $ws);
            }
            $complemento_pago['elimina_bd'] = $elimina_bd;

            $complementos_pago[] = $complemento_pago;
        }

        $this->complementos_pago = $complementos_pago;

        $select = $this->html_base->select(cols: 6, id_selected: -1, label: 'Montos Pagos',
            name: 'monto_pago', values: $r_cp, extra_params_key: array("monto"));
        if(errores::$error){
            return $this->retorno_error(mensaje: 'Error al generar select', data: $select,header: $header,
                ws:  $ws);
        }

        $this->inputs->monto_pago = $select;

        return $base;
    }

    public function buttons_complemento_pago(): array|string
    {
        $button_fc_factura_complemento_pago =  $this->html->button_href(accion: 'genera_factura',
            etiqueta: 'Regresa a Factura', registro_id: $this->registro_id, seccion: $this->seccion, style: 'warning',
            cols: 12, params: array('inm_comprador_id' => $this->registro_id));
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al generar link', data: $button_fc_factura_complemento_pago);
        }

        $buttons = $button_fc_factura_complemento_pago;

        return "<div class='col-md-12 buttons-form'>$buttons</div>";
    }

    public function genera_complemento_pago_bd(bool $header, bool $ws = false)
    {
        $this->link->beginTransaction();

        $r_fc_factura = (new fc_factura(link: $this->link))->registro(registro_id: $_POST['fc_factura_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de complemento_pago', data: $r_fc_factura,
                header: $header, ws: $ws);
        }

        $r_com_sucursal = (new com_sucursal(link: $this->link))->registro(registro_id: $_POST['com_sucursal_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_com_sucursal,
                header: $header, ws: $ws);
        }

        $filtro_tipo['cat_sat_moneda.id'] = $r_com_sucursal['cat_sat_moneda_id'];
        $r_moneda = (new com_tipo_cambio(link: $this->link))->filtro_and(filtro: $filtro_tipo);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_moneda,
                header: $header, ws: $ws);
        }

        $r_producto = (new com_producto(link: $this->link))->registro(registro_id: $_POST['com_producto_id']);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_producto,
                header: $header, ws: $ws);
        }

        $filtro_comp['cat_sat_tipo_de_comprobante.descripcion'] = 'Pago';
        $r_comprobante = (new cat_sat_tipo_de_comprobante(link: $this->link))->filtro_and(filtro: $filtro_comp);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_comprobante,
                header: $header, ws: $ws);
        }

        $filtro_uso['cat_sat_uso_cfdi.codigo'] = 'CP01';
        $r_uso_cfdi = (new cat_sat_uso_cfdi(link: $this->link))->filtro_and(filtro: $filtro_uso);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_uso_cfdi,
                header: $header, ws: $ws);
        }

        $filtro_moneda['cat_sat_moneda.codigo'] = 'XXX';
        $r_moneda_pago = (new cat_sat_moneda(link: $this->link))->filtro_and(filtro: $filtro_moneda);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al obtener datos de factura', data: $r_moneda_pago,
                header: $header, ws: $ws);
        }

        $registro['fc_csd_id'] = $r_fc_factura['fc_csd_id'];
        $registro['com_sucursal_id'] = $_POST['com_sucursal_id'];
        $registro['exportacion'] = '01';
        $registro['cat_sat_tipo_de_comprobante_id'] = $r_comprobante->registros[0]['cat_sat_tipo_de_comprobante_id'];
        $registro['cat_sat_metodo_pago_id'] = $r_com_sucursal['cat_sat_metodo_pago_id'];
        $registro['cat_sat_forma_pago_id'] = $r_com_sucursal['cat_sat_forma_pago_id'];
        $registro['cat_sat_moneda_id'] = $r_moneda_pago->registros[0]['cat_sat_moneda_id'];
        $registro['com_tipo_cambio_id'] = $r_moneda->registros[0]['com_tipo_cambio_id'];
        $registro['cat_sat_uso_cfdi_id'] = $r_uso_cfdi->registros[0]['cat_sat_uso_cfdi_id'];
        $registro['observaciones'] = $_POST['observaciones_complemento_pago'];
        $r_fc_complemento_pago = (new fc_complemento_pago(link: $this->link))->alta_registro(registro: $registro);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_complemento_pago,
                header: $header, ws: $ws);
        }

        $filtro_fc_pago['fc_complemento_pago.id'] = $r_fc_complemento_pago->registro_id;
        $fc_pago = (new fc_pago(link:$this->link))->filtro_and(filtro: $filtro_fc_pago);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $fc_pago,
                header: $header, ws: $ws);
        }

        /*$cantidad = 1;
        if(isset($_POST['cantidad'])){
            $cantidad = $_POST['cantidad'];
        }

        $descuento = 0;
        if(isset($_POST['descuento'])){
            $descuento = $_POST['descuento'];
        }

        $registro_partida['fc_complemento_pago_id'] = $r_fc_complemento_pago->registro_id;
        $registro_partida['com_producto_id'] = $_POST['com_producto_id'];
        $registro_partida['cat_sat_obj_imp_id'] = $r_producto['cat_sat_obj_imp_id'];
        //$registro_partida['descripcion'] = $_POST['descripcion_complemento_pago'];
        $registro_partida['cantidad'] = $cantidad;
        $registro_partida['descuento'] = $descuento;
        $registro_partida['valor_unitario'] = $_POST['valor_unitario_complemento_pago'];
        $registro_partida['cat_sat_conf_imps_id'] = $r_producto['cat_sat_conf_imps_id'];
        $r_fc_partida = (new fc_partida_cp(link: $this->link))->alta_registro(registro: $registro_partida);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_partida,
                header: $header, ws: $ws);
        }*/

        $registro_pago = array();
        $registro_pago['fecha_pago'] = $_POST['fecha_pago'];
        $registro_pago['cat_sat_forma_pago_id'] = $_POST['cat_sat_forma_pago_id'];
        $registro_pago['fc_pago_id'] = $fc_pago->registros[0]['fc_pago_id'];
        $registro_pago['com_tipo_cambio_id'] = $r_moneda->registros[0]['com_tipo_cambio_id'];
        $registro_pago['monto'] = $_POST['valor_unitario_complemento_pago'];
        $r_fc_pago_pago = (new fc_pago_pago(link: $this->link))->alta_registro(registro: $registro_pago);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_pago_pago,
                header: $header, ws: $ws);
        }

        $registro_relacionado = array();
        $registro_relacionado['fc_factura_id'] = $_POST['fc_factura_id'];
        $registro_relacionado['fc_pago_pago_id'] = $r_fc_pago_pago->registro_id;
        $registro_relacionado['imp_pagado'] = $_POST['valor_unitario_complemento_pago'];
        $r_fc_docto_relacionado = (new fc_docto_relacionado(link: $this->link))->alta_registro(registro: $registro_relacionado);
        if (errores::$error) {
            $this->link->rollBack();
            return $this->retorno_error(mensaje: 'Error al insertar datos', data: $r_fc_docto_relacionado,
                header: $header, ws: $ws);
        }

        $this->link->commit();

        //$params = array('pestana_general_actual' => 'pestanageneral2');
        $link_proceso_comprador = $this->obj_link->link_con_id(
            accion: 'genera_complemento_pago', link: $this->link, registro_id: $this->registro_id, seccion: 'inm_comprador',
            params: array());
        if (errores::$error) {
            $this->retorno_error(mensaje: 'Error al generar link', data: $link_proceso_comprador, header: $header, ws: $ws);
        }

        if($header) {
            header('Location:' . $link_proceso_comprador);
            exit;
        }

        return $this->registro_id;
    }
}
