<?php 

$str ='belajar bahasa pemOGRaman php';

$str = strtoupper($str);
echo '<br>' . $str;

$str = strtolower($str);
echo '<br>' . $str;

$str = ucfirst($str);
echo '<br>' . $str;

$str = ucwords($str);
echo '<br>' . $str;
echo '<br><br>';

$fruits =['apel','pepaya','mangga'];
sort($fruits);
foreach ($fruits as $fruit){
    echo $fruit . '<br>';
}

arsort($fruits);
foreach ($fruits as $fruit){
    echo $fruit . '<br>';
}
?>