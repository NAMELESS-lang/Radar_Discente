<?php

namespace App\Http\Controllers;

use App\Models\Turma;
use App\Models\Aluno;
use App\Models\Usuario;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\ProfessorDisciplinaTurma;
use App\Models\InstituicaoEnsino;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TurmaController extends Controller
{
    // Cadastra uma nova turma
    public function cadastrarTurma(Request $request)
    {
        $dados = $this->validarDados($request);

        $turma = new Turma();

        $turma->nome = $dados['nome'];
        $turma->numero = $dados['numero'];
        $turma->id_curso = $dados['id_curso'];
        $turma->id_conselheiro = $dados['id_conselheiro'];
        $turma->id_instituicao_ensino = $dados['id_instituicao_ensino'];

        $turma->save();

        redirect()->route('gerenciar.turmas')
            ->with(['mensagem' => 'Turma cadastrada com sucesso!']);
    }


    // Busca os dados de uma turma para edição
    public function editarTurma(Request $request)
    {
        $turma = Turma::with([
            'curso',
            'conselheiro',
            'instituicaoEnsino'
        ])->find($request['id']);

        if ($turma === null) {
             return redirect()->route('gerenciar.turmas')
            ->with(['mensagem' => 'Turma não encontrada!']);
        }

        $professores = Usuario::whereHas('funcoes', function ($query) {
            $query->where('nome', 'Professor');
        })->get();

        $discplinas = Disciplina::all();

        $instituicoes = InstituicaoEnsino::all();

        $conselheiros = Usuario::whereHas('funcoes', function ($query) {
            $query->where('nome', 'Professor');
        })->get();

        $cursos = Curso::all();

        $professorDisciplina = ProfessorDisciplinaTurma::with([
            'usuario',
            'disciplina'
        ])
        ->where('id_turma', $turma->id_turma)
        ->orderBy('id_professor_disciplina_turma')
        ->paginate(5)
        ->withQueryString();

        return view('pagina_edicao_turma',[
            'turma'=> $turma,
            'professoresDisciplinas' => $professorDisciplina,
            'disciplinas'=> $discplinas,
            'professores'=> $professores,
            'cursos' => $cursos,
            'instituicoes' => $instituicoes,
            'conselheiros' => $conselheiros
        ]);
    }


    // Atualiza os dados de uma turma
    public function atualizarTurma(Request $request)
    {
        $dados = $this->validarDados($request);
        $dadosId = $request->validate([
              'id' => ['integer', 'min:1', 'required']
        ]);
        $turma = Turma::find($dadosId['id']);

        if ($turma === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Turma não encontrada!'
            ], 404);
        }

        $turma->nome = $dados['nome'];
        $turma->numero = $dados['numero'];
        $turma->id_curso = $dados['id_curso'];
        $turma->id_conselheiro = $dados['id_conselheiro'];
        $turma->id_instituicao_ensino = $dados['id_instituicao_ensino'];

        $turma->save();

        return redirect()->route('turma.editar',['id' => $dadosId['id']])
            ->with(['mensagem' => 'Turma atualizada com sucesso!']);
    }


    // Exclui uma turma
    public function deletarTurma(Request $request): JsonResponse
    {   
        $dados = $request->validate([
            "id" => ['integer', 'min:1', 'required']
        ]);
        $turma = Turma::find($dados['id']);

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


    // Para uso no formulário de pesquisa
    public function buscarTurma(Request $request){
        if ($request->filled('nome')) {
            return $this->buscarNome($request);
        }
        if ($request->filled('numero')) {
            return $this->buscarNumero($request);
        }
        return redirect()->route('gerenciar.turmas');
    }


    // Pesquisa turmas pelo nome
    public function buscarNome(Request $request)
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
        ->get()
        ->toArray();

        return redirect()->route('gerenciar.turmas')
            ->with(['turmasBuscadas' => $turmas, 'mensagem' => 'Pesquisa realizada com sucesso!']);
    }


    // Pesquisa turmas pelo número
    public function buscarNumero(Request $request)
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
        ->get()
        ->toArray();

        return redirect()->route('gerenciar.turmas')
            ->with(['turmasBuscadas' => $turmas, 'mensagem' => 'Pesquisa realizada com sucesso!']);
    }


    // Lista todas as turmas de maneira paginada
    public function listarTurmas()
    {
        $turmas = Turma::with([
            'curso',
            'conselheiro',
            'instituicaoEnsino'
        ])
        ->orderBy('nome')
        ->paginate(5);

        return $turmas;
    }

    public function gerenciarTurmas(): View
    {
        $instituicoes = InstituicaoEnsino::all();

        $conselheiros = Usuario::whereHas('funcoes', function ($query) {
            $query->where('nome', 'Professor');
        })->get();

        $cursos = Curso::all();


        return view('pagina_turmas', [
            'turmas' => $this->listarTurmas(),
            'cursos' => $cursos,
            'instituicoes' => $instituicoes,
            'conselheiros' => $conselheiros
        ]);
    }

    public function vincularProfessorDisciplina(Request $request){
        $dadosValidos = $request->validate([
            'id_turma'=> ['required','integer','min:1'],
            'id_professor' =>['required','integer','min:1'],
            'id_disciplina' => ['required','integer','min:1']
        ]);

        $professorDisciplina = new ProfessorDisciplinaTurma();
        $professorDisciplina->id_turma = $dadosValidos['id_turma'];
        $professorDisciplina->id_professor = $dadosValidos['id_professor'];
        $professorDisciplina->id_disciplina = $dadosValidos['id_disciplina'];

        $professorDisciplina->save();

        return redirect()->route('turma.editar',[ 'id' => $dadosValidos['id_turma']])
            ->with(['mensagem' => 'Vínculo realizado com sucesso!']);
    }

    public function excluirVinculoProfessorDisciplina(Request $request): JsonResponse{
        $dadosValidos = $request->validate([
            'id'=> ['required','integer','min:1']
            ]);

        $professorDisciplina = ProfessorDisciplinaTurma::find($dadosValidos['id']);


        if($professorDisciplina == null){
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Vínculo não encontrado!'
            ], 404);
        }

        $professorDisciplina->delete();
        
        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Vínculo excluído com sucesso!'
        ], 200);

    }

    public static function listarTurmasAlunos(){
        $turmas = Turma::select('id_turma', 'nome', 'numero')
            ->with('alunos')
            ->has('alunos')
            ->get();

        return $turmas;
    }
    // Validação utilizada no cadastro e na atualização
    private function validarDados(Request $request):array{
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
            ],

            'id_instituicao_ensino' => [
                'required',
                'integer',
                'exists:instituicao_ensino,id_instituicao_ensino'
            ]
        ]);
    }
}