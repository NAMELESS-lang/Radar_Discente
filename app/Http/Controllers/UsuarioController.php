<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Funcoes;
use App\Models\InstituicaoEnsino;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class UsuarioController extends Controller
{
    // Cadastra um novo usuário
    public function cadastrarUsuario(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:usuarios,email'],
            'senha' => ['required', 'string', 'min:8'],
            'id_instituicao_ensino' => ['required', 'integer', 'exists:instituicao_ensino,id_instituicao_ensino'],
            'funcoes' => ['required', 'array', 'min:1'],
            'funcoes.*' => ['required', 'integer', 'distinct', 'exists:funcoes,id_funcao']
        ]);

        DB::transaction(function () use ($dados) {
            $usuario = new Usuario();
            $usuario->nome = $dados['nome'];
            $usuario->email = $dados['email'];
            $usuario->senha = Hash::make($dados['senha']);
            $usuario->id_instituicao_ensino = $dados['id_instituicao_ensino'];
            $usuario->save();
            $usuario->funcoes()->sync($dados['funcoes']);
        });

        return redirect()->route('gerenciar.usuarios')
            ->with('mensagem', 'Usuário cadastrado com sucesso!');
    }

    // Atualiza um usuário por formulário tradicional
    public function atualizarUsuario(Request $request): RedirectResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer']]);
        $usuario = Usuario::find($dados['id']);

        if ($usuario === null) {
            return redirect()->route('gerenciar.usuarios')
                ->withErrors(['id' => 'Usuário não encontrado!']);
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('usuarios', 'email')->ignore($usuario->id_usuario, 'id_usuario')],
            'senha' => ['nullable', 'string', 'min:8'],
            'id_instituicao_ensino' => ['required', 'integer', 'exists:instituicao_ensino,id_instituicao_ensino'],
            'funcoes' => ['required', 'array', 'min:1'],
            'funcoes.*' => ['required', 'integer', 'distinct', 'exists:funcoes,id_funcao']
        ]);

        DB::transaction(function () use ($usuario, $dados) {
            $usuario->nome = $dados['nome'];
            $usuario->email = $dados['email'];
            if (!empty($dados['senha'])) {
                $usuario->senha = Hash::make($dados['senha']);
            }
            $usuario->id_instituicao_ensino = $dados['id_instituicao_ensino'];
            $usuario->save();
            $usuario->funcoes()->sync($dados['funcoes']);
        });

        return redirect()->route('gerenciar.usuarios')
            ->with('mensagem', 'Usuário atualizado com sucesso!');
    }

    // Exclui um usuário via AJAX
    public function deletarUsuario(Request $request): JsonResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer']]);
        $usuario = Usuario::find($dados['id']);

        if ($usuario === null) {
            return response()->json(['sucesso' => false, 'mensagem' => 'Usuário não encontrado!'], 404);
        }

        if ((int) $request->user()->id_usuario === (int) $usuario->id_usuario) {
            return response()->json(['sucesso' => false, 'mensagem' => 'Não é possível excluir o próprio usuário!'], 409);
        }

        if (
            $usuario->observacoes()->exists() ||
            $usuario->turmasComoConselheiro()->exists() ||
            $usuario->cursosCoordenados()->exists() ||
            DB::table('professor_disciplina_turma')->where('id_usuario', $dados['id'])->exists() ||
            DB::table('pre_conselhos')->where('id_usuario', $dados['id'])->exists() ||
            DB::table('conselhos')->where('id_usuario', $dados['id'])->exists() ||
            DB::table('fechamentos_semestrais')->where('id_usuario', $dados['id'])->exists() ||
            DB::table('convites')->where('escritor', $dados['id'])->exists()
        ) {
            return response()->json(['sucesso' => false, 'mensagem' => 'O usuário possui registros vinculados!'], 409);
        }

        try {
            DB::transaction(function () use ($usuario) {
                $usuario->funcoes()->detach();
                $usuario->delete();
            });
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) == 1451) {
                return response()->json(['sucesso' => false, 'mensagem' => 'O usuário possui registros vinculados!'], 409);
            }
            throw $e;
        }

        return response()->json(['sucesso' => true, 'mensagem' => 'Usuário excluído com sucesso!'], 200);
    }

    // Encaminha a pesquisa por nome ou e-mail
    public function buscarUsuario(Request $request): RedirectResponse
    {
        if ($request->filled('nome')) {
            return $this->buscarNome($request);
        }
        if ($request->filled('email')) {
            return $this->buscarEmail($request);
        }
        return redirect()->route('gerenciar.usuarios');
    }

    public function buscarNome(Request $request): RedirectResponse
    {
        $dados = $request->validate(['nome' => ['required', 'string', 'max:255']]);
        $usuarios = Usuario::with('funcoes:id_funcao')
            ->select('id_usuario', 'nome', 'email', 'id_instituicao_ensino')
            ->where('nome', 'like', '%' . $dados['nome'] . '%')
            ->orderBy('nome')->get()->toArray();

        return redirect()->route('gerenciar.usuarios')
            ->with(['usuariosBuscados' => $usuarios, 'mensagem' => 'Pesquisa realizada com sucesso!']);
    }

    public function buscarEmail(Request $request): RedirectResponse
    {
        $dados = $request->validate(['email' => ['required', 'string', 'max:255']]);
        $usuarios = Usuario::with('funcoes:id_funcao')
            ->select('id_usuario', 'nome', 'email', 'id_instituicao_ensino')
            ->where('email', 'like', '%' . $dados['email'] . '%')
            ->orderBy('nome')->get()->toArray();

        return redirect()->route('gerenciar.usuarios')
            ->with(['usuariosBuscados' => $usuarios, 'mensagem' => 'Pesquisa realizada com sucesso!']);
    }

    public function gerenciarUsuario(): View
    {
        return view('pagina_usuarios', [
            'usuarios' => $this->listarUsuarios(),
            'funcoes' => Funcoes::orderBy('nome')->get(),
            'instituicoes' => InstituicaoEnsino::orderBy('nome')->get()
        ]);
    }

    public function listarUsuarios()
    {
        return Usuario::with(['funcoes', 'instituicaoEnsino'])
            ->orderBy('nome')->paginate(5);
    }
}
