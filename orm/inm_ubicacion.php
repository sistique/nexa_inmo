<?php

namespace gamboamartin\inmuebles\models;

use base\orm\_modelo_parent;
use config\generales;
use gamboamartin\comercial\models\com_agente;
use gamboamartin\comercial\models\com_tipo_prospecto;
use gamboamartin\direccion_postal\models\dp_calle_pertenece;
use gamboamartin\direccion_postal\models\dp_colonia_postal;
use gamboamartin\direccion_postal\models\dp_municipio;
use gamboamartin\errores\errores;
use gamboamartin\proceso\models\pr_proceso;
use PDO;
use PhpOffice\PhpWord\TemplateProcessor;
use stdClass;


class inm_ubicacion extends _inm_ubicaciones {

    private _modelo_parent $modelo_etapa;
    public bool $desde_prospecto = false;

    public function __construct(PDO $link)
    {
        $tabla = 'inm_ubicacion';
        $columnas = array($tabla=>false,'dp_colonia_postal'=>$tabla,
            'dp_cp'=>'dp_colonia_postal','dp_colonia'=>'dp_colonia_postal','dp_municipio'=>'dp_cp',
            'dp_estado'=>'dp_municipio','dp_pais'=>'dp_estado', 'inm_tipo_ubicacion'=>$tabla,
            'inm_status_ubicacion'=>$tabla,'com_agente'=>$tabla,'inm_estado_vivienda'=>$tabla,
            'inm_prototipo'=>$tabla, 'inm_complemento'=>$tabla, 'inm_tipo_credito'=>$tabla, 'inm_tipo_vivienda'=>$tabla,
            'org_sucursal'=>$tabla,'inm_estado_civil'=>$tabla,'inm_tipo_compra'=>$tabla);

        $campos_obligatorios = array('inm_tipo_ubicacion_id');

        $columnas_extra= array();
        $sql = "(CONCAT_WS(' ', inm_ubicacion.calle, inm_ubicacion.numero_exterior, 
        inm_ubicacion.numero_interior, dp_colonia.descripcion, dp_cp.descripcion, dp_municipio.descripcion))";

        $columnas_extra['inm_ubicacion_ubicacion'] = $sql;

        $sql = "(CONCAT_WS(' ', inm_ubicacion.calle, inm_ubicacion.numero_exterior, 
        inm_ubicacion.numero_interior, dp_colonia.descripcion, dp_cp.descripcion, dp_municipio.descripcion, 
        dp_estado.descripcion, dp_pais.descripcion))";

        $columnas_extra['inm_ubicacion_ubicacion_completa'] = $sql;

        $sql = "(SELECT EXISTS (
                    SELECT 1
                    FROM inm_rel_ubi_comp
                    WHERE inm_rel_ubi_comp.inm_ubicacion_id = inm_ubicacion.id
                      AND inm_rel_ubi_comp.status = 'activo'
                ) AS tiene_comprador_activo)";

        $columnas_extra['inm_ubicacion_tiene_comprador_activo'] = $sql;

        $sql = "(SELECT COALESCE(SUM(inm_presupuesto_costo.monto_presupuesto), 0)
                    FROM inm_presupuesto_costo
                    WHERE inm_presupuesto_costo.inm_ubicacion_id = inm_ubicacion.id
                )";

        $columnas_extra['inm_ubicacion_monto_presupuesto_total'] = $sql;

        $sql = "(SELECT COALESCE(SUM(inm_pago_costo.monto), 0)
                    FROM inm_pago_costo
                    INNER JOIN inm_costo
                        ON inm_costo.id = inm_pago_costo.inm_costo_id
                    WHERE inm_costo.inm_ubicacion_id = inm_ubicacion.id
                )";

        $columnas_extra['inm_ubicacion_monto_total_pagado'] = $sql;

        $sql = "(
            SELECT CASE
                WHEN inm_ubicacion.dp_colonia_postal_domicilio_id IS NOT NULL THEN
                    CONCAT_WS(' ',
                        inm_ubicacion.calle_domicilio,
                        inm_ubicacion.numero_exterior_domicilio,
                        inm_ubicacion.numero_interior_domicilio,
                        c.descripcion,
                        cp.descripcion,
                        m.descripcion,
                        e.descripcion,
                        p.descripcion
                    )
                ELSE NULL
            END
            FROM dp_colonia_postal dcp
            INNER JOIN dp_cp cp ON cp.id = dcp.dp_cp_id
            INNER JOIN dp_colonia c ON c.id = dcp.dp_colonia_id
            INNER JOIN dp_municipio m ON m.id = cp.dp_municipio_id
            INNER JOIN dp_estado e ON e.id = m.dp_estado_id
            INNER JOIN dp_pais p ON p.id = e.dp_pais_id
            WHERE dcp.id = inm_ubicacion.dp_colonia_postal_domicilio_id
        )";

        $columnas_extra['inm_ubicacion_domicilio_completo'] = $sql;

        $sql = "( IFNULL((SELECT inm_co_acreditado.razon_social
                    FROM inm_co_acreditado
                    INNER JOIN inm_rel_co_acred_ubi AS inm_rel_co_acred_ubi_sel 
                            ON inm_rel_co_acred_ubi_sel.inm_co_acreditado_id = inm_co_acreditado.id
                    WHERE inm_rel_co_acred_ubi_sel.inm_ubicacion_id = inm_ubicacion.id
                    LIMIT 1), ''))";

        $columnas_extra['inm_co_acreditado_razon_social'] = $sql;

        $sql = "( IFNULL ((SELECT
                        com_agente_cerrador.id 
                    FROM 
                        com_agente AS com_agente_cerrador
                    WHERE  com_agente_cerrador.id = inm_ubicacion.com_agente_cerrador_id), -1) )";

        $columnas_extra['com_agente_cerrador_id'] = $sql;

        $sql = "( IFNULL ((SELECT
                        com_agente_cerrador.descripcion 
                    FROM 
                        com_agente AS com_agente_cerrador
                    WHERE  com_agente_cerrador.id = inm_ubicacion.com_agente_cerrador_id), -1) )";

        $columnas_extra['com_agente_cerrador_descripcion'] = $sql;

        $sub_querys = array();
        $renombres= array();

        $atributos_criticos = array('manzana','lote','etapa','inm_tipo_ubicacion_id','n_opiniones_valor',
            'monto_opinion_promedio','costo');

        parent::__construct(link: $link, tabla: $tabla, campos_obligatorios: $campos_obligatorios,
            columnas: $columnas, columnas_extra: $columnas_extra, renombres: $renombres,
            sub_querys: $sub_querys, atributos_criticos: $atributos_criticos);

        $this->NAMESPACE = __NAMESPACE__;
        $this->etiqueta = 'Ubicaciones';

        $this->modelo_etapa = new inm_ubicacion_etapa(link: $this->link);

    }

    /**
     * @param int $inm_ubicacion_id Ubicación a la que pertenecen los documentos.
     * @param array $doc_tipo_documentos_ids Tipos que se incluirán, en orden; vacío incluye todos.
     * @param array $doc_documento_ids Documentos concretos seleccionados; vacío no limita por documento.
     * @param string|null $ruta_salida Ruta para guardar el PDF; null descarga el expediente.
     * @param string[] $orden_tipos_documento Descripciones prioritarias; los demás tipos se agregan al final.
     * @return array|string|bool Rutas de entrada al descargar, ruta del PDF guardado, false si no hay documentos o error.
     */
    public function agrupa_documentos(
        int $inm_ubicacion_id,
        array $doc_tipo_documentos_ids = array(),
        array $doc_documento_ids = array(),
        ?string $ruta_salida = null,
        array $orden_tipos_documento = array()
    ): array|string|bool
    {
        $filtro_docs_ubicacion['inm_ubicacion.id'] = $inm_ubicacion_id;
        $filtro_docs_ubicacion['doc_extension.descripcion'] = 'pdf';

        $in = array();

        if (count($doc_documento_ids) > 0) {
            $in = [
                'llave' => 'doc_documento.id',
                'values' => $doc_documento_ids
            ];
        } elseif (count($doc_tipo_documentos_ids) > 0) {
            $in = [
                'llave' => 'doc_tipo_documento.id',
                'values' => $doc_tipo_documentos_ids
            ];
        }

        $docs_ubicacion = (new inm_doc_ubicacion(link: $this->link))
            ->filtro_and(
                filtro: $filtro_docs_ubicacion,
                in: $in
            );

        if (errores::$error) {
            return $this->error->error(
                mensaje: 'Error al obtener documentos de la ubicación',
                data: $docs_ubicacion
            );
        }

        if ($docs_ubicacion->n_registros === 0) {
            return false;
        }

        $ubicacion = $this->registro(registro_id: $inm_ubicacion_id, columnas_en_bruto: true, retorno_obj: true);
        if (errores::$error) {
            return $this->error->error(
                mensaje: 'Error al obtener los datos del propietario de la ubicación',
                data: $ubicacion
            );
        }

        if (count($doc_documento_ids) > 0) {
            $documentos_por_id = array();
            foreach ($docs_ubicacion->registros as $documento) {
                $documentos_por_id[(int)$documento['doc_documento_id']] = $documento;
            }

            $documentos_ordenados = array();
            foreach (array_unique($doc_documento_ids) as $documento_id) {
                if (!isset($documentos_por_id[(int)$documento_id])) {
                    return $this->error->error(
                        mensaje: 'El documento seleccionado no está disponible como PDF de la ubicación',
                        data: $documento_id
                    );
                }
                $documentos_ordenados[] = $documentos_por_id[(int)$documento_id];
            }
            $docs_ubicacion->registros = $documentos_ordenados;
        }

        $nombre_titular = trim((string)($ubicacion->razon_social ?? ''));
        if ($nombre_titular === '' || strtoupper($nombre_titular) === 'POR ASIGNAR') {
            $nombre_titular = trim(implode(' ', array_filter([
                trim((string)($ubicacion->nombre ?? '')),
                trim((string)($ubicacion->apellido_paterno ?? '')),
                trim((string)($ubicacion->apellido_materno ?? ''))
            ])));
        }
        if ($nombre_titular === '') {
            $nombre_titular = 'Propietario ' . $inm_ubicacion_id;
        }

        if (count($doc_tipo_documentos_ids) > 0) {
            $documentos_por_tipo = array();

            foreach ($docs_ubicacion->registros as $documento) {
                $tipo_id = $documento['doc_tipo_documento_id'];
                $documentos_por_tipo[$tipo_id][] = $documento;
            }

            $documentos_ordenados = array();

            foreach (array_unique($doc_tipo_documentos_ids) as $tipo_id) {
                if (!isset($documentos_por_tipo[$tipo_id])) {
                    continue;
                }

                foreach ($documentos_por_tipo[$tipo_id] as $documento) {
                    $documentos_ordenados[] = $documento;
                }
            }

            $docs_ubicacion->registros = $documentos_ordenados;
        }

        if (count($docs_ubicacion->registros) === 0) {
            return false;
        }
        $docs_ubicacion->registros = (new _expediente())->ordena_documentos(
            documentos: $docs_ubicacion->registros,
            orden_tipos: $orden_tipos_documento
        );

        $generales = new generales();
        $documentos = array();

        foreach ($docs_ubicacion->registros as $documento) {
            $ruta_doc = $generales->path_base . $documento['doc_documento_ruta_relativa'];

            if ($generales->guarda_archivo_dropbox) {
                $guarda = (new _dropbox(link: $this->link))
                    ->preview(
                        dropbox_id: $documento['inm_dropbox_ruta_id_dropbox'],
                        extencion: $documento['doc_extension_descripcion']
                    );

                if (errores::$error) {
                    return $this->error->error(
                        mensaje: 'Error al recuperar documento de Dropbox',
                        data: $guarda
                    );
                }

                $ruta_doc = $generales->path_base . $guarda->ruta_archivo;
            }

            if (!file_exists($ruta_doc) || !is_readable($ruta_doc)) {
                return $this->error->error(
                    mensaje: 'El archivo PDF no existe o no puede leerse',
                    data: $ruta_doc
                );
            }

            $documentos[] = $ruta_doc;
        }

        $nombre_archivo = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nombre_titular);
        if ($nombre_archivo === false) {
            $nombre_archivo = $nombre_titular;
        }
        $nombre_archivo = preg_replace('/[^A-Za-z0-9 ._-]/', '', $nombre_archivo) ?? '';
        $nombre_archivo = trim($nombre_archivo, " ._-");
        if ($nombre_archivo === '') {
            $nombre_archivo = 'Propietario ' . $inm_ubicacion_id;
        }
        $nombre_salida = 'EXPEDIENTE ' . $nombre_archivo . '.pdf';

        if ($ruta_salida !== null) {
            $resultado = (new _expediente())->une_pdfs(documentos: $documentos, ruta_salida: $ruta_salida);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al unir documentos de la ubicación', data: $resultado);
            }
            return $ruta_salida;
        }

        $resultado = (new _expediente())->descarga_pdfs(documentos: $documentos, nombre: $nombre_salida);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al descargar expediente de la ubicación', data: $resultado);
        }

        return $documentos;
    }

    /**
     * Inserta una ubicacion
     * @param array $keys_integra_ds Keys par ala generacion de la descripcion select
     * @return array|stdClass
     * @version 2.105.0
     */
    public function alta_bd(array $keys_integra_ds = array('codigo', 'descripcion')): array|stdClass
    {
        $valida = $this->valida_row(registro: $this->registro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al valida $registro',data:  $valida);
        }
        /*$keys = array('cuenta_predial');
        $valida = $this->validacion->valida_existencia_keys(keys: $keys,registro:  $this->registro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar registro',data:  $valida);
        }*/
        $keys = array('inm_tipo_ubicacion_id');
        $valida = $this->validacion->valida_ids(keys: $keys,registro:  $this->registro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar registro',data:  $valida);
        }

        if(!isset($this->registro['com_agente_id'])){
            $filtro_tipo_prosp['com_tipo_agente.descripcion'] = 'PREDETERMINADO';
            $r_agente = (new com_agente(link: $this->link))->filtro_and(filtro:$filtro_tipo_prosp);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al maquetar row',data:  $r_agente);
            }

            $this->registro['com_agente_id'] = $r_agente->registros[0]['com_agente_id'];
        }

        $this->registro['razon_social'] = implode(' ', array_filter([
            trim($this->registro['nombre']),
            trim($this->registro['apellido_paterno']),
            trim($this->registro['apellido_materno'])
        ]));

        $r_alta_bd = parent::alta_bd(keys_integra_ds: $keys_integra_ds); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al insertar ubicacion',data:  $r_alta_bd);
        }

        if(!$this->desde_prospecto) {
            $tiene_prospecto = $this->tiene_prospecto_ubicacion(inm_ubicacion_id: $r_alta_bd->registro_id);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al validar inm_prospecto', data: $tiene_prospecto);
            }

            if (!$tiene_prospecto) {
                $r_alta_prospecto_ubicacion = (new _conversion_ubicacion())->inserta_inm_prospecto_ubicacion(
                    inm_ubicacion_id: $r_alta_bd->registro_id, modelo: $this);
                if (errores::$error) {
                    return $this->error->error(mensaje: 'Error al insertar cliente', data: $r_alta_prospecto_ubicacion);
                }

                $r_alta_rel = (new _conversion_ubicacion())->inserta_rel_ubicacion_prospecto_ubicacion(
                    inm_ubicacion_id: $r_alta_bd->registro_id,
                    inm_prospecto_ubicacion_id:  $r_alta_prospecto_ubicacion->registro_id, link: $this->link);
                if(errores::$error){
                    return $this->error->error(mensaje: 'Error al insertar inm_rel_prospecto_cliente_ins',
                        data: $r_alta_rel);
                }

            }
        }

        $filtro_status_ubicacion['inm_status_ubicacion.descripcion'] = 'ALTA';
        $r_status_ubicacion = (new inm_status_ubicacion(link: $this->link))->filtro_and(
            filtro: $filtro_status_ubicacion);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener status ubicacion', data: $r_status_ubicacion);
        }

        $modelo_inm_bitacora = new inm_bitacora_status_ubicacion(link: $this->link);
        $modelo_inm_bitacora->registro['inm_status_ubicacion_id'] = $r_status_ubicacion->registros[0]['inm_status_ubicacion_id'];
        $modelo_inm_bitacora->registro['inm_ubicacion_id'] = $r_alta_bd->registro_id;
        $modelo_inm_bitacora->registro['fecha_status'] =  date('Y-m-d\TH:i:s');
        $modelo_inm_bitacora->registro['observaciones'] =  'Status Inicial';
        $r_alta_status = $modelo_inm_bitacora->alta_bd();
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al registrar elemnto de bitacora ubicacion', data: $r_alta_status);
        }

        if(isset($this->registro['com_agente_id'])) {
            $modelo_inm_rel_prospecto = new inm_rel_agente_ubicacion(link: $this->link);
            $modelo_inm_rel_prospecto->registro['com_agente_id'] = $this->registro['com_agente_id'];
            $modelo_inm_rel_prospecto->registro['inm_ubicacion_id'] = $r_alta_bd->registro_id;
            $modelo_inm_rel_prospecto->registro['fecha_asignacion'] = date('Y-m-d');
            $r_alta_rel = $modelo_inm_rel_prospecto->alta_bd();
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al registrar elemento de relacion agente', data: $r_alta_rel);
            }
        }

        $regenera = $this->regenera_datas(inm_ubicacion_id: $r_alta_bd->registro_puro->id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al regenerar opinion de valor', data: $regenera);
        }

        return $r_alta_bd;
    }

    private function ajusta_conyuge(stdClass $datos, int $inm_ubicacion_id, PDO $link): array|stdClass
    {
        if(!$datos->existe) {
            $r_inm_rel_conyuge_ubicacion_bd = $this->inserta_conyuge(conyuge: $datos->row,
                inm_ubicacion_id: $inm_ubicacion_id,link: $link);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al insertar conyuge', data: $r_inm_rel_conyuge_ubicacion_bd);
            }
            $data = $r_inm_rel_conyuge_ubicacion_bd;
        }
        else{
            $r_modifica_conyuge = $this->modifica_conyuge(
                conyuge: $datos->row, inm_ubicacion_id: $inm_ubicacion_id,link: $link);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al modificar conyuge', data: $r_modifica_conyuge);
            }
            $data = $r_modifica_conyuge;
        }

        return $data;
    }

    private function ajusta_co_acreditado(stdClass $datos, int $inm_ubicacion_id, PDO $link): array|stdClass
    {
        if(!$datos->existe) {
            $r_inm_rel_co_acreditado_ubicacion_bd = $this->inserta_co_acreditado(co_acreditado: $datos->row,
                inm_ubicacion_id: $inm_ubicacion_id,link: $link);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al insertar co_acreditado', data: $r_inm_rel_co_acreditado_ubicacion_bd);
            }
            $data = $r_inm_rel_co_acreditado_ubicacion_bd;
        }
        else{
            $r_modifica_co_acreditado = $this->modifica_co_acreditado(
                co_acreditado: $datos->row, inm_ubicacion_id: $inm_ubicacion_id,link: $link);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al modificar co_acreditado', data: $r_modifica_co_acreditado);
            }
            $data = $r_modifica_co_acreditado;
        }

        return $data;
    }

    /**
     * Asigna un precio de venta a un registro de ubicacion
     * @param int $indice Indice de arreglo de ubicaciones
     * @param stdClass $inm_comprador Datos de comprador
     * @param array $inm_ubicacion datos de ubicacion
     * @param array $inm_ubicaciones Conjunto de ubicaciones
     * @return array
     * @version 2.123.0
     */
    private function asigna_precio_venta(int $indice, stdClass $inm_comprador, array $inm_ubicacion,
                                         array $inm_ubicaciones): array
    {

        $valida = $this->valida_ids_precio(inm_comprador: $inm_comprador, inm_ubicacion: $inm_ubicacion);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al al validar entrada de datos',data: $valida);
        }
        if($indice < 0){
            return $this->error->error(mensaje: 'Error indice debe ser mayor o igual a 0',data: $indice);
        }

        $inm_precio_precio_venta = $this->inm_precio_venta(inm_comprador: $inm_comprador,
            inm_ubicacion: $inm_ubicacion);

        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener inm_precio_precio_venta',
                data: $inm_precio_precio_venta);
        }
        $inm_ubicaciones[$indice]['inm_ubicacion_precio'] = round($inm_precio_precio_venta,2);
        return $inm_ubicaciones;
    }

    /**
     * Asigna los precios a un conjunto de ubicaciones
     * @param stdClass $inm_comprador Datos de comprador
     * @param stdClass $r_inm_ubicacion Resultado de ubicaciones
     * @return array
     * @version 2.123.0
     */
    private function asigna_precios(stdClass $inm_comprador,stdClass $r_inm_ubicacion): array
    {
        if(!isset($r_inm_ubicacion->registros)){
            return $this->error->error(mensaje: 'Error al r_inm_ubicacion->registros debe existir',
                data: $r_inm_ubicacion);
        }
        if(!is_array($r_inm_ubicacion->registros)){
            return $this->error->error(mensaje: 'Error al r_inm_ubicacion->registros debe ser un array',
                data: $r_inm_ubicacion);
        }

        $inm_ubicaciones = $r_inm_ubicacion->registros;

        foreach ($inm_ubicaciones as $indice=>$inm_ubicacion){
            if(!is_int($indice)){
                return $this->error->error(mensaje: 'Error indice debe ser un entero',data: $indice);
            }
            if(!is_array($inm_ubicacion)){
                return $this->error->error(mensaje: 'Error inm_ubicacion debe ser un array',data: $inm_ubicacion);
            }
            $valida = $this->valida_ids_precio(inm_comprador: $inm_comprador, inm_ubicacion: $inm_ubicacion);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al al validar entrada de datos',data: $valida);
            }
            if($indice < 0){
                return $this->error->error(mensaje: 'Error indice debe ser mayor o igual a 0',data: $indice);
            }
            $inm_ubicaciones = $this->asigna_precio_venta(indice: $indice,inm_comprador:  $inm_comprador,
                inm_ubicacion:  $inm_ubicacion,inm_ubicaciones:  $inm_ubicaciones);

            if(errores::$error){
                return $this->error->error(mensaje: 'Error al asignar precio de venta inm_ubicaciones',data: $inm_ubicaciones);
            }
        }
        return $inm_ubicaciones;
    }

    /**
     * Obtiene los datos necesarios para la integracion de precios
     * @param string $etapa Etapa a obtener
     * @param int $inm_comprador_id Identificador de comprador
     * @param bool $todas si todas obtiene todas las ubicaciones activas
     * @return array|stdClass
     * @version 2.125.0
     */
    private function data_ubicaciones(string $etapa, int $inm_comprador_id, bool $todas): array|stdClass
    {
        if($inm_comprador_id<=0){
            return $this->error->error(mensaje: 'Error inm_comprador_id debe ser mayor a 0',data: $inm_comprador_id);
        }
        $inm_comprador = (new inm_comprador(link: $this->link))->registro(registro_id: $inm_comprador_id,
            retorno_obj: true);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener comprador',data: $inm_comprador);
        }

        $r_inm_ubicacion = $this->r_inm_ubicacion(etapa: $etapa,todas:  $todas);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener ubicaciones', data: $r_inm_ubicacion);
        }
        $data = new stdClass();
        $data->inm_comprador = $inm_comprador;
        $data->r_inm_ubicacion = $r_inm_ubicacion;
        return $data;
    }

    final public function dato(bool $existe, string $key_data): array|stdClass
    {
        $key_data = trim($key_data);
        if($key_data === ''){
            return $this->error->error(mensaje: 'Error key_data esta vacio',data:  $key_data);
        }

        $row = $this->init_post(key_data: $key_data);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al inicializar row',data:  $row);
        }

        $tiene_dato = $this->tiene_dato(row: $row);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar si tiene dato tiene_dato',data:  $tiene_dato);
        }
        $datos = new stdClass();
        $datos->existe = $existe;
        $datos->row = $row;
        $datos->tiene_dato = $tiene_dato;
        return $datos;
    }

    final public function datos_conyuge(PDO $link, int $inm_ubicacion_id): array|stdClass{
        $existe_conyuge = false;
        if($inm_ubicacion_id > 0) {
            $existe_conyuge = (new inm_ubicacion(link: $link))->existe_conyuge(inm_prospecto_id: $inm_ubicacion_id);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al validar si existe conyuge', data: $existe_conyuge);
            }
        }

        $datos = $this->dato(existe: $existe_conyuge,key_data:  'conyuge');
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al inicializar datos',data:  $datos);
        }

        return $datos;
    }

    public function datos_co_acreditado(PDO $link, int $inm_ubicacion_id): array|stdClass{
        $existe_co_acreditado = false;
        if($inm_ubicacion_id > 0) {
            $existe_co_acreditado = (new inm_ubicacion(link: $link))->existe_co_acreditado(inm_prospecto_id: $inm_ubicacion_id);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al validar si existe co_acreditado', data: $existe_co_acreditado);
            }
        }

        $datos = $this->dato(existe: $existe_co_acreditado,key_data:  'co_acreditado');
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al inicializar datos',data:  $datos);
        }

        return $datos;
    }

    /**
     * Genera la descripcion de una ubicacion
     * @param string $key_entidad_base_id Key de entidad base = inm_ubicacion_id
     * @param string $key_entidad_id Key de entidad proceso No aplica aqui
     * @param array $registro Registro en proceso
     * @param stdClass $dp_calle_pertenece Datos de calle
     * @return string|array
     * @version 2.106.0
     */
    final protected function descripcion(string $key_entidad_base_id, string $key_entidad_id, array $registro,
                                         stdClass $dp_calle_pertenece = new stdClass()): string|array
    {
        $keys = array('dp_pais_descripcion','dp_estado_descripcion','dp_municipio_descripcion',
            'dp_colonia_descripcion','dp_cp_descripcion');
        $valida = $this->validacion->valida_existencia_keys(keys: $keys,registro:  $dp_calle_pertenece);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al valida dp_calle_pertenece',data:  $valida);
        }

        $keys = array('calle','manzana','lote','numero_exterior','numero_interior');

        foreach ($keys as $key){
            if(!isset($registro[$key])){
                $registro[$key] = '';
            }
        }
        $descripcion = $dp_calle_pertenece->dp_pais_descripcion;
        $descripcion .= ' '.$dp_calle_pertenece->dp_estado_descripcion;
        $descripcion .= ' '.$dp_calle_pertenece->dp_municipio_descripcion;
        $descripcion .= ' '.$dp_calle_pertenece->dp_colonia_descripcion;
        $descripcion .= ' '.$dp_calle_pertenece->dp_cp_descripcion;
        $descripcion .= ' '.$registro['calle'];
        $descripcion .= ' '.$registro['manzana'].' '.$registro['lote'];
        $descripcion .= ' '.$registro['numero_exterior'].' '.$registro['numero_interior'];
        return trim($descripcion);
    }


    /**
     * Elimina una ubicacion junto con sus dependencias inm_ubicacion_etapa,inm_costo,inm_opinion_valor,inm_precio,
     * inm_rel_ubi_comp
     * @param int $id Id de ubicacion a eliminar
     * @return array|stdClass
     * @version 2.106.0
     */
    public function elimina_bd(int $id): array|stdClass
    {
        if($id <= 0){
            return $this->error->error(mensaje: 'Error id es menor a 0',data:  $id);
        }
        $filtro['inm_ubicacion.id'] = $id;
        $del = (new inm_ubicacion_etapa(link: $this->link))->elimina_con_filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al eliminar inm_ubicacion_etapa',data:  $del);
        }
        $del = (new inm_costo(link: $this->link))->elimina_con_filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al eliminar inm_costo',data:  $del);
        }
        $del = (new inm_opinion_valor(link: $this->link))->elimina_con_filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al eliminar inm_opinion_valor',data:  $del);
        }
        $del = (new inm_precio(link: $this->link))->elimina_con_filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al eliminar inm_precio',data:  $del);
        }
        $del = (new inm_rel_ubi_comp(link: $this->link))->elimina_con_filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al eliminar inm_rel_ubi_comp',data:  $del);
        }

        $r_elimina_bd = parent::elimina_bd(id: $id); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al eliminar',data:  $r_elimina_bd);
        }


        return $r_elimina_bd;
    }

    final public function existe_conyuge(int $inm_prospecto_id): bool|array
    {
        if($inm_prospecto_id <=0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0',data:  $inm_prospecto_id);
        }
        $filtro = array();
        $filtro['inm_ubicacion.id'] = $inm_prospecto_id;

        $existe_conyuge = (new inm_rel_conyuge_ubicacion(link: $this->link))->existe(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar si existe conyuge',data:  $existe_conyuge);
        }
        return $existe_conyuge;
    }

    final public function existe_co_acreditado(int $inm_prospecto_id): bool|array
    {
        if($inm_prospecto_id <=0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0',data:  $inm_prospecto_id);
        }
        $filtro = array();
        $filtro['inm_ubicacion.id'] = $inm_prospecto_id;

        $existe_co_acreditado = (new inm_rel_co_acred_ubi(link: $this->link))->existe(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar si existe co_acreditado',data:  $existe_co_acreditado);
        }
        return $existe_co_acreditado;
    }

    public function genera_presupuesto(int $inm_ubicacion_id): array|stdClass
    {
        $filtro_comf = [
            'inm_conf_presupuesto_costo.status' => 'activo'
        ];

        $r_conf_presupuesto = (new inm_conf_presupuesto_costo(link: $this->link))
            ->filtro_and(
                filtro: $filtro_comf
            );

        if (errores::$error) {
            $this->error->error(
                mensaje: 'Error al obtener registro de configuraciones',
                data: $r_conf_presupuesto
            );
        }

        $concepto_ubi = [
            'SALDO INFONAVIT' => 'adeudo_hipoteca',
            'DEVOLUCION COMPRA' => 'monto_devolucion',
        ];

        $concepto_comp = [
            'DEVOLUCIÓN VENTA' => 'devolucion',
        ];

        $r_ubicacion = $this->registro(registro_id: $inm_ubicacion_id);
        if (errores::$error) {
            $this->error->error(
                mensaje: 'Error al obtener registro de ubicacion',
                data: $r_ubicacion
            );
        }

        $filtro_rel = [
            'inm_ubicacion.id' => $inm_ubicacion_id,
            'inm_rel_ubi_comp.status' => 'activo'
        ];

        $r_rel_ubi_comp = (new inm_rel_ubi_comp(link: $this->link))
            ->filtro_and(
                filtro: $filtro_rel
            );

        if (errores::$error) {
            $this->error->error(
                mensaje: 'Error al obtener relación de cliente',
                data: $r_rel_ubi_comp
            );
        }

        $altas = [];
        foreach ($r_conf_presupuesto->registros as $registro) {
            $filtro_presupuesto = [
                'inm_ubicacion.id' => $inm_ubicacion_id,
                'inm_concepto.id' => $registro['inm_concepto_id']
            ];

            $inm_presupuesto = (new inm_presupuesto_costo(link: $this->link))
                ->filtro_and(
                    filtro: $filtro_presupuesto
                );

            if (errores::$error) {
                $this->error->error(
                    mensaje: 'Error al validar si existe registro de presupuesto',
                    data: $inm_presupuesto
                );
            }

            foreach ($concepto_ubi as $concepto => $campo) {
                if ($registro['inm_concepto_descripcion'] === $concepto) {
                    $registro['inm_conf_presupuesto_costo_monto_presupuesto']
                        = $r_ubicacion['inm_ubicacion_' . $campo];
                }
            }

            if($r_rel_ubi_comp->n_registros > 0) {
                foreach ($concepto_comp as $concepto => $campo) {
                    if ($registro['inm_concepto_descripcion'] === $concepto) {
                        $registro['inm_conf_presupuesto_costo_monto_presupuesto']
                            = $r_rel_ubi_comp->registros[0]['inm_comprador_' . $campo];
                    }
                }
            }

            if($inm_presupuesto->n_registros <= 0) {
                $registro_presupuesto = array();
                $registro_presupuesto['inm_ubicacion_id'] = $inm_ubicacion_id;
                $registro_presupuesto['inm_concepto_id'] = $registro['inm_concepto_id'];
                $registro_presupuesto['monto_presupuesto'] = $registro['inm_conf_presupuesto_costo_monto_presupuesto'];

                $r_inm_presupuesto = (new inm_presupuesto_costo(link: $this->link))
                    ->alta_registro(
                        registro: $registro_presupuesto
                    );

                if (errores::$error) {
                    $this->error->error(
                        mensaje: 'Error al insertar registro de presupuesto',
                        data: $r_inm_presupuesto
                    );
                }

                $altas[] = $r_inm_presupuesto;
            }else{
                $registro_presupuesto = array();
                $registro_presupuesto['monto_presupuesto'] = $registro['inm_conf_presupuesto_costo_monto_presupuesto'];

                $r_inm_presupuesto = (new inm_presupuesto_costo(link: $this->link))
                    ->modifica_bd(
                        registro: $registro_presupuesto,
                        id: $inm_presupuesto->registros[0]['inm_presupuesto_costo_id']
                    );

                if (errores::$error) {
                    $this->error->error(
                        mensaje: 'Error al modificar registro de presupuesto',
                        data: $r_inm_presupuesto
                    );
                }
            }
        }

        return $altas;
    }

    /**
     * Obtiene el costo origen
     * @param int $inm_ubicacion_id Ubicacion id
     * @return array|float
     * @version 2.103.0
     */
    final public function get_costo(int $inm_ubicacion_id): float|array
    {
        if($inm_ubicacion_id<=0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0', data: $inm_ubicacion_id);
        }
        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;

        $campos['costo'] = 'inm_costo.monto';

        $r_inm_costo = (new inm_costo(link: $this->link))->suma(campos: $campos,filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener costo', data: $r_inm_costo);
        }

        return round($r_inm_costo['costo'],2);

    }

    final public function get_co_acreditados(int $inm_ubicacion_id): array
    {
        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id debe ser mayor a 0',data:  $inm_ubicacion_id);
        }
        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;
        $r_inm_rel_co_acredit = (new inm_rel_co_acred_ubi(link: $this->link))->filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener inm_rel_co_acredit',data:  $r_inm_rel_co_acredit);
        }
        $rels = $r_inm_rel_co_acredit->registros;
        $co_acreditados = array();
        foreach ($rels as $rel){
            $co_acreditado = (new inm_co_acreditado(link: $this->link))->registro(
                registro_id: $rel['inm_co_acreditado_id'],columnas_en_bruto: true);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al obtener co_acreditado',data:  $co_acreditado);
            }
            $co_acreditados[] = $co_acreditado;
        }
        return $co_acreditados;

    }

    private function inserta_conyuge(array $conyuge, int $inm_ubicacion_id, PDO $link): array|stdClass
    {
        $keys = array('nombre','apellido_paterno');
        $valida = $this->validacion->valida_existencia_keys(keys: $keys,registro:  $conyuge);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar conyuge',data:  $valida);
        }

        if(!isset($conyuge['dp_municipio_id']) || trim($conyuge['dp_municipio_id']) === ''){
            $filtro_tipo_prosp = array();
            $filtro_tipo_prosp['dp_municipio.predeterminado'] = 'activo';
            $r_municipio = (new dp_municipio(link: $this->link))->filtro_and(filtro:$filtro_tipo_prosp);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al maquetar row',data:  $r_municipio);
            }

            $conyuge['dp_municipio_id'] = $r_municipio->registros[0]['dp_municipio_id'];
        }

        if(!isset($conyuge['inm_nacionalidad_id']) || trim($conyuge['inm_nacionalidad_id']) === ''){
            $filtro_tipo_prosp = array();
            $filtro_tipo_prosp['inm_nacionalidad.predeterminado'] = 'activo';
            $r_nacionalidad = (new inm_nacionalidad(link: $this->link))->filtro_and(filtro:$filtro_tipo_prosp);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al maquetar row',data:  $r_nacionalidad);
            }

            $conyuge['inm_nacionalidad_id'] = $r_nacionalidad->registros[0]['inm_nacionalidad_id'];
        }

        if(!isset($conyuge['inm_ocupacion_id']) || trim($conyuge['inm_ocupacion_id']) === ''){
            $filtro_tipo_prosp = array();
            $filtro_tipo_prosp['inm_ocupacion.predeterminado'] = 'activo';
            $r_ocupacion = (new inm_ocupacion(link: $this->link))->filtro_and(filtro:$filtro_tipo_prosp);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al maquetar row',data:  $r_ocupacion);
            }

            $conyuge['inm_ocupacion_id'] = $r_ocupacion->registros[0]['inm_ocupacion_id'];
        }

        $keys = array('dp_municipio_id','inm_nacionalidad_id', 'inm_ocupacion_id');
        $valida = $this->validacion->valida_ids(keys: $keys,registro:  $conyuge);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar conyuge',data:  $valida);
        }
        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id debe ser mayor a 0',data:  $inm_ubicacion_id);
        }

        $alta_conyuge = (new inm_conyuge(link: $link))->alta_registro(registro: $conyuge);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al insertar conyuge', data: $alta_conyuge);
        }

        $inm_rel_conyuge_ubicacion_ins['inm_ubicacion_id'] = $inm_ubicacion_id;
        $inm_rel_conyuge_ubicacion_ins['inm_conyuge_id'] = $alta_conyuge->registro_id;

        $r_inm_rel_conyuge_ubicacion_bd = (new inm_rel_conyuge_ubicacion(link: $link))->alta_registro(
            registro: $inm_rel_conyuge_ubicacion_ins);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al insertar conyuge', data: $r_inm_rel_conyuge_ubicacion_bd);
        }

        $data = new stdClass();
        $data->alta_conyuge = $alta_conyuge;
        $data->inm_rel_conyuge_ubicacion_ins = $inm_rel_conyuge_ubicacion_ins;
        $data->r_inm_rel_conyuge_ubicacion_bd = $r_inm_rel_conyuge_ubicacion_bd;

        return $data;
    }   
    
    private function inserta_co_acreditado(array $co_acreditado, int $inm_ubicacion_id, PDO $link): array|stdClass
    {
        $keys = array('nombre','apellido_paterno');
        $valida = $this->validacion->valida_existencia_keys(keys: $keys,registro:  $co_acreditado);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar co_acreditado',data:  $valida);
        }

        /*if(!isset($co_acreditado['dp_municipio_id']) || trim($co_acreditado['dp_municipio_id']) === ''){
            $filtro_tipo_prosp = array();
            $filtro_tipo_prosp['dp_municipio.predeterminado'] = 'activo';
            $r_municipio = (new dp_municipio(link: $this->link))->filtro_and(filtro:$filtro_tipo_prosp);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al maquetar row',data:  $r_municipio);
            }

            $co_acreditado['dp_municipio_id'] = $r_municipio->registros[0]['dp_municipio_id'];
        }

        $keys = array('dp_municipio_id','inm_nacionalidad_id', 'inm_ocupacion_id');
        $valida = $this->validacion->valida_ids(keys: $keys,registro:  $co_acreditado);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar co_acreditado',data:  $valida);
        }*/

        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id debe ser mayor a 0',data:  $inm_ubicacion_id);
        }

        $alta_co_acreditado = (new inm_co_acreditado(link: $link))->alta_registro(registro: $co_acreditado);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al insertar co_acreditado', data: $alta_co_acreditado);
        }

        $inm_rel_co_acred_ubi_ins['inm_ubicacion_id'] = $inm_ubicacion_id;
        $inm_rel_co_acred_ubi_ins['inm_co_acreditado_id'] = $alta_co_acreditado->registro_id;

        $r_inm_rel_co_acred_ubi_bd = (new inm_rel_co_acred_ubi(link: $link))->alta_registro(
            registro: $inm_rel_co_acred_ubi_ins);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al insertar co_acreditado', data: $r_inm_rel_co_acred_ubi_bd);
        }

        $data = new stdClass();
        $data->alta_co_acreditado = $alta_co_acreditado;
        $data->inm_rel_co_acred_ubi_ins = $inm_rel_co_acred_ubi_ins;
        $data->r_inm_rel_co_acred_ubi_bd = $r_inm_rel_co_acred_ubi_bd;

        return $data;
    }

    private function init_post(string $key_data): array
    {
        $key_data = trim($key_data);
        if($key_data === ''){
            return $this->error->error(mensaje: 'Error key_data esta vacio',data:  $key_data);
        }
        $data = array();
        if(isset($_POST[$key_data])){
            $data = $_POST[$key_data];
            if(is_string($data)){
                return $this->error->error(mensaje: 'Error POST '.$key_data.' debe ser un array',data:  $data);
            }
            unset($_POST[$key_data]);
        }
        return $data;
    }


    /**
     * Inicializa un registro para su alta
     * @param string $key_entidad_base_id Entidad base inm_ubicacion
     * @param string $key_entidad_id Entidad de avance
     * @param array $registro Registro en proceso
     * @return array
     * @version 2.107.0
     */
    final public function init_row(string $key_entidad_base_id,string $key_entidad_id, array $registro):array{

        $valida = $this->valida_row(registro: $registro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al valida $registro',data:  $valida);
        }

        if(!isset($registro['manzana'])){
            $registro['manzana'] = '';
        }
        if(!isset($registro['lote'])){
            $registro['lote'] = '';
        }


        $dp_colonia_postal = (new dp_colonia_postal(link: $this->link))->registro(
            registro_id: $registro['dp_colonia_postal_id'],retorno_obj: true);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener dp_colonia_postal',data:  $dp_colonia_postal);
        }


        if(!isset($registro['descripcion'])){

            $registro = $this->integra_descripcion(dp_colonia_postal: $dp_colonia_postal,registro:  $registro);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al integrar descripcion',data:  $registro);
            }

        }
        return $registro;
    }

    final public function inm_conyuge(bool $columnas_en_bruto, int $inm_ubicacion_id, PDO $link,
                                      bool $retorno_obj): array|stdClass
    {
        if($inm_ubicacion_id<=0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id debe ser mayor a 0', data:  $inm_ubicacion_id);
        }
        $filtro = array();
        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;
        $r_inm_rel_conyuge_ubicacion = (new inm_rel_conyuge_ubicacion(link: $link))->filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener conyuge relacion',
                data:  $r_inm_rel_conyuge_ubicacion);
        }
        if($r_inm_rel_conyuge_ubicacion->n_registros === 0){
            return $this->error->error(mensaje: 'Error no existe relacion',data:  $r_inm_rel_conyuge_ubicacion);
        }
        if($r_inm_rel_conyuge_ubicacion->n_registros > 1){
            return $this->error->error(mensaje: 'Error de integridad',data:  $r_inm_rel_conyuge_ubicacion);
        }

        $inm_rel_conyuge_ubicacion = $r_inm_rel_conyuge_ubicacion->registros[0];

        $inm_conyuge = (new inm_conyuge(link: $link))->registro(
            registro_id: $inm_rel_conyuge_ubicacion['inm_conyuge_id'],columnas_en_bruto: $columnas_en_bruto,
            retorno_obj: $retorno_obj);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener conyuge',data:  $inm_conyuge);
        }

        return $inm_conyuge;
    }
    
    final public function inm_co_acreditado(bool $columnas_en_bruto, int $inm_ubicacion_id, PDO $link,
                                      bool $retorno_obj): array|stdClass
    {
        if($inm_ubicacion_id<=0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id debe ser mayor a 0', data:  $inm_ubicacion_id);
        }
        $filtro = array();
        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;
        $r_inm_rel_co_acred_ubi = (new inm_rel_co_acred_ubi(link: $link))->filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener co_acreditado relacion',
                data:  $r_inm_rel_co_acred_ubi);
        }
        if($r_inm_rel_co_acred_ubi->n_registros === 0){
            return $this->error->error(mensaje: 'Error no existe relacion',data:  $r_inm_rel_co_acred_ubi);
        }
        if($r_inm_rel_co_acred_ubi->n_registros > 1){
            return $this->error->error(mensaje: 'Error de integridad',data:  $r_inm_rel_co_acred_ubi);
        }

        $inm_rel_co_acred_ubi = $r_inm_rel_co_acred_ubi->registros[0];

        $inm_co_acreditado = (new inm_co_acreditado(link: $link))->registro(
            registro_id: $inm_rel_co_acred_ubi['inm_co_acreditado_id'],columnas_en_bruto: $columnas_en_bruto,
            retorno_obj: $retorno_obj);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener co_acreditado',data:  $inm_co_acreditado);
        }

        return $inm_co_acreditado;
    }

    /**
     * Obtiene el precio de venta de una ubicacion
     * @param stdClass $inm_comprador Comprador
     * @param array $inm_ubicacion Ubicacion
     * @return array|float|int
     * @version 2.118.0
     */
    private function inm_precio_venta(stdClass $inm_comprador, array $inm_ubicacion): float|array|int
    {
        $valida = $this->valida_ids_precio(inm_comprador: $inm_comprador, inm_ubicacion: $inm_ubicacion);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al al validar inm_comprador',data: $valida);
        }

        $inm_precio = (new inm_precio(link: $this->link))->precio(fecha: date('Y-m-d'),
            inm_ubicacion_id:  $inm_ubicacion['inm_ubicacion_id'],
            inm_institucion_hipotecaria_id:  $inm_comprador->inm_institucion_hipotecaria_id,valida_existe: false);

        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener inm_precio',data: $inm_precio);
        }

        $inm_precio_precio_venta = 0.0;

        if(isset($inm_precio->inm_precio_precio_venta)){
            $inm_precio_precio_venta = round($inm_precio->inm_precio_precio_venta,2);
        }
        return $inm_precio_precio_venta;
    }

    /**
     * Integra una descripcion al dar de alta registro
     * @param stdClass $dp_colonia_postal Registro de domicilio
     * @param array $registro registro en proceso
     * @return array
     * @version 2.106.0
     */
    private function integra_descripcion(stdClass $dp_colonia_postal, array $registro): array
    {
        $keys = array('dp_pais_descripcion','dp_estado_descripcion','dp_municipio_descripcion',
            'dp_colonia_descripcion','dp_cp_descripcion');
        $valida = $this->validacion->valida_existencia_keys(keys: $keys,registro:  $dp_colonia_postal);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al valida dp_calle_pertenece',data:  $valida);
        }

        if(!isset($registro['numero_interior'])){
            $registro['numero_interior'] = '';
        }

        $descripcion = $this->descripcion(key_entidad_base_id: $this->key_id, key_entidad_id: '',
            registro: $registro, dp_calle_pertenece: $dp_colonia_postal);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener descripcion',data:  $descripcion);
        }


        $registro['descripcion'] = $descripcion;
        return $registro;
    }

    /**
     * Modifica un registro de tipo ubicacion
     * @param array $registro Registro en proceso de modificacion
     * @param int $id Ide de ubicacion
     * @param bool $reactiva Si reactiva valida elementos de etapa
     * @param array $keys_integra_ds Keys para integracion de una descripcion select
     * @return array|stdClass
     * @version 2.108.0
     */
    public function modifica_bd(array $registro, int $id, bool $reactiva = false,
                                array $keys_integra_ds = array('codigo', 'descripcion')): array|stdClass
    {
        if($id<=0){
            return $this->error->error(mensaje: 'Error id debe ser mayor a 0',data: $registro);
        }

        if(isset($registro['fecha_otorgamiento_credito']) && $registro['fecha_otorgamiento_credito'] === '0000-00-00'){
            unset($registro['fecha_otorgamiento_credito']);
        }

        $r_modifica_bd =  parent::modifica_bd(registro: $registro,id:  $id,
            reactiva:  $reactiva,keys_integra_ds:  $keys_integra_ds); // TODO: Change the autogenerated stub
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al modificar inm_ubicacion', data: $r_modifica_bd);
        }

        if(isset($registro['com_agente_id'])) {
            $modelo_inm_rel_prospecto = new inm_rel_agente_ubicacion(link: $this->link);

            $filtro_rel_prosp['com_agente.id'] = $registro['com_agente_id'];
            $existe = $modelo_inm_rel_prospecto->existe(filtro: $filtro_rel_prosp);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al registrar agente', data: $existe);
            }

            if(!$existe) {
                $modelo_inm_rel_prospecto->registro['com_agente_id'] = $registro['com_agente_id'];
                $modelo_inm_rel_prospecto->registro['inm_ubicacion_id'] = $id;
                $modelo_inm_rel_prospecto->registro['fecha_asignacion'] = date('Y-m-d');
                $r_alta_rel = $modelo_inm_rel_prospecto->alta_bd();
                if (errores::$error) {
                    return $this->error->error(mensaje: 'Error al registrar elemento de relacion agente', data: $r_alta_rel);
                }
            }
        }

        $regenera = $this->regenera_datas(inm_ubicacion_id: $r_modifica_bd->registro_actualizado->inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al regenerar opinion de valor', data: $regenera);
        }

        return $r_modifica_bd;
    }

    private function modifica_conyuge(array $conyuge, int $inm_ubicacion_id, PDO $link): array|stdClass
    {
        if($inm_ubicacion_id<=0){
            return $this->error->error(mensaje: 'Error inm__id debe ser mayor a 0', data:  $inm_ubicacion_id);
        }
        $inm_conyuge_previo = $this->inm_conyuge(columnas_en_bruto: true, inm_ubicacion_id: $inm_ubicacion_id,
            link: $link, retorno_obj: true);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener conyuge', data: $inm_conyuge_previo);
        }

        $inm_conyuge_id = $inm_conyuge_previo->id;

        $r_modifica_conyuge = (new inm_conyuge(link: $link))->modifica_bd(registro: $conyuge,id: $inm_conyuge_id);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al modificar conyuge', data: $r_modifica_conyuge);
        }

        $data = new stdClass();
        $data->inm_conyuge_previo = $inm_conyuge_previo;
        $data->r_modifica_conyuge = $r_modifica_conyuge;

        return $data;
    }
    
    private function modifica_co_acreditado(array $co_acreditado, int $inm_ubicacion_id, PDO $link): array|stdClass
    {
        if($inm_ubicacion_id<=0){
            return $this->error->error(mensaje: 'Error inm__id debe ser mayor a 0', data:  $inm_ubicacion_id);
        }
        $inm_co_acreditado_previo = $this->inm_co_acreditado(columnas_en_bruto: true, inm_ubicacion_id: $inm_ubicacion_id,
            link: $link, retorno_obj: true);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener co_acreditado', data: $inm_co_acreditado_previo);
        }

        $inm_co_acreditado_id = $inm_co_acreditado_previo->id;

        $r_modifica_co_acreditado = (new inm_co_acreditado(link: $link))->modifica_bd(registro: $co_acreditado,id: $inm_co_acreditado_id);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al modificar co_acreditado', data: $r_modifica_co_acreditado);
        }

        $data = new stdClass();
        $data->inm_co_acreditado_previo = $inm_co_acreditado_previo;
        $data->r_modifica_co_acreditado = $r_modifica_co_acreditado;

        return $data;
    }

    /**
     * Obtiene el monto de opiniones promedio
     * @param int $inm_ubicacion_id Ubicacion id
     * @return array|float
     * @version 2.97.0
     */
    final public function monto_opinion_promedio(int $inm_ubicacion_id): float|array
    {
        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0',data: $inm_ubicacion_id);
        }

        $n_opiniones = $this->n_opiniones_valor(inm_ubicacion_id: $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener n_opiniones',data: $n_opiniones);
        }

        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;

        $campos['total_montos'] = 'inm_opinion_valor.monto_resultado';
        $r_inm_opinion_valor = (new inm_opinion_valor(link: $this->link))->suma(campos: $campos,filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener montos',data: $r_inm_opinion_valor);
        }

        $total_montos = 0;
        if($n_opiniones > 0){
            $total_montos = round($r_inm_opinion_valor['total_montos'],2) / $n_opiniones;
        }

        return round($total_montos ,2);
    }

    /**
     * Obtiene el numero de opiniones de valor generadas en una ubicacion
     * @param int $inm_ubicacion_id Ubicacion Id
     * @return array|int
     * @version 2.96.0
     */
    private function n_opiniones_valor(int $inm_ubicacion_id): int|array
    {
        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0',data: $inm_ubicacion_id);
        }

        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;
        $n_opiniones = (new inm_opinion_valor(link: $this->link))->cuenta(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener n_opiniones',data: $n_opiniones);
        }
        return $n_opiniones;
    }

    /**
     * Obtiene las opiniones de valor de una ubicacion
     * @param int $inm_ubicacion_id Identificador de ubicacion
     * @return array
     * @version 2.109.0
     */
    final public function opiniones_valor(int $inm_ubicacion_id): array
    {
        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0',data: $inm_ubicacion_id);
        }
        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;
        $r_inm_opinion_valor = (new inm_opinion_valor(link: $this->link))->filtro_and(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener opiniones',data: $r_inm_opinion_valor);
        }
        return $r_inm_opinion_valor->registros;
    }

    /**
     * Obtiene los datos de las ubicaciones
     * @param string $etapa Filtra por la etapa
     * @param bool $todas Integra todas las activas
     * @return array|stdClass
     * @version 2.124.0
     */
    private function r_inm_ubicacion(string $etapa, bool $todas): array|stdClass
    {


        if(!$todas) {
            $etapa = trim($etapa);
            if($etapa === ''){
                return $this->error->error(mensaje: 'Error etapa esta vacia', data: $etapa);
            }
            $filtro['inm_ubicacion.etapa'] = $etapa;
            $r_inm_ubicacion = $this->filtro_and(filtro: $filtro);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al obtener ubicaciones', data: $r_inm_ubicacion);
            }
        }
        else{
            $r_inm_ubicacion_data = $this->registros_activos();
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al obtener ubicaciones', data: $r_inm_ubicacion_data);
            }

            $r_inm_ubicacion = new stdClass();
            $r_inm_ubicacion->registros = $r_inm_ubicacion_data;
        }
        return $r_inm_ubicacion;
    }

    /**
     * Regenera el costo de una ubicacion
     * @param int $inm_ubicacion_id Ubicacion en proceso
     * @return array|stdClass
     * @version 2.103.0
     */
    private function regenera_costo(int $inm_ubicacion_id): array|stdClass
    {
        if($inm_ubicacion_id<=0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0', data: $inm_ubicacion_id);
        }

        $costo = $this->get_costo(inm_ubicacion_id: $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener costo',data: $costo);
        }
        $inm_ubicacion_upd['costo'] = $costo;

        $upd = parent::modifica_bd(registro: $inm_ubicacion_upd,id:  $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al actualizar n_opiniones',data: $upd);
        }
        return $upd;

    }

    /**
     * Regenera los datos de opiniones de valor
     * @param int $inm_ubicacion_id Ubicacion id
     * @return array|stdClass
     * @version 2.102.0
     */
    private function regenera_data_opinion(int $inm_ubicacion_id): array|stdClass
    {
        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0',data: $inm_ubicacion_id);
        }

        $n_opiniones = $this->n_opiniones_valor(inm_ubicacion_id: $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener n_opiniones',data: $n_opiniones);
        }
        $inm_ubicacion_upd['n_opiniones_valor'] = $n_opiniones;
        $promedio = $this->monto_opinion_promedio(inm_ubicacion_id: $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener promedio',data: $promedio);
        }
        $inm_ubicacion_upd['monto_opinion_promedio'] = $promedio;

        $upd = parent::modifica_bd(registro: $inm_ubicacion_upd,id:  $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al actualizar n_opiniones',data: $upd);
        }
        return $upd;

    }

    /**
     * Regenera el costo y los valor promedio de opinion
     * @param int $inm_ubicacion_id Ubicacion en proceso
     * @return array|stdClass
     * @version 2.104.0
     */
    final public function regenera_datas(int $inm_ubicacion_id): array|stdClass
    {

        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id es menor a 0',data: $inm_ubicacion_id);
        }

        $regenera_op = $this->regenera_data_opinion(inm_ubicacion_id: $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al regenerar opinion de valor', data: $regenera_op);
        }
        /*$regenera_costo = $this->regenera_costo(inm_ubicacion_id: $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al regenerar costo', data: $regenera_costo);
        }*/
        $data = new stdClass();
        $data->regenera_op = $regenera_op;
        //$data->regenera_costo = $regenera_costo;
        return $data;

    }

    public function status_ubicacion(int $inm_ubicacion_id,
                                               array $order = array('inm_bitacora_status_ubicacion.fecha_status'=>'DESC')){
        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;
        $r_inm_bitacora_ubicacion = (new inm_bitacora_status_ubicacion(link: $this->link))->filtro_and(filtro: $filtro,order: $order);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener etapas', data: $r_inm_bitacora_ubicacion);
        }

        return $r_inm_bitacora_ubicacion->registros;
    }


    public function transacciona_conyuge(int $inm_ubicacion_id, PDO $link){
        $datos = $this->datos_conyuge(link: $link,inm_ubicacion_id: $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener dato conyuge',data:  $datos);
        }

        if($datos->tiene_dato){
            $result_conyuge = $this->ajusta_conyuge(datos: $datos,inm_ubicacion_id: $inm_ubicacion_id,link: $link);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al insertar conyuge', data: $result_conyuge);
            }
            $datos->result_conyuge = $result_conyuge;
        }
        return $datos;
    }

    public function transacciona_co_acreditado(int $inm_ubicacion_id, PDO $link){
        $datos = $this->datos_co_acreditado(link: $link,inm_ubicacion_id: $inm_ubicacion_id);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener dato co_acreditado',data:  $datos);
        }

        if($datos->tiene_dato){
            $result_co_acreditado = $this->ajusta_co_acreditado(datos: $datos,inm_ubicacion_id: $inm_ubicacion_id,link: $link);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al insertar co_acreditado', data: $result_co_acreditado);
            }
            $datos->result_co_acreditado = $result_co_acreditado;
        }
        return $datos;
    }

    private function tiene_dato(array $row): bool
    {
        $tiene_dato = false;
        foreach ($row as $key => $value){
            if($key === 'genero'){
                $value = '';
            }
            if($value === null){
                $value = '';
            }
            $value = trim($value);
            if($value!==''){
                $tiene_dato = true;
                break;
            }
        }
        return $tiene_dato;
    }

    final public function tiene_prospecto_ubicacion(int $inm_ubicacion_id){
        $filtro['inm_ubicacion.id'] = $inm_ubicacion_id;
        $existe = (new inm_rel_ubicacion_prospecto_ubicacion(link: $this->link))->existe(filtro: $filtro);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al validar si existe prospecto',data:  $existe);
        }

        return $existe;
    }

    /**
     * Obtiene las ubicaciones con precio
     * @param string $etapa Etapa de filtro
     * @param int $inm_comprador_id Comprador para obtener precio
     * @param bool $todas Si todas obtiene todas las ubicaciones
     * @return array
     * @version 2.126.0
     */
    final public function ubicaciones_con_precio(string $etapa, int $inm_comprador_id, bool $todas = false): array
    {
        if($inm_comprador_id<=0){
            return $this->error->error(mensaje: 'Error inm_comprador_id debe ser mayor a 0',data: $inm_comprador_id);
        }

        $data = $this->data_ubicaciones(etapa: $etapa,inm_comprador_id:  $inm_comprador_id,todas:  $todas);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener data de ubicaciones', data: $data);
        }
        $inm_ubicaciones = $this->asigna_precios(inm_comprador: $data->inm_comprador,
            r_inm_ubicacion:  $data->r_inm_ubicacion);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al asignar precio de venta inm_ubicaciones',data: $inm_ubicaciones);
        }

        return $inm_ubicaciones;

    }

    /**
     * Recomienda ubicaciones por cercania de ganancia esperada.
     *
     * Regla de ganancia: precalificacion - estimacion_avaluo.
     * - Filtra ubicaciones activas en etapa FIRMADAS o FIRMADAS POR APROBAR.
     * - Si la ganancia supera el objetivo, prioriza mayor ganancia a menor.
     * - Si no supera el objetivo, ordena por cercania absoluta al objetivo.
     *
     * @param int $inm_comprador_id Comprador actual
     * @param float $ganancia_esperada Monto esperado de ganancia (ej. 120000)
     * @param array $etapas Etapas validas de ubicacion
     * @return array
     */
    final public function mejores_ubicaciones_por_ganancia(
        int $inm_comprador_id,
        float $ganancia_esperada,
        array $etapas = array('6','7')
    ): array {
        if($inm_comprador_id <= 0){
            return $this->error->error(mensaje: 'Error inm_comprador_id debe ser mayor a 0', data: $inm_comprador_id);
        }
        if($ganancia_esperada < 0){
            return $this->error->error(mensaje: 'Error ganancia_esperada debe ser mayor o igual a 0', data: $ganancia_esperada);
        }
        if(count($etapas) === 0){
            return $this->error->error(mensaje: 'Error etapas no puede estar vacio', data: $etapas);
        }

        $inm_comprador = (new inm_comprador(link: $this->link))->registro(
            registro_id: $inm_comprador_id, retorno_obj: true
        );
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener comprador', data: $inm_comprador);
        }

        $monto_precalificacion = $this->monto_numerico_campos(
            registro: $inm_comprador,
            campos: array('monto_credito_solicitado_dh', 'inm_comprador_monto_credito_solicitado_dh')
        );
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener monto de precalificacion', data: $monto_precalificacion);
        }

        $filtro = array('inm_ubicacion.status' => 'activo');
        /*$in = array('llave' => 'inm_status_ubicacion.id', 'values' => $etapas);*/
        $order = array('inm_ubicacion.id' => 'DESC');
        $r_inm_ubicacion = $this->filtro_and(filtro: $filtro/*, in: $in*/ , order: $order);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener ubicaciones por etapa', data: $r_inm_ubicacion);
        }

        // Excluye ubicaciones ya relacionadas con un cliente activo.
        $ids_ubicacion = array();
        foreach ($r_inm_ubicacion->registros as $ubicacion){
            if(isset($ubicacion['inm_ubicacion_id']) && (int)$ubicacion['inm_ubicacion_id'] > 0){
                $ids_ubicacion[] = (int)$ubicacion['inm_ubicacion_id'];
            }
        }

        $ubicaciones_asignadas = array();
        if(count($ids_ubicacion) > 0){
            $filtro_rel = array('inm_rel_ubi_comp.status' => 'activo');
            $in_rel = array('llave' => 'inm_ubicacion.id', 'values' => $ids_ubicacion);
            $r_rel = (new inm_rel_ubi_comp(link: $this->link))->filtro_and(filtro: $filtro_rel, in: $in_rel);
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al obtener ubicaciones ya asignadas', data: $r_rel);
            }

            foreach ($r_rel->registros as $rel){
                if(isset($rel['inm_ubicacion_id']) && (int)$rel['inm_ubicacion_id'] > 0){
                    $ubicaciones_asignadas[(int)$rel['inm_ubicacion_id']] = true;
                }
            }
        }

        $resultado = array();
        foreach ($r_inm_ubicacion->registros as $ubicacion){
            $inm_ubicacion_id = (int)($ubicacion['inm_ubicacion_id'] ?? 0);
            if($inm_ubicacion_id <= 0){
                continue;
            }
            if(isset($ubicaciones_asignadas[$inm_ubicacion_id])){
                continue;
            }

            $estimacion_avaluo = $this->monto_numerico_campos(
                registro: $ubicacion,
                campos: array('estimacion_avaluo', 'inm_ubicacion_estimacion_avaluo')
            );
            if(errores::$error){
                return $this->error->error(mensaje: 'Error al obtener estimacion_avaluo de ubicacion', data: $estimacion_avaluo);
            }

            $ganancia = round($monto_precalificacion - $estimacion_avaluo, 2);
            $diferencia_objetivo = round(abs($ganancia_esperada - $ganancia), 2);

            $ubicacion['monto_precalificacion'] = round($monto_precalificacion, 2);
            $ubicacion['estimacion_avaluo'] = round($estimacion_avaluo, 2);
            $ubicacion['ganancia_calculada'] = $ganancia;
            $ubicacion['diferencia_objetivo_ganancia'] = $diferencia_objetivo;
            $ubicacion['supera_ganancia_objetivo'] = $ganancia > $ganancia_esperada;

            $resultado[] = $ubicacion;
        }

        usort($resultado, function(array $a, array $b) use ($ganancia_esperada) {
            $a_supera = (bool)$a['supera_ganancia_objetivo'];
            $b_supera = (bool)$b['supera_ganancia_objetivo'];

            if($a_supera && $b_supera){
                return $b['ganancia_calculada'] <=> $a['ganancia_calculada'];
            }

            if($a_supera !== $b_supera){
                return $a_supera ? -1 : 1;
            }

            $cmp = $a['diferencia_objetivo_ganancia'] <=> $b['diferencia_objetivo_ganancia'];
            if($cmp !== 0){
                return $cmp;
            }

            $a_dist = abs($a['ganancia_calculada'] - $ganancia_esperada);
            $b_dist = abs($b['ganancia_calculada'] - $ganancia_esperada);
            return $a_dist <=> $b_dist;
        });

        return array_values($resultado);
    }

    /**
     * Obtiene un valor numerico desde distintos posibles nombres de campo.
     *
     * @param array|stdClass $registro Registro origen
     * @param array $campos Campos candidatos
     * @return float|array
     */
    private function monto_numerico_campos(array|stdClass $registro, array $campos): float|array
    {
        if(count($campos) === 0){
            return $this->error->error(mensaje: 'Error campos no puede estar vacio', data: $campos);
        }

        foreach ($campos as $campo){
            if(is_array($registro) && isset($registro[$campo]) && is_numeric($registro[$campo])){
                return (float)$registro[$campo];
            }
            if($registro instanceof stdClass && isset($registro->$campo) && is_numeric($registro->$campo)){
                return (float)$registro->$campo;
            }
        }

        return $this->error->error(mensaje: 'Error no fue posible obtener monto numerico de los campos enviados', data: array(
            'campos' => $campos,
            'registro' => $registro
        ));
    }

    /**
     * Valida que la entrada de consulta de precios sea valida
     * @param array|stdClass $inm_comprador Datos de comprador
     * @param array|stdClass $inm_ubicacion Datos de ubicacion
     * @return array|true
     * @version 2.120.0
     */
    private function valida_ids_precio(array|stdClass $inm_comprador, array|stdClass $inm_ubicacion): bool|array
    {
        $keys = array('inm_ubicacion_id');
        $valida = $this->validacion->valida_ids(keys: $keys,registro:  $inm_ubicacion);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al al validar ubicacion',data: $valida);
        }

        $keys = array('inm_institucion_hipotecaria_id');
        $valida = $this->validacion->valida_ids(keys: $keys,registro:  $inm_comprador);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al al validar inm_comprador',data: $valida);
        }
        return true;
    }


    /*public function anexo_a(int $inm_ubicacion_id, PDO $link): array|stdClass{
    {
        if($inm_ubicacion_id <= 0){
            return $this->error->error(mensaje: 'Error inm_ubicacion_id debe ser mayor a 0',data:  $inm_ubicacion_id);
        }

        $r_inm_ubicacion = $this->registro(registro_id: $inm_ubicacion_id, retorno_obj: true);
        if(errores::$error){
            return $this->error->error(mensaje: 'Error al obtener ubicacion',data:  $r_inm_ubicacion);
        }

        $data = new stdClass();
        $data->r_inm_ubicacion = $r_inm_ubicacion;

        return $data;

    }*/


    /**
     * Genera un documento Word a partir de una plantilla y opcionalmente lo descarga o guarda en disco.
     *
     * @param int    $inm_ubicacion_id ID del registro de ubicación
     * @param array  $keys             Claves de campos a sustituir en la plantilla
     * @param string $nombre_archivo   Nombre del archivo resultante
     * @param array  $reg_ubicacion    Datos del registro de ubicación
     * @param string $ruta_plantilla   Ruta absoluta de la plantilla .docx
     * @param string $ruta_salida      Ruta absoluta donde se guardará el archivo generado
     * @param bool   $solo_generar     Si es true, solo genera y guarda el archivo; devuelve la ruta. Si es false (por
     *                                 defecto), descarga el archivo al cliente y termina la ejecución.
     * @return array|stdClass|string   Error, o la ruta del archivo generado (cuando $solo_generar = true)
     */
    public function descarga_contrato(int $inm_ubicacion_id, array $keys, string $nombre_archivo, array $reg_ubicacion,
                                      string $ruta_plantilla, string $ruta_salida,
                                      bool $solo_generar = false): array|stdClass|string
    {
        if((int)$inm_ubicacion_id <= 0) {
            return $this->error->error(mensaje: 'Error registro_id es requerido para generar el documento Word',
                data: $inm_ubicacion_id);
        }

        $registro = (new inm_ubicacion(link: $this->link))->registro(registro_id: $inm_ubicacion_id);
        if(errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener el registro de inm_ubicacion', data: $registro);
        }

        if(!file_exists($ruta_plantilla)) {
            return $this->error->error(mensaje: 'Error no existe la plantilla Word en: ' . $ruta_plantilla,
                data: $ruta_plantilla);
        }

        try {
            $template = new TemplateProcessor($ruta_plantilla);
        } catch (\Throwable $e) {
            return $this->error->error(mensaje: 'Error al cargar la plantilla Word', data: $e->getMessage());
        }

        foreach ($keys AS $key){
            $value = trim((string)($reg_ubicacion[$key] ?? ''));

            if($key === 'inm_ubicacion_ubicacion_completa'){
                $value = ucwords(strtolower($value));
            }

            $template->setValue($key, $value);
        }

        try {
            $template->saveAs($ruta_salida);
        } catch (\Throwable $e) {
            return $this->error->error(mensaje: 'Error al guardar el documento Word generado', data: $e->getMessage());
        }

        if(!file_exists($ruta_salida)) {
            return $this->error->error(
                mensaje: 'Error el archivo Word generado no existe en: ' . $ruta_salida, data: $ruta_salida);
        }

        // Modo "solo generar": devolver la ruta sin descargar (para empaquetar en ZIP)
        if($solo_generar) {
            return $ruta_salida;
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header('Content-Disposition: attachment; filename="' . $nombre_archivo . '"');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($ruta_salida));
        ob_clean();
        flush();
        readfile($ruta_salida);
        @unlink($ruta_salida);
        exit;
    }
}
