 <?php


//satu baris

$fruit = ['name' => 'apel','color' => 'red', 'price' => 500];

 $car = [
    'name' => 'mobil',
    'model' => 'toyota',
    'year' => 2004,

];
foreach ($fruit as $a=>$b){
    echo "$a : $b <br>";

}
 echo '<br><br>';
foreach ($car as $x =>$c){
    echo "$x : $c <br>";
}
 ?>