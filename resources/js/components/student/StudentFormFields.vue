<script lang="ts" setup>
import { Check, ChevronDown } from '@lucide/vue';
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { trans } from 'laravel-vue-i18n';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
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
import { Student } from '@/types/Student';

const props = defineProps<{
    idPrefix: string;
    timezones: string[];
    errors: Record<string, string>;
    student?: Student;
}>();

const teacherTimezone = usePage().props.auth.user.timezone;
const selectedTimezone = ref(props.student?.timezone ?? teacherTimezone);

const textFields = [
    { name: 'first_name', studentKey: 'firstName', type: 'text', autocomplete: 'given-name', optional: false },
    { name: 'last_name', studentKey: 'lastName', type: 'text', autocomplete: 'family-name', optional: false },
    { name: 'email', studentKey: 'email', type: 'email', autocomplete: 'email', optional: true },
    { name: 'phone', studentKey: 'phone', type: 'tel', autocomplete: 'tel', optional: false },
] as const;
</script>

<template>
    <div v-for="field in textFields" :key="field.name" class="flex flex-col gap-1">
        <Label :for="`${idPrefix}-${field.name}`">
            {{ trans(`students.form.fields.${field.name}`) }}
            <span v-if="field.optional" class="font-normal text-muted-foreground">
                {{ trans('students.form.optional') }}
            </span>
        </Label>
        <Input
            :id="`${idPrefix}-${field.name}`"
            :aria-invalid="!!errors[field.name]"
            :autocomplete="field.autocomplete"
            :default-value="student?.[field.studentKey] ?? undefined"
            :name="field.name"
            :placeholder="trans(`students.form.placeholders.${field.name}`)"
            :type="field.type"
        />
        <p v-if="errors[field.name]" class="text-sm text-destructive">{{ errors[field.name] }}</p>
    </div>

    <div class="flex flex-col gap-1">
        <Label :for="`${idPrefix}-timezone`">{{ trans('students.form.fields.timezone') }}</Label>
        <Combobox v-model="selectedTimezone" name="timezone">
            <ComboboxAnchor class="w-full">
                <ComboboxTrigger
                    :id="`${idPrefix}-timezone`"
                    :aria-invalid="!!errors.timezone"
                    class="flex h-9 w-full cursor-pointer items-center justify-between gap-2 rounded-md border border-input bg-white px-3 py-2 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30 dark:hover:bg-input/50 dark:aria-invalid:ring-destructive/40"
                >
                    <span class="truncate">{{ selectedTimezone }}</span>
                    <ChevronDown class="size-4 shrink-0 opacity-50" />
                </ComboboxTrigger>
            </ComboboxAnchor>
            <ComboboxList align="start" class="w-(--reka-combobox-trigger-width)" @click.stop>
                <ComboboxInput :placeholder="trans('students.form.timezone.search')" />
                <ComboboxEmpty>{{ trans('students.form.timezone.empty') }}</ComboboxEmpty>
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
</template>
