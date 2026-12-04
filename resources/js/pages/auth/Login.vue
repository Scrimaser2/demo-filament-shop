<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import PasskeyVerify from '@/components/PasskeyVerify.vue';

defineOptions({
    layout: {
        title: 'Войти в личный кабинет',
        description: 'Войдите, чтобы управлять данными аккаунта и оформлять покупки в магазине Крепко.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Вход в личный кабинет — Крепко" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-green-600"
    >
        {{ status }}
    </div>

    <PasskeyVerify
        label="Войти с ключом доступа"
        loading-label="Проверяем ключ доступа…"
        separator="или войдите по электронной почте"
        button-class="!border-[#c9cdcf] !bg-white !text-[#181818] hover:!bg-[#F4F4F4]"
    />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="email" class="text-[#181818]">Электронная почта</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="email@example.com"
                    class="!bg-white !text-[#181818] placeholder:!text-[#858b8d]"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password" class="text-[#181818]">Пароль</Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm !text-[#8a6400] hover:!text-[#765500]"
                        :tabindex="5"
                    >
                        Забыли пароль?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Пароль"
                    class="!bg-white !text-[#181818] placeholder:!text-[#858b8d]"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center space-x-3">
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>Запомнить меня</span>
                </Label>
            </div>

            <Button
                type="submit"
                class="mt-4 w-full bg-[#F6B51D] text-[#181818] hover:bg-[#e3a70e]"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Войти
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Нет аккаунта?
            <TextLink
                :href="register()"
                :tabindex="5"
                class="!text-[#8a6400] hover:!text-[#765500]"
                >Зарегистрироваться</TextLink
            >
        </div>
    </Form>
</template>
