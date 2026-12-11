<script lang="ts" setup>
import { usePage } from '@inertiajs/vue3';
import TodayLessonsCard from '@/components/dashboard/TodayLessonsCard.vue';
import type { Lesson } from '@/types/calendar';

const props = defineProps<{
    todayLessons: Lesson[];
}>();
const timezone = usePage().props.auth.user.timezone;
</script>

<template>
    <div class="grid grid-cols-1 content-start gap-4 lg:grid-cols-2 lg:gap-6">
        <TodayLessonsCard :lessons="props.todayLessons" :timezone="timezone" />
    </div>
</template>
