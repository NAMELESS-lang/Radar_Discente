
@extends('base')

@section('tituloPagina')
    Gerenciar Funções
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}">Início</a>
@stop

@section('conteudoPrincipal')

<!-- Formulários -->
<div class="row g-4">

    <!-- Cadastro -->
    <div class="col-12 col-md-6">

        <form id="formCadastro">
            @csrf

            <fieldset>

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

                    <button type="button"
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

        <form id="formBusca">

            <fieldset>

                <legend class="mt-4">Buscar função</legend>

                <div>
                    <label for="nomeBuscar" class="form-label mt-2">
                        Nome da Função
                    </label>

                    <input type="text"
                           class="form-control"
                           id="nomeBuscar"
                           placeholder="Digite o nome da função">
                </div>

                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="button"
                            id="botaoBuscar"
                            class="btn btn-success">

                        <i class="bi bi-search"></i>
                        Buscar

                    </button>

                    <button type="reset"
                            id="botaoLimparBusca"
                            class="btn btn-primary">

                        Limpar

                    </button>

                </div>

            </fieldset>

        </form>

    </div>

</div>


<!-- Resultados da busca -->
<div class="row mt-4">

    <div id="divBusca" class="col-12 d-none">

    </div>

</div>


<!-- Listagem principal -->
<div class="row mt-4" id="divListagem">

    <div class="col-12">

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

                            <!-- ID -->
                            <th scope="row">
                                <form id="formEdicaoExclusao-lista-{{ $funcao->id_funcao }}"
                                      class="formEdicaoExclusao" method="post">
                                    @csrf
                                    <input type="hidden" name="administrador" value="0">
                                </form>

                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="id"
                                       form="formEdicaoExclusao-lista-{{ $funcao->id_funcao }}"
                                       value="{{ $funcao->id_funcao }}"
                                       style="width: 70px;"
                                       readonly>

                            </th>

                            <!-- Nome -->
                            <td>

                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="nome"
                                       form="formEdicaoExclusao-lista-{{ $funcao->id_funcao }}"
                                       value="{{ $funcao->nome }}"
                                       style="min-width: 150px;"
                                       disabled>

                            </td>

                            <!-- Administrador -->
                            <td>

                                <div class="form-check form-switch">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="administrador"
                                           form="formEdicaoExclusao-lista-{{ $funcao->id_funcao }}"
                                           value="1"
                                           aria-label="Administrador"
                                           disabled
                                           @checked($funcao->administrador)>

                                </div>

                            </td>

                            <!-- Ações -->
                            <td class="text-nowrap">

                                <button type="button"
                                        class="btn btn-warning btn-sm botaoEditar"
                                        form="formEdicaoExclusao-lista-{{ $funcao->id_funcao }}"
                                        data-id="{{ $funcao->id_funcao }}"
                                        title="Editar"
                                        aria-label="Editar">

                                    <i class="bi bi-pencil-square"></i>
                                    Editar
                                </button>

                                <button type="button"
                                        class="btn btn-danger btn-sm botaoExcluir"
                                        form="formEdicaoExclusao-lista-{{ $funcao->id_funcao }}"
                                        data-id="{{ $funcao->id_funcao }}"
                                        title="Excluir"
                                        aria-label="Excluir">

                                    <i class="bi bi-trash"></i>
                                    Excluir
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                Nenhuma função cadastrada!
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Paginação -->
        <div class="mt-3">

            {{ $funcoes->links('pagination::bootstrap-5') }}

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


    // Cadastrar

    $(document).on('click', '#botaoCadastro', function() {

        var formCadastro = $('#formCadastro');

        $.ajax({

            url: "{{ route('funcao.cadastrar') }}",
            method: 'POST',
            data: formCadastro.serialize(),
            dataType: 'json'

        })

        .done(function(resposta) {

            exibirMensagem(
                resposta.mensagem,
                'success'
            );

            formCadastro[0].reset();

        })

        .fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao cadastrar função!',
                'danger'
            );

        });

    });


    // Excluir

    $(document).on('click', '.botaoExcluir', function() {

        var idFuncao = $(this).data('id');

        if (!confirm('Deseja realmente excluir esta função?')) {
            return;
        }

        $.ajax({

            url: "{{ route('funcao.deletar') }}",

            method: 'DELETE',

            data: {
                id: idFuncao,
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

                return String($(this).data('id')) === String(idFuncao);

            }).remove();

        })

        .fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir função!',
                'danger'
            );

        });

    });


    // Buscar

    $(document).on('click', '#botaoBuscar', function() {
        var nomeBuscar = $('#nomeBuscar').val().trim();
        var divBusca = $('#divBusca');
        var botaoLimparBusca = $('#botaoLimparBusca');

        $.ajax({

            url: "{{ route('funcao.buscar_nome') }}",

            method: 'GET',

            data: {
                nome: nomeBuscar
            },

            dataType: 'json'

        })

        .done(function(resposta) {


            var funcoes = resposta.dados.data;

            // Oculta a listagem principal

            $('#divListagem').addClass('d-none');

            // Exibe os resultados da busca

            divBusca.removeClass('d-none');

            divBusca.html(`

                <h4>Resultados da busca</h4>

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

                        <tbody id="tbodyBusca">

                        </tbody>

                    </table>

                </div>

            `);


            // Percorre as funções encontradas

            $.each(funcoes, function(index, funcao) {

                var formId = `formEdicaoExclusao-busca-${index}`;

                var linha = $(`
                    <tr>

                        <th scope="row">
                            <form class="formEdicaoExclusao" method="post">
                                <input type="hidden" name="_token">
                                <input type="hidden" name="administrador" value="0">
                            </form>

                            <input type="text"
                                   class="form-control form-control-sm"
                                   name="id"
                                   style="width: 70px;"
                                   readonly>

                        </th>

                        <td>

                            <input type="text"
                                   class="form-control form-control-sm"
                                   name="nome"
                                   style="min-width: 150px;"
                                   disabled>

                        </td>

                        <td>

                            <div class="form-check form-switch">

                                <input class="form-check-input"
                                       type="checkbox"
                                       name="administrador"
                                       value="1"
                                       aria-label="Administrador"
                                       disabled>

                            </div>

                        </td>

                        <td class="text-nowrap">

                            <button type="button"
                                    class="btn btn-warning btn-sm botaoEditar"
                                    title="Editar"
                                    aria-label="Editar">

                                <i class="bi bi-pencil-square"></i>
                                Editar
                            </button>

                            <button type="button"
                                    class="btn btn-danger btn-sm botaoExcluir"
                                    title="Excluir"
                                    aria-label="Excluir">

                                <i class="bi bi-trash"></i>
                                Excluir
                            </button>

                        </td>

                    </tr>
                `);


                // Preenche a linha

                linha.attr('data-id', funcao.id_funcao);
                linha.find('form').attr('id', formId);
                linha.find('[name="_token"]').val($('#formCadastro [name="_token"]').val());
                linha.find('input[type="text"], input[type="checkbox"], button').attr('form', formId);

                linha.find('[name="id"]')
                    .val(funcao.id_funcao);

                linha.find('[name="nome"]')
                    .val(funcao.nome);

                linha.find('input[type="checkbox"][name="administrador"]')
                    .prop(
                        'checked',
                        Number(funcao.administrador) === 1
                    );

                linha.find('.botaoExcluir')
                    .attr('data-id', funcao.id_funcao);

                linha.find('.botaoEditar')
                    .attr('data-id', funcao.id_funcao);

                $('#tbodyBusca').append(linha);

            });


            // Nenhum registro encontrado

            if (funcoes.length === 0) {

                $('#tbodyBusca').html(`

                    <tr>

                        <td colspan="4" class="text-center">

                            Nenhuma função encontrada!

                        </td>

                    </tr>

                `);

            }


            // Mensagem da pesquisa

            exibirMensagem(
                resposta.dados.total + ' função(ões) encontrada(s).',
                resposta.dados.total > 0 ? 'success' : 'warning'
            );

            botaoLimparBusca.text('Limpar Busca');

        })

        .fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao buscar funções!',
                'danger'
            );

        });

    });

    $(document).on('click', '.botaoAtualizarFuncao', function(event) {
        $.ajax({

            url: "{{ route('funcao.atualizar') }}",

            method: 'PUT',

            data:  $(this.form).serialize(),

            dataType: 'json'

        })

        .done(function(resposta) {

            exibirMensagem(
                resposta.mensagem,
                'success'
            );
        })

        .fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir função!',
                'danger'
            );

        });
    });


    // Função para habilitar edição

    $(document).on('click', '.botaoEditar', function(event) {
        $(this).text('').append(`<i class="bi bi-pencil-square"></i>Atualizar`);
        $(this).removeClass('botaoEditar');
        $(this).addClass('botaoAtualizarFuncao');
        var linha = $(this).closest('tr');
        linha.find('[name="nome"]').prop('disabled', false);
        linha.find('input[type="checkbox"]')
        .prop('disabled', false);
        linha.find('[title="Excluir"]').text('').addClass('botaoCancelar').removeClass('botaoExcluir').append(`<i class="bi bi-x-lg"></i>Cancelar`)
    });

    // Função para cancelar a edição
    
    $(document).on('click', '.botaoCancelar', function(event) {

        $(this).text('').append(`<i class="bi bi-trash"></i> Excluir`);
        $(this).addClass('botaoExcluir');
        $(this).removeClass('botaoCancelar');
        var linha = $(this).closest('tr');
        linha.find('[name="nome"]').prop('disabled', true);
        linha.find('input[type="checkbox"]')
        .prop('disabled', true);
        linha.find('[title="Editar"]').text('').addClass('botaoEditar').removeClass('botaoAtualizarFuncao').append(`<i class="bi bi-pencil-square"></i> Editar`)
    });

    // Limpar busca

    $(document).on('click', '#botaoLimparBusca', function() {

        $('#nomeBuscar').val('');

        $('#divBusca').empty().addClass('d-none');

        $('#divListagem').removeClass('d-none');

        $('#rowMensagem').empty();

        $('#botaoLimparBusca').text('Limpar')

    });

});

@stop
