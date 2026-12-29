<?php

namespace App\Http\Controllers;

use App\Models\Observacao;
use App\Models\Aluno;
use App\Models\Disciplina;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class ObservacaoController extends Controller
{
    // Cadastra uma nova observação
    public function cadastrarObservacao(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);

        $observacao = new Observacao();

        $observacao->descricao = $dados['descricao'];
        $observacao->data = now()->toDateString();
        $observacao->id_aluno = $dados['id_aluno'];
        $observacao->id_observador = 2;
        $observacao->id_discplina = $dados['id_disciplina'];

        $observacao->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Observação cadastrada com sucesso!',
            'dados' => $observacao->load([
                'aluno',
                'usuario'
            ])
        ], 200);
    }


    // Busca os dados de uma observação para edição
    public function editarObservacao(int $id): JsonResponse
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
    public function atualizarObservacao(Request $request): JsonResponse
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

    public function painelObservacao(Request $request){
        $dadosValidos = $request->validate([
            'id_aluno'=>['required', 'integer', 'min:1']
        ]);

        $usuario = Auth::user();

        $observacoesUsuario = Observacao::where(['id_observador','=',$usuario->id_usuario])
        ->where('id_aluno','=',$dadosValidos['id_aluno'])
        ->orderByDesc('data');
        
        $observacoesOutroProfessores = Observacao::whereHas('usuario', function ($q) {
            $q->whereHas('funcoes', function ($f){
                $f->where('nome','=','professor');
            });
        })->where('id_aluno','=',$dadosValidos['id_aluno'])
        ->where('id_observador', '!=', $usuario->id_usuario)
        ->get();

        $observacoesCAEeCAPNE = Observacao::whereHas('usuario', function ($q) {
            $q->whereHas('funcoes', function ($f){
                $f->where('nome','=','CAE')->where('nome', '=', 'CAPNE');
            });
        })->where('id_aluno','=',$dadosValidos['id_aluno'])
        ->where('id_observador', '!=', $usuario->id_usuario)
        ->get();

        $observacoesCoordenacao = Observacao::whereHas('usuario', function ($q) {
            $q->whereHas('funcoes', function ($f){
                $f->where('nome','=','Coordenacao');
            });
        })->where('id_aluno','=',$dadosValidos['id_aluno'])
        ->where('id_observador', '!=', $usuario->id_usuario)
        ->get();

        return view('pagina_observacoes');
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
            ]

        ]);
    }
}