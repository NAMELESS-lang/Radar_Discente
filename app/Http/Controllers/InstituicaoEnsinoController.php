<?php

namespace App\Http\Controllers;

use App\Models\InstituicaoEnsino;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstituicaoEnsinoController extends Controller
{
    public function cadastrarInstituicaoEnsino(Request $request){
        $dados = Validator::make($request->all(),[
            'nome' => ['required','string'],
            'logo' => ['image', 'mimes:jpg,jpeg,png']
        ]);

        if($dados->fails()){
            return 'Dados Inválidos!';
        }

        $dados_validados = $dados->validated();
        $instituicao_ensino = new InstituicaoEnsino;

        $caminho = $request->file('logo')->store('logos', 'private');

        $instituicao_ensino->nome = $dados_validados['nome'];
        $instituicao_ensino->logo = $caminho;
        $instituicao_ensino->save();
        return "Instituição de Ensino cadastrada com sucesso!";
    }

    public function editarInstituicaoEnsino(){

    }

    public function atualizarInstituicaoEnsino(){

    }
    
    public function deletarInstituicaoEnsino(){

    }

    public function buscarInstituicaoEnsinoporNome(){

    }

    public function listarInstituicaoEnsino(){

    }
}
