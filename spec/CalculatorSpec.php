<?php

namespace spec\App;

use App\Calculator;
use App\AdderService;
use PhpSpec\ObjectBehavior;

class CalculatorSpec extends ObjectBehavior
{
    function let(AdderService $adder)
    {
        $this->beConstructedWith($adder);
    }

    function it_delegates_addition_to_adder_service(AdderService $adder)
    {
        $adder->add(2, 3)->willReturn(5);

        $this->sumTwoNumbers(2, 3)->shouldReturn(5);

        $adder->add(2, 3)->shouldHaveBeenCalled();
    }
}




