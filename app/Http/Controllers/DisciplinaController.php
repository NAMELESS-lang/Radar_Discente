<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DisciplinaController extends Controller
{
    // Cadastra uma nova disciplina
    public function cadastrarDisciplina(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:255',
                'unique:disciplinas,nome'
            ]
        ]);

        $disciplina = new Disciplina();

        $disciplina->nome = $dados['nome'];

        $disciplina->save();

        return redirect()
            ->route('gerenciar.disciplinas')
            ->with('mensagem', 'Disciplina cadastrada com sucesso!');
    }


    // Atualiza uma disciplina existente
    public function atualizarDisciplina(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'id' => ['required', 'integer']
        ]);

        $disciplina = Disciplina::find($dados['id']);

        if ($disciplina === null) {
            return redirect()
                ->route('gerenciar.disciplinas')
                ->withErrors('Disciplina não encontrada!');
        }

        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:255',
                Rule::unique('disciplinas', 'nome')
                    ->ignore($disciplina->id_disciplina, 'id_disciplina')
            ]
        ]);

        $disciplina->nome = $dados['nome'];

        $disciplina->save();

        return redirect()
            ->route('gerenciar.disciplinas')
            ->with('mensagem', 'Disciplina atualizada com sucesso!');
    }


    // Exclui uma disciplina utilizando AJAX
    public function deletarDisciplina(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id' => ['required', 'integer']
        ]);

        $disciplina = Disciplina::find($dados['id']);

        if ($disciplina === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Disciplina não encontrada!'
            ], 404);
        }

        try {

            $disciplina->delete();

        } catch (QueryException $e) {

            if (($e->errorInfo[1] ?? null) == 1451) {

                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'A disciplina possui registros vinculados!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Disciplina excluída com sucesso!'
        ], 200);
    }


    // Pesquisa disciplinas pelo nome
    public function buscarDisciplinaNome(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $disciplinas = Disciplina::where(
            'nome',
            'like',
            '%' . $dados['nome'] . '%'
        )
        ->orderBy('nome')
        ->get()
        ->toArray();

        return redirect()
            ->route('gerenciar.disciplinas')
            ->with([
                'disciplinasBuscadas' => $disciplinas,
                'mensagem' => 'Pesquisa realizada com sucesso!'
            ]);
    }


    // Carrega a página de gerenciamento
    public function gerenciarDisciplinas(): View
    {
        return view('pagina_disciplinas', [
            'disciplinas' => $this->listarDisciplinas()
        ]);
    }


    // Lista as disciplinas de maneira paginada
    public function listarDisciplinas()
    {
        $disciplinas = Disciplina::orderBy('nome')
            ->paginate(5);

        return $disciplinas;
    }
}