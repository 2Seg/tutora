import { Component } from 'vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import TeacherLayout from '@/layouts/TeacherLayout.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';

const layouts: Record<string, Component> = {
    'auth/': AuthLayout,
    'public/': PublicLayout,
    'teacher/': TeacherLayout,
};

export function resolveLayout(name: string): Component | undefined {
    const prefix = Object.keys(layouts)
        .find((p) => name.startsWith(p));

    return prefix ? layouts[prefix] : undefined;
}
