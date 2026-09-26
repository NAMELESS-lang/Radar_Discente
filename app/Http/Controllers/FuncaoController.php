<?php

namespace App\Http\Controllers;

use App\Models\Funcoes;
use Illuminate\Http\Request;

class FuncaoController extends Controller
{
    public function cadastrarFuncao(Request $request): String{
        $dados_validados = $request->validate([
            'nome' => ['required','string'],
        ]);

        // Obtém o valor do checkbox do formulário (que possui valor 0 ou 1) e transforma em boolean
        $dados_validados['administrador'] = $request->boolean('administrador');
        $funcao = new Funcoes;
        $funcao->nome = $dados_validados['nome'];
        $funcao->administrador = $dados_validados['administrador'];
        $funcao->save();
        return "Função cadastrada com sucesso!";
    }

    public function atualizarFuncao(Request $request){
    }

    public function deletarFuncao(Request $request): String {
        $id_validado = $request->validate(['id' => ['int']]);
        $funcao = Funcoes::find($id_validado);
        $funcao->delete();
        return "Função deletada com sucesso!";
    }

    public function buscarFuncaoId(int $id){
    }

    public function buscarFuncaoNome(string $nome){
    }
}
