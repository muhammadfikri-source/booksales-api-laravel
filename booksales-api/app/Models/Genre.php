<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model {
    public $genres = [
        ["id" => 1, "nama" => "Fiksi"],
        ["id" => 2, "nama" => "Non-Fiksi"],
        ["id" => 3, "nama" => "Petualangan"],
        ["id" => 4, "nama" => "Romantis"],
        ["id" => 5, "nama" => "Fantasi"],
    ];

    public function getAll() {
        return $this->genres;
    }
}

