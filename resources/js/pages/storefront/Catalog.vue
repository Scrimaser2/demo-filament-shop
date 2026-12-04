<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Search, ChevronLeft, ChevronRight } from '@lucide/vue';
import ProductCard, {
    type Product,
} from '@/components/storefront/ProductCard.vue';

const props = defineProps<{
    categories: {
        id: number;
        name: string;
        slug: string;
        description: string;
    }[];
    products: Product[];
    pagination: {
        total: number;
        currentPage: number;
        lastPage: number;
        perPage: number;
    };
    filters: { category: string; q: string; sort: string };
}>();
const queryText = ref(props.filters.q);
const query = (updates: Record<string, string>) => {
    const params: Record<string, string | undefined> = {
        category: props.filters.category || undefined,
        q: props.filters.q || undefined,
        sort: props.filters.sort || undefined,
        ...updates,
    };

    if (!Object.hasOwn(updates, 'page')) {
        delete params.page;
    }

    return router.get('/catalog', params, {
        preserveState: true,
        replace: true,
    });
};
const changeSort = (event: Event) =>
    query({ sort: (event.target as HTMLSelectElement).value });
const pageNumbers = computed(() => {
    const start = Math.max(
        1,
        Math.min(props.pagination.currentPage - 2, props.pagination.lastPage - 4),
    );
    const end = Math.min(props.pagination.lastPage, start + 4);

    return Array.from({ length: end - start + 1 }, (_, index) => start + index);
});
const firstVisibleItem = computed(() =>
    props.products.length
        ? (props.pagination.currentPage - 1) * props.pagination.perPage + 1
        : 0,
);
const lastVisibleItem = computed(
    () => firstVisibleItem.value + props.products.length - 1,
);
</script>

