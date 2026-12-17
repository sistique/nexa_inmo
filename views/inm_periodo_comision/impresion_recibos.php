<?php /** @var gamboamartin\inmuebles\controllers\controlador_inm_periodo_comision $controlador */
$c = $controlador->detalle;
$h = fn($v) => htmlspecialchars((string)$v);
$ref = $c->tipo === 'VENTAS' ? 'Cliente' : 'Ubicacion';
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8">
<title>Periodo Comision</title>
<style>
body{font-family:Arial,sans-serif;font-size:12px;margin:20px;color:#000}
table{width:100%;border-collapse:collapse;margin-bottom:20px}
th,td{border-bottom:1px solid #999;padding:4px 6px;text-align:left}
.r{text-align:right}
.firma{margin-top:100px;text-align:center}
.firma div{width:320px;border-top:1px solid #000;margin:0 auto;padding-top:5px}
.pagina{page-break-after:always}
.pagina:last-of-type{page-break-after:auto}
@media print{.no-print{display:none}}
</style></head><body>
<button class="no-print" onclick="window.print()">Imprimir</button>
<?php foreach ($c->empleados as $empleado) { ?>
<div class="pagina">
<h2>Recibo de comisiones</h2>
<h3><?php echo $h($c->tipo); ?> — Periodo <?php echo $h($c->periodo['inm_periodo_comision_fecha_inicial']); ?> al <?php echo $h($c->periodo['inm_periodo_comision_fecha_final']); ?></h3>
<h3><?php echo (int)$empleado['em_empleado_id']; ?> <?php echo $h($empleado['empleado']); ?></h3>
<table>
<thead><tr><th><?php echo $ref; ?></th><th>Configuracion</th><th>Fecha Pago</th><th>Estatus</th><th class="r">Base</th><th class="r">Comision</th></tr></thead>
<tbody>
<?php foreach ($empleado['registros'] as $registro) { ?>
<tr><td><?php echo $h($registro['referencia']); ?></td><td><?php echo $h($registro['configuracion']); ?></td>
<td><?php echo $h($c->periodo['inm_periodo_comision_fecha_pago']); ?></td><td><?php echo $h($registro['status_comision']); ?></td>
<td class="r">$<?php echo number_format((float)$registro['base_comision'], 2); ?></td>
<td class="r">$<?php echo number_format((float)$registro['monto_pago'], 2); ?></td></tr>
<?php } ?>
</tbody>
<tfoot><tr><th colspan="4">Total <?php echo $h($empleado['empleado']); ?></th>
<th class="r">$<?php echo number_format($empleado['total_base'], 2); ?></th>
<th class="r">$<?php echo number_format($empleado['total_comision'], 2); ?></th></tr></tfoot>
</table>
<p>Fecha: <?php echo date('d/m/Y'); ?></p>
<p>Recibi la cantidad de $<?php echo number_format($empleado['total_comision'], 2); ?> por concepto de comisiones.</p>
<div class="firma"><div><?php echo $h($empleado['empleado']); ?><br>Firma de recibido</div></div>
</div>
<?php } ?>
</body></html>
