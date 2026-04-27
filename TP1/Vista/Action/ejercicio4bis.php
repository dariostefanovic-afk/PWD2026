<?php 
include_once "../../Util/funciones.php";
include_once "../../Control/datosPersonales.php";

$datos = data_submitted();

$objDatosPersonales = new DatosPersonales();

if ($objDatosPersonales->sonDatosValidos($datos)) {
    $objDatosPersonales->cargarObjeto($datos);
    $edad = $datos['edad'];
    $estudios = $datos['estudios'];
    $sexo = $datos['sexo'];
    $deportes = $datos['deportes'];
    $cantidadDeportes = count($deportes);
    header("Location: ../Paginas/destinoDatosPersonalesBis.php?"
        . "&edad=" . urlencode($edad)
        . "&estudios=" . urlencode($estudios)
        . "&sexo=" . urlencode($sexo)
        . "&deportes=" . urlencode($cantidadDeportes)
    );
    exit;
} else {
    $message = 'hubo un error fatal';
    header("Location: ../Paginas/destinoDatosPersonalesBis.php?Message=" 
    . urlencode($message));
    exit;
}

?>