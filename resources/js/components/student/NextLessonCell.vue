<script lang="ts" setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { formatShortDateTime } from '@/lib/calendar-event';
import type { NextLesson } from '@/types/Student';

const props = defineProps<{ nextLesson?: NextLesson | null }>();
const timezone = usePage().props.auth.user.timezone;
const startsAt = computed(() => props.nextLesson && formatShortDateTime(props.nextLesson.startsAt, timezone));
</script>

<template>
    <p v-if="startsAt" class="text-sm">{{ startsAt }}</p>
</template>
