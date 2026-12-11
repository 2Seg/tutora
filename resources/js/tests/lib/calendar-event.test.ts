import { Lock } from '@lucide/vue';
import { trans } from 'laravel-vue-i18n';
import { beforeEach, describe, expect, it, vi } from 'vitest';

import {
    formatDuration,
    formatEventSchedule,
    formatShortDateTime,
    getDefaultTitle,
    getEventAppearance,
    getEventDescription,
    getEventStatus,
    getEventTitle,
} from '@/lib/calendar-event';
import type { Lesson, LessonStatus, TimeOff } from '@/types/calendar';
import type { Student } from '@/types/Student';

const student: Student = {
    id: 1,
    userId: 1,
    email: 'alice@example.com',
    firstName: 'Alice',
    lastName: 'Martin',
    fullName: 'Alice Martin',
    initials: 'AM',
    phone: '',
    avatarImg: '',
    timezone: 'Europe/Paris',
    createdAt: '2026-10-01T00:00:00',
    updatedAt: '2026-10-01T00:00:00',
};

const lesson = (status: LessonStatus, title?: string): Lesson => ({
    id: 1,
    startsAt: '2026-10-28T09:00:00Z',
    endsAt: '2026-10-28T10:00:00Z',
    type: 'lesson',
    status,
    student,
    title,
});

const timeOff: TimeOff = {
    id: 2,
    startsAt: '2026-10-28T12:00:00',
    endsAt: '2026-10-28T13:00:00',
    type: 'time_off',
};

vi.mock('laravel-vue-i18n', () => ({
    trans: vi.fn((key: string) => `translated:${key}`),
    getActiveLanguage: vi.fn(() => 'en_GB'),
}));

describe('calendar-event', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    it.each(['lesson', 'time_off'] as const)('translates the %s default title from its type key', (type) => {
        expect(getDefaultTitle(type)).toBe(`translated:calendar.event.default_title.${type}`);
        expect(trans).toHaveBeenCalledWith(`calendar.event.default_title.${type}`);
    });

    it('uses the event title when it has one', () => {
        expect(getEventTitle({ type: 'lesson', title: 'Piano with Alice' })).toBe('Piano with Alice');
        expect(trans).not.toHaveBeenCalled();
    });

    it.each(['lesson', 'time_off'] as const)('falls back to the default title for an untitled %s', (type) => {
        expect(getEventTitle({ type })).toBe(`translated:calendar.event.default_title.${type}`);
    });

    it('returns the status of a lesson and null for a time off', () => {
        expect(getEventStatus(lesson('requested'))).toBe('requested');
        expect(getEventStatus(timeOff)).toBeNull();
    });

    it.each([
        ['planned', 'badge-secondary'],
        ['cancelled', 'badge-destructive'],
        ['requested', 'badge-warning'],
        ['draft', 'badge-outline'],
    ] as const)('maps a %s lesson to %s without an icon', (status, className) => {
        const appearance = getEventAppearance(lesson(status));

        expect(appearance.className).toBe(className);
        expect(appearance.icon).toBeUndefined();
        expect(appearance.statusLabel).toBe(`translated:calendar.event.status.${status}`);
    });

    it('gives a time off the hashed class, the lock icon and no status label', () => {
        const appearance = getEventAppearance(timeOff);

        expect(appearance.className).toBe('badge-hashed');
        expect(appearance.icon).toBe(Lock);
        expect(appearance.statusLabel).toBeNull();
        expect(appearance.title).toBe('translated:calendar.event.default_title.time_off');
    });

    it('uses the lesson title in the appearance', () => {
        expect(getEventAppearance(lesson('planned', 'Piano with Alice')).title).toBe('Piano with Alice');
    });

    it('describes a lesson with its title, status and range', () => {
        expect(getEventDescription(lesson('planned', 'Piano with Alice'), '09:00 – 10:00')).toBe(
            'Piano with Alice, translated:calendar.event.status.planned, 09:00 – 10:00',
        );
    });

    it('describes a time off with its title and range only', () => {
        expect(getEventDescription(timeOff, '12:00 – 13:00')).toBe(
            'translated:calendar.event.default_title.time_off, 12:00 – 13:00',
        );
    });

    it('formats the day and the 24h time range of an event in the calendar time zone', () => {
        const { day, timeRange, duration } = formatEventSchedule(lesson('planned'));

        expect(day).toBe('Wednesday 28 October');
        expect(timeRange).toMatch(/^09:00\s*–\s*10:00$/);
        expect(duration).toBe('1h');
    });

    it('formats a slot selection given as dates', () => {
        const { timeRange, duration } = formatEventSchedule({
            startsAt: new Date('2026-10-28T14:30:00Z'),
            endsAt: new Date('2026-10-28T15:15:00Z'),
        });

        expect(timeRange).toMatch(/^14:30\s*–\s*15:15$/);
        expect(duration).toBe('45 min');
    });

    it('formats the schedule in the given timezone', () => {
        const { day, timeRange, duration } = formatEventSchedule(
            { startsAt: '2026-10-28T09:00:00Z', endsAt: '2026-10-28T10:00:00Z' },
            'America/New_York',
        );

        expect(day).toBe('Wednesday 28 October');
        expect(timeRange).toMatch(/^05:00\s*–\s*06:00$/);
        expect(duration).toBe('1h');
    });

    it('moves the day along with the given timezone', () => {
        const { day, timeRange } = formatEventSchedule(
            { startsAt: '2026-10-28T23:30:00Z', endsAt: '2026-10-29T00:20:00Z' },
            'Asia/Tokyo',
        );

        expect(day).toBe('Thursday 29 October');
        expect(timeRange).toMatch(/^08:30\s*–\s*09:20$/);
    });

    it('formats a short date time in the calendar time zone', () => {
        expect(formatShortDateTime('2026-10-14T16:00:00Z')).toBe('Wed 14 Oct · 16:00');
    });

    it('formats a short date time given as a date', () => {
        expect(formatShortDateTime(new Date('2026-10-14T09:05:00Z'))).toBe('Wed 14 Oct · 09:05');
    });

    it('formats a short date time in the given timezone', () => {
        expect(formatShortDateTime('2026-10-14T23:30:00Z', 'Asia/Tokyo')).toBe('Thu 15 Oct · 08:30');
    });

    it.each([
        [25, '25 min'],
        [50, '50 min'],
        [80, '1h20'],
        [110, '1h50'],
        [60, '1h'],
        [125, '2h05'],
    ])('formats a duration of %s minutes as %s', (minutes, expected) => {
        expect(formatDuration(minutes)).toBe(expected);
    });
});
