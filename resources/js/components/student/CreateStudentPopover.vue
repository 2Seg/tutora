<script lang="ts" setup>
import { UserPlus2 } from '@lucide/vue';
import { ref } from 'vue';
import { Form } from '@inertiajs/vue3';
import { trans } from 'laravel-vue-i18n';
import { toast } from 'vue-sonner';
import { Button } from '@/components/ui/button';
import ResponsivePopover from '@/components/shared/ResponsivePopover.vue';
import StudentFormFields from '@/components/student/StudentFormFields.vue';
import { store } from '@/routes/teacher/students';

defineProps<{ timezones: string[] }>();

const open = ref(false);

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
            <StudentFormFields :errors="errors" :timezones="timezones" id-prefix="student" />

            <div class="flex justify-end gap-2">
                <Button size="sm" type="button" variant="ghost" @click="open = false">
                    {{ trans('students.form.cancel') }}
                </Button>
                <Button :disabled="processing" size="sm">{{ trans('students.form.save') }}</Button>
            </div>
        </Form>
    </ResponsivePopover>
</template>
