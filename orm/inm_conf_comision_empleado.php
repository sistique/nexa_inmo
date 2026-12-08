<?php

namespace gamboamartin\inmuebles\models;

use base\orm\_modelo_parent;
use gamboamartin\errores\errores;
use PDO;
use stdClass;

class inm_conf_comision_empleado extends _modelo_parent
{
    public function __construct(PDO $link)
    {
        $tabla = 'inm_conf_comision_empleado';
        $columnas = array(
            $tabla => false,
            'em_empleado' => $tabla,
            'inm_conf_comision' => $tabla,
            'inm_tipo_comision' => 'inm_conf_comision',
        );
        $campos_obligatorios = array('em_empleado_id', 'inm_conf_comision_id');

        parent::__construct(link: $link, tabla: $tabla, campos_obligatorios: $campos_obligatorios,
            columnas: $columnas, atributos_criticos: $campos_obligatorios);

        $this->NAMESPACE = __NAMESPACE__;
        $this->etiqueta = 'Configuracion de Comision y Empleado';
    }

    public function alta_bd(array $keys_integra_ds = array('codigo', 'descripcion')): array|stdClass
    {
        $valida = $this->validacion->valida_ids(keys: array('em_empleado_id', 'inm_conf_comision_id'),
            registro: $this->registro);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al validar relacion', data: $valida);
        }

        $this->registro['cadena_cliente'] = $this->registro['cadena_cliente'] ?? '';
        $this->registro['cadena_ubicacion'] = $this->registro['cadena_ubicacion'] ?? '';

        if (!isset($this->registro['descripcion'])) {
            $this->registro['descripcion'] = $this->registro['em_empleado_id'] . ' ' .
                $this->registro['inm_conf_comision_id'];
        }

        $resultado = parent::alta_bd(keys_integra_ds: $keys_integra_ds);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al insertar relacion', data: $resultado);
        }
        return $resultado;
    }

    public function modifica_bd(array $registro, int $id, bool $reactiva = false,
                                array $keys_integra_ds = array('codigo', 'descripcion')): array|stdClass
    {
        $ids = array('em_empleado_id', 'inm_conf_comision_id');
        if (array_key_exists('em_empleado_id', $registro) || array_key_exists('inm_conf_comision_id', $registro)) {
            if (!isset($registro['em_empleado_id']) || !isset($registro['inm_conf_comision_id'])) {
                $anterior = $this->registro(registro_id: $id, columnas_en_bruto: true, retorno_obj: true);
                if (errores::$error) {
                    return $this->error->error(mensaje: 'Error al obtener relacion', data: $anterior);
                }
                $registro += array('em_empleado_id' => $anterior->em_empleado_id,
                    'inm_conf_comision_id' => $anterior->inm_conf_comision_id);
            }

            $valida = $this->validacion->valida_ids(keys: $ids, registro: $registro);
            if (errores::$error) {
                return $this->error->error(mensaje: 'Error al validar relacion', data: $valida);
            }
            $registro['descripcion'] = $registro['em_empleado_id'] . ' ' . $registro['inm_conf_comision_id'];
            $registro['codigo'] = $registro['descripcion'];
        }

        $resultado = parent::modifica_bd(registro: $registro, id: $id, reactiva: $reactiva,
            keys_integra_ds: $keys_integra_ds);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al modificar relacion', data: $resultado);
        }
        return $resultado;
    }
}
