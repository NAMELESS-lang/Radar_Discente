@extends('base')

@section('tituloPagina')
    Gerenciar Alunos
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-houses"></i> Início</a>
@stop

@section('conteudoPrincipal')
<div class="row g-4">
    <!-- Cadastro -->
    <div class="col-12 col-md-6">
        <form id="formCadastro" action="{{ route('aluno.cadastrar') }}" method="POST">
            @csrf
            <fieldset class="border rounded shadow-sm p-4 h-100">
                <legend>Cadastrar Aluno</legend>
                <label for="nomeCadastro" class="form-label mt-2">Nome do aluno</label>
                <input type="text" name="nome" id="nomeCadastro" class="form-control" maxlength="255" required>

                <label for="matriculaCadastro" class="form-label mt-2">Matrícula</label>
                <input type="text" name="matricula" id="matriculaCadastro" class="form-control" maxlength="255" required>

                <label for="turmaCadastro" class="form-label mt-2">Turma</label>
                <select name="id_turma" id="turmaCadastro" class="form-select" required>
                    <option value="" disabled selected>Selecione uma turma</option>
                    @foreach($turmas as $turma)
                        <option value="{{ $turma->id_turma }}">{{ $turma->nome }} - {{ $turma->numero }} ({{ $turma->instituicaoEnsino?->nome ?? 'Sem instituição' }})</option>
                    @endforeach
                </select>

                <label for="fotoCadastro" class="form-label mt-2">Link da foto (opcional)</label>
                <input type="url" name="foto" id="fotoCadastro" class="form-control" maxlength="2048" placeholder="https://drive.google.com/..." value="{{ old('foto') }}">

                <div class="d-grid d-sm-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-success"><i class="bi bi-plus-lg"></i> Cadastrar</button>
                    <button type="reset" class="btn btn-primary">Limpar</button>
                </div>
            </fieldset>
        </form>
    </div>

    <!-- Busca -->
    <div class="col-12 col-md-6">
        <form id="formBusca" action="{{ route('aluno.buscar') }}" method="GET">
            <fieldset class="border rounded shadow-sm p-4 h-100">
                <legend>Buscar Aluno</legend>
                <label for="nomeBuscar" class="form-label mt-2">Nome do aluno</label>
                <input type="text" name="nome" id="nomeBuscar" class="form-control" value="{{ session('nomeBuscado') }}">
                <label for="matriculaBuscar" class="form-label mt-2">Matrícula</label>
                <input type="text" name="matricula" id="matriculaBuscar" class="form-control" value="{{ session('matriculaBuscada') }}">
                <div class="d-grid d-sm-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Buscar</button>
                    <a href="{{ route('gerenciar.alunos') }}" class="btn btn-primary">Limpar</a>
                </div>
            </fieldset>
        </form>
    </div>
</div>

@if(session()->has('alunosBuscados'))
<div class="row mt-4" id="divBusca">
    <div class="col-12">
        <h4>Alunos encontrados</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Matrícula</th>
                    <th>Turma</th>
                    <th>Ações</th>
                </tr>
                </thead>
                <tbody>
                    @forelse(session('alunosBuscados') as $alunoBuscado)
                        <tr data-id="{{ $alunoBuscado['id_aluno'] }}" data-turma="{{ $alunoBuscado['id_turma'] }}">
                            <th scope="row">{{ $alunoBuscado['id_aluno'] }}</th>
                            <td>
                                @if($alunoBuscado['foto'])
                                    @if(str_starts_with($alunoBuscado['foto'], 'https://'))
                                        <a class="fotoAluno btn btn-outline-primary btn-sm" href="{{ $alunoBuscado['foto'] }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-image"></i> Ver foto</a>
                                    @else
                                        <span class="text-secondary">Link inválido</span>
                                    @endif
                                @else
                                    <i class="bi bi-person-circle fs-3 text-secondary"></i>
                                @endif
                            </td>
                            <td><input class="form-control form-control-sm" name="nome" value="{{ $alunoBuscado['nome'] }}" disabled></td>
                            <td><input class="form-control form-control-sm" name="matricula" value="{{ $alunoBuscado['matricula'] }}" disabled></td>
                            <td>{{ $alunoBuscado['turma_nome'] }} - {{ $alunoBuscado['turma_numero'] }}</td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-warning btn-sm botaoEditar"><i class="bi bi-pencil-square"></i> Editar</button>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir" data-id="{{ $alunoBuscado['id_aluno'] }}"><i class="bi bi-trash"></i> Excluir</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Nenhum aluno encontrado!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="row mt-4" id="divListagem">
    <div class="col-12 border rounded shadow-sm p-4 h-100"">
        <h4>Alunos cadastrados</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>Nome</th>
                        <th>Matrícula</th>
                        <th>Turma</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alunos as $aluno)
                        <tr data-id="{{ $aluno->id_aluno }}" data-turma="{{ $aluno->id_turma }}">
                            <th scope="row">{{ $aluno->id_aluno }}</th>
                            <td>
                                @if($aluno->foto)
                                    @if(str_starts_with($aluno->foto, 'https://'))
                                        <img src="{{$aluno->foto}}" alt="Foto do aluno">
                                    @else
                                        <span class="text-secondary">Link inválido</span>
                                    @endif
                                @else
                                    <i class="bi bi-person-circle fs-3 text-secondary"></i>
                                @endif
                            </td>
                            <td><input class="form-control form-control-sm" name="nome" value="{{ $aluno->nome }}" disabled></td>
                            <td><input class="form-control form-control-sm" name="matricula" value="{{ $aluno->matricula }}" disabled></td>
                            <td>{{ $aluno->turma_nome }} - {{ $aluno->turma_numero }}</td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-warning btn-sm botaoEditar"><i class="bi bi-pencil-square"></i> Editar</button>
                                <button type="button" class="btn btn-danger btn-sm botaoExcluir" data-id="{{ $aluno->id_aluno }}"><i class="bi bi-trash"></i> Excluir</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Nenhum aluno cadastrado!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $alunos->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

