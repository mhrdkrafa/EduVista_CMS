<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('public home page returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('filament admin login page is accessible', function () {
    $response = $this->get('/admin/login');

    $response->assertStatus(200);
});

test('admin user can authenticate into filament', function () {
    $user = User::factory()->create([
        'email' => 'testadmin@eduvista.test',
        'password' => Hash::make('Password123!'),
    ]);

    $this->actingAs($user);
    $this->assertAuthenticatedAs($user);

    $response = $this->actingAs($user)->get('/admin');

    $response->assertSuccessful();
});
