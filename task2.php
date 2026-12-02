<?php
class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Персонаж '{$this->name}' создан. HP: {$this->hp}, Уровень: {$this->level}";
    }

    public function takeDamage($dmg) {
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "Получен урон: {$dmg}. Текущее HP: {$this->hp}";
    }

    public function heal($amount) {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->log[] = "Исцеление на {$amount}. Текущее HP: {$this->hp}";
    }

    public function levelUp() {
        $this->level++;
        $this->log[] = "Уровень повышен до {$this->level}!";
    }

    public function __toString() {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    public function __call($name, $args) {
        if (str_starts_with($name, 'attackWith')) {
            $weapon = substr($name, 10); // "attackWith" состоит из 10 символов
            $dmg = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $target = $args[0] ?? "неизвестный враг";
            $this->log[] = "Атака оружием {$weapon}: урон {$dmg} по цели '{$target}'";
            return "⚔️ Нанесено {$dmg} урона цели '{$target}' оружием {$weapon}<br>";
        }
        return "❌ Такой способности нет<br>";
    }

    public function printLog() {
        echo "<h4>Журнал событий персонажа {$this->name}:</h4>";
        echo "<ol>";
        foreach ($this->log as $entry) {
            echo "<li>{$entry}</li>";
        }
        echo "</ol>";
    }
}

echo "<h3>Задание 2: Игровой персонаж</h3>";

$hero = new GameCharacter("Артур");


echo $hero->attackWithSword("Гоблин");
echo $hero->attackWithBow("Орк");
echo $hero->attackWithAxe("Дракон");


$hero->takeDamage(30);
$hero->heal(15);
$hero->levelUp();


echo $hero->flyToTheMoon();


echo "<br><strong>" . $hero . "</strong><br><br>";


$hero->printLog();