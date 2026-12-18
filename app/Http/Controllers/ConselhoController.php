<?php

namespace App\Http\Controllers;

use App\Models\Conselho;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;

class ConselhoController extends Controller
{
    // Cadastra um novo conselho
    public function cadastrarConselho(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validarDados($request);

        $conselho = new Conselho();

        $conselho->data = $dados['data'];
        $conselho->introducao = $dados['introducao'];
        $conselho->apontamentos_gerais = $dados['apontamentos_gerais'];
        $conselho->fechamento = $dados['fechamento'];

        // Identifica automaticamente o usuário responsável
        $conselho->id_usuario = auth()->id();

        $conselho->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Conselho cadastrado com sucesso!',
            'dados' => $conselho->load('usuario')
        ], 201);
    }


    // Busca os dados de um conselho para edição
    public function editarConselho(int $id): JsonResponse
    {
        $conselho = Conselho::with('usuario')->find($id);

        if ($conselho === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Conselho não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $conselho
        ], 200);
    }


    // Atualiza um conselho existente
    public function atualizarConselho(
        Request $request,
        int $id
    ): JsonResponse
    {
        $conselho = Conselho::find($id);

        if ($conselho === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Conselho não encontrado!'
            ], 404);
        }

        $dados = $this->validarDados($request);

        $conselho->data = $dados['data'];
        $conselho->introducao = $dados['introducao'];
        $conselho->apontamentos_gerais = $dados['apontamentos_gerais'];
        $conselho->fechamento = $dados['fechamento'];

        $conselho->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Conselho atualizado com sucesso!',
            'dados' => $conselho->load('usuario')
        ], 200);
    }


    // Exclui um conselho
    public function deletarConselho(int $id): JsonResponse
    {
        $conselho = Conselho::find($id);

        if ($conselho === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Conselho não encontrado!'
            ], 404);
        }

        try {

            $conselho->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'O conselho possui registros vinculados e não pode ser excluído!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Conselho excluído com sucesso!'
        ], 200);
    }


    // Busca um conselho pelo ID
    public function buscarId(int $id): JsonResponse
    {
        return $this->editarConselho($id);
    }


    // Pesquisa conselhos pela data
    public function buscarData(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'data' => [
                'required',
                'date_format:Y-m-d'
            ]
        ]);

        $conselhos = Conselho::with('usuario')
            ->whereDate('data', $dados['data'])
            ->orderByDesc('id_conselho')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $conselhos
        ], 200);
    }


    // Pesquisa conselhos pelo ano
    public function buscarAno(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'ano' => [
                'required',
                'integer',
                'digits:4'
            ]
        ]);

        $conselhos = Conselho::with('usuario')
            ->whereYear('data', $dados['ano'])
            ->orderByDesc('data')
            ->orderByDesc('id_conselho')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $conselhos
        ], 200);
    }


    // Lista todos os conselhos de maneira paginada
    public function listarConselhos(): JsonResponse
    {
        $conselhos = Conselho::with('usuario')
            ->orderByDesc('data')
            ->orderByDesc('id_conselho')
            ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $conselhos
        ], 200);
    }


    // Validação utilizada no cadastro e na atualização
    private function validarDados(Request $request): array
    {
        return $request->validate([

            'data' => [
                'required',
                'date_format:Y-m-d'
            ],

            'introducao' => [
                'required',
                'string',
                'max:16000'
            ],

            'apontamentos_gerais' => [
                'required',
                'string',
                'max:16000'
            ],

            'fechamento' => [
                'required',
                'string',
                'max:16000'
            ]
        ]);
    }
}