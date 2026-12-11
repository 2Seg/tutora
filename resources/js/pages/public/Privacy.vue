<script lang="ts" setup>
import { Head } from '@inertiajs/vue3';

const lastUpdatedDate = '2026-12-11';
const googleUserDataPolicyUrl = 'https://developers.google.com/terms/api-services-user-data-policy';
const googlePermissionsUrl = 'https://myaccount.google.com/permissions';
const cnilUrl = 'https://www.cnil.fr';

const storedDataKeys = [
    'teacher_account',
    'students',
    'lessons',
    'availabilities',
    'google_email',
    'calendar_id',
    'google_token',
];
const googleUsageKeys = ['read_calendar_list', 'manage_lesson_events'];
</script>

<template>
    <Head :title="$t('privacy.title')" />
    <article class="mx-auto flex w-full max-w-3xl flex-col gap-8 text-sm leading-relaxed">
        <header class="flex flex-col gap-2">
            <h1 class="text-3xl font-semibold tracking-tight">{{ $t('privacy.title') }}</h1>
            <p class="text-muted-foreground">{{ $t('privacy.last_updated', { date: lastUpdatedDate }) }}</p>
        </header>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl font-semibold">{{ $t('privacy.controller.title') }}</h2>
            <p>{{ $t('privacy.controller.body', { name: $t('privacy.controller.name') }) }}</p>
            <p>
                {{ $t('privacy.controller.contact') }}
                <a :href="`mailto:${$t('privacy.controller.email')}`" class="text-primary underline">
                    {{ $t('privacy.controller.email') }}
                </a>
            </p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl font-semibold">{{ $t('privacy.data.title') }}</h2>
            <p>{{ $t('privacy.data.intro') }}</p>
            <ul class="list-disc pl-6">
                <li v-for="key in storedDataKeys" :key="key">{{ $t(`privacy.data.items.${key}`) }}</li>
            </ul>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl font-semibold">{{ $t('privacy.google.title') }}</h2>
            <p>{{ $t('privacy.google.intro') }}</p>
            <ul class="list-disc pl-6">
                <li v-for="key in googleUsageKeys" :key="key">{{ $t(`privacy.google.items.${key}`) }}</li>
            </ul>
            <p>{{ $t('privacy.google.nothing_else') }}</p>
            <p>{{ $t('privacy.google.no_sharing') }}</p>
            <p>
                {{ $t('privacy.google.limited_use_before') }}
                <a :href="googleUserDataPolicyUrl" class="text-primary underline" rel="noopener" target="_blank">
                    {{ $t('privacy.google.limited_use_link') }}</a
                >{{ $t('privacy.google.limited_use_after') }}
            </p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl font-semibold">{{ $t('privacy.hosting.title') }}</h2>
            <p>{{ $t('privacy.hosting.body') }}</p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl font-semibold">{{ $t('privacy.retention.title') }}</h2>
            <p>{{ $t('privacy.retention.body') }}</p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl font-semibold">{{ $t('privacy.disconnect.title') }}</h2>
            <p>
                {{ $t('privacy.disconnect.body') }}
                <a :href="googlePermissionsUrl" class="text-primary underline" rel="noopener" target="_blank">
                    myaccount.google.com/permissions</a
                >.
            </p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl font-semibold">{{ $t('privacy.rights.title') }}</h2>
            <p>{{ $t('privacy.rights.body') }}</p>
            <p>
                {{ $t('privacy.rights.complaint') }}
                <a :href="cnilUrl" class="text-primary underline" rel="noopener" target="_blank">www.cnil.fr</a>.
            </p>
        </section>
    </article>
</template>
