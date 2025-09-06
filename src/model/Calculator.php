<?php

namespace App\Model;

class Calculator
{
    /**
     * Calcula interés compuesto
     * M = P * (1 + r)^n
     * @param float $principal
     * @param float $annualRate  (ej. 0.05 para 5%)
     * @param int $periods       (n — número de periodos)
     * @return float
     */

    public function compoundInterest(float $principal, float $rate, int $periods): float
    {
        return $principal * pow((1 + $rate), $periods);
    }

    /**
     * Conversión de velocidad km/h a m/s
     * @param float $kmh
     * @return float
     */

    public function kmhToMs(float $kmh): float
    {
        return $kmh / 3.6;
    }

    /**
     * Conversión temperatura Celsius a Fahrenheit
     */

    public function celsiusToFahrenheit(float $celsius): float
    {
        return ($celsius * 9/5) + 32;
    }
}
?>