<?php

namespace App\Http\Controllers;

use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\Cache;
use App\Models\Vehicle;
use App\Services\ApiResponse;

class vehicleController extends Controller
{

    public function byBrand($markId): JsonResponse
    {
        try {
            // Cache definido pela variavel CACHE_TIME. Caso não houver será definido 10 minutos
            $data = Cache::remember("vehicles_{$markId}", env('CACHE_TIME', 600), function () use ($markId) {
                return Vehicle::select('id', 'cod', 'model', 'observation')->where('brand_id',$markId)->get();
            });

            return ApiResponse::success($data);
        } catch (\Exception $e) {
            $data['action'] = "Visualizar a marca";
            $data['message'] = "{$e->getMessage()}";
            $data['message_response'] = "Erro ao retornar a marcas";
            $data['created'] = now();
            $data['modified'] = now();

            return ApiResponse::error($data);
        }
    }

    public function update($id, Request $request): JsonResponse
    {
        if(!isset($request->model) AND !isset($request->observation)) {
            $data = [
                'action' => "Atualizar veiculo",
                'message' => "Request sem os campos model e observation",
                'message_response' => "Erro ao atualizar veiculo",
                'created' =>now(),
                'modified' => now()
            ];
            return ApiResponse::unauthorized($data);
        }

        try {
            $vehicle = Vehicle::select('id', 'model', 'observation')->findOrFail($id);
            $vehicle->update($request->only(['model','observation']));
            Cache::forget("vehicles_{$vehicle->brand_id}");
            $data['status'] = 201;
            $data['message'] = "Veiculo atualizado com sucesso!";
            
            return ApiResponse::success($data);
        } catch (\Exception $e) {
            $data['action'] = "Atualizar o veiculo";
            $data['status'] = 400;
            $data['message'] = "{$e->getMessage()}";
            $data['message_response'] = "Erro ao atualizar o veiculo";
            $data['created'] = now();
            $data['modified'] = now();

            return ApiResponse::error($data);
        }
    }
}
