@extends('base')

@section('tituloPagina')
    Gerenciar Usuários
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}">Início</a>
@stop

@section('divMensagem')

    @if(session('mensagem'))

       <div class="col-12 d-flex justify-content-center mt-3">

                <div class="alert alert-dismissible alert-success
                            col-12 col-md-10 col-lg-8">

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Fechar">
                    </button>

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

        <form id="formCadastro" action="{{route('usuario.cadastrar')}}" method="POST">
            @csrf

            <fieldset>

                <legend class="mt-4">Cadastrar Usuário</legend>

                <div>
                    <label for="nomeUsuario" class="form-label mt-2">
                        Nome do Usuário
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nomeUsuario"
                           placeholder="Digite o nome do usuário"
                           required>
                </div>

                <div>
                    <label for="emailUsuario" class="form-label mt-2">
                        E-mail
                    </label>

                    <input type="email"
                           class="form-control"
                           name="email"
                           id="emailUsuario"
                           placeholder="Digite o e-mail do usuário"
                           required>
                </div>

                <div>
                    <label for="senhaUsuario" class="form-label mt-2">
                       Senha
                    </label>

                    <input type="text"
                           class="form-control"
                           name="senha"
                           id="senhaUsuario"
                           placeholder="Digite a senha do usuário"
                           required>
                </div>

                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Institiução
                    </label>

                    <select class="form-select" name="id_instituicao_ensino">
                       @forelse ($instituicoes as $instituicao)
                            <option  value="{{$instituicao->id_instituicao_ensino}}">{{$instituicao->nome}}</option>
                        @empty
                            <option>"Não há instituições cadastradas"</option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Institiução
                    </label>

                    <select class="form-select" name="funcoes[]" multiple>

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

        <form id="formBusca" method="GET" action="{{route('usuario.buscar')}}">

            <fieldset>

                <legend class="mt-4">Buscar Usuário</legend>

                <div>
                    <label for="nomeUsuario" class="form-label mt-2">
                        Nome do Usuário
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nomeUsuario"
                           placeholder="Digite o nome do usuário"
                           >
                </div>

                <div>
                    <label for="emailUsuario" class="form-label mt-2">
                        E-mail
                    </label>

                    <input type="email"
                           class="form-control"
                           name="email"
                           id="emailUsuario"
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

    @if(session('usuariosBuscados'))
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
                                        <form id="formEdicaoExclusao-lista-{{ $usuarioBuscado['id_usuario'] }}"
                                            class="formEdicaoExclusao">
                                            @csrf
                                            <input type="hidden" name="administrador" value="0">
                                        </form>

                                        <input type="text"
                                            class="form-control form-control-sm"
                                            name="id"
                                            form="formEdicaoExclusao-lista-{{ $usuarioBuscado['id_usuario'] }}"
                                            value="{{ $usuarioBuscado['id_usuario'] }}"
                                            style="width: 70px;"
                                            readonly>

                                    </th>

                                    <!-- Nome -->
                                    <td>

                                        <input type="text"
                                            class="form-control form-control-sm"
                                            name="nome"
                                            form="formEdicaoExclusao-lista-{{ $usuarioBuscado['id_usuario'] }}"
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
                                                form="formEdicaoExclusao-lista-{{ $usuarioBuscado['id_usuario'] }}"
                                                aria-label="email"
                                                disabled>

                                        </div>

                                    </td>

                                    <!-- Ações -->
                                    <td class="text-nowrap">

                                        <button type="submit"
                                        class="btn btn-warning btn-sm botaoEditar">
                                            <i class="bi bi-pencil-square"></i>
                                            Editar
                                        </button>

                                        <button type="button"
                                                class="btn btn-danger btn-sm botaoExcluir"
                                                form="formEdicaoExclusao-lista-{{ $usuarioBuscado['id_usuario'] }}"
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
                                        Nenhuma usuário encontrado!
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
                                <form id="formEdicaoExclusao-lista-{{ $usuario->id_usuario }}"
                                      class="formEdicaoExclusao" method="get" action="{{ route('usuario.editar') }}">
                                    @csrf
                                    <input type="hidden" name="administrador" value="0">
                                </form>

                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="id"
                                       form="formEdicaoExclusao-lista-{{ $usuario->id_usuario }}"
                                       value="{{ $usuario->id_usuario }}"
                                       style="width: 70px;"
                                       readonly>

                            </th>

                            <!-- Nome -->
                            <td>

                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="nome"
                                       form="formEdicaoExclusao-lista-{{ $usuario->id_usuario }}"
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
                                           form="formEdicaoExclusao-lista-{{ $usuario->id_usuario }}"
                                           aria-label="email"
                                           disabled>

                                </div>

                            </td>

                            <!-- Ações -->
                            <td class="text-nowrap">

                                <button type="submit"
                                class="btn btn-warning btn-sm botaoEditar">
                                    <i class="bi bi-pencil-square"></i>
                                    Editar
                                </button>

                                <button type="button"
                                        class="btn btn-danger btn-sm botaoExcluir"
                                        form="formEdicaoExclusao-lista-{{ $usuario->id_usuario }}"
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
                                Nenhuma usuário cadastrado!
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

                <form id="formAtualizacao">
                    @csrf

                    <fieldset>

                        <input type="hidden" name="id">

                        <div>
                            <label for="nomeUsuario" class="form-label mt-2">
                                Nome do Usuário
                            </label>

                            <input type="text"
                                class="form-control"
                                name="nome"
                                id="nomeUsuario"
                                placeholder="Digite o nome do usuário"
                                required>
                        </div>

                        <div>
                            <label for="emailUsuario" class="form-label mt-2">
                                E-mail
                            </label>

                            <input type="email"
                                class="form-control"
                                name="email"
                                id="emailUsuario"
                                placeholder="Digite o e-mail do usuário"
                                required>
                        </div>

                        <div>
                            <label for="nomeCadastro" class="form-label mt-2">
                                Institiução
                            </label>

                            <select class="form-select" name="id_instituicao_ensino">
                            @forelse ($instituicoes as $instituicao)
                                    <option  value="{{$instituicao->id_instituicao_ensino}}">{{$instituicao->nome}}</option>
                                @empty
                                    <option>"Não há instituições cadastradas"</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label for="nomeCadastro" class="form-label mt-2">
                                Institiução
                            </label>

                            <select class="form-select" name="funcoes[]" multiple>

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

                <button type="button" class="btn btn-success botaoAtualizar">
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
        if (!confirm('Deseja realmente excluir esta função?')) {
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

                return String($(this).data('id')) === String(idFuncao);

            }).remove();

        }).fail(function(xhr) {

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir função!',
                'danger'
            );

        });
    })

    $(document).on('click', '.botaoEditar', function(){
        var linha = $(this).closest('tr');

        var id = linha.find('[name="id"]').val();
        var nome = linha.find('[name="nome"]').val();
        var email = linha.find('[name="email"]').val();
        var instituicao = linha.data('instituicao');
        var funcoes = linha.data('funcoes');

        $('#modalEditar').find('[name="id"]').val(id);
        $('#modalEditar').find('[name="nome"]').val(nome);
        $('#modalEditar').find('[name="email"]').val(email);
        $('#modalEditar')
        .find('[name="id_instituicao_ensino"]')
        .val(instituicao);
        $('#modalEditar')
        .find('[name="funcoes[]"]')
        .val(funcoes);

        var modal = new bootstrap.Modal(
            document.getElementById('modalEditar')
        );

        modal.show();
    })


    $(document).on('click', '.botaoAtualizar', function(){

    var formulario = $('#formAtualizacao');

    $.ajax({

        url: "{{ route('usuario.atualizar') }}",

        method: 'PUT',

        data: formulario.serialize(),

        dataType: 'json'

    }).done(function(resposta){

        exibirMensagem(
            resposta.mensagem,
            'success'
        );

        var usuario = resposta.dados;

        // Atualiza o usuário nas duas tabelas
        $('tr[data-id]').filter(function(){

            return String($(this).data('id')) ===
                   String(usuario.id_usuario);

        }).each(function(){

            $(this).find('[name="nome"]').val(usuario.nome);

            $(this).find('[name="email"]').val(usuario.email);

            $(this).data('instituicao', usuario.id_instituicao_ensino);

            $(this).data('funcoes', usuario.funcoes.map(function(funcao){

                return funcao.id_funcao;

            }));

        });

        // Fecha o modal
        var modal = bootstrap.Modal.getInstance(
            document.getElementById('modalEditar')
        );

            modal.hide();

        }).fail(function(xhr){

            exibirMensagem(
                xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao atualizar usuário!',
                'danger'
            );

        });

    });

})
@stop


<!-- <div class="modal-dialog modal-dialog-centered modal-lg">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <div class="modal-body">
        <p>Modal body text goes here.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary">Save changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div> -->
