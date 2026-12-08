<div
    class="catalog-product-preview"
    x-data="{
        mode: 'desktop',
        loaded: false,
        loading: false,
        error: false,
        formState: $wire.entangle('data'),
        draftTimer: null,
        previewUrl: @js($previewUrl),
        sendDraft() {
            const frame = this.$refs.frame;
            if (!this.loaded || !frame?.contentWindow || !this.formState) return;
            frame.contentWindow.postMessage({
                type: 'catalog-product-preview:update',
                state: JSON.parse(JSON.stringify(this.formState)),
            }, window.location.origin);
        },
        scheduleDraft() {
            window.clearTimeout(this.draftTimer);
            this.draftTimer = window.setTimeout(() => this.sendDraft(), 180);
        },
        frameWidth() {
            const available = this.$refs.container?.clientWidth || 1200;
            if (this.mode === 'tablet') return 768;
            if (this.mode === 'mobile') return 390;
            return available;
        },
        scale() {
            const available = this.$refs.container?.clientWidth || 1200;
            return Math.min(1, available / this.frameWidth());
        },
        refresh() {
            this.error = false;
            this.loading = true;
            if (!this.loaded) {
                this.loaded = true;
                return;
            }
            try {
                this.$refs.frame.contentWindow.location.reload();
            } catch (_) {
                this.$refs.frame.src = this.previewUrl;
            }
        },
    }"
    x-init="
        const form = $el.closest('form');
        form?.addEventListener('input', () => scheduleDraft(), true);
        form?.addEventListener('change', () => scheduleDraft(), true);
        $watch('formState', () => scheduleDraft());
        const observer = new IntersectionObserver((entries) => {
            if (entries[0]?.isIntersecting) {
                loaded = true;
                loading = true;
                observer.disconnect();
            }
        });
        observer.observe($el);
    "
    x-on:catalog-product-saved.window="refresh()"
>
    <template x-if="previewUrl">
        <div>
            <div class="catalog-product-preview__toolbar">
                <div class="catalog-product-preview__modes" role="group" aria-label="Размер предпросмотра">
                    <button type="button" class="catalog-preview-toggle" :aria-pressed="mode === 'desktop'" @click="mode = 'desktop'">Desktop</button>
                    <button type="button" class="catalog-preview-toggle" :aria-pressed="mode === 'tablet'" @click="mode = 'tablet'">Tablet</button>
                    <button type="button" class="catalog-preview-toggle" :aria-pressed="mode === 'mobile'" @click="mode = 'mobile'">Mobile</button>
                </div>
                <div class="catalog-product-preview__actions">
                    <button type="button" class="catalog-preview-action" @click="refresh()">Обновить</button>
                    <a class="catalog-preview-action" :href="previewUrl" target="_blank" rel="noopener">Открыть отдельно</a>
                </div>
            </div>

            <div class="catalog-product-preview__stage" x-ref="container" :style="{ height: `${920 * scale()}px` }">
                <template x-if="loaded">
                    <iframe
                        x-ref="frame"
                        class="catalog-product-preview__frame"
                        :src="previewUrl"
                        :style="{ width: `${frameWidth()}px`, height: '920px', transform: `scale(${scale()})` }"
                        title="Предпросмотр публичной страницы товара"
                        @load="loading = false; error = false; sendDraft()"
                        @@error="loading = false; error = true"
                    ></iframe>
                </template>
                <div class="catalog-product-preview__status" x-show="loading" x-cloak role="status">Загрузка страницы товара…</div>
                <div class="catalog-product-preview__status is-error" x-show="error" x-cloak role="alert">Не удалось загрузить страницу предпросмотра. Попробуйте обновить.</div>
            </div>
        </div>
    </template>
    <div class="catalog-product-preview__empty" x-show="!previewUrl">
        Сначала сохраните товар. После создания записи здесь появится предпросмотр публичной страницы.
    </div>
</div>
