<?php

namespace App\Http\Controllers;

use App\Models\InstituicaoEnsino;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstituicaoEnsinoController extends Controller
{
    public function cadastrarInstituicaoEnsino(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255', 'unique:instituicao_ensino,nome'],
            'path' => ['required', 'image', 'max:2048']
        ]);

        $path = $request->file('path')->store('paths', 'public');
        if (!$path) {
            return back()->withErrors(['path' => 'Não foi possível salvar o logotipo.'])->withInput();
        }

        try {
            $instituicao = new InstituicaoEnsino();
            $instituicao->nome = $dados['nome'];
            $instituicao->path = $path;
            $instituicao->save();
        } catch (\Throwable $erro) {
            Storage::disk('public')->delete($path);
            throw $erro;
        }

        return redirect()->route('gerenciar.instituicoes')
            ->with('mensagem', 'Instituição cadastrada com sucesso!');
    }

    public function atualizarInstituicaoEnsino(Request $request): RedirectResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer']]);
        $instituicao = InstituicaoEnsino::find($dados['id']);

        if ($instituicao === null) {
            return redirect()->route('gerenciar.instituicoes')
                ->withErrors(['id' => 'Instituição não encontrada!']);
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255',
                Rule::unique('instituicao_ensino', 'nome')->ignore($instituicao->id_instituicao_ensino, 'id_instituicao_ensino')],
            'path' => ['nullable', 'image', 'max:2048']
        ]);

        $pathAnterior = $instituicao->path;
        $novoPath = null;
        if ($request->hasFile('path')) {
            $novoPath = $request->file('path')->store('paths', 'public');
            if (!$novoPath) {
                return back()->withErrors(['path' => 'Não foi possível salvar o logotipo.'])->withInput();
            }
            $instituicao->path = $novoPath;
        }

        try {
            $instituicao->nome = $dados['nome'];
            $instituicao->save();
        } catch (\Throwable $erro) {
            if ($novoPath) Storage::disk('public')->delete($novoPath);
            throw $erro;
        }

        if ($novoPath && $pathAnterior && $pathAnterior !== $novoPath) {
            Storage::disk('public')->delete($pathAnterior);
        }

        return redirect()->route('gerenciar.instituicoes')
            ->with('mensagem', 'Instituição atualizada com sucesso!');
    }

    public function deletarInstituicaoEnsino(Request $request): JsonResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer']]);
        $instituicao = InstituicaoEnsino::find($dados['id']);

        if ($instituicao === null) {
            return response()->json(['sucesso' => false, 'mensagem' => 'Instituição não encontrada!'], 404);
        }

        if (DB::table('usuarios')->where('id_instituicao_ensino', $dados['id'])->exists()) {
            return response()->json(['sucesso' => false, 'mensagem' => 'A instituição possui usuários vinculados!'], 409);
        }

        $path = $instituicao->path;
        try {
            $instituicao->delete();
        } catch (QueryException $erro) {
            if (($erro->errorInfo[1] ?? null) === 1451) {
                return response()->json(['sucesso' => false, 'mensagem' => 'A instituição possui registros vinculados!'], 409);
            }
            throw $erro;
        }

        if ($path) Storage::disk('public')->delete($path);

        return response()->json(['sucesso' => true, 'mensagem' => 'Instituição excluída com sucesso!'], 200);
    }

    public function buscarInstituicaoEnsinoNome(Request $request): RedirectResponse
    {
        $dados = $request->validate(['nome' => ['required', 'string', 'max:255']]);
        $instituicoes = InstituicaoEnsino::where('nome', 'like', '%' . $dados['nome'] . '%')
            ->orderBy('nome')->get()->toArray();

        return redirect()->route('gerenciar.instituicoes')->with([
            'instituicoesBuscadas' => $instituicoes,
            'nomeBuscado' => $dados['nome'],
            'mensagem' => 'Pesquisa realizada com sucesso!'
        ]);
    }

    public function gerenciarInstituicaoEnsino(): View
    {
        return view('pagina_instituicoes_ensino', ['instituicoes' => $this->listarInstituicaoEnsino()]);
    }

    public function listarInstituicaoEnsino()
    {
        return InstituicaoEnsino::orderBy('nome')->paginate(5);
    }
}
