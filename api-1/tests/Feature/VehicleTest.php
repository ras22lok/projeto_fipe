<?php

namespace Tests\Feature;

use App\Models\{Vehicle, User, Brand};

test('Testando se o status é 200 e se é retornado os veiculos informando a marca marcas', function () {
    // $brand = Brand::factory()->create(['name'=>'Volkswagen']);
    // Vehicle::factory()->create([
    //     'cod'=>'001',
    //     'model'=>'Gol',
    //     'brand_id'=>$brand->id
    // ]);

    // $user = User::factory()->create();
    // $token = auth()->login($user);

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

    $response = $this->getJson("/api/v1/veiculos/1", [
        'Authorization' => "Bearer $token"
    ]);

    // Espera que o status seja 200 e receba um json com o parâmetro model chamado Gol
    $response->assertStatus(200)
             ->assertJsonFragment(['model'=>'Uno']);
});

test('Testando se o status 201 e a mensagem de retorno seja Veiculo atualizado com sucesso!', function () {
    // $brand = Brand::factory()->create();
    // $vehicle = Vehicle::factory()->create([
    //     'cod'=>'123','model'=>'Onix','brand_id'=>$brand->id
    // ]);

    // $user = User::factory()->create();
    // $token = auth()->login($user);

    $data = [
        'email' => 'admin@teste.com',
        'password' => 'Abc123456@'
    ];

    $token = $this->postJson('/api/v1/login', $data);
    $token = $token->getData()->data->token;

    $response = $this->getJson('/api/v1/marcas', [
        'Authorization' => "Bearer {$token}"
    ]);

    $response = $this->putJson("/api/v1/veiculos/2", [
        'model'=>'Onix LTZ',
        'observation'=>'Atualizado'
    ], [
        'Authorization' => "Bearer $token"
    ]);

    // Espera o status 201 e a mensagem de retorno seja Veiculo atualizado com sucesso!
    $response->assertStatus(201)
             ->assertJsonFragment(['message'=>'Veiculo atualizado com sucesso!']);
});