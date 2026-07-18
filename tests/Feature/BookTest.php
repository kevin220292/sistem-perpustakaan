<?php

use App\Models\Book;
use App\Models\Category;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    $this->category = Category::factory()->create();
});

it('shows book list', function () {
    Book::factory(5)->create(['category_id' => $this->category->id]);

    $this->get(route('books.index'))
        ->assertOk()
        ->assertSee('Buku');
});

it('can create book', function () {
    $data = [
        'category_id' => $this->category->id,
        'isbn' => '978-123-456-7890',
        'judul' => 'Laravel Testing',
        'penulis' => 'John Doe',
        'penerbit' => 'Tech Press',
        'tahun_terbit' => 2024,
        'jumlah' => 5,
        'lokasi_rak' => 'A-1',
        'deskripsi' => 'A testing book',
    ];

    $this->post(route('books.store'), $data)
        ->assertRedirect(route('books.index'));

    $this->assertDatabaseHas('books', [
        'isbn' => '978-123-456-7890',
        'stok' => 5,
    ]);
});

it('sets stok equal to jumlah on create', function () {
    $this->post(route('books.store'), [
        'category_id' => $this->category->id,
        'isbn' => '978-111-222-3333',
        'judul' => 'Stock Book',
        'penulis' => 'Jane',
        'jumlah' => 10,
    ]);

    $book = Book::where('isbn', '978-111-222-3333')->first();
    expect($book->stok)->toBe(10);
});

it('validates isbn is unique', function () {
    Book::factory()->create(['isbn' => '978-000-000-0001', 'category_id' => $this->category->id]);

    $this->post(route('books.store'), [
        'category_id' => $this->category->id,
        'isbn' => '978-000-000-0001',
        'judul' => 'Duplicate',
        'penulis' => 'X',
        'jumlah' => 1,
    ])->assertSessionHasErrors('isbn');
});

it('validates jumlah minimum 1', function () {
    $this->post(route('books.store'), [
        'category_id' => $this->category->id,
        'isbn' => '978-999-999-9999',
        'judul' => 'Zero Book',
        'penulis' => 'X',
        'jumlah' => 0,
    ])->assertSessionHasErrors('jumlah');
});

it('can update book', function () {
    $book = Book::factory()->create(['category_id' => $this->category->id, 'jumlah' => 5, 'stok' => 5]);

    $this->put(route('books.update', $book), [
        'category_id' => $this->category->id,
        'isbn' => $book->isbn,
        'judul' => 'Updated Title',
        'penulis' => $book->penulis,
        'jumlah' => 10,
    ])->assertRedirect(route('books.index'));

    $this->assertDatabaseHas('books', ['id' => $book->id, 'judul' => 'Updated Title', 'stok' => 10]);
});

it('can delete book', function () {
    $book = Book::factory()->create(['category_id' => $this->category->id]);

    $this->delete(route('books.destroy', $book))
        ->assertRedirect(route('books.index'));

    $this->assertDatabaseMissing('books', ['id' => $book->id]);
});

it('shows create form', function () {
    $this->get(route('books.create'))->assertOk();
});

it('shows edit form', function () {
    $book = Book::factory()->create(['category_id' => $this->category->id]);
    $this->get(route('books.edit', $book))->assertOk();
});
