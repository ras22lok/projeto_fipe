<?php

use App\Models\User;

test('Testando se o status é 200 e que o token é retornado', function () {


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

    // dd($data);
    $response = $this->postJson('/api/v1/login', $data, ['Accept' => 'application/json']);


    //Esperando que a resposta seja 200 e que exista a chave token
    expect($response->original['status'])->toBe(200);
    expect($response->original['data'])->toHaveKey('token');
});

test('Testando se o status é 401 e a mensagem seja Acesso não autorizado!', function () {
    if(empty(User::select('id')->where('email', 'teste@teste.com')->first())) {
        User::factory()->create([
            'email' => 'teste@teste.com',
            'password' => 'Abc123456@',
            'abilities' => '*'
        ]);
    }

    $data = [
        'email' => 'teste@teste.com',
        'password' => 'Abc'
    ];

    // dd($data);
    $response = $this->postJson('/api/v1/login', $data, ['Accept' => 'application/json']);


    //Esperando que a resposta seja 200 e que exista a chave token
     $response->assertStatus(401)
              ->assertJsonFragment(['message'=>'Acesso não autorizado!']);

});
 