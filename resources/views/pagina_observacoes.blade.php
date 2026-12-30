@extends('base')

@section('tituloPagina')
    Gerenciar Alunos
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-houses"></i> Início</a>
@stop

@section('conteudoPrincipal')
  <div class="row">
    <div class="col-4">
    </div>
    <div class="col-4">
        <form action="{{route('observacao.cadastrar')}}" method="POST">
            <fieldset class="border rounded shadow-sm p-4 h-100">
                <label for="staticEmail" class="col-sm-2 col-form-label">Observação</label>
                <input type="text" name='id_aluno' value='1'>
                <div class="col-sm-10">
                    <textarea id="descricao" name="descricao" rows="5" cols="40" placeholder="Digite aqui a observação"></textarea>
                </div>
                <div>
                <label for="exampleSelect1" class="form-label mt-4">Disciplina</label>
                <select class="form-select" id="exampleSelect1">
                    <option>1</option>
                    <option>2</option>
                    <option>3</option>
                    <option>4</option>
                    <option>5</option>
                </select>
                </div>
                <button type="button" class="btn btn-success">Registrar</button>
            </fieldset>
        </form>
    </div>
    <div class="col-4">
        <ul class="list-group border rounded shadow-sm p-4 h-100">

            <legend class="text-center">Chamados</legend>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Cras justo odio
                <span class="badge bg-primary rounded-pill">14</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Dapibus ac facilisis in
                <span class="badge bg-primary rounded-pill">2</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Morbi leo risus
                <span class="badge bg-primary rounded-pill">1</span>
            </li>
        </ul>
    </div>
  </div>
  <!-- Tabs -->
  <div class="row mt-5">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <legend>Autor da Observação</legend>

        <div class="btn-group" role="group">

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'usuario',
                'id_aluno' => 1
            ]) }}" class="btn btn-outline-primary">
                Minhas Observações
            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'professores',
                'id_aluno' => 1
            ]) }}" class="btn btn-outline-primary">
                Professores
            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'cae_capne',
                'id_aluno' => 1
            ]) }}" class="btn btn-outline-primary">
                CAE e CAPNE
            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'coordenacao',
                'id_aluno' => 1
            ]) }}" class="btn btn-outline-primary">
                Coordenação
            </a>
        </div>
    </div>
  </div>
@stop


