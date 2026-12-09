<script setup lang="ts">
<<<<<<< HEAD
import { usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const name = usePage().props.name;
=======
import AppLogoIcon from '@/components/AppLogoIcon.vue';
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
</script>

<template>
    <div
        class="flex aspect-square size-8 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground"
    >
        <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
    </div>
    <div class="ml-1 grid flex-1 text-left text-sm">
<<<<<<< HEAD
        <span class="mb-0.5 truncate leading-tight font-semibold">{{
            name
        }}</span>
=======
        <span class="mb-0.5 truncate leading-tight font-semibold"
            >Laravel Starter Kit</span
        >
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
    </div>
</template>