<!-- Modal de edição -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="tituloModalEditar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalEditar">Editar Aluno</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="formAtualizacao" action="{{ route('aluno.atualizar') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id">
                    <label for="nomeEdicao" class="form-label mt-2">Nome do aluno</label>
                    <input type="text" class="form-control" name="nome" id="nomeEdicao" maxlength="255" required>
                    <label for="matriculaEdicao" class="form-label mt-2">Matrícula</label>
                    <input type="text" class="form-control" name="matricula" id="matriculaEdicao" maxlength="255" required>
                    <label for="turmaEdicao" class="form-label mt-2">Turma</label>
                    <select class="form-select" name="id_turma" id="turmaEdicao" required>
                        <option value="" disabled>Selecione uma turma</option>
                        @foreach($turmas as $turma)
                            <option value="{{ $turma->id_turma }}">{{ $turma->nome }} - {{ $turma->numero }} ({{ $turma->instituicaoEnsino?->nome ?? 'Sem instituição' }})</option>
                        @endforeach
                    </select>
                    <label for="fotoEdicao" class="form-label mt-2">Link da foto (opcional)</label>
                    <input type="url" class="form-control" name="foto" id="fotoEdicao" maxlength="2048" placeholder="https://drive.google.com/...">
                    <div class="form-text">Altere o link ou deixe em branco para removê-lo.</div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" form="formAtualizacao" class="btn btn-success">Atualizar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
$(document).ready(function() {
    function exibirMensagem(mensagem, tipo) {
        $('#rowMensagem').removeClass('d-none').html(`
            <div class="col-12 d-flex justify-content-center mt-3">
                <div class="alert alert-dismissible alert-${tipo} col-12 col-md-10 col-lg-8">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    <p id="mensagem" class="mb-0"></p>
                </div>
            </div>`);
        $('#rowMensagem #mensagem').text(mensagem);
    }

    $(document).on('click', '.botaoEditar', function() {
        var linha = $(this).closest('tr');
        var formulario = $('#formAtualizacao');
        formulario.find('[name="id"]').val(linha.data('id'));
        formulario.find('[name="nome"]').val(linha.find('[name="nome"]').val());
        formulario.find('[name="matricula"]').val(linha.find('[name="matricula"]').val());
        formulario.find('[name="id_turma"]').val(linha.data('turma'));
        formulario.find('[name="foto"]').val(linha.find('.fotoAluno').attr('href') || '');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditar')).show();
    });

    $(document).on('click', '.botaoExcluir', function() {
        var idAluno = $(this).data('id');
        if (!confirm('Deseja realmente excluir este aluno?')) return;

        $.ajax({
            url: "{{ route('aluno.deletar') }}",
            method: 'DELETE',
            data: { id: idAluno, _token: "{{ csrf_token() }}" },
            dataType: 'json'
        }).done(function(resposta) {
            exibirMensagem(resposta.mensagem, 'success');
            $('#divBusca tr[data-id], #divListagem tr[data-id]').filter(function() {
                return String($(this).data('id')) === String(idAluno);
            }).remove();
        }).fail(function(xhr) {
            exibirMensagem(xhr.responseJSON?.mensagem ?? xhr.responseJSON?.message ?? 'Erro ao excluir aluno!', 'danger');
        });
    });
});
@stop
