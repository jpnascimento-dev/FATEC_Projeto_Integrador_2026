
<aside class="admin-sidebar">

    <a class="brand-lockup" href="{{ route('admin.produtos.index') }}">
        <span class="brand-mark">&#10047;</span>
        <span class="brand-text">
            <strong>fairy teacher</strong>
            <small>Painel administrativo</small>
        </span>
    </a>

    <div class="sidebar-label">MENU PRINCIPAL</div>

    <nav class="sidebar-nav" aria-label="Navegação administrativa">

        <a href="{{ route('admin.produtos.index') }}"
           class="{{ request()->routeIs('admin.produtos.index') ? 'active' : '' }}">
            <span class="nav-symbol">&#9635;</span>
            <span>Visão geral</span>
        </a>

        <a href="{{ route('admin.produtos.create') }}"
           class="{{ request()->routeIs('admin.produtos.create') ? 'active' : '' }}">
            <span class="nav-symbol">&#43;</span>
            <span>Cadastrar produto</span>
        </a>

        <a href="{{ route('admin.clientes.index') }}"
           class="{{ request()->routeIs('admin.clientes.*') ? 'active' : '' }}">
            <span class="nav-symbol">&#9827;</span>
            <span>Clientes</span>
        </a>

        <a href="{{ route('shop') }}" target="_blank" rel="noopener">
            <span class="nav-symbol">&#9825;</span>
            <span>Ver Shopping</span>
            <span class="nav-external">&#8599;</span>
        </a>

    </nav>

    <div class="sidebar-note">
        <div class="sidebar-note-icon">&#127800;</div>

        <strong>Um cantinho especial!</strong>

        <p>
            Organize seus materiais e deixe tudo prontinho para suas clientes.
        </p>
    </div>

    <div class="sidebar-user">

        <div class="user-avatar">
            {{ mb_substr(auth()->user()->name ?? 'V', 0, 1) }}
        </div>

        <div class="user-meta">
            <strong>{{ auth()->user()->name ?? 'Administradora' }}</strong>
            <small>Administradora</small>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                class="logout-button"
                type="submit"
                title="Sair"
                aria-label="Sair">
                &#10132;
            </button>
        </form>

    </div>

</aside>
