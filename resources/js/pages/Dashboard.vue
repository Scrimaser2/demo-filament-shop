<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, ShieldCheck, UserRound, Package, LifeBuoy } from '@lucide/vue';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head title="Личный кабинет — Мастерюга" />
    <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
        <nav class="mt-5 text-sm text-[#737a7c]" aria-label="Навигация">
            <Link href="/" class="hover:text-[#8a6400]">Главная</Link>
            <span class="mx-2">/</span><span class="text-[#181818]">Личный кабинет</span>
        </nav>

        <section class="mt-4 grid overflow-hidden rounded-xl border border-[#e5e7e8] bg-[#f2f3f0] lg:grid-cols-[minmax(0,1fr)_340px]">
            <div class="flex flex-col items-start justify-center px-6 py-8 sm:px-9 sm:py-10">
                <p class="text-sm font-semibold text-[#8a6400]">Мастерюга · для покупателей</p>
                <h1 class="mt-2 text-3xl font-bold tracking-[-.03em] sm:text-4xl">Личный кабинет</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-[#63696c] sm:text-base">
                    Здравствуйте, {{ user.name }}. Здесь можно управлять личными данными и безопасностью аккаунта.
                </p>
                <Link href="/catalog" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#F6B51D] px-5 py-3 text-sm font-bold text-[#181818] transition hover:bg-[#e3a70e]">
                    Перейти в каталог <ArrowRight :size="17" />
                </Link>
            </div>
            <div class="hidden items-center justify-center bg-[#181818] p-8 text-white lg:flex">
                <div class="w-full max-w-[230px] rounded-xl border border-white/10 bg-white/[.06] p-5">
                    <div class="grid size-12 place-items-center rounded-lg bg-[#F6B51D] text-[#181818]"><UserRound :size="24" /></div>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-[#F6B51D]">Ваш аккаунт</p>
                    <p class="mt-1 truncate text-lg font-bold">{{ user.name }}</p>
                    <p class="mt-1 truncate text-sm text-[#b8b8b8]">{{ user.email }}</p>
                </div>
            </div>
        </section>

        <section class="mt-8">
            <div class="mb-4">
                <p class="text-sm text-[#757b7d]">Настройки и покупки</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight">Управление аккаунтом</h2>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <Link href="/settings/profile" class="group rounded-xl border border-[#e5e7e8] bg-white p-5 transition hover:border-[#F6B51D] hover:shadow-sm sm:p-6">
                    <div class="flex items-start gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-[#fff4cf] text-[#8a6400]"><UserRound :size="22" /></span>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold">Личные данные</h3>
                            <p class="mt-1 text-sm text-[#687073]">Имя и адрес электронной почты</p>
                            <p class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-[#8a6400]">Изменить профиль <ArrowRight :size="15" class="transition group-hover:translate-x-0.5" /></p>
                        </div>
                    </div>
                </Link>
                <Link href="/settings/security" class="group rounded-xl border border-[#e5e7e8] bg-white p-5 transition hover:border-[#F6B51D] hover:shadow-sm sm:p-6">
                    <div class="flex items-start gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-[#f2f3f0] text-[#4c7550]"><ShieldCheck :size="22" /></span>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold">Безопасность аккаунта</h3>
                            <p class="mt-1 text-sm text-[#687073]">Пароль и способы входа</p>
                            <p class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-[#8a6400]">Настроить безопасность <ArrowRight :size="15" class="transition group-hover:translate-x-0.5" /></p>
                        </div>
                    </div>
                </Link>
                <div class="rounded-xl border border-[#e5e7e8] bg-white p-5 sm:p-6">
                    <div class="flex items-start gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-[#f2f3f0] text-[#4c7550]"><Package :size="22" /></span>
                        <div><h3 class="font-bold">Материалы для объекта</h3><p class="mt-1 text-sm leading-5 text-[#687073]">Подберите строительные материалы в каталоге и оформите заказ с доставкой.</p><Link href="/catalog" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-[#8a6400]">Выбрать товары <ArrowRight :size="15" /></Link></div>
                    </div>
                </div>
                <div class="rounded-xl border border-[#e5e7e8] bg-white p-5 sm:p-6">
                    <div class="flex items-start gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-[#f2f3f0] text-[#4c7550]"><LifeBuoy :size="22" /></span>
                        <div><h3 class="font-bold">Помощь с заказом</h3><p class="mt-1 text-sm text-[#687073]">Подскажем по наличию, доставке и подбору материалов.</p><a href="tel:+78005553535" class="mt-4 inline-flex text-sm font-semibold text-[#8a6400]">8 800 555-35-35</a></div>
                    </div>
                </div>
            </div>
        </section>

        <div class="mt-6 flex justify-end pb-2">
            <Link href="/logout" method="post" as="button" class="rounded-lg border border-[#d9ddde] px-4 py-2.5 text-sm font-semibold transition hover:border-[#F6B51D] hover:text-[#8a6400]">Выйти из аккаунта</Link>
        </div>
    </div>
</template>
