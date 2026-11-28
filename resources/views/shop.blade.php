@extends('templates.layouts.shop')

@section('title', 'Shopping')

@section('content')
<section class="shop-hero">
    <div class="shop-hero-copy">
        <h1>Ideias que transformam<br><span>suas aulas em magia.</span></h1>
        <p>Encontre materiais criativos, práticos e preparados com carinho para deixar suas aulas ainda mais especiais.</p>
        <a class="hero-link" href="#vitrine">Explorar materiais <span>↓</span></a>
    </div>
    <div class="hero-art" aria-hidden="true"><span class="hero-sparkle sparkle-one">✦</span><span class="hero-sparkle sparkle-two">✧</span>
        <div class="hero-orbit">
            <div class="hero-book">📚</div>
            <div class="hero-flower">🌼</div>
            <div class="hero-heart">♡</div>
        </div>
    </div>
</section>

<section class="shop-content" id="vitrine">
    <div class="shop-section-heading">
        <div><span class="page-kicker">ESCOLHA SEU PRÓXIMO FAVORITO</span>
            <h2>Nosso cantinho de materiais <span>✿</span></h2>
        </div><span class="shop-result-count">{{ $produtos->total() }} {{ $produtos->total() === 1 ? 'material' : 'materiais' }}</span>
    </div>

    @if ($produtos->isEmpty())
    <div class="shop-empty"><span>🪻</span>
        <h3>Nenhum material por aqui ainda</h3>
        <p>Tente mudar sua busca ou escolher outra categoria.</p><a href="{{ route('shop') }}" class="btn-ft btn-ft-soft">Ver todos os materiais</a>
    </div>
    @else
    <div class="product-grid">
        @foreach ($produtos as $produto)
        <article class="shop-product-card">
            <div class="shop-product-image-wrap">
                @if ($produto->imagem_capa)
                <img src="{{ $produto->imagem_capa }}" alt="Capa de {{ $produto->titulo }}" class="shop-product-image" loading="lazy">
                @else
                <div class="shop-product-placeholder"><span>✿</span><small>feito com carinho</small></div>
                @endif
                @if ($produto->categoria)<span class="shop-product-category">{{ $produto->categoria->nome }}</span>
                @endif
            </div>
            <div class="shop-product-info">
                <h3>{{ $produto->titulo }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($produto->descricao ?: 'Um material especial para inspirar suas aulas.', 105) }}</p>
                <div class="shop-product-bottom"><strong>R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</strong><span>Material digital ♡</span></div>
            </div>
        </article>
        @endforeach
    </div>
    <div class="shop-pagination">{{ $produtos->links('pagination::bootstrap-5') }}</div>
    @endif
</section>
@endsection