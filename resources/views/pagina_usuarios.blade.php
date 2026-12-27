@extends('base')

@section('tituloPagina')
    Gerenciar Usuários
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}">Início</a>
@stop

@section('conteudoPrincipal')

<!-- Formulários -->
<div class="row g-4">

    <!-- Cadastro -->
    <div class="col-12 col-md-6">

        <form id="formCadastro" action="{{route('usuario.cadastrar')}}" method="POST">
            @csrf

            <fieldset>

                <legend class="mt-4">Cadastrar Usuário</legend>

                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Nome do Usuário
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nomeCadastro"
                           placeholder="Digite o nome do usuário"
                           required>
                </div>

                <div>
                    <label for="emailCadastro" class="form-label mt-2">
                        E-mail
                    </label>

                    <input type="email"
                           class="form-control"
                           name="email"
                           id="emailCadastro"
                           placeholder="Digite o e-mail do usuário"
                           required>
                </div>

                <div>
                    <label for="senhaCadastro" class="form-label mt-2">
                       Senha
                    </label>

                    <input type="password"
                           class="form-control"
                           name="senha"
                           id="senhaCadastro"
                           placeholder="Digite a senha do usuário"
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
                    <label for="funcoesCadastro" class="form-label mt-2">Funções</label>

                    <select class="form-select" name="funcoes[]" id="funcoesCadastro" multiple required>

                        @forelse($funcoes as $funcao)

                            <option value="{{ $funcao->id_funcao }}">
                                {{ $funcao->nome }}
                            </option>

                        @empty

                            <option disabled>
                                Não há funções cadastradas
                            </option>

                        @endforelse

                    </select>
                </div>

                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="submit"
                            id="botaoCadastro"
                            class="btn btn-success">

                        <i class="bi bi-person-add"></i>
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

        <form id="formBusca" method="GET" action="{{route('usuario.buscarUsuario')}}">

            <fieldset>

                <legend class="mt-4">Buscar Usuário</legend>

                <div>
                    <label for="nomeBusca" class="form-label mt-2">
                        Nome do Usuário
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nomeBusca"
                           placeholder="Digite o nome do usuário"
                           >
                </div>

                <div>
                    <label for="emailBusca" class="form-label mt-2">
                        E-mail
                    </label>

                    <input type="email"
                           class="form-control"
                           name="email"
                           id="emailBusca"
                           placeholder="Digite o e-mail do usuário"
                           >
                </div>

                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="submit"
                            id="botaoBuscar"
                            class="btn btn-success">

                        <i class="bi bi-search"></i>
                        Buscar

                    </button>

                    <a href="{{ route('gerenciar.usuarios') }}" class="btn btn-primary">Limpar</a>

                </div>

            </fieldset>

        </form>

    </div>

</div>

<!-- Resultados da busca -->
<div class="row mt-4">

    @if(session()->has('usuariosBuscados'))
    <div id="divBusca" class="col-12">

            <div class="col-12">

                <h4>Usuário(s) Encontrado (s)</h4>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Nome</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse(session('usuariosBuscados') as $usuarioBuscado)

                                <tr data-id="{{ $usuarioBuscado['id_usuario'] }}"
                                    data-instituicao="{{ $usuarioBuscado['id_instituicao_ensino'] }}"
                                    data-funcoes="{{ collect($usuarioBuscado['funcoes'])->pluck('id_funcao')->toJson() }}">

                                    <!-- ID -->
                                    <th scope="row">
                                        <input type="text"
                                            class="form-control form-control-sm"
                                            name="id"
                                            value="{{ $usuarioBuscado['id_usuario'] }}"
                                            style="width: 70px;"
                                            readonly>

                                    </th>

                                    <!-- Nome -->
                                    <td>

                                        <input type="text"
                                            class="form-control form-control-sm"
                                            name="nome"
                                            value="{{ $usuarioBuscado['nome'] }}"
                                            style="min-width: 150px;"
                                            disabled>

                                    </td>

                                    <!-- Email -->
                                    <td>

                                        <div class="form-check form-switch">

                                            <input class="form-control form-control-sm"
                                                type="text"
                                                name="email"
                                                value="{{$usuarioBuscado['email']}}"
                                                aria-label="email"
                                                disabled>

                                        </div>

                                    </td>

                                    <!-- Ações -->
                                    <td class="text-nowrap">

                                        <button type="button" class="btn btn-warning btn-sm botaoEditar">
                                            <i class="bi bi-pencil-square"></i>
                                            Editar
                                        </button>

                                        <button type="button"
                                                class="btn btn-danger btn-sm botaoExcluir"
                                                data-id="{{ $usuarioBuscado['id_usuario'] }}"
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
                                        Nenhum usuário encontrado!
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    @endif

</div>


