<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
defineProps<{
    order: {
        number: string;
        customerName: string;
        email: string;
        phone: string;
        address: string;
        totalMinor: number;
        lines: {
            name: string;
            sku: string;
            unit: string;
            priceMinor: number;
            quantity: number;
        }[];
    };
}>();
const money = (minor: number) =>
    new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(
        minor / 100,
    ) + ' ₽';
</script>

<template>
    <Head :title="`Заказ ${order.number}`" />
    <section class="mx-auto max-w-3xl px-5 py-16 text-center">
        <div
            class="mx-auto grid size-16 place-items-center rounded-full bg-[#F6B51D] text-3xl text-[#181818]"
        >
            ✓
        </div>
        <p
            class="mt-7 text-xs font-bold tracking-[.2em] text-[#71834f] uppercase"
        >
            Заказ принят
        </p>
        <h1 class="mt-2 text-4xl font-black tracking-tight">
            Спасибо, {{ order.customerName }}!
        </h1>
        <p class="mt-3 text-sm text-[#74776f]">
            Номер заказа
            <strong class="text-[#20231f]">{{ order.number }}</strong>. Мы
            позвоним на {{ order.phone }}, чтобы подтвердить доставку.
        </p>
        <div class="mt-9 rounded-3xl bg-white p-6 text-left md:p-8">
            <div class="flex justify-between border-b border-black/10 pb-4">
                <h2 class="font-bold">Состав заказа</h2>
                <span class="text-sm font-semibold">{{
                    money(order.totalMinor)
                }}</span>
            </div>
            <div
                v-for="line in order.lines"
                :key="line.sku"
                class="flex justify-between gap-4 border-b border-black/5 py-4 text-sm"
            >
                <span
                    >{{ line.name }} × {{ line.quantity }} {{ line.unit }}</span
                ><strong>{{ money(line.priceMinor * line.quantity) }}</strong>
            </div>
            <div class="mt-6 text-sm">
                <p class="font-semibold">Адрес доставки</p>
                <p class="mt-1 text-[#777]">{{ order.address }}</p>
                <p class="mt-4 text-[#777]">
                    Подтверждение отправим на {{ order.email }}
                </p>
            </div>
        </div>
        <Link
            href="/catalog"
            class="mt-8 inline-flex rounded-lg bg-[#F6B51D] px-7 py-4 text-sm font-bold text-[#181818] hover:bg-[#e3a70e]"
            >Вернуться в магазин ↗</Link
        >
    </section>
</template>
