<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model {
    public $authors = [
        ["id" => 1, "nama" => "Andrea Hirata", "negara" => "Indonesia"],
        ["id" => 2, "nama" => "Tere Liye", "negara" => "Indonesia"],
        ["id" => 3, "nama" => "J.K. Rowling", "negara" => "Inggris"],
        ["id" => 4, "nama" => "Ahmad Fuadi", "negara" => "Indonesia"],
        ["id" => 5, "nama" => "George Orwell", "negara" => "Inggris"],
    ];

    public function getAll() {
        return $this->authors;
    }
}

