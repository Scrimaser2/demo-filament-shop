@php
    $effectiveTitle = $metadata['title'];
    $effectiveDescription = $metadata['description'];
    $titleLength = mb_strlen($metaTitle);
    $descriptionLength = mb_strlen($metaDescription);
    $host = parse_url($resultUrl, PHP_URL_HOST) ?: request()->getHost();
@endphp

<div class="catalog-seo-preview" x-data="{ engine: 'google', device: 'desktop' }">
    <div class="catalog-seo-preview__toolbar" role="group" aria-label="Поисковая система">
        <button type="button" class="catalog-preview-toggle" :aria-pressed="engine === 'google'" @click="engine = 'google'">Google</button>
        <button type="button" class="catalog-preview-toggle" :aria-pressed="engine === 'yandex'" @click="engine = 'yandex'">Яндекс</button>
        <span class="catalog-seo-preview__separator" aria-hidden="true"></span>
        <button type="button" class="catalog-preview-toggle" :aria-pressed="device === 'desktop'" @click="device = 'desktop'">Desktop</button>
        <button type="button" class="catalog-preview-toggle" :aria-pressed="device === 'mobile'" @click="device = 'mobile'">Mobile</button>
    </div>

    <div class="catalog-seo-result" :class="`is-${engine} is-${device}`">
        <div class="catalog-seo-result__site">
            <img class="catalog-seo-result__favicon" src="{{ $faviconUrl }}" alt="" />
            <div class="catalog-seo-result__site-copy">
                <span class="catalog-seo-result__site-name">{{ $siteName }}</span>
                <span class="catalog-seo-result__url">{{ $host }}</span>
            </div>
            <span class="catalog-seo-result__path">{{ $resultUrl }}</span>
        </div>
        <a class="catalog-seo-result__title" href="{{ $resultUrl }}" tabindex="-1">{{ $effectiveTitle }}</a>
        <p class="catalog-seo-result__description">{{ $effectiveDescription !== '' ? $effectiveDescription : 'Описание появится после заполнения карточки товара.' }}</p>
    </div>

    <div class="catalog-seo-preview__metrics">
        <div class="catalog-seo-preview__metric">
            <strong>Meta Title</strong>
            <span>{{ $titleLength }} символов · рекомендация 50–60</span>
            @if (blank($metaTitle))
                <span class="catalog-seo-note">Не заполнено — используется автоматически сформированный заголовок.</span>
            @elseif ($titleLength < 50)
                <span class="catalog-seo-note is-warning">Заголовок может быть слишком коротким.</span>
            @elseif ($titleLength > 60)
                <span class="catalog-seo-note is-warning">Заголовок может обрезаться в поисковой выдаче.</span>
            @endif
        </div>
        <div class="catalog-seo-preview__metric">
            <strong>Meta Description</strong>
            <span>{{ $descriptionLength }} символов · рекомендация 120–160</span>
            @if (blank($metaDescription))
                <span class="catalog-seo-note">Не заполнено — используется описание товара.</span>
            @elseif ($descriptionLength < 120)
                <span class="catalog-seo-note is-warning">Описание может быть слишком коротким.</span>
            @elseif ($descriptionLength > 160)
                <span class="catalog-seo-note is-warning">Описание может обрезаться в поисковой выдаче.</span>
            @endif
        </div>
    </div>
    <p class="catalog-seo-preview__disclaimer">Длина — ориентир. Google и Яндекс могут самостоятельно изменить заголовок и описание результата.</p>
</div>
