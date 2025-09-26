<?php

namespace App\Http\Controllers;

use App\Models\Fornecedor;
use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    public function getFornecedores()
    {
        try {
            $fornecedores = Fornecedor::all();
            return response()->json($fornecedores);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar fornecedores: ' . $e->getMessage()], 500);
        }
    }

    public function insertFornecedor(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'nome_fornecedor' => 'required|string|max:255',
                'cnpj' => 'nullable|string|max:255',
                'telefone_fornecedor' => 'nullable|string|max:255',
                'email_fornecedor' => 'nullable|string|max:255',
            ]);

            $fornecedor = Fornecedor::create($validatedData);
            return response()->json(['message' => 'Fornecedor cadastrado com sucesso', 'fornecedor' => $fornecedor], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao cadastrar fornecedor: ' . $e->getMessage()], 500);
        }
    }

    public function updateFornecedor(Request $request, $idfornecedor)
    {
        try {
            $validatedData = $request->validate([
                'nome_fornecedor' => 'required|string|max:255',
                'cnpj' => 'nullable|string|max:255',
                'telefone_fornecedor' => 'nullable|string|max:255',
                'email_fornecedor' => 'nullable|string|max:255',
            ]);

            $fornecedor = Fornecedor::findOrFail($idfornecedor);
            $fornecedor->update($validatedData);

            return response()->json(['message' => 'Fornecedor atualizado com sucesso', 'fornecedor' => $fornecedor], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao atualizar fornecedor: ' . $e->getMessage()], 500);
        }
    }
}
