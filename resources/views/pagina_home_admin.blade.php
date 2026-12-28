@extends('base')

@section('tituloPagina')
   Home Administrador
@stop

@section('conteudoPrincipal')
    <div class="row justify-content-center">
            <!-- Logo -->
            <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                <img class="rounded mx-auto d-block w-25"  src="{{ asset('img/logo_sem_texto.png') }}" alt="Logo do sistema radar discente"/>
                <h2 class="text-center">Radar Discente</h2>
            </div>
    </div>
<div class="row mt-4">
    <div class="col-12 d-flex justify-content-around border rounded shadow-sm p-4 h-100">
        <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
            <button type="button" class="btn btn-primary btn-lg"><i class="bi bi-gear-wide-connected"></i> Gerenciar</button>
            <div class="btn-group" role="group">
                <button id="btnGroupDrop1" type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                    @if(Auth::user()->eAdministrador())
                        <a class="dropdown-item" href="{{ route('gerenciar.usuarios') }}">Usuários</a>
                        <a class="dropdown-item" href="{{ route('gerenciar.funcoes') }}">Funções</a>
                        <a class="dropdown-item" href="{{ route('gerenciar.alunos') }}">Alunos</a>
                        <a class="dropdown-item" href="{{ route('gerenciar.turmas') }}">Turmas</a>
                        <a class="dropdown-item" href="{{ route('gerenciar.cursos') }}">Cursos</a>
                        <a class="dropdown-item" href="{{ route('gerenciar.disciplinas') }}">Disciplinas</a>
                        <a class="dropdown-item" href="{{ route('gerenciar.instituicoes') }}">Instituição de Ensino</a>
                    @endif
                </div>
            </div>
            </div>
        <a type="button" class="btn btn-dark btn-lg"><i class="bi bi-envelope-paper"></i> Observações</a>
        <a type="button" class="btn btn-warning btn-lg"><i class="bi bi-person-exclamation"></i> Chamados</a>
        <a type="button" class="btn btn-success btn-lg"><i class="bi bi-envelope-paper"></i> Convites</a>
        <a type="button" class="btn btn-dark btn-lg"><i class="bi bi-envelope-paper"></i> Pré-Conselhos</a>
        <a type="button" class="btn btn-info btn-lg"><i class="bi bi-people"></i> Conselhos</a>
    </div>
</div>
<div class="row mt-4">
    <h3>Turmas</h3>
    <table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Column heading</th>
      <th scope="col">Column heading</th>
      <th scope="col">Column heading</th>
      <th scope="col">Ações</th>
    </tr>
  </thead>
  <tbody>
      @forelse($turmas as $turma)
        <tr>
            <th scope="row">{{$turma->curso->nome}} - {{$turma->nome}} - {{$turma->numero}}</th>
            <td>Column content</td>
            <td>Column content</td>
            <td>Column content</td>
            <td><button type="button" class="btn btn-success"><i class="bi bi-person-fill-down"></i> Ver Alunos</button></td>
        </tr>
        @empty

        <tr>
            <td colspan="5" class="text-center">
                Nenhuma turma encontrada!
            </td>
        </tr>
    @endforelse
  </tbody>
</table>
</div>
@stop