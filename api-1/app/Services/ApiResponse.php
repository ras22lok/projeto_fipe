<?php
    namespace App\Services;

use App\Models\Log;
use Illuminate\Http\JsonResponse;

    class ApiResponse {
        public static function success($data): JsonResponse {
            $message = (isset($data['message'])) ? $data['message']:"Success";
            unset($data['message']);
            return response()->json([
                'status' => (isset($data['status'])) ? $data['status'] : 200,
                'message' => $message,
                'data' => (isset($data)) ? $data: ''
            ], (isset($data['status'])) ? $data['status'] : 200);
        }

        public static function error(&$data): JsonResponse {
            Log::create([
                'action' => $data['action'],
                'description' => $data['message'],//"Erro ao efetuar o login com o e-mail {$request->email}",
                'created' => $data['created'],
                'modified' => $data['modified']
            ]);
            return response()->json([
                'status' => (isset($data['status'])) ? $data['status'] : 500,
                'message' => $data['message_response']
            ], (isset($data['status'])) ? $data['status'] : 500);
        }

        public static function unauthorized($data): JsonResponse {
            Log::create([
                'action' => $data['action'],
                'description' => $data['message'],
                'created' => $data['created'],
                'modified' => $data['modified']
            ]);
            return response()->json([
                'status' => (isset($data['status'])) ? $data['status'] : 401,
                'message' => "Acesso não autorizado!"
            ], (isset($data['status'])) ? $data['status'] : 401);
        }
    }
