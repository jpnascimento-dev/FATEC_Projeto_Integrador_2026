<nav class="shop-navbar">
    <div class="shop-nav-inner">
        <a class="brand-lockup shop-brand" href="{{ route('shop') }}">
            <span class="brand-mark">✿</span>
            <span><strong>fairy teacher</strong> - <small>materiais que encantam</small></span>
        </a>
        <div class="shop-nav-links">
            <a class="shop-nav-link active" href="{{ route('shop') }}">Shopping</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a class="shop-nav-link" href="{{ route('admin.produtos.index') }}">Painel administrativo</a>
                @endif
            @else
                <a class="shop-nav-link" href="{{ route('login') }}">Entrar</a>
            @endauth
        </div>
    </div>
</nav>
