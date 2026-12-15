<?php /** @var  gamboamartin\inmuebles\controllers\controlador_inm_periodo_comision $controlador  controlador en ejecucion */ ?>
<?php use config\views; ?>
<?php $c = $controlador->concentrado; ?>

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
                    <h4>
                        Periodo <?php echo htmlspecialchars($c->periodo['inm_periodo_comision_fecha_inicial']); ?>
                        al <?php echo htmlspecialchars($c->periodo['inm_periodo_comision_fecha_final']); ?>
                        — <?php echo htmlspecialchars($c->tipo); ?>
                        (pago: <?php echo htmlspecialchars($c->periodo['inm_periodo_comision_fecha_pago']); ?>)
                    </h4>
                    <div class="table table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Empleado</th>
                                <th>Comisiones</th>
                                <th><?php echo htmlspecialchars($c->etiqueta_relacion); ?></th>
                                <th>Base</th>
                                <th>Total Comision</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($c->registros as $registro) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($registro['empleado']); ?></td>
                                    <td><?php echo (int)$registro['n_comisiones']; ?></td>
                                    <td><?php echo (int)$registro['n_relaciones']; ?></td>
                                    <td>$<?php echo number_format((float)$registro['total_base'], 2); ?></td>
                                    <td>$<?php echo number_format((float)$registro['total_comision'], 2); ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th>Total</th>
                                <th><?php echo $c->n_comisiones; ?></th>
                                <th><?php echo $c->n_relaciones; ?></th>
                                <th></th>
                                <th>$<?php echo number_format($c->total_comision, 2); ?></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
