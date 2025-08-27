<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ApiResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function index() {
        return "Teste";
    }

    public function login(Request $request) {
        if(empty($request)) {
            return ApiResponse::unauthorized([]);
        }
        
        $request->validate([
            'email' => "required|email",
            'password' => "required"
        ]);
        
        
        $tentativa = auth()->attempt([
            'email' => $request->email,
            'password' => $request->password
        ]);
        
        if(!$tentativa) {
            $data = [
                'action' => "Logar",
                'message' => "Erro ao efetuar o login com o e-mail {$request->email}",
                'message_response' => "Usuário ou senha inválidos",
                'created' => "0",
                'modified' => "0"
            ];
            
            return ApiResponse::unauthorized($data);
        }
        
        $user = auth()->user();
        
        // Token com definição de tempo de expiração
        // Tempo de expiração definido pela variavel TOKEN_TIME
        $token = $user->createToken($user->name.$user->email, [$user->abilities], now()->addHour(8))->plainTextToken;
        $data = ['token' => $token];
        

        return ApiResponse::success($data);;

    }

    public function logout(Request $request) {
        $request->user()->tokens()->delete();
        return ApiResponse::success(['message' => 'Logout feito com sucesso!']);
    }
}
