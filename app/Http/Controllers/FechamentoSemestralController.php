<?php

namespace App\Http\Controllers;

use App\Models\FechamentoSemestral;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class FechamentoSemestralController extends Controller
{
    // Cadastra um novo fechamento semestral
    public function cadastrarFechamentoSemestral(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validarDados($request);

        $fechamentoSemestral = new FechamentoSemestral();

        $fechamentoSemestral->ano = $dados['ano'];
        $fechamentoSemestral->data_inicio = $dados['data_inicio'];
        $fechamentoSemestral->data_fim = $dados['data_fim'];
        $fechamentoSemestral->numero_semestre = $dados['numero_semestre'];

        // Identifica automaticamente o usuário responsável
        $fechamentoSemestral->id_usuario = auth()->id();

        $fechamentoSemestral->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Fechamento semestral cadastrado com sucesso!',
            'dados' => $fechamentoSemestral->load('usuario')
        ], 201);
    }


    // Busca os dados de um fechamento para edição
    public function editarFechamentoSemestral(
        int $id
    ): JsonResponse
    {
        $fechamentoSemestral = FechamentoSemestral::with('usuario')
            ->find($id);

        if ($fechamentoSemestral === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Fechamento semestral não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $fechamentoSemestral
        ], 200);
    }


    // Atualiza um fechamento semestral existente
    public function atualizarFechamentoSemestral(
        Request $request,
        int $id
    ): JsonResponse
    {
        $fechamentoSemestral = FechamentoSemestral::find($id);

        if ($fechamentoSemestral === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Fechamento semestral não encontrado!'
            ], 404);
        }

        $dados = $this->validarDados($request, $id);

        $fechamentoSemestral->ano = $dados['ano'];
        $fechamentoSemestral->data_inicio = $dados['data_inicio'];
        $fechamentoSemestral->data_fim = $dados['data_fim'];
        $fechamentoSemestral->numero_semestre = $dados['numero_semestre'];

        $fechamentoSemestral->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Fechamento semestral atualizado com sucesso!',
            'dados' => $fechamentoSemestral->load('usuario')
        ], 200);
    }


    // Exclui um fechamento semestral
    public function deletarFechamentoSemestral(
        int $id
    ): JsonResponse
    {
        $fechamentoSemestral = FechamentoSemestral::find($id);

        if ($fechamentoSemestral === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Fechamento semestral não encontrado!'
            ], 404);
        }

        try {

            $fechamentoSemestral->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'O fechamento semestral possui registros vinculados!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Fechamento semestral excluído com sucesso!'
        ], 200);
    }


    // Busca um fechamento semestral pelo ID
    public function buscarId(int $id): JsonResponse
    {
        return $this->editarFechamentoSemestral($id);
    }


    // Pesquisa fechamentos semestrais pelo ano
    public function buscarAno(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'ano' => [
                'required',
                'integer',
                'digits:4'
            ]
        ]);

        $fechamentosSemestrais = FechamentoSemestral::with('usuario')
            ->where('ano', $dados['ano'])
            ->orderByDesc('numero_semestre')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $fechamentosSemestrais
        ], 200);
    }


    // Pesquisa pelo ano e número do semestre
    public function buscarSemestre(Request $request): JsonResponse
    {
        $dados = $request->validate([

            'ano' => [
                'required',
                'integer',
                'digits:4'
            ],

            'numero_semestre' => [
                'required',
                'integer',
                'in:1,2'
            ]
        ]);

        $fechamentoSemestral = FechamentoSemestral::with('usuario')
            ->where('ano', $dados['ano'])
            ->where('numero_semestre', $dados['numero_semestre'])
            ->first();

        if ($fechamentoSemestral === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Fechamento semestral não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $fechamentoSemestral
        ], 200);
    }


    // Lista todos os fechamentos semestrais
    public function listarFechamentosSemestrais(): JsonResponse
    {
        $fechamentosSemestrais = FechamentoSemestral::with('usuario')
            ->orderByDesc('ano')
            ->orderByDesc('numero_semestre')
            ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $fechamentosSemestrais
        ], 200);
    }


    // Validação utilizada no cadastro e na atualização
    private function validarDados(
        Request $request,
        ?int $id = null
    ): array
    {

        return $request->validate([

            'ano' => [
                'required',
                'integer',
                'digits:4'
            ],

            'data_inicio' => [
                'required',
                'date_format:Y-m-d'
            ],

            'data_fim' => [
                'required',
                'date_format:Y-m-d',
                'after:data_inicio'
            ],

            'numero_semestre' => [
                'required',
                'integer',
                'in:1,2'
            ]

        ]);
    }
}