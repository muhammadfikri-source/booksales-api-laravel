<?php
$fruits = ['pepaya','mangga','jambu'];
// $fruits[0]= 'jeruk';
// unset($fruits[1]);
// $fruits[]='naga';
// echo $fruits[3];
echo'...cetak velue dari array...';
foreach($fruits as $fruit){
    echo '<br> nama buah : ' . $fruit;
}

echo'<br>';
echo'...cetak velue darikey array...';

foreach($fruits as $id=>$fruit){
    echo '<br> array buah : ' . $id;
}
echo'<br>';
echo'...cetak velue darikey array...';

foreach($fruits as $id=>$fruit){
    echo '<br> array buah : ' . $id . 'adalah buah' . $fruit;
}
?>