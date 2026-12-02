<?php
class Book
{
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages)
    {
        $this->title = $title;
        $this->author = $author;
        $this->pages = $pages;
        $this->setYear($year);
    }

    public function getYear()
    {
        return $this->year;
    }

    public function setYear($y)
    {
        $this->year = ($y < 1450 || $y > (int)date('Y')) ? 0 : $y;
    }

    public function isThick()
    {
        return $this->pages > 500;
    }

    public function getInfo()
    {
        $year = $this->year > 0 ? $this->year . ' г.' : 'год неизвестен';
        return "\"{$this->title}\", {$this->author}, {$year}, {$this->pages} стр.";
    }
}

$books = [
    new Book("Война и мир", "Л. Н. Толстой", 1869, 1225),
    new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480),
    new Book("Преступление и наказание", "Ф. М. Достоевский", 1866, 672)
];

foreach ($books as $book) {
    echo $book->getInfo();
    if ($book->isThick()) {
        echo " — объёмное издание";
    }
    echo "<br>";
}

echo "<br>";

$books[1]->setYear(2050);
echo $books[1]->getInfo() . "<br>";
echo "Год издания: " . $books[1]->getYear() . "<br>";

$books[1]->setYear(1940);
echo $books[1]->getInfo() . "<br>";