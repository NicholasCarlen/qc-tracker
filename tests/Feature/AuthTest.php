<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('login and register pages load', function () {
    $this->get('/login')->assertOk();
    $this->get('/register')->assertOk();
});

test('user can register as a member', function () {
    $this->post('/register', [
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/qc-submissions');

    $this->assertAuthenticated();

    expect(User::first()->role)->toBe('member');
});

test('user can log in with correct password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect('/qc-submissions');

    $this->assertAuthenticatedAs($user);
});

test('user cannot log in with wrong password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('user can log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/logout')->assertRedirect('/');

    $this->assertGuest();
});

test('guest is redirected to login', function () {
    $this->get('/qc-submissions')->assertRedirect('/login');
});
