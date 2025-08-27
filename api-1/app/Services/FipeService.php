<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class FipeService
{
    public function searchBrands(): array|JsonResponse
    {
        try {
            $response = Http::get(env('API_FIPE', 'https://parallelum.com.br/fipe/api/v1/carros')."/marcas");
            return $response->json();
        } catch (\Exception $e) {
            $data['action'] = "Retorno das marcas pela api FIPE";
            $data['message'] = "{$e->getMessage()}";
            $data['message_response'] = "Erro ao pegar as marcas na api FIPE";
            $data['created'] = now();
            $data['modified'] = now();

            return $data;
        }
    }
}
