@extends('base')

@section('tituloPagina')
    Gerenciar Funções
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}">Início</a>
@stop

@section('conteudoPrincipal')
<div class="row d-flex">
    <div class="col-6">
        <form>
            <fieldset>
                <div>
                    <label for="exampleInputEmail1" class="form-label mt-4">Nome da Função</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Digite o nome da função">
                </div>
                <div class="form-check form-switch mt-3">
                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
                    <label class="form-check-label" for="flexSwitchCheckDefault">Administrador</label>
                </div>
                <div>
                    <button type="button" class="btn btn-success">Cadastrar</button>
                    <button type="button" class="btn btn-primary">Limpar</button>
                </div>
            </fieldset>
        </form>
    </div>
    <div class="col-6">
            <form>
                <fieldset>
                    <div>
                        <label for="exampleInputEmail1" class="form-label mt-4">Nome da Função</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Digite o nome da função">
                    </div>
                    <div>
                        <button type="button" class="btn btn-success"> <i class="bi bi-search"></i> Buscar</button>
                        <button type="button" class="btn btn-primary">Limpar</button>
                    </div>
                </fieldset>
            </form>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <table class="table table-hover">
            <thead>
                <tr>
                <th scope="col">Type</th>
                <th scope="col">Column heading</th>
                <th scope="col">Column heading</th>
                <th scope="col">Column heading</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                <th scope="row">Default</th>
                <td>Column content</td>
                <td>Column content</td>
                <td>Column content</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <table class="table table-hover">
            <thead>
                <tr>
                <th scope="col">#</th>
                <th scope="col">Nome</th>
                <th scope="col">Administrador</th>
                <th scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
        @foreach($funcoes->items() as $funcao)
        <form id="formEdicaoExclusao">
                    <tr>
                    <th scope="row">{{$funcao->id}}</th>
                    <td>{{$funcao->nome}}</td>
                    <td>{{$funcao->administrador}}</td>
                    <td>
                        <button class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i>
                        
                        </button>
                        <button class="btn btn-danger">
                        <i class="bi bi-trash"></i>
                        
                        </button>
                    </td>
                    </tr>
                </tbody>
            </form>
            @endforeach
        </table>
        {{ $funcoes->links() }}
    </div>
</div>
@stop