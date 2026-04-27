<?php 
include_once '../Layout/header.php'; 
?>

<?php
$horas = [
    "lunes"     => $_GET["lunes"],
    "martes"    => $_GET["martes"],
    "miercoles" => $_GET["miercoles"],
    "jueves"    => $_GET["jueves"],
    "viernes"   => $_GET["viernes"]
];

$total = array_sum($horas);
?>

<div class="card shadow">
    <div class="card-body">
        <h3 class="mb-3">Resultado semanal</h3>

        <p class="fs-4">
            Total de horas cursadas: 
            <span class="fw-bold text-primary"><?= $total ?></span>
        </p>

        <a href="ejercicio2.php" class="btn btn-primary mt-3">Volver</a>
    </div>
</div>

<?php 
include_once '../Layout/footer.php'; 
?>
