<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Data dummy buku, pastikan author_id sesuai jumlah data di AuthorSeeder
        Book::insert([
            [
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'publisher' => 'Bloomsbury',
                'year' => 1997,
                'author_id' => 1,
            ],
            [
                'title' => 'A Game of Thrones',
                'publisher' => 'Bantam Spectra',
                'year' => 1996,
                'author_id' => 2,
            ],
            [
                'title' => 'Kafka on the Shore',
                'publisher' => 'Vintage',
                'year' => 2002,
                'author_id' => 3,
            ],
            [
                'title' => 'Hafalan Shalat Delisa',
                'publisher' => 'Republika',
                'year' => 2005,
                'author_id' => 4,
            ],
            [
                'title' => 'Laskar Pelangi',
                'publisher' => 'Bentang Pustaka',
                'year' => 2005,
                'author_id' => 5,
            ],
            [
                'title' => 'Harry Potter and the Chamber of Secrets',
                'publisher' => 'Bloomsbury',
                'year' => 1998,
                'author_id' => 1, // masih penulis yang sama, boleh
            ],
        ]);
    }
}
