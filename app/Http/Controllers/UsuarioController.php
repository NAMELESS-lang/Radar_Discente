<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    // Cadastra um novo usuário
    public function cadastrarUsuario(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:usuarios,email'
            ],

            'senha' => ['required', 'string', 'min:8'],

            'id_instituicao_ensino' => [
                'required',
                'integer',
                'exists:instituicao_ensino,id_instituicao_ensino'
            ],

            'funcoes' => ['required', 'array', 'min:1'],

            'funcoes.*' => [
                'required',
                'integer',
                'distinct',
                'exists:funcoes,id_funcao'
            ]
        ]);

        $usuario = DB::transaction(function () use ($dados) {

            $usuario = new Usuario();

            $usuario->nome = $dados['nome'];
            $usuario->email = $dados['email'];
            $usuario->senha = $dados['senha'];

            $usuario->id_instituicao_ensino =
                $dados['id_instituicao_ensino'];

            $usuario->save();

            // Vincula as funções selecionadas ao usuário
            $usuario->funcoes()->sync($dados['funcoes']);

            return $usuario;
        });

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Usuário cadastrado com sucesso!',
            'dados' => $usuario->load([
                'funcoes',
                'instituicaoEnsino'
            ])
        ], 201);
    }


    // Busca os dados do usuário para edição
    public function editarUsuario(int $id): JsonResponse
    {
        $usuario = Usuario::with([
            'funcoes',
            'instituicaoEnsino'
        ])->find($id);

        if ($usuario === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $usuario
        ], 200);
    }


    // Atualiza os dados de um usuário
    public function atualizarUsuario(
        Request $request,
    ): JsonResponse
    {
        $usuario = Usuario::find($request->id);

        if ($usuario === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário não encontrado!'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('usuarios', 'email')
                    ->ignore($usuario->id_usuario, 'id_usuario')
            ],

            'senha' => ['nullable', 'string', 'min:8'],

            'id_instituicao_ensino' => [
                'required',
                'integer',
                'exists:instituicao_ensino,id_instituicao_ensino'
            ],

            'funcoes' => ['required', 'array', 'min:1'],

            'funcoes.*' => [
                'required',
                'integer',
                'distinct',
                'exists:funcoes,id_funcao'
            ]
        ]);

        DB::transaction(function () use ($usuario, $dados) {

            $usuario->nome = $dados['nome'];
            $usuario->email = $dados['email'];

            $usuario->id_instituicao_ensino =
                $dados['id_instituicao_ensino'];

            // Atualiza a senha somente se uma nova for informada
            if (!empty($dados['senha'])) {

                $usuario->senha = $dados['senha'];
            }

            $usuario->save();

            // Atualiza as funções vinculadas ao usuário
            $usuario->funcoes()->sync($dados['funcoes']);
        });

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Usuário atualizado com sucesso!',
            'dados' => $usuario->load([
                'funcoes',
                'instituicaoEnsino'
            ])
        ], 200);
    }


    // Exclui um usuário
    public function deletarUsuario(Request $request): JsonResponse
    {
         $dados = $request->validate([
            'id'=>[
                'integer',
                'required'
            ]
         ]);
        $usuario = Usuario::find($dados['id']);

        if ($usuario === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário não encontrado!'
            ], 404);
        }

        // // Verifica se o usuário possui registros vinculados
        // if (
        //     $usuario->observacoes()->exists() ||
        //     $usuario->turmasComoConselheiro()->exists() ||
        //     $usuario->cursosCoordenados()->exists() ||

        //     DB::table('professor_disciplina_turma')
        //         ->where('id_usuario', $dados['id'])->exists() ||

        //     DB::table('pre_conselhos')
        //         ->where('id_usuario', $dados['id'])->exists() ||

        //     DB::table('conselhos')
        //         ->where('id_usuario', $dados['id'])->exists() ||

        //     DB::table('fechamentos_semestrais')
        //         ->where('id_usuario', $dados['id'])->exists() ||

        //     DB::table('convites')
        //         ->where('escritor', $dados['id'])->exists()
        // ) {
        //     return response()->json([
        //         'sucesso' => false,
        //         'mensagem' => 'O usuário possui registros vinculados!'
        //     ], 409);
        // }

        DB::transaction(function () use ($usuario) {

            // Remove os vínculos da tabela intermediária
            $usuario->funcoes()->detach();

            // Exclui o usuário
            $usuario->delete();
        });

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Usuário excluído com sucesso!'
        ], 200);
    }


    // Busca um usuário pelo ID
    public function buscarId(int $id): JsonResponse
    {
        $usuario = Usuario::with([
            'funcoes',
            'instituicaoEnsino'
        ])->find($id);

        if ($usuario === null) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário não encontrado!'
            ], 404);
        }

        return response()->json([
            'sucesso' => true,
            'dados' => $usuario
        ], 200);
    }


    // Pesquisa usuários pelo nome
    public function buscarNome(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        $usuarios = Usuario::with([
            'funcoes',
            'instituicaoEnsino'
        ])
        ->where('nome', 'like', '%' . $dados['nome'] . '%')
        ->orderBy('nome')
        ->paginate(10)
        ->withQueryString();

        return response()->json([
            'sucesso' => true,
            'dados' => $usuarios
        ], 200);
    }


    // Pesquisa usuários pelo e-mail
    public function buscarEmail(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'email' => ['required', 'string', 'max:255']
        ]);

        $usuarios = Usuario::with([
            'funcoes',
            'instituicaoEnsino'
        ])
        ->where('email', 'like', '%' . $dados['email'] . '%')
        ->orderBy('nome')
        ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $usuarios
        ], 200);
    }


    // Lista os usuários de maneira paginada
    public function listarUsuarios(): JsonResponse
    {
        $usuarios = Usuario::with([
            'funcoes',
            'instituicaoEnsino'
        ])
        ->orderBy('nome')
        ->paginate(10);

        return response()->json([
            'sucesso' => true,
            'dados' => $usuarios
        ], 200);
    }
}