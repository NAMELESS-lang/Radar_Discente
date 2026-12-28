
@extends('base')

@section('tituloPagina')
    Gerenciar Funções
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

        <form id="formCadastro" action="{{ route('funcao.cadastrar') }}" method="POST">
            @csrf

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Cadastrar função</legend>

                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Nome da Função
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nomeCadastro"
                           placeholder="Digite o nome da função"
                           required>
                </div>

                <div class="form-check form-switch mt-3">

                    <input type="hidden"
                           name="administrador"
                           value="0">

                    <input class="form-check-input"
                           type="checkbox"
                           name="administrador"
                           id="checkCadastro"
                           value="1">

                    <label class="form-check-label" for="checkCadastro">
                        Administrador
                    </label>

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

        <form id="formBusca" action="{{ route('funcao.buscar_nome') }}" method="GET">

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Buscar função</legend>

                <div>
                    <label for="nomeBuscar" class="form-label mt-2">
                        Nome da Função
                    </label>

                    <input type="text"
                           class="form-control"
                           id="nomeBuscar"
                           name="nome"
                           value="{{ old('nome', session('nomeBuscado')) }}"
                           required
                           placeholder="Digite o nome da função">
                </div>

                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="submit"
                            id="botaoBuscar"
                            class="btn btn-success">

                        <i class="bi bi-search"></i>
                        Buscar

                    </button>

                    <a href="{{ route('gerenciar.funcoes') }}"
                       id="botaoLimparBusca" class="btn btn-primary">Limpar</a>

                </div>

            </fieldset>

        </form>

    </div>

</div>


@if(session()->has('funcoesBuscadas'))
<div class="row mt-4" id="divBusca">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <h4>Funções encontradas</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Administrador</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(session('funcoesBuscadas') as $funcaoBuscada)
                        <tr data-id="{{ $funcaoBuscada['id_funcao'] }}">
                            <th scope="row">
                                <input type="text" class="form-control form-control-sm"
                                       name="id" value="{{ $funcaoBuscada['id_funcao'] }}" style="width:70px" readonly>
                            </th>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $funcaoBuscada['nome'] }}" style="min-width:150px" disabled>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="administrador"
                                           value="1" aria-label="Administrador" disabled @checked($funcaoBuscada['administrador'])>
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-warning btn-sm botaoEditar">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </button>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir"
                                        data-id="{{ $funcaoBuscada['id_funcao'] }}">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Nenhuma função encontrada!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="row mt-4" id="divListagem">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <h4>Funções cadastradas</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Administrador</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($funcoes as $funcao)
                        <tr data-id="{{ $funcao->id_funcao }}">
                            <th scope="row">
                                <input type="text" class="form-control form-control-sm"
                                       name="id" value="{{ $funcao->id_funcao }}" style="width:70px" readonly>
                            </th>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $funcao->nome }}" style="min-width:150px" disabled>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="administrador"
                                           value="1" aria-label="Administrador" disabled @checked($funcao->administrador)>
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-warning btn-sm botaoEditar">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </button>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir"
                                        data-id="{{ $funcao->id_funcao }}">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Nenhuma função cadastrada!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $funcoes->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal de edição -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="tituloModalEditar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalEditar">Editar função</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="formAtualizacao" action="{{ route('funcao.atualizar') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id">
                    <div>
                        <label for="nomeEdicao" class="form-label mt-2">Nome da Função</label>
                        <input type="text" class="form-control" name="nome" id="nomeEdicao" maxlength="255" required>
                    </div>
                    <div class="form-check form-switch mt-3">
                        <input type="hidden" name="administrador" value="0">
                        <input type="checkbox" class="form-check-input" name="administrador" id="checkEdicao" value="1">
                        <label class="form-check-label" for="checkEdicao">Administrador</label>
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
        var idFuncao = $(this).data('id');

        if (!confirm('Deseja realmente excluir esta função?')) {
            return;
        }

        $.ajax({
            url: "{{ route('funcao.deletar') }}",
            method: 'DELETE',
            data: { id: idFuncao, _token: "{{ csrf_token() }}" },
            dataType: 'json'
        }).done(function(resposta) {
            exibirMensagem(resposta.mensagem, 'success');

            $('tr[data-id]').filter(function() {
                return String($(this).data('id')) === String(idFuncao);
            }).remove();

        }).fail(function(xhr) {
            exibirMensagem(xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir função!', 'danger');
        });
    });

    // Abre o modal e preenche os campos com os dados da linha
    $(document).on('click', '.botaoEditar', function() {
        var linha = $(this).closest('tr');
        var formulario = $('#formAtualizacao');

        formulario.find('[name="id"]').val(linha.find('[name="id"]').val());
        formulario.find('[name="nome"]').val(linha.find('[name="nome"]').val());
        formulario.find('input[type="checkbox"][name="administrador"]')
            .prop('checked', linha.find('[name="administrador"]').prop('checked'));

        var modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEditar')
        );
        modal.show();
    });

});
@stop
