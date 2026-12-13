<?php
//Escribe un programa creando una clase 'Empleado' (propiedades: nombre, salarioHora, horasDia), que tenga los siguientes métodos e imprima el salario final.

//getInfo() que toma el salarioHora, el número de horas de trabajo por día del empleado como parámetro y devuelve el salario mensual.
//AddSal() que añade 10€ al salarioHora del empleado si es inferior a 500€ de salario mensual.
//AddWork() que añade 5€ al salarioHora del empleado si el número de horas de trabajo por día es superior a 6 horas.

class Empleado {
    private $nombre;
    private $salarioHora;
    private $horasDia;

    public function __construct($nombre, $salarioHora, $horasDia) {
        $this->nombre = $nombre;
        $this->salarioHora = $salarioHora;
        $this->horasDia = $horasDia;
    }

    public function getInfo($salarioHora, $horasDia) {
        $dias = 20;
        return $salarioHora * $horasDia * $dias;
    }

    public function AddSal() {
        $mensual = $this->getInfo($this->salarioHora, $this->horasDia);

        if ($mensual < 500) {
            $this->salarioHora = $this->salarioHora + 10;
        }
    }

    public function AddWork() {
        if ($this->horasDia > 6) {
            $this->salarioHora = $this->salarioHora + 5;
        }
    }

    public function mostrarSalarioFinal() {
        $final = $this->getInfo($this->salarioHora, $this->horasDia);
        echo "<p>Empleado: " . $this->nombre . "</p>";
        echo "<p>Salario por hora final: " . $this->salarioHora . " €</p>";
        echo "<p>Salario mensual final: " . $final . " €</p>";
    }
}

$empleado = new Empleado("Lilieth", 3, 8);
$empleado->AddSal();
$empleado->AddWork();
$empleado->mostrarSalarioFinal();

