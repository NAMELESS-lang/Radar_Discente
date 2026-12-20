<?php

namespace App\Http\Controllers;

use App\Models\Convite;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;

class ConviteController extends Controller
{
    // Cadastra um novo convite
    public function cadastrarConvite(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);

        $convite = new Convite();

        $convite->titulo = $dados['titulo'];
        $convite->texto = $dados['texto'];
        $convite->assinatura = $dados['assinatura'];

        // Identifica automaticamente o autor do convite
        // $convite->escritor = auth()->id();
        $convite->escritor = 2;
        $convite->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Convite cadastrado com sucesso!',
            'dados' => $convite->load('usuario')
        ], 201);
    }


    // Busca os dados de um convite para edição
    public function editarConvite(int $id): JsonResponse
    {
        $convite = Convite::with('usuario')->find($id);

        if ($convite === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Convite não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $convite
        ], 200);
    }


    // Atualiza um convite existente
    public function atualizarConvite(Request $request): JsonResponse
    {
        $dados = $this->validarDados($request);

        $dadosId = $request->validate([
            'id' => ['required', 'integer', 'min:1']
        ]);

        $convite = Convite::find($dadosId['id']);

        if ($convite === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Convite não encontrado!'
            ], 404);
        }

        $convite->titulo = $dados['titulo'];
        $convite->texto = $dados['texto'];
        $convite->assinatura = $dados['assinatura'];

        $convite->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Convite atualizado com sucesso!',
            'dados' => $convite->load('usuario')
        ], 200);
    }


    // Exclui um convite
    public function deletarConvite(int $id): JsonResponse
    {
        $convite = Convite::find($id);

        if ($convite === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Convite não encontrado!'
            ], 404);
        }

        try {

            $convite->delete();

        } catch (QueryException $e) {

            // Violação de chave estrangeira no MySQL
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'O convite possui registros vinculados e não pode ser excluído!'
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Convite excluído com sucesso!'
        ], 200);
    }


    // Busca um convite pelo ID
    public function buscarId(int $id): JsonResponse
    {
        return $this->editarConvite($id);
    }


    // Pesquisa convites pelo título
    public function buscarTitulo(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'titulo' => [
                'required',
                'string',
                'max:255'
            ]
        ]);

        $convites = Convite::with('usuario')
            ->where(
                'titulo',
                'like',
                '%' . $dados['titulo'] . '%'
            )
            ->orderByDesc('created_at')
            ->orderByDesc('id_convite')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $convites
        ], 200);
    }


    // Lista todos os convites de maneira paginada
    public function listarConvites(): JsonResponse
    {
        $convites = Convite::with('usuario')
            ->orderByDesc('created_at')
            ->orderByDesc('id_convite')
            ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $convites
        ], 200);
    }


    // Validação utilizada no cadastro e na atualização
    private function validarDados(Request $request): array
    {
        return $request->validate([

            'titulo' => [
                'required',
                'string',
                'max:255'
            ],

            'texto' => [
                'required',
                'string'
            ],

            'assinatura' => [
                'required',
                'string',
                'max:255'
            ]
        ]);
    }
}