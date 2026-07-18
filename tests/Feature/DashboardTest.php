<?php

use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('shows dashboard', function () {
    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Dashboard');
});

it('shows statistics', function () {
    $this->get(route('dashboard'))
        ->assertSee('Total Buku')
        ->assertSee('Total Kategori')
        ->assertSee('Total Anggota');
});

it('requires authentication', function () {
    auth()->logout();
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});
