<?php

namespace gamboamartin\inmuebles\controllers;

use gamboamartin\errores\errores;
use gamboamartin\inmuebles\models\inm_comision;
use gamboamartin\inmuebles\models\inm_ubicacion;
use gamboamartin\system\_ctl_base;
use setasign\Fpdi\Fpdi;
use stdClass;

abstract class _ctl_rel_comision extends _ctl_base
{
    protected string $entidad_relacion;
    protected string $label_relacion;

    protected function campos_view(): array
    {
        $keys = new stdClass();
        $keys->inputs = array();
        $keys->selects = array();
        $campos = $this->campos_view_base(init_data: array(
            'inm_comision' => 'gamboamartin\\inmuebles',
            $this->entidad_relacion => 'gamboamartin\\inmuebles'
        ), keys: $keys);
        if (errores::$error) {
            return $this->errores->error(mensaje: 'Error al inicializar campos', data: $campos);
        }
        return $campos;
    }

    private function selects(bool $modifica): array
    {
        $keys_selects = array();
        foreach (array('inm_comision_id' => 'Comision',
                       $this->entidad_relacion . '_id' => $this->label_relacion) as $key => $label) {
            $id_selected = $modifica ? (int)$this->row_upd->$key : -1;
            $keys_selects = $this->key_select(cols: 6, con_registros: true, filtro: array(), key: $key,
                keys_selects: $keys_selects, id_selected: $id_selected, label: $label);
            if (errores::$error) {
                return $this->errores->error(mensaje: 'Error al configurar ' . $label, data: $keys_selects);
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
            return $this->retorno_error(mensaje: 'Error al configurar selects', data: $selects, header: $header, ws: $ws);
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
            return $this->retorno_error(mensaje: 'Error al inicializar modifica', data: $modifica,
                header: $header, ws: $ws);
        }
        $selects = $this->selects(modifica: true);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al configurar selects', data: $selects, header: $header, ws: $ws);
        }
        $base = $this->base_upd(keys_selects: $selects, params: array(), params_ajustados: array());
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al integrar formulario', data: $base,
                header: $header, ws: $ws);
        }
        return $modifica;
    }

    private function txt_pdf(mixed $valor): string
    {
        return mb_convert_encoding((string)$valor, 'ISO-8859-1', 'UTF-8');
    }

    private function nombre_relacion(stdClass $rel): string
    {
        if ($this->entidad_relacion === 'inm_comprador') {
            return trim($rel->inm_comprador_nombre . ' ' . $rel->inm_comprador_apellido_paterno . ' ' .
                $rel->inm_comprador_apellido_materno);
        }
        $ubicacion = (new inm_ubicacion(link: $this->link))->registro(registro_id: $rel->inm_ubicacion_id,
            retorno_obj: true);
        if (errores::$error) {
            return '';
        }
        return trim((string)$ubicacion->inm_ubicacion_ubicacion_completa);
    }

    public function genera_recibo_comision(bool $header, bool $ws = false): array|stdClass|string
    {
        $rel = $this->modelo->registro(registro_id: $this->registro_id, retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener relacion', data: $rel, header: $header, ws: $ws);
        }

        $comision = (new inm_comision(link: $this->link))->registro(registro_id: $rel->inm_comision_id,
            retorno_obj: true);
        if (errores::$error) {
            return $this->retorno_error(mensaje: 'Error al obtener comision', data: $comision, header: $header,
                ws: $ws);
        }

        $empleado = trim($comision->em_empleado_nombre . ' ' . $comision->em_empleado_ap . ' ' .
            $comision->em_empleado_am);
        $monto = number_format((float)$comision->inm_comision_monto_pago, 2);
        $periodo = 'del ' . $comision->inm_periodo_comision_fecha_inicial . ' al ' .
            $comision->inm_periodo_comision_fecha_final;
        $referencia = $this->label_relacion . ': ' . $this->nombre_relacion(rel: $rel);

        $pdf = new Fpdi();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 12, $this->txt_pdf('RECIBO DE COMISIÓN'), 0, 1, 'C');
        $pdf->Ln(6);
        $pdf->SetFont('Arial', '', 12);
        $pdf->MultiCell(0, 8, $this->txt_pdf("Recibí de la empresa la cantidad de $ $monto MXN por concepto de " .
            "comisión correspondiente al periodo $periodo, con fecha de pago " .
            $comision->inm_periodo_comision_fecha_pago . '.'));
        $pdf->Ln(4);
        $pdf->MultiCell(0, 8, $this->txt_pdf($referencia));
        $pdf->MultiCell(0, 8, $this->txt_pdf('Folio de comisión: ' . $comision->inm_comision_id));
        $pdf->Ln(30);
        $pdf->Cell(0, 0, '', 'T', 1);
        $pdf->Cell(0, 8, $this->txt_pdf($empleado), 0, 1, 'C');
        $pdf->Cell(0, 8, 'Nombre y firma del empleado', 0, 1, 'C');
        $pdf->Cell(0, 8, 'Fecha: ____ / ____ / ________', 0, 1, 'C');

        $pdf->Output('I', 'recibo_comision_' . $this->registro_id . '.pdf');
        exit;
    }
}
