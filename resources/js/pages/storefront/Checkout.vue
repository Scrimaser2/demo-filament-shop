<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
const props = defineProps<{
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
    checkoutKey: string;
}>();
const form = useForm({
    checkout_key: props.checkoutKey,
    name: '',
    email: '',
    phone: '',
    address: '',
    order: '',
});
const money = (minor: number) =>
    new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(
        minor / 100,
    ) + ' ₽';
const submit = () => form.post('/checkout');
</script>

<template>
    <Head title="Оформление заказа" />
    <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
        <p class="text-xs font-bold tracking-[.2em] text-[#71834f] uppercase">
            Последний шаг
        </p>
        <h1 class="mt-2 text-4xl font-black tracking-tight md:text-5xl">
            Оформление заказа
        </h1>
        <div class="mt-9 grid gap-8 lg:grid-cols-[1fr_380px]">
            <form
                @submit.prevent="submit"
                class="rounded-3xl bg-white p-6 md:p-9"
            >
                <h2 class="text-xl font-bold">Куда доставить?</h2>
                <div
                    v-if="form.errors.order"
                    class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700"
                >
                    {{ form.errors.order }}
                </div>
                <div class="mt-6 grid gap-5 md:grid-cols-2">
                    <label class="text-sm font-semibold"
                        >Имя и фамилия<input
                            v-model="form.name"
                            autocomplete="name"
                            class="mt-2 w-full rounded-xl border-black/10 bg-[#f7f7f4] px-4 py-3 font-normal"
                        /><span
                            v-if="form.errors.name"
                            class="mt-1 block text-xs text-red-600"
                            >{{ form.errors.name }}</span
                        ></label
                    >
                    <label class="text-sm font-semibold"
                        >Телефон<input
                            v-model="form.phone"
                            autocomplete="tel"
                            type="tel"
                            class="mt-2 w-full rounded-xl border-black/10 bg-[#f7f7f4] px-4 py-3 font-normal"
                        /><span
                            v-if="form.errors.phone"
                            class="mt-1 block text-xs text-red-600"
                            >{{ form.errors.phone }}</span
                        ></label
                    >
                    <label class="text-sm font-semibold"
                        >Электронная почта<input
                            v-model="form.email"
                            autocomplete="email"
                            type="email"
                            class="mt-2 w-full rounded-xl border-black/10 bg-[#f7f7f4] px-4 py-3 font-normal"
                        /><span
                            v-if="form.errors.email"
                            class="mt-1 block text-xs text-red-600"
                            >{{ form.errors.email }}</span
                        ></label
                    >
                    <label class="text-sm font-semibold md:col-span-2"
                        >Адрес или объект доставки<textarea
                            v-model="form.address"
                            autocomplete="street-address"
                            rows="3"
                            class="mt-2 w-full rounded-xl border-black/10 bg-[#f7f7f4] px-4 py-3 font-normal"
                            placeholder="Город, улица, дом, подъезд или название объекта"
                        /><span
                            v-if="form.errors.address"
                            class="mt-1 block text-xs text-red-600"
                            >{{ form.errors.address }}</span
                        ></label
                    >
                </div>
                <p class="mt-5 text-xs leading-5 text-[#777]">
                    Оплата при получении. После подтверждения менеджер свяжется
                    с вами и согласует дату доставки.
                </p>
                <button
                    :disabled="form.processing"
                    class="mt-7 rounded-lg bg-[#F6B51D] px-8 py-4 text-sm font-bold text-[#181818] hover:bg-[#e3a70e] disabled:opacity-50"
                >
                    {{ form.processing ? 'Оформляем…' : 'Подтвердить заказ' }}
                </button>
            </form>
            <aside class="h-fit rounded-3xl bg-[#181818] p-7 text-white">
                <h2 class="text-lg font-bold">Ваш заказ</h2>
                <ul class="mt-5 space-y-4 border-b border-white/15 pb-5">
                    <li
                        v-for="item in items"
                        :key="item.productId"
                        class="flex justify-between gap-4 text-sm"
                    >
                        <span class="text-white/75"
                            >{{ item.name }} × {{ item.quantity }}</span
                        ><strong class="shrink-0">{{
                            money(item.priceMinor * item.quantity)
                        }}</strong>
                    </li>
                </ul>
                <div class="mt-5 flex justify-between">
                    <span class="text-white/65">Товары</span
                    ><strong>{{ money(totalMinor) }}</strong>
                </div>
                <div class="mt-2 flex justify-between">
                    <span class="text-white/65">Доставка</span
                    ><span class="text-sm">Согласуем</span>
                </div>
                <div
                    class="mt-5 flex justify-between border-t border-white/15 pt-5 text-xl"
                >
                    <strong>Итого</strong
                    ><strong>{{ money(totalMinor) }}</strong>
                </div>
                <Link
                    href="/cart"
                    class="mt-5 block text-xs text-white/60 underline underline-offset-4"
                    >← Вернуться в корзину</Link
                >
            </aside>
        </div>
    </section>
</template>
