<script lang="ts" setup>
import { Form } from '@inertiajs/vue3';
import { trans } from 'laravel-vue-i18n';
import { toast } from 'vue-sonner';
import { Button } from '@/components/ui/button';
import StudentFormFields from '@/components/student/StudentFormFields.vue';
import { update } from '@/routes/teacher/students';
import { Student } from '@/types/Student';

defineProps<{ student: Student; timezones: string[] }>();

const emit = defineEmits<{ done: [] }>();

function onUpdated() {
    toast.success(trans('students.edit.toast.updated'));
    emit('done');
}
</script>

<template>
    <Form
        #default="{ errors, processing }"
        :action="update(student.id)"
        :options="{ preserveScroll: true }"
        class="flex w-full flex-col gap-3"
        @success="onUpdated"
    >
        <StudentFormFields :errors="errors" :student="student" :timezones="timezones" id-prefix="edit-student" />

        <div class="flex justify-end gap-2">
            <Button size="sm" type="button" variant="ghost" @click="emit('done')">
                {{ trans('students.form.cancel') }}
            </Button>
            <Button :disabled="processing" size="sm">{{ trans('students.form.save') }}</Button>
        </div>
    </Form>
</template>
