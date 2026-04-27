<?php
include_once '../Layout/header.php'
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">Ingreso de Datos</h3>
                <form action="../Action/ejercicio4bis.php" method="post" id="datosPersonales" name="datosPersonales">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre">
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" aria-describedby="apellidoAyuda">
                        <div id="apellidoAyuda" class="form-text">Por favor ingrese unicamente un apellido.</div>
                    </div>
                    <!-- Grupo de radio buttons para nivel de estudio -->
                    <div class="mb-3">
                        <label class="form-label">Nivel de estudios</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="estudios" id="noTiene" value="No tiene" required>
                            <label class="form-check-label" for="notiene">
                                No tiene
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="estudios" id="primario" value="Primario">
                            <label class="form-check-label" for="primario">
                                Primarios
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="estudios" id="secundario" value="Secundario">
                            <label class="form-check-label" for="secundario">
                                Secundarios
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edad" class="form-label">Edad</label>
                        <input type="number" class="form-control" id="edad" name="edad">
                    </div>
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Direccion</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" placeholder="avenida 112" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">Por favor ingrese su direccion, primero con texto y luego con numeros, ejemplo "avenida 112"</div>
                    </div>
                    <!-- Grupo de radio buttons para sexo -->
                    <div class="mb-3">
                        <label class="form-label">Sexo</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sexo" id="masculino" value="Masculino" required>
                            <label class="form-check-label" for="masculino">
                                Masculino
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sexo" id="femenino" value="Femenino">
                            <label class="form-check-label" for="femenino">
                                Femenino
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sexo" id="otro" value="Otro">
                            <label class="form-check-label" for="otro">
                                Otro
                            </label>
                        </div>
                    </div>
                    <!-- Deportes -->
                    <div class="mb-3">
                        <label class="form-label">Deportes que practica</label>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deportes[]" id="futbol" value="Fútbol">
                            <label class="form-check-label" for="futbol">Fútbol</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deportes[]" id="basket" value="Basket">
                            <label class="form-check-label" for="basket">Basket</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deportes[]" id="tenis" value="Tennis">
                            <label class="form-check-label" for="tenis">Tenis</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deportes[]" id="voley" value="Voley">
                            <label class="form-check-label" for="voley">Voley</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Enviar datos</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- IMPORTANTE
Incluimos la etiqueta script para vincular nuestro validador -->
<script src="../Assets/js/validadorForm.js"></script>
<?php
include_once '../Layout/footer.php'
?>