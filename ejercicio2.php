<?php
// Imprimir el promedio de tres números mediante una clase 'Average'
// con un método para calcular e imprimir el promedio.

class Average {
    private $num1;
    private $num2;
    private $num3;

    public function __construct($num1, $num2, $num3) {
        $this->num1 = $num1;
        $this->num2 = $num2;
        $this->num3 = $num3;
    }

    public function calculateAverage() {
        $average = ($this->num1 + $this->num2 + $this->num3) / 3;
        echo "<p>El promedio es: " . $average . "</p>";
    }
}

$avg = new Average(10, 20, 30);
$avg->calculateAverage();