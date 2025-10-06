<?php
namespace Corbielle\App;
class Calculator
{
    public function addition(int $a, int $b): int
    {
        return $a + $b;
    }

    public function subtraction(int $a, int $b): int
    {
        return $a - $b;
    }

    public function multiplication(int $a, int $b): int
    {
        return $a * $b;
    }

    // ✅ TDD : Implémentation de la division
    public function division(int $a, int $b): float
    {
        if ($b === 0) {
            throw new \InvalidArgumentException("Division par zéro impossible.");
        }

        return $a / $b;
    }
}

