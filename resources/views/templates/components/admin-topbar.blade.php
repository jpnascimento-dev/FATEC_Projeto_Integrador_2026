
<header class="admin-topbar">

    <div class="topbar-welcome">
        <span class="topbar-eyebrow">
            FAIRY TEACHER
            <span class="topbar-separator">&#183;</span>
            ÁREA ADMINISTRATIVA
        </span>

        <div class="topbar-heading">
            @yield('eyebrow', 'Olá, ' . (auth()->user()->name ?? 'Administradora') . '!')
            <span aria-hidden="true">&#10024;</span>
        </div>

        <p class="topbar-description">
            Que bom ter você por aqui. Vamos organizar a loja?
        </p>
    </div>

    <a class="btn-ft btn-ft-soft topbar-store-button"
       href="{{ route('shop') }}"
       target="_blank"
       rel="noopener">
        Visualizar loja
        <span>&#8599;</span>
    </a>

</header>
