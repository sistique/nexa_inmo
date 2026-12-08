<?php
use config\views;

echo $controlador->inputs->em_empleado_id;
echo $controlador->inputs->inm_conf_comision_id;
echo $controlador->inputs->cadena_cliente;
echo $controlador->inputs->cadena_ubicacion;
include (new views())->ruta_templates.'botons/submit/modifica_bd.php';
