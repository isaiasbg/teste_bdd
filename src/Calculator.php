<?php

namespace App;

final class Calculator
{
    private AdderService $adder;

    public function __construct(AdderService $adder)
    {
        $this->adder = $adder;
    }

    public function sumTwoNumbers(int $a, int $b): int
    {
        return $this->adder->add($a, $b);
    }
}




