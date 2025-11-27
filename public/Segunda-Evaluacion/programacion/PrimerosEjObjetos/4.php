<?php
class CuentaBancaria {
    private $titular;
    private $saldo;

    // Constructor
    public function __construct($titular, $saldoInicial) {
        $this->titular = $titular;
        $this->saldo = $saldoInicial;
    }

    // Método para depositar dinero
    public function depositar($cantidad) {
        if ($cantidad > 0) {
            $this->saldo += $cantidad;
        }
    }

    // Método para retirar dinero
    public function retirar($cantidad) {
        if ($cantidad > 0 && $cantidad <= $this->saldo) {
            $this->saldo -= $cantidad;
        } else {
            echo "Saldo insuficiente para retirar $cantidad.<br>";
        }
    }

    // Método para obtener el saldo
    public function getSaldo() {
        return $this->saldo;
    }
}

?>
