<script lang="ts" setup>
import { useEventListener, useIntervalFn, useNow } from '@vueuse/core';
import { getActiveLanguage } from 'laravel-vue-i18n';
import { computed, ref } from 'vue';
import Event from '@/components/shared/calendar/Event.vue';
import EventPopover from '@/components/shared/calendar/EventPopover.vue';
import { Card, CardAction, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { CALENDAR_TIME_ZONE, toDate, toWallClock } from '@/lib/calendar-utils';
import type { Lesson } from '@/types/calendar';

const props = defineProps<{
    lessons: Lesson[];
    timezone: string;
}>();

const list = ref<HTMLElement | null>(null);
const selectedLessonId = ref<Lesson['id'] | null>(null);

const now = useNow({ scheduler: (tick) => useIntervalFn(tick, 60_000) });
const zonedNow = computed(() => toWallClock(now.value, props.timezone));

const zonedLessons = computed<Lesson[]>(() =>
    props.lessons.map((lesson) => ({
        ...lesson,
        startsAt: toWallClock(toDate(lesson.startsAt), props.timezone),
        endsAt: toWallClock(toDate(lesson.endsAt), props.timezone),
    })),
);
const selectedLesson = computed(
    () => zonedLessons.value.find((lesson) => lesson.id === selectedLessonId.value) ?? null,
);

const formats = computed(() => {
    const locale = getActiveLanguage().replace('_', '-');
    return {
        time: new Intl.DateTimeFormat(locale, {
            hour: '2-digit',
            minute: '2-digit',
            hourCycle: 'h23',
            timeZone: CALENDAR_TIME_ZONE,
        }),
        weekday: new Intl.DateTimeFormat(locale, { weekday: 'short', timeZone: CALENDAR_TIME_ZONE }),
    };
});

const formatRange = (lesson: Lesson) => formats.value.time.formatRange(toDate(lesson.startsAt), toDate(lesson.endsAt));
const isPast = (lesson: Lesson) => toDate(lesson.endsAt).getTime() < zonedNow.value.getTime();

useEventListener(window, 'pointerdown', (e) => {
    if (document.body.style.pointerEvents === 'none') return;
    if (!(e.target as HTMLElement).closest('[data-event], [data-keep-draft]')) selectedLessonId.value = null;
});
useEventListener(window, 'keydown', (e) => {
    if (e.key === 'Escape') selectedLessonId.value = null;
});
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ $t('dashboard.today_lessons.title') }}</CardTitle>
            <CardAction v-if="zonedLessons.length" class="text-2xl leading-none font-bold text-primary">
                {{ zonedLessons.length }}
            </CardAction>
        </CardHeader>

        <CardContent class="grid grid-cols-[auto_1fr] gap-6">
            <div class="flex flex-col justify-center items-center">
                <span class="text-2xl font-semibold">{{ zonedNow.getUTCDate() }}</span>
                <span class="text-sm text-muted-foreground capitalize">{{ formats.weekday.format(zonedNow) }}</span>
            </div>

            <div
                ref="list"
                class="-m-1.5 flex h-[calc(4*2.75rem+3*0.5rem+0.75rem)] min-w-0 flex-col gap-2 overflow-y-auto p-1.5"
            >
                <Event
                    v-for="lesson in zonedLessons"
                    :key="lesson.id"
                    :event="lesson"
                    :is-past="isPast(lesson)"
                    :is-selected="lesson.id === selectedLessonId"
                    :range="formatRange(lesson)"
                    class="h-11 w-full shrink-0 scale-100!"
                    is-compact
                    @click="selectedLessonId = lesson.id"
                />
                <p v-if="!zonedLessons.length" class="m-auto text-sm text-muted-foreground">
                    {{ $t('dashboard.today_lessons.empty') }}
                </p>
            </div>
        </CardContent>
    </Card>

    <EventPopover
        :container="list"
        :draft="null"
        :event="selectedLesson"
        :is-moving="false"
        :timezone="props.timezone"
        show-calendar-link
        @close="selectedLessonId = null"
    />
</template>
