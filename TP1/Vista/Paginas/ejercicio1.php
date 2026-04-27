<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingresar número</title>
    <script>
        // Validación adicional con JavaScript
        function validarFormulario() {
            let numero = document.getElementById("numero").value;
            if (numero === "") {
                alert("Debe ingresar un número.");
                return false;
            }
            if (isNaN(numero)) {
                alert("El valor ingresado no es un número válido.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <h2>Ingrese un número</h2>
    <form action="vernumero.php" method="post" onsubmit="return validarFormulario()">
        <label for="numero">Número:</label>
        <!-- HTML5: type="number" asegura que solo se acepten enteros -->
        <input type="number" id="numero" name="numero" required step="1">
        <br><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>
