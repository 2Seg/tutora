<script lang="ts" setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { formatEventSchedule } from '@/lib/calendar-event';
import type { NextLesson } from '@/types/Student';

const props = defineProps<{ nextLesson?: NextLesson | null }>();
const timezone = usePage().props.auth.user.timezone;
const schedule = computed(() => props.nextLesson && formatEventSchedule(props.nextLesson, timezone));
</script>

<template>
    <p v-if="schedule" class="text-sm">{{ schedule.day }} · {{ schedule.timeRange }}</p>
</template>
