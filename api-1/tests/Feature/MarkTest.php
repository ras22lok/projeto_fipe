<?php

namespace Tests\Feature;

use App\Models\{Brand, User};

test('Testando se o status é 200 e se é retornado as marcas', function () {
    // Brand::factory()->create(['name' => 'Fiat']);
    // Brand::factory()->create(['name' => 'Chevrolet']);

    if(empty(User::select('id')->where('email', 'teste@teste.com')->first())) {
        User::factory()->create([
            'email' => 'teste@teste.com',
            'password' => 'Abc123456@',
            'abilities' => '*'
        ]);
    }

    $data = [
        'email' => 'teste@teste.com',
        'password' => 'Abc123456@'
    ];

    $token = $this->postJson('/api/v1/login', $data);
    $token = $token->getData()->data->token;

    $response = $this->getJson('/api/v1/marcas', [
        'Authorization' => "Bearer {$token}"
    ]);

    // dd($response->getData()->data->data[0]);

    // Espera que o status seja 200, list um json com o parâmetro name Fiat e um name Chevrolet
    $response->assertStatus(200);
    expect($response->getData()->data->data[0])->toHaveProperty('name');
});

