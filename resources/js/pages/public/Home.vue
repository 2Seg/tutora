<script lang="ts" setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { CalendarDays, CalendarSync, LayoutDashboard, LogIn, MousePointerClick } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { Card, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { show as showLogin } from '@/routes/auth';
import { dashboard } from '@/routes/teacher';

const user = usePage().props.auth.user;

const features = [
    { key: 'booking', icon: MousePointerClick },
    { key: 'calendar', icon: CalendarDays },
    { key: 'google_calendar', icon: CalendarSync },
];
</script>

<template>
    <Head :title="$t('home.title')" />
    <div class="mx-auto flex w-full max-w-4xl flex-col items-center gap-10 text-center">
        <section class="flex flex-col items-center gap-4">
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ $t('home.title') }}</h1>
            <p class="max-w-2xl text-muted-foreground">{{ $t('home.subtitle') }}</p>
            <Button v-if="user" as-child>
                <Link :href="dashboard()">
                    {{ $t('home.dashboard') }}
                    <LayoutDashboard />
                </Link>
            </Button>
            <Button v-else as-child>
                <Link :href="showLogin()">
                    {{ $t('home.login') }}
                    <LogIn />
                </Link>
            </Button>
        </section>

        <section class="grid w-full grid-cols-1 gap-4 text-left sm:grid-cols-3">
            <Card v-for="feature in features" :key="feature.key">
                <CardHeader>
                    <component :is="feature.icon" class="text-primary" />
                    <CardTitle>{{ $t(`home.features.${feature.key}.title`) }}</CardTitle>
                    <CardDescription>{{ $t(`home.features.${feature.key}.description`) }}</CardDescription>
                </CardHeader>
            </Card>
        </section>
    </div>
</template>
