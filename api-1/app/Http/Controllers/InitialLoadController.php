<?php

namespace App\Http\Controllers;

use App\Services\{FIPEService, ApiResponse};
use App\Jobs\PublishBrandsJob;
use Illuminate\Http\JsonResponse;

class InitialLoadController extends Controller
{
    public function index(FIPEService $fipeService): JsonResponse
    {
        
        $brands = $fipeService->searchBrands();
        if(isset($brands['message_response'])) {
           return ApiResponse::error($brands);
        }

        try {
            foreach ($brands as $mark) {
                PublishBrandsJob::dispatch($mark); // envia para fila
            }

            $data['message'] = "carga iniciada";
            
            return ApiResponse::success($data);
        } catch (\Exception $e) {
            $data['action'] = "Enviando para fila";
            $data['message'] = $e->getMessage();
            $data['message_response'] = "Erro ao iniciar a fila";
            $data['created'] = now();
            $data['modified'] = now();

            return ApiResponse::error($data);
        }
        
    }
}
