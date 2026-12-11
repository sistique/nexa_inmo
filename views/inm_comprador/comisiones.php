<?php /** @var  gamboamartin\inmuebles\controllers\controlador_inm_comprador $controlador  controlador en ejecucion */ ?>
<?php use config\views; ?>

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
                <?php echo $controlador->inputs->inm_comprador_id; ?>

                <div class="widget widget-box box-container widget-mylistings">
                    <div class="table table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Id</th>
                                <th>Empleado</th>
                                <th>Periodo</th>
                                <th>Configuracion</th>
                                <th>Estatus</th>
                                <!--<th>Base</th>-->
                                <th>Monto de Pago</th>
                                <th>Recibo</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($controlador->inm_comisiones as $c) { ?>
                                <tr>
                                    <td><?php echo $c['inm_comision_id']; ?></td>
                                    <td><?php echo htmlspecialchars(trim($c['em_empleado_nombre'] . ' ' . $c['em_empleado_ap'] . ' ' . $c['em_empleado_am'])); ?></td>
                                    <td><?php echo htmlspecialchars($c['inm_periodo_comision_fecha_inicial'] . ' - ' . $c['inm_periodo_comision_fecha_final']); ?></td>
                                    <td><?php echo htmlspecialchars($c['inm_conf_comision_descripcion']); ?></td>
                                    <td><?php echo htmlspecialchars($c['inm_status_comision_descripcion']); ?></td>
                                    <!--<td><?php //echo number_format((float)$c['inm_comision_base_comision'], 2); ?></td>-->
                                    <td><?php echo number_format((float)$c['inm_comision_monto_pago'], 2); ?></td>
                                    <td><a class="btn btn-success" target="_blank" href="<?php echo $c['link_recibo']; ?>">Recibo PDF</a></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
