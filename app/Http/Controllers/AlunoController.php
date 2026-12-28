<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlunoController extends Controller
{
    public function cadastrarAluno(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'matricula' => ['required', 'string', 'max:255', 'unique:alunos,matricula'],
            'id_turma' => ['required', 'integer', 'exists:turmas,id_turma'],
            'foto' => ['nullable', 'max:2048']
        ]);

        $aluno = new Aluno();
        $aluno->nome = $dados['nome'];
        $aluno->matricula = $dados['matricula'];
        $aluno->id_turma = $dados['id_turma'];
        $aluno->foto = $dados['foto'] ?? null;
        $aluno->save();

        return redirect()->route('gerenciar.alunos')
            ->with('mensagem', 'Aluno cadastrado com sucesso!');
    }

    public function atualizarAluno(Request $request): RedirectResponse
    {
        $id = $request->validate(['id' => ['required', 'integer']])['id'];
        $aluno = Aluno::find($id);

        if ($aluno === null) {
            return redirect()->route('gerenciar.alunos')->withErrors('Aluno não encontrado!');
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'matricula' => ['required', 'string', 'max:255', Rule::unique('alunos', 'matricula')->ignore($aluno->id_aluno, 'id_aluno')],
            'id_turma' => ['required', 'integer', 'exists:turmas,id_turma'],
            'foto' => ['nullable', 'url:https', 'max:2048']
        ]);

        $aluno->nome = $dados['nome'];
        $aluno->matricula = $dados['matricula'];
        $aluno->id_turma = $dados['id_turma'];
        $aluno->foto = $dados['foto'] ?? null;
        $aluno->save();

        return redirect()->route('gerenciar.alunos')
            ->with('mensagem', 'Aluno atualizado com sucesso!');
    }

    public function deletarAluno(Request $request): JsonResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer']]);
        $aluno = Aluno::find($dados['id']);

        if ($aluno === null) {
            return response()->json(['sucesso' => false, 'mensagem' => 'Aluno não encontrado!'], 404);
        }

        // Preserva registros acadêmicos quando a FK impede a exclusão.
        try {
            $aluno->delete();
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                return response()->json(['sucesso' => false, 'mensagem' => 'O aluno possui registros vinculados!'], 409);
            }
            throw $e;
        }

        return response()->json(['sucesso' => true, 'mensagem' => 'Aluno excluído com sucesso!']);
    }

    public function buscarAluno(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['nullable', 'string', 'max:255', 'required_without:matricula'],
            'matricula' => ['nullable', 'string', 'max:255', 'required_without:nome']
        ]);

        $consulta = $this->consultaAlunos();
        if ($request->filled('nome')) {
            $consulta->where('alunos.nome', 'like', '%' . $dados['nome'] . '%');
        }
        if ($request->filled('matricula')) {
            $consulta->where('alunos.matricula', $dados['matricula']);
        }

        return redirect()->route('gerenciar.alunos')->with([
            'alunosBuscados' => $consulta->orderBy('alunos.nome')->get()->toArray(),
            'nomeBuscado' => $dados['nome'] ?? '',
            'matriculaBuscada' => $dados['matricula'] ?? '',
            'mensagem' => 'Pesquisa realizada com sucesso!'
        ]);
    }

    public function listarAlunos()
    {
        return $this->consultaAlunos()->orderBy('alunos.nome')->orderBy('alunos.id_aluno')->paginate(5);
    }

    public function listarAlunosPorTurmaHome(Request $request){
        $dadosValidos = $request->validate([
            'id' => ['id' => ['required', 'integer', 'min:1']]
            ]);
        $alunos = Aluno::where('id_turma', '=', $dadosValidos['id'])
        ->paginate(10)
        ->withQueryString();
        return redirect()->route('homeAdmin')
            ->with(['alunosTurma'=> $alunos,'idAlunosTurma' => $dadosValidos['id']]);
    }

    public static function listarRelatorioAlunosTurma(Request $request){
        $dadosValidos = $request->validate([
                ['id' => ['required', 'integer', 'min:1']]
            ]);
        $totalAlunos = Aluno::where('id_turma','=',$dadosValidos['id'])->count();
    }

    public function gerenciarAlunos(): View
    {
        return view('pagina_alunos', [
            'alunos' => $this->listarAlunos(),
            'turmas' => Turma::with('instituicaoEnsino')->orderBy('nome')->get()
        ]);
    }

    private function consultaAlunos()
    {
        return Aluno::leftJoin('turmas', 'alunos.id_turma', '=', 'turmas.id_turma')
            ->select('alunos.*', 'turmas.nome as turma_nome', 'turmas.numero as turma_numero');
    }
}
