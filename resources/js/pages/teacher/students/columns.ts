import { createColumnHelper } from '@tanstack/vue-table';
import { trans } from 'laravel-vue-i18n';
import { h } from 'vue';
import type { DataTableFeatures } from '@/components/shared/data-table/features';
import type { Student } from '@/types/Student';
import StudentCell from '@/components/student/StudentCell.vue';
import NextLessonCell from '@/components/student/NextLessonCell.vue';

const columnHelper = createColumnHelper<DataTableFeatures, Student>();

export const studentColumns = columnHelper.columns([
    columnHelper.accessor((row) => `${row.firstName} ${row.lastName} ${row.email ?? ''}`, {
        id: 'student',
        size: 250,
        header: () => trans('students.table.columns.student'),
        cell: ({ row }) => h(StudentCell, { student: row.original }),
    }),
    columnHelper.accessor((row) => row.nextLesson?.startsAt ?? '', {
        id: 'nextLesson',
        size: 150,
        enableGlobalFilter: false,
        header: () => trans('students.table.columns.next_lesson'),
        cell: ({ row }) => h(NextLessonCell, { nextLesson: row.original.nextLesson }),
    }),
    columnHelper.accessor((row) => row.pastLessonsCount || '', {
        id: 'pastLessonsCount',
        size: 100,
        enableGlobalFilter: false,
        header: () => h('div', { class: 'text-right' }, trans('students.table.columns.lessons')),
        cell: ({ getValue }) => h('div', { class: 'text-right' }, getValue()),
    }),
]);
