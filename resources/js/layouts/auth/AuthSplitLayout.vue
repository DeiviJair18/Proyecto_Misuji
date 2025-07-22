<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const name = page.props.name;
// eslint-disable-next-line @typescript-eslint/no-unused-vars
const quote = page.props.quote;

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0">
        <div class="relative hidden h-full flex-col bg-muted p-10 text-white lg:flex dark:border-r">
            <img src="/imagenes_Misuji/portada.jpeg" alt="Portada" class="absolute inset-0 w-full h-full object-cover" style="z-index:1;" />
            <div class="absolute inset-0 bg-zinc-900 opacity-70" style="z-index:2;"></div>
            <Link :href="route('home')" class="relative z-20 flex items-center gap-4 text-3xl font-bold drop-shadow-lg">
                <img src="/imagenes_Misuji/logo.png" alt="Misuji Store Logo" class="mr-2 w-16 h-16 object-contain" />
                <span class="text-4xl font-extrabold tracking-wide">Misuji Store</span>
            </Link>
            <div v-if="quote" class="relative z-20 mt-auto">
                <blockquote class="space-y-2">
                    <p class="text-4xl font-extrabold leading-tight drop-shadow-lg">De Japón a tu Hogar, ¡Calidad sin Igual!</p>
                </blockquote>
            </div>
        </div>
        <div class="lg:p-8">
            <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[350px]">
                <div class="flex flex-col space-y-2 text-center">
                    <h1 class="text-xl font-medium tracking-tight" v-if="title">{{ title }}</h1>
                    <p class="text-sm text-muted-foreground" v-if="description">{{ description }}</p>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>