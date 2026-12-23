<?php

namespace App\Http\Controllers;

use App\Models\Funcoes;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class FuncaoController extends Controller
{
    // Cadastra uma nova função
    public function cadastrarFuncao(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:255',
                'unique:funcoes,nome'
            ],
            'administrador' => ['sometimes', 'boolean']
        ]);

        $funcao = new Funcoes();

        $funcao->nome = $dados['nome'];
        $funcao->administrador = $request->boolean('administrador');

        $funcao->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Função cadastrada com sucesso!',
            'dados' => $funcao
        ], 201);
    }


    // Busca uma função pelo ID para edição
    public function editarFuncao(int $id): JsonResponse
    {
        $funcao = Funcoes::find($id);

        if ($funcao === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Função não encontrada!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $funcao
        ], 200);
    }


    // Atualiza uma função existente
    public function atualizarFuncao(
        Request $request
    ): JsonResponse
    {   
        $dados = $request->validate([
            'id' => [
                'integer',
                'required'
            ],
            'nome' => [
                'required',
                'string',
                'max:255',
                'unique:funcoes,nome'
            ],
            'administrador' => ['sometimes', 'boolean']
        ]);
        $funcao = Funcoes::find($dados['id']);

        if ($funcao === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Função não encontrada!'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:255',
                Rule::unique('funcoes', 'nome')
                    ->ignore($dados['id'], 'id_funcao')
            ],
            'administrador' => ['sometimes', 'boolean']
        ]);

        $funcao->nome = $dados['nome'];
        $funcao->administrador = $request->boolean('administrador');

        $funcao->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Função atualizada com sucesso!',
            'dados' => $funcao
        ], 200);
    }


    // Exclui uma função
    public function deletarFuncao(Request $request): JsonResponse
    {
         $dados = $request->validate([
            'id' => [
                'integer',
                'required'
            ]]);
        $funcao = Funcoes::find($dados['id']);

        if ($funcao === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Função não encontrada!'
            ], 404);
        }

        // Impede excluir funções vinculadas a usuários
        if ($funcao->usuarios()->exists()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'A função possui usuários vinculados!'
            ], 409);
        }

        $funcao->delete();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Função excluída com sucesso!'
        ], 200);
    }


    // Pesquisa funções pelo nome
    public function buscarFuncaoNome(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $funcoes = Funcoes::where(
            'nome',
            'like',
            '%' . $dados['nome'] . '%'
        )
        ->orderBy('nome')
        ->paginate(10)
        ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Buscado com sucesso!',
            'dados' => $funcoes
        ], 200);
    }

    public function gerenciarFuncoes()
    {
        return view('pagina_funcoes', [
            'funcoes' => $this->listarFuncoes()
        ]);
    }

    // Lista as funções de maneira paginada
    public function listarFuncoes()
    {
        $funcoes = Funcoes::orderBy('nome')->paginate(5);

        return $funcoes;
    }
}