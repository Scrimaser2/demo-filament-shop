<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, PackageCheck, Truck } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import type { Product } from '@/components/storefront/ProductCard.vue';
import { catalogProductImageStyle } from '@/lib/catalogProductImage';
import { addProductToCart } from '@/lib/cartToast';

const props = withDefaults(
    defineProps<{
        product: Product;
        seo: { title: string; description: string };
        preview?: boolean;
        previewOptions?: {
            categories: Record<string, string>;
            brands: Record<string, string>;
            characteristics: Record<
                string,
                { name: string; unit: string | null }
            >;
        };
    }>(),
    {
        preview: false,
        previewOptions: () => ({
            categories: {},
            brands: {},
            characteristics: {},
        }),
    },
);
const quantity = ref(1);
const photoFailed = ref(false);
const activeImage = ref(props.product.image);
const displayProduct = ref(props.product);
const displaySeo = ref(props.seo);
const product = computed(() => displayProduct.value);
const seo = computed(() => displaySeo.value);
const galleryImages = computed(() => {
    const images = product.value.images ?? [];
    return images.length
        ? images
        : product.value.image
          ? [product.value.image]
          : [];
});
const displayImage = computed(() =>
    activeImage.value && galleryImages.value.includes(activeImage.value)
        ? activeImage.value
        : (product.value.image ?? galleryImages.value[0] ?? null),
);
const changeImage = (direction: -1 | 1) => {
    const images = galleryImages.value;
    if (images.length < 2) return;

    const currentIndex = images.indexOf(displayImage.value ?? '');
    const nextIndex =
        (Math.max(0, currentIndex) + direction + images.length) % images.length;
    activeImage.value = images[nextIndex] ?? null;
    photoFailed.value = false;
};
const price = (minor: number) =>
    new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(
        minor / 100,
    );
const addToCart = () => {
    if (props.preview) return;

    addProductToCart(props.product.id, quantity.value, props.product.name);
};
const toMinor = (value: unknown, fallback: number | null): number | null => {
    if (value === null || value === undefined || String(value).trim() === '') {
        return null;
    }

    const parsed = Number(String(value).replace(',', '.'));
    return Number.isFinite(parsed) ? Math.round(parsed * 100) : fallback;
};
const toBoolean = (value: unknown, fallback: boolean): boolean => {
    if (
        value === true ||
        value === 1 ||
        value === '1' ||
        value === 'on' ||
        value === 'yes'
    ) {
        return true;
    }
    if (
        value === false ||
        value === 0 ||
        value === '0' ||
        value === 'off' ||
        value === 'no' ||
        value === null ||
        value === ''
    ) {
        return false;
    }
    return fallback;
};
const applyDraft = (event: MessageEvent) => {
    if (
        !props.preview ||
        event.origin !== window.location.origin ||
        event.source !== window.parent ||
        event.data?.type !== 'catalog-product-preview:update' ||
        !event.data.state
    ) {
        return;
    }

    const state = event.data.state as Record<string, unknown>;
    const options = props.previewOptions;
    const rows = state.characteristicValues;
    const characteristicRows = Array.isArray(rows)
        ? rows
        : rows && typeof rows === 'object'
          ? Object.values(rows)
          : [];
    const draftImages = Array.isArray(state.images)
        ? state.images.filter(
              (image): image is string =>
                  typeof image === 'string' && image !== '',
          )
        : (props.product.images ??
          (props.product.image ? [props.product.image] : []));

    displayProduct.value = {
        ...props.product,
        name: typeof state.name === 'string' ? state.name : props.product.name,
        slug: typeof state.slug === 'string' ? state.slug : props.product.slug,
        sku: typeof state.sku === 'string' ? state.sku : props.product.sku,
        description:
            typeof state.description === 'string'
                ? state.description
                : props.product.description,
        category:
            options.categories[String(state.category_id)] ??
            props.product.category,
        brand: state.brand_id
            ? (options.brands[String(state.brand_id)] ??
              props.product.brand ??
              null)
            : null,
        price: toMinor(state.price_minor, props.product.price) ?? 0,
        oldPrice: toMinor(state.old_price_minor, null),
        stock: Number.isFinite(Number(state.stock))
            ? Math.max(0, Number(state.stock))
            : props.product.stock,
        image:
            typeof state.image === 'string' && state.image !== ''
                ? state.image
                : (draftImages[0] ?? null),
        images: draftImages,
        featured: toBoolean(state.featured, props.product.featured),
        characteristics: characteristicRows.flatMap((row) => {
            if (!row || typeof row !== 'object') return [];
            const item = row as Record<string, unknown>;
            const characteristic =
                options.characteristics[String(item.characteristic_id)];
            const value =
                typeof item.value === 'string' ? item.value.trim() : '';
            return characteristic && value
                ? [{ ...characteristic, value }]
                : [];
        }),
    };

    const title =
        typeof state.meta_title === 'string' ? state.meta_title.trim() : '';
    const description =
        typeof state.meta_description === 'string'
            ? state.meta_description.trim()
            : '';
    displaySeo.value = {
        title: title || `${displayProduct.value.name} — Мастерюга`,
        description: description || displayProduct.value.description,
    };
};
onMounted(() => window.addEventListener('message', applyDraft));
onBeforeUnmount(() => window.removeEventListener('message', applyDraft));
watch(
    () => product.value.image,
    (image) => {
        activeImage.value = image;
        photoFailed.value = false;
    },
);
watch(
    () => product.value.images,
    () => {
        if (!galleryImages.value.includes(activeImage.value ?? '')) {
            activeImage.value =
                product.value.image ?? galleryImages.value[0] ?? null;
        }
        photoFailed.value = false;
    },
    { deep: true },
);
</script>

