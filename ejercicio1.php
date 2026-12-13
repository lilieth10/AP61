<?php
//Escribe un programa para imprimir el área y el perímetro de un triángulo creando una clase llamada 'Triangle'. El triángulo tendrá como propiedades sus 3 lados. Puedes utilizar un constructor. Utiliza la fórmula de Heron.

//Ejemplo con lados 3, 4 y 5:
//s = (3 + 4 + 5) / 2 = 6
//área = √(6 × 3 × 2 × 1) = √36 = 6
//perímetro = 3 + 4 + 5 = 12

class Triangle {
    private $side1;
    private $side2;
    private $side3;

    public function __construct($side1, $side2, $side3) {
        $this->side1 = $side1;
        $this->side2 = $side2;
        $this->side3 = $side3;
    }

    public function getPerimeter() {
        return $this->side1 + $this->side2 + $this->side3;
    }

    public function getArea() {
        $s = $this->getPerimeter() / 2; 
        return sqrt($s * ($s - $this->side1) * ($s - $this->side2) * ($s - $this->side3));
    }


}
$triangle = new Triangle(3, 4, 5);

echo "<p>Perimetro: " . $triangle->getPerimeter() . "</p>";
echo "<p>Area: " . $triangle->getArea() . "</p>";
