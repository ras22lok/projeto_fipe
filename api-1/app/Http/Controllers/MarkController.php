<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use App\Models\Brand;
use App\Services\ApiResponse;
use Illuminate\Http\JsonResponse;

class MarkController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            // Cache definido pela variavel CACHE_TIME. Caso não houver será definido 10 minutos
            $data = Cache::remember('brands', env('CACHE_TIME', 600), function () {
                return Brand::select('id', 'name')->paginate(env('REGISTER_PER_PAGE', 1));
            });

            return ApiResponse::success($data);
        } catch (\Exception $e) {
            $data['action'] = "Listagem das marcas";
            $data['message'] = "{$e->getMessage()}";
            $data['message_response'] = "Erro ao listar as marcas";
            $data['created'] = now();
            $data['modified'] = now();

            return ApiResponse::error($data);
        }
    }
}
