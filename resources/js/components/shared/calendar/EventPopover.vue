<script lang="ts" setup>
import { computed, ref, shallowRef, watch } from 'vue';
import { Popover, PopoverAnchor, PopoverContent } from '@/components/ui/popover';
import { Sheet, SheetContent, SheetTitle } from '@/components/ui/sheet';
import { useIsMobile } from '@/composables/useIsMobile';
import EventPanel from '@/components/shared/calendar/event-popover/EventPanel.vue';
import type { CalendarEvent, Draft, DraftUpdate, ShownEvent, TimeOff } from '@/types/calendar';
import { StudentSummary } from '@/types/Student';
import { toDate, toWallClock } from '@/lib/calendar-utils';
import { toast } from 'vue-sonner';
import { trans } from 'laravel-vue-i18n';

const props = defineProps<{
    container: HTMLElement | null;
    draft: Draft | null;
    event: CalendarEvent | null;
    students?: StudentSummary[];
    isMoving: boolean;
    timezone: string;
    showCalendarLink?: boolean;
}>();

const emit = defineEmits<{
    close: [];
    'update-draft': [update: DraftUpdate];
    'preview-time-off': [timeOff: TimeOff | null];
}>();

const isMobile = useIsMobile();
const anchor = shallowRef<HTMLElement>();
const shown = shallowRef<ShownEvent>();
const isEditing = ref(false);

watch(
    () => props.event?.id,
    () => (isEditing.value = false),
);

watch(isEditing, (editing) => {
    if (!editing) emit('preview-time-off', null);
});

function onTimeOffDeleted() {
    toast.success(trans('calendar.event.toast.time_off_deleted'));
    emit('close');
}

function onSheetOpenChange(open: boolean) {
    if (!open) emit('close');
}

watch(
    () => [props.draft, props.event, props.isMoving, props.container],
    () => {
        if (props.draft) {
            shown.value = { kind: 'draft', event: props.draft };
        } else if (props.event) {
            shown.value =
                props.event.type === 'lesson'
                    ? { kind: 'lesson', event: props.event }
                    : { kind: 'time_off', event: props.event };
        } else {
            return;
        }
        const selector = props.draft ? '[data-draft]' : '[data-selected]';
        anchor.value = props.container?.querySelector<HTMLElement>(selector) ?? anchor.value;
    },
    { flush: 'post', immediate: true },
);

const reference = computed(() => {
    const element = anchor.value;
    if (!element) return undefined;
    let lastRect = element.getBoundingClientRect();
    return {
        contextElement: element,
        getBoundingClientRect: () => {
            if (element.isConnected) lastRect = element.getBoundingClientRect();
            return lastRect;
        },
    };
});

const hasShownEvent = computed(() => !props.isMoving && !!(props.draft ?? props.event));
const isPopoverOpen = computed(() => hasShownEvent.value && !!anchor.value);
const isEditable = computed(() => {
    if (shown.value?.kind === 'time_off') return true;
    if (shown.value?.kind !== 'lesson') return false;
    return toDate(shown.value.event.startsAt) > toWallClock(new Date(), props.timezone);
});
const isDeletable = computed(() => shown.value?.kind === 'time_off');
const sheetTitle = computed(() => {
    const type = shown.value?.kind === 'draft' ? shown.value.event.type : shown.value?.kind;
    return type ? trans(`calendar.event.popover.${type}`) : '';
});
</script>

<template>
    <Sheet v-if="isMobile" :open="hasShownEvent" @update:open="onSheetOpenChange">
        <SheetContent
            :show-close-button="false"
            class="max-h-[85dvh] gap-3 overflow-y-auto rounded-t-2xl p-4"
            data-keep-draft
            side="bottom"
            @open-auto-focus.prevent
        >
            <SheetTitle class="sr-only">{{ sheetTitle }}</SheetTitle>
            <EventPanel
                v-if="shown"
                v-model:is-editing="isEditing"
                :is-deletable="isDeletable"
                :is-editable="isEditable"
                :show-calendar-link="props.showCalendarLink"
                :shown="shown"
                :students="props.students"
                :timezone="props.timezone"
                @close="emit('close')"
                @preview-time-off="emit('preview-time-off', $event)"
                @time-off-deleted="onTimeOffDeleted"
                @update-draft="emit('update-draft', $event)"
            />
        </SheetContent>
    </Sheet>

    <Popover v-else :open="isPopoverOpen">
        <PopoverAnchor :reference="reference" />

        <PopoverContent
            align="start"
            class="relative flex w-80 flex-col gap-3"
            data-keep-draft
            hide-when-detached
            side="right"
            @interact-outside.prevent
            @open-auto-focus.prevent
        >
            <EventPanel
                v-if="shown"
                v-model:is-editing="isEditing"
                :is-deletable="isDeletable"
                :is-editable="isEditable"
                :show-calendar-link="props.showCalendarLink"
                :shown="shown"
                :students="props.students"
                :timezone="props.timezone"
                @close="emit('close')"
                @preview-time-off="emit('preview-time-off', $event)"
                @time-off-deleted="onTimeOffDeleted"
                @update-draft="emit('update-draft', $event)"
            />
        </PopoverContent>
    </Popover>
</template>
