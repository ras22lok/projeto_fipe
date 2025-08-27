<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\FIPEService;
use Illuminate\Support\Facades\Http;

class FIPEServiceTest extends TestCase
{
    public function test_buscar_marcas_retorna_array(): void
    {
        Http::fake([
            'https://parallelum.com.br/fipe/api/v1/carros/marcas' => Http::response([
                ['codigo'=>'001','nome'=>'Fiat'],
                ['codigo'=>'002','nome'=>'Ford']
            ], 200)
        ]);

        $service = new FIPEService();
        $brands = $service->searchBrands();

        // Espera que retorne um array e que a posição 0 na propriedade nome seja Fiat
        $this->assertIsArray($brands);
        $this->assertEquals('Fiat', $brands[0]['nome']);
    }
}
