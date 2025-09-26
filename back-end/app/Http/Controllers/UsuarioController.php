<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsuarioController extends Controller
{
    public function getUsers()
    {
        $usuarios = Usuario::all(); // Listar todos os usuários
        return response()->json($usuarios);
    }

    public function insertUser(Request $request)
    {
        // Validação dos dados recebidos
        $validator = Validator::make($request->all(), [
            'nome_usuario' => 'required|string|max:255',
            'celular_usuario' => 'required|string|max:255',
            'email_usuario' => 'required|string|email|max:255|unique:usuario',
            'senha_usuario' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Criar novo usuário
        $usuario = Usuario::create([
            'nome_usuario' => $request->nome_usuario,
            'celular_usuario' => $request->celular_usuario,
            'email_usuario' => $request->email_usuario,
            'senha_usuario' => Hash::make($request->senha_usuario), // Criptografar senha
            'tipo_usuario' => $request->tipo_usuario,
        ]);

        return response()->json(['message' => 'Usuário criado com sucesso', 'usuario' => $usuario]);
    }

    public function updateUser(Request $request, $idusuario)
    {
        // Validação dos campos recebidos
        $request->validate([
            'nome_usuario' => 'required|string|max:255',
            'celular_usuario' => 'required|string|max:15',
            'email_usuario' => 'required|string|email|max:255|unique:usuario,email_usuario,' . $idusuario . ',idusuario',
            'tipo_usuario' => 'required|string|max:50',
        ]);

        try {
            // Encontrar o usuário pelo id
            $usuario = Usuario::findOrFail($idusuario);

            // Atualizar os dados do usuário
            $usuario->update($request->all());

            // Retorna a resposta com o usuário atualizado
            return response()->json($usuario, 200);

        } catch (\Exception $e) {
            // Em caso de erro, retorna uma mensagem de erro
            return response()->json(['error' => 'Erro ao atualizar usuário: ' . $e->getMessage()], 500);
        }
    }

    public function checkAdminExists()
    {
        $adminExists = Usuario::where('tipo_usuario', 'Administrador')->exists();
        return response()->json(['exists' => $adminExists]);
    }


}

