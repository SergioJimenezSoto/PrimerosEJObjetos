<?php
class Coche {
    public function __construct(
        private string $marca,
        private string $modelo
    ) {}
    public function getMarca(): string {
        return $this->marca;
    }

    public function getModelo(): string {
        return $this->modelo;
    }
    public function setMarca(string $marca): void {
        $this->marca = $marca;
    }

    public function setModelo(string $modelo): void {
        $this->modelo = $modelo;
    }
    public function mostrarInfo(): void {
        echo "Coche: $this->marca $this->modelo";
    }
}
$coche = new Coche("Toyota", "Corolla");
$coche->mostrarInfo(); // Coche: Toyota Corolla