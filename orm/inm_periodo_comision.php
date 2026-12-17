<?php

namespace gamboamartin\inmuebles\models;

use base\orm\_modelo_parent;
use gamboamartin\errores\errores;
use gamboamartin\nomina\models\em_empleado;
use PDO;
use stdClass;

class inm_periodo_comision extends _modelo_parent
{
    public function __construct(PDO $link)
    {
        $tabla = 'inm_periodo_comision';
        $columnas = array(
            $tabla => false,
            'inm_tipo_comision' => $tabla,
            'inm_status_periodo_comision' => $tabla
        );
        $campos_obligatorios = array(
            'fecha_inicial',
            'fecha_final',
            'fecha_pago',
            'inm_tipo_comision_id',
            'inm_status_periodo_comision_id'
        );
        $atributos_criticos = $campos_obligatorios;

        parent::__construct(
            link: $link,
            tabla: $tabla,
            campos_obligatorios: $campos_obligatorios,
            columnas: $columnas,
            atributos_criticos: $atributos_criticos
        );

        $this->NAMESPACE = __NAMESPACE__;
        $this->etiqueta = 'Periodo de Comision';
    }

    public function alta_bd(array $keys_integra_ds = array('codigo', 'descripcion')): array|stdClass
    {
        $keys = array('fecha_inicial', 'fecha_final', 'fecha_pago');
        $valida = $this->validacion->fechas_in_array(data: $this->registro, keys: $keys);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al validar fechas del periodo', data: $valida);
        }

