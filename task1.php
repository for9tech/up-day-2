<?php
class Fraction {
    private $numerator;
    private $denominator;
    const DEFAULT_DENOMINATOR = 1;

    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;
        if ($denominator == 0) {
            echo "⚠️ Предупреждение: знаменатель не может быть 0. Установлено значение по умолчанию (" . self::DEFAULT_DENOMINATOR . ").<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function __toString() {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name) {
        if ($name === 'decimal') {
            return $this->toDecimal();
        } elseif ($name === 'numerator' || $name === 'denominator') {
            return $this->$name;
        } else {
            return "нет такого свойства";
        }
    }
}

echo "<h3>Задание 1: Класс Дробь</h3>";

$f1 = new Fraction(3, 4);
echo "Дробь f1 (через echo): " . $f1 . "<br>";
echo "Десятичное значение f1 (через ->decimal): " . $f1->decimal . "<br><br>";

$f2 = new Fraction(10, 0);
echo "Дробь f2 (через echo): " . $f2 . "<br>";
echo "Десятичное значение f2: " . $f2->decimal . "<br>";
echo "Числитель f2: " . $f2->numerator . "<br>";
echo "Обращение к несуществующему свойству: " . $f2->invalidProperty . "<br>";