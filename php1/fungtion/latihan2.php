<?php

function salam() {
    echo '<br> Selamat belajar PHP';
}

function sapa($kawan){
    echo '<br> selamat pagi ' . $kawan;
}

function kabar($kawan ='budi'){
    echo '<br> apa kabar?' . $kawan;
}
salam();

$nama='fikri';
sapa($nama);

kabar();
?>
