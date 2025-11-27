<?php
class Coche {
    public $marca;
    public $modelo;

    public function mostrarInfo() {
        echo "Coche: $this->marca $this->modelo";
    }
}