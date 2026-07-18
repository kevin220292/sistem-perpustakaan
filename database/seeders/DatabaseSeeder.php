<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        $categories = collect(['Novel', 'Teknologi', 'Pendidikan', 'Sejarah', 'Komik'])
            ->mapWithKeys(fn (string $nama) => [
                $nama => Category::create([
                    'nama' => $nama,
                    'deskripsi' => 'Koleksi buku '.$nama,
                ])->id,
            ]);

        Book::factory(100)->create([
            'category_id' => fn () => $categories->random(),
        ]);

        Member::factory(50)->create();

        $books = Book::all();
        $members = Member::all();

        Borrowing::factory(30)->create([
            'book_id' => fn () => $books->random()->id,
            'member_id' => fn () => $members->random()->id,
        ]);
    }
}
