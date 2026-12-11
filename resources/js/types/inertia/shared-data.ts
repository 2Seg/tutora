import { User } from '@/types/User';

export interface Auth {
    user: User;
}

export interface Tutora {
    teacherName: string;
    contactEmail: string;
}

export interface SharedData {
    auth: Auth;
    tutora: Tutora;
}

declare module '@inertiajs/core' {
    interface PageProps extends SharedData {}
}
