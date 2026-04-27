<?php 
include_once '../Layout/header.php' 
?>

<div class="card shadow">
    <div class="card-body">
        <h3 class="mb-4">Cálculo de entrada de cine</h3>

        <form action="../Action/procesarEntrada.php" method="post" id="formEntrada" name="formEntrada" class="row g-3">

            <!-- Edad -->
            <div class="mb-3">
                <label for="edad" class="form-label">Edad</label>
                <input type="number" class="form-control" id="edad" name="edad" min="0">
                <div class="text-danger small" id="errorEdad"></div>
            </div>

            <!-- Estudiante -->
            <div class="mb-3">
                <label class="form-label">¿Es estudiante?</label>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="estudiante" id="si" value="si">
                    <label class="form-check-label" for="si">Sí</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="estudiante" id="no" value="no">
                    <label class="form-check-label" for="no">No</label>
                </div>

                <div class="text-danger small" id="errorEstudiante"></div>
            </div>

            <!-- Botones -->
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-50">Calcular</button>
                <button type="reset" class="btn btn-secondary w-50">Limpiar</button>
            </div>

        </form>
    </div>
</div>

<!-- Archivo JS de validación -->
<script src="../Assets/js/validarFormEj8.js"></script>

<?php 
include_once '../Layout/footer.php' 
?>
