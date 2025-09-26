<?php

// app/Http/Controllers/CategoriaProdutoController.php
namespace App\Http\Controllers;

use App\Models\CategoriaProduto;
use Illuminate\Http\Request;

class CategoriaProdutoController extends Controller
{
    public function getCategories()
    {
        try {
            $categorias = CategoriaProduto::all(); // Obtém todas as categorias do banco de dados
            return response()->json($categorias); // Retorna as categorias como JSON
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar categorias: ' . $e->getMessage()], 500);
        }
    }

    public function insertCategory(Request $request)
    {
        try {
            // Valida os dados recebidos
            $validatedData = $request->validate([
                'nome_categoria' => 'required|string|max:255',
            ]);

            // Cria a nova categoria
            $categoria = CategoriaProduto::create($validatedData);

            return response()->json(['message' => 'Categoria criada com sucesso', 'categoria' => $categoria], 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => 'Erro de validação', 'details' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao cadastrar categoria: ' . $e->getMessage()], 500);
        }
    }

    public function updateCategory(Request $request, $idcategoria_produto)
    {
        try {
            // Valida os dados recebidos
            $validatedData = $request->validate([
                'nome_categoria' => 'required|string|max:255',
            ]);

            // Encontra a categoria pelo ID            
            $categoria = CategoriaProduto::where('idcategoria_produto', $idcategoria_produto)->firstOrFail();    

            // Atualiza a categoria
            $categoria->update($validatedData);

            return response()->json(['message' => 'Categoria atualizada com sucesso', 'categoria' => $categoria], 200);
        
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Categoria não encontrada'], 404);
        } catch (ValidationException $e) {
            return response()->json(['error' => 'Erro de validação', 'details' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao atualizar categoria: ' . $e->getMessage()], 500);
        }
    }    
}
