<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
defineProps<{
    items: {
        productId: number;
        name: string;
        slug: string;
        priceMinor: number;
        currency: string;
        unit: string;
        quantity: number;
    }[];
    totalMinor: number;
    quantity: number;
}>();
const money = (minor: number) =>
    new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(
        minor / 100,
    ) + ' ₽';
const update = (id: number, event: Event) =>
    router.patch(
        `/cart/items/${id}`,
        { quantity: Number((event.target as HTMLInputElement).value) },
        { preserveScroll: true },
    );
const remove = (id: number) =>
    router.delete(`/cart/items/${id}`, { preserveScroll: true });
</script>

<template>
    <Head title="Корзина" />
    <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
        <p class="text-xs font-bold tracking-[.2em] text-[#8a6400] uppercase">
            Проверьте заказ
        </p>
        <h1 class="mt-2 text-4xl font-black tracking-tight md:text-5xl">
            Корзина
            <span class="text-lg font-medium text-[#888]"
                >({{ quantity }})</span
            >
        </h1>
        <div
            v-if="items.length"
            class="mt-9 grid gap-8 lg:grid-cols-[1fr_350px]"
        >
            <div class="space-y-3">
                <article
                    v-for="item in items"
                    :key="item.productId"
                    class="flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-white p-5 md:flex-nowrap"
                >
                    <div class="min-w-0 flex-1">
                        <Link
                            :href="`/products/${item.slug}`"
                            class="font-bold hover:underline"
                            >{{ item.name }}</Link
                        >
                        <p class="mt-1 text-xs text-[#888]">
                            {{ money(item.priceMinor) }} / {{ item.unit }}
                        </p>
                    </div>
                    <label class="flex items-center gap-2 text-xs text-[#777]"
                        >Кол-во
                        <input
                            :value="item.quantity"
                            type="number"
                            min="1"
                            max="99"
                            @change="update(item.productId, $event)"
                            class="w-20 rounded-lg border-black/10 bg-[#f7f7f4] text-sm" /></label
                    ><strong class="w-28 text-right">{{
                        money(item.priceMinor * item.quantity)
                    }}</strong
                    ><button
                        type="button"
                        @click="remove(item.productId)"
                        class="text-sm text-[#999] hover:text-red-600"
                        aria-label="Удалить"
                    >
                        ×
                    </button>
                </article>
            </div>
            <aside class="h-fit rounded-3xl bg-[#181818] p-7 text-white">
                <p class="text-sm text-white/60">Итого без доставки</p>
                <p class="mt-2 text-3xl font-black">{{ money(totalMinor) }}</p>
                <p class="mt-3 text-xs leading-5 text-white/50">
                    Стоимость доставки рассчитаем при оформлении заказа.
                </p>
                <Link
                    href="/checkout"
                    class="mt-7 block w-full rounded-lg bg-[#F6B51D] px-6 py-4 text-center text-sm font-bold text-[#181818] hover:bg-[#e3a70e]"
                    >Перейти к оформлению ↗</Link
                ><Link
                    href="/catalog"
                    class="mt-5 block text-center text-xs text-white/60 underline underline-offset-4"
                    >Продолжить покупки</Link
                >
            </aside>
        </div>
        <div v-else class="mt-9 rounded-3xl bg-white px-6 py-20 text-center">
            <div class="text-5xl">⌑</div>
            <h2 class="mt-5 text-2xl font-bold">Корзина пока пуста</h2>
            <p class="mt-2 text-sm text-[#777]">
                Выберите материалы для своего проекта.
            </p>
            <Link
                href="/catalog"
                class="mt-6 inline-flex rounded-lg bg-[#F6B51D] px-6 py-3 text-sm font-bold text-[#181818] hover:bg-[#e3a70e]"
                >Перейти в каталог</Link
            >
        </div>
    </section>
</template>
