<?php
class Product
{
    public $title;
    public $price;

    public function __construct($title, $price)
    {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo()
    {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent)
    {
        return $this->price - $this->price * $percent / 100;
    }
}

class Cart
{
    private $items = [];
    public static $totalCarts = 0;

    public function __construct()
    {
        self::$totalCarts++;
    }

    public function addProduct(Product $p)
    {
        $this->items[] = $p;
    }

    public function getTotal()
    {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount()
    {
        return count($this->items);
    }

    public function printReceipt()
    {
        echo "===== ЧЕК =====<br>";

        if ($this->getCount() === 0) {
            echo "Корзина пуста<br>";
            return;
        }

        foreach ($this->items as $i => $item) {
            echo ($i + 1) . ". {$item->title} — " . number_format($item->price, 2, '.', ' ') . " руб.<br>";
        }

        $total = $this->getTotal();
        echo "Количество товаров: " . $this->getCount() . "<br>";
        echo "Сумма: " . number_format($total, 2, '.', ' ') . " руб.<br>";

        if ($total > 10000) {
            $discount = $total * 0.05;
            $total -= $discount;
            echo "Скидка 5%: " . number_format($discount, 2, '.', ' ') . " руб.<br>";
        }

        echo "К оплате: " . number_format($total, 2, '.', ' ') . " руб.<br><br>";
    }
}

$cart = new Cart();
$cart->addProduct(new Product("Смартфон", 25000));
$cart->addProduct(new Product("Учебник по PHP", 900));
$cart->addProduct(new Product("Наушники", 3500));
$cart->addProduct(new Product("Чехол", 700));
$cart->printReceipt();

$cart2 = new Cart();
$cart2->addProduct(new Product("Мышь", 1200));
$cart2->addProduct(new Product("Клавиатура", 2400));
$cart2->printReceipt();

echo "Создано корзин: " . Cart::$totalCarts . "<br>";