<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class CursoController extends Controller
{
    // Cadastra um novo curso
    public function cadastrarCurso(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);

        $curso = new Curso();

        $curso->nome = $dados['nome'];
        $curso->id_coordenador = $dados['id_coordenador'];

        $curso->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Curso cadastrado com sucesso!',
            'dados' => $curso->load('coordenador')
        ], 201);
    }


    // Busca os dados de um curso para edição
    public function editarCurso(int $id): JsonResponse
    {
        $curso = Curso::with('coordenador')->find($id);

        if ($curso === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Curso não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $curso
        ], 200);
    }


    // Atualiza um curso existente
    public function atualizarCurso(Request $request): JsonResponse
    {
        $dadosId = $request->validate([
            'id' => ['required', 'integer', 'min:1']
        ]);

        $id = $dadosId['id'];

        $curso = Curso::find($id);

        if ($curso === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Curso não encontrado!'
            ], 404);
        }

        $dados = $this->validarDados($request, $id);

        $curso->nome = $dados['nome'];
        $curso->id_coordenador = $dados['id_coordenador'];

        $curso->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Curso atualizado com sucesso!',
            'dados' => $curso->load('coordenador')
        ], 200);
    }


    // Exclui um curso
    public function deletarCurso(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id' => ['required', 'integer', 'min:1']
        ]);

        $id = $dados['id'];

        $curso = Curso::find($id);

        if ($curso === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Curso não encontrado!'
            ], 404);
        }

        // Impede a exclusão de cursos que possuem turmas
        if ($curso->turmas()->exists()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'O curso possui turmas vinculadas!'
            ], 409);
        }

        try {

            $curso->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'O curso possui registros vinculados!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Curso excluído com sucesso!'
        ], 200);
    }


    // Busca um curso pelo ID
    public function buscarId(int $id): JsonResponse
    {
        return $this->editarCurso($id);
    }


    // Pesquisa cursos pelo nome
    public function buscarCursoPorNome(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $cursos = Curso::with('coordenador')
            ->where('nome', 'like', '%' . $dados['nome'] . '%')
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $cursos
        ], 200);
    }


    // Lista todos os cursos de maneira paginada
    public function listarCursos(): JsonResponse
    {
        $cursos = Curso::with('coordenador')
            ->orderBy('nome')
            ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $cursos
        ], 200);
    }


    // Validação utilizada no cadastro e na atualização
    private function validarDados(
        Request $request,
        ?int $id = null
    ): array
    {
        // Um usuário pode coordenar apenas um curso
        $coordenadorUnico = Rule::unique(
            'cursos',
            'id_coordenador'
        );

        // Ignora o próprio curso durante a atualização
        if ($id !== null) {
            $coordenadorUnico->ignore($id, 'id_curso');
        }

        return $request->validate([

            'nome' => [
                'required',
                'string',
                'max:255'
            ],

            'id_coordenador' => [
                'required',
                'integer',
                'exists:usuarios,id_usuario',
                $coordenadorUnico
            ]
        ]);
    }
}