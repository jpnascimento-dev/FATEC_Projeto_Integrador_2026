@php
    $produto = $produto ?? null;
    $valorData = old('data_liberacao', $produto?->data_liberacao?->format('Y-m-d\TH:i'));
    $linksAtuais = old('links', []);
@endphp

<div class="form-section">
    <div class="form-section-heading">
        <span class="section-icon lavender">✎</span>
        <div><h2>Informações do produto</h2><p>Conte um pouquinho sobre esse material.</p></div>
    </div>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="titulo">Nome do produto <span class="required">*</span></label>
            <input class="form-control ft-input @error('titulo') is-invalid @enderror" id="titulo" name="titulo" value="{{ old('titulo', $produto?->titulo) }}" placeholder="Ex.: Kit de atividades de inglês" maxlength="255" required>
            @error('titulo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="preco">Preço (R$) <span class="required">*</span></label>
            <div class="input-group ft-input-group"><span class="input-group-text">R$</span><input class="form-control ft-input @error('preco') is-invalid @enderror" id="preco" name="preco" value="{{ old('preco', $produto?->preco) }}" placeholder="29,90" inputmode="decimal" required></div>
            @error('preco')<div class="field-error">{{ $message }}</div>@enderror
            <div class="form-hint">Você pode digitar com vírgula ou ponto.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="id_categoria">Categoria</label>
            <select class="form-select ft-input @error('id_categoria') is-invalid @enderror" id="id_categoria" name="id_categoria">
                <option value="">Sem categoria</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}" @selected((string) old('id_categoria', $produto?->id_categoria) === (string) $categoria->id_categoria)>{{ $categoria->nome }}</option>
                @endforeach
            </select>
            @error('id_categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="descricao">Descrição</label>
            <textarea class="form-control ft-input" id="descricao" name="descricao" rows="4" placeholder="Explique o que a cliente encontrará neste material...">{{ old('descricao', $produto?->descricao) }}</textarea>
            <div class="form-hint">Uma descrição clara ajuda a cliente a entender o valor do material.</div>
        </div>
    </div>
</div>

<div class="form-section">
    <div class="form-section-heading">
        <span class="section-icon butter">◷</span>
        <div><h2>Publicação na loja</h2><p>Escolha quando e como o produto ficará visível.</p></div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="status">Status do produto</label>
            <select class="form-select ft-input" id="status" name="status">
                @foreach (['rascunho' => 'Rascunho — somente no painel', 'publicado' => 'Publicado — aparece no Shopping', 'arquivado' => 'Arquivado — oculto da loja'] as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(old('status', $produto?->status ?? 'rascunho') === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
            <div class="form-hint">Somente produtos publicados e liberados aparecem no Shopping.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="data_liberacao">Data de liberação (opcional)</label>
            <input class="form-control ft-input" type="datetime-local" id="data_liberacao" name="data_liberacao" value="{{ $valorData }}">
            <div class="form-hint">Deixe vazio para liberar assim que estiver publicado.</div>
        </div>
    </div>
</div>

<div class="form-section">
    <div class="form-section-heading">
        <span class="section-icon sky">▧</span>
        <div><h2>Imagem de capa</h2><p>Uma imagem bonita ajuda a apresentar seu produto.</p></div>
    </div>
    <div class="upload-layout">
        <label class="upload-dropzone" for="imagem_capa">
            <span class="upload-icon">☁</span>
            <strong>Escolher imagem</strong>
            <small>JPG, PNG ou WEBP · até 2 MB</small>
            <input class="visually-hidden" type="file" id="imagem_capa" name="imagem_capa" accept="image/*">
        </label>
        <div class="image-preview-wrap">
            <img id="cover-preview" class="cover-preview {{ $produto?->imagem_url ? '' : 'd-none' }}" src="{{ $produto?->imagem_url ?? '' }}" alt="Prévia da capa">
            <div id="cover-placeholder" class="cover-placeholder {{ $produto?->imagem_url ? 'd-none' : '' }}">Sua capa aparecerá aqui ♡</div>
            @if ($produto?->imagem_url)
                <small class="form-hint">Capa atual. Selecione outra imagem para substituí-la.</small>
            @endif
        </div>
    </div>
    @error('imagem_capa')<div class="field-error">{{ $message }}</div>@enderror
</div>

<div class="form-section">
    <div class="form-section-heading">
        <span class="section-icon lavender">♡</span>
        <div><h2>Materiais entregues após a compra</h2><p>Adicione arquivos ou links que farão parte do produto.</p></div>
    </div>
    @if ($produto && $produto->arquivos->isNotEmpty())
        <div class="existing-files">
            <strong class="existing-files-title">Materiais já cadastrados</strong>
            @foreach ($produto->arquivos as $arquivo)
                <label class="existing-file-row">
                    <span class="file-kind">{{ strtoupper($arquivo->tipo) }}</span>
                    <span class="existing-file-name">{{ $arquivo->titulo }}</span>
                    <span class="remove-file-control"><input type="checkbox" name="remover_arquivos[]" value="{{ $arquivo->id_pro_arquivo }}"> Remover</span>
                </label>
            @endforeach
            <div class="form-hint">Marque somente os materiais que deseja excluir ao salvar.</div>
        </div>
    @endif
    <label class="form-label" for="arquivos">Adicionar arquivos</label>
    <input class="form-control ft-input" type="file" id="arquivos" name="arquivos[]" accept=".pdf,.zip,.mp4" multiple>
    <div class="form-hint">PDF, ZIP ou MP4 · até 50 MB por arquivo. Os arquivos ficam privados.</div>
    @error('arquivos.*')<div class="field-error">{{ $message }}</div>@enderror

    <div class="links-heading"><label class="form-label mb-0">Adicionar links externos</label><button type="button" class="btn-add-link" data-add-link>＋ Adicionar link</button></div>
    <div id="links-container" class="links-container">
        @forelse ($linksAtuais as $i => $link)
            <div class="link-row">
                <input class="form-control ft-input" name="links[{{ $i }}][titulo]" value="{{ $link['titulo'] ?? '' }}" placeholder="Nome do link">
                <input class="form-control ft-input" type="url" name="links[{{ $i }}][url]" value="{{ $link['url'] ?? '' }}" placeholder="https://..." >
                <button type="button" class="btn-remove-link" aria-label="Remover link">×</button>
            </div>
        @empty
        @endforelse
    </div>
    @error('links.*.url')<div class="field-error">{{ $message }}</div>@enderror
</div>
