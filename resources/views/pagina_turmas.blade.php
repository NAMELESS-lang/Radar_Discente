@extends('base')

@section('tituloPagina')
    Gerenciar turmas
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

        <form id="formCadastro" action="{{ route('turma.cadastrar') }}" method="POST">
            @csrf

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Cadastrar Turma</legend>

                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Nome da Turma
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nome"
                           placeholder="Digite o nome da turma"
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
                           placeholder="Número da turma"
                           required>

                </div>

                <div>
                    <label for="instituicaoCadastro" class="form-label mt-2">Instituição</label>

                    <select class="form-select" name="id_instituicao_ensino" id="instituicaoCadastro" required>
                       @forelse ($instituicoes as $instituicao)
                            <option  value="{{$instituicao->id_instituicao_ensino}}">{{$instituicao->nome}}</option>
                        @empty
                            <option value="" disabled selected>Não há instituições cadastradas</option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="cursoCadastro" class="form-label mt-2">Curso</label>

                    <select class="form-select" name="id_curso" id="cursoCadastro" required>
                       @forelse ($cursos as $curso)
                            <option  value="{{$curso->id_curso}}">{{$curso->nome}}</option>
                        @empty
                            <option value="" disabled selected>Não há cursos cadastrados</option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="conselheiroCadastro" class="form-label mt-2">Conselheiro</label>

                    <select class="form-select" name="id_conselheiro" id="conselheiroCadastro" required>
                       @forelse ($conselheiros as $conselheiro)
                            <option  value="{{$conselheiro->id_usuario}}">{{$conselheiro->nome}}</option>
                        @empty
                            <option value="" disabled selected>Não há usuário cadastradas com condição de conselheiro</option>
                        @endforelse
                    </select>
                </div>


                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="submit"
                            id="botaoCadastro"
                            class="btn btn-success">

                        <i class="bi bi-plus-lg"></i>
                        Cadastrar

                    </button>

                    <button type="reset" class="btn btn-primary">
                        Limpar
                    </button>

                </div>

            </fieldset>

        </form>

    </div>

    <!-- Pesquisa -->
    <div class="col-12 col-md-6">

        <form id="formBusca" action="{{ route('turma.buscar') }}" method="GET">

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Buscar Turma</legend>

                <div>
                    <label for="nomeBuscar" class="form-label mt-2">
                        Nome da Turma
                    </label>

                    <input type="text"
                           class="form-control"
                           id="nomeBuscar"
                           name="nome"
                           value="{{ old('nome', session('nomeBuscado')) }}"
                           placeholder="Digite o nome da turma">
                </div>

                <div>
                    <label for="nomeBuscar" class="form-label mt-2">
                        Número da Turma
                    </label>

                    <input type="text"
                           class="form-control"
                           id="numeroBuscar"
                           name="numero"
                           value="{{ old('numero', session('numeroBuscado')) }}"
                           placeholder="Digite o número da turma">
                </div>

                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="submit"
                            id="botaoBuscar"
                            class="btn btn-success">

                        <i class="bi bi-search"></i>
                        Buscar

                    </button>

                    <a href="{{ route('gerenciar.turmas') }}"
                       id="botaoLimparBusca" class="btn btn-primary">Limpar</a>

                </div>

            </fieldset>

        </form>

    </div>

</div>


@if(session()->has('turmasBuscadas'))
<div class="row mt-4" id="divBusca">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <h4>Turmas encontradas</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Número</th>
                        <th scope="col">Conselheiro</th>
                        <th scope="col">Instituição</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(session('turmasBuscadas') as $turmaBuscada)
                        <tr data-id="{{ $turmaBuscada['id_turma'] }}">
                            <th scope="row">
                                <input form="formBuscaEdicao" type="text" class="form-control form-control-sm"
                                       name="id" value="{{ $turmaBuscada['id_turma'] }}" style="width:70px" readonly>
                            </th>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $turmaBuscada['nome'] }}" style="min-width:150px" disabled>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $turmaBuscada['numero'] }}" style="min-width:150px" disabled>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $turmaBuscada['conselheiro']['nome'] }}" style="min-width:150px" disabled>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{$turmaBuscada['instituicao_ensino']['nome']}}" style="min-width:150px" disabled>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('turma.editar', ['id' => $turmaBuscada['id_turma']]) }}"
                                class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil-square"></i> Editar

                                </a>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir"
                                        data-id="{{ $turmaBuscada['id_turma'] }}">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Nenhuma turma encontrada!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="row mt-4" id="divListagem">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <h4>Turmas cadastradas</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Número</th>
                        <th scope="col">Conselheiro</th>
                        <th scope="col">Instituição</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($turmas as $turma)
                <form id="formEditarExcluir" action="{{route('turma.editar')}}" method="GET">
                    <tr data-id="{{ $turma->id_turma }}">

                        <!-- ID -->
                        <th scope="row">
                            <input type="text"
                                class="form-control form-control-sm"
                                name="id"
                                value="{{ $turma->id_turma }}"
                                style="width:70px"
                                readonly>
                        </th>

                        <!-- Nome -->
                        <td>
                            <input type="text"
                                class="form-control form-control-sm"
                                name="nome"
                                value="{{ $turma->nome }}"
                                disabled>
                        </td>

                        <!-- Número -->
                        <td>
                            <input type="number"
                                class="form-control form-control-sm"
                                name="numero"
                                value="{{ $turma->numero }}"
                                disabled>
                        </td>

                        <!-- Conselheiro -->
                        <td>
                            <input type="text"
                                class="form-control form-control-sm"
                                name="conselheiro"
                                value="{{ $turma->conselheiro->nome }}"
                                disabled>
                        </td>

                        <!-- Instituição -->
                        <td>
                            <input type="text"
                                class="form-control form-control-sm"
                                name="instituicao"
                                value="{{ $turma->instituicaoEnsino->nome }}"
                                disabled>
                        </td>

                        <!-- Ações -->
                        <td class="text-nowrap">

                            <button type="submit"
                                    class="btn btn-warning btn-sm botaoEditar">
                                <i class="bi bi-pencil-square"></i> Editar
                            </button>

                            <button type="button"
                                    class="btn btn-danger btn-sm botaoExcluir"
                                    data-id="{{ $turma->id_turma }}">
                                <i class="bi bi-trash"></i> Excluir
                            </button>

                        </td>
                        </form>
                    </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                Nenhuma turma cadastrada!
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $turmas->links('pagination::bootstrap-5') }}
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
        var idTurma = $(this).data('id');
        if (!confirm('Deseja realmente excluir este usuário?')) {
            return;
        }

        $.ajax({

            url: "{{ route('turma.deletar') }}",

            method: 'DELETE',

            data: {
                id: idTurma,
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

                return String($(this).data('id')) === String(idTurma);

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
});

@stop