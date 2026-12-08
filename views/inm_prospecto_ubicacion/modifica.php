<?php /** @var  gamboamartin\inmuebles\controllers\controlador_inm_prospecto $controlador controlador en ejecucion */ ?>
<?php use config\views; ?>
<script src="./js/retorno_apartado.js" defer></script>
<main class="main section-color-primary">
    <div>
        <div class="row">
            <div class="col-lg-12">
                <?php include (new views())->ruta_templates . "head/title.php"; ?>

                <div class="widget  widget-box box-container form-main widget-form-cart" id="form">
                    <body onload="javascript:inicializa_co_acreditado();">
                    <?php echo $controlador->button_convierte_ubicacion; ?>

                    <?php echo $controlador->buttons['btn_collapse_all']; ?>

                    <form method="post" action="<?php echo $controlador->link_modifica_bd; ?>" class="form-additional"
                          enctype="multipart/form-data">

                        <?php echo $controlador->header_frontend->apartado_1; ?>
                        <div id="apartado_1">
                            <?php echo $controlador->inputs->org_sucursal_id; ?>
                            <?php echo $controlador->inputs->com_agente_id; ?>
                            <?php echo $controlador->inputs->com_agente_cerrador_id; ?>
                            <?php echo $controlador->inputs->inm_tipo_compra_id; ?>

                            <!-- Identificadores -->
                            <?php echo $controlador->inputs->nss; ?>

                            <!-- Identidad -->
                            <?php echo $controlador->inputs->nombre; ?>
                            <?php echo $controlador->inputs->apellido_paterno; ?>
                            <?php echo $controlador->inputs->apellido_materno; ?>

                            <?php echo $controlador->inputs->curp; ?>
                            <?php echo $controlador->inputs->rfc; ?>

                            <?php echo $controlador->inputs->observaciones; ?>
                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_1">Modifica</button><br>
                                </div>
                            </div>
                        </div>

                        <?php echo $controlador->header_frontend->apartado_2; ?>
                        <div id="apartado_2">
                            <!-- Dirección de la vivienda -->
                            <?php echo $controlador->inputs->dp_estado_id; ?>
                            <?php echo $controlador->inputs->dp_municipio_id; ?>
                            <?php echo $controlador->inputs->dp_cp_id; ?>
                            <?php echo $controlador->inputs->dp_colonia_postal_id; ?>
                            <?php echo $controlador->inputs->calle; ?>
                            <?php echo $controlador->inputs->numero_exterior; ?>
                            <?php echo $controlador->inputs->numero_interior; ?>
                            <?php echo $controlador->inputs->entre_calle_1; ?>
                            <?php echo $controlador->inputs->entre_calle_2; ?>

                            <!-- Tipo y características -->
                            <?php echo $controlador->inputs->inm_tipo_vivienda_id; ?>
                            <?php echo $controlador->inputs->inm_estado_vivienda_id; ?>
                            <?php echo $controlador->inputs->inm_prototipo_id; ?>
                            <?php echo $controlador->inputs->inm_complemento_id; ?>

                            <!-- Identificadores de la unidad -->
                            <?php echo $controlador->inputs->unidad_privativa; ?>
                            <?php echo $controlador->inputs->lote; ?>
                            <?php echo $controlador->inputs->nivel; ?>
                            <?php echo $controlador->inputs->entrada; ?>
                            <?php echo $controlador->inputs->manzana; ?>
                            <?php echo $controlador->inputs->supermanzana; ?>
                            <?php echo $controlador->inputs->edificio; ?>
                            <?php echo $controlador->inputs->condominio; ?>
                            <?php echo $controlador->inputs->etapa; ?>
                            <?php echo $controlador->inputs->folio_registro_publico; ?>

                            <!-- Dimensiones -->
                            <?php echo $controlador->inputs->recamaras; ?>
                            <?php echo $controlador->inputs->baños; ?>
                            <?php echo $controlador->inputs->estacionamientos; ?>
                            <?php echo $controlador->inputs->metros_terreno; ?>
                            <?php echo $controlador->inputs->metros_construccion; ?>

                            <!-- Datos registrales / notaría -->
                            <?php echo $controlador->inputs->numero_notaria; ?>
                            <?php echo $controlador->inputs->plaza_notaria; ?>
                            <?php echo $controlador->inputs->nombre_notario; ?>
                            <?php echo $controlador->inputs->numero_escritura; ?>
                            <?php echo $controlador->inputs->libro; ?>
                            <?php echo $controlador->inputs->volumen; ?>
                            <?php echo $controlador->inputs->url; ?>
                            <?php echo $controlador->inputs->longitud; ?>
                            <?php echo $controlador->inputs->latitud; ?>
                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_2">Modifica</button><br>
                                </div>
                            </div>
                        </div>

                        <?php echo $controlador->header_frontend->apartado_3; ?>
                        <div id="apartado_3">
                            <?php echo $controlador->inputs->inm_tipo_credito_id; ?>

                            <?php echo $controlador->inputs->numero_credito; ?>
                            <?php echo $controlador->inputs->monto_credito; ?>
                            <?php echo $controlador->inputs->adeudo_hipoteca; ?>
                            <?php echo $controlador->inputs->mensualidad; ?>
                            <?php echo $controlador->inputs->fecha_otorgamiento_credito; ?>
                            <?php echo $controlador->inputs->monto_devolucion; ?>
                            <?php echo $controlador->inputs->correo_mi_cuenta_infonavit; ?>
                            <?php echo $controlador->inputs->password_mi_cuenta_infonavit; ?>
                            <?php echo $controlador->inputs->estimacion_avaluo; ?>
                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_3">Modifica</button><br>
                                </div>
                            </div>
                        </div>

                        <?php echo $controlador->header_frontend->apartado_4; ?>
                        <div id="apartado_4">
                            <?php echo $controlador->inputs->razon_social; ?>
                            <?php echo $controlador->inputs->inm_estado_civil_id; ?>

                            <!-- Domicilio del titular -->
                            <?php echo $controlador->inputs->dp_estado_domicilio_id; ?>
                            <?php echo $controlador->inputs->dp_municipio_domicilio_id; ?>
                            <?php echo $controlador->inputs->dp_cp_domicilio_id; ?>
                            <?php echo $controlador->inputs->dp_colonia_postal_domicilio_id; ?>
                            <?php echo $controlador->inputs->calle_domicilio; ?>
                            <?php echo $controlador->inputs->numero_exterior_domicilio; ?>
                            <?php echo $controlador->inputs->numero_interior_domicilio; ?>

                            <!-- Contacto -->
                            <?php echo $controlador->inputs->numero_com; ?>
                            <?php echo $controlador->inputs->cel_com; ?>
                            <?php echo $controlador->inputs->correo_com; ?>
                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_4">Modifica</button><br>
                                </div>
                            </div>
                        </div>

                        <?php echo $controlador->header_frontend->apartado_5; ?>
                        <div id="apartado_5">
                            <?php echo $controlador->inputs->cuenta_predial; ?>
                            <?php echo $controlador->inputs->adeudo_predial; ?>
                            <?php echo $controlador->inputs->cuenta_agua; ?>
                            <?php echo $controlador->inputs->adeudo_agua; ?>
                            <?php echo $controlador->inputs->cuenta_luz; ?>
                            <?php echo $controlador->inputs->adeudo_luz; ?>
                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_5">Modifica</button><br>
                                </div>
                            </div>
                        </div>

                        <?php echo $controlador->header_frontend->apartado_6; ?>
                        <div id="apartado_6">
                            <!-- Identificadores -->
                            <?php echo $controlador->inputs->inm_co_acreditado->nss; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->curp; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->rfc; ?>

                            <!-- Identidad -->
                            <?php echo $controlador->inputs->inm_co_acreditado->nombre; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->apellido_paterno; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->apellido_materno; ?>

                            <!-- Contacto -->
                            <?php echo $controlador->inputs->inm_co_acreditado->numero; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->celular; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->correo; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->genero; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->numero_credito; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->adeudo_hipoteca; ?>

                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_6">Modifica</button><br>
                                </div>
                            </div>
                        </div>

                        <?php echo $controlador->header_frontend->apartado_7; ?>
                        <div id="apartado_7">
                            <?php echo $controlador->inputs->inm_co_acreditado->nombre_empresa; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->nrp; ?>
                            <?php echo $controlador->inputs->inm_co_acreditado->numero_nep; ?>
                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_7">Modifica</button><br>
                                </div>
                            </div>
                        </div>

                        <?php echo $controlador->header_frontend->apartado_8; ?>
                        <div id="apartado_8">
                            <!-- Identificadores -->
                            <?php echo $controlador->inputs->conyuge->curp; ?>
                            <?php echo $controlador->inputs->conyuge->rfc; ?>

                            <!-- Identidad -->
                            <?php echo $controlador->inputs->conyuge->nombre; ?>
                            <?php echo $controlador->inputs->conyuge->apellido_paterno; ?>
                            <?php echo $controlador->inputs->conyuge->apellido_materno; ?>

                            <!-- Nacimiento -->
                            <?php echo $controlador->inputs->conyuge->fecha_nacimiento; ?>
                            <?php echo $controlador->inputs->conyuge->dp_estado_id; ?>
                            <?php echo $controlador->inputs->conyuge->dp_municipio_id; ?>
                            <?php echo $controlador->inputs->conyuge->inm_nacionalidad_id; ?>
                            <?php echo $controlador->inputs->conyuge->inm_ocupacion_id; ?>

                            <!-- Contacto -->
                            <?php echo $controlador->inputs->conyuge->telefono_casa; ?>
                            <?php echo $controlador->inputs->conyuge->telefono_celular; ?>
                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_8">Modifica</button><br>
                                </div>
                            </div>
                        </div>
                        
                        <?php echo $controlador->header_frontend->apartado_9; ?>
                        <div id="apartado_9">
                            <?php echo $controlador->inputs->dp_estado_fiscal_id; ?>
                            <?php echo $controlador->inputs->dp_municipio_fiscal_id; ?>
                            <?php echo $controlador->inputs->dp_cp_fiscal_id; ?>
                            <?php echo $controlador->inputs->dp_colonia_postal_fiscal_id; ?>
                            <?php echo $controlador->inputs->calle_fiscal; ?>
                            <?php echo $controlador->inputs->numero_exterior_fiscal; ?>
                            <?php echo $controlador->inputs->numero_interior_fiscal; ?>


                            <div class="control-group btn-modifica">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_9">Modifica</button><br>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</main>


<dialog id="myModal">
    <form method="post" action="<?php echo $controlador->link_modifica_direccion; ?>" class="form-additional"
          enctype="multipart/form-data">
        <span class="close-btn" id="closeModalBtn">&times;</span>
        <h2>Modificar dirección</h2>
       <input type="hidden" name="com_direccion_id" id="com_direccion_id" value=""/>
        <?php echo $controlador->inputs->dp_pais_id; ?>
        <?php echo $controlador->inputs->dp_estado_id; ?>
        <?php echo $controlador->inputs->dp_municipio_id; ?>
        <?php echo $controlador->inputs->cp; ?>
        <?php echo $controlador->inputs->colonia; ?>
        <?php echo $controlador->inputs->calle; ?>
        <?php echo $controlador->inputs->texto_exterior; ?>
        <?php echo $controlador->inputs->texto_interior; ?>

        <div class="control-group btn-modifica">
            <div class="controls">
                <button type="submit" class="btn btn-success ">Modifica</button>
                <br>
            </div>
        </div>
    </form>
</dialog>



