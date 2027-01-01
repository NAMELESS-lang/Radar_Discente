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
        <figure class="border rounded shadow-sm p-4 h-100">
        <blockquote class="blockquote">
            <p class="mb-0">{{$aluno->nome}}</p>
        </blockquote>
        <blockquote class="blockquote">
            <p class="mb-0">{{$aluno->matricula}}</p>
        </blockquote>
        </figure>
    </div>
    <div class="col-4">
        <form action="{{route('observacao.cadastrar')}}" method="POST">
            @csrf
            <fieldset class="border rounded shadow-sm p-4 h-100">
                <legend class="text-center">Observação</legend>
                <input hidden type="text" name="id_aluno" value="{{$aluno->id_aluno}}">
                <div class="col-sm-10">
                    <textarea id="descricao" name="descricao" rows="5" cols="40" placeholder="Digite aqui a observação"></textarea>
                </div>
                <div>
                    <label for="disciplina" class="form-label mt-4">
                        Disciplina
                    </label>

                    <select class="form-select" id="disciplina" name="id_disciplina">

                        @forelse($professorDisciplinaTurmas as $professorDisciplinaTurma)

                            <option value="{{ $professorDisciplinaTurma->disciplina->id_disciplina }}">
                                {{ $professorDisciplinaTurma->disciplina->nome }}
                            </option>

                        @empty

                            <option value="" disabled selected>
                                Nenhuma disciplina vinculada
                            </option>

                        @endforelse

                    </select>
                </div>
                <button type="submit" class="btn btn-success mt-3">Registrar</button>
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
                'id_aluno' => $aluno->id_aluno
            ]) }}" class="btn btn-outline-primary">
                Minhas Observações
            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'professores',
                'id_aluno' => $aluno->id_aluno
            ]) }}" class="btn btn-outline-primary">
                Professores
            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'cae_capne',
                'id_aluno' => $aluno->id_aluno
            ]) }}" class="btn btn-outline-primary">
                CAE e CAPNE
            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'coordenacao',
                'id_aluno' => $aluno->id_aluno
            ]) }}" class="btn btn-outline-primary">
                Coordenação
            </a>
        </div>
    </div>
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
                <tr class="table-active">
                <th scope="row">Active</th>
                <td>Column content</td>
                <td>Column content</td>
                <td>Column content</td>
                </tr>
            </tbody>
    </div>
  </div>
@stop