<!-- Listagem principal -->
<div class="row mt-4" id="divListagem">

    <div class="col-12">

        <h4>Usuários cadastrados</h4>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($usuarios as $usuario)

                        <tr data-id="{{ $usuario->id_usuario }}"
                            data-instituicao="{{ $usuario->id_instituicao_ensino }}"
                            data-funcoes="{{ $usuario->funcoes->pluck('id_funcao')->toJson() }}">

                            <!-- ID -->
                            <th scope="row">
                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="id"
                                       value="{{ $usuario->id_usuario }}"
                                       style="width: 70px;"
                                       readonly>

                            </th>

                            <!-- Nome -->
                            <td>

                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="nome"
                                       value="{{ $usuario->nome }}"
                                       style="min-width: 150px;"
                                       disabled>

                            </td>

                            <!-- Email -->
                            <td>

                                <div class="form-check form-switch">

                                    <input class="form-control form-control-sm"
                                           type="text"
                                           name="email"
                                           value="{{$usuario->email}}"
                                           aria-label="email"
                                           disabled>

                                </div>

                            </td>

                            <!-- Ações -->
                            <td class="text-nowrap">

                                <button type="button" class="btn btn-warning btn-sm botaoEditar">
                                    <i class="bi bi-pencil-square"></i>
                                    Editar
                                </button>

                                <button type="button"
                                        class="btn btn-danger btn-sm botaoExcluir"
                                        data-id="{{ $usuario->id_usuario }}"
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
                                Nenhum usuário cadastrado!
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Paginação -->
        <div class="mt-3">

            {{ $usuarios->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

<div class="modal fade" id="modalEditar" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">Editar usuário</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <form id="formAtualizacao" action="{{ route('usuario.atualizar') }}" method="POST">
                    @method('PUT')
                    @csrf

                    <fieldset>

                        <input type="hidden" name="id">

                        <div>
                            <label for="nomeEdicao" class="form-label mt-2">
                                Nome do Usuário
                            </label>

                            <input type="text"
                                class="form-control"
                                name="nome"
                                id="nomeEdicao"
                                placeholder="Digite o nome do usuário"
                                required>
                        </div>

                        <div>
                            <label for="emailEdicao" class="form-label mt-2">
                                E-mail
                            </label>

                            <input type="email"
                                class="form-control"
                                name="email"
                                id="emailEdicao"
                                placeholder="Digite o e-mail do usuário"
                                required>
                        </div>

                        <div>
                            <label for="senhaEdicao" class="form-label mt-2">Nova senha (opcional)</label>
                            <input type="password" class="form-control" name="senha" id="senhaEdicao"
                                   minlength="8" autocomplete="new-password" placeholder="Deixe em branco para manter a senha">
                        </div>

                        <div>
                            <label for="instituicaoEdicao" class="form-label mt-2">Instituição</label>

                            <select class="form-select" name="id_instituicao_ensino" id="instituicaoEdicao" required>
                            @forelse ($instituicoes as $instituicao)
                                    <option  value="{{$instituicao->id_instituicao_ensino}}">{{$instituicao->nome}}</option>
                                @empty
                                    <option value="" disabled selected>Não há instituições cadastradas</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label for="funcoesEdicao" class="form-label mt-2">Funções</label>

                            <select class="form-select" name="funcoes[]" id="funcoesEdicao" multiple required>

                                @forelse($funcoes as $funcao)

                                    <option value="{{ $funcao->id_funcao }}">
                                        {{ $funcao->nome }}
                                    </option>

                                @empty

                                    <option disabled>
                                        Não há funções cadastradas
                                    </option>

                                @endforelse

                            </select>
                        </div>

                    </fieldset>

                </form>

            </div>

            <div class="modal-footer">

                <button type="submit" class="btn btn-success" form="formAtualizacao">
                    Atualizar
                </button>

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cancelar
                </button>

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
        var idUsuario = $(this).data('id');
        if (!confirm('Deseja realmente excluir este usuário?')) {
            return;
        }

        $.ajax({

            url: "{{ route('usuario.deletar') }}",

            method: 'DELETE',

            data: {
                id: idUsuario,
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

                return String($(this).data('id')) === String(idUsuario);

            }).remove();

        }).fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir usuário!',
                'danger'
            );

        });
    })

    $(document).on('click', '.botaoEditar', function(){
        var linha = $(this).closest('tr');

        var id = linha.data('id');
        var nome = linha.find('[name="nome"]').val();
        var email = linha.find('[name="email"]').val();
        var instituicao = linha.data('instituicao');
        var funcoes = linha.data('funcoes');

        $('#modalEditar').find('[name="id"]').val(id);
        $('#modalEditar').find('[name="nome"]').val(nome);
        $('#modalEditar').find('[name="email"]').val(email);
        $('#modalEditar').find('[name="senha"]').val('');
        $('#modalEditar')
        .find('[name="id_instituicao_ensino"]')
        .val(instituicao);
        $('#modalEditar')
        .find('[name="funcoes[]"]')
        .val(funcoes);

        var modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEditar')
        );

        modal.show();
    })


});
@stop
