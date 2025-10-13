<?php
// Parent Class
class Hewan
{
    protected $nama;

    public function __construct($nama)
    {
        $this->nama = $nama;
    }

    public function getNama()
    {
        return $this->nama;
    }
}

// Child Class
class Kucing extends Hewan
{
    public function suara()
    {
        return 'Meow';
    }
}

// Membuat objek dari class Kucing
$kucing = new Kucing('Tom');

echo $kucing->getNama(); // Output: Tom
echo "<br>";
echo $kucing->suara();   // Output: Meow
?>
