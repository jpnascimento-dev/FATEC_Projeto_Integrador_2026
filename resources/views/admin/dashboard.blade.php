@extends('templates.layouts.admin')

@section('title', 'Painel administrativo')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h1 class="fw-bold mb-1">Painel administrativo</h1>
        <p class="text-muted mb-0">
            Bem-vinda ao painel administrativo da Fairy Teacher!
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Clientes</h5>
                    <p class="text-muted">
                        Gerencie os clientes cadastrados na plataforma.
                    </p>
                    <a href="{{ route('admin.clientes.index') }}"
                       class="btn btn-primary">
                        Acessar clientes
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Produtos</h5>
                    <p class="text-muted">
                        Consulte e gerencie os produtos.
                    </p>
                    <a href="{{ route('admin.produtos.index') }}"
                       class="btn btn-primary">
                        Acessar produtos
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection