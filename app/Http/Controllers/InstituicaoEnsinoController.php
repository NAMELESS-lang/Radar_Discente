<?php

namespace App\Http\Controllers;

use App\Models\InstituicaoEnsino;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InstituicaoEnsinoController extends Controller
{
    // Cadastra uma nova instituição de ensino
    public function cadastrarInstituicaoEnsino(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:255',
                'unique:instituicao_ensino,nome'
            ],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ]
        ]);

        $instituicao = new InstituicaoEnsino();

        $instituicao->nome = $dados['nome'];
        $instituicao->logo = null;

        // Verifica se uma logo foi enviada
        if ($request->hasFile('logo')) {

            $instituicao->logo = $request->file('logo')
                ->store('logos', 'private');
        }

        $instituicao->save();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Instituição cadastrada com sucesso!',
            'dados' => $instituicao
        ], 201);
    }


    // Busca uma instituição pelo ID para edição
    public function editarInstituicaoEnsino(
        int $id
    ): JsonResponse
    {
        $instituicao = InstituicaoEnsino::find($id);

        if ($instituicao === null) {

            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Instituição não encontrada!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $instituicao
        ], 200);
    }


    // Atualiza uma instituição existente
    public function atualizarInstituicaoEnsino(
        Request $request,
        int $id
    ): JsonResponse
    {
        $instituicao = InstituicaoEnsino::find($id);

        if ($instituicao === null) {

            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Instituição não encontrada!'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:255',
                Rule::unique('instituicao_ensino', 'nome')
                    ->ignore($id, 'id_instituicao_ensino')
            ],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ]
        ]);

        $instituicao->nome = $dados['nome'];

        $logoAnterior = $instituicao->logo;
        $novaLogo = null;

        // Verifica se uma nova logo foi enviada
        if ($request->hasFile('logo')) {

            $novaLogo = $request->file('logo')
                ->store('logos', 'private');

            $instituicao->logo = $novaLogo;
        }

        $instituicao->save();

        // Exclui a logo antiga após salvar a nova
        if ($novaLogo !== null && $logoAnterior !== null) {

            Storage::disk('private')->delete($logoAnterior);
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Instituição atualizada com sucesso!',
            'dados' => $instituicao
        ], 200);
    }


    // Exclui uma instituição
    public function deletarInstituicaoEnsino(
        int $id
    ): JsonResponse
    {
        $instituicao = InstituicaoEnsino::find($id);

        if ($instituicao === null) {

            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Instituição não encontrada!'
            ], 404);
        }

        // Verifica se existem registros vinculados
        if (
            $instituicao->usuarios()->exists() ||
            $instituicao->turmas()->exists()
        ) {

            return response()->json([
                'sucesso' => false,
                'mensagem' => 'A instituição possui registros vinculados!'
            ], 409);
        }

        $logo = $instituicao->logo;

        $instituicao->delete();

        // Remove o arquivo da logo
        if ($logo !== null) {

            Storage::disk('private')->delete($logo);
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Instituição excluída com sucesso!'
        ], 200);
    }


    // Pesquisa instituições pelo nome
    public function buscarInstituicaoEnsinoPorNome(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $instituicoes = InstituicaoEnsino::where(
            'nome',
            'like',
            '%' . $dados['nome'] . '%'
        )
        ->orderBy('nome')
        ->paginate(10)
        ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $instituicoes
        ], 200);
    }


    // Lista as instituições de maneira paginada
    public function listarInstituicaoEnsino(): JsonResponse
    {
        $instituicoes = InstituicaoEnsino::orderBy('nome')
            ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $instituicoes
        ], 200);
    }


    // Disponibiliza a logo armazenada no disco privado
    public function exibirLogo(int $id)
    {
        $instituicao = InstituicaoEnsino::find($id);

        if (
            $instituicao === null ||
            $instituicao->logo === null ||
            !Storage::disk('private')->exists($instituicao->logo)
        ) {

            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Logo não encontrada!'
            ], 404);
        }

        return Storage::disk('private')
            ->response($instituicao->logo);
    }
}