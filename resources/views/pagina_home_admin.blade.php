@extends('base')

@section('tituloPagina')
   Home Administrador
@stop

@section('turmas')
    @forelse($turmas as $turma)
        <div class="accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                    {{$turma->nome}} - {{$turma->numero}}
                </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample" style="">
                <div class="accordion-body">
                        @forelse($turma->alunos as $aluno)
                            <a href="{{route('gerenciar.painel_observacao', ['id'=> $aluno->id_aluno])}}" class="sidebar-link active text-decoration-none p-3">
                                <p class="hide-on-collapse text-primary">{{$aluno->nome}}</p>
                            </a>
                        @empty
                            <p>Não há alunos para listar</p>
                        @endforelse
                </div>
                </div>
            </div>
        </div>
    @empty
        <p>Não há turmas para listar</p>
    @endforelse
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
                        <a class="dropdown-item text-success" href="{{ route('gerenciar.usuarios') }}">Usuários</a>
                        <a class="dropdown-item text-success" href="{{ route('gerenciar.funcoes') }}">Funções</a>
                        <a class="dropdown-item text-success" href="{{ route('gerenciar.alunos') }}">Alunos</a>
                        <a class="dropdown-item text-success" href="{{ route('gerenciar.turmas') }}">Turmas</a>
                        <a class="dropdown-item text-success" href="{{ route('gerenciar.cursos') }}">Cursos</a>
                        <a class="dropdown-item text-success" href="{{ route('gerenciar.disciplinas') }}">Disciplinas</a>
                        <a class="dropdown-item text-success" href="{{ route('gerenciar.instituicoes') }}">Instituição de Ensino</a>
                    @endif
                </div>
            </div>
            </div>
        <a type="button" href="{{route('gerenciar.painel_observacao',['id_aluno' => 1])}}" class="btn btn-dark btn-lg"><i class="bi bi-envelope-paper"></i> Observações</a>
        <a type="button" class="btn btn-warning btn-lg"><i class="bi bi-person-exclamation"></i> Chamados</a>
        <a type="button" class="btn btn-success btn-lg"><i class="bi bi-envelope-paper"></i> Convites</a>
        <a type="button" class="btn btn-dark btn-lg"><i class="bi bi-envelope-paper"></i> Pré-Conselhos</a>
        <a type="button" class="btn btn-info btn-lg"><i class="bi bi-people"></i> Conselhos</a>
    </div>
</div>
<div class="row mt-4">
    
</div>
@stop