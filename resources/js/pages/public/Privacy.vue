<script lang="ts" setup>
import { Head, usePage } from '@inertiajs/vue3';

const { teacherName, contactEmail } = usePage().props.tutora;

const lastUpdatedDate = '2026-12-11';
const cnilUrl = 'https://www.cnil.fr';
const googleUserDataPolicyUrl = 'https://developers.google.com/terms/api-services-user-data-policy';

const collectedDataKeys = ['identity', 'lessons'];
</script>

<template>
    <Head :title="$t('privacy.title')" />
    <article class="mx-auto flex w-full max-w-3xl flex-col gap-8 text-sm leading-relaxed">
        <header class="flex flex-col gap-2">
            <h1 class="text-3xl tracking-tight">{{ $t('privacy.title') }}</h1>
            <p class="text-muted-foreground">{{ $t('privacy.last_updated', { date: lastUpdatedDate }) }}</p>
        </header>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl">{{ $t('privacy.controller.title') }}</h2>
            <p>{{ $t('privacy.controller.body', { name: teacherName }) }}</p>
            <p>
                {{ $t('privacy.controller.contact') }}
                <a :href="`mailto:${contactEmail}`" class="text-primary underline">
                    {{ contactEmail }}
                </a>
            </p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl">{{ $t('privacy.data.title') }}</h2>
            <p>{{ $t('privacy.data.intro') }}</p>
            <ul class="list-disc pl-6">
                <li v-for="key in collectedDataKeys" :key="key">{{ $t(`privacy.data.items.${key}`) }}</li>
            </ul>
            <p>{{ $t('privacy.data.no_sharing') }}</p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl">{{ $t('privacy.google.title') }}</h2>
            <p>{{ $t('privacy.google.body') }}</p>
            <p>
                {{ $t('privacy.google.limited_use_before') }}
                <a :href="googleUserDataPolicyUrl" class="text-primary underline" rel="noopener" target="_blank">
                    {{ $t('privacy.google.limited_use_link') }}</a>{{ $t('privacy.google.limited_use_after') }}
            </p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl">{{ $t('privacy.hosting.title') }}</h2>
            <p>{{ $t('privacy.hosting.body') }}</p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl">{{ $t('privacy.retention.title') }}</h2>
            <p>{{ $t('privacy.retention.body') }}</p>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="text-xl">{{ $t('privacy.rights.title') }}</h2>
            <p>{{ $t('privacy.rights.body') }}</p>
            <p>
                {{ $t('privacy.rights.complaint') }}
                <a :href="cnilUrl" class="text-primary underline" rel="noopener" target="_blank">www.cnil.fr</a>.
            </p>
        </section>
    </article>
</template>
