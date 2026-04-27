<?php
if (isset($_POST['numero'])) {
    $num = (int)$_POST['numero'];

    if ($num > 0) {
        $mensaje = "El número $num es positivo.";
    } elseif ($num == 0) {
        $mensaje = "El número ingresado es cero.";
    } else {
        $mensaje = "El número $num es negativo.";
    }
} else {
    $mensaje = "No se recibió ningún número.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h2><?php echo $mensaje; ?></h2>
    <!-- Link para volver a la página anterior -->
    <a href="ejercicio1.php">Volver</a>
</body>
</html>
