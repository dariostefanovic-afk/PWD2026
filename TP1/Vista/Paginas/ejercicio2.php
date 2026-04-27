<?php 
include_once '../Layout/header.php'; 
?>

<div class="card shadow">
    <div class="card-body">
        <h3 class="mb-4">Ingresar horas de cursado</h3>

        <form action="procesarHoras.php" method="get" class="row g-3" id="horasCursado" name="horasCursado">

            <?php
            $dias = ["lunes", "martes", "miercoles", "jueves", "viernes"];
            foreach ($dias as $dia) {
                echo '
                <div class="col-md-6">
                    <label class="form-label text-capitalize">'. $dia .'</label>
                    <input type="number" name="'. $dia .'" class="form-control" min="0" required>
                </div>';
            }
            ?>

            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">Calcular horas semanales</button>
            </div>

        </form>
    </div>
</div>

<?php 
include_once '../Layout/footer.php'; 
?>
