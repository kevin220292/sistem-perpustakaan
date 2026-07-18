<?php

use App\Models\Category;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('requires authentication', function () {
    auth()->logout();
    $this->get(route('categories.index'))->assertRedirect(route('login'));
});

it('shows category list', function () {
    Category::factory(5)->create();

    $this->get(route('categories.index'))
        ->assertOk()
        ->assertSee('Kategori Buku');
});

it('can create category', function () {
    $data = ['nama' => 'Fiksi', 'deskripsi' => 'Buku fiksi'];

    $this->post(route('categories.store'), $data)
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', $data);
});

it('validates nama is required', function () {
    $this->post(route('categories.store'), ['nama' => ''])
        ->assertSessionHasErrors('nama');
});

it('validates nama is unique', function () {
    Category::factory()->create(['nama' => 'Fiksi']);

    $this->post(route('categories.store'), ['nama' => 'Fiksi'])
        ->assertSessionHasErrors('nama');
});

it('can update category', function () {
    $category = Category::factory()->create();

    $this->put(route('categories.update', $category), ['nama' => 'Updated'])
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', ['id' => $category->id, 'nama' => 'Updated']);
});

it('can delete category', function () {
    $category = Category::factory()->create();

    $this->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

it('shows create form', function () {
    $this->get(route('categories.create'))->assertOk();
});

it('shows edit form', function () {
    $category = Category::factory()->create();
    $this->get(route('categories.edit', $category))->assertOk();
});
