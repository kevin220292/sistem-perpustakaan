<?php

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    $this->category = Category::factory()->create();
    $this->book = Book::factory()->create(['category_id' => $this->category->id, 'jumlah' => 5, 'stok' => 5]);
    $this->member = Member::factory()->create();
});

it('shows borrowing list', function () {
    Borrowing::factory(3)->create(['book_id' => $this->book->id, 'member_id' => $this->member->id]);

    $this->get(route('borrowings.index'))
        ->assertOk()
        ->assertSee('Peminjaman');
});

it('can create borrowing and decrements stock', function () {
    $this->post(route('borrowings.store'), [
        'member_id' => $this->member->id,
        'book_id' => $this->book->id,
        'tanggal_pinjam' => now()->toDateString(),
        'batas_pengembalian' => now()->addDays(7)->toDateString(),
    ])->assertRedirect(route('borrowings.index'));

    $this->assertDatabaseHas('borrowings', [
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'status' => 'Dipinjam',
    ]);

    $this->book->refresh();
    expect($this->book->stok)->toBe(4);
});

it('cannot borrow when stok is 0', function () {
    $this->book->update(['stok' => 0]);

    $this->post(route('borrowings.store'), [
        'member_id' => $this->member->id,
        'book_id' => $this->book->id,
        'tanggal_pinjam' => now()->toDateString(),
        'batas_pengembalian' => now()->addDays(7)->toDateString(),
    ])->assertSessionHasErrors('book_id');
});

it('can return book and increments stock', function () {
    $borrowing = Borrowing::factory()->create([
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'status' => 'Dipinjam',
    ]);

    $this->book->update(['stok' => 4]);

    $this->patch(route('borrowings.return', $borrowing))
        ->assertRedirect(route('borrowings.index'));

    $borrowing->refresh();
    expect($borrowing->status)->toBe('Dikembalikan');
    expect($borrowing->tanggal_kembali)->not->toBeNull();

    $this->book->refresh();
    expect($this->book->stok)->toBe(5);
});

it('validates member is required', function () {
    $this->post(route('borrowings.store'), [
        'member_id' => '',
        'book_id' => $this->book->id,
        'tanggal_pinjam' => now()->toDateString(),
        'batas_pengembalian' => now()->addDays(7)->toDateString(),
    ])->assertSessionHasErrors('member_id');
});

it('validates book is required', function () {
    $this->post(route('borrowings.store'), [
        'member_id' => $this->member->id,
        'book_id' => '',
        'tanggal_pinjam' => now()->toDateString(),
        'batas_pengembalian' => now()->addDays(7)->toDateString(),
    ])->assertSessionHasErrors('book_id');
});

it('deletes borrowing and restores stock if still borrowed', function () {
    $this->book->update(['stok' => 3]);

    $borrowing = Borrowing::factory()->create([
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'status' => 'Dipinjam',
    ]);

    $this->delete(route('borrowings.destroy', $borrowing))
        ->assertRedirect(route('borrowings.index'));

    $this->book->refresh();
    expect($this->book->stok)->toBe(4);
});

it('shows create form', function () {
    $this->get(route('borrowings.create'))->assertOk();
});

it('shows edit form', function () {
    $borrowing = Borrowing::factory()->create([
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
    ]);
    $this->get(route('borrowings.edit', $borrowing))->assertOk();
});