        $this->registro = $this->integra_descripcion_periodo(registro: $this->registro);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al generar descripcion del periodo', data: $this->registro);
        }

        return parent::alta_bd(keys_integra_ds: $keys_integra_ds);
    }

    public function modifica_bd(
        array $registro,
        int $id,
        bool $reactiva = false,
        array $keys_integra_ds = array('codigo', 'descripcion')
    ): array|stdClass {
        $keys = array('fecha_inicial', 'fecha_final', 'fecha_pago');
        $valida = $this->validacion->fechas_in_array(data: $registro, keys: $keys);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al validar fechas del periodo', data: $valida);
        }

        $registro = $this->integra_descripcion_periodo(registro: $registro);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al generar descripcion del periodo', data: $registro);
        }

        return parent::modifica_bd(
            registro: $registro,
            id: $id,
            reactiva: $reactiva,
            keys_integra_ds: $keys_integra_ds
        );
    }

    /**
     * Concentra por empleado las comisiones del periodo. VENTAS cuenta clientes (inm_rel_comision_comprador)
     * y COMPRAS cuenta ubicaciones (inm_rel_comision_ubicacion).
     */
    public function concentrado(int $inm_periodo_comision_id): array|stdClass
    {
        if ($inm_periodo_comision_id <= 0) {
            return $this->error->error(mensaje: 'Error el id del periodo debe ser mayor a 0',
                data: $inm_periodo_comision_id);
        }

        $periodo = $this->registro(registro_id: $inm_periodo_comision_id);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener periodo', data: $periodo);
        }

        $rel = $this->config_relacion(periodo: $periodo);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener relacion del periodo', data: $rel);
        }
        $tipo = $rel['tipo'];

        $r_empleado = (new em_empleado(link: $this->link))->registros();
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener relacion del periodo', data: $r_empleado);
        }

        $r_comisiones = (new inm_comision(link: $this->link))->filtro_and(filtro:
            array('inm_periodo_comision_id' => $inm_periodo_comision_id));
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener relacion del periodo', data: $r_comisiones);
        }

        $result = new stdClass();
        foreach ($r_empleado as $empleado) {
            $empleado_id = $empleado['em_empleado_id'];
            $n_comisiones = 0;
            $n_relaciones = 0;
            $total_comision = 0.0;
            foreach ($r_comisiones->registros as $comision) {
                if ($comision['em_empleado_id'] === $empleado_id) {
                    $n_comisiones++;
                    $n_relaciones ++;
                    $total_comision += (float)$comision['inm_comision_monto_pago'];
                }
            }
            if ($n_comisiones > 0) {
                $registro = array(
                    'empleado' => implode(' ', array_filter([
                        $empleado['em_empleado_nombre'] ?? null,
                        $empleado['em_empleado_ap'] ?? null,
                        $empleado['em_empleado_am'] ?? null
                    ])),
                    'n_comisiones' => $n_comisiones,
                    'n_relaciones' => $n_relaciones,
                    'total_comision' => $total_comision
                );
                $result->registros[] = $registro;
            }
        }

        $out = new stdClass();
        $out->periodo = $periodo;
        $out->tipo = $tipo;
        $out->etiqueta_relacion = $rel['etiqueta'];
        $out->registros = $result->registros;
        $out->total_comision = $total_comision;
        $out->n_comisiones = $n_comisiones;
        $out->n_relaciones = $n_relaciones;

        return $out;
    }

    /**
     * Detalle de comisiones del periodo agrupado por empleado, un renglon por cliente (VENTAS) o
     * ubicacion (COMPRAS) con su configuracion de comision.
     */
    public function detalle(int $inm_periodo_comision_id): array|stdClass
    {
        if ($inm_periodo_comision_id <= 0) {
            return $this->error->error(mensaje: 'Error el id del periodo debe ser mayor a 0',
                data: $inm_periodo_comision_id);
        }

        $periodo = $this->registro(registro_id: $inm_periodo_comision_id);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener periodo', data: $periodo);
        }

        $rel = $this->config_relacion(periodo: $periodo);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener relacion del periodo', data: $rel);
        }

        $joins = "INNER JOIN inm_comprador ON inm_comprador.id = rel.inm_comprador_id ";
        $nombre = "TRIM(CONCAT_WS(' ', inm_comprador.nombre, inm_comprador.apellido_paterno, ";
        $nombre .= "inm_comprador.apellido_materno))";
        if ($rel['tipo'] === 'COMPRAS') {
            $joins = "INNER JOIN inm_ubicacion ON inm_ubicacion.id = rel.inm_ubicacion_id ";
            $joins .= "LEFT JOIN dp_colonia_postal ON dp_colonia_postal.id = inm_ubicacion.dp_colonia_postal_id ";
            $joins .= "LEFT JOIN dp_colonia ON dp_colonia.id = dp_colonia_postal.dp_colonia_id ";
            $nombre = "TRIM(CONCAT_WS(' ', inm_ubicacion.calle, inm_ubicacion.numero_exterior, ";
            $nombre .= "inm_ubicacion.numero_interior, dp_colonia.descripcion))";
        }

        $consulta = "SELECT em_empleado.id AS em_empleado_id, ";
        $consulta .= "TRIM(CONCAT_WS(' ', em_empleado.nombre, em_empleado.ap, em_empleado.am)) AS empleado, ";
        $consulta .= "inm_comision.id AS inm_comision_id, rel.id AS rel_id, $nombre AS referencia, ";
        $consulta .= "inm_conf_comision.descripcion AS configuracion, inm_tipo_comision.descripcion AS tipo, ";
        $consulta .= "inm_status_comision.descripcion AS status_comision, ";
        $consulta .= "inm_comision.base_comision / n_rel.n AS base_comision, ";
        $consulta .= "inm_comision.monto_pago / n_rel.n AS monto_pago ";
        $consulta .= "FROM inm_comision ";
        $consulta .= "INNER JOIN em_empleado ON em_empleado.id = inm_comision.em_empleado_id ";
        $consulta .= "INNER JOIN inm_conf_comision ON inm_conf_comision.id = inm_comision.inm_conf_comision_id ";
        $consulta .= "INNER JOIN inm_tipo_comision ON inm_tipo_comision.id = inm_conf_comision.inm_tipo_comision_id ";
        $consulta .= "INNER JOIN inm_status_comision ON inm_status_comision.id = inm_comision.inm_status_comision_id ";
        $consulta .= "INNER JOIN $rel[tabla] AS rel ON rel.inm_comision_id = inm_comision.id ";
        $consulta .= "INNER JOIN (SELECT inm_comision_id, COUNT(*) AS n FROM $rel[tabla] GROUP BY inm_comision_id) ";
        $consulta .= "AS n_rel ON n_rel.inm_comision_id = inm_comision.id ";
        $consulta .= $joins;
        $consulta .= "WHERE inm_comision.inm_periodo_comision_id = $inm_periodo_comision_id ";
        $consulta .= "ORDER BY empleado, referencia, rel.id";

        $result = $this->ejecuta_consulta(consulta: $consulta);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al obtener detalle', data: $result);
        }

        $empleados = array();
        $total_comision = 0.0;
        $total_base = 0.0;
        foreach ($result->registros as $registro) {
            $id = $registro['em_empleado_id'];
            if (!isset($empleados[$id])) {
                $empleados[$id] = array('em_empleado_id' => $id, 'empleado' => $registro['empleado'],
                    'registros' => array(), 'total_base' => 0.0, 'total_comision' => 0.0);
            }
            $empleados[$id]['registros'][] = $registro;
            $empleados[$id]['total_base'] += (float)$registro['base_comision'];
            $empleados[$id]['total_comision'] += (float)$registro['monto_pago'];
            $total_base += (float)$registro['base_comision'];
            $total_comision += (float)$registro['monto_pago'];
        }

        $out = new stdClass();
        $out->periodo = $periodo;
        $out->tipo = $rel['tipo'];
        $out->etiqueta_relacion = $rel['etiqueta'];
        $out->empleados = array_values($empleados);
        $out->total_base = $total_base;
        $out->total_comision = $total_comision;

        return $out;
    }

    private function config_relacion(array $periodo): array
    {
        $tipo = strtoupper(trim((string)$periodo['inm_tipo_comision_descripcion']));
        $relaciones = array(
            'VENTAS' => array('tabla' => 'inm_rel_comision_comprador', 'campo' => 'inm_comprador_id',
                'etiqueta' => 'Clientes'),
            'COMPRAS' => array('tabla' => 'inm_rel_comision_ubicacion', 'campo' => 'inm_ubicacion_id',
                'etiqueta' => 'Ubicaciones')
        );
        if (!isset($relaciones[$tipo])) {
            return $this->error->error(
                mensaje: 'Error el tipo de comision del periodo debe ser VENTAS o COMPRAS', data: $tipo);
        }
        $relaciones[$tipo]['tipo'] = $tipo;
        return $relaciones[$tipo];
    }

    private function integra_descripcion_periodo(array $registro): array
    {
        $keys = array('fecha_inicial', 'fecha_final');
        $valida = $this->validacion->valida_existencia_keys(keys: $keys, registro: $registro);
        if (errores::$error) {
            return $this->error->error(mensaje: 'Error al validar fechas del periodo', data: $valida);
        }

        $descripcion = 'Periodo de comision ' . $registro['fecha_inicial'] . ' al ' . $registro['fecha_final'];
        $registro['descripcion'] = $descripcion;
        if (!isset($registro['codigo'])) {
            $registro['codigo'] = 'PC-' . ($registro['inm_tipo_comision_id'] ?? '0') . '-';
            $registro['codigo'] .= $registro['fecha_inicial'] . '-' . $registro['fecha_final'];
        }

        return $registro;
    }
}
