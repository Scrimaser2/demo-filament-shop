<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ChevronRight, PackageCheck, Truck } from '@lucide/vue';
import { ref } from 'vue';
import type { Product } from '@/components/storefront/ProductCard.vue';
import { catalogProductImageStyle } from '@/lib/catalogProductImage';

const props = defineProps<{ product: Product }>();
const quantity = ref(1);
const photoFailed = ref(false);
const price = (minor: number) =>
    new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(
        minor / 100,
    );
const addToCart = () =>
    router.post(
        '/cart/items',
        { product_id: props.product.id, quantity: quantity.value },
        { preserveScroll: true },
    );
</script>

<template>
    <Head :title="`${product.name} — Крепко`"
        ><meta name="description" :content="product.description"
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
                class="grid min-h-[330px] place-items-center overflow-hidden rounded-xl border border-[#e5e7e8] bg-white sm:min-h-[470px]"
            >
                <img
                    v-if="product.image && !photoFailed"
                    :src="product.image"
                    :alt="product.name"
                    class="size-full max-h-[560px] object-contain p-8"
                    @error="photoFailed = true"
                />
                <div v-else class="size-full" :style="catalogProductImageStyle(product)" role="img" :aria-label="product.name"></div>
            </div>
            <div class="flex flex-col">
                <p class="text-xs text-[#858b8d]">
                    Артикул: {{ product.sku }}<span v-if="product.brand"> · {{ product.brand }}</span>
                </p>
                <h1
                    class="mt-2 text-3xl leading-tight font-bold tracking-tight sm:text-[34px]"
                >
                    {{ product.name }}
                </h1>
                <p class="mt-3 text-sm leading-6 text-[#63696c]">
                    {{ product.description }}
                </p>
                <div
                    class="mt-5 flex items-center gap-2 border-y border-[#e4e6e7] py-3 text-sm"
                >
                    <span
                        class="inline-block size-2 rounded-full"
                        :class="product.stock ? 'bg-[#4b9957]' : 'bg-[#93999a]'"
                    /><span
                        :class="
                            product.stock ? 'text-[#367440]' : 'text-[#737a7c]'
                        "
                        >{{
                            product.stock
                                ? `В наличии: ${product.stock}`
                                : 'Нет в наличии'
                        }}</span
                    >
                </div>
                <div class="mt-5 rounded-xl border border-[#e0e3e3] p-5">
                    <p
                        v-if="product.oldPrice"
                        class="text-sm text-[#878d8f] line-through"
                    >
                        {{ price(product.oldPrice) }} ₽
                    </p>
                    <p class="mt-0.5 text-3xl font-bold">
                        {{ price(product.price) }} ₽
                    </p>
                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <label class="text-xs font-medium text-[#686f71]"
                            >Количество<input
                                v-model.number="quantity"
                                type="number"
                                min="1"
                                :max="Math.min(product.stock, 99)"
                                class="mt-1 block w-24 rounded-md border-[#cfd3d4] text-sm" /></label
                        ><button
                            @click="addToCart"
                            :disabled="
                                !product.stock ||
                                quantity < 1 ||
                                quantity > product.stock
                            "
                            class="inline-flex h-11 flex-1 items-center justify-center rounded-lg bg-[#F6B51D] px-5 text-sm font-bold text-[#181818] transition hover:bg-[#e3a70e] disabled:cursor-not-allowed disabled:bg-[#d6d9d9]"
                        >
                            Добавить в корзину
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
                        {{ product.description }} Подходит для строительных и
                        ремонтных работ. Перед началом работ ознакомьтесь с
                        рекомендациями производителя.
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
                            <dt class="text-[#737a7c]">{{ characteristic.name }}</dt>
                            <dd class="text-right font-medium text-[#181818]">
                                {{ characteristic.value }}<span v-if="characteristic.unit"> {{ characteristic.unit }}</span>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</template>
