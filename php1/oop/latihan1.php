<?php

class Fruit {
    // property
    public $name;
    public $color;

    // method
    function getName(){
        return $this->name;
    }

    function getColor(){
        return $this->color;
    }
}

// objek pertama
$apel = new Fruit();
$apel->name = 'Apple';
$apel->color = 'Red';

// objek kedua
$banana = new Fruit();
$banana->name = 'Banana';
$banana->color = 'Yellow';

// tampilkan hasilnya
echo "Nama buah: " . $apel->name . "<br>";
echo "Warna: " . $apel->color . "<br><br>";

echo "Nama buah: " . $banana->name . "<br>";
echo "Warna: " . $banana->color . "<br><br>";

// tampilkan lewat method
echo "Dari method: " . $apel->getName() . " berwarna " . $apel->getColor() . "<br>";
echo "Dari method: " . $banana->getName() . " berwarna " . $banana->getColor() . "<br>";

?>

