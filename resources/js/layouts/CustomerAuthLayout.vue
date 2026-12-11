<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import BrandLogo from '@/components/storefront/BrandLogo.vue';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="min-h-svh bg-[#F4F4F4] px-4 py-8 text-[#181818] sm:px-6 sm:py-12">
        <div class="mx-auto max-w-[480px]">
            <Link href="/" class="inline-flex items-center gap-2.5" aria-label="Мастерюга — главная">
                <BrandLogo descriptor />
            </Link>

            <main class="mt-8 rounded-xl border border-[#e1e4e5] bg-white p-6 shadow-sm sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[.08em] text-[#8a6400]">Личный кабинет покупателя</p>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">{{ title }}</h1>
                <p class="mt-2 text-sm leading-6 text-[#687073]">{{ description }}</p>
                <div class="mt-7"><slot /></div>
            </main>

            <Link href="/" class="mx-auto mt-5 flex w-fit items-center gap-1.5 text-sm text-[#687073] hover:text-[#8a6400]">
                <ArrowLeft :size="15" /> Вернуться в магазин
            </Link>
        </div>
    </div>
</template>
