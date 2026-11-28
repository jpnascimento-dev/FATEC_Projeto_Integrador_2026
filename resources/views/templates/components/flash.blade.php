@if (session('sucesso'))
    <div class="alert ft-alert alert-dismissible fade show" role="status">
        <span class="alert-icon">♡</span> {{ session('sucesso') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger ft-error-alert" role="alert">
        <strong>Ops! Confira os campos abaixo.</strong>
        <ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
