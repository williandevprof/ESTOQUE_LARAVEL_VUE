<?php

namespace App\Http\Controllers;

use App\Models\Produto; // Certifique-se de que esta linha está presente
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use DB;
use Carbon\Carbon;

class ProdutoController extends Controller
{
    public function getProducts()
    {
        try {
            $produtos = Produto::all(); // Obtém todos os produtos do banco de dados
            return response()->json($produtos); // Retorna os produtos como JSON
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar produtos: ' . $e->getMessage()], 500);
        }
    }

    public function getProduct($id)
    {
        try {
            // Busca o produto pelo ID
            $produto = Produto::where('idproduto', $id)->first();

            // Verifica se o produto foi encontrado
            if ($produto) {
                return response()->json($produto); // Retorna o produto como JSON
            } else {
                return response()->json(['message' => 'Produto não encontrado'], 404); // Retorna erro 404 se não encontrado
            }
        } catch (\Exception $e) {
            // Retorna erro 500 em caso de exceção
            return response()->json(['message' => 'Erro ao buscar produto', 'error' => $e->getMessage()], 500);
        }
    }


    public function index()
    {
        return Produto::with('categoriaProduto')->get(); // Retorna produtos com suas categorias
    }

    public function insertProduct(Request $request)
    {
        $validatedData = $request->validate([
            'nome_produto' => 'required|string|max:255',
            'idcategoria_produto' => 'required|exists:categoria_produto,idcategoria_produto',
            'descricao_produto' => 'nullable|string',
            'preco_venda' => 'required|numeric',
            'estoque_minimo' => 'required|integer',
            'data_validade' => 'required|date',
        ]);

        try {
            // Criação do novo produto
            $produto = Produto::create($validatedData);
            return response()->json($produto, 201); // Retorna o produto criado com status 201
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao cadastrar produto: ' . $e->getMessage()], 500);
        }

        return response()->json(['message' => 'Produto criado com sucesso!'], 201);
    }

    
    public function updateProduct(Request $request, $idproduto)
    {
        try 
        {
            // Log dos dados recebidos
            Log::info('Dados recebidos para atualização:', $request->all());

            // Valida os dados recebidos
            $request->validate([
                'nome_produto' => 'required|string|max:255',
                'idcategoria_produto' => 'required|integer|exists:categoria_produto,idcategoria_produto',
                'descricao_produto' => 'nullable|string',
                'preco_venda' => 'required|numeric|min:0',
                'estoque_minimo' => 'required|integer|min:0',
                'data_validade' => 'required|date',
            ]);
        
            // Encontra o produto pelo id
            $produto = Produto::where('idproduto', $idproduto)->firstOrFail();    
        
            $produto->update($request->all());

            // Retorna a resposta com o produto atualizado
            return response()->json($produto, 200);
            
        } 
        catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e)
        {
            return response()->json(['error' => 'Produto não encontrado'], 404);
        } 
        catch (\Illuminate\Validation\ValidationException $e) 
        {
            return response()->json(['error' => 'Erro de validação', 'details' => $e->errors()], 422);
        } 
        catch (\Exception $e) 
        {
            Log::error('Erro ao atualizar produto: ' . $e->getMessage());
            return response()->json(['error' => 'Erro ao atualizar produto', 'details' => $e->getMessage()], 500);
        }
    }

    
    // Método para listar produtos com estoque baixo
    public function getProdutosEstoqueBaixo()
    {
        $produtosEstoqueBaixo = DB::table('produto')
            ->join('produto_fornecedor', 'produto.idproduto', '=', 'produto_fornecedor.idproduto')
            ->join('estoque', 'produto_fornecedor.idproduto_fornecedor', '=', 'estoque.idproduto_fornecedor')
            ->select('produto.nome_produto', 'produto.descricao_produto', 'estoque.quantidade_estoque', 'produto.estoque_minimo')
            ->whereRaw('estoque.quantidade_estoque < produto.estoque_minimo')
            ->orderBy('estoque.quantidade_estoque', 'asc') // Menor quantidade de estoque primeiro
            ->get();
    
        return response()->json($produtosEstoqueBaixo);
    }
    

    // Método para listar produtos próximos da validade
    public function getProdutosProximosVencimento()
    {
        try {
            // Definir a data atual e o prazo de 30 dias
            $hoje = Carbon::now();
            $dataLimite = Carbon::now()->addDays(30);

            // Buscar produtos com data de validade dentro do prazo de 30 dias, ordenados por data de validade
            $produtos = Produto::whereBetween('data_validade', [$hoje, $dataLimite])
                ->orderBy('data_validade', 'asc')
                ->get();

            return response()->json($produtos, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar produtos próximos do vencimento'], 500);
        }
    }

    // filtragem 
    public function search(Request $request)
    {
        $query = $request->get('query');
        $produtos = Produto::where('nome_produto', 'LIKE', '%' . $query . '%')->get();
        return response()->json($produtos);
    }
}
