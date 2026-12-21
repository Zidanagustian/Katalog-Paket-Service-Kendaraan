<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('01 - registrasi berhasil mengembalikan 201 dan token', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Zidan Agustian',
        'email' => 'zidan@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'message',
            'user' => ['id', 'name', 'email'],
            'token',
        ])
        ->assertJsonPath('user.email', 'zidan@example.com');

    $this->assertDatabaseHas('users', ['email' => 'zidan@example.com']);
    $this->assertDatabaseCount('personal_access_tokens', 1);
});

test('02 - registrasi dengan email duplikat mengembalikan 422', function () {
    User::factory()->create(['email' => 'zidan@example.com']);

    $response = $this->postJson('/api/register', [
        'name' => 'Zidan Lain',
        'email' => 'zidan@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('03 - login berhasil mengembalikan 200 dan token', function () {
    $user = User::factory()->create([
        'email' => 'zidan@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'zidan@example.com',
        'password' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'message',
            'user' => ['id', 'name', 'email'],
            'token',
        ])
        ->assertJsonPath('user.id', $user->id);
});

test('04 - login dengan password salah mengembalikan 401', function () {
    User::factory()->create([
        'email' => 'zidan@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'zidan@example.com',
        'password' => 'password-salah',
    ]);

    $response->assertStatus(401)
        ->assertExactJson(['message' => 'Email atau password salah.']);
});

test('04b - login dengan email tidak terdaftar juga mengembalikan 401 dengan pesan sama', function () {
    $response = $this->postJson('/api/login', [
        'email' => 'tidak-ada@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(401)
        ->assertExactJson(['message' => 'Email atau password salah.']);
});

test('15 - profile dengan token valid mengembalikan 200', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/profile');

    $response->assertOk()
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.email', $user->email)
        ->assertJsonMissingPath('data.password');
});

test('15b - profile tanpa token mengembalikan 401 JSON', function () {
    $response = $this->getJson('/api/profile');

    $response->assertStatus(401)
        ->assertExactJson(['message' => 'Unauthenticated.']);
});

test('16 - profile dengan token palsu mengembalikan 401', function () {
    $response = $this->withHeader('Authorization', 'Bearer abc123')
        ->getJson('/api/profile');

    $response->assertStatus(401)
        ->assertExactJson(['message' => 'Unauthenticated.']);
});

test('17 - logout menghapus token yang sedang dipakai', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/logout');

    $response->assertOk()
        ->assertExactJson(['message' => 'Logout berhasil.']);

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

test('18 - profile memakai token setelah logout mengembalikan 401', function () {
    $user = User::factory()->create();
    $plainTextToken = $user->createToken('test')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$plainTextToken)
        ->postJson('/api/logout')
        ->assertOk();

    // Reset guard agar user dari request sebelumnya tidak tersimpan di memori test.
    $this->app['auth']->forgetGuards();

    $response = $this->withHeader('Authorization', 'Bearer '.$plainTextToken)
        ->getJson('/api/profile');

    $response->assertStatus(401)
        ->assertExactJson(['message' => 'Unauthenticated.']);
});
