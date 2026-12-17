<?php /** @var  gamboamartin\inmuebles\controllers\controlador_inm_periodo_comision $controlador  controlador en ejecucion */ ?>
<?php use config\views; ?>
<?php $c = $controlador->detalle; ?>

<?php
$qs = $_GET;
$url_recibos = './index.php?' . http_build_query(array_merge($qs, array('impresion' => 'recibos')));
$url_listado = './index.php?' . http_build_query(array_merge($qs, array('impresion' => 'listado')));
?>

<main class="main section-color-primary">
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="widget widget-box box-container form-main widget-form-cart" id="form">
                    <?php include (new views())->ruta_templates."head/title.php"; ?>
                    <?php echo $controlador->buttons['modifica'] ?? ''; ?>
                </div>
            </div>

            <div class="col-md-12">
                <div class="widget widget-box box-container widget-mylistings">
                    <div class="pull-right">
                        <a href="<?php echo htmlspecialchars($url_recibos); ?>" target="_blank" class="btn btn-info">Imprimir recibos</a>
                        <a href="<?php echo htmlspecialchars($url_listado); ?>" target="_blank" class="btn btn-success">Imprimir listado</a>
                    </div>
                    <h4>
                        <?php echo htmlspecialchars($c->tipo); ?> — Periodo
                        <?php echo htmlspecialchars($c->periodo['inm_periodo_comision_fecha_inicial']); ?>
                        al <?php echo htmlspecialchars($c->periodo['inm_periodo_comision_fecha_final']); ?>
                    </h4>
                    <?php foreach ($c->empleados as $empleado) { ?>
                        <div class="table table-responsive">
                            <table class="table table-striped table-condensed">
                                <thead>
                                <tr class="active">
                                    <th colspan="6">
                                        <?php echo (int)$empleado['em_empleado_id']; ?>
                                        <?php echo htmlspecialchars($empleado['empleado']); ?>
                                    </th>
                                </tr>
                                <tr>
                                    <th><?php echo $c->tipo === 'VENTAS' ? 'Cliente' : 'Ubicacion'; ?></th>
                                    <th>Configuracion</th>
                                    <th>Fecha Pago</th>
                                    <th>Estatus</th>
                                    <th class="text-right">Base</th>
                                    <th class="text-right">Comision</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($empleado['registros'] as $registro) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($registro['referencia']); ?></td>
                                        <td><?php echo htmlspecialchars($registro['configuracion']); ?></td>
                                        <td><?php echo htmlspecialchars($c->periodo['inm_periodo_comision_fecha_pago']); ?></td>
                                        <td><?php echo htmlspecialchars($registro['status_comision']); ?></td>
                                        <td class="text-right">$<?php echo number_format((float)$registro['base_comision'], 2); ?></td>
                                        <td class="text-right">$<?php echo number_format((float)$registro['monto_pago'], 2); ?></td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th colspan="4">Total <?php echo htmlspecialchars($empleado['empleado']); ?></th>
                                    <th class="text-right">$<?php echo number_format($empleado['total_base'], 2); ?></th>
                                    <th class="text-right">$<?php echo number_format($empleado['total_comision'], 2); ?></th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php } ?>
                    <h4 class="text-right">Total general: $<?php echo number_format($c->total_comision, 2); ?></h4>
                </div>
            </div>
        </div>
    </div>
</main>
