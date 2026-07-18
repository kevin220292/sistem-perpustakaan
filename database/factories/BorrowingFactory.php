<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Borrowing>
 */
class BorrowingFactory extends Factory
{
    protected $model = Borrowing::class;

    public function definition(): array
    {
        $tanggalPinjam = fake()->dateTimeBetween('-3 months', 'now');
        $batasPengembalian = (clone $tanggalPinjam)->modify('+'.fake()->numberBetween(3, 14).' days');
        $isReturned = fake()->boolean(60);

        return [
            'book_id' => Book::factory(),
            'member_id' => Member::factory(),
            'tanggal_pinjam' => $tanggalPinjam,
            'batas_pengembalian' => $batasPengembalian,
            'tanggal_kembali' => $isReturned ? $batasPengembalian : null,
            'status' => $isReturned ? 'Dikembalikan' : 'Dipinjam',
        ];
    }
}
