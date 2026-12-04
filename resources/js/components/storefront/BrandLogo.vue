<script setup lang="ts">
withDefaults(
    defineProps<{
        inverse?: boolean;
        descriptor?: boolean;
        compact?: boolean;
    }>(),
    {
        inverse: false,
        descriptor: false,
        compact: false,
    },
);
</script>

<template>
    <span class="inline-flex shrink-0 items-center gap-2.5">
        <svg
            viewBox="0 0 82 100"
            aria-hidden="true"
            class="h-10 w-9 shrink-0"
        >
            <path fill="#F6B51D" d="M0 0h50l32 32-32 33H0l32-33z" />
            <path fill="#F6B51D" d="M0 69h50l32 31H0z" />
        </svg>
        <span class="flex min-w-0 flex-col">
            <span
                class="font-black leading-none tracking-[-.055em]"
                :class="[
                    compact ? 'text-[19px]' : 'text-[22px]',
                    inverse ? 'text-white' : 'text-[#181818]',
                ]"
                >КРЕПКО</span
            >
            <span
                v-if="descriptor"
                class="mt-1 whitespace-nowrap text-[8px] font-semibold tracking-[.16em]"
                :class="inverse ? 'text-[#b8b8b8]' : 'text-[#777777]'"
                >СТРОИТЕЛЬНЫЙ ГИПЕРМАРКЕТ</span
            >
        </span>
    </span>
</template>
