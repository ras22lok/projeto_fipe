<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Queue;
use App\Jobs\PublishBrandsJob;
use App\Models\User;

test('Testando se o status é 200 e a tarefa é enviada para a fila', function () {
    Queue::fake();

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

    $response = $this->postJson('/api/v1/carga-inicial', [], [
        'Authorization' => "Bearer {$token}"
    ]);

    // Esperado status 200 e a mensagem carga iniciada
    $response->assertStatus(200)
             ->assertJson(['message'=>'carga iniciada']);

    // Esperado que a tarefa foi enviada para a fila
    Queue::assertPushed(PublishBrandsJob::class);
});

test('Testando se o status é 500 e a mensagem seja Erro ao iniciar a fila', function () {
    if(empty(User::select('id')->where('email', 'teste2@teste.com')->first())) {
        User::factory()->create([
            'email' => 'teste2@teste.com',
            'password' => 'Abc123456@',
            'abilities' => 'outra'
        ]);
    }

    $data = [
        'email' => 'teste2@teste.com',
        'password' => 'Abc123456@'
    ];
    

    $token = $this->postJson('/api/v1/login', $data);
    $token = $token->getData()->data->token;

    // dd($data);
    $response = $this->postJson('/api/v1/carga-inicial', [], [
        'Authorization' => "Bearer {$token}"
    ]);
    
     $response->assertStatus(500)
              ->assertJsonFragment(['message'=>'Erro ao iniciar a fila']);

});