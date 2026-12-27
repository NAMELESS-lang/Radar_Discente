@extends('base')

@section('tituloPagina')
    Editar turma
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-houses"></i> Início</a>
@stop

@section('divMensagem')
    @if(session('mensagem'))
        <div class="col-12 d-flex justify-content-center mt-3">
            <div class="alert alert-dismissible alert-success col-12 col-md-10 col-lg-8">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                <p id="mensagem" class="mb-0">{{ session('mensagem') }}</p>
            </div>
        </div>
    @endif
@stop


@section('conteudoPrincipal')
<!-- Formulários -->
<div class="row g-4">

    <!-- Cadastro -->
    <div class="col-12 col-md-6">

        <form id="formCadastro" action="{{ route('turma.atualizar') }}" method="PUT">
            @csrf

            <fieldset>

                <legend class="mt-4">Editar Turma</legend>

                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Nome da Turma
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nome"
                           value="{{$turma->nome}}"
                           required>
                </div>
                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Número da turma
                    </label>

                    <input type="number"
                           class="form-control"
                           name="numero"
                           id="numero"
                           value="{{$turma->numero}}"
                           required>

                </div>

                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="submit"
                            id="botaoCadastro"
                            class="btn btn-success">

                        <i class="bi bi-plus-lg"></i>
                        Atualizar

                    </button>
                </div>

            </fieldset>

        </form>
        
        <!-- Criar vínculo de professor leciona disciplina -->
    <div class="col-12 col-md-6">
        <form action="{{route('turma.vincular')}}" method="POST">
            <fieldset>
                <div>
                        <label for="cursoCadastro" class="form-label mt-2">Professor</label>

                        <select class="form-select" name="id_professor" id="professorVinculo" required>
                        @forelse ($professores as $professor)
                                <option  value="{{$professor->id_usuario}}">{{$professor->nome}}</option>
                            @empty
                                <option value="" disabled selected>Não há professores cadastrados</option>
                            @endforelse
                        </select>
                </div>
                <div>
                        <label for="cursoCadastro" class="form-label mt-2">Disciplina</label>

                        <select class="form-select" name="id_disciplina" id="disciplinaVinculo" required>
                        @forelse ($disciplinas as $disciplina)
                                <option  value="{{$disciplina->id_disciplina}}">{{$disciplina->nome}}</option>
                            @empty
                                <option value="" disabled selected>Não há disciplinas cadastrados</option>
                            @endforelse
                        </select>
                </div>
                <div class="d-grid d-sm-flex gap-2 mt-3">

                        <button type="submit"
                                id="botaoCadastrarProfessorDisciplina"
                                class="btn btn-success">

                            <i class="bi bi-plus-lg"></i>
                            Vincular

                        </button>

                </div>
            </fieldset>
        </form>
    </div>
</div>
@stop
