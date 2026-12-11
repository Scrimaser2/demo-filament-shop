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
    <span class="inline-flex shrink-0 flex-col items-start">
        <span :class="inverse ? 'rounded-md bg-white px-1.5 py-1' : ''">
            <img
                src="/images/brand/masteryuga-logo.png"
                alt=""
                class="block h-auto"
                :class="compact ? 'w-[146px] sm:w-[164px]' : 'w-[164px] sm:w-[196px]'"
            />
        </span>
        <span
            v-if="descriptor"
            class="mt-1 whitespace-nowrap text-[8px] font-semibold tracking-[.16em]"
            :class="inverse ? 'text-[#b8b8b8]' : 'text-[#777777]'"
            >СТРОИТЕЛЬНЫЙ ГИПЕРМАРКЕТ</span
        >
    </span>
</template>
