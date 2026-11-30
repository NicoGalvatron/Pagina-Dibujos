<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Donaciones extends BaseConfig
{
    // Texto que ve el donante en la pantalla de Mercado Pago
    public string $titulo = 'Donación a (nombre del proyecto)';

    // Límites del monto, en pesos
    public float $minimo = 100;
    public float $maximo = 500000;

    // Botones de monto rápido que aparecen en el formulario
    public array $montosSugeridos = [500, 1000, 2000, 5000];
}
