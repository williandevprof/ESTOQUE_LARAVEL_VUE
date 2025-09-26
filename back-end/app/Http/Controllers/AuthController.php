<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validação dos dados recebidos
        $validator = Validator::make($request->all(), [
            'email_usuario' => 'required|email',
            'senha_usuario' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Tentativa de encontrar o usuário
        $usuario = Usuario::where('email_usuario', $request->email_usuario)->first();

        if (!$usuario || !Hash::check($request->senha_usuario, $usuario->senha_usuario)) {
            return response()->json(['message' => 'Credenciais inválidas'], 401);
        }

        // Armazenar os dados do usuário em um array
        $usuario_logado = [
            'nome_usuario' => $usuario->nome_usuario,
            'email_usuario' => $usuario->email_usuario,
            'idusuario' => $usuario->idusuario,
            'tipo_usuario' => $usuario->tipo_usuario,
        ];
        // Retornar a resposta com a sessão do usuário logado
        return response()->json([
            'message' => 'Login bem-sucedido',
            'usuario' => $usuario_logado
        ]);
    }


    public function logout(Request $request)
    {
        // Se você estiver usando sessões, você pode invalidar a sessão aqui
        

        return response()->json(['message' => 'Logout bem-sucedido']);
    }
}
