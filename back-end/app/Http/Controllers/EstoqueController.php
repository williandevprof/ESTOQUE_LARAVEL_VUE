<?php

namespace App\Http\Controllers;

use App\Models\Estoque;
use App\Models\ProdutoFornecedor;
use App\Models\Produto;
use App\Models\Fornecedor;
use Illuminate\Http\Request;

class EstoqueController extends Controller
{
    // Selecionar todos os registros de estoque, incluindo dados de produto, fornecedor e produto_fornecedor
    public function getStock()
    {
        try {
            $estoques = Estoque::with(['produtoFornecedor.produto', 'produtoFornecedor.fornecedor'])->get();
            return response()->json($estoques, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar os estoques: ' . $e->getMessage()], 500);
        }
    }

    // Cadastro de estoque e produto_fornecedor
    public function saveStock(Request $request)
    {
        try {
            $request->validate([
                'idproduto' => 'required|exists:produto,idproduto',
                'idfornecedor' => 'required|exists:fornecedor,idfornecedor',
                'preco_custo' => 'required|numeric',
                'quantidade_estoque' => 'required|integer',
            ]);

            // Criação do registro na tabela produto_fornecedor
            $produtoFornecedor = ProdutoFornecedor::create([
                'idproduto' => $request->idproduto,
                'idfornecedor' => $request->idfornecedor,
                'preco_custo' => $request->preco_custo,
            ]);

            // Criação do registro na tabela estoque
            $estoque = Estoque::create([
                'idproduto_fornecedor' => $produtoFornecedor->idproduto_fornecedor,
                'quantidade_estoque' => $request->quantidade_estoque,
            ]);

            return response()->json(['message' => 'Estoque cadastrado com sucesso!', 'estoque' => $estoque], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao cadastrar o estoque: ' . $e->getMessage()], 500);
        }
    }

    // Alterar dados de estoque e produto_fornecedor
    public function updateStock(Request $request, $idestoque)
    {
        try {
            $request->validate([
                'idproduto' => 'required|exists:produto,idproduto',
                'idfornecedor' => 'required|exists:fornecedor,idfornecedor',
                'preco_custo' => 'required|numeric',
                'quantidade_estoque' => 'required|integer',
            ]);

            // Busca o registro do estoque pelo id
            $estoque = Estoque::findOrFail($idestoque);

            // Atualiza os dados na tabela produto_fornecedor
            $produtoFornecedor = ProdutoFornecedor::findOrFail($estoque->idproduto_fornecedor);
            $produtoFornecedor->update([
                'idproduto' => $request->idproduto,
                'idfornecedor' => $request->idfornecedor,
                'preco_custo' => $request->preco_custo,
            ]);

            // Atualiza os dados na tabela estoque
            $estoque->update([
                'quantidade_estoque' => $request->quantidade_estoque,
            ]);

            return response()->json(['message' => 'Estoque atualizado com sucesso!', 'estoque' => $estoque], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao atualizar o estoque: ' . $e->getMessage()], 500);
        }
    }

    // Selecionar um registro de estoque específico, incluindo os dados de produto, fornecedor e produto_fornecedor
    public function show($idestoque)
    {
        try {
            $estoque = Estoque::with(['produtoFornecedor.produto', 'produtoFornecedor.fornecedor'])->findOrFail($idestoque);
            return response()->json($estoque, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar o estoque: ' . $e->getMessage()], 500);
        }
    }
}

