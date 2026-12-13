<!-- Imprime la suma, la diferencia y el producto de dos números complejos creando una clase llamada 'Complex' con métodos separados para cada operación cuyas partes real e imaginaria son introducidas por el usuario, a través de un formulario (usa el constructor). Crea también el método que obtiene la salida formateada como A + Bj.

Consulta como se opera con números complejos en la página  Operaciones con números complejos. -->
<?php
class Complex {
    private $real;
    private $imaginary;

    public function __construct($real, $imaginary) {
        $this->real = $real;
        $this->imaginary = $imaginary;
    }

    public function add($other) {
        $newReal = $this->real + $other->real;
        $newImaginary = $this->imaginary + $other->imaginary;
        return new Complex($newReal, $newImaginary);
    }

    public function subtract($other) {
        $newReal = $this->real - $other->real;
        $newImaginary = $this->imaginary - $other->imaginary;
        return new Complex($newReal, $newImaginary);
    }

    public function multiply($other) {
        $newReal = ($this->real * $other->real) - ($this->imaginary * $other->imaginary);
        $newImaginary = ($this->real * $other->imaginary) + ($this->imaginary * $other->real);
        return new Complex($newReal, $newImaginary);
    }

    public function format() {
        if ($this->imaginary >= 0) {
            return $this->real . " + " . $this->imaginary . "j";
        } else {
            return $this->real . " - " . abs($this->imaginary) . "j";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Números complejos</title>
</head>
<body>
    <h2>Operaciones con números complejos</h2>

    <form method="post">
        <h3>Número 1</h3>
        Real: <input type="number" name="real1" step="any" required>
        Imaginaria: <input type="number" name="imag1" step="any" required>

        <h3>Número 2</h3>
        Real: <input type="number" name="real2" step="any" required>
        Imaginaria: <input type="number" name="imag2" step="any" required>

        <br><br>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $c1 = new Complex((float) $_POST["real1"], (float) $_POST["imag1"]);
        $c2 = new Complex((float) $_POST["real2"], (float) $_POST["imag2"]);

        echo "<p>Número 1: " . $c1->format() . "</p>";
        echo "<p>Número 2: " . $c2->format() . "</p>";
        echo "<p>Suma: " . $c1->add($c2)->format() . "</p>";
        echo "<p>Diferencia: " . $c1->subtract($c2)->format() . "</p>";
        echo "<p>Producto: " . $c1->multiply($c2)->format() . "</p>";
    }
    ?>
</body>
</html>