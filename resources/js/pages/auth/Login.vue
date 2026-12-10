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
import AuthBrandLayout from '@/layouts/auth/AuthBrandLayout.vue';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: [
        AuthBrandLayout,
        {
            title: 'Log in to your account',
            description: 'Enter your email and password below to log in.',
        },
    ],
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const demoEmail = 'admin@ribbonedu.com';
const demoPassword = 'RibbonEdu2026!Deploy7x';

/**
 * Populate the login form with the shared demo account.
 */
function fillDemoCredentials(): void {
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    if (email instanceof HTMLInputElement) {
        email.value = demoEmail;
    }

    if (password instanceof HTMLInputElement) {
        password.value = demoPassword;
    }
}
</script>

<template>
    <Head title="Log in" />

    <div
        v-if="status"
        class="mb-5 rounded-lg border border-success/25 bg-success-muted px-4 py-3 text-center text-sm font-medium text-success-muted-foreground"
    >
        {{ status }}
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-2">
            <Label for="email" class="text-sm font-medium">
                Email address
            </Label>
            <Input
                id="email"
                type="email"
                name="email"
                required
                v-focus
                :tabindex="1"
                autocomplete="email"
                placeholder="you@school.example"
                class="h-11"
            />
            <InputError :message="errors.email" />
        </div>

        <div class="grid gap-2">
            <div class="flex items-center justify-between gap-3">
                <Label for="password" class="text-sm font-medium">
                    Password
                </Label>
                <TextLink
                    v-if="canResetPassword"
                    :href="request()"
                    class="text-sm font-medium"
                    :tabindex="5"
                >
                    Forgot password?
                </TextLink>
            </div>
            <PasswordInput
                id="password"
                name="password"
                required
                :tabindex="2"
                autocomplete="current-password"
                placeholder="Enter your password"
                class="h-11"
            />
            <InputError :message="errors.password" />
        </div>

        <Label
            for="remember"
            class="flex w-fit cursor-pointer items-center gap-3 text-sm font-normal text-muted-foreground"
        >
            <Checkbox id="remember" name="remember" :tabindex="3" />
            <span>Keep me signed in</span>
        </Label>

        <Button
            type="submit"
            size="lg"
            class="mt-2 h-11 w-full font-semibold shadow-sm"
            :tabindex="4"
            :disabled="processing"
            data-test="login-button"
        >
            <Spinner v-if="processing" />
            Log in
        </Button>
    </Form>

    <div class="mt-6 rounded-xl border border-dashed bg-muted/40 p-4">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p
                    class="text-xs font-semibold tracking-[0.18em] text-muted-foreground uppercase"
                >
                    Demo access
                </p>
                <p class="mt-1 text-sm text-muted-foreground">
                    Use these details to explore the administrator experience.
                </p>
            </div>

            <Button
                type="button"
                variant="outline"
                size="sm"
                @click="fillDemoCredentials"
            >
                Fill demo login
            </Button>
        </div>

        <dl class="mt-3 space-y-2 text-sm">
            <div class="flex items-center justify-between gap-3">
                <dt class="text-muted-foreground">Email</dt>
                <dd class="font-mono text-xs font-medium">
                    {{ demoEmail }}
                </dd>
            </div>
            <div class="flex items-center justify-between gap-3">
                <dt class="text-muted-foreground">Password</dt>
                <dd class="font-mono text-xs font-medium">
                    {{ demoPassword }}
                </dd>
            </div>
        </dl>
    </div>
</template>
