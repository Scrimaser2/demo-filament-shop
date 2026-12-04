<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, ShieldCheck, UserRound } from '@lucide/vue';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head title="Личный кабинет — Крепко" />
    <div class="mx-auto max-w-[1080px] px-4 py-8 sm:px-6 lg:px-8">
        <p class="text-sm text-[#737a7c]">Крепко / Личный кабинет</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Личный кабинет</h1>
                <p class="mt-2 text-sm text-[#687073]">
                    Здравствуйте, {{ user.name }}. Здесь можно управлять личными данными и безопасностью аккаунта.
                </p>
            </div>
            <Link
                href="/logout"
                method="post"
                as="button"
                class="rounded-lg border border-[#d9ddde] px-4 py-2.5 text-sm font-semibold hover:border-[#F6B51D] hover:text-[#8a6400]"
            >
                Выйти
            </Link>
        </div>

        <section class="mt-7 grid gap-4 md:grid-cols-2">
            <Link
                href="/settings/profile"
                class="group rounded-xl border border-[#e1e4e5] bg-white p-5 transition hover:border-[#F6B51D] hover:shadow-sm"
            >
                <div class="flex items-start gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-[#fff8df] text-[#8a6400]">
                        <UserRound :size="21" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-bold">Личные данные</h2>
                        <p class="mt-1 text-sm text-[#687073]">{{ user.name }}</p>
                        <p class="mt-0.5 break-all text-sm text-[#687073]">{{ user.email }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-[#8a6400]">
                            Изменить профиль <ArrowRight :size="15" class="transition group-hover:translate-x-0.5" />
                        </span>
                    </div>
                </div>
            </Link>

            <Link
                href="/settings/security"
                class="group rounded-xl border border-[#e1e4e5] bg-white p-5 transition hover:border-[#F6B51D] hover:shadow-sm"
            >
                <div class="flex items-start gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-[#f2f4f1] text-[#4c7550]">
                        <ShieldCheck :size="21" />
                    </span>
                    <div>
                        <h2 class="font-bold">Безопасность аккаунта</h2>
                        <p class="mt-1 text-sm text-[#687073]">Пароль и способы входа</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-[#8a6400]">
                            Настроить безопасность <ArrowRight :size="15" class="transition group-hover:translate-x-0.5" />
                        </span>
                    </div>
                </div>
            </Link>
        </section>

        <section class="mt-6 rounded-xl bg-[#F4F4F4] p-5 sm:p-6">
            <h2 class="font-bold">Нужны строительные материалы?</h2>
            <p class="mt-1 text-sm text-[#687073]">Перейдите в каталог, чтобы найти товары и оформить заказ.</p>
            <Link
                href="/catalog"
                class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#F6B51D] px-4 py-2.5 text-sm font-bold text-[#181818] transition hover:bg-[#e3a70e]"
            >
                Открыть каталог <ArrowRight :size="16" />
            </Link>
        </section>
    </div>
</template>
