<?php

namespace App\Http\Controllers;

use App\Models\Funcoes;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FuncaoController extends Controller
{
    // Cadastra uma nova função
    public function cadastrarFuncao(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255', 'unique:funcoes,nome'],
            'administrador' => ['sometimes', 'boolean']
        ]);

        $funcao = new Funcoes();
        $funcao->nome = $dados['nome'];
        $funcao->administrador = $request->boolean('administrador');
        $funcao->save();

        return redirect()->route('gerenciar.funcoes')
            ->with('mensagem', 'Função cadastrada com sucesso!');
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
    public function atualizarFuncao(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'id' => ['required', 'integer']
        ]);

        $funcao = Funcoes::find($dados['id']);

        if ($funcao === null) {
            return redirect()->route('gerenciar.funcoes')
                ->withErrors(['id' => 'Função não encontrada!']);
        }

        $dados = $request->validate([
            'nome' => [
                'required', 'string', 'max:255',
                Rule::unique('funcoes', 'nome')
                    ->ignore($funcao->id_funcao, 'id_funcao')
            ],
            'administrador' => ['sometimes', 'boolean']
        ]);

        $funcao->nome = $dados['nome'];
        $funcao->administrador = $request->boolean('administrador');
        $funcao->save();

        return redirect()->route('gerenciar.funcoes')
            ->with('mensagem', 'Função atualizada com sucesso!');
    }

    // Exclui uma função
    public function deletarFuncao(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id' => ['required', 'integer']
        ]);

        $funcao = Funcoes::find($dados['id']);

        if ($funcao === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Função não encontrada!'
            ], 404);
        }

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
    public function buscarFuncaoNome(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $funcoes = Funcoes::where('nome', 'like', '%' . $dados['nome'] . '%')
            ->orderBy('nome')
            ->get()
            ->toArray();

        return redirect()->route('gerenciar.funcoes')->with([
            'funcoesBuscadas' => $funcoes,
            'nomeBuscado' => $dados['nome'],
            'mensagem' => 'Pesquisa realizada com sucesso!'
        ]);
    }

    public function gerenciarFuncoes(): View
    {
        return view('pagina_funcoes', [
            'funcoes' => $this->listarFuncoes()
        ]);
    }

    // Lista as funções de maneira paginada
    public function listarFuncoes()
    {
        return Funcoes::orderBy('nome')->paginate(5);
    }
}
