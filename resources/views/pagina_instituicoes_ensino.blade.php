
@extends('base')

@section('tituloPagina')
    Gerenciar Instituições de Ensino
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}">Início</a>
@stop


@section('conteudoPrincipal')

<!-- Formulários -->
<div class="row g-4">

    <!-- Cadastro -->
    <div class="col-12 col-md-6">

        <form id="formCadastro" action="{{ route('instituicao.cadastrar') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Cadastrar instituição</legend>

                <div>
                    <label for="nomeCadastro" class="form-label mt-2">
                        Nome da Instituição
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nome"
                           id="nomeCadastro"
                           placeholder="Digite o nome da instituição"
                           required>
                </div>

                <div class="mt-3">
                    <label for="logoCadastro" class="form-label">Logotipo</label>
                    <input type="file" class="form-control" name="path" id="logoCadastro" accept="image/*" required>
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

        <form id="formBusca" action="{{ route('instituicao.buscar_nome') }}" method="GET">

            <fieldset class="border rounded shadow-sm p-4 h-100">

                <legend class="mt-4">Buscar instituição</legend>

                <div>
                    <label for="nomeBuscar" class="form-label mt-2">
                        Nome da Instituição
                    </label>

                    <input type="text"
                           class="form-control"
                           id="nomeBuscar"
                           name="nome"
                           value="{{ session('nomeBuscado') }}"
                           required
                           placeholder="Digite o nome da instituição">
                </div>

                <div class="d-grid d-sm-flex gap-2 mt-3">

                    <button type="submit"
                            id="botaoBuscar"
                            class="btn btn-success">

                        <i class="bi bi-search"></i>
                        Buscar

                    </button>

                    <a href="{{ route('gerenciar.instituicoes') }}"
                       id="botaoLimparBusca" class="btn btn-primary">Limpar</a>

                </div>

            </fieldset>

        </form>

    </div>

</div>


@if(session()->has('instituicoesBuscadas'))
<div class="row mt-4" id="divBusca">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <h4>Instituições encontradas</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Logotipo</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(session('instituicoesBuscadas') as $instituicaoBuscada)
                        <tr data-id="{{ $instituicaoBuscada['id_instituicao_ensino'] }}">
                            <th scope="row">
                                <input type="text" class="form-control form-control-sm"
                                       name="id" value="{{ $instituicaoBuscada['id_instituicao_ensino'] }}" style="width:70px" readonly>
                            </th>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $instituicaoBuscada['nome'] }}" style="min-width:150px" disabled>
                            </td>
                            <td>
                                @if($instituicaoBuscada['path'])
                                    <img class="logoInstituicao img-thumbnail" src="{{ Storage::disk('public')->url($instituicaoBuscada['path']) }}" alt="Logotipo" style="max-width:100px; max-height:60px; object-fit:contain;">
                                @else
                                    <span>Sem logotipo</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-warning btn-sm botaoEditar">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </button>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir"
                                        data-id="{{ $instituicaoBuscada['id_instituicao_ensino'] }}">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Nenhuma instituição encontrada!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="row mt-4" id="divListagem">
    <div class="col-12 border rounded shadow-sm p-4 h-100">
        <h4>Instituições cadastradas</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Logotipo</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instituicoes as $instituicao)
                        <tr data-id="{{ $instituicao->id_instituicao_ensino }}">
                            <th scope="row">
                                <input type="text" class="form-control form-control-sm"
                                       name="id" value="{{ $instituicao->id_instituicao_ensino }}" style="width:70px" readonly>
                            </th>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       name="nome" value="{{ $instituicao->nome }}" style="min-width:150px" disabled>
                            </td>
                            <td>
                                @if($instituicao->path)
                                    <img class="logoInstituicao img-thumbnail" src="{{ Storage::disk('public')->url($instituicao->path) }}" alt="Logotipo" style="max-width:100px; max-height:60px; object-fit:contain;">
                                @else
                                    <span>Sem logotipo</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-warning btn-sm botaoEditar">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </button>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir"
                                        data-id="{{ $instituicao->id_instituicao_ensino }}">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Nenhuma instituição cadastrada!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $instituicoes->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal de edição -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="tituloModalEditar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalEditar">Editar instituição</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="formAtualizacao" action="{{ route('instituicao.atualizar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id">
                    <div>
                        <label for="nomeEdicao" class="form-label mt-2">Nome da Instituição</label>
                        <input type="text" class="form-control" name="nome" id="nomeEdicao" maxlength="255" required>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Logotipo atual</label>
                        <div><img id="logoAtual" class="img-thumbnail d-none" alt="Logotipo atual" style="max-width:160px; max-height:100px; object-fit:contain;"></div>
                        <label for="logoEdicao" class="form-label mt-2">Novo logotipo</label>
                        <input type="file" name="path" id="logoEdicao" class="form-control" accept="image/*">
                        <small class="form-text text-muted">Deixe em branco para manter o logotipo atual.</small>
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
        var idInstituicao = $(this).data('id');

        if (!confirm('Deseja realmente excluir esta instituição?')) {
            return;
        }

        $.ajax({
            url: "{{ route('instituicao.deletar') }}",
            method: 'DELETE',
            data: { id: idInstituicao, _token: "{{ csrf_token() }}" },
            dataType: 'json'
        }).done(function(resposta) {
            exibirMensagem(resposta.mensagem, 'success');

            $('tr[data-id]').filter(function() {
                return String($(this).data('id')) === String(idInstituicao);
            }).remove();

        }).fail(function(xhr) {
            exibirMensagem(xhr.responseJSON?.mensagem
                ?? xhr.responseJSON?.message
                ?? 'Erro ao excluir instituição!', 'danger');
        });
    });

    // Abre o modal e preenche os campos com os dados da linha
    $(document).on('click', '.botaoEditar', function() {
        var linha = $(this).closest('tr');
        var formulario = $('#formAtualizacao');

        formulario.find('[name="id"]').val(linha.find('[name="id"]').val());
        formulario.find('[name="nome"]').val(linha.find('[name="nome"]').val());
        formulario.find('[name="path"]').val('');
        var logo = linha.find('.logoInstituicao').attr('src');
        $('#logoAtual').toggleClass('d-none', !logo);
        if (logo) {
            $('#logoAtual').attr('src', logo);
        } else {
            $('#logoAtual').removeAttr('src');
        }

        var modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEditar')
        );
        modal.show();
    });

});
@stop