<template>
    <Head title="Каталог строительных материалов" />
    <div class="mx-auto max-w-[1320px] px-4 py-6 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-1.5 text-xs text-[#737a7c]">
            <Link href="/" class="hover:text-[#8a6400]">Главная</Link
            ><ChevronRight :size="14" /><span>Каталог</span>
        </nav>
        <div
            class="mt-4 flex flex-col justify-between gap-4 border-b border-[#e4e6e7] pb-5 sm:flex-row sm:items-end"
        >
            <div>
                <h1 class="text-3xl font-bold tracking-tight sm:text-[34px]">
                    Каталог товаров
                </h1>
                <p class="mt-2 text-sm text-[#707779]">
                    Материалы и инструменты для строительства и ремонта
                </p>
            </div>
            <form
                @submit.prevent="query({ q: queryText })"
                class="flex h-11 w-full items-center overflow-hidden rounded-lg border border-[#c9cdcf] focus-within:border-[#F6B51D] sm:max-w-[390px]"
            >
                <input
                    v-model="queryText"
                    placeholder="Поиск по названию или артикулу"
                    class="h-full min-w-0 flex-1 border-0 px-3 text-sm outline-none focus:ring-0"
                /><button
                    aria-label="Искать"
                    class="grid h-full w-11 shrink-0 place-items-center bg-[#f2f3f1]"
                >
                    <Search :size="18" />
                </button>
            </form>
        </div>
        <div class="mt-5 flex gap-2 overflow-x-auto pb-2 lg:hidden">
            <button
                @click="query({ category: '' })"
                class="shrink-0 rounded-full border px-4 py-2 text-xs font-semibold"
                :class="
                    !filters.category
                        ? 'border-[#F6B51D] bg-[#fff8df] text-[#181818]'
                        : 'border-[#dfe2e2]'
                "
            >
                Все товары</button
            ><button
                v-for="category in categories"
                :key="category.id"
                @click="query({ category: category.slug })"
                class="shrink-0 rounded-full border px-4 py-2 text-xs font-semibold"
                :class="
                    filters.category === category.slug
                        ? 'border-[#F6B51D] bg-[#fff8df] text-[#181818]'
                        : 'border-[#dfe2e2]'
                "
            >
                {{ category.name }}
            </button>
        </div>
        <div class="mt-5 grid gap-6 lg:grid-cols-[230px_1fr]">
            <aside class="hidden lg:block">
                <div class="rounded-lg border border-[#e2e4e5] p-4">
                    <h2 class="text-sm font-bold">Категории</h2>
                    <nav class="mt-3 grid gap-0.5">
                        <Link
                            href="/catalog"
                            class="rounded-md px-2.5 py-2 text-sm"
                            :class="
                                !filters.category
                                    ? 'bg-[#fff4ed] font-semibold text-[#cf511f]'
                                    : 'hover:bg-[#f5f6f4]'
                            "
                            >Все товары</Link
                        ><Link
                            v-for="category in categories"
                            :key="category.id"
                            :href="`/catalog?category=${category.slug}`"
                            class="rounded-md px-2.5 py-2 text-sm"
                            :class="
                                filters.category === category.slug
                                    ? 'bg-[#fff4ed] font-semibold text-[#cf511f]'
                                    : 'hover:bg-[#f5f6f4]'
                            "
                            >{{ category.name }}</Link
                        >
                    </nav>
                </div>
                <div class="mt-4 rounded-lg bg-[#f5f6f4] p-4">
                    <p class="text-sm font-semibold">Нужна помощь с выбором?</p>
                    <p class="mt-1 text-xs leading-5 text-[#737a7c]">
                        Подскажем по материалам и доставке на объект.
                    </p>
                    <a
                        href="tel:+78005553535"
                        class="mt-3 inline-block text-sm font-bold text-[#ce501e]"
                        >8 800 555-35-35</a
                    >
                </div>
            </aside>
            <section class="min-w-0">
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e4e6e7] pb-3"
                >
                    <p class="text-sm text-[#656c6e]">
                        Найдено:
                        <strong class="text-[#181818]">{{ pagination.total }}</strong>
                    </p>
                    <label
                        class="flex items-center gap-2 text-xs text-[#6d7476]"
                        >Сортировка<select
                            :value="filters.sort"
                            @change="changeSort"
                            class="rounded-md border-[#d6d9da] bg-white py-2 pr-7 pl-2 text-xs text-[#181818]"
                        >
                            <option value="popular">Сначала популярные</option>
                            <option value="price_asc">Сначала дешевле</option>
                            <option value="price_desc">Сначала дороже</option>
                        </select></label
                    >
                </div>
                <div
                    v-if="products.length"
                    class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4"
                >
                    <ProductCard
                        v-for="product in products"
                        :key="product.id"
                        :product="product"
                    />
                </div>
                <div
                    v-if="pagination.lastPage > 1"
                    class="mt-6 flex flex-col gap-4 border-t border-[#e4e6e7] pt-5 sm:flex-row sm:items-center sm:justify-between"
                >
                    <p class="text-sm text-[#687073]">
                        Показаны {{ firstVisibleItem }}–{{ lastVisibleItem }} из {{ pagination.total }} товаров
                    </p>
                    <nav class="flex flex-wrap items-center gap-1.5" aria-label="Страницы каталога">
                        <button
                            type="button"
                            :disabled="pagination.currentPage <= 1"
                            @click="query({ page: String(pagination.currentPage - 1) })"
                            class="inline-flex h-9 items-center gap-1 rounded-md border border-[#d9ddde] px-2.5 text-sm font-medium hover:border-[#F6B51D] disabled:cursor-not-allowed disabled:opacity-40"
                        >
                            <ChevronLeft :size="16" /> Назад
                        </button>
                        <button
                            v-for="pageNumber in pageNumbers"
                            :key="pageNumber"
                            type="button"
                            :aria-current="pageNumber === pagination.currentPage ? 'page' : undefined"
                            @click="query({ page: String(pageNumber) })"
                            class="grid size-9 place-items-center rounded-md border text-sm font-semibold"
                            :class="pageNumber === pagination.currentPage
                                ? 'border-[#F6B51D] bg-[#F6B51D] text-[#181818]'
                                : 'border-[#d9ddde] hover:border-[#F6B51D]'"
                        >
                            {{ pageNumber }}
                        </button>
                        <button
                            type="button"
                            :disabled="pagination.currentPage >= pagination.lastPage"
                            @click="query({ page: String(pagination.currentPage + 1) })"
                            class="inline-flex h-9 items-center gap-1 rounded-md border border-[#d9ddde] px-2.5 text-sm font-medium hover:border-[#F6B51D] disabled:cursor-not-allowed disabled:opacity-40"
                        >
                            Далее <ChevronRight :size="16" />
                        </button>
                    </nav>
                </div>
                <div
                    v-else
                    class="mt-5 rounded-lg border border-[#e2e4e5] px-6 py-16 text-center"
                >
                    <Search :size="28" class="mx-auto text-[#8a9092]" />
                    <h2 class="mt-4 text-lg font-bold">Товары не найдены</h2>
                    <p class="mt-1 text-sm text-[#737a7c]">
                        Измените поисковый запрос или выберите другую категорию.
                    </p>
                    <Link
                        href="/catalog"
                        class="mt-4 inline-flex rounded-lg bg-[#F6B51D] px-4 py-2.5 text-sm font-bold text-[#181818]"
                        >Показать весь каталог</Link
                    >
                </div>
            </section>
        </div>
    </div>
</template>
