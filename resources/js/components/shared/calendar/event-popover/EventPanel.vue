<script lang="ts" setup>
import { Link } from '@inertiajs/vue3';
import { CalendarDays, SquarePen, Trash2, X } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { ButtonGroup } from '@/components/ui/button-group';
import ConfirmDialog from '@/components/shared/ConfirmDialog.vue';
import DraftForm from '@/components/shared/calendar/event-popover/DraftForm.vue';
import LessonDetails from '@/components/shared/calendar/event-popover/LessonDetails.vue';
import TimeOffDetails from '@/components/shared/calendar/event-popover/TimeOffDetails.vue';
import TimeOffForm from '@/components/shared/calendar/event-popover/TimeOffForm.vue';
import { toDate } from '@/lib/calendar-utils';
import { show } from '@/routes/teacher/calendar';
import { deleteMethod } from '@/routes/teacher/calendar/events';
import type { DraftUpdate, ShownEvent, SlotSelection, TimeOff } from '@/types/calendar';
import { StudentSummary } from '@/types/Student';

const props = defineProps<{
    shown: ShownEvent;
    students?: StudentSummary[];
    timezone: string;
    isEditable: boolean;
    isDeletable: boolean;
    showCalendarLink?: boolean;
}>();

const emit = defineEmits<{
    close: [];
    'update-draft': [update: DraftUpdate];
    'preview-time-off': [timeOff: TimeOff];
    'time-off-deleted': [];
}>();

const isEditing = defineModel<boolean>('isEditing', { required: true });

function previewTimeOff(timeOff: TimeOff, slot: SlotSelection) {
    emit('preview-time-off', { ...timeOff, ...slot });
}
</script>

<template>
    <div class="absolute top-2 right-2 flex flex-row gap-0.5">
        <ButtonGroup>
            <ConfirmDialog
                v-if="props.shown.kind !== 'draft' && isDeletable && !isEditing"
                :action="deleteMethod(Number(props.shown.event.id))"
                :title="$t('calendar.event.dialog.delete_time_off')"
                destructive
                @success="emit('time-off-deleted')"
            >
                <Button
                    :aria-label="$t('calendar.event.popover.delete')"
                    :title="$t('calendar.event.popover.delete')"
                    size="icon-sm"
                    variant="destructive-ghost"
                >
                    <Trash2 />
                </Button>
            </ConfirmDialog>
            <Button
                v-if="isEditable && !isEditing"
                :aria-label="$t('calendar.event.popover.edit')"
                :title="$t('calendar.event.popover.edit')"
                size="icon-sm"
                variant="warning-ghost"
                @click="isEditing = true"
            >
                <SquarePen />
            </Button>
        </ButtonGroup>
        <Button
            v-if="showCalendarLink && props.shown.kind !== 'draft'"
            :aria-label="$t('calendar.event.popover.open_in_calendar')"
            :title="$t('calendar.event.popover.open_in_calendar')"
            as-child
            size="icon-sm"
            variant="ghost"
        >
            <Link
                :href="
                    show({
                        query: {
                            week: toDate(props.shown.event.startsAt).toISOString().slice(0, 10),
                            event: props.shown.event.id,
                        },
                    })
                "
            >
                <CalendarDays />
            </Link>
        </Button>
        <Button
            :aria-label="$t('calendar.event.popover.close')"
            :title="$t('calendar.event.popover.close')"
            size="icon-sm"
            variant="ghost"
            @click="emit('close')"
        >
            <X />
        </Button>
    </div>

    <DraftForm
        v-if="props.shown.kind === 'draft'"
        :draft="props.shown.event"
        :students="props.students"
        :timezone="props.timezone"
        @cancel="emit('close')"
        @update="emit('update-draft', $event)"
    />
    <LessonDetails
        v-else-if="props.shown.kind === 'lesson'"
        :event="props.shown.event"
        :is-editing="isEditing"
        :timezone="props.timezone"
        @done="isEditing = false"
    />
    <TimeOffForm
        v-else-if="props.shown.kind === 'time_off' && isEditing"
        :key="props.shown.event.id"
        :event="props.shown.event"
        :timezone="props.timezone"
        @done="isEditing = false"
        @update="previewTimeOff(props.shown.event, $event)"
    />
    <TimeOffDetails v-else-if="props.shown.kind === 'time_off'" :event="props.shown.event" />
</template>
