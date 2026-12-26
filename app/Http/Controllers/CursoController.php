<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CursoController extends Controller
{
    public function cadastrarCurso(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255', 'unique:cursos,nome'],
            'id_coordenador' => ['required', 'integer', 'exists:usuarios,id_usuario']
        ]);

        $this->validarCoordenador($dados['id_coordenador']);

        $curso = new Curso();
        $curso->nome = $dados['nome'];
        $curso->id_coordenador = $dados['id_coordenador'];
        $curso->save();

        return redirect()->route('gerenciar.cursos')
            ->with('mensagem', 'Curso cadastrado com sucesso!');
    }

    public function atualizarCurso(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'id' => ['required', 'integer']
        ]);

        $curso = Curso::find($dados['id']);

        if ($curso === null) {
            return redirect()->route('gerenciar.cursos')
                ->withErrors(['id' => 'Curso não encontrado!']);
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255',
                Rule::unique('cursos', 'nome')->ignore($curso->id_curso, 'id_curso')],
            'id_coordenador' => ['required', 'integer', 'exists:usuarios,id_usuario']
        ]);

        $this->validarCoordenador($dados['id_coordenador']);

        $curso->nome = $dados['nome'];
        $curso->id_coordenador = $dados['id_coordenador'];
        $curso->save();

        return redirect()->route('gerenciar.cursos')
            ->with('mensagem', 'Curso atualizado com sucesso!');
    }

    public function deletarCurso(Request $request): JsonResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer']]);
        $curso = Curso::find($dados['id']);

        if ($curso === null) {
            return response()->json([
                'sucesso' => false, 'mensagem' => 'Curso não encontrado!'
            ], 404);
        }

        // Impede a exclusão de cursos vinculados a turmas, mesmo se a FK usar CASCADE.
        if (\Illuminate\Support\Facades\DB::table('turmas')->where('id_curso', $curso->id_curso)->exists()) {
            return response()->json([
                'sucesso' => false, 'mensagem' => 'O curso possui turmas vinculadas!'
            ], 409);
        }

        try {
            $curso->delete();
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                return response()->json([
                    'sucesso' => false, 'mensagem' => 'O curso possui registros vinculados!'
                ], 409);
            }
            throw $e;
        }

        return response()->json([
            'sucesso' => true, 'mensagem' => 'Curso excluído com sucesso!'
        ]);
    }

    public function buscarCursoNome(Request $request): RedirectResponse
    {
        $dados = $request->validate(['nome' => ['required', 'string', 'max:255']]);

        $cursos = $this->consultaCursos()
            ->where('cursos.nome', 'like', '%' . $dados['nome'] . '%')
            ->orderBy('cursos.nome')->get()->toArray();

        return redirect()->route('gerenciar.cursos')->with([
            'cursosBuscados' => $cursos,
            'nomeBuscado' => $dados['nome'],
            'mensagem' => 'Pesquisa realizada com sucesso!'
        ]);
    }

    public function gerenciarCursos(): View
    {
        return view('pagina_cursos', [
            'cursos' => $this->listarCursos(),
            'coordenadores' => $this->professores()->orderBy('nome')->get()
        ]);
    }

    public function listarCursos()
    {
        return $this->consultaCursos()->orderBy('cursos.nome')->paginate(5);
    }

    // Recupera o nome do coordenador sem depender do nome de uma relação no Model Curso.
    private function consultaCursos()
    {
        return Curso::leftJoin('usuarios as coordenadores', 'cursos.id_coordenador', '=', 'coordenadores.id_usuario')
            ->select('cursos.*', 'coordenadores.nome as coordenador_nome');
    }

    private function professores()
    {
        return Usuario::whereHas('funcoes', function ($query) {
            $query->where('funcoes.nome', 'Professor');
        });
    }

    private function validarCoordenador(int $id): void
    {
        if (!$this->professores()->where('usuarios.id_usuario', $id)->exists()) {
            throw ValidationException::withMessages([
                'id_coordenador' => 'O coordenador deve possuir a função Professor!'
            ]);
        }
    }
}
