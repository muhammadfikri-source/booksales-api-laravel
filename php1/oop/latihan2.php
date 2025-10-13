<?php
// Nama class biasanya diawali dengan huruf besar
class Lingkaran {
    private $jariJari; // property
    const PHI = 3.14;  // konstanta

    // constructor
    function __construct($r) {
        $this->jariJari = $r;
    }

    // method untuk menghitung luas
    function getLuas() {
        return self::PHI * $this->jariJari * $this->jariJari;
    }

    // method untuk menghitung keliling
    function getKeliling() {
        return 2 * self::PHI * $this->jariJari;
    }
}

// membuat objek
$lingkaran1 = new Lingkaran(10);
$lingkaran2 = new Lingkaran(7);

// menampilkan hasil
echo "Luas lingkaran 1 = " . $lingkaran1->getLuas() . "<br>";
echo "Keliling lingkaran 1 = " . $lingkaran1->getKeliling() . "<br><br>";

echo "Luas lingkaran 2 = " . $lingkaran2->getLuas() . "<br>";
echo "Keliling lingkaran 2 = " . $lingkaran2->getKeliling() . "<br>";
?>
