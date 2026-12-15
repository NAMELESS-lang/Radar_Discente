<?php

namespace App\Http\Controllers;

use App\Models\Funcoes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class FuncaoController extends Controller
{
    public function cadastrarFuncao(Request $request): String{
        $dados_validados = $request->validate([
            'nome' => ['required','string'],
            'administrador' => ['int', 'min:0','max:1']
        ]);

        // Obtém o valor do checkbox do formulário (que possui valor 0 ou 1) e transforma em boolean
        $dados_validados['administrador'] = $request->boolean('administrador');


        // Verifica a se a função já está cadastrada
        if($this->buscarFuncaoNome($dados_validados['nome']) != null){
            return 'Função '.$dados_validados['nome'].' Já cadastrada!';
        }

        $funcao = new Funcoes;
        $funcao->nome = $dados_validados['nome'];
        $funcao->administrador = $dados_validados['administrador'];
        $funcao->save();
        return "Função cadastrada com sucesso!";
    }
    
    public function editarFuncao(Request $request): View{
        $dados_validados = $request->validate([
            'id_funcao' => ['int'],
        ]);
        $funcao = Funcoes::find($dados_validados['id_funcao']);
        return view('funcao.editar',['funcao'=>$funcao]);
    }

    public function atualizarFuncao(Request $request): String{
        $dados_validados = $request->validate([
            'id_funcao' => ['int'],
            'nome' => ['required','string'],
            'administrador' => ['int', 'min:0','max:1']
        ]);

        // Obtém o valor do checkbox do formulário (que possui valor 0 ou 1) e transforma em boolean
        $dados_validados['administrador'] = $request->boolean('administrador');
        $funcao = Funcoes::find($dados_validados['id_funcao']);

        // Se não encontrar a função notifica o usuário
        if($funcao == null){
            return "Função" . $dados_validados['nome'] . "não encontrada!";
        }

        $funcao->nome = $dados_validados['nome'];
        $funcao->administrador = $dados_validados['administrador'];
        $funcao->save();
        return "Função atualizada com sucesso!";
    }

    public function deletarFuncao(Request $request): String {
        $id_validado = $request->validate(['id_funcao' => ['int']]);
        $funcao = Funcoes::find($id_validado);
        $funcao->delete();
        return "Função deletada com sucesso!";
    }


    public function buscarFuncaoNome(Request $request): Funcoes{
        $nome_validado = $request->validate(['nome'=>'required','string']);
        return Funcoes::where('nome',$nome_validado)->get()->first();
    }

    public function listarFuncoes(){
        return Funcoes::all();
    }
}
