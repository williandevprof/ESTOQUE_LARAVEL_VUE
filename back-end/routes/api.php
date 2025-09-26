<?php 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\CategoriaProdutoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\EstoqueController;
use App\Http\Controllers\AuthController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/produtos', [ProdutoController::class, 'getProducts']);
Route::get('/produtos/{id}', [ProdutoController::class, 'getProduct']);
Route::put('/atualizarproduto/{id}', [ProdutoController::class, 'updateProduct']);
Route::get('index', [ProdutoController::class, 'index']);
Route::post('inserirproduto', [ProdutoController::class, 'insertProduct']);

Route::get('/usuarios', [UsuarioController::class, 'getUsers']); // Listar usuários
Route::post('/usuarios', [UsuarioController::class, 'insertUser']); // Cadastrar novo usuário
Route::put('/usuarios/{id}', [UsuarioController::class, 'updateUser']);

Route::get('/categorias', [CategoriaProdutoController::class, 'getCategories']);
Route::post('/inserircategoria', [CategoriaProdutoController::class, 'insertCategory']);
Route::put('/atualizarcategoria/{id}', [CategoriaProdutoController::class, 'updateCategory']);

Route::get('/fornecedores', [FornecedorController::class, 'getFornecedores']);
Route::post('/inserirfornecedor', [FornecedorController::class, 'insertFornecedor']);
Route::put('/atualizarfornecedor/{idfornecedor}', [FornecedorController::class, 'updateFornecedor']);

Route::get('/estoques', [EstoqueController::class, 'getStock']);           // Rota para listar todos os estoques
Route::post('/inserirestoque', [EstoqueController::class, 'saveStock']);          // Rota para cadastrar um novo estoque
Route::put('/atualizarestoque/{idestoque}', [EstoqueController::class, 'updateStock']);  // Rota para atualizar um estoque existente
Route::get('/estoque/{idestoque}', [EstoqueController::class, 'show']);    // Rota para buscar um estoque específico

Route::get('/produtosestoquebaixo', [ProdutoController::class, 'getProdutosEstoqueBaixo']);
Route::get('/produtosproximosvencimento', [ProdutoController::class, 'getProdutosProximosVencimento']);



Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/adminexists', [UsuarioController::class, 'checkAdminExists']);

Route::get('/filtrarprodutos/search', [ProdutoController::class, 'search']);
