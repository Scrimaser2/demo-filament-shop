<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { PackageCheck, Trash2 } from '@lucide/vue';
import { reactive } from 'vue';
defineProps<{
    items: {
        productId: number;
        name: string;
        slug: string;
        image: string | null;
        priceMinor: number;
        currency: string;
        quantity: number;
        stock: number;
    }[];
    totalMinor: number;
    quantity: number;
}>();
const quantityDrafts = reactive<Record<number, string>>({});
const quantityTimers = new Map<number, ReturnType<typeof setTimeout>>();
const money = (minor: number) =>
    new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(
        minor / 100,
    ) + ' ₽';
const maxQuantity = (stock: number) => Math.max(1, Math.min(99, stock));
const setQuantity = (id: number, quantity: number, stock: number) => {
    if (!Number.isFinite(quantity)) return;

    const normalized = Math.min(
        maxQuantity(stock),
        Math.max(1, Math.trunc(quantity)),
    );
    const timer = quantityTimers.get(id);
    if (timer) clearTimeout(timer);
    quantityTimers.delete(id);
    quantityDrafts[id] = String(normalized);

    router.patch(
        `/cart/items/${id}`,
        { quantity: normalized },
        {
            preserveScroll: true,
            onSuccess: () => delete quantityDrafts[id],
            onError: () => delete quantityDrafts[id],
        },
    );
};
const commitQuantity = (id: number, current: number, stock: number) => {
    const timer = quantityTimers.get(id);
    if (timer) clearTimeout(timer);
    quantityTimers.delete(id);

    const draft = quantityDrafts[id];
    if (draft === undefined) return;
    if (draft.trim() === '' || !Number.isFinite(Number(draft))) {
        delete quantityDrafts[id];
        return;
    }

    const normalized = Math.min(
        maxQuantity(stock),
        Math.max(1, Math.trunc(Number(draft))),
    );
    if (normalized === current) {
        delete quantityDrafts[id];
        return;
    }

    setQuantity(id, normalized, stock);
};
const updateQuantityDraft = (
    id: number,
    current: number,
    stock: number,
    event: Event,
) => {
    const input = event.target as HTMLInputElement;
    quantityDrafts[id] = input.value;

    const timer = quantityTimers.get(id);
    if (timer) clearTimeout(timer);
    quantityTimers.set(
        id,
        setTimeout(() => commitQuantity(id, current, stock), 600),
    );
};
const quantityForActions = (id: number, current: number, stock: number) => {
    const draft = quantityDrafts[id];
    const value = Number(draft);

    return draft !== undefined && Number.isInteger(value) && value >= 1
        ? Math.min(value, maxQuantity(stock))
        : current;
};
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
                    class="grid grid-cols-2 items-center gap-x-4 gap-y-4 rounded-xl border border-[#e1e4e5] bg-[#fbfbfa] p-4 sm:grid-cols-[minmax(0,1fr)_110px_126px_132px_40px] sm:gap-5 sm:p-5"
                >
                    <div
                        class="col-span-2 flex min-w-0 items-center gap-3 sm:col-span-1 sm:gap-4"
                    >
                        <Link
                            :href="`/products/${item.slug}`"
                            class="grid size-16 shrink-0 place-items-center overflow-hidden rounded-lg border border-[#e1e4e5] bg-white sm:size-[72px]"
                            :aria-label="`Открыть товар ${item.name}`"
                        >
                            <img
                                v-if="item.image"
                                :src="item.image"
                                :alt="item.name"
                                class="size-full object-contain p-1.5"
                                loading="lazy"
                            />
                            <PackageCheck
                                v-else
                                :size="22"
                                class="text-[#a5abad]"
                            />
                        </Link>
                        <div class="min-w-0">
                            <Link
                                :href="`/products/${item.slug}`"
                                class="text-[15px] leading-5 font-semibold text-[#181818] hover:underline"
                                >{{ item.name }}</Link
                            >
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 text-xs text-[#686f71]">
                        <span>Цена за шт.</span>
                        <strong class="text-sm font-semibold text-[#303638]">{{
                            money(item.priceMinor)
                        }}</strong>
                    </div>
                    <div class="flex flex-col gap-1 text-xs text-[#686f71]">
                        <span>Количество</span>
                        <div
                            role="group"
                            :aria-label="`Количество товара ${item.name}`"
                            :class="
                                quantityForActions(
                                    item.productId,
                                    item.quantity,
                                    item.stock,
                                ) >= maxQuantity(item.stock)
                                    ? 'border-[#d59b00] bg-[#fff9e8] ring-2 ring-[#f6b51d]/25'
                                    : 'border-[#d5d9da] bg-white'
                            "
                            class="inline-flex h-10 w-[120px] items-stretch overflow-visible rounded-lg border focus-within:border-[#d59b00] focus-within:ring-2 focus-within:ring-[#f6b51d]/30"
                        >
                            <button
                                type="button"
                                @click="
                                    setQuantity(
                                        item.productId,
                                        quantityForActions(
                                            item.productId,
                                            item.quantity,
                                            item.stock,
                                        ) - 1,
                                        item.stock,
                                    )
                                "
                                :disabled="
                                    quantityForActions(
                                        item.productId,
                                        item.quantity,
                                        item.stock,
                                    ) <= 1
                                "
                                :aria-label="`Уменьшить количество ${item.name}`"
                                class="grid w-9 shrink-0 place-items-center rounded-l-lg text-lg text-[#444b4d] transition hover:bg-[#f5f5f3] disabled:cursor-not-allowed disabled:text-[#c4c8c9]"
                            >
                                −
                            </button>
                            <input
                                :value="
                                    quantityDrafts[item.productId] ??
                                    item.quantity
                                "
                                type="number"
                                min="1"
                                :max="maxQuantity(item.stock)"
                                @input="
                                    updateQuantityDraft(
                                        item.productId,
                                        item.quantity,
                                        item.stock,
                                        $event,
                                    )
                                "
                                @change="
                                    commitQuantity(
                                        item.productId,
                                        item.quantity,
                                        item.stock,
                                    )
                                "
                                @keydown.enter.prevent="
                                    commitQuantity(
                                        item.productId,
                                        item.quantity,
                                        item.stock,
                                    )
                                "
                                :aria-label="`Количество товара ${item.name}`"
                                class="min-w-0 flex-1 [appearance:textfield] border-0 bg-transparent p-0 text-center text-sm font-medium text-[#181818] outline-none focus:ring-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                            />
                            <span
                                class="group/stock-tip relative grid shrink-0"
                                :title="
                                    quantityForActions(
                                        item.productId,
                                        item.quantity,
                                        item.stock,
                                    ) >= maxQuantity(item.stock)
                                        ? `В наличии ${maxQuantity(item.stock)} шт.`
                                        : undefined
                                "
                            >
                                <button
                                    type="button"
                                    @click="
                                        setQuantity(
                                            item.productId,
                                            quantityForActions(
                                                item.productId,
                                                item.quantity,
                                                item.stock,
                                            ) + 1,
                                            item.stock,
                                        )
                                    "
                                    :disabled="
                                        quantityForActions(
                                            item.productId,
                                            item.quantity,
                                            item.stock,
                                        ) >= maxQuantity(item.stock)
                                    "
                                    :aria-label="`Увеличить количество ${item.name}`"
                                    class="grid h-10 w-9 place-items-center rounded-r-lg text-lg text-[#444b4d] transition hover:bg-[#f5f5f3] disabled:cursor-not-allowed disabled:text-[#c4c8c9]"
                                >
                                    +
                                </button>
                                <span
                                    v-if="
                                        quantityForActions(
                                            item.productId,
                                            item.quantity,
                                            item.stock,
                                        ) >= maxQuantity(item.stock)
                                    "
                                    role="tooltip"
                                    class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 -translate-x-1/2 rounded-md bg-[#181818] px-2.5 py-1.5 text-[11px] font-medium whitespace-nowrap text-white opacity-0 shadow-lg transition-opacity group-focus-within/stock-tip:opacity-100 group-hover/stock-tip:opacity-100"
                                    >В наличии
                                    {{ maxQuantity(item.stock) }} шт.</span
                                >
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 text-xs text-[#686f71]">
                        <span>Сумма</span>
                        <strong class="text-base font-bold text-[#181818]">{{
                            money(item.priceMinor * item.quantity)
                        }}</strong>
                    </div>
                    <button
                        type="button"
                        @click="remove(item.productId)"
                        class="grid size-10 place-items-center rounded-lg border border-[#e1e4e5] bg-white text-[#777f81] transition hover:border-[#edc4bf] hover:bg-[#fff5f4] hover:text-[#b42318] sm:size-9"
                        :aria-label="`Удалить ${item.name}`"
                        :title="`Удалить ${item.name}`"
                    >
                        <Trash2 :size="16" />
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
