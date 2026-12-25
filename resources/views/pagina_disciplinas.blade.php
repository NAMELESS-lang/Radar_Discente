@extends('base')

@section('tituloPagina')
    Gerenciar Disciplinas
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

                <legend class="mt-4">Buscar disciplina</legend>

                <div>
                    <label for="nomeBuscar" class="form-label mt-2">
                        Nome da Disciplina
                    </label>

                    <input type="text"
                           class="form-control"
                           id="nomeBuscar"
                           placeholder="Digite o nome da disciplina">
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

                            <!-- ID -->
                            <th scope="row">
                                <form id="formEdicaoExclusao-lista-{{ $disciplina->id_disciplina }}"
                                      class="formEdicaoExclusao" method="post">
                                    @csrf
                                </form>

                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="id"
                                       form="formEdicaoExclusao-lista-{{ $disciplina->id_disciplina }}"
                                       value="{{ $disciplina->id_disciplina }}"
                                       style="width: 70px;"
                                       readonly>

                            </th>

                            <!-- Nome -->
                            <td>

                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="nome"
                                       form="formEdicaoExclusao-lista-{{ $disciplina->id_disciplina }}"
                                       value="{{ $disciplina->nome }}"
                                       style="min-width: 150px;"
                                       disabled>

                            </td>


                            <!-- Ações -->
                            <td class="text-nowrap">

                                <button type="button"
                                        class="btn btn-warning btn-sm botaoEditar"
                                        form="formEdicaoExclusao-lista-{{ $disciplina->id_disciplina }}"
                                        data-id="{{ $disciplina->id_disciplina }}"
                                        title="Editar"
                                        aria-label="Editar">

                                    <i class="bi bi-pencil-square"></i>
                                    Editar
                                </button>

                                <button type="button"
                                        class="btn btn-danger btn-sm botaoExcluir"
                                        form="formEdicaoExclusao-lista-{{ $disciplina->id_disciplina }}"
                                        data-id="{{ $disciplina->id_disciplina }}"
                                        title="Excluir"
                                        aria-label="Excluir">

                                    <i class="bi bi-trash"></i>
                                    Excluir
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                Nenhuma disciplina cadastrada!
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Paginação -->
        <div class="mt-3">

            {{ $disciplinas->links('pagination::bootstrap-5') }}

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

            url: "{{ route('disciplina.cadastrar') }}",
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
                ?? 'Erro ao cadastrar disciplina!',
                'danger'
            );

        });

    });


    // Excluir

    $(document).on('click', '.botaoExcluir', function() {

        var idDisciplina = $(this).data('id');

        if (!confirm('Deseja realmente excluir esta disciplina?')) {
            return;
        }

        $.ajax({

            url: "{{ route('disciplina.deletar') }}",

            method: 'DELETE',

            data: {
                id: idDisciplina,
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

                return String($(this).data('id')) === String(idDisciplina);

            }).remove();

        })

        .fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir disciplina!',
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

            url: "{{ route('disciplina.buscar_nome') }}",

            method: 'GET',

            data: {
                nome: nomeBuscar
            },

            dataType: 'json'

        })

        .done(function(resposta) {


            var disciplinas = resposta.dados.data;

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
                                <th scope="col">Ações</th>
                            </tr>

                        </thead>

                        <tbody id="tbodyBusca">

                        </tbody>

                    </table>

                </div>

            `);


            // Percorre as disciplinas encontradas

            $.each(disciplinas, function(index, disciplina) {

                var formId = `formEdicaoExclusao-busca-${index}`;

                var linha = $(`
                    <tr>

                        <th scope="row">
                            <form class="formEdicaoExclusao" method="post">
                                <input type="hidden" name="_token">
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

                linha.attr('data-id', disciplina.id_disciplina);
                linha.find('form').attr('id', formId);
                linha.find('[name="_token"]').val($('#formCadastro [name="_token"]').val());
                linha.find('input[type="text"], button').attr('form', formId);

                linha.find('[name="id"]')
                    .val(disciplina.id_disciplina);

                linha.find('[name="nome"]')
                    .val(disciplina.nome);


                linha.find('.botaoExcluir')
                    .attr('data-id', disciplina.id_disciplina);

                linha.find('.botaoEditar')
                    .attr('data-id', disciplina.id_disciplina);

                $('#tbodyBusca').append(linha);

            });


            // Nenhum registro encontrado

            if (disciplinas.length === 0) {

                $('#tbodyBusca').html(`

                    <tr>

                        <td colspan="3" class="text-center">

                            Nenhuma disciplina encontrada!

                        </td>

                    </tr>

                `);

            }


            // Mensagem da pesquisa

            exibirMensagem(
                resposta.dados.total + ' disciplina(s) encontrada(s).',
                resposta.dados.total > 0 ? 'success' : 'warning'
            );

            botaoLimparBusca.text('Limpar Busca');

        })

        .fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao buscar disciplinas!',
                'danger'
            );

        });

    });

    $(document).on('click', '.botaoAtualizarDisciplina', function(event) {
        var linha = $(this).closest('tr');
        $.ajax({

            url: "{{ route('disciplina.atualizar') }}",

            method: 'PUT',

            data:  $(this.form).serialize(),

            dataType: 'json'

        })

        .done(function(resposta) {
            linha.find('[title="Excluir"]').text('').addClass('botaoExcluir').removeClass('botaoCancelar').append(`<i class="bi bi-trash"></i> Excluir `);
            linha.find('[title="Editar"]').text('').addClass('botaoEditar').removeClass('botaoAtualizarDisciplina').append(`<i class="bi bi-pencil-square"></i> Editar`)
            exibirMensagem(
                resposta.mensagem,
                'success'
            );
        })

        .fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao atualizar disciplina!',
                'danger'
            );

        });
    });


    // Função para habilitar edição

    $(document).on('click', '.botaoEditar', function(event) {
        $(this).text('').append(`<i class="bi bi-pencil-square"></i>Atualizar`);
        $(this).removeClass('botaoEditar');
        $(this).addClass('botaoAtualizarDisciplina');
        var linha = $(this).closest('tr');
        linha.find('[name="nome"]').prop('disabled', false);
        linha.find('[title="Excluir"]').text('').addClass('botaoCancelar').removeClass('botaoExcluir').append(`<i class="bi bi-x-lg"></i>Cancelar`)
    });

    // Função para cancelar a edição
    
    $(document).on('click', '.botaoCancelar', function(event) {

        $(this).text('').append(`<i class="bi bi-trash"></i> Excluir`);
        $(this).addClass('botaoExcluir');
        $(this).removeClass('botaoCancelar');
        var linha = $(this).closest('tr');
        linha.find('[name="nome"]').prop('disabled', true);
        linha.find('[title="Editar"]').text('').addClass('botaoEditar').removeClass('botaoAtualizarDisciplina').append(`<i class="bi bi-pencil-square"></i> Editar`)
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
