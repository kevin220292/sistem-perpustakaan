<?php

use App\Models\Member;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('shows member list', function () {
    Member::factory(5)->create();

    $this->get(route('members.index'))
        ->assertOk()
        ->assertSee('Anggota');
});

it('can create member', function () {
    $data = [
        'nomor_anggota' => 'ANG-00001',
        'nama' => 'Budi Santoso',
        'jenis_kelamin' => 'Laki-laki',
        'tanggal_lahir' => '1995-05-15',
        'alamat' => 'Jl. Sudirman No. 1',
        'telepon' => '081234567890',
        'email' => 'budi@test.com',
    ];

    $this->post(route('members.store'), $data)
        ->assertRedirect(route('members.index'));

    $this->assertDatabaseHas('members', ['nomor_anggota' => 'ANG-00001']);
});

it('validates nomor_anggota is unique', function () {
    Member::factory()->create(['nomor_anggota' => 'ANG-00001']);

    $this->post(route('members.store'), [
        'nomor_anggota' => 'ANG-00001',
        'nama' => 'Dup',
        'jenis_kelamin' => 'Laki-laki',
        'email' => 'dup@test.com',
    ])->assertSessionHasErrors('nomor_anggota');
});

it('validates email is unique', function () {
    Member::factory()->create(['email' => 'taken@test.com']);

    $this->post(route('members.store'), [
        'nomor_anggota' => 'ANG-99999',
        'nama' => 'Dup Email',
        'jenis_kelamin' => 'Perempuan',
        'email' => 'taken@test.com',
    ])->assertSessionHasErrors('email');
});

it('validates nama is required', function () {
    $this->post(route('members.store'), [
        'nomor_anggota' => 'ANG-00002',
        'nama' => '',
        'jenis_kelamin' => 'Laki-laki',
        'email' => 'x@test.com',
    ])->assertSessionHasErrors('nama');
});

it('can update member', function () {
    $member = Member::factory()->create();

    $this->put(route('members.update', $member), [
        'nomor_anggota' => $member->nomor_anggota,
        'nama' => 'Updated Name',
        'jenis_kelamin' => $member->jenis_kelamin,
        'email' => $member->email,
    ])->assertRedirect(route('members.index'));

    $this->assertDatabaseHas('members', ['id' => $member->id, 'nama' => 'Updated Name']);
});

it('can delete member', function () {
    $member = Member::factory()->create();

    $this->delete(route('members.destroy', $member))
        ->assertRedirect(route('members.index'));

    $this->assertDatabaseMissing('members', ['id' => $member->id]);
});
