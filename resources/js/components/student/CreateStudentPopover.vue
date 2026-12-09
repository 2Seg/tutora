<script lang="ts" setup>
import { Check, ChevronDown, UserPlus2 } from '@lucide/vue';
import { ref } from 'vue';
import { Form, usePage } from '@inertiajs/vue3';
import { trans } from 'laravel-vue-i18n';
import { toast } from 'vue-sonner';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import ResponsivePopover from '@/components/shared/ResponsivePopover.vue';
import {
    Combobox,
    ComboboxAnchor,
    ComboboxEmpty,
    ComboboxGroup,
    ComboboxInput,
    ComboboxItem,
    ComboboxItemIndicator,
    ComboboxList,
    ComboboxTrigger,
    ComboboxViewport,
} from '@/components/ui/combobox';
import { store } from '@/routes/teacher/students';

defineProps<{ timezones: string[] }>();

const open = ref(false);
const teacherTimezone = usePage().props.auth.user.timezone;
const selectedTimezone = ref(teacherTimezone);

const textFields = [
    { name: 'first_name', type: 'text', autocomplete: 'given-name', optional: false },
    { name: 'last_name', type: 'text', autocomplete: 'family-name', optional: false },
    { name: 'email', type: 'email', autocomplete: 'email', optional: true },
    { name: 'phone', type: 'tel', autocomplete: 'tel', optional: false },
] as const;

function onCreated() {
    toast.success(trans('students.create.toast.created'));
    open.value = false;
}
</script>

<template>
    <ResponsivePopover
        v-model:open="open"
        :collision-padding="16"
        :title="trans('students.create.title')"
        align="end"
        popover-class="flex w-80 flex-col gap-3"
        @click.stop
    >
        <template #trigger>
            <Button><UserPlus2 /> {{ trans('students.create.trigger') }}</Button>
        </template>

        <Form #default="{ errors, processing }" :action="store()" class="flex flex-col gap-3" @success="onCreated">
            <div v-for="field in textFields" :key="field.name" class="flex flex-col gap-1">
                <Label :for="`student-${field.name}`">
                    {{ trans(`students.create.fields.${field.name}`) }}
                    <span v-if="field.optional" class="font-normal text-muted-foreground">
                        {{ trans('students.create.optional') }}
                    </span>
                </Label>
                <Input
                    :id="`student-${field.name}`"
                    :aria-invalid="!!errors[field.name]"
                    :autocomplete="field.autocomplete"
                    :name="field.name"
                    :placeholder="trans(`students.create.placeholders.${field.name}`)"
                    :type="field.type"
                />
                <p v-if="errors[field.name]" class="text-sm text-destructive">{{ errors[field.name] }}</p>
            </div>

            <div class="flex flex-col gap-1">
                <Label for="student-timezone">{{ trans('students.create.fields.timezone') }}</Label>
                <Combobox v-model="selectedTimezone" name="timezone">
                    <ComboboxAnchor class="w-full">
                        <ComboboxTrigger
                            id="student-timezone"
                            :aria-invalid="!!errors.timezone"
                            class="flex h-9 w-full cursor-pointer items-center justify-between gap-2 rounded-md border border-input bg-white px-3 py-2 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30 dark:hover:bg-input/50 dark:aria-invalid:ring-destructive/40"
                        >
                            <span class="truncate">{{ selectedTimezone }}</span>
                            <ChevronDown class="size-4 shrink-0 opacity-50" />
                        </ComboboxTrigger>
                    </ComboboxAnchor>
                    <ComboboxList align="start" class="w-(--reka-combobox-trigger-width)">
                        <ComboboxInput :placeholder="trans('students.create.timezone.search')" />
                        <ComboboxEmpty>{{ trans('students.create.timezone.empty') }}</ComboboxEmpty>
                        <ComboboxViewport class="max-h-50">
                            <ComboboxGroup>
                                <ComboboxItem v-for="timezone in timezones" :key="timezone" :value="timezone">
                                    <span class="truncate">{{ timezone }}</span>
                                    <ComboboxItemIndicator><Check class="size-4" /></ComboboxItemIndicator>
                                </ComboboxItem>
                            </ComboboxGroup>
                        </ComboboxViewport>
                    </ComboboxList>
                </Combobox>
                <p v-if="errors.timezone" class="text-sm text-destructive">{{ errors.timezone }}</p>
            </div>

            <div class="flex justify-end gap-2">
                <Button size="sm" type="button" variant="ghost" @click="open = false">
                    {{ trans('students.create.cancel') }}
                </Button>
                <Button :disabled="processing" size="sm">{{ trans('students.create.save') }}</Button>
            </div>
        </Form>
    </ResponsivePopover>
</template>