<template>
    <Head :title="seo.title"
        ><meta name="description" :content="seo.description"
    /></Head>
    <div class="mx-auto max-w-[1320px] px-4 py-6 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-xs text-[#737a7c]">
            <Link href="/" class="hover:text-[#8a6400]">Главная</Link
            ><ChevronRight :size="14" /><Link
                href="/catalog"
                class="hover:text-[#8a6400]"
                >Каталог</Link
            ><ChevronRight :size="14" /><span>{{ product.category }}</span
            ><ChevronRight :size="14" /><span class="text-[#353a3c]">{{
                product.name
            }}</span>
        </nav>
        <div
            class="mt-5 grid gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(360px,.85fr)] lg:gap-9"
        >
            <div
                class="self-start overflow-hidden rounded-xl border border-[#e5e7e8] bg-white"
            >
                <div
                    class="relative grid min-h-[330px] place-items-center overflow-hidden sm:min-h-[470px]"
                >
                    <img
                        v-if="displayImage && !photoFailed"
                        :src="displayImage"
                        :alt="product.name"
                        class="size-full max-h-[560px] object-contain p-8"
                        @error="photoFailed = true"
                    />
                    <div
                        v-else
                        class="size-full"
                        :style="catalogProductImageStyle(product)"
                        role="img"
                        :aria-label="product.name"
                    ></div>
                    <template v-if="galleryImages.length > 1">
                        <button
                            type="button"
                            aria-label="Предыдущее изображение"
                            class="absolute top-1/2 left-3 grid size-10 -translate-y-1/2 place-items-center rounded-full border border-[#e5e7e8] bg-white/90 text-[#303638] shadow-sm transition hover:bg-white focus-visible:ring-2 focus-visible:ring-[#f6b51d] focus-visible:outline-none"
                            @click="changeImage(-1)"
                        >
                            <ChevronLeft :size="20" />
                        </button>
                        <button
                            type="button"
                            aria-label="Следующее изображение"
                            class="absolute top-1/2 right-3 grid size-10 -translate-y-1/2 place-items-center rounded-full border border-[#e5e7e8] bg-white/90 text-[#303638] shadow-sm transition hover:bg-white focus-visible:ring-2 focus-visible:ring-[#f6b51d] focus-visible:outline-none"
                            @click="changeImage(1)"
                        >
                            <ChevronRight :size="20" />
                        </button>
                    </template>
                </div>
                <div
                    v-if="galleryImages.length > 1"
                    class="flex gap-2 overflow-x-auto border-t border-[#e5e7e8] px-3 py-3"
                    aria-label="Изображения товара"
                >
                    <button
                        v-for="(image, index) in galleryImages"
                        :key="image"
                        type="button"
                        :aria-label="`Показать изображение ${index + 1}`"
                        :aria-pressed="displayImage === image"
                        class="size-[68px] shrink-0 overflow-hidden rounded-md border-2 bg-white p-0.5 transition"
                        :class="
                            displayImage === image
                                ? 'border-[#f6b51d]'
                                : 'border-transparent hover:border-[#cfd3d4]'
                        "
                        @click="
                            activeImage = image;
                            photoFailed = false;
                        "
                    >
                        <img
                            :src="image"
                            :alt="`${product.name}, изображение ${index + 1}`"
                            class="size-full object-contain"
                            loading="lazy"
                        />
                    </button>
                </div>
            </div>
            <div class="flex flex-col">
                <p
                    class="flex flex-wrap items-center gap-x-2 gap-y-2 text-xs text-[#858b8d]"
                >
                    <span>Артикул: {{ product.sku }}</span>
                    <span
                        class="inline-flex items-center rounded-full px-2 py-1 text-[11px] leading-none font-medium"
                        :class="
                            product.stock
                                ? 'bg-[#eaf5ec] text-[#367440]'
                                : 'bg-[#fff4cc] text-[#806000]'
                        "
                        >{{
                            product.stock ? 'В наличии' : 'Нет в наличии'
                        }}</span
                    >
                    <span v-if="product.brand">· {{ product.brand }}</span>
                </p>
                <h1
                    class="mt-2 text-3xl leading-tight font-bold tracking-tight sm:text-[34px]"
                >
                    {{ product.name }}
                </h1>
                <div class="mt-5 rounded-xl border border-[#e0e3e3] p-5">
                    <div class="flex items-start gap-2">
                        <p class="text-3xl font-bold">
                            {{ price(product.price) }} ₽
                        </p>
                        <p
                            v-if="product.oldPrice"
                            class="-translate-y-2 text-sm text-[#878d8f] line-through"
                        >
                            {{ price(product.oldPrice) }} ₽
                        </p>
                    </div>
                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <label class="text-xs font-medium text-[#686f71]"
                            >Количество<input
                                v-model.number="quantity"
                                type="number"
                                min="1"
                                :max="Math.min(product.stock, 99)"
                                :disabled="preview"
                                class="mt-1 block w-24 rounded-md border-[#cfd3d4] text-sm" /></label
                        ><button
                            @click="addToCart"
                            :disabled="
                                preview ||
                                !product.stock ||
                                quantity < 1 ||
                                quantity > product.stock
                            "
                            class="inline-flex h-11 flex-1 items-center justify-center rounded-lg bg-[#F6B51D] px-5 text-sm font-bold text-[#181818] transition hover:bg-[#e3a70e] disabled:cursor-not-allowed disabled:bg-[#d6d9d9]"
                        >
                            {{
                                preview ? 'Предпросмотр' : 'Добавить в корзину'
                            }}
                        </button>
                    </div>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div
                        class="flex items-center gap-3 rounded-lg bg-[#f5f6f4] p-4"
                    >
                        <Truck :size="20" class="text-[#F6B51D]" />
                        <div>
                            <p class="text-xs text-[#737a7c]">Доставка</p>
                            <p class="mt-0.5 text-sm font-semibold">
                                Согласуем при заказе
                            </p>
                        </div>
                    </div>
                    <div
                        class="flex items-center gap-3 rounded-lg bg-[#f5f6f4] p-4"
                    >
                        <PackageCheck :size="20" class="text-[#F6B51D]" />
                        <div>
                            <p class="text-xs text-[#737a7c]">Остаток</p>
                            <p class="mt-0.5 text-sm font-semibold">
                                {{ product.stock }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="mt-6 border-t border-[#e4e6e7] pt-5">
                    <h2 class="text-base font-bold">Описание</h2>
                    <p class="mt-2 text-sm leading-6 text-[#63696c]">
                        {{ product.description }}
                    </p>
                </div>
                <div
                    v-if="product.characteristics?.length"
                    class="mt-6 border-t border-[#e4e6e7] pt-5"
                >
                    <h2 class="text-base font-bold">Характеристики</h2>
                    <dl class="mt-3 divide-y divide-[#e4e6e7]">
                        <div
                            v-for="characteristic in product.characteristics"
                            :key="characteristic.name"
                            class="flex justify-between gap-4 py-2.5 text-sm"
                        >
                            <dt class="text-[#737a7c]">
                                {{ characteristic.name }}
                            </dt>
                            <dd class="text-right font-medium text-[#181818]">
                                {{ characteristic.value
                                }}<span v-if="characteristic.unit">
                                    {{ characteristic.unit }}</span
                                >
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</template>
