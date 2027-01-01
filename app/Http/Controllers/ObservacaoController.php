<?php

namespace App\Http\Controllers;

use App\Models\Observacao;
use App\Models\Aluno;
use App\Models\Disciplina;
use App\Models\Usuario;
use Illuminate\View\View;
use App\Models\ProfessorDisciplinaTurma;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class ObservacaoController extends Controller
{
    // Cadastra uma nova observação
    public function cadastrarObservacao(Request $request)
    {
        $dados = $this->validarDados($request);

        $observacao = new Observacao();

        $observacao->descricao = $dados['descricao'];
        $observacao->data = now()->toDateString();
        $observacao->id_aluno = $dados['id_aluno'];
        $observacao->id_observador = auth()->id();
        $observacao->id_disciplina = $dados['id_disciplina'];

        $observacao->save();

        return redirect()->route('gerenciar.painel_observacao')
            ->with('mensagem', 'Observação registrada com sucesso!');
    }


    // Busca os dados de uma observação para edição
    public function editarObservacao(int $id)
    {
        $observacao = Observacao::with([
            'aluno',
            'usuario'
        ])->find($id);

        if ($observacao === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Observação não encontrada!'
            ], 404);
        }

        // Somente o autor pode editar sua observação
        if ((int) $observacao->id_usuario !== (int) auth()->id()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Você não possui permissão para editar esta observação!'
            ], 403);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $observacao
        ], 200);
    }


    // Atualiza uma observação existente
    public function atualizarObservacao(Request $request)
    {
        $dados = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'descricao' => ['required', 'string', 'max:16000']
        ]);

        $observacao = Observacao::find($dados['id']);

        if ($observacao === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Observação não encontrada!'
            ], 404);
        }

        // Somente o autor pode atualizar sua observação
        if ((int) $observacao->id_usuario !== (int) auth()->id()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Você não possui permissão para atualizar esta observação!'
            ], 403);
        }

        $observacao->descricao = $dados['descricao'];

        $observacao->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Observação atualizada com sucesso!',
            'dados' => $observacao->load([
                'aluno',
                'usuario'
            ])
        ], 200);
    }


    // Exclui uma observação
    public function deletarObservacao(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id' => ['required', 'integer', 'min:1']
        ]);

        $observacao = Observacao::find($dados['id']);

        if ($observacao === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Observação não encontrada!'
            ], 404);
        }

        // Somente o autor pode excluir sua observação
        if ((int) $observacao->id_usuario !== (int) auth()->id()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Você não possui permissão para excluir esta observação!'
            ], 403);
        }

        try {

            $observacao->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'A observação possui registros vinculados!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Observação excluída com sucesso!'
        ], 200);
    }


    // Busca uma observação pelo ID
    public function buscarId(int $id): JsonResponse
    {
        $observacao = Observacao::with([
            'aluno',
            'usuario.funcoes'
        ])->find($id);

        if ($observacao === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Observação não encontrada!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $observacao
        ], 200);
    }


    // Lista todas as observações de um determinado aluno
    public function listarObservacoesPorAluno(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([
            'id_aluno' => [
                'required',
                'integer',
                'exists:alunos,id_aluno'
            ]
        ]);

        $observacoes = Observacao::with([
            'aluno',
            'usuario.funcoes'
        ])
        ->where('id_aluno', $dados['id_aluno'])
        ->orderByDesc('data')
        ->orderByDesc('id_observacao')
        ->paginate(10)
        ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $observacoes
        ], 200);
    }


    // Lista as observações do usuário autenticado
    // referentes a um determinado aluno
    public function listarMinhasObservacoes(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([
            'id_aluno' => [
                'required',
                'integer',
                'exists:alunos,id_aluno'
            ]
        ]);

        $observacoes = Observacao::with([
            'aluno',
            'usuario.funcoes'
        ])
        ->where('id_aluno', $dados['id_aluno'])
        ->where('id_usuario', auth()->id())
        ->orderByDesc('data')
        ->orderByDesc('id_observacao')
        ->paginate(10)
        ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $observacoes
        ], 200);
    }

    public function listarPorTipo(Request $request)
{
    if($request['tipoListagem'] = 'usuario'){
        $dadosValidos = $request->validate([
            'id_aluno' => ['required', 'integer', 'min:1', 'exists:alunos,id_aluno']
        ]);

        $aluno = Aluno::find($dadosValidos['id_aluno']);

        // Observações realizadas pelo usuário autenticado
        $observacoesUsuario = Observacao::where('id_observador', '=', auth()->id())
            ->where('id_aluno', '=', $dadosValidos['id_aluno'])
            ->orderByDesc('data')
            ->paginate(10)
            ->withQueryString();
    }

    if($request['tipoListagem'] = 'professores'){
        // Observações realizadas por outros professores
        $observacoesOutroProfessores = Observacao::whereHas('usuario', function ($q) {

            $q->whereHas('funcoes', function ($f) {
                $f->where('nome', '=', 'Professor');
            });

        })->where('id_aluno', '=', $dadosValidos['id_aluno'])
            ->where('id_observador', '!=', auth()->id())
            ->orderByDesc('data')
            ->paginate(10);

    }

    if($request['tipoListagem'] = 'cae_capne'){
    // Observações realizadas pelo CAE e CAPNE
    $observacoesCAEeCAPNE = Observacao::whereHas('usuario', function ($q) {

        $q->whereHas('funcoes', function ($f) {
            $f->whereIn('nome', ['CAE', 'CAPNE']);
        });

    })->where('id_aluno', '=', $dadosValidos['id_aluno'])
        ->where('id_observador', '!=', auth()->id())
        ->orderByDesc('data')
        ->get();
    }

    if($request['tipoListagem'] = 'coordenacao'){
        // Observações realizadas pela coordenação
        $observacoesCoordenacao = Observacao::whereHas('usuario', function ($q) {

            $q->whereHas('funcoes', function ($f) {
                $f->where('nome', '=', 'Coordenacao');
            });

        })->where('id_aluno', '=', $dadosValidos['id_aluno'])
            ->where('id_observador', '!=', auth()->id())
            ->orderByDesc('data')
            ->get();
    }

    // Verifica se o usuário autenticado é professor
    $eprofessor = Auth::user()->funcoes()
        ->where('nome', '=', 'Professor')
        ->exists();


    // Inicializa uma coleção vazia
    $professorDisciplinaTurmas = collect();


    // Busca as disciplinas que o professor leciona para a turma
    if ($eprofessor) {

        $professorDisciplinaTurmas = ProfessorDisciplinaTurma::with('disciplina')
            ->where('id_professor', '=', auth()->id())
            ->where('id_turma', '=', $aluno->id_turma)
            ->get();

    }


    // Retorna os dados para a View
    return view('pagina_observacoes', [

        'aluno' => $aluno,
        'observacoesUsuario' => $observacoesUsuario,
        'observacoesOutroProfessores' => $observacoesOutroProfessores,
        'observacoesCAEeCAPNE' => $observacoesCAEeCAPNE,
        'observacoesCoordenacao' => $observacoesCoordenacao,
        'professorDisciplinaTurmas' => $professorDisciplinaTurmas,
        'eprofessor' => $eprofessor

    ]);
}

    public function painelObservacao(Request $request): view{
        $dadosValidos = $request->validate([
            'id' => ['integer','min:1','required']
        ]);
        $aluno = Aluno::find($dadosValidos['id']);
         // Verifica se o usuário autenticado é professor
            $eprofessor = Auth::user()->funcoes()
                ->where('nome', '=', 'Professor')
                ->exists();


            // Inicializa uma coleção vazia
            $professorDisciplinaTurmas = collect();


            // Busca as disciplinas que o professor leciona para a turma
            if ($eprofessor) {

                $professorDisciplinaTurmas = ProfessorDisciplinaTurma::with('disciplina')
                    ->where('id_professor', '=', auth()->id())
                    ->where('id_turma', '=', $aluno->id_turma)
                    ->get();

            }
        $dadosValidos = $request->validate([
            'id' => ['int','required','min:1']
        ]);
        return view('pagina_observacoes',['aluno'=> $aluno,'professorDisciplinaTurmas'=>$professorDisciplinaTurmas]);
    }

    // Validação utilizada no cadastro
    private function validarDados(Request $request): array
    {
        return $request->validate([

            'descricao' => [
                'required',
                'string',
                'max:16000'
            ],

            'id_aluno' => [
                'required',
                'integer',
                'exists:alunos,id_aluno'
            ],

            'id_disciplina' => [
                'required', 
                'integer', 
                'exists:disciplinas,id_disciplina'
                ]

        ]);
    }
}