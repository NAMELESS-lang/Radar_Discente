<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class DisciplinaController extends Controller
{
    // Cadastra uma nova disciplina
    public function cadastrarDisciplina(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);

        $disciplina = new Disciplina();

        $disciplina->nome = $dados['nome'];

        $disciplina->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Disciplina cadastrada com sucesso!',
            'dados' => $disciplina
        ], 201);
    }


    // Busca os dados de uma disciplina para edição
    public function editarDisciplina(int $id): JsonResponse
    {
        $disciplina = Disciplina::find($id);

        if ($disciplina === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Disciplina não encontrada!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $disciplina
        ], 200);
    }


    // Atualiza uma disciplina existente
    public function atualizarDisciplina(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);
        $dadosId = $request->validate([
            'id' => ['required', 'integer', 'min:1']
        ]);

        $disciplina = Disciplina::find($dadosId['id']);

        if ($disciplina === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Disciplina não encontrada!'
            ], 404);
        }


        $disciplina->nome = $dados['nome'];

        $disciplina->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Disciplina atualizada com sucesso!',
            'dados' => $disciplina
        ], 200);
    }


    // Exclui uma disciplina
    public function deletarDisciplina(Request $request): JsonResponse
    {
        $dadosId = $request->validate([
            'id' => ['required', 'integer', 'min:1']
        ]);
        $disciplina = Disciplina::find($dadosId['id']);

        if ($disciplina === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Disciplina não encontrada!'
            ], 404);
        }

        try {

            $disciplina->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'A disciplina possui registros vinculados e não pode ser excluída!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Disciplina excluída com sucesso!'
        ], 200);
    }


    // Busca uma disciplina pelo ID
    public function buscarId(int $id): JsonResponse
    {
        return $this->editarDisciplina($id);
    }


    // Pesquisa disciplinas pelo nome
    public function buscarNome(Request $request): JsonResponse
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
        ->paginate(10)
        ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $disciplinas
        ], 200);
    }


    // Lista todas as disciplinas de maneira paginada
    public function listarDisciplinas()
    {
        $disciplinas = Disciplina::orderBy('nome')
            ->paginate(10);

        return $disciplinas;
    }

    public function gerenciarDisciplina(){
        return view('pagina_disciplinas',['disciplinas'=>$this->listarDisciplinas()]);
    }


    // Validação utilizada no cadastro e na atualização
    private function validarDados(
        Request $request,
        ?int $id = null
    ): array
    {
        // Impede o cadastro de disciplinas com nomes duplicados
        $nomeUnico = Rule::unique(
            'disciplinas',
            'nome'
        );

        // Ignora a própria disciplina durante a atualização
        if ($id !== null) {
            $nomeUnico->ignore($id, 'id_disciplina');
        }

        return $request->validate([

            'nome' => [
                'required',
                'string',
                'max:255',
                $nomeUnico
            ]
        ]);
    }
}
