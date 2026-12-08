<?php /** @var  gamboamartin\inmuebles\controllers\controlador_inm_prospecto_ubicacion $controlador  controlador en ejecucion */ ?>
<?php use config\views; ?>
<script src="./js/retorno_apartado.js" defer></script>

<main class="main section-color-primary">
    <div>

        <div class="row">

            <div class="col-lg-12">
                <?php include (new views())->ruta_templates."head/title.php"; ?>
                <div class="widget  widget-box box-container form-main widget-form-cart" id="form">
                    <body onload="
                    javascript:inicializa_co_acreditado();
                    javascript:cambiarPestanna_inicialubicacion(pestanasubicacion);">

                    <?php echo $controlador->button_convierte_ubicacion; ?>

                    <div id="contenidopestanasgeneral">
                        <div class="contengeneral" id="cpestanageneral1">
                            <div id="pestanasubicacion">
                                <ul id="listaubicacion">
                                    <li id="pestanaubicacion1"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion1);'>MODIFICA</a></li>
                                    <li id="pestanaubicacion2"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion2);'>DOCUMENTOS</a></li>
                                    <li id="pestanaubicacion3"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion3);'>FOTOGRAFIAS</a></li>
                                    <?php if(!$controlador->es_agente){?>
                                        <li id="pestanaubicacion4"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion4);'>RESPONSABLE</a></li>
                                    <?php } ?>
                                    <li id="pestanaubicacion5"><a href='javascript:cambiarPestanna(pestanasubicacion,pestanaubicacion5);'>ETAPA MANUAL</a></li>
                                </ul>
                            </div>
                            <div id="contenidopestanasubicacion">
                                <div class="conten" id="cpestanaubicacion1">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="widget  widget-box box-container form-main widget-form-cart cont_completo" id="form">
                                                <form method="post" action="<?php echo $controlador->link_modifica_bd; ?>" class="form-additional"
                                                      enctype="multipart/form-data">
                                                    <?php echo $controlador->inputs->btn_action_next; ?>
                                                    <?php echo $controlador->inputs->id_retorno; ?>
                                                    <?php echo $controlador->inputs->seccion_retorno; ?>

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
                                                            foreach ($controlador->inm_conf_docs_prospecto as $docs) {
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
                                    <!--<div>
                                        <div class="row">
                                            <div class="col-lg-12 table-responsive">
                                                <table id="table-inm_prospecto_ubicacion" class="table mb-0 table-striped table-sm "></table>
                                            </div>
                                        </div>
                                    </div>-->
                                </div>
                                <div class="conten" id="cpestanaubicacion3">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <?php echo $controlador->button_descarga_fotos; ?>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="widget  widget-box box-container form-main widget-form-cart" id="form">
                                                <form enctype="multipart/form-data" method="post" action="<?php echo $controlador->link_fotografia_bd; ?>" class="form-additional">
                                                    <?php foreach ($controlador->fotos as $registro){ ?>
                                                        <div class="col-lg-6 contorno"  data-doc_tipo_documento_id ="<?php echo $registro['doc_tipo_documento_id']; ?>" >
                                                            <?php echo $registro['input']; ?>
                                                            <?php foreach ($registro['fotos'] as $foto){
                                                                foreach ($foto as $img){?>
                                                                    <div class="col-lg-6 contenedor_img" data-doc_documento_id ="<?php echo $img['doc_documento_id']; ?>">
                                                                        <?php echo $img['input']; ?>
                                                                        <a class="btn btn-danger elimina_img"  data-inm_doc_prospecto_ubicacion_id =
                                                                        "<?php echo $img['inm_doc_prospecto_ubicacion_id']; ?>">Elimina</a>.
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
                                    </div>
                                </div>
                                <div class="conten" id="cpestanaubicacion4">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="widget  widget-box box-container form-main widget-form-cart" id="form">
                                                <form method="post" action="<?php echo $controlador->link_alta_integra_relacion_bd; ?>" class="form-additional">
                                                    <?php //echo controlador->inputs->razon_social; ?>
                                                    <?php //echo $controlador->inputs->inm_prospecto_ubicacion_ubicacion; ?>
                                                    <?php //echo $controlador->inputs->com_agente_id; ?>

                                                    <?php echo $controlador->inputs->btn_action_next; ?>
                                                    <?php echo $controlador->inputs->id_retorno; ?>
                                                    <?php echo $controlador->inputs->seccion_retorno; ?>

                                                    <?php //include (new views())->ruta_templates.'botons/submit/alta_bd.php';?>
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
                                                        <th>Agente</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                    foreach ($controlador->relaciones as $etapa){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $etapa['com_rel_agente_id'] ?></td>
                                                            <td><?php echo $etapa['com_agente_descripcion'] ?></td>
                                                            <td><?php echo $etapa['com_rel_agente_fecha_alta'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="conten" id="cpestanaubicacion5">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="widget  widget-box box-container form-main widget-form-cart" id="form">
                                                <form method="post" action="<?php echo $controlador->link_alta_bitacora; ?>" class="form-additional">
                                                    <?php echo $controlador->inputs->inm_prospecto_ubicacion_id; ?>
                                                    <?php echo $controlador->inputs->inm_status_prospecto_ubicacion_id; ?>
                                                    <?php echo $controlador->inputs->fecha; ?>
                                                    <?php echo $controlador->inputs->observaciones_etapa; ?>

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
                                                            <td><?php echo $etapa['inm_bitacora_status_prospecto_ubicacion_id'] ?></td>
                                                            <td><?php echo $etapa['inm_status_prospecto_ubicacion_descripcion'] ?></td>
                                                            <td><?php echo $etapa['inm_bitacora_status_prospecto_ubicacion_fecha_status'] ?></td>
                                                            <td><?php echo $etapa['inm_bitacora_status_prospecto_ubicacion_observaciones'] ?></td>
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

