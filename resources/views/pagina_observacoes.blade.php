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
                <div class="alert alert-dismissible alert-info mt-3">
                    <i class="bi bi-exclamation-diamond-fill"> Se for professor, e leciona mais de uma disciplina para turma, selecione em qual disciplina é a</i>
                </div>
                <button type="submit" class="btn btn-success mt-3">Registrar</button>
            </fieldset>
        </form>
    </div>
    <div class="col-4">
        <ul class="list-group border rounded shadow-sm p-4 h-100">

            <legend class="text-center">Chamados aos Pais</legend>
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
        <legend>Observações Registradas</legend>

        <div class="btn-group" role="group">

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'usuario',
                'id_aluno' => $aluno->id_aluno
            ]) }}" class="btn btn-outline-primary {{ $tipoListagem === 'usuario' ? 'active' : '' }}">

                Minhas Observações

            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'professores',
                'id_aluno' => $aluno->id_aluno
            ]) }}" class="btn btn-outline-primary {{ $tipoListagem === 'professores' ? 'active' : '' }}">
                Outros Professores
            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'cae_capne',
                'id_aluno' => $aluno->id_aluno
            ]) }}" class="btn btn-outline-primary {{ $tipoListagem === 'cae_capne' ? 'active' : '' }}">
                CAE e CAPNE
            </a>

            <a href="{{ route('observacao.listar_tipo', [
                'tipoListagem' => 'coordenacao',
                'id_aluno' => $aluno->id_aluno
            ]) }}"class="btn btn-outline-primary {{ $tipoListagem === 'coordenacao' ? 'active' : '' }}">
                Coordenação
            </a>
        </div>
    </div>
    <div class="col-12 mt-3">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Data</th>
                    <th scope="col">Descrição</th>
                    <th scope="col">Autor</th>
                    <th scope="col">Disciplina</th>
                </tr>
            </thead>

            <tbody>

                @forelse($observacoes as $observacao)

                    <tr>
                        <th scope="row">
                            {{ $observacao->id_observacao }}
                        </th>

                        <td>{{ $observacao->data->format('d/m/Y') }}</td>

                        <td>{{ $observacao->descricao }}</td>

                        <td>{{ $observacao->usuario->nome . ' - ' . $observacao->usuario->email }}</td>

                        <td>{{ $observacao->disciplina?->nome ?? 'Não se aplica' }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            Não há observações registradas!
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>
      {{ $observacoes->links('pagination::bootstrap-5') }}
    </div>
  </div>
@stop


