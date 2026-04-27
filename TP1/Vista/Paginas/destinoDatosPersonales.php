<?php
include_once '../Layout/header.php';

// 1. CAPTURAMOS EL VALOR DE LA URL
// Verificamos si llegó 'Message' por GET. Si llegó, lo guardamos en $edad. Si no, asumimos 0.
$edad = isset($_GET['edad']) ? $_GET['edad'] : 0;
$estudios = isset($_GET['estudios']) ? $_GET['estudios'] : 0;
$sexo = isset($_GET['sexo']) ? $_GET['sexo'] : 0;

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">

            <?php 
            // 2. EVALUAMOS Y MOSTRAMOS EL DIV CORRESPONDIENTE
            if ($edad >= 18) { 
            ?>
                <div class="alert alert-success p-4" role="alert">
                    <h4 class="alert-heading">Es mayor de edad</h4>
                    <p class="mb-0">La edad recibida por la URL es: <strong><?php echo htmlspecialchars($edad); ?></strong></p>
                </div>
            <?php 
            } else { 
            ?>
                <div class="alert alert-danger p-4" role="alert">
                    <h4 class="alert-heading">Es menor de edad</h4>
                    <p class="mb-0">La edad recibida por la URL es: <strong><?php echo htmlspecialchars($edad); ?></strong></p>
                </div>
            <?php 
            } 
            ?>
            
            <div class="alert alert-success p-4" role="alert">
                <h4 class="alert-heading">Nivel de Estudios</h4>
                <p class="mb-0">El nivel de estudios recibido por la URL es: <strong><?php echo htmlspecialchars($estudios); ?></strong></p>
            </div>

            <div class="alert alert-success p-4" role="alert">
                <h4 class="alert-heading">Sexo</h4>
                <p class="mb-0">El sexo recibido por la URL es: <strong><?php echo htmlspecialchars($sexo); ?></strong></p>
            </div>

            <div class="mt-4">
                <a href="ejercicio5.php" class="btn btn-primary">Volver al formulario</a>
            </div>

        </div>
    </div>
</div>

<?php
// Incluimos tu footer
include_once '../Layout/footer.php';
?>