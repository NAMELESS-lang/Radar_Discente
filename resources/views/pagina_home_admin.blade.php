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
        <a type="button" href="{{route('gerenciar.painel_observacao',['id_aluno' => 4])}}" class="btn btn-dark btn-lg"><i class="bi bi-envelope-paper"></i> Observações</a>
        <a type="button" class="btn btn-warning btn-lg"><i class="bi bi-person-exclamation"></i> Chamados</a>
        <a type="button" class="btn btn-success btn-lg"><i class="bi bi-envelope-paper"></i> Convites</a>
        <a type="button" class="btn btn-dark btn-lg"><i class="bi bi-envelope-paper"></i> Pré-Conselhos</a>
        <a type="button" class="btn btn-info btn-lg"><i class="bi bi-people"></i> Conselhos</a>
    </div>
</div>
<div class="row mt-4">
    <h3>Turmas</h3>
    <div class="accordion" id="accordionExample">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                    Administração - ADM 11
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample" style="">
            <div class="accordion-body">
               <table class="table table-hover">
                <thead>
                    <tr>
                    <th scope="col">Total de Alunos</th>
                    <th scope="col">Observações</th>
                    <th scope="col">Chamados Ativos</th>
                    <th scope="col">Ações</th>
                    </tr>
                </thead> 
                    <tbody>
                        <tr>
                            <th scope="row">50</th>
                            <td>30</td>
                            <td>4</td>
                            <td>
                                <button class="btn btn-primary">Ver turma</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
</div>
@stop