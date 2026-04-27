<?php

class DatosPersonales {
    // 1. Atributos privados (Encapsulamiento)
    private $nombre;
    private $apellido;
    private $nivelEstudios;
    private $edad;
    private $sexo;

    // 2. Método Constructor
    public function __construct() {
        $this->nombre = "";
        $this->apellido = "";
        $this->nivelEstudios = "";
        $this->edad = 0;
        $this->sexo = "";
    }

    // 3. Getters y Setters
    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getApellido() {
        return $this->apellido;
    }

    public function setApellido($apellido) {
        $this->apellido = $apellido;
    }

    public function setNivelEst($nivelEstudios) {
        $this->nivelEstudios = $nivelEstudios;
    }

    public function getEdad() {
        return $this->edad;
    }

    public function setEdad($edad) {
        $this->edad = $edad;
    }

    public function setSexo($sexo) {
        $this->sexo = $sexo;
    }

    // 4. Métodos de comportamiento de la clase

    public function sonDatosValidos($datos)
    {
        $esValido = true;

        // 1. Definimos los mismos patrones que usamos en JS
        // Importante: los patrones en PHP van entre delimitadores, como / /
        $regexTexto = "/^[a-záéíóúñ\s]+$/i";
        $regexApellido = "/^[a-záéíóúñ\s]+$/i";
        $regexDireccion = "/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+\s\d+$/";

        // 2. Validación de existencia de claves y vacíos (Presencia)
        // array_key_exists -> Comprueba si la clave existe en el array.
        // empty -> Determinar si una variable está vacía.
        if (
            !array_key_exists('nombre', $datos) || empty($datos['nombre']) ||
            !array_key_exists('apellido', $datos) || empty($datos['apellido']) ||
            !array_key_exists('direccion', $datos) || empty($datos['direccion'])
        ) {
            $esValido = false;
        }

        // 3. Validación de Edad (Tipo y Rango)
        // is_numeric -> Determina si una variable es un número o una cadena numérica.
        if ($esValido && (!array_key_exists('edad', $datos) || !is_numeric($datos['edad']) ||
            $datos['edad'] <= 0 || $datos['edad'] > 120)) {
            $esValido = false;
        }

        // 4. VALIDACIÓN DE FORMATO (Seguridad contra inyección por restricción)
        // preg_match -> Busca coincidencias con una expresión regular 
        // Las regex, son expresiones regulares.
        // preg_match retorna 1 si coincide, 0 si no.

        // Validar Nombre
        if ($esValido && !preg_match($regexTexto, $datos['nombre'])) {
            $esValido = false;
        }

        // Validar Apellido
        if ($esValido && !preg_match($regexApellido, $datos['apellido'])) {
            $esValido = false;
        }

        // Validar Direccion
        if ($esValido && !preg_match($regexDireccion, $datos['direccion'])) {
            $esValido = false;
        }
        return $esValido;
    }

    /**
     * Carga los atributos del objeto a partir de un arreglo asociativo.
     * Solo carga si los datos son válidos (validados por sonDatosValidos).
     * @param array $datos Arreglo asociativo con los datos a validar y cargar
     * @return bool Retorna true si se cargaron los datos, false si son inválidos.
     */
    public function cargarObjeto($datos)
    {
        $esCargado = false;
        if ($this->sonDatosValidos($datos)) {
            $this->setNombre($datos['nombre']);
            $this->setApellido($datos['apellido']);
            $this->setEdad($datos['edad']);
            $esCargado = true;
        }
        return $esCargado;
    }

    /**
     * Carga los atributos del objeto a partir de un arreglo asociativo.
     * Es ideal para usar con el array que retorna data_submitted().
     */
    /*public function cargarObjeto($datos) {
        // Validamos que las claves existan en el arreglo antes de setearlas
        if (array_key_exists('nombre', $datos)) {
            $this->setNombre($datos['nombre']);
        }
        if (array_key_exists('apellido', $datos)) {
            $this->setApellido($datos['apellido']);
        }
        if (array_key_exists('nivelEstudios', $datos)) {
            $this->setNivelEst($datos['nivelEstudios']);
        }
        if (array_key_exists('edad', $datos)) {
            $this->setEdad($datos['edad']);
        }
        if (array_key_exists('sexo', $datos)) {
            $this->setSexo($datos['sexo']);
        }
    }*/

    /**
     * Evalúa si la persona es mayor de edad (18 años o más).
     * @return bool Retorna true si es mayor, false si es menor.
     */
    public function esMayorDeEdad($datos) {
        $this->cargarObjeto($datos);
        
        $esMayorEdad = false;
        if ($this->getEdad() >= 18) {
            $esMayorEdad = true;
        }
    return $esMayorEdad;
    }
}
?>