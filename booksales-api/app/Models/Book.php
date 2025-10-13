<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model {
    public $books = [
        [
            "id" => 1,
            "judul" => "Laskar Pelangi",
            "penerbit" => "Bentang Pustaka",
            "pengarang" => "Andrea Hirata",
            "harga" => 85000,
        ],
        [
            "id" => 2,
            "judul" => "Negeri 5 Menara",
            "penerbit" => "Gramedia",
            "pengarang" => "Ahmad Fuadi",
            "harga" => 95000,
        ],
    ];

    public function getBooks(){
        return $this -> books;
    }
}
