
@extends('templates.layouts.admin')

@push('styles')
<style>
    .clientes-admin h1 {
        color: #49316d;
        font-size: 2rem;
        letter-spacing: -0.5px;
    }

    .clientes-admin .card {
        border: 1px solid #eee7f5 !important;
        box-shadow: 0 4px 18px rgba(75, 45, 110, 0.06) !important;
    }

    .clientes-admin .table thead th {
        background-color: #f5f0fa;
        color: #63468a;
        font-size: 0.85rem;
        font-weight: 700;
        padding: 16px;
        border-bottom: 0;
    }

    .clientes-admin .table tbody td {
        padding: 17px 16px;
        color: #55505e;
        border-color: #f0ebf5;
    }

    .clientes-admin .table tbody tr:hover {
        background-color: #faf7fd;
    }

    .clientes-admin .form-control {
        border: 1px solid #e5dced;
        border-radius: 10px;
        padding: 11px 14px;
    }

    .clientes-admin .form-control:focus {
        border-color: #9b79c5;
        box-shadow: 0 0 0 0.2rem rgba(155, 121, 197, 0.15);
    }

    .clientes-admin .btn-primary {
        background-color: #7952a3;
        border-color: #7952a3;
        border-radius: 10px;
        padding: 10px 18px;
    }

    .clientes-admin .btn-primary:hover {
        background-color: #624084;
        border-color: #624084;
    }

    .clientes-admin .avatar-cliente {
        width: 38px;
        height: 38px;
        min-width: 38px;
        background: #eee4f8;
        color: #7952a3;
        font-weight: bold;
    }

    .clientes-admin .contador-icon {
        background: #f1e9fa;
        color: #7952a3;
        font-size: 1.5rem;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
</style>
@endpush

@section('title', 'Clientes')

@section('content')

<div class="container-fluid px-0 clientes-admin">

    {{-- Cabeçalho da página --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Clientes</h1>
            <p class="text-muted mb-0">
                Gerencie os clientes da plataforma Fairy Teacher.
            </p>
        </div>

        <button
            class="btn btn-primary"
            type="button"
            data-bs-toggle="modal"
            data-bs-target="#modalNovoCliente">
            + Novo cliente
        </button>
    </div>

    {{-- Cartão com total de clientes --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total de clientes</p>
                            <h2 class="fw-bold mb-0" style="color: #7952a3;">
                                {{ $clientes->count() }}
                            </h2>
                        </div>

                        <div class="contador-icon">
                            ♡
                        </div>
                    </div>

                    <small class="text-muted">
                        Clientes cadastrados na plataforma
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- Lista de clientes --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">

            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-1">Lista de clientes</h5>
                    <p class="text-muted mb-0">
                        Consulte os clientes cadastrados.
                    </p>
                </div>

                <div class="col-md-6 mt-3 mt-md-0">
                    <input
                        type="text"
                        id="pesquisaCliente"
                        class="form-control"
                        placeholder="Pesquisar cliente...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelaClientes">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Status</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($clientes as $cliente)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-cliente rounded-circle d-flex align-items-center justify-content-center">
                                            {{ strtoupper(substr($cliente->name, 0, 1)) }}
                                        </div>

                                        <strong>{{ $cliente->name }}</strong>
                                    </div>
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $cliente->email }}
                                    </span>
                                </td>

                                <td>
                                    {{ $cliente->telefone ?? 'Não informado' }}
                                </td>

                                <td>
                                    <span class="badge bg-success">Ativo</span>
                                </td>

                                <td class="text-center">
                                    <span class="text-muted">—</span>
                                </td>
                            </tr>
                        @empty
                            <tr id="mensagemVazia">
                                <td colspan="5" class="text-center text-muted py-5">
                                    <div class="mb-2" style="font-size: 2rem;">♡</div>
                                    <strong>Nenhum cliente cadastrado</strong>
                                    <p class="mb-0 mt-1">
                                        Os clientes cadastrados aparecerão aqui.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

{{-- Modal de novo cliente --}}
<div
    class="modal fade"
    id="modalNovoCliente"
    tabindex="-1"
    aria-labelledby="tituloModalCliente"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="tituloModalCliente">
                    Novo cliente
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Fechar">
                </button>
            </div>

            <div class="modal-body">
                <form id="formNovoCliente">

                    <div class="mb-3">
                        <label for="nomeCliente" class="form-label">
                            Nome completo
                        </label>

                        <input
                            type="text"
                            id="nomeCliente"
                            class="form-control"
                            placeholder="Digite o nome"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="emailCliente" class="form-label">
                            E-mail
                        </label>

                        <input
                            type="email"
                            id="emailCliente"
                            class="form-control"
                            placeholder="Digite o e-mail"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="telefoneCliente" class="form-label">
                            Telefone
                        </label>

                        <input
                            type="text"
                            id="telefoneCliente"
                            class="form-control"
                            placeholder="Digite o telefone">
                    </div>

                    <div class="modal-footer px-0 pb-0">
                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Salvar cliente
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const pesquisa = document.getElementById('pesquisaCliente');
    const tabela = document.getElementById('tabelaClientes');
    const formulario = document.getElementById('formNovoCliente');

    // Pesquisa de clientes
    pesquisa.addEventListener('input', function () {
        const termo = pesquisa.value.toLowerCase();
        const linhas = tabela.querySelectorAll('tbody tr:not(#mensagemVazia)');

        linhas.forEach(function (linha) {
            const texto = linha.textContent.toLowerCase();
            linha.style.display = texto.includes(termo) ? '' : 'none';
        });
    });

    // Cadastro apenas visual
    formulario.addEventListener('submit', function (event) {
        event.preventDefault();

        const nome = document.getElementById('nomeCliente').value.trim();
        const email = document.getElementById('emailCliente').value.trim();
        const telefone = document.getElementById('telefoneCliente').value.trim();

        if (!nome || !email) {
            alert('Preencha o nome e o e-mail.');
            return;
        }

        const tbody = tabela.querySelector('tbody');
        const mensagemVazia = document.getElementById('mensagemVazia');

        if (mensagemVazia) {
            mensagemVazia.remove();
        }

        const novaLinha = tbody.insertRow();

        // Avatar e nome
        const celulaNome = novaLinha.insertCell();
        const grupoNome = document.createElement('div');
        grupoNome.className = 'd-flex align-items-center gap-2';

        const avatar = document.createElement('div');
        avatar.className = 'avatar-cliente rounded-circle d-flex align-items-center justify-content-center';
        avatar.textContent = nome.charAt(0).toUpperCase();

        const nomeTexto = document.createElement('strong');
        nomeTexto.textContent = nome;

        grupoNome.appendChild(avatar);
        grupoNome.appendChild(nomeTexto);
        celulaNome.appendChild(grupoNome);

        // E-mail
        const celulaEmail = novaLinha.insertCell();
        celulaEmail.textContent = email;

        // Telefone
        const celulaTelefone = novaLinha.insertCell();
        celulaTelefone.textContent = telefone || 'Não informado';

        // Status
        const celulaStatus = novaLinha.insertCell();
        const etiqueta = document.createElement('span');
        etiqueta.className = 'badge bg-success';
        etiqueta.textContent = 'Ativo';
        celulaStatus.appendChild(etiqueta);

        // Ações
        const acoes = novaLinha.insertCell();
        acoes.className = 'text-center';

        const botaoEditar = document.createElement('button');
        botaoEditar.type = 'button';
        botaoEditar.className = 'btn btn-sm btn-outline-primary me-1';
        botaoEditar.textContent = 'Editar';

        botaoEditar.addEventListener('click', function () {
            const novoNome = prompt('Digite o novo nome:', nomeTexto.textContent);
            if (novoNome === null || !novoNome.trim()) return;

            const novoEmail = prompt('Digite o novo e-mail:', celulaEmail.textContent);
            if (novoEmail === null || !novoEmail.trim()) return;

            const novoTelefone = prompt('Digite o novo telefone:', celulaTelefone.textContent);
            if (novoTelefone === null) return;

            nomeTexto.textContent = novoNome.trim();
            avatar.textContent = novoNome.trim().charAt(0).toUpperCase();
            celulaEmail.textContent = novoEmail.trim();
            celulaTelefone.textContent = novoTelefone.trim() || 'Não informado';
        });

        const botaoExcluir = document.createElement('button');
        botaoExcluir.type = 'button';
        botaoExcluir.className = 'btn btn-sm btn-outline-danger';
        botaoExcluir.textContent = 'Excluir';

        botaoExcluir.addEventListener('click', function () {
            if (confirm('Tem certeza que deseja excluir este cliente?')) {
                novaLinha.remove();
                verificarTabelaVazia();
            }
        });

        acoes.appendChild(botaoEditar);
        acoes.appendChild(botaoExcluir);

        formulario.reset();

        const modalElemento = document.getElementById('modalNovoCliente');
        const modal = bootstrap.Modal.getInstance(modalElemento);

        if (modal) {
            modal.hide();
        }
    });

    function verificarTabelaVazia() {
        const tbody = tabela.querySelector('tbody');
        const linhas = tbody.querySelectorAll('tr');

        if (linhas.length === 0) {
            const linhaVazia = tbody.insertRow();
            linhaVazia.id = 'mensagemVazia';

            const celula = linhaVazia.insertCell();
            celula.colSpan = 5;
            celula.className = 'text-center text-muted py-5';
            celula.textContent = 'Nenhum cliente cadastrado.';
        }
    }
</script>
@endpush
