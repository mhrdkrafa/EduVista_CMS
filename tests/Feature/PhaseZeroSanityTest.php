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
    $this->seed();
    $user = User::where('email', 'admin@eduvista.test')->first();

    $this->actingAs($user);
    $this->assertAuthenticatedAs($user);

    $response = $this->actingAs($user)->get('/admin');

    $response->assertSuccessful();
});
