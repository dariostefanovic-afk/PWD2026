<?php
include_once '../Layout/header.php';

// 1. CAPTURAMOS EL VALOR DE LA URL
// Verificamos si llegó 'Message' por GET. Si llegó, lo guardamos en $datoURL. Si no, asumimos 0.
$datoURL = isset($_GET['Message']) ? $_GET['Message'] : 0;

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">

            <?php
            // 2. EVALUAMOS Y MOSTRAMOS EL DIV CORRESPONDIENTE
            if (is_numeric($datoURL)) {
                $precio = isset($_GET['precio']) ? $_GET['precio'] : 0;
                
            ?>
            
                <div class="alert alert-success p-4" role="alert">
                    <h4 class="alert-heading">Precio de la entrada</h4>
                    <p class="mb-0">El precio de la entrada recibido por la URL es: <strong><?php echo htmlspecialchars($precio); ?></strong></p>
                </div>

            <?php 
            } else { 
            ?>
                <div class="alert alert-danger p-4" role="alert">
                    <h4 class="alert-heading"><?php echo htmlspecialchars($datoURL); ?></h4>
                </div>
            <?php 
            } 
            ?>

            <div class="mt-4">
                <a href="ejercicio8.php" class="btn btn-primary">Volver al formulario</a>
            </div>
        </div>
    </div>
</div>

<?php
// Incluimos tu footer
include_once '../Layout/footer.php';
?>