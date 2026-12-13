<?php
/*
Crear una clase llamada 'Matrix' que contenga un constructor que inicialice un array bi-dimensional con el número de filas y el número de columnas pasados al constructor.

Métodos: obtener filas, obtener columnas, establecer elemento (i,j), llenar la matriz, mostrar en tabla HTML.

Genera dos instancias de Matrix con valores aleatorios e imprime la matriz. Después:
- Sumar: si no se puede, "Arrays cannot be added".
- Multiplicar: si no se puede, "Arrrays cannot be multiplied".
*/

class Matrix {
    private $rows;
    private $cols;
    private $data;

    public function __construct($rows, $cols) {
        $this->rows = $rows;
        $this->cols = $cols;
        $this->data = [];

        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $this->data[$i][$j] = 0;
            }
        }
    }

    public function getRows() {
        return $this->rows;
    }

    public function getCols() {
        return $this->cols;
    }

    public function setElement($i, $j, $value) {
        $this->data[$i][$j] = $value;
    }

    public function fillRandom() {
        for ($i = 0; $i < $this->rows; $i++) {
            for ($j = 0; $j < $this->cols; $j++) {
                $this->data[$i][$j] = rand(1, 9);
            }
        }
    }

    public function display() {
        echo "<table border='1' cellpadding='8'>";
        for ($i = 0; $i < $this->rows; $i++) {
            echo "<tr>";
            for ($j = 0; $j < $this->cols; $j++) {
                echo "<td>" . $this->data[$i][$j] . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }

    public function add($other) {
        if ($this->rows != $other->rows || $this->cols != $other->cols) {
            return null;
        }

        $result = new Matrix($this->rows, $this->cols);

        for ($i = 0; $i < $this->rows; $i++) {
            for ($j = 0; $j < $this->cols; $j++) {
                $result->setElement($i, $j, $this->data[$i][$j] + $other->data[$i][$j]);
            }
        }

        return $result;
    }

    public function multiply($other) {
        if ($this->cols != $other->rows) {
            return null;
        }

        $result = new Matrix($this->rows, $other->cols);

        for ($i = 0; $i < $this->rows; $i++) {
            for ($j = 0; $j < $other->cols; $j++) {
                $sum = 0;
                for ($k = 0; $k < $this->cols; $k++) {
                    $sum += $this->data[$i][$k] * $other->data[$k][$j];
                }
                $result->setElement($i, $j, $sum);
            }
        }

        return $result;
    }
}


$a = new Matrix(2, 3);
$a->fillRandom();
$b = new Matrix(2, 3);
$b->fillRandom();

echo "<h3>Matriz A</h3>";
$a->display();

echo "<h3>Matriz B</h3>";
$b->display();

echo "<h3>Suma A + B</h3>";
$sum = $a->add($b);
if ($sum === null) {
    echo "Arrays cannot be added";
} else {
    $sum->display();
}

echo "<h3>Multiplicación A x B</h3>";
$product = $a->multiply($b);
if ($product === null) {
    echo "Arrrays cannot be multiplied";
} else {
    $product->display();
}

echo "<h3>Matriz C (3x2)</h3>";
$c = new Matrix(3, 2);
$c->fillRandom();
$c->display();

echo "<h3>Multiplicación A x C</h3>";
$product2 = $a->multiply($c);
if ($product2 === null) {
    echo "Arrrays cannot be multiplied";
} else {
    $product2->display();
}