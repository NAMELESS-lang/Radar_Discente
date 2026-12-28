@extends('base')

@section('tituloPagina')
    Editar turma
@stop

@section('botaoVoltar')
    <a class="nav-link" href="{{ route('gerenciar.turmas') }}"><i class="bi bi-arrow-left-square"></i> Página Anterior </a>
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

    <!-- Atualização -->
    <div class="col-6 col-md-6">

        <form id="formCadastro" action="{{ route('turma.atualizar') }}" method="POST">
            @csrf
            @method('PUT')

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Editar Turma</legend>

                <input type="hidden"
                                class="form-control form-control-sm"
                                name="id"
                                value="{{ $turma->id_turma }}">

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

                <div>
                    <label for="instituicaoCadastro" class="form-label mt-2">Instituição</label>

                    <select class="form-select" name="id_instituicao_ensino" id="instituicaoCadastro" required>
                       @forelse($instituicoes as $instituicao)

                        <option value="{{ $instituicao->id_instituicao_ensino }}"
                            @selected($turma->id_instituicao_ensino == $instituicao->id_instituicao_ensino)>

                            {{ $instituicao->nome }}

                        </option>

                        @empty
                            <option value="" disabled selected>
                                Não há instituições cadastradas
                            </option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="cursoCadastro" class="form-label mt-2">Curso</label>

                    <select class="form-select" name="id_curso" id="cursoCadastro" required>
                       @forelse($cursos as $curso)

                            <option value="{{ $curso->id_curso }}"
                                @selected($turma->id_curso == $curso->id_curso)>

                                {{ $curso->nome }}

                            </option>

                        @empty
                            <option value="" disabled selected>
                                Não há cursos cadastrados
                            </option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="conselheiroCadastro" class="form-label mt-2">Conselheiro</label>

                    <select class="form-select" name="id_conselheiro" id="conselheiroCadastro" required>
                        @forelse($conselheiros as $conselheiro)

                        <option value="{{ $conselheiro->id_usuario }}"
                            @selected($turma->id_conselheiro == $conselheiro->id_usuario)>

                            {{ $conselheiro->nome }}

                        </option>

                        @empty
                            <option value="" disabled selected>
                                Não há conselheiros cadastrados
                            </option>
                        @endforelse
                    </select>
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
    </div>
        
    <!-- Criar vínculo de professor leciona disciplina -->
    <div class="col-6 col-md-6">
        <form action="{{route('turma.vincular')}}" method="POST">
            <fieldset class="border rounded shadow-sm p-4 h-100">
                <legend class="mt-4">Víncular Disciplinas</legend>

                <input type="hidden"
                                class="form-control form-control-sm"
                                name="id_turma"
                                value="{{ $turma->id_turma }}">

                <div>
                        <label for="cursoCadastro" class="form-label mt-2">Professor</label>

                        <select class="form-select" name="id_professor" id="professorVinculo" required>
                        @forelse ($professores as $professor)
                                <option  value="{{$professor->id_usuario}}">{{$professor->nome}} - {{$professor->id_usuario}} </option>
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
                <div class="alert alert-dismissible alert-info mt-3">
                    <i class="bi bi-exclamation-diamond-fill"> A função "Vincular Disciplinas" representa qual professor leciona determinada disciplina para a turma.</i>
                </div>
            </fieldset>
        </form>
    </div>
</div>

<div class="row g-4">
    <!-- Vínculos de professores e disciplinas -->
    <div class="col-12">
            <div class="row mt-4" id="divBusca">
                <div class="col-12 border rounded shadow-sm p-4 h-100">
                    <h4>Vínculos</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Professor</th>
                                    <th scope="col">Disciplina</th>
                                    <th scope="col">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tbody>
                                @forelse($professoresDisciplinas as $professorDisciplina)

                                    <tr data-id="{{ $professorDisciplina->id_professor_disciplina_turma }}">

                                        <th scope="row">
                                            {{ $professorDisciplina->id_professor_disciplina_turma }}
                                        </th>

                                        <td>
                                            {{ $professorDisciplina->usuario->nome }}
                                        </td>

                                        <td>
                                            {{ $professorDisciplina->disciplina->nome }}
                                        </td>

                                        <td class="text-nowrap">

                                            <button type="button"
                                                    class="btn btn-danger btn-sm botaoExcluir"
                                                    data-id="{{ $professorDisciplina->id_professor_disciplina_turma }}">

                                                <i class="bi bi-trash"></i> Excluir

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center">
                                            Turma não possui nenhum vínculo!
                                        </td>
                                    </tr>

                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $professoresDisciplinas->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
</div>
@stop

@section('scripts')

$(document).ready(function() {

     // Exibir mensagens

    function exibirMensagem(mensagem, tipo) {

        var rowMensagem = $('#rowMensagem');

        rowMensagem.removeClass('d-none');

        rowMensagem.html(`
            <div class="col-12 d-flex justify-content-center mt-3">

                <div class="alert alert-dismissible alert-${tipo}
                            col-12 col-md-10 col-lg-8">

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Fechar">
                    </button>

                    <p id="mensagem" class="mb-0"></p>

                </div>

            </div>
        `);

        $('#mensagem').text(mensagem);

    }

    $(document).on('click', '.botaoExcluir', function(){
        var idProfessorDisciplina = $(this).data('id');
        if (!confirm('Deseja realmente excluir este usuário?')) {
            return;
        }

        $.ajax({

            url: "{{ route('turma.excluir_vinculo') }}",

            method: 'DELETE',

            data: {
                id: idProfessorDisciplina,
                _token: "{{ csrf_token() }}"
            },

            dataType: 'json'

        })

        .done(function(resposta) {

            exibirMensagem(
                resposta.mensagem,
                'success'
            );

            // Remove o registro das duas tabelas

            $('tr[data-id]').filter(function() {

                return String($(this).data('id')) === String(idProfessorDisciplina);

            }).remove();

        }).fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir usuário!',
                'danger'
            );

        });
    });
})
@stop

