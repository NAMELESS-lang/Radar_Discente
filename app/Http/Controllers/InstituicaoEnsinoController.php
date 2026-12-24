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
            'path' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ]
        ]);

        $instituicao = new InstituicaoEnsino();

        $instituicao->nome = $dados['nome'];
        $instituicao->path = null;

        // Verifica se uma path foi enviada
        if ($request->hasFile('path')) {

            $instituicao->path = $request->file('path')
                ->store('paths', 'public');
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
    ): JsonResponse
    {
        $dados = $request->validate([
            'id' =>[
                'required',
                'integer',
            ],

            'nome' => [
                'required',
                'string',
                'max:255',
                'unique:instituicao_ensino,nome'
            ],
            'path' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ]
        ]);

        $instituicao = InstituicaoEnsino::find($dados['id']);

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
                    ->ignore($dados['id'], 'id_instituicao_ensino')
            ],
            'path' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ]
        ]);

        $instituicao->nome = $dados['nome'];

        $pathAnterior = $instituicao->path;
        $novapath = null;

        // Verifica se uma nova path foi enviada
        if ($request->hasFile('path')) {

            $novapath = $request->file('path')
                ->store('paths', 'public');

            $instituicao->path = $novapath;
        }

        $instituicao->save();

        // Exclui a path antiga após salvar a nova
        if ($novapath !== null && $pathAnterior !== null) {

            Storage::disk('public')->delete($pathAnterior);
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Instituição atualizada com sucesso!',
            'dados' => $instituicao
        ], 200);
    }


    // Exclui uma instituição
    public function deletarInstituicaoEnsino(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([
            'id' => ['required', 'integer', 'min:1']
        ]);

        $id = $dados['id'];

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

        $path = $instituicao->path;

        $instituicao->delete();

        // Remove o arquivo da path
        if ($path !== null) {

            Storage::disk('public')->delete($path);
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
    public function listarInstituicaoEnsino()
    {
        $instituicoes = InstituicaoEnsino::orderBy('nome')
            ->paginate(10);

        return $instituicoes;
    }


    // Disponibiliza a path armazenada no disco privado
    public function exibirpath(int $id)
    {
        $instituicao = InstituicaoEnsino::find($id);

        if (
            $instituicao === null ||
            $instituicao->path === null ||
            !Storage::disk('private')->exists($instituicao->path)
        ) {

            return response()->json([
                'sucesso' => false,
                'mensagem' => 'path não encontrada!'
            ], 404);
        }

        return Storage::disk('private')
            ->response($instituicao->path);
    }

    public function gerenciarInstituicaoEnsino(){
         return view('pagina_instituicoes_ensino', [
            'instituicoes' => $this->listarInstituicaoEnsino()
        ]);
    }
}