<?php

namespace App\Http\Controllers;

use App\Models\PreConselho;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;

class PreConselhoController extends Controller
{
    // Cadastra um novo pré-conselho
    public function cadastrarPreConselho(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validarDados($request);

        $preConselho = new PreConselho();

        $preConselho->data = $dados['data'];
        $preConselho->comentarios = $dados['comentarios'];
        $preConselho->encaminhamentos = $dados['encaminhamentos'];

        // Identifica automaticamente o usuário responsável
        // $preConselho->id_usuario = auth()->id();
        $preConselho->id_usuario = 2;
        $preConselho->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Pré-conselho cadastrado com sucesso!',
            'dados' => $preConselho->load('usuario')
        ], 201);
    }


    // Busca os dados de um pré-conselho para edição
    public function editarPreConselho(int $id): JsonResponse
    {
        $preConselho = PreConselho::with('usuario')->find($id);

        if ($preConselho === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Pré-conselho não encontrado!'
            ], 404);
        }

        // Verifica se o usuário é o responsável pelo registro
        if ((int) $preConselho->id_usuario !== (int) auth()->id()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Você não possui permissão para acessar este pré-conselho!'
            ], 403);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $preConselho
        ], 200);
    }


    // Atualiza um pré-conselho existente
    public function atualizarPreConselho(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);
        $dadosId = $request->validate([
            'id' => ['integer', 'min:1', 'required']
        ]);

        $preConselho = PreConselho::find($dadosId['id']);

        if ($preConselho === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Pré-conselho não encontrado!'
            ], 404);
        }

        // // Somente o responsável pode atualizar o registro
        // if ((int) $preConselho->id_usuario !== (int) auth()->id()) {
        //     return response()->json([
        //         'sucesso' => false,
        //         'mensagem' => 'Você não possui permissão para atualizar este pré-conselho!'
        //     ], 403);
        // }


        $preConselho->data = $dados['data'];
        $preConselho->comentarios = $dados['comentarios'];
        $preConselho->encaminhamentos = $dados['encaminhamentos'];

        $preConselho->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Pré-conselho atualizado com sucesso!',
            'dados' => $preConselho->load('usuario')
        ], 200);
    }


    // Exclui um pré-conselho
    public function deletarPreConselho(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id' => ['integer', 'min:1', 'required']
        ]);
        $preConselho = PreConselho::find($dados['id']);

        if ($preConselho === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Pré-conselho não encontrado!'
            ], 404);
        }

        // // Somente o responsável pode excluir o registro
        // if ((int) $preConselho->id_usuario !== (int) auth()->id()) {
        //     return response()->json([
        //         'sucesso' => false,
        //         'mensagem' => 'Você não possui permissão para excluir este pré-conselho!'
        //     ], 403);
        // }

        try {

            $preConselho->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'O pré-conselho possui registros vinculados!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Pré-conselho excluído com sucesso!'
        ], 200);
    }


    // Busca um pré-conselho pelo ID
    public function buscarId(int $id): JsonResponse
    {
        return $this->editarPreConselho($id);
    }


    // Pesquisa os pré-conselhos pela data
    public function buscarData(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'data' => [
                'required',
                'date_format:Y-m-d'
            ]
        ]);

        $preConselhos = PreConselho::with('usuario')
            ->where('id_usuario', auth()->id())
            ->whereDate('data', $dados['data'])
            ->orderByDesc('id_pre_conselho')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $preConselhos
        ], 200);
    }


    // Lista os pré-conselhos do usuário autenticado
    public function listarPreConselhos(): JsonResponse
    {
        $preConselhos = PreConselho::with('usuario')
            ->where('id_usuario', auth()->id())
            ->orderByDesc('data')
            ->orderByDesc('id_pre_conselho')
            ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $preConselhos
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

            'comentarios' => [
                'required',
                'string',
                'max:16000'
            ],

            'encaminhamentos' => [
                'required',
                'string',
                'max:16000'
            ]
        ]);
    }
}