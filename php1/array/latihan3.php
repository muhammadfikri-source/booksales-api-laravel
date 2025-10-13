<?php

$fruits = [
    ['name' => 'pepaya', 'color' => 'orange', 'price' => 5000],
    ['name' => 'apel', 'color' => 'red', 'price' => 5000],
    ['name' => 'jambu', 'color' => 'green', 'price' => 5000],
];

// versi asli kamu (diperbaiki sedikit biar tidak error)
echo $fruits[0]['name'] . ': warna: ' . $fruits[0]['color'] . ', harga: ' . $fruits[0]['price'] . '<br>';
echo $fruits[1]['name'] . ': warna: ' . $fruits[1]['color'] . ', harga: ' . $fruits[1]['price'] . '<br>';
echo $fruits[2]['name'] . ': warna: ' . $fruits[2]['color'] . ', harga: ' . $fruits[2]['price'] . '<br>';

echo "<hr>"; // pemisah biar rapi

// versi pakai foreach
foreach ($fruits as $fruit) {
    echo $fruit['name'] . ': warna: ' . $fruit['color'] . ', harga: ' . $fruit['price'] . '<br>';
}

?>
