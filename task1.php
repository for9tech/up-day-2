<?php
abstract class Animal {
    public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce() {
        echo "Меня зовут {$this->name}, и я говорю: " . $this->makeSound() . "<br>";
    }
}

class Dog extends Animal {
    public function makeSound() {
        return "Гав!";
    }

    public function play() {
        echo "{$this->name} радостно виляет хвостом и приносит палку.<br>";
    }
}

class Cat extends Animal {
    public function makeSound() {
        return "Мяу!";
    }

    public function play() {
        echo "{$this->name} гоняется за клубком ниток.<br>";
    }
}

class Cow extends Animal {
    public function makeSound() {
        return "Му-у!";
    }
}

interface Pet {
    public function play();
}

$animals = [
    new Dog("Шарик"),
    new Cat("Мурка"),
    new Cow("Бурёнка"),
    new Dog("Бобик"),
    new Cat("Барсик")
];

echo "<h3>Знакомство с животными:</h3>";
foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<h3>Играем с домашними животными:</h3>";
foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    }
}