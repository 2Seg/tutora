<script lang="ts" setup>
import { Head } from '@inertiajs/vue3';
import UserNavigationMenu from '@/components/user/UserNavigationMenu.vue';
import AppLogo from '@/components/shared/AppLogo.vue';
import ProfileMenu from '@/components/user/UserMenu.vue';
import MainHeader from '@/components/shared/MainHeader.vue';
import { useUserNavigation } from '@/composables/navigation/useUserNavigation';
import { Toaster } from '@/components/ui/sonner';
import { dashboard } from '@/routes/teacher';

const { current } = useUserNavigation();
</script>

<template>
    <Head :title="current?.label" />
    <div class="flex min-h-dvh flex-col lg:h-dvh">
        <header class="flex items-center justify-between gap-4 px-4 pt-3 pb-1 sm:px-6">
            <div class="flex items-center gap-8">
                <AppLogo :href="dashboard()" compact-on-mobile />
                <UserNavigationMenu></UserNavigationMenu>
            </div>
            <ProfileMenu></ProfileMenu>
        </header>

        <section v-if="current" class="px-2 py-2">
            <MainHeader :description="current.description" :title="current.title" />
        </section>

        <main class="flex flex-1 flex-col px-4 pb-6 sm:px-6 lg:min-h-0 lg:overflow-y-auto">
            <slot />
        </main>

        <Toaster close-button close-button-position="top-right" position="top-center" />
    </div>
</template>
