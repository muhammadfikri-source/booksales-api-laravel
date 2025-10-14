<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        // Data dummy penulis (email dibuat unik biar tidak error)
        Author::insert([
            [
                'name' => 'J.K. Rowling',
                'email' => 'jk.rowling@hogwarts.uk',
            ],
            [
                'name' => 'George R.R. Martin',
                'email' => 'grrm@westeros.com',
            ],
            [
                'name' => 'Haruki Murakami',
                'email' => 'haruki.murakami@tokyo.jp',
            ],
            [
                'name' => 'Tere Liye',
                'email' => 'tere.li@example.id',
            ],
            [
                'name' => 'Andrea Hirata',
                'email' => 'andrea.hirata@belitong.id',
            ],
        ]);
    }
}
