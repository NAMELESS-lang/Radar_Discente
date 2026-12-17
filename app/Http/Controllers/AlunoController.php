<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class AlunoController extends Controller
{
    // Cadastra um novo aluno
    public function cadastrarAluno(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);

        $aluno = new Aluno();

        $aluno->nome = $dados['nome'];
        $aluno->matricula = $dados['matricula'];
        $aluno->foto = $dados['foto'] ?? null;
        $aluno->id_turma = $dados['id_turma'];

        $aluno->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Aluno cadastrado com sucesso!',
            'dados' => $aluno->load('turma')
        ], 201);
    }


    // Busca os dados de um aluno para edição
    public function editarAluno(int $id): JsonResponse
    {
        $aluno = Aluno::with('turma')->find($id);

        if ($aluno === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Aluno não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $aluno
        ], 200);
    }


    // Atualiza os dados de um aluno
    public function atualizarAluno(
        Request $request,
        int $id
    ): JsonResponse
    {
        $aluno = Aluno::find($id);

        if ($aluno === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Aluno não encontrado!'
            ], 404);
        }

        $dados = $this->validarDados($request, $id);

        $aluno->nome = $dados['nome'];
        $aluno->matricula = $dados['matricula'];
        $aluno->id_turma = $dados['id_turma'];

        // Atualiza a foto somente se o campo for enviado
        if (array_key_exists('foto', $dados)) {
            $aluno->foto = $dados['foto'];
        }

        $aluno->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Aluno atualizado com sucesso!',
            'dados' => $aluno->load('turma')
        ], 200);
    }


    // Exclui um aluno
    public function deletarAluno(int $id): JsonResponse
    {
        $aluno = Aluno::find($id);

        if ($aluno === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Aluno não encontrado!'
            ], 404);
        }

        try {

            $aluno->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'O aluno possui registros vinculados e não pode ser excluído!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Aluno excluído com sucesso!'
        ], 200);
    }


    // Busca um aluno pelo ID
    public function buscarId(int $id): JsonResponse
    {
        return $this->editarAluno($id);
    }


    // Pesquisa alunos pelo nome
    public function buscarNome(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $alunos = Aluno::with('turma')
            ->where('nome', 'like', '%' . $dados['nome'] . '%')
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $alunos
        ], 200);
    }


    // Busca um aluno pela matrícula
    public function buscarMatricula(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([
            'matricula' => ['required', 'digits_between:1,30']
        ]);

        $aluno = Aluno::with('turma')
            ->where('matricula', $dados['matricula'])
            ->first();

        if ($aluno === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Aluno não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $aluno
        ], 200);
    }


    // Lista os alunos de uma determinada turma
    public function listarAlunosPorTurma(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([
            'id_turma' => [
                'required',
                'integer',
                'exists:turmas,id_turma'
            ]
        ]);

        $alunos = Aluno::with('turma')
            ->where('id_turma', $dados['id_turma'])
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $alunos
        ], 200);
    }


    // Lista todos os alunos de maneira paginada
    public function listarAlunos(): JsonResponse
    {
        $alunos = Aluno::with('turma')
            ->orderBy('nome')
            ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $alunos
        ], 200);
    }


    // Validação utilizada no cadastro e na atualização
    private function validarDados(
        Request $request,
        ?int $id = null
    ): array
    {
        // Impede o cadastro de matrículas duplicadas
        $matriculaUnica = Rule::unique(
            'alunos',
            'matricula'
        );

        // Ignora o próprio aluno durante a atualização
        if ($id !== null) {
            $matriculaUnica->ignore($id, 'id_aluno');
        }

        return $request->validate([

            'nome' => [
                'required',
                'string',
                'max:255'
            ],

            'matricula' => [
                'required',
                'digits_between:1,30',
                $matriculaUnica
            ],

            'foto' => [
                'nullable',
                'url:http,https',
                'max:2048'
            ],

            'id_turma' => [
                'required',
                'integer',
                'exists:turmas,id_turma'
            ]
        ]);
    }
}