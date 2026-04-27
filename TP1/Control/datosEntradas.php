<?php

class DatosEntradas {
    // 1. Atributos privados (Encapsulamiento)
    private $esEstudiante;
    private $edad;
    private $precio;

    // 2. Método Constructor
    public function __construct() {
        $this->esEstudiante = "";
        $this->edad = 0;
        $this->precio = 0;
    }

    // 3. Getters y Setters
    public function getEsEstudiante() {
        return $this->esEstudiante;
    }

    public function setEsEstudiante($estudia) {
        $this->esEstudiante = $estudia;
    }

    public function getEdad() {
        return $this->edad;
    }

    public function setEdad($edad) {
        $this->edad = $edad;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function setPrecio($precio) {
        $this->precio = $precio;
    }
    // 4. Métodos de comportamiento de la clase

    public function sonDatosValidos($datos)
    {
        $esValido = true;

        // 2. Validación de existencia de claves y vacíos (Presencia)
        // array_key_exists -> Comprueba si la clave existe en el array.
        // empty -> Determinar si una variable está vacía.
        if (
            !array_key_exists('estudiante', $datos) || empty($datos['estudiante']) /*||
            $datos['estudiante'] != ["si","no"] */) {
            $esValido = false;
        }

        // 3. Validación de Edad (Tipo y Rango)
        // is_numeric -> Determina si una variable es un número o una cadena numérica.
        if ($esValido && (!array_key_exists('edad', $datos) || !is_numeric($datos['edad']) ||
            $datos['edad'] <= 0 || $datos['edad'] > 120)) {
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
            $this->setEsEstudiante($datos['estudiante']);
            $this->setEdad($datos['edad']);
            $esCargado = true;
        }
        return $esCargado;
    }

    public function calcularPrecio(){
        if ($this->esEstudiante == "si" && $this->edad < 12) {
            $this->precio = 160;
        } elseif ($this->esEstudiante == "si" && $this->edad >= 12) {
            $this->precio = 180;
        } elseif ($this->esEstudiante == "no" && $this->edad < 12) {
            $this->precio = 160;
        } else {
            $this->precio = 300;
        }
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