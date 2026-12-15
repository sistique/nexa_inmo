<?php
namespace gamboamartin\inmuebles\instalacion;
use gamboamartin\administrador\instalacion\_adm;
use gamboamartin\administrador\models\_instalacion;
use gamboamartin\direccion_postal\models\dp_calle_pertenece;
use gamboamartin\errores\errores;
use gamboamartin\inmuebles\models\_base_comprador;
use gamboamartin\inmuebles\models\inm_comprador;
use PDO;
use stdClass;

class instalacion
{



    private function _add_inm_comprador(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_comprador');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $campos_new = array('descuento_pension_alimenticia_dh','descuento_pension_alimenticia_fc',
            'monto_credito_solicitado_dh','monto_ahorro_voluntario','monto_final','sub_cuenta','descuento','puntos');

        $columnas = $init->campos_double(campos: $columnas,campos_new:  $campos_new);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar campo double', data:  $columnas);
        }


        $columnas->es_segundo_credito = new stdClass();
        $columnas->es_segundo_credito->default = 'NO';

        $columnas->nss = new stdClass();
        $columnas->curp = new stdClass();
        $columnas->nombre = new stdClass();
        $columnas->apellido_paterno = new stdClass();
        $columnas->apellido_materno = new stdClass();

        $columnas->con_discapacidad = new stdClass();
        $columnas->con_discapacidad->default = 'NO';

        $columnas->nombre_empresa_patron = new stdClass();
        $columnas->nrp_nep = new stdClass();
        $columnas->lada_nep = new stdClass();
        $columnas->numero_nep = new stdClass();
        $columnas->extension_nep = new stdClass();
        $columnas->lada_com = new stdClass();
        $columnas->numero_com = new stdClass();
        $columnas->cel_com = new stdClass();
        $columnas->genero = new stdClass();
        $columnas->correo_com = new stdClass();
        $columnas->etapa = new stdClass();
        $columnas->proceso = new stdClass();

        $columnas->telefono_casa = new stdClass();
        $columnas->telefono_casa->default = '3333333333';

        $columnas->correo_empresa = new stdClass();
        $columnas->correo_empresa->default = 'sincorreo@correo.com';

        $columnas->fecha_nacimiento = new stdClass();
        $columnas->fecha_nacimiento->tipo_dato = 'DATE';
        $columnas->fecha_nacimiento->default = '1900-01-01';

        $add_colums = $init->add_columns(campos: $columnas,table:  'inm_comprador');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;


        $foraneas = array();
        $foraneas['inm_producto_infonavit_id'] = new stdClass();
        $foraneas['inm_attr_tipo_credito_id'] = new stdClass();
        $foraneas['inm_destino_credito_id'] = new stdClass();
        $foraneas['inm_plazo_credito_sc_id'] = new stdClass();
        $foraneas['inm_tipo_discapacidad_id'] = new stdClass();
        $foraneas['inm_estado_civil_id'] = new stdClass();
        $foraneas['bn_cuenta_id'] = new stdClass();
        $foraneas['inm_persona_discapacidad_id'] = new stdClass();
        $foraneas['inm_institucion_hipotecaria_id'] = new stdClass();
        $foraneas['dp_municipio_nacimiento_id'] = new stdClass();
        $foraneas['inm_nacionalidad_id'] = new stdClass();
        $foraneas['inm_ocupacion_id'] = new stdClass();
        $foraneas['dp_calle_pertenece_id'] = new stdClass();
        $foraneas['dp_calle_pertenece_id']->default = '100';
        $foraneas['dp_calle_pertenece_id']->modelo = new inm_comprador(link: $link, valida_atributos_criticos: false);


        $result = $init->foraneas(foraneas: $foraneas,table:  'inm_comprador');

        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }

        $out->foraneas = $result;


        $modelo = new inm_comprador(link: $link);

        $registros = $modelo->registros(columnas_en_bruto: true, return_obj: true);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener registros', data:  $result);
        }

        foreach ($registros as $registro){
            $registro_id = $registro->id;

            $tiene_cliente = (new inm_comprador(link: $link))->tiene_cliente(inm_comprador_id: $registro_id);
            if(errores::$error){
                return (new errores())->error(mensaje: 'Error al validar si tiene cliente', data:  $tiene_cliente);
            }

            if(!$tiene_cliente){

                if(!isset($registro->rfc)|| trim($registro->rfc) === ''){
                    $registro->rfc = 'AAA010101AAA';
                }
                if(!isset($registro->numero_exterior)|| trim($registro->numero_exterior) === ''){
                    $registro->numero_exterior = 'SIN NUM';
                }
                if(!isset($registro->cat_sat_regimen_fiscal_id)|| trim($registro->cat_sat_regimen_fiscal_id) === ''){
                    $registro->cat_sat_regimen_fiscal_id = 605;
                }
                if(!isset($registro->cat_sat_moneda_id)|| trim($registro->cat_sat_moneda_id) === ''){
                    $registro->cat_sat_moneda_id = 161;
                }
                if(!isset($registro->cat_sat_forma_pago_id)|| trim($registro->cat_sat_forma_pago_id) === ''){
                    $registro->cat_sat_forma_pago_id = 99;
                }
                if(!isset($registro->cat_sat_metodo_pago_id)|| trim($registro->cat_sat_metodo_pago_id) === ''){
                    $registro->cat_sat_metodo_pago_id = 2;
                }
                if(!isset($registro->cat_sat_uso_cfdi_id)|| trim($registro->cat_sat_uso_cfdi_id) === ''){
                    $registro->cat_sat_uso_cfdi_id = 22;
                }
                if(!isset($registro->com_tipo_cliente_id)|| trim($registro->com_tipo_cliente_id) === ''){
                    $registro->com_tipo_cliente_id = 7;
                }
                if(!isset($registro->cat_sat_tipo_persona_id)|| trim($registro->cat_sat_tipo_persona_id) === ''){
                    $registro->cat_sat_tipo_persona_id = 5;
                }
                if(!isset($registro->cp)|| trim($registro->cp) === ''){
                    $registro->cp = 99999;
                }
                if(!isset($registro->dp_municipio_id)|| trim($registro->dp_municipio_id) === ''){
                    $registro->dp_municipio_id = 2467;
                }

                $integra_relacion_com_cliente = (new _base_comprador())->integra_relacion_com_cliente(
                    inm_comprador_id: $registro_id, link: $link, registro_entrada: (array)$registro);
                if (errores::$error) {
                    return (new errores())->error(mensaje: 'Error al integrar cliente',
                        data: $integra_relacion_com_cliente);
                }
            }

            $com_cliente = (new inm_comprador(link: $link))->get_com_cliente(inm_comprador_id: $registro_id,
                columnas_en_bruto: true, retorno_obj: true);

            if(errores::$error){
                return (new errores())->error(mensaje: 'Error al obtener com_cliente', data:  $com_cliente);
            }
            $dp_calle_pertenece_id = $com_cliente->dp_calle_pertenece_id;

            $dp_calle_pertenece = (new dp_calle_pertenece(link: $link))->registro(registro_id: $dp_calle_pertenece_id, retorno_obj: true);
            if(errores::$error){
                return (new errores())->error(mensaje: 'Error al obtener dp_calle_pertenece', data:  $dp_calle_pertenece,);
            }


            if((int)$registro->dp_calle_pertenece_id !== (int)$dp_calle_pertenece->dp_calle_pertenece_id){
                $upd = array();
                $upd['dp_calle_pertenece_id'] = $dp_calle_pertenece_id;

                $upd_data = $modelo->modifica_bd_base(registro: $upd,id:  $registro_id);
                if(errores::$error){
                    return (new errores())->error(mensaje: 'Error al actualizar upd_data', data:  $upd_data,);
                }
            }

            //print_r($dp_calle_pertenece);exit;
        }

        //print_r($registros);exit;



        return $out;
    }
    private function _add_inm_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_prospecto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $campos_new = array('descuento_pension_alimenticia_dh','descuento_pension_alimenticia_fc',
            'monto_credito_solicitado_dh','monto_ahorro_voluntario','monto_final','sub_cuenta','descuento','puntos');

        $columnas = $init->campos_double(campos: $columnas,campos_new:  $campos_new);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar campo double', data:  $columnas);
        }


        $columnas->nss = new stdClass();
        $columnas->curp = new stdClass();
        $columnas->nombre = new stdClass();
        $columnas->apellido_paterno = new stdClass();
        $columnas->apellido_materno = new stdClass();


        $columnas->nombre_empresa_patron = new stdClass();
        $columnas->nrp_nep = new stdClass();
        $columnas->lada_nep = new stdClass();
        $columnas->numero_nep = new stdClass();
        $columnas->extension_nep = new stdClass();
        $columnas->lada_com = new stdClass();
        $columnas->numero_com = new stdClass();
        $columnas->cel_com = new stdClass();
        $columnas->genero = new stdClass();
        $columnas->correo_com = new stdClass();
        $columnas->etapa = new stdClass();
        $columnas->proceso = new stdClass();

        $columnas->razon_social = new stdClass();
        $columnas->razon_social->default = 'POR ASIGNAR';

        $columnas->rfc = new stdClass();
        $columnas->rfc->default = 'XAXX010101000';

        $columnas->numero_exterior = new stdClass();
        $columnas->numero_exterior->default = 'SN';

        $columnas->numero_interior = new stdClass();
        $columnas->numero_interior->default = 'SN';

        $columnas->calle_domicilio = new stdClass();
        $columnas->numero_exterior_domicilio = new stdClass();
        $columnas->numero_exterior_domicilio->default = 'SN';

        $columnas->numero_interior_domicilio = new stdClass();
        $columnas->numero_interior_domicilio->default = 'SN';

        $columnas->observaciones = new stdClass();
        $columnas->observaciones->tipo_dato = 'TEXT';

        $columnas->fecha_nacimiento = new stdClass();
        $columnas->fecha_nacimiento->tipo_dato = 'DATE';
        $columnas->fecha_nacimiento->default = '1900-01-01';


        $columnas->telefono_casa = new stdClass();
        $columnas->telefono_casa->default = '3333333333';

        $columnas->correo_empresa = new stdClass();
        $columnas->correo_empresa->default = 'sincorreo@correo.com';

        $columnas->es_segundo_credito = new stdClass();
        $columnas->es_segundo_credito->defautl = 'NO';

        $columnas->con_discapacidad = new stdClass();
        $columnas->con_discapacidad->defautl = 'NO';

        $columnas->nombre_completo_valida = new stdClass();

        $columnas->liga_red_social = new stdClass();
        $columnas->liga_red_social->defautl = 'SIN LIGA';

        $columnas->correo_mi_cuenta_infonavit = new stdClass();
        $columnas->correo_mi_cuenta_infonavit->defautl = 'sincorreo@correo.com';

        $columnas->password_mi_cuenta_infonavit = new stdClass();
        $columnas->password_mi_cuenta_infonavit->defautl = 'SIN CONTRASEÑA';

        $columnas->direccion_empresa = new stdClass();
        $columnas->direccion_empresa->defautl = 'SIN DIRECCION';

        $columnas->area_empresa = new stdClass();
        $columnas->area_empresa->defautl = 'SIN AREA';

        $add_colums = $init->add_columns(campos: $columnas,table:  'inm_prospecto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;


        $foraneas = array();
        $foraneas['com_prospecto_id'] = new stdClass();
        $foraneas['inm_producto_infonavit_id'] = new stdClass();
        $foraneas['inm_attr_tipo_credito_id'] = new stdClass();
        $foraneas['inm_destino_credito_id'] = new stdClass();
        $foraneas['inm_plazo_credito_sc_id'] = new stdClass();
        $foraneas['inm_tipo_discapacidad_id'] = new stdClass();
        $foraneas['inm_persona_discapacidad_id'] = new stdClass();
        $foraneas['inm_estado_civil_id'] = new stdClass();
        $foraneas['inm_institucion_hipotecaria_id'] = new stdClass();
        $foraneas['dp_calle_pertenece_id'] = new stdClass();
        $foraneas['dp_municipio_id'] = new stdClass();
        $foraneas['dp_municipio_id']->name_indice_opt = 'dp_municipio_nacimiento_id';
        $foraneas['dp_estado_domicilio_id'] = new stdClass();
        $foraneas['dp_municipio_domicilio_id'] = new stdClass();
        $foraneas['dp_cp_domicilio_id'] = new stdClass();
        $foraneas['dp_colonia_postal_domicilio_id'] = new stdClass();
        $foraneas['inm_nacionalidad_id'] = new stdClass();
        $foraneas['inm_ocupacion_id'] = new stdClass();
        $foraneas['inm_sindicato_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  'inm_prospecto');

        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }

        $out->foraneas = $result;


        return $out;
    }

    private function _add_inm_prospecto_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_prospecto_ubicacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $campos_new = array('costo_directo','monto_opinion_promedio','costo','adeudo_hipoteca','adeudo_predial',
            'adeudo_agua','adeudo_luz','monto_devolucion');

        $columnas = $init->campos_double(campos: $columnas,campos_new:  $campos_new);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar campo double', data:  $columnas);
        }

        $columnas->nss = new stdClass();
        $columnas->curp = new stdClass();
        $columnas->nombre = new stdClass();
        $columnas->apellido_paterno = new stdClass();
        $columnas->apellido_materno = new stdClass();

        $columnas->lada_com = new stdClass();
        $columnas->numero_com = new stdClass();
        $columnas->cel_com = new stdClass();
        $columnas->correo_com = new stdClass();

        $columnas->lote = new stdClass();
        $columnas->manzana = new stdClass();
        $columnas->etapa = new stdClass();
        $columnas->cuenta_predial = new stdClass();
        $columnas->cuenta_agua = new stdClass();
        $columnas->n_opiniones_valor = new stdClass();
        $columnas->nivel = new stdClass();
        $columnas->entrada = new stdClass();
        $columnas->supermanzana = new stdClass();
        $columnas->edificio = new stdClass();
        $columnas->condominio = new stdClass();
        $columnas->recamaras = new stdClass();
        $columnas->metros_terreno = new stdClass();
        $columnas->metros_construccion = new stdClass();
        $columnas->numero_notaria = new stdClass();
        $columnas->nombre_notario = new stdClass();
        $columnas->plaza_notaria = new stdClass();
        $columnas->numero_escritura = new stdClass();
        $columnas->libro = new stdClass();
        $columnas->volumen = new stdClass();
        $columnas->numero_credito = new stdClass();
        $columnas->correo_mi_cuenta_infonavit = new stdClass();
        $columnas->password_mi_cuenta_infonavit = new stdClass();
        $columnas->calle_domicilio = new stdClass();
        $columnas->numero_exterior_domicilio = new stdClass();
        $columnas->numero_interior_domicilio = new stdClass();

        $columnas->razon_social = new stdClass();
        $columnas->razon_social->default = 'POR ASIGNAR';

        $columnas->rfc = new stdClass();
        $columnas->rfc->default = 'XAXX010101000';

        $columnas->numero_exterior = new stdClass();
        $columnas->numero_exterior->default = 'SN';

        $columnas->numero_interior = new stdClass();
        $columnas->numero_interior->default = 'SN';

        $columnas->observaciones = new stdClass();
        $columnas->observaciones->tipo_dato = 'TEXT';

        $columnas->nombre_completo_valida = new stdClass();

        $columnas->fecha_otorgamiento_credito = new stdClass();
        $columnas->fecha_otorgamiento_credito->tipo_dato = 'DATE';
        $columnas->fecha_otorgamiento_credito->default = '1900-01-01';

        $columnas->com_agente_cerrador_id = new stdClass();
        $columnas->com_agente_cerrador_id->tipo_dato = 'BIGINT';
        $columnas->com_agente_cerrador_id->longitud = '100';
        $columnas->com_agente_cerrador_id->not_null = false;

        $add_colums = $init->add_columns(campos: $columnas,table:  'inm_prospecto_ubicacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $foraneas = array();
        $foraneas['com_prospecto_id'] = new stdClass();
        $foraneas['dp_calle_pertenece_id'] = new stdClass();
        $foraneas['com_tipo_prospecto_id'] = new stdClass();
        $foraneas['com_direccion_id'] = new stdClass();
        $foraneas['inm_prototipo_id'] = new stdClass();
        $foraneas['inm_complemento_id'] = new stdClass();
        $foraneas['inm_estado_vivienda_id'] = new stdClass();
        $foraneas['org_sucursal_id'] = new stdClass();
        $foraneas['inm_tipo_vivienda_id'] = new stdClass();
        $foraneas['inm_tipo_credito_id'] = new stdClass();
        $foraneas['dp_estado_domicilio_id'] = new stdClass();
        $foraneas['dp_municipio_domicilio_id'] = new stdClass();
        $foraneas['dp_cp_domicilio_id'] = new stdClass();
        $foraneas['dp_colonia_postal_domicilio_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  'inm_prospecto_ubicacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function _add_inm_rel_prospecto_cliente(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_rel_prospecto_cliente');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $foraneas = array();
        $foraneas['inm_comprador_id'] = new stdClass();
        $foraneas['inm_prospecto_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  'inm_rel_prospecto_cliente');

        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }

        $out->foraneas = $result;

        return $out;
    }

    private function _add_inm_notaria(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));
        $columnas = new stdClass();

        $create = $init->create_table_new(table: 'inm_notaria');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas->numero_notaria = new stdClass();
        $columnas->numero_notaria->defautl = 'SIN NOTARIA';
        $add_colums = $init->add_columns(campos: $columnas,table:  'inm_notaria');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $foraneas = array();
        $foraneas['dp_municipio_id'] = new stdClass();
        $foraneas['gt_proveedor_id'] = new stdClass();
        $result = $init->foraneas(foraneas: $foraneas,table:  'inm_notaria');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }

        $out->foraneas = $result;

        return $out;
    }


    private function _add_inm_sindicato(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_sindicato');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_prototipo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_prototipo');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_complemento(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_complemento');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_estado_vivienda(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_estado_vivienda');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_condicion_vivienda(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_condicion_vivienda');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_attr_tipo_credito(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_attr_tipo_credito');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }
    private function _add_inm_beneficiario(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_beneficiario');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_co_acreditado(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_co_acreditado');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_comprador_etapa(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_comprador_etapa');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_comprador_proceso(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_comprador_proceso');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_concepto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_concepto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_conf_presupuesto_costo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_conf_presupuesto_costo');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_conf_docs_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_conf_docs_prospecto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_conf_docs_prospecto_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_conf_docs_prospecto_ubicacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_conf_institucion_campo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_conf_institucion_campo');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_conyuge(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_conyuge');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_costo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_costo');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_pago_costo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_pago_costo');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_presupuesto_costo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_presupuesto_costo');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_doc_comprador(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_doc_comprador');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_doc_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_doc_prospecto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_doc_prospecto_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_doc_prospecto_ubicacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_estado_civil(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_estado_civil');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_institucion_hipotecaria(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_institucion_hipotecaria');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_nacionalidad(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_nacionalidad');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_ocupacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_ocupacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_opinion_valor(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_opinion_valor');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_precio(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_precio');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_valuador(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_valuador');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_ubicacion_etapa(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_ubicacion_etapa');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_ubicacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_tipo_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_ubicacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_tipo_inmobiliaria(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_inmobiliaria');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_tipo_discapacidad(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_discapacidad');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_tipo_credito(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_credito');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_tipo_concepto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_concepto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_tipo_comision(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = new _instalacion(link: $link);

        $create = $init->create_table_new(table: 'inm_tipo_comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar tabla', data: $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_status_periodo_comision(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = new _instalacion(link: $link);

        $create = $init->create_table_new(table: 'inm_status_periodo_comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar tabla', data: $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_conf_comision(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = new _instalacion(link: $link);

        $create = $init->create_table_new(table: 'inm_conf_comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar tabla', data: $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $columnas->predeterminado = new stdClass();
        $columnas->predeterminado->default = 'inactivo';
        foreach (array('fecha_inicial', 'fecha_final') as $campo) {
            $columnas->$campo = new stdClass();
            $columnas->$campo->tipo_dato = 'DATE';
            $columnas->$campo->not_null = false;
        }
        foreach (array('porcentaje_pago', 'monto_pago_fijo') as $campo) {
            $columnas->$campo = new stdClass();
            $columnas->$campo->tipo_dato = 'DOUBLE';
            $columnas->$campo->longitud = '100,2';
            $columnas->$campo->not_null = false;
        }
        foreach (array('com_tipo_agente_id', 'inm_tipo_comision_id') as $campo) {
            $columnas->$campo = new stdClass();
            $columnas->$campo->tipo_dato = 'BIGINT';
            $columnas->$campo->longitud = '100';
            $columnas->$campo->not_null = false;
        }

        $add_columns = $init->add_columns(campos: $columnas, table: 'inm_conf_comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar columnas', data: $add_columns);
        }
        $out->add_columns = $add_columns;

        $foraneas = array(
            'com_tipo_agente_id' => new stdClass(),
            'inm_tipo_comision_id' => new stdClass()
        );
        $foraneas = $init->foraneas(foraneas: $foraneas, table: 'inm_conf_comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al integrar llaves foraneas', data: $foraneas);
        }
        $out->foraneas = $foraneas;

        return $out;
    }

    private function _add_inm_periodo_comision(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = new _instalacion(link: $link);

        $create = $init->create_table_new(table: 'inm_periodo_comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar tabla', data: $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        foreach (array('fecha_inicial', 'fecha_final', 'fecha_pago') as $campo) {
            $columnas->$campo = new stdClass();
            $columnas->$campo->tipo_dato = 'DATE';
        }
        foreach (array('inm_tipo_comision_id', 'inm_status_periodo_comision_id') as $campo) {
            $columnas->$campo = new stdClass();
            $columnas->$campo->tipo_dato = 'BIGINT';
            $columnas->$campo->longitud = '100';
        }

        $add_columns = $init->add_columns(campos: $columnas, table: 'inm_periodo_comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar columnas', data: $add_columns);
        }
        $out->add_columns = $add_columns;

        $foraneas = array(
            'inm_tipo_comision_id' => new stdClass(),
            'inm_status_periodo_comision_id' => new stdClass()
        );
        $foraneas = $init->foraneas(foraneas: $foraneas, table: 'inm_periodo_comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al integrar llaves foraneas', data: $foraneas);
        }
        $out->foraneas = $foraneas;

        return $out;
    }

    private function instala_tabla_comision(PDO $link, string $tabla, array $foraneas,
                                            array $importes = array(), array $textos = array()): array|stdClass
    {
        $init = new _instalacion(link: $link);
        $existe = $init->existe_entidad(table: $tabla);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al verificar tabla', data: $existe);
        }
        $out = new stdClass();
        if ($existe) {
            $out->create = 'Ya existe tabla ' . $tabla;
            return $out;
        }

        $out->create = $init->create_table_new(table: $tabla);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al crear tabla', data: $out->create);
        }

        $columnas = new stdClass();
        foreach ($foraneas as $campo) {
            $columnas->$campo = new stdClass();
            $columnas->$campo->tipo_dato = 'BIGINT';
            $columnas->$campo->longitud = '100';
        }
        foreach ($importes as $campo) {
            $columnas->$campo = new stdClass();
            $columnas->$campo->tipo_dato = 'DECIMAL';
            $columnas->$campo->longitud = '15,2';
        }
        foreach ($textos as $campo) {
            $columnas->$campo = new stdClass();
            $columnas->$campo->tipo_dato = 'VARCHAR';
            $columnas->$campo->longitud = '255';
            $columnas->$campo->not_null = false;
        }
        if (count((array)$columnas) > 0) {
            $out->columnas = $init->add_columns(campos: $columnas, table: $tabla);
            if (errores::$error) {
                return (new errores())->error(mensaje: 'Error al agregar columnas', data: $out->columnas);
            }
        }
        if (count($foraneas) > 0) {
            $campos_foraneos = array();
            foreach ($foraneas as $campo) {
                $campos_foraneos[$campo] = new stdClass();
            }
            $out->foraneas = $init->foraneas(foraneas: $campos_foraneos, table: $tabla);
            if (errores::$error) {
                return (new errores())->error(mensaje: 'Error al integrar llaves foraneas', data: $out->foraneas);
            }
        }
        return $out;
    }

    private function instala_crud_comision(PDO $link, string $tabla, string $etiqueta, array $foraneas = array(),
                                           array $importes = array(), array $textos = array()): array|stdClass
    {
        $out = new stdClass();
        $out->tabla = $this->instala_tabla_comision(link: $link, tabla: $tabla, foraneas: $foraneas,
            importes: $importes, textos: $textos);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al integrar tabla ' . $tabla, data: $out->tabla);
        }
        $out->acl = (new _adm())->integra_acl(adm_menu_descripcion: 'Finanzas',
            adm_namespace_name: 'gamboamartin/inmuebles', adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: $tabla, adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles', etiqueta_label: $etiqueta, link: $link);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al integrar ACL ' . $tabla, data: $out->acl);
        }
        return $out;
    }

    private function _add_inm_tipo_beneficiario(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_beneficiario');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_rel_ubi_comp(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_rel_ubi_comp');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_rel_conyuge_prospecto_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_rel_conyuge_prospecto_ubicacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_rel_conyuge_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_rel_conyuge_prospecto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_rel_comprador_com_cliente(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_rel_comprador_com_cliente');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_rel_co_acred(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_rel_co_acred');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_referencia(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_referencia');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_referencia_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_referencia_prospecto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_prospecto_ubicacion_proceso(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_prospecto_ubicacion_proceso');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_prospecto_proceso(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_prospecto_proceso');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_producto_infonavit(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_producto_infonavit');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_plazo_credito_sc(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_plazo_credito_sc');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }
    private function _add_inm_persona_discapacidad(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_persona_discapacidad');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_parentesco(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_parentesco');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function _add_inm_conf_empresa(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'conf_empresa');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function inm_comprador(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $campos = new stdClass();
        $campos->ver_ubicaciones_clientes = new stdClass();
        $campos->ver_ubicaciones_clientes->default = 'inactivo';

        $add_grupo = (new _instalacion(link: $link))->add_columns(campos: $campos, table: 'adm_grupo');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar campos de adm_grupo', data:  $add_grupo);
        }

        $create = $this->_add_inm_comprador(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $create = $this->_add_inm_rel_prospecto_cliente(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $modelo = new inm_comprador(link: $link);

        $registros = $modelo->registros();
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener registros', data:  $registros);
        }

        ob_clean();
        foreach ($registros as $registro){
            $tiene_prospecto = $modelo->tiene_prospecto(inm_comprador_id: $registro['inm_comprador_id']);
            if(errores::$error){
                return (new errores())->error(mensaje: 'Error al validar si tiene prospecto', data:  $tiene_prospecto);
            }
            if($tiene_prospecto){
                $inm_prospecto = $modelo->inm_prospecto(inm_comprador_id: $registro['inm_comprador_id']);
                if(errores::$error){
                    return (new errores())->error(mensaje: 'Error al obtener prospecto', data:  $inm_prospecto);
                }
                $upd_cte = array();
                $upd_cte['dp_calle_pertenece_id'] = $inm_prospecto->dp_calle_pertenece_id;
                $upd = $modelo->modifica_bd_base(registro: $upd_cte, id: $registro['inm_comprador_id']);
                if(errores::$error){
                    return (new errores())->error(mensaje: 'Error al actualizar cliente', data:  $upd);
                }
            }



        }
        
        



        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Clientes';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Clientes';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'convierte_cliente',
            adm_seccion_descripcion:  __FUNCTION__, es_view: 'inactivo', icono: 'bi bi-indent',link:  $link,
            lista:  'activo',titulo:  'Convierte Cliente');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion',data:  $alta_accion);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'documentos',
            adm_seccion_descripcion:  __FUNCTION__, es_view: 'activo', icono: 'bi bi-collection-fill',link:  $link,
            lista:  'activo',titulo:  'Documentos');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion',data:  $alta_accion);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'generales',
            adm_seccion_descripcion:  __FUNCTION__, es_view: 'activo', icono: 'bi bi-briefcase-fill',link:  $link,
            lista:  'activo',titulo:  'Generales');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion',data:  $alta_accion);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'integra_relacion',
            adm_seccion_descripcion:  __FUNCTION__, es_view: 'activo', icono: 'bi bi-person-plus-fill',link:  $link,
            lista:  'activo',titulo:  'Integra Relacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion',data:  $alta_accion);
        }


        /*$com_producto_modelo = new com_producto(link: $link);

        $com_productos_ins = array();
        $com_producto_ins['id'] = '84111506';
        $com_producto_ins['descripcion'] = 'Servicios de facturación';
        $com_producto_ins['codigo'] = '84111506D';
        $com_producto_ins['codigo_bis'] = '84111506D';
        $com_producto_ins['cat_sat_producto_id'] = '84111506';
        $com_producto_ins['cat_sat_unidad_id'] = '241';
        $com_producto_ins['cat_sat_obj_imp_id'] = '1';
        $com_producto_ins['com_tipo_producto_id'] = '99999999';
        $com_producto_ins['aplica_predial'] = 'inactivo';
        $com_producto_ins['cat_sat_conf_imps_id'] = '1';
        $com_producto_ins['es_automatico'] = 'inactivo';
        $com_producto_ins['precio'] = '0';
        $com_producto_ins['codigo_sat'] = '84111506';
        $com_producto_ins['cat_sat_cve_prod_id'] = '84111506';

        $com_productos_ins[] = $com_producto_ins;

        foreach ($com_productos_ins as $com_producto_ins){
            $existe = $com_producto_modelo->existe_by_id($com_producto_ins['id']);
            if(errores::$error){
                return (new errores())->error(mensaje: 'Error al validar si existe com_tipo_producto', data:  $existe);
            }
            if(!$existe) {
                $alta = $com_producto_modelo->alta_registro(registro: $com_producto_ins);
                if (errores::$error) {
                    return (new errores())->error(mensaje: 'Error al insertar producto', data: $alta);
                }
                $out->productos[] = $alta;
            }
            else{

                if((int)$com_producto_ins['id'] === 84111506){
                    $com_producto_r = $com_producto_modelo->registro(registro_id: $com_producto_ins['id']);
                    if (errores::$error) {
                        return (new errores())->error(mensaje: 'Error al obtener producto', data: $com_producto_r);
                    }
                    if((int)$com_producto_r['com_producto_codigo'] !== 84111506){
                        $upd_p['codigo'] = 84111506;
                        $com_producto_upd = $com_producto_modelo->modifica_bd(registro: $upd_p,id: 84111506);
                        if (errores::$error) {
                            return (new errores())->error(mensaje: 'Error al modificar producto', data: $com_producto_upd);
                        }
                    }
                }
            }
        }

        $com_productos = $com_producto_modelo->registros();
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al obtener productos', data: $com_productos);
        }

        $upds = array();
        foreach ($com_productos as $com_producto){

            $com_producto_bruto = $com_producto_modelo->registro(registro_id: $com_producto['com_producto_id'],columnas_en_bruto: true);
            if(errores::$error){
                return (new errores())->error(mensaje: 'Error al verificar com_producto_bruto', data: $com_producto_bruto);
            }

            if($com_producto['com_producto_codigo_sat'] !== 'SIN ASIGNAR'){
                $com_producto_upd = array();
                if(!is_numeric($com_producto['com_producto_codigo_sat'])){
                    continue;
                }
                $com_producto_upd['cat_sat_cve_prod_id'] = $com_producto['com_producto_codigo_sat'];

                $existe_prod = (new cat_sat_cve_prod(link: $link))->existe_by_id(registro_id: $com_producto['com_producto_codigo_sat']);
                if(errores::$error){
                    return (new errores())->error(mensaje: 'Error al verificar si existe', data: $existe_prod);
                }
                if(!$existe_prod){
                    $com_producto_upd['cat_sat_cve_prod_id'] = '1010101';
                    $com_producto_upd['codigo_sat'] = '1010101';
                }

                $upd = $com_producto_modelo->modifica_bd(registro: $com_producto_upd, id: $com_producto['com_producto_id']);
                if (errores::$error) {
                    return (new errores())->error(mensaje: 'Error al actualizar producto', data: $upd);
                }
                $upds[] = $upd;

            }

            if((int)$com_producto_bruto['cat_sat_producto_id'] !== 97999999 && (int)$com_producto_bruto['cat_sat_producto_id'] !== 1){
                $com_producto_upd = array();
                $com_producto_upd['cat_sat_cve_prod_id'] = $com_producto_bruto['cat_sat_producto_id'];
                $upd = $com_producto_modelo->modifica_bd(registro: $com_producto_upd,id:  $com_producto['com_producto_id']);
                if(errores::$error){
                    return (new errores())->error(mensaje: 'Error al actualizar producto', data: $upd);
                }
                $upds[] = $upd;
            }
        }

        $com_tmp_prod_css = (new com_tmp_prod_cs(link: $link))->registros();
        foreach ($com_tmp_prod_css as $com_tmp_prod_cs){
            $com_producto_upd = array();
            $com_producto_id = $com_tmp_prod_cs['com_producto_id'];
            $cat_sat_producto = $com_tmp_prod_cs['com_tmp_prod_cs_cat_sat_producto'];
            if(is_null($com_producto_id)){
                continue;
            }

            $com_producto_upd['cat_sat_cve_prod_id'] = $cat_sat_producto;
            $upd = $com_producto_modelo->modifica_bd(registro: $com_producto_upd,id:  $com_producto_id);
            if(errores::$error){
                return (new errores())->error(mensaje: 'Error al actualizar producto', data: $upd);
            }
            $upds[] = $upd;
        }

        $dels = array();
        foreach ($com_tmp_prod_css as $com_tmp_prod_cs){
            $del = (new com_tmp_prod_cs(link: $link))->elimina_bd(id: $com_tmp_prod_cs['com_tmp_prod_cs_id']);
            if(errores::$error){
                return (new errores())->error(mensaje: 'Error al del com_tmp_prod_cs', data: $del);
            }
            $dels[] = $del;
        }

        $com_productos = $com_producto_modelo->registros();
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al obtener productos', data: $com_productos);
        }
        foreach ($com_productos as $com_producto){
            if($com_producto['com_producto_codigo_sat'] === 'SIN ASIGNAR'){

                $com_producto_upd = array();
                $com_producto_upd['cat_sat_cve_prod_id'] = $com_producto['cat_sat_cve_prod_id'];
                $com_producto_upd['codigo_sat'] = $com_producto['cat_sat_cve_prod_id'];
                $upd = $com_producto_modelo->modifica_bd(registro: $com_producto_upd,
                    id:  $com_producto['com_producto_id']);
                if(errores::$error){
                    return (new errores())->error(mensaje: 'Error al actualizar producto', data: $upd);
                }
                $upds[] = $upd;
            }
        }


        $adm_menu_descripcion = 'Productos';
        $adm_sistema_descripcion = 'comercial';
        $etiqueta_label = 'Productos';
        $adm_seccion_pertenece_descripcion = 'comercial';
        $adm_namespace_descripcion = 'gamboa.martin/comercial';
        $adm_namespace_name = 'gamboamartin/comercial';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }*/


        return $out;

    }

    private function inm_prospecto_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_prospecto_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Prospecto Ubicacion';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }
        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'documentos',
            adm_seccion_descripcion:  __FUNCTION__, es_view: 'activo', icono: 'bi bi-collection-fill',link:  $link,
            lista:  'activo',titulo:  'Documentos');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion',data:  $alta_accion);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'integra_relacion',
            adm_seccion_descripcion:  __FUNCTION__, es_view: 'activo', icono: 'bi bi-person-plus-fill',link:  $link,
            lista:  'activo',titulo:  'Integra Relacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion',data:  $alta_accion);
        }

        return $out;

    }

    private function inm_rel_prospecto_cliente(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_rel_prospecto_cliente(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Clientes';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function inm_notaria(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_notaria(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Notaria';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function inm_sindicato(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_sindicato(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Clientes';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }
    private function inm_prototipo(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_prototipo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Prototipo';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function inm_complemento(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_complemento(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Complemento';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function inm_estado_vivienda(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_estado_vivienda(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Estado Vivienda';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function inm_attr_tipo_credito(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_attr_tipo_credito(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->x = new stdClass();
        $columnas->y = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_tipo_credito_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Atributo Tipo De Credito';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_beneficiario(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_beneficiario(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->nombre = new stdClass();
        $columnas->apellido_paterno = new stdClass();
        $columnas->apellido_materno = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_parentesco_id'] = new stdClass();
        $foraneas['inm_tipo_beneficiario_id'] = new stdClass();
        $foraneas['inm_prospecto_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Beneficiario';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_co_acreditado(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_co_acreditado(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->nss = new stdClass();
        $columnas->curp = new stdClass();
        $columnas->rfc = new stdClass();
        $columnas->apellido_paterno = new stdClass();
        $columnas->apellido_materno = new stdClass();
        $columnas->nombre = new stdClass();
        $columnas->lada = new stdClass();
        $columnas->numero = new stdClass();
        $columnas->celular = new stdClass();
        $columnas->genero = new stdClass();
        $columnas->correo = new stdClass();
        $columnas->nombre_empresa = new stdClass();
        $columnas->nrp = new stdClass();
        $columnas->lada_nep = new stdClass();
        $columnas->numero_nep = new stdClass();
        $columnas->extension_nep = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;


        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Co Acreditado';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_comprador_etapa(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_comprador_etapa(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->fecha = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['pr_etapa_proceso_id'] = new stdClass();
        $foraneas['inm_comprador_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Generales';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Comprador Etapa';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_comprador_proceso(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_comprador_proceso(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->fecha = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['pr_sub_proceso_id'] = new stdClass();
        $foraneas['inm_comprador_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Comprador proceso';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_concepto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_concepto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $foraneas = array();
        $foraneas['inm_tipo_concepto_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Costos';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Concepto';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_conf_presupuesto_costo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_conf_presupuesto_costo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $campos_new = array('monto_presupuesto');
        $columnas = $init->campos_double(campos: $columnas, campos_new: $campos_new);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar campo double', data:  $columnas);
        }
        $columnas->aplica_iva = new stdClass();
        $columnas->aplica_iva->default = 'inactivo';

        $columnas->aplica_co_acreditado = new stdClass();
        $columnas->aplica_co_acreditado->default = 'inactivo';

        $columnas->aplica_conyuge = new stdClass();
        $columnas->aplica_conyuge->default = 'inactivo';

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_concepto_id'] = new stdClass();
        $foraneas['gt_proveedor_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        $adm_menu_descripcion = 'Costos';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Config Presupuesto Costo';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function inm_conf_docs_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_conf_docs_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->es_obligatorio = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['doc_tipo_documento_id'] = new stdClass();
        $foraneas['inm_attr_tipo_credito_id'] = new stdClass();
        $foraneas['inm_destino_credito_id'] = new stdClass();
        $foraneas['inm_producto_infonavit_id'] = new stdClass();
        $foraneas['pr_sub_proceso_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Documentos Prospecto';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_conf_docs_prospecto_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_conf_docs_prospecto_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->es_obligatorio = new stdClass();
        $columnas->es_foto = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['doc_tipo_documento_id'] = new stdClass();
        $foraneas['pr_sub_proceso_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Prospecto Ubicacion';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_conf_empresa(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_conf_empresa(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $foraneas = array();
        $foraneas['org_empresa_id'] = new stdClass();
        $foraneas['inm_tipo_inmobiliaria_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Generales';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Conf Empresa';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_conf_institucion_campo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_conf_institucion_campo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->cols = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['adm_campo_id'] = new stdClass();
        $foraneas['inm_institucion_hipotecaria'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Institucion Campo';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_conyuge(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_conyuge(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->nmbre = new stdClass();
        $columnas->apellido_paterno = new stdClass();
        $columnas->apellido_materno = new stdClass();
        $columnas->curp = new stdClass();
        $columnas->rfc = new stdClass();
        $columnas->telefono_casa = new stdClass();
        $columnas->telefono_celular = new stdClass();
        $columnas->fecha_nacimiento = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['dp_municipio_id'] = new stdClass();
        $foraneas['inm_nacionalidad_id'] = new stdClass();
        $foraneas['inm_ocupacion_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Conyuge';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_costo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_costo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->monto = new stdClass();
        $columnas->fecha = new stdClass();
        $columnas->referencia = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_concepto_id'] = new stdClass();
        $foraneas['inm_ubicacion_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Costos';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Costo';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_pago_costo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_pago_costo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $campos_new = array('monto');
        $columnas = $init->campos_double(campos: $columnas, campos_new: $campos_new);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar campo double', data:  $columnas);
        }
        $columnas->fecha_pago = new stdClass();
        $columnas->fecha_pago->tipo_dato = 'DATE';
        $columnas->fecha_pago->default = '1900-01-01';
        $columnas->referencia = new stdClass();
        $columnas->referencia->default = 'SIN REFERENCIA';

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_costo_id'] = new stdClass();
        $foraneas['cat_sat_forma_pago_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        $adm_menu_descripcion = 'Costos';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Pago Costo';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function inm_presupuesto_costo(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_presupuesto_costo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $campos_new = array('monto_presupuesto');
        $columnas = $init->campos_double(campos: $columnas, campos_new: $campos_new);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar campo double', data:  $columnas);
        }

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_ubicacion_id'] = new stdClass();
        $foraneas['inm_concepto_id'] = new stdClass();
        $foraneas['gt_proveedor_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        $adm_menu_descripcion = 'Costos';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Presupuesto Costo';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function inm_doc_comprador(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_doc_comprador(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;
        $foraneas = array();
        $foraneas['inm_comprador_id'] = new stdClass();
        $foraneas['doc_documento_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Documento Comprador';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_doc_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_doc_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;
        $foraneas = array();
        $foraneas['inm_prospecto_id'] = new stdClass();
        $foraneas['doc_documento_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Documento Prospecto';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_doc_prospecto_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_doc_prospecto_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->es_foto = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_prospecto_ubicacion_id'] = new stdClass();
        $foraneas['doc_documento_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Prospecto Ubicacion';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_estado_civil(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_estado_civil(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->x = new stdClass();
        $columnas->y = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Estado Civil';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_institucion_hipotecaria(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_institucion_hipotecaria(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;
        
        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Institucion Hipotecaria';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_nacionalidad(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_nacionalidad(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Nacionalidad';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_ocupacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_ocupacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Generales';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Ocupacion';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_opinion_valor(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_opinion_valor(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->fecha = new stdClass();
        $columnas->monto_resultado = new stdClass();
        $columnas->costo = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_ubicacion_id'] = new stdClass();
        $foraneas['inm_valuador_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Opinion Valor';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_precio(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_precio(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->precio_venta = new stdClass();
        $columnas->porcentaje_descuento_maximo = new stdClass();
        $columnas->porcentaje_comisiones_maximo = new stdClass();
        $columnas->monto_descuento_maximo = new stdClass();
        $columnas->monto_comisiones_maximo = new stdClass();
        $columnas->fecha_inicial = new stdClass();
        $columnas->fecha_final = new stdClass();
        $columnas->porcentaje_devolucion_maximo = new stdClass();
        $columnas->monto_devolucion_maximo = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_ubicacion_id'] = new stdClass();
        $foraneas['inm_institucion_hipotecaria_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Precio';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_valuador(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_valuador(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $foraneas = array();
        $foraneas['gt_proveedor_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        $adm_menu_descripcion = 'Ubicaciones ';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'valuador';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_ubicacion_etapa(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_ubicacion_etapa(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->fecha = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_ubicacion_id'] = new stdClass();
        $foraneas['pr_etapa_proceso_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'ubicacion etapa';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->lote = new stdClass();
        $columnas->manzana = new stdClass();
        $columnas->costo_directo = new stdClass();
        $columnas->numero_exterior = new stdClass();
        $columnas->numero_interior = new stdClass();
        $columnas->etapa = new stdClass();
        $columnas->cuenta_predial = new stdClass();
        $columnas->n_opiniones_valor = new stdClass();
        $columnas->monto_opinion_promedio = new stdClass();
        $columnas->costo = new stdClass();

        $columnas->com_agente_cerrador_id = new stdClass();
        $columnas->com_agente_cerrador_id->tipo_dato = 'BIGINT';
        $columnas->com_agente_cerrador_id->longitud = '100';
        $columnas->com_agente_cerrador_id->not_null = false;

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['dp_calle_pertenece_id'] = new stdClass();
        $foraneas['inm_tipo_ubicacion_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'ubicacion';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_tipo_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_tipo_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'tipo ubicacion';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_tipo_inmobiliaria(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_tipo_inmobiliaria(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->x = new stdClass();
        $columnas->y = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        
        $adm_menu_descripcion = 'Generales';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'tipo inmobiliaria';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_tipo_discapacidad(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_tipo_discapacidad(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->x = new stdClass();
        $columnas->y = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'tipo discapacidad';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_tipo_credito(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_tipo_credito(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->x = new stdClass();
        $columnas->y = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'tipo credito';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_tipo_concepto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_tipo_concepto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'tipo concepto';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;
    }

    private function inm_tipo_comision(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $create = $this->_add_inm_tipo_comision(link: $link);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar tabla', data: $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(
            adm_menu_descripcion: 'Finanzas',
            adm_namespace_name: 'gamboamartin/inmuebles',
            adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__,
            adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles',
            etiqueta_label: 'Tipo de Comision',
            link: $link
        );
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al integrar ACL', data: $acl);
        }

        return $out;
    }

    private function inm_status_periodo_comision(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $create = $this->_add_inm_status_periodo_comision(link: $link);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar tabla', data: $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(
            adm_menu_descripcion: 'Finanzas',
            adm_namespace_name: 'gamboamartin/inmuebles',
            adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__,
            adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles',
            etiqueta_label: 'Estatus de Periodo de Comision',
            link: $link
        );
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al integrar ACL', data: $acl);
        }

        return $out;
    }

    private function inm_conf_comision(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $create = $this->_add_inm_conf_comision(link: $link);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar tabla', data: $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(
            adm_menu_descripcion: 'Finanzas',
            adm_namespace_name: 'gamboamartin/inmuebles',
            adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__,
            adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles',
            etiqueta_label: 'Configuracion de Comision',
            link: $link
        );
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al integrar ACL', data: $acl);
        }

        return $out;
    }

    private function inm_periodo_comision(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $create = $this->_add_inm_periodo_comision(link: $link);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar tabla', data: $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(
            adm_menu_descripcion: 'Finanzas',
            adm_namespace_name: 'gamboamartin/inmuebles',
            adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__,
            adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles',
            etiqueta_label: 'Periodo de Comision',
            link: $link
        );
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al integrar ACL', data: $acl);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'concentrado',
            adm_seccion_descripcion: __FUNCTION__, es_view: 'activo', icono: 'bi bi-table', link: $link,
            lista: 'activo', titulo: 'Concentrado');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al insertar accion', data: $alta_accion);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'detalle',
            adm_seccion_descripcion: __FUNCTION__, es_view: 'activo', icono: 'bi bi-list-columns-reverse', link: $link,
            lista: 'activo', titulo: 'Detalle');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al insertar accion', data: $alta_accion);
        }

        return $out;
    }

    private function inm_tipo_beneficiario(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_tipo_beneficiario(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        
        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'tipo beneficiario';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_rel_ubi_comp(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_rel_ubi_comp(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->precio_operacion = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_ubicacion_id'] = new stdClass();
        $foraneas['inm_comprador_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'ubi comp';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_rel_conyuge_prospecto_ubicacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_rel_conyuge_prospecto_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        
        $foraneas = array();
        $foraneas['inm_conyuge_id'] = new stdClass();
        $foraneas['inm_prospecto_ubicacion_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'conyuge prospecto ubicacion';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_rel_conyuge_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_rel_conyuge_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }

        $foraneas = array();
        $foraneas['inm_prospecto_id'] = new stdClass();
        $foraneas['inm_conyuge_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'conyuge prospecto';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_rel_comprador_com_cliente(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_rel_comprador_com_cliente(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }

        $foraneas = array();
        $foraneas['inm_comprador_id'] = new stdClass();
        $foraneas['com_cliente_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'comprador com cliente';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_rel_co_acred(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_rel_co_acred(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }

        $foraneas = array();
        $foraneas['inm_comprador_id'] = new stdClass();
        $foraneas['inm_co_acreditado_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Co Acreditado';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_referencia(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_referencia(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->apellido_paterno = new stdClass();
        $columnas->apellido_materno = new stdClass();
        $columnas->nombre = new stdClass();
        $columnas->lada = new stdClass();
        $columnas->numero = new stdClass();
        $columnas->celular = new stdClass();
        $columnas->numero_dom = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['dp_calle_pertenece_id'] = new stdClass();
        $foraneas['inm_comprador_id'] = new stdClass();
        $foraneas['inm_parentesco_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'referencia';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_referencia_prospecto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_referencia_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->apellido_paterno = new stdClass();
        $columnas->apellido_materno = new stdClass();
        $columnas->nombre = new stdClass();
        $columnas->lada = new stdClass();
        $columnas->numero = new stdClass();
        $columnas->celular = new stdClass();
        $columnas->numero_dom = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['dp_calle_pertenece_id'] = new stdClass();
        $foraneas['inm_prospecto_id'] = new stdClass();
        $foraneas['inm_parentesco_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'referencia prospecto';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_prospecto_ubicacion_proceso(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_prospecto_ubicacion_proceso(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->fecha = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['inm_prospecto_ubicacion_id'] = new stdClass();
        $foraneas['pr_sub_proceso_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'prospecto ubicacion proceso';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_prospecto_proceso(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_prospecto_proceso(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->fecha = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $foraneas = array();
        $foraneas['pr_sub_proceso_id'] = new stdClass();
        $foraneas['inm_prospecto_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;


        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Prospecto Proceso';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_producto_infonavit(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_producto_infonavit(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->x = new stdClass();
        $columnas->y = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;


        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Producto Infonavit';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_plazo_credito_sc(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_plazo_credito_sc(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->x = new stdClass();
        $columnas->y = new stdClass();

        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;


        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Plazo Credito';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_persona_discapacidad(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_persona_discapacidad(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_base = $add_colums;

        $columnas = new stdClass();
        $columnas->x = new stdClass();
        $columnas->y = new stdClass();
        $add_colums = $init->add_columns(campos: $columnas,table:  __FUNCTION__);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums_entidad = $add_colums;

        $adm_menu_descripcion = 'Parametros Infonavit';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Persona Discapacidad';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_parentesco(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $this->_add_inm_parentesco(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Clientes';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Parentesco';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }


        return $out;

    }

    private function inm_condicion_vivienda(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_condicion_vivienda(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }

        $out->create = $create;

        $adm_menu_descripcion = 'Ubicaciones';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Condicion Vivienda';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;

    }

    private function instala_rel_agente(PDO $link, string $tabla, string $entidad, string $etiqueta): array|stdClass
    {
        $init = new _instalacion(link: $link);
        $out = new stdClass();
        $out->create = $init->create_table_new(table: $tabla);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al crear tabla '.$tabla, data: $out->create);
        }

        $foraneas = array('com_agente_id' => new stdClass(), $entidad.'_id' => new stdClass());
        $out->foraneas = $init->foraneas(foraneas: $foraneas, table: $tabla);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al agregar foraneas de '.$tabla, data: $out->foraneas);
        }

        $out->acl = (new _adm())->integra_acl(adm_menu_descripcion: 'Clientes',
            adm_namespace_name: 'gamboamartin/inmuebles', adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: $tabla, adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles', etiqueta_label: $etiqueta, link: $link);
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error al configurar permisos de '.$tabla, data: $out->acl);
        }
        return $out;
    }

    final public function instala(PDO $link): array|stdClass
    {
        $out = new stdClass();

        foreach (array(
            'inm_rel_agente_proveedor' => array('gt_proveedor', 'Agente proveedor'),
            'inm_rel_agente_empleado' => array('em_empleado', 'Agente empleado')
        ) as $tabla => [$entidad, $etiqueta]) {
            $resultado = $this->instala_rel_agente(link: $link, tabla: $tabla, entidad: $entidad, etiqueta: $etiqueta);
            if (errores::$error) {
                return (new errores())->error(mensaje: 'Error al instalar '.$tabla, data: $resultado);
            }
            $out->$tabla = $resultado;
        }

        $inm_notaria = $this->inm_notaria(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_notaria', data:  $inm_notaria);
        }
        $out->inm_notaria = $inm_notaria;

        $inm_sindicato = $this->inm_sindicato(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_sindicato', data:  $inm_sindicato);
        }
        $out->inm_sindicato = $inm_sindicato;

        $inm_prototipo = $this->inm_prototipo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_prototipo', data:  $inm_prototipo);
        }
        $out->inm_prototipo = $inm_prototipo;
        
        $inm_complemento = $this->inm_complemento(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_complemento', data:  $inm_complemento);
        }
        $out->inm_complemento = $inm_complemento;

        $inm_comprador_etapa = $this->inm_comprador_etapa(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_comprador_etapa', data:  $inm_comprador_etapa);
        }
        $out->inm_comprador_etapa = $inm_comprador_etapa;

        $inm_comprador_proceso = $this->inm_comprador_proceso(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_comprador_proceso', data:  $inm_comprador_proceso);
        }
        $out->inm_comprador_proceso = $inm_comprador_proceso;

        $inm_conf_docs_prospecto = $this->inm_conf_docs_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_conf_docs_prospecto', data:  $inm_conf_docs_prospecto);
        }
        $out->inm_conf_docs_prospecto = $inm_conf_docs_prospecto;

        $inm_conf_docs_prospecto_ubicacion = $this->inm_conf_docs_prospecto_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_conf_docs_prospecto_ubicacion', data:  $inm_conf_docs_prospecto_ubicacion);
        }
        $out->inm_conf_docs_prospecto_ubicacion = $inm_conf_docs_prospecto_ubicacion;

        $inm_conf_institucion_campo = $this->inm_conf_institucion_campo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_conf_institucion_campo', data:  $inm_conf_institucion_campo);
        }
        $out->inm_conf_institucion_campo = $inm_conf_institucion_campo;

        $inm_conf_empresa = $this->inm_conf_empresa(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_conf_empresa', data:  $inm_conf_empresa);
        }
        $out->inm_conf_empresa = $inm_conf_empresa;

        $inm_conyuge = $this->inm_conyuge(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_conyuge', data:  $inm_conyuge);
        }
        $out->inm_conyuge = $inm_conyuge;

        $inm_costo = $this->inm_costo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_costo', data:  $inm_costo);
        }
        $out->inm_costo = $inm_costo;

        $inm_doc_comprador = $this->inm_doc_comprador(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_doc_comprador', data:  $inm_doc_comprador);
        }
        $out->inm_doc_comprador = $inm_doc_comprador;

        $inm_doc_prospecto = $this->inm_doc_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_doc_prospecto', data:  $inm_doc_prospecto);
        }
        $out->inm_doc_prospecto = $inm_doc_prospecto;

        $inm_doc_prospecto_ubicacion = $this->inm_doc_prospecto_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_doc_prospecto_ubicacion', data:  $inm_doc_prospecto_ubicacion);
        }
        $out->inm_doc_prospecto_ubicacion = $inm_doc_prospecto_ubicacion;

        $inm_estado_civil = $this->inm_estado_civil(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_estado_civil', data:  $inm_estado_civil);
        }
        $out->inm_estado_civil = $inm_estado_civil;

        $inm_institucion_hipotecaria = $this->inm_institucion_hipotecaria(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_institucion_hipotecaria', data:  $inm_institucion_hipotecaria);
        }
        $out->inm_institucion_hipotecaria = $inm_institucion_hipotecaria;

        $inm_nacionalidad = $this->inm_nacionalidad(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_nacionalidad', data:  $inm_nacionalidad);
        }
        $out->inm_nacionalidad = $inm_nacionalidad;

        $inm_ocupacion = $this->inm_ocupacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_ocupacion', data:  $inm_ocupacion);
        }
        $out->inm_ocupacion = $inm_ocupacion;

        $inm_opinion_valor = $this->inm_opinion_valor(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_opinion_valor', data:  $inm_opinion_valor);
        }
        $out->inm_opinion_valor = $inm_opinion_valor;

        $inm_precio = $this->inm_precio(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_precio', data:  $inm_precio);
        }
        $out->inm_precio = $inm_precio;

        $inm_valuador = $this->inm_valuador(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_valuador', data:  $inm_valuador);
        }
        $out->inm_valuador = $inm_valuador;

        $inm_ubicacion_etapa = $this->inm_ubicacion_etapa(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_ubicacion_etapa', data:  $inm_ubicacion_etapa);
        }
        $out->inm_ubicacion_etapa = $inm_ubicacion_etapa;

        $inm_ubicacion = $this->inm_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_ubicacion', data:  $inm_ubicacion);
        }
        $out->inm_ubicacion = $inm_ubicacion;

        $inm_tipo_inmobiliaria = $this->inm_tipo_inmobiliaria(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_inmobiliaria', data:  $inm_tipo_inmobiliaria);
        }
        $out->inm_tipo_inmobiliaria = $inm_tipo_inmobiliaria;

        $inm_tipo_discapacidad = $this->inm_tipo_discapacidad(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_discapacidad', data:  $inm_tipo_discapacidad);
        }
        $out->inm_tipo_discapacidad = $inm_tipo_discapacidad;

        $inm_tipo_credito = $this->inm_tipo_credito(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_credito', data:  $inm_tipo_credito);
        }
        $out->inm_tipo_credito = $inm_tipo_credito;


        $inm_tipo_concepto = $this->inm_tipo_concepto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_concepto', data:  $inm_tipo_concepto);
        }
        $out->inm_tipo_concepto = $inm_tipo_concepto;

        $inm_tipo_comision = $this->inm_tipo_comision(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_comision', data:  $inm_tipo_comision);
        }
        $out->inm_tipo_comision = $inm_tipo_comision;

        $inm_status_periodo_comision = $this->inm_status_periodo_comision(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_status_periodo_comision',
                data: $inm_status_periodo_comision);
        }
        $out->inm_status_periodo_comision = $inm_status_periodo_comision;

        $inm_conf_comision = $this->inm_conf_comision(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_conf_comision', data: $inm_conf_comision);
        }
        $out->inm_conf_comision = $inm_conf_comision;

        $inm_conf_comision_empleado = $this->instala_crud_comision(link: $link,
            tabla: 'inm_conf_comision_empleado', etiqueta: 'Configuracion de Comision y Empleado',
            foraneas: array('em_empleado_id', 'inm_conf_comision_id'),
            textos: array('cadena_cliente', 'cadena_ubicacion'));
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_conf_comision_empleado',
                data: $inm_conf_comision_empleado);
        }
        $out->inm_conf_comision_empleado = $inm_conf_comision_empleado;

        $inm_periodo_comision = $this->inm_periodo_comision(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_periodo_comision', data: $inm_periodo_comision);
        }
        $out->inm_periodo_comision = $inm_periodo_comision;

        $inm_status_comision = $this->instala_crud_comision(link: $link, tabla: 'inm_status_comision',
            etiqueta: 'Estatus de Comision');
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error integrar inm_status_comision', data: $inm_status_comision);
        }
        $out->inm_status_comision = $inm_status_comision;

        $inm_comision = $this->instala_crud_comision(link: $link, tabla: 'inm_comision', etiqueta: 'Comision',
            foraneas: array('em_empleado_id', 'inm_periodo_comision_id', 'inm_conf_comision_id',
                'inm_status_comision_id'), importes: array('base_comision', 'monto_pago'));
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error integrar inm_comision', data: $inm_comision);
        }
        $out->inm_comision = $inm_comision;

        $inm_rel_comision_ubicacion = $this->instala_crud_comision(link: $link, tabla: 'inm_rel_comision_ubicacion',
            etiqueta: 'Comision y Ubicacion', foraneas: array('inm_comision_id', 'inm_ubicacion_id'));
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error integrar inm_rel_comision_ubicacion',
                data: $inm_rel_comision_ubicacion);
        }
        $out->inm_rel_comision_ubicacion = $inm_rel_comision_ubicacion;

        $inm_tipo_beneficiario = $this->inm_tipo_beneficiario(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_beneficiario', data:  $inm_tipo_beneficiario);
        }
        $out->inm_tipo_beneficiario = $inm_tipo_beneficiario;

        $inm_rel_ubi_comp = $this->inm_rel_ubi_comp(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_rel_ubi_comp', data:  $inm_rel_ubi_comp);
        }
        $out->inm_rel_ubi_comp = $inm_rel_ubi_comp;

        $inm_rel_conyuge_prospecto_ubicacion = $this->inm_rel_conyuge_prospecto_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_rel_conyuge_prospecto_ubicacion', data:  $inm_rel_conyuge_prospecto_ubicacion);
        }
        $out->inm_rel_conyuge_prospecto_ubicacion = $inm_rel_conyuge_prospecto_ubicacion;

        $inm_rel_conyuge_prospecto = $this->inm_rel_conyuge_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_rel_conyuge_prospecto', data:  $inm_rel_conyuge_prospecto);
        }
        $out->inm_rel_conyuge_prospecto = $inm_rel_conyuge_prospecto;

        $inm_rel_comprador_com_cliente = $this->inm_rel_comprador_com_cliente(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_rel_comprador_com_cliente', data:  $inm_rel_comprador_com_cliente);
        }
        $out->inm_rel_comprador_com_cliente = $inm_rel_comprador_com_cliente;

        $inm_rel_co_acred = $this->inm_rel_co_acred(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_rel_co_acred', data:  $inm_rel_co_acred);
        }
        $out->inm_rel_co_acred = $inm_rel_co_acred;

        $inm_referencia = $this->inm_referencia(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_referencia', data:  $inm_referencia);
        }
        $out->inm_referencia = $inm_referencia;

        $inm_referencia_prospecto = $this->inm_referencia_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_referencia_prospecto', data:  $inm_referencia_prospecto);
        }
        $out->inm_referencia_prospecto = $inm_referencia_prospecto;

        $inm_prospecto_ubicacion_proceso = $this->inm_prospecto_ubicacion_proceso(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_prospecto_ubicacion_proceso', data:  $inm_prospecto_ubicacion_proceso);
        }
        $out->inm_prospecto_ubicacion_proceso = $inm_prospecto_ubicacion_proceso;

        $inm_prospecto_proceso = $this->inm_prospecto_proceso(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_prospecto_proceso', data:  $inm_prospecto_proceso);
        }
        $out->inm_prospecto_proceso = $inm_prospecto_proceso;

        $inm_prospecto_proceso = $this->inm_prospecto_proceso(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_prospecto_proceso', data:  $inm_prospecto_proceso);
        }
        $out->inm_prospecto_proceso = $inm_prospecto_proceso;

        $inm_producto_infonavit = $this->inm_producto_infonavit(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_producto_infonavit', data:  $inm_producto_infonavit);
        }
        $out->inm_producto_infonavit = $inm_producto_infonavit;

        $inm_plazo_credito_sc = $this->inm_plazo_credito_sc(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_plazo_credito_sc', data:  $inm_plazo_credito_sc);
        }
        $out->inm_plazo_credito_sc = $inm_plazo_credito_sc;

        $inm_persona_discapacidad = $this->inm_persona_discapacidad(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_persona_discapacidad', data:  $inm_persona_discapacidad);
        }
        $out->inm_persona_discapacidad = $inm_persona_discapacidad;

        $inm_parentesco = $this->inm_parentesco(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_parentesco', data:  $inm_parentesco);
        }
        $out->inm_parentesco = $inm_parentesco;

        $inm_concepto = $this->inm_concepto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_concepto', data:  $inm_concepto);
        }
        $out->inm_concepto = $inm_concepto;

        $inm_conf_presupuesto_costo = $this->inm_conf_presupuesto_costo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_conf_presupuesto_costo', data:  $inm_conf_presupuesto_costo);
        }
        $out->inm_conf_presupuesto_costo = $inm_conf_presupuesto_costo;

        $inm_presupuesto_costo = $this->inm_presupuesto_costo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_presupuesto_costo', data:  $inm_presupuesto_costo);
        }
        $out->inm_presupuesto_costo = $inm_presupuesto_costo;

        $inm_pago_costo = $this->inm_pago_costo(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_pago_costo', data:  $inm_pago_costo);
        }
        $out->inm_pago_costo = $inm_pago_costo;

        $inm_estado_vivienda = $this->inm_estado_vivienda(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_estado_vivienda', data:  $inm_estado_vivienda);
        }
        $out->inm_estado_vivienda = $inm_estado_vivienda;

        $inm_attr_tipo_credito = $this->inm_attr_tipo_credito(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_attr_tipo_credito', data:  $inm_attr_tipo_credito);
        }
        $out->inm_attr_tipo_credito = $inm_attr_tipo_credito;

        $inm_beneficiario = $this->inm_beneficiario(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_beneficiario', data:  $inm_beneficiario);
        }
        $out->inm_beneficiario = $inm_beneficiario;

        $inm_co_acreditado = $this->inm_co_acreditado(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_co_acreditado', data:  $inm_co_acreditado);
        }
        $out->inm_co_acreditado = $inm_co_acreditado;
        
        $inm_condicion_vivienda = $this->inm_condicion_vivienda(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_condicion_vivienda', data:  $inm_condicion_vivienda);
        }
        $out->inm_condicion_vivienda = $inm_condicion_vivienda;

        $inm_prospecto = $this->inm_prospecto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_prospecto', data:  $inm_prospecto);
        }
        $out->inm_prospecto = $inm_prospecto;

        $inm_prospecto_ubicacion = $this->inm_prospecto_ubicacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_prospecto_ubicacion', data:  $inm_prospecto_ubicacion);
        }
        $out->inm_prospecto_ubicacion = $inm_prospecto_ubicacion;

        $inm_comprador = $this->inm_comprador(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_comprador', data:  $inm_comprador);
        }
        $out->inm_comprador = $inm_comprador;

        $inm_rel_comision_comprador = $this->instala_crud_comision(link: $link, tabla: 'inm_rel_comision_comprador',
            etiqueta: 'Comision y Comprador', foraneas: array('inm_comision_id', 'inm_comprador_id'));
        if (errores::$error) {
            return (new errores())->error(mensaje: 'Error integrar inm_rel_comision_comprador',
                data: $inm_rel_comision_comprador);
        }
        $out->inm_rel_comision_comprador = $inm_rel_comision_comprador;

        $inm_rel_prospecto_cliente = $this->inm_rel_prospecto_cliente(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_rel_prospecto_cliente', data:  $inm_rel_prospecto_cliente);
        }
        $out->inm_rel_prospecto_cliente = $inm_rel_prospecto_cliente;

        // === MÓDULO FINANCIERO ===

        $inm_categoria_financiera = $this->inm_categoria_financiera(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_categoria_financiera', data:  $inm_categoria_financiera);
        }
        $out->inm_categoria_financiera = $inm_categoria_financiera;

        $inm_tipo_movimiento = $this->inm_tipo_movimiento(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_movimiento', data:  $inm_tipo_movimiento);
        }
        $out->inm_tipo_movimiento = $inm_tipo_movimiento;

        $inm_presupuesto = $this->inm_presupuesto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_presupuesto', data:  $inm_presupuesto);
        }
        $out->inm_presupuesto = $inm_presupuesto;

        $inm_mov_real = $this->inm_mov_real(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_mov_real', data:  $inm_mov_real);
        }
        $out->inm_mov_real = $inm_mov_real;

        $inm_rel_usuario_emisor = $this->inm_rel_usuario_emisor(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_rel_usuario_emisor', data:  $inm_rel_usuario_emisor);
        }
        $out->inm_rel_usuario_emisor = $inm_rel_usuario_emisor;

        // === MÓDULO LLAVES Y REPARACIONES ===

        $inm_responsable = $this->inm_responsable(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_responsable', data:  $inm_responsable);
        }
        $out->inm_responsable = $inm_responsable;

        $inm_llave = $this->inm_llave(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_llave', data:  $inm_llave);
        }
        $out->inm_llave = $inm_llave;

        $inm_llave_control = $this->inm_llave_control(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_llave_control', data:  $inm_llave_control);
        }
        $out->inm_llave_control = $inm_llave_control;

        $inm_reparacion = $this->inm_reparacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_reparacion', data:  $inm_reparacion);
        }
        $out->inm_reparacion = $inm_reparacion;

        // SAT — Descarga Masiva
        $inm_sat_cer = $this->inm_sat_cer(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_sat_cer', data: $inm_sat_cer);
        }
        $out->inm_sat_cer = $inm_sat_cer;

        $inm_sat_key = $this->inm_sat_key(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_sat_key', data: $inm_sat_key);
        }
        $out->inm_sat_key = $inm_sat_key;

        $inm_sat_solicitud = $this->inm_sat_solicitud(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_sat_solicitud', data: $inm_sat_solicitud);
        }
        $out->inm_sat_solicitud = $inm_sat_solicitud;

        $inm_sat_paquete = $this->inm_sat_paquete(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_sat_paquete', data: $inm_sat_paquete);
        }
        $out->inm_sat_paquete = $inm_sat_paquete;

        $inm_tipo_venta = $this->inm_tipo_venta(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_venta', data: $inm_tipo_venta);
        }
        $out->inm_tipo_venta = $inm_tipo_venta;

        $inm_tipo_compra = $this->inm_tipo_compra(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error integrar inm_tipo_compra', data: $inm_tipo_compra);
        }
        $out->inm_tipo_compra = $inm_tipo_compra;

        return $out;

    }

    // =====================================================
    // MÓDULO FINANCIERO — Métodos de creación de tablas
    // =====================================================

    private function _add_inm_categoria_financiera(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_categoria_financiera');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->cuenta_contable = new stdClass();
        $columnas->cuenta_contable->default = '';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_categoria_financiera');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums = $add_colums;

        return $out;
    }

    private function inm_categoria_financiera(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_categoria_financiera(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Finanzas';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Categoria Financiera';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

    private function _add_inm_tipo_movimiento(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_movimiento');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->es_ingreso = new stdClass();
        $columnas->es_ingreso->default = 'activo';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_tipo_movimiento');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums = $add_colums;

        return $out;
    }

    private function inm_tipo_movimiento(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_tipo_movimiento(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Finanzas';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Tipo de Movimiento';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

    private function _add_inm_presupuesto(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_presupuesto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $campos_new = array('monto_proyectado');
        $columnas = $init->campos_double(campos: $columnas, campos_new: $campos_new);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar campo double', data:  $columnas);
        }

        $columnas->anio = new stdClass();
        $columnas->anio->default = '2026';

        $columnas->mes = new stdClass();
        $columnas->mes->default = '1';

        $columnas->es_ingreso = new stdClass();
        $columnas->es_ingreso->default = 'activo';

        $columnas->observaciones = new stdClass();
        $columnas->observaciones->tipo_dato = 'TEXT';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_presupuesto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums = $add_colums;

        $foraneas = array();
        $foraneas['inm_categoria_financiera_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_presupuesto');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_presupuesto(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_presupuesto(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Finanzas';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Presupuesto';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'comparativa',
            adm_seccion_descripcion: __FUNCTION__, es_view: 'activo', icono: 'bi bi-bar-chart-fill', link: $link,
            lista: 'activo', titulo: 'Comparativa');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion', data: $alta_accion);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'dashboard',
            adm_seccion_descripcion: __FUNCTION__, es_view: 'activo', icono: 'bi bi-speedometer2', link: $link,
            lista: 'activo', titulo: 'Dashboard');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion', data: $alta_accion);
        }

        return $out;
    }

    private function _add_inm_rel_usuario_emisor(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_rel_usuario_emisor');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $foraneas = array();
        $foraneas['adm_usuario_id'] = new stdClass();
        $foraneas['not_emisor_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_rel_usuario_emisor');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_rel_usuario_emisor(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_rel_usuario_emisor(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: 'Generales',
            adm_namespace_name: 'gamboamartin/inmuebles', adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles', etiqueta_label: 'Relacion Usuario Emisor', link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

    private function _add_inm_mov_real(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_mov_real');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $campos_new = array('monto');
        $columnas = $init->campos_double(campos: $columnas, campos_new: $campos_new);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar campo double', data:  $columnas);
        }

        $columnas->fecha = new stdClass();
        $columnas->fecha->tipo_dato = 'DATE';
        $columnas->fecha->default = '1900-01-01';

        $columnas->anio = new stdClass();
        $columnas->anio->default = '2026';

        $columnas->mes = new stdClass();
        $columnas->mes->default = '1';

        $columnas->es_ingreso = new stdClass();
        $columnas->es_ingreso->default = 'activo';

        $columnas->referencia = new stdClass();
        $columnas->referencia->default = 'SIN REF';

        $columnas->observaciones = new stdClass();
        $columnas->observaciones->tipo_dato = 'TEXT';

        $columnas->inm_ubicacion_id_opt = new stdClass();
        $columnas->inm_ubicacion_id_opt->default = '0';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_mov_real');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums = $add_colums;

        $foraneas = array();
        $foraneas['inm_categoria_financiera_id'] = new stdClass();
        $foraneas['inm_tipo_movimiento_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_mov_real');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_mov_real(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_mov_real(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Finanzas';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Movimientos Reales';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        $alta_accion = (new _adm())->inserta_accion_base(adm_accion_descripcion: 'reporte_mensual',
            adm_seccion_descripcion: __FUNCTION__, es_view: 'activo', icono: 'bi bi-journal-text', link: $link,
            lista: 'activo', titulo: 'Reporte Mensual');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al insertar accion', data: $alta_accion);
        }

        return $out;

    }

    // =====================================================
    // MÓDULO LLAVES Y REPARACIONES — Métodos de creación de tablas
    // =====================================================

    private function _add_inm_responsable(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_responsable');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->tipo = new stdClass();
        $columnas->tipo->default = '';

        $columnas->telefono = new stdClass();
        $columnas->telefono->default = '';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_responsable');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums = $add_colums;

        return $out;
    }

    private function inm_responsable(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_responsable(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Mantenimiento';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Responsables';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

    private function _add_inm_llave(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_llave');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->activo = new stdClass();
        $columnas->activo->default = '1';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_llave');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums = $add_colums;

        $foraneas = array();
        $foraneas['inm_ubicacion_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_llave');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_llave(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_llave(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Mantenimiento';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Llaves';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

    private function _add_inm_llave_control(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_llave_control');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->responsable_id = new stdClass();
        $columnas->responsable_id->default = '0';

        $columnas->fecha_entrega = new stdClass();
        $columnas->fecha_entrega->tipo_dato = 'DATETIME';
        $columnas->fecha_entrega->default = '1900-01-01 00:00:00';

        $columnas->fecha_devolucion = new stdClass();
        $columnas->fecha_devolucion->tipo_dato = 'DATETIME';
        $columnas->fecha_devolucion->es_nulo = true;

        $columnas->observaciones = new stdClass();
        $columnas->observaciones->tipo_dato = 'TEXT';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_llave_control');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums = $add_colums;

        $foraneas = array();
        $foraneas['inm_llave_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_llave_control');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_llave_control(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_llave_control(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Mantenimiento';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Control de Llaves';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

    private function _add_inm_reparacion(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_reparacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->responsable_id = new stdClass();
        $columnas->responsable_id->default = '0';

        $columnas->fecha_inicio = new stdClass();
        $columnas->fecha_inicio->tipo_dato = 'DATETIME';
        $columnas->fecha_inicio->default = '1900-01-01 00:00:00';

        $columnas->fecha_fin = new stdClass();
        $columnas->fecha_fin->tipo_dato = 'DATETIME';
        $columnas->fecha_fin->es_nulo = true;

        $columnas->estatus = new stdClass();
        $columnas->estatus->default = 'pendiente';

        $columnas->observaciones = new stdClass();
        $columnas->observaciones->tipo_dato = 'TEXT';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_reparacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas', data:  $add_colums);
        }
        $out->add_colums = $add_colums;

        $foraneas = array();
        $foraneas['inm_ubicacion_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_reparacion');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea', data:  $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_reparacion(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_reparacion(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Mantenimiento';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'Reparaciones';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

    // =========================================================================
    // SAT — Descarga Masiva
    // =========================================================================

    private function _add_inm_sat_cer(PDO $link): array|stdClass
    {
        $out  = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_sat_cer');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla inm_sat_cer', data: $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->rfc = new stdClass();

        $columnas->descripcion = new stdClass();

        $columnas->ruta_certificado = new stdClass();

        $columnas->numero_serie = new stdClass();
        $columnas->numero_serie->default = '';

        $columnas->fecha_inicio_vigencia = new stdClass();
        $columnas->fecha_inicio_vigencia->tipo_dato = 'DATE';
        $columnas->fecha_inicio_vigencia->default   = '1900-01-01';

        $columnas->fecha_fin_vigencia = new stdClass();
        $columnas->fecha_fin_vigencia->tipo_dato = 'DATE';
        $columnas->fecha_fin_vigencia->default   = '1900-01-01';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_sat_cer');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas inm_sat_cer', data: $add_colums);
        }
        $out->add_colums = $add_colums;

        return $out;
    }

    private function inm_sat_cer(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_sat_cer(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla inm_sat_cer', data: $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(
            adm_menu_descripcion: 'SAT Descarga Masiva',
            adm_namespace_name: 'gamboamartin/inmuebles',
            adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__,
            adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles',
            etiqueta_label: 'Certificados SAT (.cer)',
            link: $link
        );
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl inm_sat_cer', data: $acl);
        }
        $out->acl = $acl;

        return $out;
    }

    private function _add_inm_sat_key(PDO $link): array|stdClass
    {
        $out  = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_sat_key');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla inm_sat_key', data: $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->descripcion = new stdClass();

        $columnas->ruta_llave = new stdClass();

        $columnas->contrasenia = new stdClass();
        $columnas->contrasenia->default = '';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_sat_key');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas inm_sat_key', data: $add_colums);
        }
        $out->add_colums = $add_colums;

        $foraneas = array();
        $foraneas['inm_sat_cer_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_sat_key');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea inm_sat_key', data: $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_sat_key(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_sat_key(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla inm_sat_key', data: $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(
            adm_menu_descripcion: 'SAT Descarga Masiva',
            adm_namespace_name: 'gamboamartin/inmuebles',
            adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__,
            adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles',
            etiqueta_label: 'Llaves Privadas SAT (.key)',
            link: $link
        );
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl inm_sat_key', data: $acl);
        }
        $out->acl = $acl;

        return $out;
    }

    private function _add_inm_sat_solicitud(PDO $link): array|stdClass
    {
        $out  = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_sat_solicitud');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla inm_sat_solicitud', data: $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->tipo_solicitud = new stdClass();
        $columnas->tipo_solicitud->default = 'CFDI';

        $columnas->tipo_descarga = new stdClass();
        $columnas->tipo_descarga->default = 'Recibidos';

        $columnas->tipo_comprobante = new stdClass();
        $columnas->tipo_comprobante->default = '';

        $columnas->rfc_tercero = new stdClass();
        $columnas->rfc_tercero->default = '';

        $columnas->fecha_inicio_periodo = new stdClass();
        $columnas->fecha_inicio_periodo->tipo_dato = 'DATE';
        $columnas->fecha_inicio_periodo->default   = '1900-01-01';

        $columnas->fecha_fin_periodo = new stdClass();
        $columnas->fecha_fin_periodo->tipo_dato = 'DATE';
        $columnas->fecha_fin_periodo->default   = '1900-01-01';

        $columnas->uuid_solicitud = new stdClass();
        $columnas->uuid_solicitud->default = '';

        $columnas->estatus = new stdClass();
        $columnas->estatus->default = 'Aceptada';

        $columnas->total_solicitudes = new stdClass();
        $columnas->total_solicitudes->tipo_dato = 'INT';
        $columnas->total_solicitudes->default   = '0';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_sat_solicitud');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas inm_sat_solicitud', data: $add_colums);
        }
        $out->add_colums = $add_colums;

        $foraneas = array();
        $foraneas['inm_sat_cer_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_sat_solicitud');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea inm_sat_solicitud', data: $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_sat_solicitud(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_sat_solicitud(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla inm_sat_solicitud', data: $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(
            adm_menu_descripcion: 'SAT Descarga Masiva',
            adm_namespace_name: 'gamboamartin/inmuebles',
            adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__,
            adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles',
            etiqueta_label: 'Solicitudes Descarga Masiva SAT',
            link: $link
        );
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl inm_sat_solicitud', data: $acl);
        }
        $out->acl = $acl;

        return $out;
    }

    private function _add_inm_sat_paquete(PDO $link): array|stdClass
    {
        $out  = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_sat_paquete');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla inm_sat_paquete', data: $create);
        }
        $out->create = $create;

        $columnas = new stdClass();

        $columnas->id_paquete = new stdClass();
        $columnas->id_paquete->default = '';

        $columnas->ruta_archivo = new stdClass();
        $columnas->ruta_archivo->default = '';

        $columnas->total_cfdi = new stdClass();
        $columnas->total_cfdi->tipo_dato = 'INT';
        $columnas->total_cfdi->default   = '0';

        $columnas->estatus = new stdClass();
        $columnas->estatus->default = 'pendiente';

        $add_colums = $init->add_columns(campos: $columnas, table: 'inm_sat_paquete');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar columnas inm_sat_paquete', data: $add_colums);
        }
        $out->add_colums = $add_colums;

        $foraneas = array();
        $foraneas['inm_sat_solicitud_id'] = new stdClass();

        $result = $init->foraneas(foraneas: $foraneas, table: 'inm_sat_paquete');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al ajustar foranea inm_sat_paquete', data: $result);
        }
        $out->foraneas = $result;

        return $out;
    }

    private function inm_sat_paquete(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_sat_paquete(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla inm_sat_paquete', data: $create);
        }
        $out->create = $create;

        $acl = (new _adm())->integra_acl(
            adm_menu_descripcion: 'SAT Descarga Masiva',
            adm_namespace_name: 'gamboamartin/inmuebles',
            adm_namespace_descripcion: 'gamboa.martin/inmuebles',
            adm_seccion_descripcion: __FUNCTION__,
            adm_seccion_pertenece_descripcion: 'inmuebles',
            adm_sistema_descripcion: 'inmuebles',
            etiqueta_label: 'Paquetes Descarga Masiva SAT',
            link: $link
        );
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl inm_sat_paquete', data: $acl);
        }
        $out->acl = $acl;

        return $out;
    }

    private function _add_inm_tipo_venta(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_venta');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function inm_tipo_venta(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_tipo_venta(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Ventas';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'tipo venta';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

    private function _add_inm_tipo_compra(PDO $link): array|stdClass
    {
        $out = new stdClass();
        $init = (new _instalacion(link: $link));

        $create = $init->create_table_new(table: 'inm_tipo_compra');
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        return $out;
    }

    private function inm_tipo_compra(PDO $link): array|stdClass
    {
        $out = new stdClass();

        $create = $this->_add_inm_tipo_compra(link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al agregar tabla', data:  $create);
        }
        $out->create = $create;

        $adm_menu_descripcion = 'Compras';
        $adm_sistema_descripcion = 'inmuebles';
        $etiqueta_label = 'tipo compra';
        $adm_seccion_pertenece_descripcion = 'inmuebles';
        $adm_namespace_descripcion = 'gamboa.martin/inmuebles';
        $adm_namespace_name = 'gamboamartin/inmuebles';

        $acl = (new _adm())->integra_acl(adm_menu_descripcion: $adm_menu_descripcion,
            adm_namespace_name: $adm_namespace_name, adm_namespace_descripcion: $adm_namespace_descripcion,
            adm_seccion_descripcion: __FUNCTION__, adm_seccion_pertenece_descripcion: $adm_seccion_pertenece_descripcion,
            adm_sistema_descripcion: $adm_sistema_descripcion, etiqueta_label: $etiqueta_label, link: $link);
        if(errores::$error){
            return (new errores())->error(mensaje: 'Error al obtener acl', data:  $acl);
        }

        return $out;
    }

}
