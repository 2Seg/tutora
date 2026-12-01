// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';
import { effectScope } from 'vue';

import { useIsMobile } from '@/composables/useIsMobile';

function stubViewportWidth(width: number) {
    vi.stubGlobal('matchMedia', (query: string) => {
        const maxWidth = Number(/max-width:\s*([\d.]+)px/.exec(query)?.[1] ?? Infinity);
        const minWidth = Number(/min-width:\s*([\d.]+)px/.exec(query)?.[1] ?? 0);

        return {
            matches: width >= minWidth && width <= maxWidth,
            media: query,
            addEventListener: vi.fn(),
            removeEventListener: vi.fn(),
        };
    });
}

function isMobileAt(width: number): boolean {
    stubViewportWidth(width);
    const scope = effectScope();
    const isMobile = scope.run(() => useIsMobile())!;
    const value = isMobile.value;
    scope.stop();

    return value;
}

describe('useIsMobile', () => {
    afterEach(() => vi.unstubAllGlobals());

    it('is true below the sm breakpoint', () => {
        expect(isMobileAt(375)).toBe(true);
        expect(isMobileAt(639)).toBe(true);
    });

    it('is false from the sm breakpoint up', () => {
        expect(isMobileAt(640)).toBe(false);
        expect(isMobileAt(1280)).toBe(false);
    });
});
