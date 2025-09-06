<?php

namespace App\Model;

class Employee
{
    public string $name;
    public float $grossSalary;
    public string $departament;

    public function __construct(string $name, float $grossSalary, string $departament)
    {
        $this->name = $name;
        $this->grossSalary = $grossSalary;
        $this->departament = $departament;
    }

    /**
     * En Colombia un empleado aporta ~4% salud y ~4% pensión (entonces, aplicando esto se hacen las operaciones jaja).
     */

    public function netSalary(): float
    {
        $health = $this->grossSalary * 0.04;
        $pension = $this->grossSalary * 0.04;
        $retention = $health + $pension;
        return $this->grossSalary - $retention;
    }
}
?>