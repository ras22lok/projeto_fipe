<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class FipeService
{
    public function searchForModels(string $markId): array|JsonResponse
    {
        try {
            $response = Http::get(env('API_FIPE')."/marcas/{$markId}/modelos");
            return $response->json();
        } catch (\Exception $e) {
            $data['action'] = "Retorno das marcas pela api FIPE";
            $data['message'] = "{$e->getMessage()}";
            $data['message_response'] = "Erro ao pegar as marcas na api FIPE";

            return ApiResponse::error($data);
        }
    }
}
