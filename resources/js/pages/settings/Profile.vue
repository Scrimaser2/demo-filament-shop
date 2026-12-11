<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import InputError from '@/components/InputError.vue';
import { send } from '@/routes/verification';

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head title="Личные данные — Мастерюга" />
    <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
        <nav class="mt-5 text-sm text-[#737a7c]" aria-label="Навигация">
            <Link href="/" class="hover:text-[#8a6400]">Главная</Link><span class="mx-2">/</span>
            <Link href="/dashboard" class="hover:text-[#8a6400]">Личный кабинет</Link><span class="mx-2">/</span>
            <span class="text-[#181818]">Личные данные</span>
        </nav>
        <section class="mt-4 rounded-xl border border-[#e5e7e8] bg-[#f2f3f0] px-6 py-7 sm:px-9 sm:py-8">
            <p class="text-sm font-semibold text-[#8a6400]">Ваш аккаунт</p>
            <h1 class="mt-2 text-3xl font-bold tracking-[-.03em]">Личные данные</h1>
            <p class="mt-2 text-sm text-[#63696c]">Обновите имя и адрес электронной почты.</p>
        </section>
        <div class="mx-auto mt-6 max-w-3xl space-y-6">
            <section class="rounded-xl border border-[#e5e7e8] bg-white p-5 sm:p-7">
                <Form v-bind="ProfileController.update.form()" class="space-y-5" v-slot="{ errors, processing }">
                    <div class="grid gap-2">
                        <label for="name" class="text-sm font-semibold">Имя</label>
                        <input id="name" name="name" :default-value="user.name" required autocomplete="name" placeholder="Ваше имя" class="h-11 w-full rounded-lg border border-[#c9cdcf] bg-white px-3 text-sm text-[#181818] outline-none focus:border-[#F6B51D] focus:ring-2 focus:ring-[#F6B51D]/25" />
                        <InputError :message="errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <label for="email" class="text-sm font-semibold">Электронная почта</label>
                        <input id="email" type="email" name="email" :default-value="user.email" required autocomplete="username" placeholder="name@example.com" class="h-11 w-full rounded-lg border border-[#c9cdcf] bg-white px-3 text-sm text-[#181818] outline-none focus:border-[#F6B51D] focus:ring-2 focus:ring-[#F6B51D]/25" />
                        <InputError :message="errors.email" />
                    </div>
                    <div v-if="page.props.mustVerifyEmail && !user.email_verified_at" class="text-sm text-[#687073]">
                        Адрес электронной почты не подтверждён.
                        <Link :href="send()" as="button" class="font-semibold text-[#8a6400] underline">Отправить письмо повторно</Link>
                        <p v-if="page.props.status === 'verification-link-sent'" class="mt-2 font-medium text-green-700">Новое письмо со ссылкой отправлено.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button :disabled="processing" class="rounded-lg bg-[#F6B51D] px-5 py-3 text-sm font-bold text-[#181818] transition hover:bg-[#e3a70e] disabled:opacity-60">{{ processing ? 'Сохранение…' : 'Сохранить данные' }}</button>
                        <Link href="/dashboard" class="text-sm font-semibold text-[#687073] hover:text-[#8a6400]">Назад в кабинет</Link>
                    </div>
                </Form>
            </section>
            <DeleteUser />
        </div>
    </div>
</template>
