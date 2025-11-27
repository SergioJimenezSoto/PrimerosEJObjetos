<?php
class Persona {
    private $nombre;
    private $edad;

    // Constructor
    public function __construct($nombre, $edad) {
        $this->setNombre($nombre);
        $this->setEdad($edad);
    }

    // Setter para nombre (no permite vacío)
    public function setNombre($nombre) {
        if (!empty($nombre)) {
            $this->nombre = $nombre;
        } else {
            echo "Error: el nombre no puede estar vacío.<br>";
        }
    }

    // Setter para edad (0 <= edad <= 120)
    public function setEdad($edad) {
        if ($edad >= 0 && $edad <= 120) {
            $this->edad = $edad;
        } else {
            echo "Error: edad inválida.<br>";
        }
    }

    // Getters (opcional, si quieres acceder a los valores)
    public function getNombre() {
        return $this->nombre;
    }

    public function getEdad() {
        return $this->edad;
    }
}

?>
