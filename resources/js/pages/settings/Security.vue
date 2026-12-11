<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/security';
import type { Props as ManageTwoFactorProps } from '@/components/ManageTwoFactor.vue';
import ManageTwoFactor from '@/components/ManageTwoFactor.vue';

// oxfmt-ignore
type Props = {
    passwordRules: string;
} & ManageTwoFactorProps;

const props = defineProps<Props>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Безопасность аккаунта',
                href: edit(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Безопасность аккаунта — Мастерюга" />

    <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
    <nav class="mt-5 text-sm text-[#737a7c]" aria-label="Навигация">
        <a href="/" class="hover:text-[#8a6400]">Главная</a><span class="mx-2">/</span>
        <a href="/dashboard" class="hover:text-[#8a6400]">Личный кабинет</a><span class="mx-2">/</span>
        <span class="text-[#181818]">Безопасность аккаунта</span>
    </nav>
    <section class="mt-4 rounded-xl border border-[#e5e7e8] bg-[#f2f3f0] px-6 py-7 sm:px-9 sm:py-8">
        <p class="text-sm font-semibold text-[#8a6400]">Ваш аккаунт</p>
        <h1 class="mt-2 text-3xl font-bold tracking-[-.03em]">Безопасность аккаунта</h1>
        <p class="mt-2 text-sm text-[#63696c]">Пароль и способы входа.</p>
    </section>

    <div class="mx-auto mt-6 max-w-3xl space-y-8 pb-4">
        <Heading
            variant="small"
            title="Пароль"
            description="Используйте надёжный пароль для защиты аккаунта"
        />

        <Form
            v-bind="SecurityController.update.form()"
            :options="{
                preserveScroll: true,
            }"
            reset-on-success
            :reset-on-error="[
                'password',
                'password_confirmation',
                'current_password',
            ]"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="current_password">Текущий пароль</Label>
                <PasswordInput
                    id="current_password"
                    name="current_password"
                    class="mt-1 block w-full"
                    autocomplete="current-password"
                    placeholder="Текущий пароль"
                />
                <InputError :message="errors.current_password" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Новый пароль</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    class="mt-1 block w-full"
                    autocomplete="new-password"
                    placeholder="Новый пароль"
                    :passwordrules="props.passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Повторите новый пароль</Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    class="mt-1 block w-full"
                    autocomplete="new-password"
                    placeholder="Повторите новый пароль"
                    :passwordrules="props.passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <div class="flex items-center gap-4">
                <Button
                    :disabled="processing"
                    data-test="update-password-button"
                    >
                    Сохранить пароль
                </Button>
            </div>
        </Form>
    </div>

    <ManageTwoFactor
        :canManageTwoFactor="canManageTwoFactor"
        :requiresConfirmation="requiresConfirmation"
        :twoFactorEnabled="twoFactorEnabled"
    />

    </div>
</template>
