
@extends('base')

@section('tituloPagina')
    Gerenciar Disciplinas
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}">Início</a>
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

        <form id="formCadastro" action="{{ route('disciplina.cadastrar') }}" method="POST">
            @csrf

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Cadastrar disciplina</legend>

                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Nome da Disciplina
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nomeCadastro"
                           placeholder="Digite o nome da disciplina"
                           required>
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

        <form id="formBusca" action="{{ route('disciplina.buscar_nome') }}" method="GET">

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Buscar disciplina</legend>

                <div>
                    <label for="nomeBuscar" class="form-label mt-2">
                        Nome da Disciplina
                    </label>

                    <input type="text"
                           class="form-control"
                           id="nomeBuscar"
                           name="nome"
                           value="{{ old('nome', session('nomeBuscado')) }}"
                           required
                           placeholder="Digite o nome da disciplina">
                </div>

                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="submit"
                            id="botaoBuscar"
                            class="btn btn-success">

                        <i class="bi bi-search"></i>
                        Buscar

                    </button>

                    <a href="{{ route('gerenciar.disciplinas') }}"
                       id="botaoLimparBusca" class="btn btn-primary">Limpar</a>

                </div>

            </fieldset>

        </form>

    </div>

</div>


@if(session()->has('disciplinasBuscadas'))
<div class="row mt-4" id="divBusca">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <h4>Disciplinas encontradas</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(session('disciplinasBuscadas') as $disciplinaBuscada)
                        <tr data-id="{{ $disciplinaBuscada['id_disciplina'] }}">
                            <th scope="row">
                                <input type="text" class="form-control form-control-sm"
                                       name="id" value="{{ $disciplinaBuscada['id_disciplina'] }}" style="width:70px" readonly>
                            </th>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $disciplinaBuscada['nome'] }}" style="min-width:150px" disabled>
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-warning btn-sm botaoEditar">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </button>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir"
                                        data-id="{{ $disciplinaBuscada['id_disciplina'] }}">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Nenhuma disciplina encontrada!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="row mt-4" id="divListagem">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <h4>Disciplinas cadastradas</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($disciplinas as $disciplina)
                        <tr data-id="{{ $disciplina->id_disciplina }}">
                            <th scope="row">
                                <input type="text" class="form-control form-control-sm"
                                       name="id" value="{{ $disciplina->id_disciplina }}" style="width:70px" readonly>
                            </th>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $disciplina->nome }}" style="min-width:150px" disabled>
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-warning btn-sm botaoEditar">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </button>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir"
                                        data-id="{{ $disciplina->id_disciplina }}">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Nenhuma disciplina cadastrada!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $disciplinas->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal de edição -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="tituloModalEditar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalEditar">Editar disciplina</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="formAtualizacao" action="{{ route('disciplina.atualizar') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id">
                    <div>
                        <label for="nomeEdicao" class="form-label mt-2">Nome da Disciplina</label>
                        <input type="text" class="form-control" name="nome" id="nomeEdicao" maxlength="255" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" form="formAtualizacao" class="btn btn-success botaoAtualizar">Atualizar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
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


    // Excluir
    $(document).on('click', '.botaoExcluir', function() {
        var idDisciplina = $(this).data('id');

        if (!confirm('Deseja realmente excluir esta disciplina?')) {
            return;
        }

        $.ajax({
            url: "{{ route('disciplina.deletar') }}",
            method: 'DELETE',
            data: { id: idDisciplina, _token: "{{ csrf_token() }}" },
            dataType: 'json'
        }).done(function(resposta) {
            exibirMensagem(resposta.mensagem, 'success');

            $('tr[data-id]').filter(function() {
                return String($(this).data('id')) === String(idDisciplina);
            }).remove();

        }).fail(function(xhr) {
            exibirMensagem(xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir disciplina!', 'danger');
        });
    });

    // Abre o modal e preenche os campos com os dados da linha
    $(document).on('click', '.botaoEditar', function() {
        var linha = $(this).closest('tr');
        var formulario = $('#formAtualizacao');

        formulario.find('[name="id"]').val(linha.find('[name="id"]').val());
        formulario.find('[name="nome"]').val(linha.find('[name="nome"]').val());

        var modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEditar')
        );
        modal.show();
    });

});
@stop
