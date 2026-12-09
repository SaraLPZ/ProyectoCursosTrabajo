<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
<<<<<<< HEAD
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
=======
import InputError from '@/components/InputError.vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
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
<<<<<<< HEAD
import PasskeyVerify from '@/components/PasskeyVerify.vue';

defineOptions({
    layout: {
        title: 'Accede a tu cuenta',
        description:
            'Introduce tu correo y tu contraseña para gestionar las ediciones del centro',
    },
});

withDefaults(
    defineProps<{
        status?: string;
        canResetPassword: boolean;
        // Pásalo en false desde el controlador si las altas son solo internas.
        canRegister?: boolean;
    }>(),
    { canRegister: true },
);

// Aviso de Bloq Mayús: evita contraseñas "incorrectas" por error de teclado.
const bloqMayus = ref(false);

function detectarBloqMayus(event: KeyboardEvent) {
    bloqMayus.value = event.getModifierState?.('CapsLock') ?? false;
}
</script>

<template>
    <Head title="Iniciar sesión" />

    <div
        v-if="status"
        role="status"
        class="mb-4 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-center text-sm font-medium text-green-700 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300"
=======

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your email and password below to log in',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Log in" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-green-600"
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
    >
        {{ status }}
    </div>

    <PasskeyVerify />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
<<<<<<< HEAD
                <Label for="email">Correo electrónico</Label>
=======
                <Label for="email">Email address</Label>
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
<<<<<<< HEAD
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="nombre@ejemplo.es"
=======
                    autofocus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="email@example.com"
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
<<<<<<< HEAD
                    <Label for="password">Contraseña</Label>
=======
                    <Label for="password">Password</Label>
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm"
                        :tabindex="5"
                    >
<<<<<<< HEAD
                        ¿Has olvidado tu contraseña?
                    </TextLink>
                </div>

                <div
                    @keydown="detectarBloqMayus"
                    @keyup="detectarBloqMayus"
                    @focusout="bloqMayus = false"
                >
                    <PasswordInput
                        id="password"
                        name="password"
                        required
                        :tabindex="2"
                        autocomplete="current-password"
                        placeholder="Tu contraseña"
                    />
                </div>

                <p
                    v-if="bloqMayus"
                    role="alert"
                    class="text-sm text-amber-700 dark:text-amber-400"
                >
                    Tienes activado el bloqueo de mayúsculas.
                </p>
=======
                        Forgot your password?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Password"
                />
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center space-x-3">
                    <Checkbox id="remember" name="remember" :tabindex="3" />
<<<<<<< HEAD
                    <span>Mantener la sesión iniciada</span>
=======
                    <span>Remember me</span>
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
                </Label>
            </div>

            <Button
                type="submit"
                class="mt-4 w-full"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
<<<<<<< HEAD
                {{ processing ? 'Accediendo...' : 'Iniciar sesión' }}
            </Button>
        </div>

        <div
            v-if="canRegister"
            class="text-center text-sm text-muted-foreground"
        >
            ¿Todavía no tienes cuenta?
            <TextLink :href="register()" :tabindex="5">Regístrate</TextLink>
=======
                Log in
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Don't have an account?
            <TextLink :href="register()" :tabindex="5">Sign up</TextLink>
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
        </div>
    </Form>
</template>
