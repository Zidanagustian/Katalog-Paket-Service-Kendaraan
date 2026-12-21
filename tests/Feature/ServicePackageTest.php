<?php

use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('05 - menampilkan seluruh data paket servis mengembalikan 200', function () {
    ServicePackage::factory()->count(5)->create();

    $response = $this->getJson('/api/service-packages');

    $response->assertOk()
        ->assertJsonStructure(['data', 'links', 'meta'])
        ->assertJsonCount(5, 'data');
});

test('05b - daftar paket dibatasi 10 data per halaman', function () {
    ServicePackage::factory()->count(12)->create();

    $this->getJson('/api/service-packages')
        ->assertOk()
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('meta.total', 12);
});

test('06 - menampilkan detail data paket servis mengembalikan 200', function () {
    $package = ServicePackage::factory()->create([
        'name' => 'Servis Ringan Motor',
        'vehicle_type' => 'motor',
        'price' => 75000,
    ]);

    $this->getJson("/api/service-packages/{$package->id}")
        ->assertOk()
        ->assertJsonPath('data.name', 'Servis Ringan Motor')
        ->assertJsonPath('data.vehicle_type', 'motor')
        ->assertJsonPath('data.price', 75000);
});

test('07 - menambahkan data tanpa token mengembalikan 401', function () {
    $this->postJson('/api/service-packages', [
        'name' => 'Servis Baru',
        'vehicle_type' => 'motor',
        'price' => 100000,
    ])->assertStatus(401)
        ->assertExactJson(['message' => 'Unauthenticated.']);

    $this->assertDatabaseCount('service_packages', 0);
});

test('08 - menambahkan data dengan token mengembalikan 201', function () {
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/service-packages', [
            'name' => 'Servis Baru',
            'vehicle_type' => 'bus',
            'price' => 250000,
        ]);

    $response->assertStatus(201)
        ->assertJsonPath('data.name', 'Servis Baru')
        ->assertJsonPath('data.vehicle_type', 'bus')
        ->assertJsonPath('data.price', 250000);

    $this->assertDatabaseHas('service_packages', [
        'name' => 'Servis Baru',
        'vehicle_type' => 'bus',
        'price' => 250000,
    ]);
});

test('09 - menambahkan data tidak valid dengan token mengembalikan 422', function () {
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/service-packages', [
            'name' => '',
            'vehicle_type' => 'pesawat',
            'price' => -10,
        ]);

    $response->assertStatus(422)
        ->assertJsonStructure(['message', 'errors'])
        ->assertJsonValidationErrors(['name', 'vehicle_type', 'price']);
});

test('10 - update seluruh data (PUT) dengan token mengembalikan 200', function () {
    $package = ServicePackage::factory()->create([
        'name' => 'Servis Awal',
        'vehicle_type' => 'motor',
        'price' => 75000,
    ]);
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->putJson("/api/service-packages/{$package->id}", [
            'name' => 'Servis Lengkap',
            'vehicle_type' => 'truk',
            'price' => 450000,
        ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Servis Lengkap')
        ->assertJsonPath('data.vehicle_type', 'truk')
        ->assertJsonPath('data.price', 450000);

    $this->assertDatabaseHas('service_packages', [
        'id' => $package->id,
        'name' => 'Servis Lengkap',
        'vehicle_type' => 'truk',
        'price' => 450000,
    ]);
});

test('10b - PUT dengan field kurang mengembalikan 422', function () {
    $package = ServicePackage::factory()->create();
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->putJson("/api/service-packages/{$package->id}", [
            'name' => 'Hanya Nama',
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['vehicle_type', 'price']);
});

test('11 - update sebagian data (PATCH) dengan token mengembalikan 200', function () {
    $package = ServicePackage::factory()->create([
        'name' => 'Servis Awal',
        'vehicle_type' => 'motor',
        'price' => 75000,
    ]);
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->patchJson("/api/service-packages/{$package->id}", [
            'price' => 99000,
        ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Servis Awal')
        ->assertJsonPath('data.vehicle_type', 'motor')
        ->assertJsonPath('data.price', 99000);
});

test('11b - vehicle_type di luar daftar mengembalikan 422', function () {
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/service-packages', [
            'name' => 'Servis Kapal',
            'vehicle_type' => 'kapal',
            'price' => 100000,
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['vehicle_type']);
});

test('12 - mengakses ID yang tidak tersedia mengembalikan 404', function () {
    $this->getJson('/api/service-packages/999999')
        ->assertStatus(404)
        ->assertExactJson(['message' => 'Data tidak ditemukan.']);
});

test('12b - update dan hapus ID yang tidak tersedia mengembalikan 404', function () {
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->putJson('/api/service-packages/999999', [
            'name' => 'Tidak Ada',
            'vehicle_type' => 'motor',
            'price' => 100000,
        ])
        ->assertStatus(404)
        ->assertExactJson(['message' => 'Data tidak ditemukan.']);

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->deleteJson('/api/service-packages/999999')
        ->assertStatus(404)
        ->assertExactJson(['message' => 'Data tidak ditemukan.']);
});

test('13 - menghapus data dengan token mengembalikan 204', function () {
    $package = ServicePackage::factory()->create();
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->deleteJson("/api/service-packages/{$package->id}");

    $response->assertNoContent();
    $this->assertDatabaseMissing('service_packages', ['id' => $package->id]);
});

test('14 - mengakses data yang telah dihapus mengembalikan 404', function () {
    $package = ServicePackage::factory()->create();
    $token = User::factory()->create()->createToken('test')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->deleteJson("/api/service-packages/{$package->id}")
        ->assertNoContent();

    $this->getJson("/api/service-packages/{$package->id}")
        ->assertStatus(404)
        ->assertExactJson(['message' => 'Data tidak ditemukan.']);
});
