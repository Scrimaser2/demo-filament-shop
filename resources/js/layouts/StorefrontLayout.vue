<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    Search,
    MapPin,
    Truck,
    UserRound,
    ShoppingCart,
    Menu,
} from '@lucide/vue';
import BrandLogo from '@/components/storefront/BrandLogo.vue';

const page = usePage();
const user = computed(() => page.props.auth.user ?? null);
const cartQuantity = computed(() => Number(page.props.cartQuantity ?? 0));
</script>

<template>
    <div class="min-h-screen bg-white text-[#181818]">
        <div class="bg-[#181818] text-[#f4f4f4]">
            <div
                class="mx-auto flex max-w-[1320px] items-center justify-between px-4 py-2 text-xs sm:px-6 lg:px-8"
            >
                <div class="flex items-center gap-5">
                    <span class="inline-flex items-center gap-1.5"
                        ><MapPin :size="14" /> Москва</span
                    ><span class="hidden sm:inline">Доставка и самовывоз</span
                    ><span class="hidden md:inline">Для профессионалов</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="hidden sm:inline"
                        >Ежедневно с 9:00 до 20:00</span
                    ><a
                        href="tel:+78005553535"
                        class="font-semibold text-white"
                        >8 800 555-35-35</a
                    >
                </div>
            </div>
        </div>
        <header class="border-b border-[#e5e7e8] bg-white">
            <div
                class="mx-auto flex max-w-[1320px] items-center gap-4 px-4 py-4 sm:px-6 lg:gap-8 lg:px-8"
            >
                <Link
                    href="/"
                    class="flex shrink-0 items-center gap-2.5"
                    aria-label="Крепко — главная"
                    ><BrandLogo descriptor
                /></Link
                >
                <Link
                    href="/catalog"
                    class="hidden h-11 shrink-0 items-center gap-2 rounded-lg bg-[#F6B51D] px-4 text-sm font-bold text-[#181818] transition hover:bg-[#e3a70e] md:inline-flex"
                    ><Menu :size="18" /> Каталог</Link
                >
                <form
                    action="/catalog"
                    method="get"
                    class="flex h-11 min-w-0 flex-1 items-center overflow-hidden rounded-lg border border-[#c9cdcf] focus-within:border-[#F6B51D] focus-within:ring-2 focus-within:ring-[#F6B51D]/25"
                >
                    <input
                        name="q"
                        placeholder="Найти товар, бренд или артикул"
                        class="h-full min-w-0 flex-1 border-0 px-4 text-sm outline-none focus:ring-0"
                    /><button
                        aria-label="Искать"
                        class="grid h-full w-12 shrink-0 place-items-center bg-[#f2f3f1] text-[#3d4244] hover:bg-[#e8e9e7]"
                    >
                        <Search :size="19" />
                    </button>
                </form>
                <div class="flex shrink-0 items-center gap-2 sm:gap-4">
                    <Link
                        :href="user ? '/dashboard' : '/login'"
                        class="hidden items-center gap-2 text-sm hover:text-[#8a6400] sm:flex"
                        :aria-label="user ? 'Личный кабинет' : 'Войти в личный кабинет'"
                        ><UserRound :size="20" /><span>{{ user ? 'Личный кабинет' : 'Войти' }}</span></Link
                    ><Link
                        href="/cart"
                        class="relative flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-semibold hover:bg-[#f5f5f3]"
                        :aria-label="cartQuantity ? `Корзина, товаров: ${cartQuantity}` : 'Корзина'"
                        ><ShoppingCart :size="21" /><span
                            class="hidden sm:inline"
                            >Корзина</span
                        ><span
                            v-if="cartQuantity > 0"
                            class="absolute -right-1 -top-1 grid min-h-5 min-w-5 place-items-center rounded-full bg-[#F6B51D] px-1 text-[11px] leading-none font-bold text-[#181818] ring-2 ring-white"
                            aria-hidden="true"
                            >{{ cartQuantity > 99 ? '99+' : cartQuantity }}</span
                        ></Link
                    >
                </div>
            </div>
            <nav
                class="mx-auto hidden max-w-[1320px] items-center gap-7 overflow-x-auto px-4 pb-3 text-sm sm:px-6 md:flex lg:px-8"
            >
                <Link
                    href="/catalog?category=building-materials"
                    class="whitespace-nowrap hover:text-[#8a6400]"
                    >Стройматериалы</Link
                ><Link
                    href="/catalog?category=dry-mixes"
                    class="whitespace-nowrap hover:text-[#8a6400]"
                    >Сухие смеси</Link
                ><Link
                    href="/catalog?category=paints"
                    class="whitespace-nowrap hover:text-[#8a6400]"
                    >Краски и грунтовки</Link
                ><Link
                    href="/catalog?category=tools"
                    class="whitespace-nowrap hover:text-[#8a6400]"
                    >Инструменты</Link
                ><Link
                    href="/catalog?category=fasteners"
                    class="whitespace-nowrap hover:text-[#8a6400]"
                    >Крепеж</Link
                ><Link
                    href="/catalog?category=insulation"
                    class="whitespace-nowrap hover:text-[#8a6400]"
                    >Теплоизоляция</Link
                ><a
                    href="#delivery"
                    class="whitespace-nowrap text-[#646a6c] hover:text-[#8a6400]"
                    >Доставка</a
                >
            </nav>
        </header>
        <main><slot /></main>
        <footer class="mt-16 border-t border-[#303030] bg-[#181818] text-white">
            <div
                class="mx-auto grid max-w-[1320px] gap-8 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8"
            >
                <div>
                    <Link href="/" aria-label="Крепко — главная"><BrandLogo inverse descriptor compact /></Link>
                    <p class="mt-3 text-sm font-semibold text-[#F6B51D]">Строй на совесть.</p>
                    <p class="mt-2 max-w-xs text-sm leading-6 text-[#b8b8b8]">
                        Строительные материалы для дома, ремонта и
                        профессиональных объектов.
                    </p>
                </div>
                <div>
                    <h2 class="text-sm font-bold">Покупателям</h2>
                    <div class="mt-3 grid gap-2 text-sm text-[#b8b8b8]">
                        <Link href="/catalog">Каталог товаров</Link
                        ><a href="#delivery">Доставка и самовывоз</a
                        ><a href="tel:+78005553535">8 800 555-35-35</a>
                    </div>
                </div>
                <div id="delivery">
                    <h2 class="text-sm font-bold">Доставка на объект</h2>
                    <p class="mt-3 text-sm leading-6 text-[#b8b8b8]">
                        Комплектуем заказ и согласуем удобное время доставки при
                        оформлении.
                    </p>
                </div>
            </div>
            <div
                class="border-t border-[#303030] px-4 py-4 text-center text-xs text-[#b8b8b8]"
            >
                © 2026 Крепко. Демонстрационный магазин строительных материалов.
            </div>
        </footer>
    </div>
</template>
