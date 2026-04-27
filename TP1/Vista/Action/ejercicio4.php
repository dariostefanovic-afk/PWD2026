<?php 
include_once "../../Util/funciones.php";
include_once "../../Control/datosPersonales.php";

$datos = data_submitted();

//$objDatosPersonales = new DatosPersonales();

$edad = $datos['edad'];
$estudios = $datos['estudios'];
$sexo = $datos['sexo'];
header("Location: ../Paginas/destinoDatosPersonales.php?"
    . "&edad=" . urlencode($edad)
    . "&estudios=" . urlencode($estudios)
    . "&sexo=" . urlencode($sexo)
);

/*if ($objDatosPersonales->esMayorDeEdad($datos)){
    $message = $datos['edad'];
    header("Location: ../Paginas/destinoDatosPersonales.php?Message=" . urlencode($message));
    exit;
} else {
    $message = $datos['edad'];
    header("Location: ../Paginas/destinoDatosPersonales.php?Message=" . urlencode($message));
    exit;
}*/

?>