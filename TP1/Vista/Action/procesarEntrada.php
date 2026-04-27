<?php 
include_once "../../Util/funciones.php";
include_once "../../Control/datosEntradas.php";

$datos = data_submitted();

$objDatosEntradas = new DatosEntradas();

if ($objDatosEntradas->sonDatosValidos($datos)) {
    $objDatosEntradas->cargarObjeto($datos);
    $objDatosEntradas->calcularPrecio();
    $precio = $objDatosEntradas->getPrecio();
    
    header("Location: ../Paginas/destinoDatosEntradas.php?"
        . "&precio=" . urlencode($precio)
    );
    exit;
} else {
    $message = 'Hubo un error fatal';
    header("Location: ../Paginas/destinoDatosEntradas.php?Message=" 
    . urlencode($message));
    exit;
}

?>