<aside class="admin-sidebar">
    <a class="brand-lockup" href="{{ route('admin.produtos.index') }}">
        <span class="brand-mark">✿</span>
        <span><strong>fairy teacher</strong><small>painel da loja</small></span>
    </a>
    <div class="sidebar-label">MENU PRINCIPAL</div>
    <nav class="sidebar-nav" aria-label="Navegação administrativa">
        <a href="{{ route('admin.produtos.index') }}" class="{{ request()->routeIs('admin.produtos.index') ? 'active' : '' }}">
            <span class="nav-symbol">▦</span> Visão geral
        </a>
        <a href="{{ route('admin.produtos.create') }}" class="{{ request()->routeIs('admin.produtos.create') ? 'active' : '' }}">
            <span class="nav-symbol">＋</span> Cadastrar produto
        </a>
        <a href="{{ route('shop') }}" target="_blank" rel="noopener">
            <span class="nav-symbol">♡</span> Ver Shopping
            <span class="nav-external">↗</span>
        </a>
    </nav>
    <div class="sidebar-note">
        <span class="sidebar-note-icon">🌷</span>
        <strong>Um cantinho especial!</strong>
        <p>Organize seus materiais e deixe tudo prontinho para suas clientes.</p>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar">{{ mb_substr(auth()->user()->name ?? 'V', 0, 1) }}</div>
        <div class="user-meta"><strong>{{ auth()->user()->name ?? 'Administradora' }}</strong><small>Administradora</small></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit" title="Sair" aria-label="Sair">↗</button>
        </form>
    </div>
</aside>
