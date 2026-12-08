<?php /** @var  gamboamartin\inmuebles\controllers\controlador_inm_ubicacion $controlador  controlador en ejecucion */ ?>
<?php use config\views; ?>
<script src="./js/retorno_apartado.js" defer></script>

<main class="main section-color-primary">
    <div>

        <div class="row">

            <div class="col-lg-12">
                <?php include (new views())->ruta_templates."head/title.php"; ?>
                <div class="widget  widget-box box-container form-main widget-form-cart" id="form">

                    <?php if ($controlador->buttons_proceso_cliente): ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <?php foreach ($controlador->buttons_proceso_cliente as $button): ?>
                                    <?php echo $button; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php echo $controlador->inputs->inm_ubicacion_seleccionado_id; ?>
                    <?php echo $controlador->inputs->actual_inm_status_ubicacion_id; ?>

                    <div id="pestanasgeneral">
                        <ul id="listageneral">
                            <li id="pestanageneral1"><a href='javascript:cambiarPestannaGeneral(pestanasgeneral,pestanageneral1,pestanasubicacion);'>UBICACION</a></li>
                            <li id="pestanageneral2"><a href='javascript:cambiarPestannaGeneral(pestanasgeneral,pestanageneral2,pestanas);'>ETAPAS</a></li>
                        </ul>
                    </div>
                    <body onload="javascript:cambiarPestannaGeneral_inicial(pestanasgeneral);
                    javascript:valor_inicial();
                    javascript:cambiarPestanna_inicialubicacion(pestanasubicacion);
                    javascript:inicializa_conyuge();">
                    <div id="contenidopestanasgeneral">
                        <div class="contengeneral" id="cpestanageneral1">
                            <div id="pestanasubicacion">
                                <ul id="listaubicacion">
                                    <li id="pestanaubicacion1"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion1);'>MODIFICA</a></li>
                                    <li id="pestanaubicacion2"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion2);'>DOCUMENTOS</a></li>
                                    <li id="pestanaubicacion3"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion3);'>FOTOGRAFIAS</a></li>
                                    <li id="pestanaubicacion4"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion4);'>REPARACION</a></li>
                                    <li id="pestanaubicacion5"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion5);'>LLAVES</a></li>
                                    <li id="pestanaubicacion6"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion6);'>ETAPA MANUAL</a></li>
                                </ul>
                            </div>
                            <div id="contenidopestanasubicacion">
                                <div class="conten" id="cpestanaubicacion1">
                                    <form method="post" action="<?php echo $controlador->link_modifica_bd; ?>" class="form-additional"
                                          enctype="multipart/form-data">
                                        <?php echo $controlador->inputs->btn_action_next; ?>

                                        <?php echo $controlador->header_frontend->apartado_1; ?>
                                        <div id="apartado_1">
                                            <?php echo $controlador->inputs->org_sucursal_id; ?>
                                            <?php echo $controlador->inputs->com_agente_id; ?>
                                            <?php echo $controlador->inputs->com_agente_cerrador_id; ?>
                                            <?php echo $controlador->inputs->inm_tipo_compra_id; ?>

                                            <!-- Identificadores -->
                                            <?php echo $controlador->inputs->nss; ?>
                                            <?php echo $controlador->inputs->curp; ?>
                                            <?php echo $controlador->inputs->rfc; ?>

                                            <!-- Identidad -->
                                            <?php echo $controlador->inputs->nombre; ?>
                                            <?php echo $controlador->inputs->apellido_paterno; ?>
                                            <?php echo $controlador->inputs->apellido_materno; ?>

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
                                <div class="conten" id="cpestanaubicacion2">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <?php echo $controlador->button_descarga_expediente; ?>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="widget widget-box box-container widget-mylistings">
                                                <form enctype="multipart/form-data" method="post" action="<?php echo $controlador->link_documento_bd; ?>" class="form-additional">
                                                    <div class="content_table">
                                                        <table class="table table-striped">
                                                            <thead>
                                                            <tr>
                                                                <th>Tipo Documento</th>
                                                                <th>Descarga</th>
                                                                <th>Vista Previa</th>
                                                                <th>Zip</th>
                                                                <th>Elimina</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php
                                                            foreach ($controlador->inm_conf_docs_ubicacion as $docs) {
                                                                echo $docs;
                                                            }?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <?php echo $controlador->ruta_docs; ?>
                                                    <?php echo $controlador->inputs->btn_action_next; ?>
                                                    <?php echo $controlador->inputs->id_retorno; ?>
                                                    <?php echo $controlador->inputs->seccion_retorno; ?>
                                                    <?php include (new views())->ruta_templates.'botons/submit/alta_bd.php';?>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!--<div class="row">
                                        <div class="col-lg-12 table-responsive">
                                            <form enctype="multipart/form-data" method="post" action="<?php //echo $controlador->link_documento_bd; ?>" class="form-additional">
                                                <table id="table-inm_ubicacion" class="table mb-0 table-striped table-sm "></table>
                                            </form>
                                        </div>
                                    </div>-->
                                </div>
                                <div class="conten" id="cpestanaubicacion3">
                                    <div class="col-md-12">
                                        <?php echo $controlador->button_descarga_fotos; ?>
                                    </div>
                                    <div class="col-md-12">
                                        <form enctype="multipart/form-data" method="post" action="<?php echo $controlador->link_fotografia_bd; ?>" class="form-additional">
                                            <?php foreach ($controlador->fotos as $registro){ ?>
                                                <div class="col-lg-6 contorno"  data-doc_tipo_documento_id ="<?php echo $registro['doc_tipo_documento_id']; ?>" >
                                                    <?php echo $registro['input']; ?>
                                                    <?php foreach ($registro['fotos'] as $foto){
                                                        foreach ($foto as $img){?>
                                                            <div class="col-lg-6 contenedor_img" data-doc_documento_id ="<?php echo $img['doc_documento_id']; ?>">
                                                                <?php echo $img['input']; ?>
                                                                <a class="btn btn-danger elimina_img"  data-inm_doc_ubicacion_id =
                                                                "<?php echo $img['inm_doc_ubicacion_id']; ?>">Elimina</a>.
                                                            </div>
                                                        <?php       }
                                                    }
                                                    ?>
                                                </div>
                                            <?php } ?>
                                            <?php echo $controlador->inputs->btn_action_next; ?>
                                            <?php echo $controlador->inputs->id_retorno; ?>
                                            <?php echo $controlador->inputs->seccion_retorno; ?>
                                            <?php include (new views())->ruta_templates.'botons/submit/alta_bd.php';?>
                                        </form>
                                    </div>
                                </div>
                                <div class="conten" id="cpestanaubicacion4">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="widget  widget-box box-container form-main widget-form-cart" id="form">
                                                <form method="post" action="<?php echo $controlador->link_alta_reparacion; ?>" class="form-additional">
                                                    <?php echo $controlador->inputs->inm_responsable_id; ?>
                                                    <?php echo $controlador->inputs->fecha_reparacion; ?>
                                                    <?php echo $controlador->inputs->observaciones_reparacion; ?>
                                                    <?php echo $controlador->inputs->inm_ubicacion_id; ?>

                                                    <?php echo $controlador->inputs->btn_action_next; ?>
                                                    <?php echo $controlador->inputs->id_retorno; ?>
                                                    <?php echo $controlador->inputs->seccion_retorno; ?>

                                                    <?php include (new views())->ruta_templates.'botons/submit/alta_bd.php';?>
                                                </form>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="conten" id="cpestanaubicacion5">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="widget  widget-box box-container form-main widget-form-cart" id="form">
                                                <form method="post" action="<?php echo $controlador->link_alta_llave; ?>" class="form-additional form-llave">
                                                    <?php echo $controlador->inputs->descripcion_llave; ?>
                                                    <?php //echo $controlador->inputs->inm_responsable_llaves_id; ?>
                                                    <?php echo $controlador->inputs->inm_ubicacion_id; ?>

                                                    <?php echo $controlador->inputs->btn_action_next; ?>
                                                    <?php echo $controlador->inputs->id_retorno; ?>
                                                    <?php echo $controlador->inputs->seccion_retorno; ?>

                                                    <?php include (new views())->ruta_templates.'botons/submit/alta_bd.php';?>
                                                </form>

                                                <form method="post" action="<?php echo $controlador->link_alta_llave_control; ?>" class="form-additional form-llave-control">
                                                    <?php echo $controlador->inputs->inm_responsable_llaves_id; ?>
                                                    <?php echo $controlador->inputs->fecha_entrega; ?>
                                                    <?php echo $controlador->inputs->observaciones_control; ?>
                                                    <?php echo $controlador->inputs->inm_llave_id; ?>

                                                    <?php echo $controlador->inputs->btn_action_next; ?>
                                                    <?php echo $controlador->inputs->id_retorno; ?>
                                                    <?php echo $controlador->inputs->seccion_retorno; ?>

                                                    <?php include (new views())->ruta_templates.'botons/submit/alta_bd.php';?>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="widget widget-box box-container widget-mylistings">
                                                <table class="table table-striped">
                                                    <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th>Llaves</th>
                                                        <th>Responsable</th>
                                                        <th>Fecha Entrega</th>
                                                        <th>Observaciones</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                    foreach ($controlador->llaves as $llave){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $llave['checkbox'] ?></td>
                                                            <td><?php echo $llave['inm_llave_descripcion'] ?></td>
                                                            <td><?php echo $llave['inm_responsable_descripcion'] ?></td>
                                                            <td><?php echo $llave['inm_llave_control_fecha_entrega'] ?></td>
                                                            <td><?php echo $llave['inm_llave_control_observaciones'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="conten" id="cpestanaubicacion6">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="widget  widget-box box-container form-main widget-form-cart" id="form">
                                                <form method="post" action="<?php echo $controlador->link_alta_bitacora; ?>" class="form-additional">
                                                    <?php echo $controlador->inputs->inm_ubicacion_id; ?>
                                                    <?php echo $controlador->inputs->inm_status_ubicacion_id; ?>
                                                    <?php echo $controlador->inputs->fecha; ?>
                                                    <?php echo $controlador->inputs->observaciones; ?>

                                                    <?php echo $controlador->inputs->btn_action_next; ?>
                                                    <?php echo $controlador->inputs->id_retorno; ?>
                                                    <?php echo $controlador->inputs->seccion_retorno; ?>

                                                    <?php include (new views())->ruta_templates.'botons/submit/alta_bd.php';?>
                                                </form>

                                            </div>

                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="widget widget-box box-container widget-mylistings">
                                                <table class="table table-striped">
                                                    <thead>
                                                    <tr>
                                                        <th>Id</th>
                                                        <th>Etapa</th>
                                                        <th>Fecha</th>
                                                        <th>Observaciones</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                    foreach ($controlador->etapas as $etapa){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $etapa['inm_bitacora_status_ubicacion_id'] ?></td>
                                                            <td><?php echo $etapa['inm_status_ubicacion_descripcion'] ?></td>
                                                            <td><?php echo $etapa['inm_bitacora_status_ubicacion_fecha_status'] ?></td>
                                                            <td><?php echo $etapa['inm_bitacora_status_ubicacion_observaciones'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="contengeneral" id="cpestanageneral2">
                            <div id="pestanas">
                                <ul id="lista">
                                    <li id="pestana1"><a href='javascript:cambiarPestanna(pestanas,pestana1);'>ALTA</a></li>
                                    <li id="pestana2"><a href='javascript:cambiarPestanna(pestanas,pestana2);'>VALIDACION</a></li>
                                    <li id="pestana3"><a href='javascript:cambiarPestanna(pestanas,pestana3);'>SOLICITUD DE RECURSO</a></li>
                                    <li id="pestana4"><a href='javascript:cambiarPestanna(pestanas,pestana4);'>EMISION DE RECURSO</a></li>
                                    <li id="pestana5"><a href='javascript:cambiarPestanna(pestanas,pestana5);'>POR FIRMAR</a></li>
                                    <li id="pestana6"><a href='javascript:cambiarPestanna(pestanas,pestana6);'>FIRMADO POR APROBAR</a></li>
                                    <li id="pestana7"><a href='javascript:cambiarPestanna(pestanas,pestana7);'>FIRMADO</a></li>
                                </ul>
                            </div>
                            <div id="contenidopestanas">
                                <div class="conten" id="cpestana1">
                                    <form method="post" action="<?php echo $controlador->link_modifica_bd; ?>" class="form-additional"
                                          enctype="multipart/form-data">
                                        <?php echo $controlador->inputs->btn_action_next; ?>
                                        <input type="hidden" name="params[pestana_general_actual]" value="pestanageneral2">

                                        <?php echo $controlador->header_frontend->apartado_1; ?>
                                        <div id="apartado_etapa_1">
                                            <?php echo $controlador->inputs->org_sucursal_id; ?>
                                            <?php echo $controlador->inputs->com_agente_id; ?>
                                            <?php echo $controlador->inputs->com_agente_cerrador_id; ?>
                                            <?php echo $controlador->inputs->inm_tipo_compra_id; ?>

                                            <!-- Identificadores -->
                                            <?php echo $controlador->inputs->nss; ?>
                                            <?php echo $controlador->inputs->curp; ?>
                                            <?php echo $controlador->inputs->rfc; ?>

                                            <!-- Identidad -->
                                            <?php echo $controlador->inputs->nombre; ?>
                                            <?php echo $controlador->inputs->apellido_paterno; ?>
                                            <?php echo $controlador->inputs->apellido_materno; ?>

                                            <div class="control-group btn-modifica">
                                                <div class="controls">
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_1">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>

                                        <?php echo $controlador->header_frontend->apartado_2; ?>
                                        <div id="apartado_etapa_2">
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
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_2">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>

                                        <?php echo $controlador->header_frontend->apartado_3; ?>
                                        <div id="apartado_etapa_3">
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
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_3">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>

                                        <?php echo $controlador->header_frontend->apartado_4; ?>
                                        <div id="apartado_etapa_4">
                                            <?php echo $controlador->inputs->razon_social; ?>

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
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_4">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>

                                        <?php echo $controlador->header_frontend->apartado_5; ?>
                                        <div id="apartado_etapa_5">
                                            <?php echo $controlador->inputs->cuenta_predial; ?>
                                            <?php echo $controlador->inputs->adeudo_predial; ?>
                                            <?php echo $controlador->inputs->cuenta_agua; ?>
                                            <?php echo $controlador->inputs->adeudo_agua; ?>
                                            <?php echo $controlador->inputs->cuenta_luz; ?>
                                            <?php echo $controlador->inputs->adeudo_luz; ?>
                                            <div class="control-group btn-modifica">
                                                <div class="controls">
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_5">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>

                                        <?php echo $controlador->header_frontend->apartado_6; ?>
                                        <div id="apartado_etapa_6">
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
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_6">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>

                                        <?php echo $controlador->header_frontend->apartado_7; ?>
                                        <div id="apartado_etapa_7">
                                            <?php echo $controlador->inputs->inm_co_acreditado->nombre_empresa; ?>
                                            <?php echo $controlador->inputs->inm_co_acreditado->nrp; ?>
                                            <?php echo $controlador->inputs->inm_co_acreditado->numero_nep; ?>
                                            <div class="control-group btn-modifica">
                                                <div class="controls">
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_7">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>

                                        <?php echo $controlador->header_frontend->apartado_8; ?>
                                        <div id="apartado_etapa_8">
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
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_8">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>

                                        <?php echo $controlador->header_frontend->apartado_9; ?>
                                        <div id="apartado_etapa_9">
                                            <?php echo $controlador->inputs->dp_estado_fiscal_id; ?>
                                            <?php echo $controlador->inputs->dp_municipio_fiscal_id; ?>
                                            <?php echo $controlador->inputs->dp_cp_fiscal_id; ?>
                                            <?php echo $controlador->inputs->dp_colonia_postal_fiscal_id; ?>
                                            <?php echo $controlador->inputs->calle_fiscal; ?>
                                            <?php echo $controlador->inputs->numero_exterior_fiscal; ?>
                                            <?php echo $controlador->inputs->numero_interior_fiscal; ?>

                                            <div class="control-group btn-modifica">
                                                <div class="controls">
                                                    <button type="submit" class="btn btn-success modifica" name="apartado_retorno" value="apartado_etapa_9">Modifica</button><br>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="conten" id="cpestana2">
                                    <form method="post" action="<?php echo $controlador->link_validacion_bd; ?>"
                                          class="form-additional" enctype="multipart/form-data">

                                        <?php echo $controlador->inputs->documento_rppc; ?>

                                        <div class="control-group btn-alta">
                                            <div class="controls">
                                                <button type="submit" class="btn btn-success">Avanza Etapa</button><br>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="row buttons-form">
                                        <div class="col-lg-3">
                                            <?php echo $controlador->button_inm_doc_ubicacion_descarga; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php echo $controlador->button_inm_doc_ubicacion_vista_previa; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php echo $controlador->button_inm_doc_ubicacion_descarga_zip; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php echo $controlador->button_inm_doc_ubicacion_elimina_bd; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="conten" id="cpestana3">
                                    <form method="post" action="<?php echo $controlador->link_solicitud_de_recurso_bd; ?>"
                                          class="form-additional" enctype="multipart/form-data">

                                        <?php echo $controlador->inputs->inm_tipo_gasto_id; ?>

                                        <?php echo $controlador->inputs->nombre_beneficiario; ?>
                                        <div id="cont_cheque">
                                            <?php echo $controlador->inputs->inm_tipo_cheque_id; ?>
                                            <?php echo $controlador->inputs->monto; ?>
                                        </div>
                                        <div id="cont_transfer">
                                            <?php echo $controlador->inputs->monto_transferencia; ?>
                                        </div>
                                        <div id="cont_efectivo">
                                            <?php echo $controlador->inputs->efectivo; ?>
                                        </div>
                                        <div class="control-group btn-alta">
                                            <div class="controls">
                                                <button type="submit" class="btn btn-success" name="alta_gasto" value="alta_gasto">
                                                    Alta
                                                </button>
                                                <button type="submit" class="btn btn-success" name="avanza_etapa" value="avanza_etapa">
                                                    Avanza Etapa
                                                </button>
                                                <br>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="widget widget-box box-container widget-mylistings">
                                                <table class="table table-striped">
                                                    <thead>
                                                    <tr>
                                                        <th>Id</th>
                                                        <th>Beneficiario</th>
                                                        <th>Referencia</th>
                                                        <th>Monto</th>
                                                        <th>Cuenta Bancaria</th>
                                                        <th>Fecha</th>
                                                        <?php
                                                            if(count($controlador->cheques) > 0){
                                                                echo "<th>Tipo Cheque</th>";
                                                            }
                                                        ?>
                                                        <th>Solicitud de Gasto</th>
                                                        <th>Elimina</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td colspan="9">Cheques</td>
                                                    </tr>
                                                    <?php
                                                    foreach ($controlador->cheques as $cheque){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $cheque['inm_cheque_id'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_nombre_beneficiario'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_numero_cheque'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_monto'] ?></td>
                                                            <td><?php echo $cheque['bn_cuenta_descripcion'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_fecha_alta'] ?></td>
                                                            <td><?php echo $cheque['inm_tipo_cheque_descripcion'] ?></td>
                                                            <td><?php echo $cheque['solicitud_gasto'] ?></td>
                                                            <td><?php echo $cheque['elimina_bd'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                    <tr>
                                                        <td colspan="9">Transferencias</td>
                                                    </tr>
                                                    <?php
                                                    foreach ($controlador->transferencias as $transferencia){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $transferencia['inm_transferencia_id'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_nombre_beneficiario'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_transferencia'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_monto'] ?></td>
                                                            <td><?php echo $transferencia['bn_cuenta_descripcion'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_fecha_alta'] ?></td>
                                                            <?php
                                                                if(count($controlador->cheques) > 0){
                                                                    echo "<td></td>";
                                                                }
                                                            ?>
                                                            <td><?php echo $transferencia['solicitud_gasto'] ?></td>
                                                            <td><?php echo $transferencia['elimina_bd'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                    <tr>
                                                        <td colspan="9">Efectivo</td>
                                                    </tr>
                                                    <?php
                                                    foreach ($controlador->efectivos as $efectivo){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $efectivo['inm_efectivo_id'] ?></td>
                                                            <td><?php echo $efectivo['inm_efectivo_nombre_beneficiario'] ?></td>
                                                            <td></td>
                                                            <td><?php echo $efectivo['inm_efectivo_monto'] ?></td>
                                                            <td></td>
                                                            <td><?php echo $efectivo['inm_efectivo_fecha_alta'] ?></td>
                                                            <?php
                                                                if(count($controlador->cheques) > 0){
                                                                    echo "<td></td>";
                                                                }
                                                            ?>
                                                            <td><?php echo $efectivo['solicitud_gasto'] ?></td>
                                                            <td><?php echo $efectivo['elimina_bd'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="conten" id="cpestana4">
                                    <form method="post" action="<?php echo $controlador->link_emision_de_recurso_bd; ?>"
                                          class="form-additional" enctype="multipart/form-data">

                                        <?php echo $controlador->inputs->nombre_beneficiario_emision; ?>
                                        <div id="cont_cheque_emi">
                                            <?php echo $controlador->inputs->inm_tipo_cheque_sl_id; ?>
                                            <?php echo $controlador->inputs->bn_cuenta_sl_id; ?>

                                            <?php echo $controlador->inputs->numero_cheque; ?>
                                            <?php echo $controlador->inputs->monto_emision; ?>
                                        </div>

                                        <?php //echo $controlador->inputs->numero_cheque_secundario; ?>
                                        <?php //echo $controlador->inputs->monto_cheque_secundario; ?>

                                        <div id="cont_transfer_emi">
                                            <?php echo $controlador->inputs->transferencia; ?>
                                            <?php echo $controlador->inputs->bn_cuenta_sl_trs_id; ?>
                                            <?php echo $controlador->inputs->monto_transferencia_emision; ?>
                                        </div>

                                        <?php //echo $controlador->inputs->numero_cheque_comision; ?>
                                        <?php //echo $controlador->inputs->monto_comision; ?>

                                        <div id="cont_efectivo_emi">
                                            <?php echo $controlador->inputs->efectivo_emision; ?>
                                        </div>

                                        <?php echo $controlador->inputs->inm_tipo_gasto_sl_id; ?>
                                        <?php echo $controlador->inputs->registro_ajustar_id; ?>

                                        <div class="control-group btn-alta">
                                            <div class="controls">
                                                <button type="submit" class="btn btn-success" name="alta_gasto" value="alta_gasto">
                                                    Actualiza
                                                </button>
                                                <button type="submit" class="btn btn-success" name="avanza_etapa" value="avanza_etapa">
                                                    Avanza Etapa
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="widget widget-box box-container widget-mylistings">
                                                <table class="table table-striped">
                                                    <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th>Id</th>
                                                        <th>Beneficiario</th>
                                                        <th>Referencia</th>
                                                        <th>Monto</th>
                                                        <th>Cuenta Bancaria</th>
                                                        <th>Fecha</th>
                                                        <?php
                                                        if(count($controlador->cheques) > 0){
                                                            echo "<th>Tipo Cheque</th>";
                                                        }
                                                        ?>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td colspan="8">Cheques</td>
                                                    </tr>
                                                    <?php
                                                    foreach ($controlador->cheques as $cheque){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $cheque['checkbox'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_id'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_nombre_beneficiario'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_numero_cheque'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_monto'] ?></td>
                                                            <td><?php echo $cheque['bn_cuenta_descripcion'] ?></td>
                                                            <td><?php echo $cheque['inm_cheque_fecha_alta'] ?></td>
                                                            <td><?php echo $cheque['inm_tipo_cheque_descripcion'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                    <tr>
                                                        <td colspan="8">Transferencias</td>
                                                    </tr>
                                                    <?php
                                                    foreach ($controlador->transferencias as $transferencia){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $transferencia['checkbox'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_id'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_nombre_beneficiario'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_transferencia'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_monto'] ?></td>
                                                            <td><?php echo $transferencia['bn_cuenta_descripcion'] ?></td>
                                                            <td><?php echo $transferencia['inm_transferencia_fecha_alta'] ?></td>
                                                            <?php
                                                                if(count($controlador->cheques) > 0){
                                                                    echo "<td></td>";
                                                                }
                                                            ?>
                                                        </tr>
                                                    <?php } ?>
                                                    <tr>
                                                        <td colspan="8">Efectivo</td>
                                                    </tr>
                                                    <?php
                                                    foreach ($controlador->efectivos as $efectivo){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $efectivo['checkbox'] ?></td>
                                                            <td><?php echo $efectivo['inm_efectivo_id'] ?></td>
                                                            <td><?php echo $efectivo['inm_efectivo_nombre_beneficiario'] ?></td>
                                                            <td></td>
                                                            <td><?php echo $efectivo['inm_efectivo_monto'] ?></td>
                                                            <td></td>
                                                            <td><?php echo $efectivo['inm_efectivo_fecha_alta'] ?></td>
                                                            <?php
                                                                if(count($controlador->cheques) > 0){
                                                                    echo "<td></td>";
                                                                }
                                                            ?>
                                                        </tr>
                                                    <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="conten" id="cpestana5">
                                    <form method="post" action="<?php echo $controlador->link_por_firmar_bd; ?>"
                                          class="form-additional" enctype="multipart/form-data">

                                        <div class="control-group btn-alta">
                                            <div class="controls">
                                                <button type="submit" class="btn btn-success">Avanza Etapa</button><br>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="conten" id="cpestana6">
                                    <form method="post" action="<?php echo $controlador->link_firmado_por_aprobar_bd; ?>"
                                          class="form-additional" enctype="multipart/form-data">

                                        <?php echo $controlador->inputs->inm_notaria_id; ?>
                                        <?php echo $controlador->inputs->documento_poder; ?>
                                        <?php echo $controlador->inputs->numero_escritura_poder; ?>
                                        <?php echo $controlador->inputs->fecha_poder; ?>

                                        <div class="control-group btn-alta">
                                            <div class="controls">
                                                <button type="submit" class="btn btn-success">Avanza Etapa</button><br>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row buttons-form">
                                        <div class="col-lg-3">
                                            <?php echo $controlador->button_inm_doc_ubicacion_descarga_firmado_por_aprobar; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php echo $controlador->button_inm_doc_ubicacion_vista_previa_firmado_por_aprobar; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php echo $controlador->button_inm_doc_ubicacion_descarga_zip_firmado_por_aprobar; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php echo $controlador->button_inm_doc_ubicacion_elimina_bd_firmado_por_aprobar; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="conten" id="cpestana7">
                                    <form method="post" action="<?php echo $controlador->link_firmado_bd; ?>"
                                          class="form-additional" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="widget widget-box box-container widget-mylistings">
                                                    <table class="table table-striped">
                                                        <thead>
                                                        <tr>
                                                            <th>Id</th>
                                                            <th>Beneficiario</th>
                                                            <th>Referencia</th>
                                                            <th>Monto</th>
                                                            <th>Cuenta Bancaria</th>
                                                            <th>Fecha</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr>
                                                            <td colspan="6">Cheques</td>
                                                        </tr>
                                                        <?php
                                                        foreach ($controlador->cheques as $cheque){
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $cheque['inm_cheque_id'] ?></td>
                                                                <td><?php echo $cheque['inm_cheque_nombre_beneficiario'] ?></td>
                                                                <td><?php echo $cheque['inm_cheque_numero_cheque'] ?></td>
                                                                <td><?php echo $cheque['inm_cheque_monto'] ?></td>
                                                                <td><?php echo $cheque['bn_cuenta_descripcion'] ?></td>
                                                                <td><?php echo $cheque['inm_cheque_fecha_alta'] ?></td>
                                                            </tr>

                                                            <?php echo $cheque['documento'] ?>
                                                        <?php } ?>
                                                        <tr>
                                                            <td colspan="6">Transferencias</td>
                                                        </tr>
                                                        <?php
                                                        foreach ($controlador->transferencias as $transferencia){
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $transferencia['inm_transferencia_id'] ?></td>
                                                                <td><?php echo $transferencia['inm_transferencia_nombre_beneficiario'] ?></td>
                                                                <td><?php echo $transferencia['inm_transferencia_transferencia'] ?></td>
                                                                <td><?php echo $transferencia['inm_transferencia_monto'] ?></td>
                                                                <td><?php echo $transferencia['bn_cuenta_descripcion'] ?></td>
                                                                <td><?php echo $transferencia['inm_transferencia_fecha_alta'] ?></td>
                                                            </tr>

                                                            <?php echo $transferencia['documento'] ?>
                                                        <?php } ?>
                                                        <tr>
                                                            <td colspan="6">Efectivo</td>
                                                        </tr>
                                                        <?php
                                                        foreach ($controlador->efectivos as $efectivo){
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $efectivo['inm_efectivo_id'] ?></td>
                                                                <td><?php echo $efectivo['inm_efectivo_nombre_beneficiario'] ?></td>
                                                                <td></td>
                                                                <td><?php echo $efectivo['inm_efectivo_monto'] ?></td>
                                                                <td></td>
                                                                <td><?php echo $efectivo['inm_efectivo_fecha_alta'] ?></td>
                                                            </tr>
                                                            <?php echo $efectivo['documento'] ?>
                                                        <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="control-group btn-alta">
                                            <div class="controls">
                                                <button type="submit" class="btn btn-success">Avanza Etapa</button><br>
                                            </div>
                                        </div>
                                    </form>

                                    <!--<form method="post" action="<?php //echo $controlador->link_firmado_bd; ?>"
                                          class="form-additional" enctype="multipart/form-data">

                                        <?php //echo $controlador->inputs->documento_poliza_firmada; ?>
                                        <?php //echo $controlador->inputs->documento_transferencia; ?>
                                        <?php //echo $controlador->inputs->documento_poliza_comision_firmada; ?>
                                        <?php //echo $controlador->inputs->documento_poliza_secundaria_firmada; ?>

                                        <div class="control-group btn-alta">
                                            <div class="controls">
                                                <button type="submit" class="btn btn-success">Avanza Etapa</button><br>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row buttons-form">
                                        <div class="col-lg-12">
                                            <label class="label-docs">
                                                <?php //echo $controlador->descripcion_poliza_firmada; ?>
                                            </label>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_descarga_firmado; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_vista_previa_firmado; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_descarga_zip_firmado; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_elimina_bd_firmado; ?>
                                        </div>
                                    </div>

                                    <div class="row buttons-form">
                                        <div class="col-lg-12">
                                            <label class="label-docs">
                                                <?php //echo $controlador->descripcion_comprobante_transferencia_firmada; ?>
                                            </label>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_descarga_transferencia_firmada; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_vista_previa_transferencia_firmada; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_descarga_zip_transferencia_firmada; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_elimina_bd_transferencia_firmada; ?>
                                        </div>
                                    </div>

                                    <div class="row buttons-form">
                                        <div class="col-lg-12">
                                            <label class="label-docs">
                                                <?php //echo $controlador->descripcion_poliza_comision_firmada; ?>
                                            </label>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_descarga_firmado_comision; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_vista_previa_firmado_comision; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_descarga_zip_firmado_comision; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_elimina_bd_firmado_comision; ?>
                                        </div>
                                    </div>

                                    <div class="row buttons-form">
                                        <div class="col-lg-12">
                                            <label class="label-docs">
                                                <?php //echo $controlador->descripcion_poliza_secundaria_firmada; ?>
                                            </label>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_descarga_firmado_poliza_secundaria; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_vista_previa_firmado_poliza_secundaria; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_descarga_zip_firmado_poliza_secundaria; ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <?php //echo $controlador->button_inm_doc_ubicacion_elimina_bd_firmado_poliza_secundaria; ?>
                                        </div>
                                    </div>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<dialog id="myModal">
    <span class="close-btn" id="closeModalBtn">&times;</span>

    <button type="button" class="preview-arrow preview-prev" id="previewPrev">
        &#10094;
    </button>

    <div class="content">
        <iframe class="col-md-12 view" height="100%" src="<?php echo $controlador->ruta_doc; ?>"></iframe>
    </div>

    <button type="button" class="preview-arrow preview-next" id="previewNext">
        &#10095;
    </button>

    <div class="preview-counter" id="previewCounter">
        Documento 1 de 1
    </div>

</dialog>

<div id="myModalImg" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <img class="imagen_modal">
    </div>
</div>












