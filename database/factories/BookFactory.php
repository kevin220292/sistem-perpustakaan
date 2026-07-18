<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        $jumlah = fake()->numberBetween(1, 20);

        return [
            'category_id' => Category::factory(),
            'isbn' => fake()->unique()->numerify('978-###-###-####'),
            'judul' => fake()->words(3, true),
            'penulis' => fake()->name(),
            'penerbit' => fake()->company(),
            'tahun_terbit' => fake()->numberBetween(1990, 2025),
            'jumlah' => $jumlah,
            'stok' => $jumlah,
            'lokasi_rak' => strtoupper(fake()->randomLetter).'-'.fake()->numberBetween(1, 20),
            'deskripsi' => fake()->paragraph(),
        ];
    }
}
