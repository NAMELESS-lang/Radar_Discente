<?php

namespace App\Http\Controllers;

use App\Models\Turma;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class TurmaController extends Controller
{
    // Cadastra uma nova turma
    public function cadastrarTurma(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);

        $turma = new Turma();

        $turma->nome = $dados['nome'];
        $turma->numero = $dados['numero'];
        $turma->id_curso = $dados['id_curso'];
        $turma->id_conselheiro = $dados['id_conselheiro'];
        $turma->id_instituicao_ensino = $dados['id_instituicao_ensino'];

        $turma->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Turma cadastrada com sucesso!',
            'dados' => $turma->load([
                'curso',
                'conselheiro',
                'instituicaoEnsino'
            ])
        ], 201);
    }


    // Busca os dados de uma turma para edição
    public function editarTurma(int $id): JsonResponse
    {
        $turma = Turma::with([
            'curso',
            'conselheiro',
            'instituicaoEnsino'
        ])->find($id);

        if ($turma === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Turma não encontrada!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $turma
        ], 200);
    }


    // Atualiza os dados de uma turma
    public function atualizarTurma(
        Request $request,
        int $id
    ): JsonResponse
    {
        $turma = Turma::find($id);

        if ($turma === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Turma não encontrada!'
            ], 404);
        }

        $dados = $this->validarDados($request, $id);

        $turma->nome = $dados['nome'];
        $turma->numero = $dados['numero'];
        $turma->id_curso = $dados['id_curso'];
        $turma->id_conselheiro = $dados['id_conselheiro'];
        $turma->id_instituicao_ensino = $dados['id_instituicao_ensino'];

        $turma->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Turma atualizada com sucesso!',
            'dados' => $turma->load([
                'curso',
                'conselheiro',
                'instituicaoEnsino'
            ])
        ], 200);
    }


    // Exclui uma turma
    public function deletarTurma(int $id): JsonResponse
    {
        $turma = Turma::find($id);

        if ($turma === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Turma não encontrada!'
            ], 404);
        }

        // Impede a exclusão de turmas que possuem alunos
        if ($turma->alunos()->exists()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'A turma possui alunos vinculados!'
            ], 409);
        }

        try {

            $turma->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'A turma possui registros vinculados e não pode ser excluída!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Turma excluída com sucesso!'
        ], 200);
    }


    // Busca uma turma pelo ID
    public function buscarId(int $id): JsonResponse
    {
        return $this->editarTurma($id);
    }


    // Pesquisa turmas pelo nome
    public function buscarNome(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $turmas = Turma::with([
            'curso',
            'conselheiro',
            'instituicaoEnsino'
        ])
        ->where('nome', 'like', '%' . $dados['nome'] . '%')
        ->orderBy('nome')
        ->paginate(10)
        ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $turmas
        ], 200);
    }


    // Pesquisa turmas pelo número
    public function buscarNumero(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'numero' => ['required', 'integer', 'min:1']
        ]);

        $turmas = Turma::with([
            'curso',
            'conselheiro',
            'instituicaoEnsino'
        ])
        ->where('numero', $dados['numero'])
        ->orderBy('nome')
        ->paginate(10)
        ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $turmas
        ], 200);
    }


    // Lista todas as turmas de maneira paginada
    public function listarTurmas(): JsonResponse
    {
        $turmas = Turma::with([
            'curso',
            'conselheiro',
            'instituicaoEnsino'
        ])
        ->orderBy('nome')
        ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $turmas
        ], 200);
    }


    // Validação utilizada no cadastro e na atualização
    private function validarDados(
        Request $request,
        ?int $id = null
    ): array
    {
        // Um usuário pode ser conselheiro de apenas uma turma
        $conselheiroUnico = Rule::unique(
            'turmas',
            'id_conselheiro'
        );

        // Ignora a própria turma durante a atualização
        if ($id !== null) {
            $conselheiroUnico->ignore($id, 'id_turma');
        }

        return $request->validate([

            'nome' => [
                'required',
                'string',
                'max:255'
            ],

            'numero' => [
                'required',
                'integer',
                'min:1'
            ],

            'id_curso' => [
                'required',
                'integer',
                'exists:cursos,id_curso'
            ],

            'id_conselheiro' => [
                'required',
                'integer',
                $conselheiroUnico,
                Rule::exists('usuarios', 'id_usuario')
                    ->where(
                        'id_instituicao_ensino',
                        $request->input('id_instituicao_ensino')
                    )
            ],

            'id_instituicao_ensino' => [
                'required',
                'integer',
                'exists:instituicao_ensino,id_instituicao_ensino'
            ]
        ]);
    }
}