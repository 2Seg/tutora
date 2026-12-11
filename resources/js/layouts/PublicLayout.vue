<script lang="ts" setup>
import { Link } from '@inertiajs/vue3';
import AppLogo from '@/components/shared/AppLogo.vue';
import { privacy } from '@/routes';
</script>

<template>
    <div class="flex min-h-dvh flex-col">
        <header class="flex items-center justify-between gap-4 px-4 pt-3 pb-1 sm:px-6">
            <AppLogo />
        </header>

        <main class="flex flex-1 flex-col px-4 py-4 sm:px-6">
            <slot />
        </main>

        <footer
            class="flex flex-wrap items-center justify-center gap-4 px-4 py-6 text-sm text-muted-foreground sm:px-6"
        >
            <span>© {{ new Date().getFullYear() }} Tutora</span>
            <Link :href="privacy()" class="hover:text-foreground hover:underline">{{ $t('privacy.footer_link') }}</Link>
        </footer>
    </div>
</template>
