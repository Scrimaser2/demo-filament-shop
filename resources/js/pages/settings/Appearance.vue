<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import Heading from '@/components/Heading.vue';
</script>

<template>
    <Head title="Оформление — Мастерюга" />
    <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
    <div class="mt-5 space-y-6">
        <Heading
            variant="small"
            title="Оформление"
            description="Выберите оформление личного кабинета"
        />
        <AppearanceTabs />
    </div>
    </div>
</template>
