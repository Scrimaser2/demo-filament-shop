<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, BadgeCheck, PackageCheck, Truck } from '@lucide/vue';
import ProductCard, {
    type Product,
} from '@/components/storefront/ProductCard.vue';

defineProps<{
    categories: {
        id: number;
        name: string;
        slug: string;
        description: string;
    }[];
    products: Product[];
}>();

const heroImage = '/images/construction-delivery-v2.png';
</script>

<template>
    <Head title="Строительные материалы — купить с доставкой" />
    <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
        <section
            class="mt-5 grid overflow-hidden rounded-xl border border-[#e5e7e8] bg-[#f2f3f0] lg:grid-cols-[minmax(0,45fr)_minmax(0,55fr)]"
        >
            <div
                class="flex flex-col items-start justify-center px-6 py-8 sm:px-10 lg:px-8 xl:px-12 xl:py-10"
            >
                <p class="text-sm font-semibold text-[#8a6400]">
                    Строй на совесть.
                </p>
                <h1
                    class="mt-3 max-w-xl text-3xl leading-tight font-bold tracking-[-.03em] sm:text-4xl xl:text-[42px]"
                >
                    Всё для строительства и ремонта — в одном магазине
                </h1>
                <p
                    class="mt-4 max-w-lg text-sm leading-6 text-[#63696c] sm:text-base"
                >
                    Цемент, смеси, инструмент и крепёж. Поможем собрать заказ и
                    доставим на объект.
                </p>
                <Link
                    href="/catalog"
                    class="mt-6 inline-flex items-center gap-3 rounded-lg bg-[#F6B51D] px-5 py-3 text-sm font-bold text-[#181818] transition hover:bg-[#e3a70e]"
                    >Перейти в каталог <ArrowRight :size="17"
                /></Link>
                <div class="mt-5 rounded-lg bg-white px-4 py-3">
                    <p class="text-xs text-[#687073]">Заказ для стройки?</p>
                    <p class="mt-0.5 text-sm font-bold">
                        Поможем рассчитать материалы
                    </p>
                </div>
            </div>
            <div class="relative min-w-0 lg:min-h-[350px]">
                <img
                    :src="heroImage"
                    alt="Строительные работы на объекте"
                    width="1672"
                    height="941"
                    class="block h-auto w-full lg:absolute lg:inset-0 lg:h-full lg:object-cover lg:object-[65%_center]"
                />
            </div>
        </section>

        <section
            class="mt-5 grid grid-cols-1 divide-y divide-[#e7e8e7] rounded-xl border border-[#e7e8e7] bg-white sm:grid-cols-3 sm:divide-x sm:divide-y-0"
        >
            <div class="flex items-center gap-3 px-5 py-4">
                <Truck :size="22" class="shrink-0 text-[#F6B51D]" />
                <div>
                    <p class="text-sm font-semibold">Доставка на объект</p>
                    <p class="mt-0.5 text-xs text-[#737a7c]">
                        Подберём удобное время
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3 px-5 py-4">
                <PackageCheck :size="22" class="shrink-0 text-[#F6B51D]" />
                <div>
                    <p class="text-sm font-semibold">Товары в наличии</p>
                    <p class="mt-0.5 text-xs text-[#737a7c]">
                        Показываем остатки
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3 px-5 py-4">
                <BadgeCheck :size="22" class="shrink-0 text-[#F6B51D]" />
                <div>
                    <p class="text-sm font-semibold">Понятные цены</p>
                    <p class="mt-0.5 text-xs text-[#737a7c]">
                        За штуку, мешок или метр
                    </p>
                </div>
            </div>
        </section>

        <section class="mt-10 sm:mt-12">
            <div class="mb-5 flex items-end justify-between">
                <div>
                    <p class="text-sm text-[#757b7d]">Выберите нужный раздел</p>
                    <h2
                        class="mt-1 text-2xl font-bold tracking-tight sm:text-[28px]"
                    >
                        Категории товаров
                    </h2>
                </div>
                <Link
                    href="/catalog"
                    class="hidden items-center gap-1 text-sm font-semibold text-[#8a6400] sm:inline-flex"
                    >Все категории <ArrowRight :size="16"
                /></Link>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                <Link
                    v-for="(category, index) in categories"
                    :key="category.id"
                    :href="`/catalog?category=${category.slug}`"
                    class="group overflow-hidden rounded-xl border border-[#e5e7e8] bg-white transition hover:border-[#F6B51D] hover:shadow-sm"
                >
                    <div
                        class="category-image aspect-square overflow-hidden"
                        :class="`category-image-${index}`"
                        role="img"
                        :aria-label="category.name"
                    ></div>
                    <div
                        class="flex min-h-[58px] items-center justify-between gap-2 px-3 py-2.5"
                    >
                        <h3 class="text-sm leading-5 font-semibold">
                            {{ category.name }}
                        </h3>
                        <ArrowRight
                            :size="15"
                            class="shrink-0 text-[#92989a] transition group-hover:translate-x-0.5 group-hover:text-[#F6B51D]"
                        />
                    </div>
                </Link>
            </div>
        </section>

        <section class="mt-10 sm:mt-12">
            <div class="mb-5 flex items-end justify-between">
                <div>
                    <p class="text-sm text-[#757b7d]">Часто выбирают</p>
                    <h2
                        class="mt-1 text-2xl font-bold tracking-tight sm:text-[28px]"
                    >
                        Популярные товары
                    </h2>
                </div>
                <Link
                    href="/catalog"
                    class="inline-flex items-center gap-1 text-sm font-semibold text-[#8a6400]"
                    >Весь каталог <ArrowRight :size="16"
                /></Link>
            </div>
            <div
                v-if="products.length"
                class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4"
            >
                <ProductCard
                    v-for="product in products"
                    :key="product.id"
                    :product="product"
                    image-ratio="square"
                />
            </div>
            <div
                v-else
                class="rounded-xl border border-[#e5e7e8] bg-[#f8f9f7] px-6 py-10 text-center"
            >
                <p class="text-sm text-[#687073]">
                    Товары появятся здесь после наполнения каталога.
                </p>
                <Link
                    href="/catalog"
                    class="mt-3 inline-flex text-sm font-semibold text-[#8a6400]"
                    >Перейти в каталог</Link
                >
            </div>
        </section>

        <section
            id="delivery"
            class="mt-10 grid gap-5 rounded-xl bg-[#181818] p-6 text-white sm:grid-cols-[1fr_auto] sm:items-center sm:px-8 sm:py-7"
        >
            <div>
                <h2 class="text-xl font-bold">
                    Доставим материалы прямо на объект
                </h2>
                <p class="mt-1 text-sm text-[#b8b8b8]">
                    Оставьте заказ — менеджер уточнит наличие, адрес и стоимость
                    доставки.
                </p>
            </div>
            <a
                href="tel:+78005553535"
                class="inline-flex w-fit rounded-lg bg-[#F6B51D] px-5 py-3 text-sm font-bold text-[#181818] hover:bg-[#e3a70e]"
                >8 800 555-35-35</a
            >
        </section>
    </div>
</template>

<style scoped>
.category-image {
    background-image: url('/images/catalog-products-sheet.jpg');
    background-size: 300% 200%;
    transition: filter .2s ease;
}
.group:hover .category-image { filter: brightness(.96); }
.category-image-0 { background-position: 0 0; }
.category-image-1 { background-position: 50% 0; }
.category-image-2 { background-position: 100% 0; }
.category-image-3 { background-position: 0 100%; }
.category-image-4 { background-position: 50% 100%; }
.category-image-5 { background-position: 100% 100%; }
</style>
