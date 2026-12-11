<script setup lang="ts">
import { ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ShoppingCart } from '@lucide/vue';
import { catalogProductImageStyle } from '@/lib/catalogProductImage';
import { addProductToCart } from '@/lib/cartToast';

export type Product = {
    id: number;
    name: string;
    slug: string;
    sku: string;
    description: string;
    category: string;
    price: number;
    oldPrice: number | null;
    stock: number;
    image: string | null;
    images?: string[];
    featured: boolean;
    brand?: string | null;
    characteristics?: { name: string; value: string; unit: string | null }[];
};

const props = withDefaults(
    defineProps<{
        product: Product;
        imageRatio?: 'landscape' | 'square';
    }>(),
    { imageRatio: 'landscape' },
);
const imageFailed = ref(false);
const price = (minor: number) =>
    new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(
        minor / 100,
    );
const addToCart = (productId: number) =>
    addProductToCart(productId, 1, props.product.name);
watch(
    () => props.product.id,
    () => {
        imageFailed.value = false;
    },
);
</script>

<template>
    <article
        class="flex h-full flex-col overflow-hidden rounded-lg border border-[#e1e4e5] bg-white transition hover:border-[#c5c9ca] hover:shadow-md"
    >
        <Link :href="`/products/${product.slug}`" class="block">
            <div
                class="relative grid place-items-center overflow-hidden bg-white"
                :class="imageRatio === 'square' ? 'aspect-square' : 'h-40 sm:h-48'"
            >
                <span
                    v-if="product.oldPrice"
                    class="absolute top-2.5 left-2.5 z-10 rounded bg-[#d9372b] px-2 py-1 text-[11px] font-bold text-white"
                    >Выгодно</span
                >
                <img
                    v-if="product.image && !imageFailed"
                    :src="product.image"
                    :alt="product.name"
                    class="size-full object-contain p-3"
                    loading="lazy"
                    @error="imageFailed = true"
                />
                <div
                    v-else
                    class="size-full"
                    :style="catalogProductImageStyle(product)"
                    role="img"
                    :aria-label="product.name"
                ></div>
            </div>
            <div class="px-3 pt-3 pb-2 sm:px-4">
                <p class="text-[11px] text-[#858b8d]">
                    {{ product.category }} · {{ product.sku }}
                </p>
                <h3
                    class="mt-1 min-h-10 text-sm leading-5 font-medium text-[#181818] hover:text-[#8a6400]"
                >
                    {{ product.name }}
                </h3>
            </div>
        </Link>
        <div class="mt-auto px-3 pb-3 sm:px-4 sm:pb-4">
            <p
                class="mb-1 text-xs"
                :class="product.stock ? 'text-[#4d8052]' : 'text-[#858b8d]'"
            >
                <span
                    class="mr-1.5 inline-block size-1.5 rounded-full bg-current"
                ></span
                >{{ product.stock ? 'В наличии' : 'Под заказ' }}
            </p>
            <div class="flex items-end justify-between gap-2">
                <div>
                    <p
                        v-if="product.oldPrice"
                        class="text-xs text-[#8a8e90] line-through"
                    >
                        {{ price(product.oldPrice) }} ₽
                    </p>
                    <p class="text-xl leading-6 font-bold">
                        {{ price(product.price) }} ₽
                    </p>
                </div>
                <button
                    type="button"
                    :disabled="!product.stock"
                    @click="addToCart(product.id)"
                    class="grid size-10 shrink-0 place-items-center rounded-lg bg-[#F6B51D] text-[#181818] transition hover:bg-[#e3a70e] disabled:cursor-not-allowed disabled:bg-[#d6d9d9]"
                    :aria-label="`Добавить ${product.name} в корзину`"
                >
                    <ShoppingCart :size="18" />
                </button>
            </div>
        </div>
    </article>
</template>
